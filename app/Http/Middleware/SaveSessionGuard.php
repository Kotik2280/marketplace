<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaveSessionGuard
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $guard = null;

        if (Auth::guard('moder')->check()) {
            $guard = 'moder';
        } elseif (Auth::guard('web')->check()) {
            $guard = 'web';
        }

        $request->attributes->set('session_guard', $guard);

        return $response;
    }

    public function terminate(Request $request, $response)
    {
        $guard = $request->attributes->get('session_guard');

        if (!$guard || !$request->hasSession()) {
            return;
        }

        DB::table('sessions')
            ->where('id', $request->session()->getId())
            ->update(['guard' => $guard]);
    }
}