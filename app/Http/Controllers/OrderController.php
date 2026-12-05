<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use App\Models\StageLog;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function index(Request $request)
    {
        $orders = Order::with(['client', 'craftsman'])->visibleTo($request->user())
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('order_number', 'like', "%$t%")
                ->orWhereHas('client', fn ($c) => $c->where('company_name', 'like', "%$t%")->orWhere('contact_person', 'like', "%$t%"))))
            ->when($request->stage, fn ($q, $s) => $q->where('stage', $s))
            ->when($request->from, fn ($q, $d) => $q->whereDate('order_date', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('order_date', '<=', $d))
            ->when($request->boolean('late'), fn ($q) => $q->whereNotIn('stage', ['Delivered', 'Cancelled'])->whereDate('due_date', '<', today()))
            ->latest('order_date')->latest('id')->paginate(10)->withQueryString();

        return view('orders.index', ['orders' => $orders, 'stages' => Order::STAGES]);
    }

    public function create()
    {
        return view('orders.create', [
            'products' => Product::with('category')->where('is_active', true)->orderBy('name')->get(),
            'designers' => User::role('designer')->where('is_active', true)->orderBy('name')->get(),
            'workload' => $this->service->workload(),
            'clients' => Client::orderBy('company_name')->limit(1)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'designer_id' => 'nullable|exists:users,id',
            'craftsman_id' => 'nullable|exists:users,id',
            'order_date' => 'required|date',
            'start_date' => 'nullable|date|after_or_equal:order_date',
            'due_date' => 'required|date|after_or_equal:order_date',
            'specifications' => 'nullable|string|max:5000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1|max:10000',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.description' => 'nullable|string|max:500',
        ]);

        $this->guardAssignments($data);

        // Material availability: block unless the sales manager explicitly accepts the shortage.
        $short = $this->service->requirements($data['items'])->where('ok', false);
        if ($short->isNotEmpty() && ! $request->boolean('override_material')) {
            $list = $short->map(fn ($r) => "{$r['name']} (need {$r['required']} {$r['unit']}, have {$r['available']})")->implode('; ');
            throw ValidationException::withMessages([
                'items' => "Insufficient materials: $list. Tick \"accept material shortage\" to proceed anyway.",
            ]);
        }

        $order = DB::transaction(function () use ($data, $request) {
            $total = collect($data['items'])->sum(fn ($i) => $i['quantity'] * $i['unit_price']);

            $order = Order::create([
                'order_number' => $this->service->nextOrderNumber(),
                'client_id' => $data['client_id'],
                'sales_manager_id' => $request->user()->id,
                'designer_id' => $data['designer_id'] ?? null,
                'craftsman_id' => $data['craftsman_id'] ?? null,
                'stage' => 'New',
                'order_date' => $data['order_date'],
                'start_date' => $data['start_date'] ?? null,
                'due_date' => $data['due_date'],
                'total_amount' => $total,
                'specifications' => $data['specifications'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'], 'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'], 'description' => $item['description'] ?? null,
                ]);
            }

            StageLog::create(['order_id' => $order->id, 'user_id' => $request->user()->id, 'to_stage' => 'New', 'note' => 'Order created']);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', "Order {$order->order_number} created.");
    }

    public function show(Order $order)
    {
        abort_unless($order->isVisibleTo(auth()->user()), 403);

        $order->load(['client', 'items.product', 'revisions.author', 'logs.user', 'invoice.payments', 'designer', 'craftsman', 'salesManager']);

        return view('orders.show', [
            'order' => $order,
            'allowedStages' => $order->allowedStagesFor(auth()->user()),
            'materialCheck' => $order->materials_deducted ? collect() : $this->service->requirements(
                $order->items->map(fn ($i) => ['product_id' => $i->product_id, 'quantity' => $i->quantity])->all()
            ),
        ]);
    }

    public function edit(Order $order)
    {
        return view('orders.edit', [
            'order' => $order->load('client'),
            'designers' => User::role('designer')->where('is_active', true)->orderBy('name')->get(),
            'workload' => $this->service->workload(),
        ]);
    }

    /** Re-schedule an order and (re)allocate designer / craftsman, respecting workshop capacity. */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'designer_id' => 'nullable|exists:users,id',
            'craftsman_id' => 'nullable|exists:users,id',
            'start_date' => 'nullable|date',
            'due_date' => 'required|date|after_or_equal:' . $order->order_date->toDateString(),
            'specifications' => 'nullable|string|max:5000',
        ]);

        $this->guardAssignments($data, $order);
        $order->update($data);

        return redirect()->route('orders.show', $order)->with('success', 'Order schedule updated.');
    }

    private function guardAssignments(array $data, ?Order $order = null): void
    {
        if (! empty($data['designer_id']) && ! User::role('designer')->whereKey($data['designer_id'])->exists()) {
            throw ValidationException::withMessages(['designer_id' => 'Selected user is not a designer.']);
        }
        if (! empty($data['craftsman_id'])) {
            if (! User::role('craftsman')->where('is_active', true)->whereKey($data['craftsman_id'])->exists()) {
                throw ValidationException::withMessages(['craftsman_id' => 'Selected user is not an active craftsman.']);
            }
            $unchanged = $order && (int) $order->craftsman_id === (int) $data['craftsman_id'];
            if (! $unchanged && ! $this->service->hasCapacity((int) $data['craftsman_id'], $order?->id)) {
                throw ValidationException::withMessages([
                    'craftsman_id' => 'This craftsman is at full workshop capacity. Choose another craftsman or re-schedule.',
                ]);
            }
        }
    }
}
