<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\ProductEntitlements;

class EnsureEduNexaModule
{
    public function handle(Request $request, Closure $next, $module)
    {
        app(ProductEntitlements::class)->ensureModule($module);

        return $next($request);
    }
}
