<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckBanned
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(auth()->guard('web')->check() && (auth()->guard('web')->user()->enabled == 0)){
              Auth::guard('web')->logout();

              notify()->error('حساب کابری شما توسط مدیریت بن شده است. لطفا از طریق سرور دیسکورد با مدیریت تماس بگیرید.', 'حساب کابری مسدود است.');
              return redirect()->route('login');

        }
        return $next($request);
    }
}
