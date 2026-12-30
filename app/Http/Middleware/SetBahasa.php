<?php
namespace App\Http\Middleware;
use App\Support\Bahasa;
use Closure;
use Illuminate\Http\Request;
class SetBahasa
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale(Bahasa::current());
        return $next($request);
    }
}
