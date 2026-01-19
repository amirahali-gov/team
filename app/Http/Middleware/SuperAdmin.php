<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdmin
{

    protected $admins;

    public function __construct()
    {
        $this->admins = config('admins.administrators');
    } 

    public function handle(Request $request, Closure $next)
    {
        $logged_in = Auth::user();
        
        if (in_array(strtolower($logged_in->email), array_map('strtolower', $this->admins))){
            return $next($request);
        }
        else {
            return redirect()->route('401-Error');
        }
    }

}
