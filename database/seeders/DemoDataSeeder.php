<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StageLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Staff & demo client login (password for all: "password") ----
        $mk = fn ($name, $email, $role, $extra = []) => tap(User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make('password'), 'phone' => '+2567' . random_int(10000000, 99999999)] + $extra
        ), fn ($u) => $u->syncRoles([$role]));

        $admin = $mk('Grace Nakato', 'admin@apex.test', 'admin');
        $sales = $mk('Brian Okello', 'sales@apex.test', 'sales_manager');
        $designer = $mk('Daisy Namuli', 'designer@apex.test', 'designer', ['specialty' => 'Office & boardroom layouts']);
        $craft1 = $mk('Moses Kato', 'craftsman@apex.test', 'craftsman', ['specialty' => 'Joinery & casework', 'max_active_orders' => 3]);
        $craft2 = $mk('Peter Ssemwogerere', 'craftsman2@apex.test', 'craftsman', ['specialty' => 'Upholstery & finishing', 'max_active_orders' => 4]);
        $acct = $mk('Sarah Achieng', 'accountant@apex.test', 'accountant');
        $clientUser = $mk('Kampala Tech Hub Ltd', 'client@apex.test', 'client');

        // ---- Catalogue ----
        $cats = [];
        foreach ([
            ['Office Furniture', 'Desks, workstations, filing and storage', '#FF9F1C'],
            ['Boardroom', 'Conference tables and executive seating', '#7C3AED'],
            ['Reception & Lounge', 'Reception desks, sofas and waiting areas', '#06B6A4'],
            ['Custom Joinery', 'Built-in wardrobes, shelving and partitions', '#FF4D6D'],
        ] as [$n, $d, $c]) {
            $cats[$n] = Category::firstOrCreate(['name' => $n], ['description' => $d, 'color' => $c]);
        }

        $mats = [];
        foreach ([
            ['Mahogany Timber', 'm³', 18, 5, 2800000],
            ['Plywood 18mm', 'sheets', 120, 30, 95000],
            ['Upholstery Fabric', 'm', 300, 80, 28000],
            ['High-Density Foam', 'm³', 12, 3, 450000],
            ['Steel Frame Tubing', 'm', 400, 100, 14000],
            ['Varnish & Finish', 'litres', 60, 20, 42000],
            ['Hinges & Fittings Set', 'sets', 500, 100, 6500],
        ] as [$n, $u, $q, $r, $c]) {
            $mats[$n] = Material::firstOrCreate(['name' => $n], ['unit' => $u, 'stock_qty' => $q, 'reorder_level' => $r, 'unit_cost' => $c]);
        }
        $mats['Steel Frame Tubing']->update(['stock_qty' => 120]); // keep one near-threshold item for the demo

        $products = [];
        foreach ([
            ['Executive Office Desk', 'OFF-001', 'Office Furniture', 1850000, 10, ['Mahogany Timber' => 0.25, 'Varnish & Finish' => 2, 'Hinges & Fittings Set' => 1]],
            ['Open-Plan Workstation (4 seat)', 'OFF-002', 'Office Furniture', 3600000, 14, ['Plywood 18mm' => 8, 'Steel Frame Tubing' => 24, 'Varnish & Finish' => 3]],
            ['Boardroom Table (12 seat)', 'BRD-001', 'Boardroom', 6800000, 21, ['Mahogany Timber' => 0.8, 'Steel Frame Tubing' => 12, 'Varnish & Finish' => 6]],
            ['Executive Leather Chair', 'BRD-002', 'Boardroom', 950000, 7, ['Upholstery Fabric' => 4, 'High-Density Foam' => 0.08, 'Steel Frame Tubing' => 5]],
            ['Reception Desk (curved)', 'REC-001', 'Reception & Lounge', 4200000, 18, ['Plywood 18mm' => 10, 'Mahogany Timber' => 0.3, 'Varnish & Finish' => 4]],
            ['Lounge Sofa (3 seat)', 'REC-002', 'Reception & Lounge', 2400000, 12, ['Upholstery Fabric' => 12, 'High-Density Foam' => 0.25, 'Mahogany Timber' => 0.1]],
            ['Built-in Wardrobe (per bay)', 'JNR-001', 'Custom Joinery', 2900000, 15, ['Plywood 18mm' => 9, 'Hinges & Fittings Set' => 2, 'Varnish & Finish' => 2]],
        ] as [$n, $sku, $cat, $price, $days, $bom]) {
            $p = Product::firstOrCreate(['sku' => $sku], [
                'category_id' => $cats[$cat]->id, 'name' => $n, 'base_price' => $price, 'production_days' => $days,
                'description' => 'Made to order in the Apex workshop.',
            ]);
            $p->materials()->syncWithoutDetaching(
                collect($bom)->mapWithKeys(fn ($q, $m) => [$mats[$m]->id => ['qty_per_unit' => $q]])->all()
            );
            $products[$sku] = $p;
        }

        // ---- Clients ----
        $c1 = Client::firstOrCreate(['company_name' => 'Kampala Tech Hub Ltd'], [
            'user_id' => $clientUser->id, 'contact_person' => 'Ruth Namatovu', 'email' => 'client@apex.test',
            'phone' => '+256700100200', 'address' => 'Plot 12, Nakasero Rd, Kampala']);
        $c2 = Client::firstOrCreate(['company_name' => 'Pearl Bank Uganda'], [
            'contact_person' => 'Samuel Mugisha', 'email' => 'facilities@pearlbank.test', 'phone' => '+256772300400', 'address' => 'Jinja Road, Kampala']);
        $c3 = Client::firstOrCreate(['company_name' => 'Lakeview Hotel Entebbe'], [
            'contact_person' => 'Jane Auma', 'email' => 'procurement@lakeview.test', 'phone' => '+256759500600', 'address' => 'Airport Road, Entebbe']);

        if (Order::count() > 0) return;

        // ---- Sample orders across the pipeline ----
        $samples = [
            [$c1, 'Delivered', 'OFF-002', 3, -40, -5, $craft1],
            [$c2, 'Ready for Delivery', 'BRD-001', 1, -25, 4, $craft2],
            [$c2, 'Quality Check', 'BRD-002', 12, -18, 6, $craft2],
            [$c3, 'In Production', 'REC-001', 1, -12, 9, $craft1],
            [$c1, 'Design Approved', 'JNR-001', 6, -6, 20, $craft1],
            [$c3, 'Design In Progress', 'REC-002', 4, -3, 25, $craft2],
            [$c1, 'New', 'OFF-001', 8, 0, 30, null],
        ];

        foreach ($samples as $i => [$client, $stage, $sku, $qty, $dayOffset, $dueOffset, $craftsman]) {
            $date = now()->addDays($dayOffset);
            $p = $products[$sku];
            $order = Order::create([
                'order_number' => sprintf('APX-%s-%03d', $date->format('Ymd'), $i + 1),
                'client_id' => $client->id, 'sales_manager_id' => $sales->id, 'designer_id' => $designer->id,
                'craftsman_id' => $craftsman?->id, 'stage' => $stage, 'order_date' => $date,
                'start_date' => in_array($stage, ['New', 'Design In Progress', 'Design Approved']) ? null : $date->copy()->addDays(5),
                'due_date' => now()->addDays($dueOffset), 'total_amount' => $p->base_price * $qty,
                'specifications' => 'Finish: walnut stain. Branding: client logo on front panel. Deliver and install on site.',
                'materials_deducted' => in_array($stage, ['In Production', 'Quality Check', 'Ready for Delivery', 'Delivered']),
            ]);
            OrderItem::create(['order_id' => $order->id, 'product_id' => $p->id, 'description' => $p->name, 'quantity' => $qty, 'unit_price' => $p->base_price]);
            StageLog::create(['order_id' => $order->id, 'user_id' => $sales->id, 'from_stage' => null, 'to_stage' => 'New', 'note' => 'Order created']);
            if ($stage !== 'New') {
                StageLog::create(['order_id' => $order->id, 'user_id' => $designer->id, 'from_stage' => 'New', 'to_stage' => $stage, 'note' => 'Seeded progress']);
            }

            // Invoices + staged payments for orders that are well advanced.
            if (in_array($stage, ['Design Approved', 'In Production', 'Quality Check', 'Ready for Delivery', 'Delivered'])) {
                $inv = Invoice::create([
                    'invoice_number' => sprintf('INV-%s-%03d', $date->format('Ymd'), $i + 1), 'order_id' => $order->id,
                    'issue_date' => $date->copy()->addDay(), 'due_date' => $order->due_date, 'total' => $order->total_amount,
                    'amount_paid' => 0, 'status' => 'Unpaid', 'created_by' => $acct->id,
                ]);
                $deposit = round($order->total_amount * 0.5);
                $pay = fn ($amt, $n, $when) => Payment::create([
                    'invoice_id' => $inv->id, 'receipt_number' => sprintf('RCT-%s-%03d-%d', $date->format('Ymd'), $i + 1, $n),
                    'amount' => $amt, 'method' => $n === 1 ? 'Bank Transfer' : 'Mobile Money', 'reference' => 'TXN' . random_int(100000, 999999),
                    'paid_at' => $when, 'recorded_by' => $acct->id, 'notes' => $n === 1 ? '50% deposit' : 'Balance payment',
                ]);
                $pay($deposit, 1, $date->copy()->addDays(2));
                if ($stage === 'Delivered') $pay($order->total_amount - $deposit, 2, now()->subDays(2));
                $inv->recalculate();
            }
        }
    }
}
