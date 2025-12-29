<?php

namespace App\Http\Controllers\Barista;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusLog;
use Illuminate\Http\Request;
use App\Events\OrderStatusUpdated;

class BaristaOrderController extends Controller
{
    public function index()
    {
        $pending_orders = Order::with(['user', 'items.product'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->oldest()
            ->get();

        $preparing_orders = Order::with(['user', 'items.product'])
            ->where('status', 'preparing')
            ->where('barista_id', auth()->id())
            ->get();

        $ready_orders = Order::with(['user', 'items.product'])
            ->where('status', 'ready')
            ->latest('ready_at')
            ->take(10)
            ->get();

        return view('barista.orders', compact('pending_orders', 'preparing_orders', 'ready_orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,delivered',
            'notes' => 'nullable|string',
        ]);

        $previousStatus = $order->status;

        // Actualizar estado
        $order->status = $validated['status'];

        // Actualizar timestamps según el estado
        switch ($validated['status']) {
            case 'confirmed':
                $order->confirmed_at = now();
                break;
            case 'preparing':
                $order->preparing_at = now();
                $order->barista_id = auth()->id();
                break;
            case 'ready':
                $order->ready_at = now();
                break;
            case 'delivered':
                $order->delivered_at = now();
                break;
        }

        $order->save();

        // Registrar en log
        OrderStatusLog::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'previous_status' => $previousStatus,
            'new_status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Emitir evento WebSocket
        broadcast(new OrderStatusUpdated($order))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado exitosamente',
            'order' => $order->load(['user', 'items.product']),
        ]);
    }
}
