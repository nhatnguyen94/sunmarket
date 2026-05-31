<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $total = $items->sum('subtotal');

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1|max:99',
            'size'       => 'nullable|string|max:10',
            'color'      => 'nullable|string|max:30',
        ]);

        $product = Product::active()->findOrFail($request->product_id);

        Cart::updateOrCreate(
            [
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'size'       => $request->size,
                'color'      => $request->color,
            ],
            ['quantity' => \DB::raw('quantity + ' . (int) $request->quantity)]
        );

        return back()->with('success', "Đã thêm \"{$product->name}\" vào giỏ hàng.");
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Cập nhật giỏ hàng thành công.');
    }

    public function remove(Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== Auth::id(), 403);
        $cart->delete();

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
