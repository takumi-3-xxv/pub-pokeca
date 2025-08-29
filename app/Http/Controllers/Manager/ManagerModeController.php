<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManagerModeController extends Controller
{
    //
    public function store(Request $request)
    {
        $mode = (int)$request->session()->get('manager_mode');
        $mode = 1 - $mode;
        $request->session()->put('manager_mode', $mode);

        return redirect(url()->previous());
    }
}
