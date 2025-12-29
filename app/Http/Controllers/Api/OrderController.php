<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\OrderCreated;
use App\Events\OrderStatusUpdated;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        // Si es cliente, solo sus pedidos
        if ($request->user()->isClient()) {
            $query->where('user_id', $request->user()->id);
        }

        // Si es barista, pedidos activos
        if ($request->user()->isBarista()) {
            $query->whereIn('status', ['pending', 'confirmed', 'preparing', 'ready']);
        }

        $orders = $query->latest()->paginate(15);

        return response()->json([
            'success' => true,
            'orders' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.size' => 'nullable|string',
            'items.*.extras' => 'nullable|array',
            'items.*.special_instructions' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                if (!$product->available) {
                    return response()->json([
                        'success' => false,
                        'message' => "El producto {$product->name} no está disponible",
                    ], 400);
                }
                $total += $product->price * $item['quantity'];
            }

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $request->user()->id,
                'status' => 'pending',
                'total' => $total,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'size' => $item['size'] ?? null,
                    'extras' => $item['extras'] ?? null,
                    'special_instructions' => $item['special_instructions'] ?? null,
                ]);
            }

            DB::commit();

            broadcast(new OrderCreated($order->load(['user', 'items.product'])))->toOthers();

            return response()->json([
                'success' => true,
                'message' => 'Pedido creado exitosamente',
                'order' => $order->load(['items.product']),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el pedido: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Order $order)
    {
        // Verificar permisos
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin() && !auth()->user()->isBarista()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'order' => $order->load(['user', 'barista', 'items.product', 'statusLogs']),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        if (!auth()->user()->isBarista() && !auth()->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado',
            ], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,preparing,ready,delivered,cancelled',
            'notes' => 'nullable|string',
        ]);

        $previousStatus = $order->status;
        $order->status = $validated['status'];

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

        OrderStatusLog::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'previous_status' => $previousStatus,
            'new_status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
        ]);

        broadcast(new OrderStatusUpdated($order->load(['user', 'items.product'])))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado exitosamente',
            'order' => $order->load(['user', 'items.product']),
        ]);
    }
}
