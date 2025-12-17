<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {

            // 🔹 Admin Routes
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            // 🔹 Seller Routes
            if ($request->is('seller') || $request->is('seller/*')) {
                return route('seller.login');
            }

            // 🔹 Customer Protected Routes
            if (
                $request->is('cart*') ||
                $request->is('checkout*') ||
                $request->is('wishlist*') ||
                $request->is('orders*') ||
                $request->is('profile*') ||
                $request->is('address*')
            ) {
                return route('user.login');
            }

            // 🔹 Default: Customer Login
            return route('user.login');
        }

        return null;
    }
}
