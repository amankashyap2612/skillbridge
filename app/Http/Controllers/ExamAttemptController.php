<?php

namespace App\Http\Controllers;

use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamAttemptController extends Controller
{
     public function submit(Request $request)
    {  
        $data = $request->validate([
            // 'exam_id' => 'required',
            'course_id' => 'required',
            // 'total_questions' => 'required',
            'attempted_questions' => 'nullable',
            'answers' => 'nullable|array',
            'stats' => 'required|array',
        ]);

        $id = ExamAttempt::insertGetId([
            'user_id' => auth()->id(),
            'exam_id' => $data['course_id'],
            'course_id' => $data['course_id'],
            'total_questions' => $data['stats']['total'],
            'attempted_questions' => $data['stats']['attempted'],
            'answers' => json_encode($data['answers'] ?? []),

            'total' => $data['stats']['total'],
            'attempted' => $data['stats']['attempted'],
            'correct' => $data['stats']['correct'],
            'wrong' => $data['stats']['wrong'],
            'unattempted' => $data['stats']['unattempted'],
            'accuracy' => $data['stats']['accuracy'],
            'percentage' => $data['stats']['percentage'],
            'performance' => $data['stats']['performance'],
        ]);

        return response()->json([
            'success' => true,
            'attempt_id' => encrypt($id)
        ]);
    }

    public function result($id)
    {
        $id = decrypt($id);
        $attempt = ExamAttempt::where('id', $id)->first(); 
        return view('front.quiz.exercise_result', compact('attempt'));
    }
}
