<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $items = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        $total = $items->sum('subtotal');

        return view('orders.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name'  => 'required|string|max:100',
            'recipient_phone' => 'required|string|max:20',
            'shipping_address'=> 'required|string|max:255',
            'payment_method'  => 'required|in:cod,bank_transfer',
        ]);

        $items = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống.');
        }

        DB::transaction(function () use ($request, $items) {
            $total = $items->sum('subtotal');

            $order = Order::create([
                'user_id'          => Auth::id(),
                'total_amount'     => $total,
                'status'           => 'pending',
                'recipient_name'   => $request->recipient_name,
                'recipient_phone'  => $request->recipient_phone,
                'shipping_address' => $request->shipping_address,
                'payment_method'   => $request->payment_method,
                'payment_status'   => 'pending',
                'notes'            => $request->notes,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'size'       => $item->size,
                    'color'      => $item->color,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->current_price,
                ]);
            }

            // Xóa giỏ hàng sau khi đặt
            Cart::where('user_id', Auth::id())->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Đặt hàng thành công! Chúng tôi sẽ liên hệ sớm.');
    }
}
