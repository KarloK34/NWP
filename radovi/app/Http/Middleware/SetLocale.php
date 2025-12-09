<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Provjeri sesiju za locale
        if (session()->has('locale')) {
            $locale = session('locale');
            if (in_array($locale, ['hr', 'en'])) {
                app()->setLocale($locale);
            }
        } else {
            // Ako nema locale u sesiji, koristi default iz config/app.php
            app()->setLocale(config('app.locale', 'hr'));
        }

        return $next($request);
    }
}
