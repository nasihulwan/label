<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnlyProductEditor
{
    /**
     * If a user has `can_edit_products` true, restrict them to product-related routes only.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->can_edit_products) {
            // Allowed route names for product editors
            $allowed = [
                'products.index',
                'products.show',
                'products.edit',
                'products.update',
                'products.print',
            ];

            $routeName = $request->route() ? $request->route()->getName() : null;

            if (! in_array($routeName, $allowed)) {
                abort(403, 'Akses ditolak. Akun ini hanya dapat mengedit barang.');
            }
        }

        return $next($request);
    }
}
