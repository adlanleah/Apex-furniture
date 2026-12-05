<?php

namespace App\Services;

use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\StageLog;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function nextOrderNumber(): string
    {
        $prefix = 'APX-' . now()->format('Ymd');
        $n = Order::where('order_number', 'like', $prefix . '%')->count() + 1;
        return sprintf('%s-%03d', $prefix, $n);
    }

    /**
     * Material requirement vs. stock for a list of [product_id, quantity] rows.
     * Used by the order form (AJAX) and the server-side validation.
     */
    public function requirements(array $items): Collection
    {
        $need = [];
        foreach ($items as $item) {
            $qty = (int) ($item['quantity'] ?? 0);
            if (empty($item['product_id']) || $qty < 1) continue;
            $product = Product::with('materials')->find($item['product_id']);
            if (! $product) continue;
            foreach ($product->materials as $m) {
                $need[$m->id] = ($need[$m->id] ?? 0) + ($m->pivot->qty_per_unit * $qty);
            }
        }

        return Material::whereIn('id', array_keys($need))->get()->map(fn ($m) => [
            'material_id' => $m->id,
            'name' => $m->name,
            'unit' => $m->unit,
            'required' => round($need[$m->id], 2),
            'available' => (float) $m->stock_qty,
            'ok' => (float) $m->stock_qty >= $need[$m->id],
        ])->values();
    }

    public function hasCapacity(?int $craftsmanId, ?int $ignoreOrderId = null): bool
    {
        $craftsman = $craftsmanId ? User::find($craftsmanId) : null;
        if (! $craftsman) return true;

        $active = Order::where('craftsman_id', $craftsmanId)
            ->whereNotIn('stage', Order::CLOSED)
            ->when($ignoreOrderId, fn ($q) => $q->where('id', '!=', $ignoreOrderId))
            ->count();

        return $active < $craftsman->max_active_orders;
    }

    public function workload(): Collection
    {
        return User::role('craftsman')->where('is_active', true)->orderBy('name')->get()->map(function ($u) {
            $active = $u->activeOrdersCount();
            return [
                'id' => $u->id,
                'name' => $u->name,
                'specialty' => $u->specialty,
                'active' => $active,
                'max' => $u->max_active_orders,
                'percent' => $u->max_active_orders ? min(100, (int) round($active / $u->max_active_orders * 100)) : 0,
                'full' => $active >= $u->max_active_orders,
            ];
        });
    }

    /**
     * Move an order to a new stage, enforcing the production rules and
     * deducting bill-of-materials stock when production starts.
     *
     * @throws \DomainException
     */
    public function changeStage(Order $order, string $to, User $by, ?string $note = null): void
    {
        $from = $order->stage;
        if ($from === $to) return;

        $idx = fn ($s) => array_search($s, Order::STAGES);

        if ($to === 'In Production') {
            if ($idx($from) < $idx('Design Approved') || $from === 'Cancelled') {
                throw new \DomainException('The design must be approved before production can start.');
            }
            if (! $order->craftsman_id) {
                throw new \DomainException('Assign a craftsman before starting production.');
            }
        }

        DB::transaction(function () use ($order, $to, $from, $by, $note) {
            if ($to === 'In Production' && ! $order->materials_deducted) {
                $order->load('items');
                $rows = $this->requirements($order->items->map(fn ($i) => [
                    'product_id' => $i->product_id, 'quantity' => $i->quantity,
                ])->all());

                if ($short = $rows->firstWhere('ok', false)) {
                    throw new \DomainException("Not enough {$short['name']} in stock (need {$short['required']} {$short['unit']}, have {$short['available']}).");
                }
                foreach ($rows as $r) {
                    Material::whereKey($r['material_id'])->decrement('stock_qty', $r['required']);
                }
                $order->materials_deducted = true;
            }

            $order->stage = $to;
            if ($to === 'In Production' && ! $order->start_date) {
                $order->start_date = now();
            }
            $order->save();

            StageLog::create([
                'order_id' => $order->id, 'user_id' => $by->id,
                'from_stage' => $from, 'to_stage' => $to, 'note' => $note,
            ]);
        });
    }
}
