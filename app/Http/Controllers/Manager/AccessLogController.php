<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\LogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AccessLogController extends Controller
{
    private function DeleteOldRecords()
    {
        $count = AccessLog::count();

        // 行数最大を超えるとき
        $del_cnt = $count - env('DB_ACCESS_LOG_MAX_RECORDS');
        Log::debug("del_cnt = $del_cnt");
        if ($del_cnt > 0)
        {
            $access_logs = AccessLog::OrderBy('id', 'desc')->get();
            foreach ($access_logs as $access_log)
            {
                $access_log->delete();
                $del_cnt--;
                if ($del_cnt <= 0)
                    break;
            }
        }

        // 古いデータ
        $access_logs = AccessLog::where('created_at', '<=', Carbon::now()->addDay(-env('DB_ACCESS_LOG_MAX_DAYS')))->get();
        foreach ($access_logs as $access_log)
        {
            $access_log->delete();
        }
    }
    //
    public function index(Request $request)
    {
        $options = [
            'showcounts'    => [
                'value'     => ['20', '30', '50', '100', '300', '1000'],
                'text'      => ['20件表示', '30件表示', '50件表示', '100件表示', '300件表示', '1000件表示'],
            ],
        ];

        // セッションがないとき
        if ($request->session()->has('access_log_cond') == false)
        {
            $request->session()->put('access_log_cond' ,[]);
        }

        // リセットしたとき
        if ($request->has('reset'))
        {
            $cond = $request->session()->get('access_log_cond');
            $cond['log_category_id'] = 0;
            $request->session()->put('access_log_cond' , $cond);
        }
    
        if ($request->has('log_category_id'))
        {
            $request->session()->put('access_log_cond' ,[
//                'sort'          => $request->sort,
                'showcounts'            => $request->showcounts,
                'log_category_id'       => $request->log_category_id,
                'show_higher_levels'    => $request->show_higher_levels?? 0,
            ]);
        }
        else
        {
            $cond = $request->session()->get('access_log_cond');
            $request->session()->put('access_log_cond' ,[
//                'sort'          => $cond['sort']?? 1,
                'showcounts'            => $cond['showcounts']?? 100,
                'log_category_id'       => $cond['log_category_id']?? 0,
                'show_higher_levels'    => $cond['show_higher_levels']?? 0,
            ]);
        }

        $cond = $request->session()->get('access_log_cond');

        // 古いレコードの削除
        $this->DeleteOldRecords();

        $query0 = AccessLog::query();
        if ($request->has('keyword'))
        {
             // 全角スペースを半角に変換
             $spaceConversion = mb_convert_kana($request->keyword, 's');

             // 単語を半角スペースで区切り、配列にする（例："山田 翔" → ["山田", "翔"]）
             $wordArraySearched = preg_split('/[\s,]+/', $spaceConversion, -1, PREG_SPLIT_NO_EMPTY);
 
 
             // 単語をループで回し、ユーザーネームと部分一致するものがあれば、$queryとして保持される
             $query_pre = null;
             foreach($wordArraySearched as $value)
             {
                $query0 = $query0->where(function($query) use($value)
                    {
                        $query = $query->orWhere('name', 'LIKE', '%'.$value.'%')
                        ->orWhere('description', 'LIKE', '%'.$value.'%')
                        ->orWhere('ip', 'LIKE', '%'.$value.'%');
//                        ->orWhere('mt_id', 'LIKE', '%'.$value.'%')
//                        ->orWhere('user-agent', 'LIKE', '%'.$value.'%');
//                        Log::debug($query->toSql());
                    }
                );                
            }
        }

        if ($cond['log_category_id'])
        {
            if ($cond['show_higher_levels'])
                $access_logs = $query0->whereNull('deleted_at')->where('log_category_id', '>=', $cond['log_category_id'])->OrderBy('id', 'desc')->paginate($cond['showcounts']);
            else
                $access_logs = $query0->whereNull('deleted_at')->where('log_category_id', $cond['log_category_id'])->OrderBy('id', 'desc')->paginate($cond['showcounts']);
        }
        else
            $access_logs = $query0->whereNull('deleted_at')->OrderBy('id', 'desc')->paginate($cond['showcounts']);

        $log_categories = LogCategory::whereNull('deleted_at')->OrderBy('id', 'desc')->get();

        return view('manager.access_log.index', compact('request', 'access_logs', 'log_categories', 'cond', 'options'));
    }

}
