<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'preparing_orders' => Order::where('status', 'preparing')->count(),
            'completed_orders' => Order::whereIn('status', ['delivered'])->count(),
            'total_products' => Product::count(),
            'total_users' => User::where('role_id', 3)->count(),
            'total_revenue' => Order::whereIn('status', ['delivered'])->sum('total'),
        ];

        // Pedidos recientes
        $recent_orders = Order::with(['user', 'items.product'])
            ->latest()
            ->take(10)
            ->get();

        // Productos más vendidos
        $top_products = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'top_products'));
    }
}
