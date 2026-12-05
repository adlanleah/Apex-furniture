<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\OrderService;
use Illuminate\Http\Request;

/** JSON endpoints used by the order form: instant client search, live material check, craftsman workload. */
class AjaxController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function clients(Request $request)
    {
        $term = trim((string) $request->query('q'));

        return Client::search($term)->orderBy('company_name')->limit(8)
            ->get(['id', 'company_name', 'contact_person', 'phone']);
    }

    public function materials(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'nullable|integer',
            'items.*.quantity' => 'nullable|integer|min:0',
        ]);
        $rows = $this->service->requirements($data['items']);

        return response()->json(['ok' => $rows->every(fn ($r) => $r['ok']), 'rows' => $rows]);
    }

    public function workload()
    {
        return response()->json($this->service->workload());
    }
}
