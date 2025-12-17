<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller\Product;
use App\Models\User\Cart;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('user.login');
        }

        $userId = Auth::guard('customer')->id();

        // IMPORTANT: always use mysql_user DB
        $cartItems = Cart::on('mysql_user')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($item) {
                $item->product = Product::on('mysql')->find($item->product_id);
                return $item;
            });

        $subtotal = $cartItems->sum(
            fn($item) => $item->product ? $item->product->price * $item->quantity : 0
        );

        return view('user.cart', compact('cartItems', 'subtotal'));
    }

    public function addToCart($id)
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('user.login');
        }

        $product = Product::on('mysql')->find($id);
        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $userId = Auth::guard('customer')->id();

        $cartItem = Cart::on('mysql_user')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            Cart::on('mysql_user')->create([
                'user_id'    => $userId,
                'product_id' => $product->id,
                'quantity'   => 1,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Product added to cart!');
    }

    public function remove($id)
    {
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('user.login');
        }

        $userId = Auth::guard('customer')->id();

        $cartItem = Cart::on('mysql_user')->find($id);
        if ($cartItem) {
            $cartItem->delete();
        }

        $remainingItems = Cart::on('mysql_user')
            ->where('user_id', $userId)
            ->count();

        return redirect()->route('cart')
            ->with('success', $remainingItems == 0 ? 'Your cart is empty.' : 'Item removed successfully.');
    }

    public function updateQuantity(Request $request, $id)
    {
        if (!Auth::guard('customer')->check()) {
            return response()->json(['error' => 'Not logged in'], 401);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $userId = Auth::guard('customer')->id();

        $cartItem = Cart::on('mysql_user')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $cartItem->update(['quantity' => $request->quantity]);

        $cartItems = Cart::on('mysql_user')
            ->where('user_id', $userId)
            ->get()
            ->map(function ($item) {
                $item->product = Product::on('mysql')->find($item->product_id);
                return $item;
            });

        $subtotal = $cartItems->sum(
            fn($item) => $item->product ? $item->product->price * $item->quantity : 0
        );

        return response()->json([
            'success'    => true,
            'quantity'   => $cartItem->quantity,
            'item_total' => $cartItem->product->price * $cartItem->quantity,
            'subtotal'   => $subtotal
        ]);
    }
}
