<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DisableSessionForLivewire
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->is('livewire/*')) {
            config(['session.driver' => 'array']);
        }

        return $next($request);
    }
}
