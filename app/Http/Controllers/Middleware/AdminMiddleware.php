<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // لو المستخدم admin يقدر يدخل
        if(auth()->check() && auth()->user()->isAdmin()) {
            return $next($request);
        }

        // أي حد تاني ممنوع
        abort(403, 'Unauthorized');
    }
}