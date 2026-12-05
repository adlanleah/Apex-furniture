<?php

namespace App\Http\Controllers;

use App\Models\DesignRevision;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Stage updates and design blueprint/revision handling. */
class ProductionController extends Controller
{
    public function stage(Request $request, Order $order, OrderService $service)
    {
        $user = $request->user();
        abort_unless($order->isVisibleTo($user), 403);

        $data = $request->validate([
            'stage' => ['required', Rule::in(Order::STAGES)],
            'note' => 'nullable|string|max:500',
        ]);
        abort_unless(in_array($data['stage'], $order->allowedStagesFor($user)), 403, 'You cannot move an order to this stage.');

        try {
            $service->changeStage($order, $data['stage'], $user, $data['note'] ?? null);
        } catch (\DomainException $e) {
            return back()->withErrors(['stage' => $e->getMessage()]);
        }

        return back()->with('success', "Order moved to {$data['stage']}.");
    }

    public function storeDesign(Request $request, Order $order)
    {
        abort_unless($order->isVisibleTo($request->user()), 403);

        $data = $request->validate([
            'notes' => 'required|string|max:2000',
            'file' => 'nullable|file|max:20480|mimes:pdf,png,jpg,jpeg,dwg,dxf,zip,doc,docx',
        ]);

        $path = $name = null;
        if ($request->hasFile('file')) {
            $name = $request->file('file')->getClientOriginalName();
            $path = $request->file('file')->store("designs/{$order->id}", 'public');
        }

        $order->revisions()->create([
            'user_id' => $request->user()->id,
            'version' => ($order->revisions()->max('version') ?? 0) + 1,
            'notes' => $data['notes'],
            'file_path' => $path,
            'original_name' => $name,
        ]);

        return back()->with('success', 'Design revision saved.');
    }

    public function downloadDesign(Request $request, DesignRevision $revision)
    {
        abort_unless($revision->order->isVisibleTo($request->user()), 403);
        abort_unless($revision->file_path && Storage::disk('public')->exists($revision->file_path), 404);

        return Storage::disk('public')->download($revision->file_path, $revision->original_name);
    }
}
