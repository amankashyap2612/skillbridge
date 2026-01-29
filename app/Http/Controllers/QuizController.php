<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function start_quiz($slug)
    { 

        if (!Auth::check()) {
            return redirect()->route('user_login');
            // return redirect()->route('login')->with('error', 'Exam dene ke liye pehle login karein');
        }
        $course = Course::where('slug', $slug)->firstOrFail(); 
        $questions = Question::where('course_id', $course->id)
            ->where('is_active', 1)
            ->orderBy('id')  
            ->get();  
        if ($questions->isEmpty()) {
            abort(404, 'No questions found for this course');
        }
        return view('front.quiz.index', compact('course', 'questions'));
    }

}
