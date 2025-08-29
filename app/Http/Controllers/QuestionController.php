<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;

class QuestionController extends Controller
{
    //
    public function index(Request $request)
    {
        if ($request->has('key_name'))
        {
            $questions = Question::whereNull('deleted_at')->where('question', 'LIKE', '%'.$request->key_name.'%')->orWhere('answer', 'LIKE', '%'.$request->key_name.'%')->get();
        }
        else
        {
            $questions = Question::whereNull('deleted_at')->get();
        }

        return view('questions.index', compact('questions', 'request'));
    }
}
