<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CookiePolicy;

class CookiePolicyController extends Controller
{
    //
    public function index()
    {
        $policies = CookiePolicy::whereNull('deleted_at')->get();

        return view('policy', compact('policies'));
    }
}
