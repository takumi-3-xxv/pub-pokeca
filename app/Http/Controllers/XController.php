<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Xaccount;
use App\Models\Xquote;
use Illuminate\Support\Facades\Log;

class XController extends Controller
{
    public function index(Request $request)
    {
        $xquotes = Xquote::whereNull('deleted_at')->OrderBy('name', 'desc')->paginate(100);

        return view('x.index', compact('xquotes'));
    }

    //
    public function store(Request $request)
    {
        // Xアカウントがなければ作成、あればID取得
        Log::debug('xstore()');
        $xaccount = Xaccount::whereNull('deleted_at')->where('name', $request->xaccount_name)->first();
        if (!$xaccount)
            $xaccount = Xaccount::create([
                'name'  => $request->xaccount_name,
            ]);
        
        // Xポストがなければ作成、あれば何もしない
        $xquote = Xquote::where('name', $request->xquote_name)->first();    // あえてdeleted_atを見ない
        if (!$xquote)
        {
            $xquote = Xquote::create([
                'name'          => $request->xquote_name,
                'html'          => $request->xquote_html,
                'xaccount_id'   => $xaccount->id,
            ]);
        }

        abort(500);
    }

}
