<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.order.index', compact('orders'));
    }

    public function create()
    {
        $users = User::all();
        $products = Product::all();
        return view('admin.order.create', compact('users', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        $total = 0;
        foreach ($request->products as $item) {
            $product = Product::find($item['product_id']);
            $total += $product->price * $item['quantity'];
        }

        $order = Order::create([
            'user_id' => $request->user_id,
            'status' => 'pending',
            'total' => $total,
        ]);

        foreach ($request->products as $item) {
            $product = Product::find($item['product_id']);
            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ]);
        }

        return redirect()->route('admin.order.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('admin.order.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $orders = Order::with(['user', 'items.product'])->get();
        $users = User::all();
        return view('admin.order.edit', compact('order', 'users'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.order.index')->with('success', 'Order updated.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.order.index')->with('success', 'Order deleted.');
    }
    public function userOrders()
    {

        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->paginate(10);

        return view('myOrder.index', compact('orders'));
    }
    public function userShow(Order $order)
    {
        $order->load('items.product');
        return view('myOrder.show', compact('order'));
    }
    public function recentOrders()
    {
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.dashboard', compact('orders'));
    }


}
