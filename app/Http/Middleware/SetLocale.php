<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->cookie('expense_language');
        if (in_array($locale, ['en', 'mr'], true)) {
            app()->setLocale($locale);
            // Renew the preference independently of the login session.
            Cookie::queue(Cookie::forever('expense_language', $locale));
        }

        return $next($request);
    }
}
