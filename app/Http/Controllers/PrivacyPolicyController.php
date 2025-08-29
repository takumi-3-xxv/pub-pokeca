<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrivacyPolicy;

class PrivacyPolicyController extends Controller
{
    //
    public function index()
    {
        $policies = PrivacyPolicy::whereNull('deleted_at')->get();

        return view('policy', compact('policies'));
    }
}
