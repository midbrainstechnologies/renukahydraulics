<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Store;

class StoreContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (session()->has('store_id')) {
            $storeId = session('store_id');
            $store = Store::find($storeId);

            // Share globally
            view()->share('currentStore', $store);
            app()->instance('currentStore', $store);
        }

        return $next($request);
    }
}
