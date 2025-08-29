<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tutorial;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class TutorialController extends Controller
{
    //
    public function index(Request $request)
    {
        $tutorials = Tutorial::whereNull('deleted_at')->get();

        return view('tutorial.index', compact('tutorials'));
    }

    // JavaScript用API
    public function status_js(Request $request)
    {
        Log::debug('status_js(): '.$request->idx);

        // Favoriteテーブル更新
        $status = $request->user()->tutorial_status;

        if ($request->idx >=0)
        {
            $mask = 1 << ((int)$request->idx);
            $status ^= $mask;
            $user = User::find($request->user()->id);
            if ($user)
            {
                $user->tutorial_status = $status;
                $user->save();
            }
        }

        $statuses = [];
        $count = Tutorial::whereNull('deleted_at')->count();
        for ($i=0; $i<$count; $i++)
        {
            $mask = 1 << $i;
            Log::debug($mask);
            $statuses[$i] = ($status & $mask)? 1 : 0;
        }

        $response = [
            'statuses' => $statuses,
        ];

        return json_encode($response);
    }
}
