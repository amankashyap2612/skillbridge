<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Models\Course;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionController extends Controller
{

    public function index()
    {
        return view('admin.question.index');  
    }

    public function get(Request $request)
    {
        $draw       = intval($request->get('draw'));
        $start      = intval($request->get("start"));
        $rowperpage = intval($request->get("length"));
        $search     = $request->get('search')['value'] ?? '';

        $query = Question::select(
                'questions.*',
                'courses.title as course_name'
            )
            ->leftJoin('courses', 'courses.id', '=', 'questions.course_id');

        $totalRecords = $query->count();

        // 🔍 Search
        if ($search != '') {
            $query->where(function ($q) use ($search) {
                $q->where('questions.question', 'like', "%$search%")
                ->orWhere('questions.answer', 'like', "%$search%")
                ->orWhere('questions.type', 'like', "%$search%")
                ->orWhere('courses.title', 'like', "%$search%");
            });
        }

        $totalRecordswithFilter = $query->count();

        $records = $query->orderBy('questions.id', 'desc')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data = [];
        $counter = $start + 1;

        foreach ($records as $record) {

            $status = $record->is_active == 1
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-danger">Inactive</span>';

            $type = '<span class="badge bg-info">'.ucfirst($record->type).'</span>';

            $course = $record->course_name
                ? '<span class="badge bg-warning text-dark">'.$record->course_name.'</span>'
                : '<span class="badge bg-secondary">N/A</span>';

            $data[] = [
                'sn' => $counter++,
                'question' => '<strong>'.e($record->question).'</strong>',
                'answer' => '<span class="text-muted">'.\Str::limit($record->answer, 70).'</span>',
                'type' => $type,
                'course_id' => $course,  
                'is_active' => $status,
                'action' => '
                    <a href="'.route('admin-question-edit', encrypt($record->id)).'"
                    class="text-primary me-2">
                        <i class="fa fa-edit"></i>
                    </a>
                    <a href="'.url('admin/question/destroy/'.encrypt($record->id)).'"
                    class="text-danger"
                    onclick="return confirm(\'Delete this question?\')">
                        <i class="fa fa-trash"></i>
                    </a>
                '
            ];
        }
        return response()->json([
            "draw" => $draw,
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data
        ]);
    }

    public function create()
    {
        $courses = Course::where('update_by', auth()->id())->orderBy('id', 'desc')->get();
        return view('admin.question.create', compact('courses'));
    }

    public function storeUpdate(StoreQuestionRequest $request)
    {
        if (!empty($request->id)) {
            $question = Question::find($request->id);

            if ($question) {
                $message = 'Question updated successfully';
            } else {
                $question = new Question();
                $message = 'Question added successfully';
            }
        } else {
            $question = new Question();
            $message = 'Question added successfully';
        } 
        $answerValue = null;

        switch ($request->correct_answer) {
            case 'A':
                $answerValue = $request->option_a;
                break;
            case 'B':
                $answerValue = $request->option_b;
                break;
            case 'C':
                $answerValue = $request->option_c;
                break;
            case 'D':
                $answerValue = $request->option_d;
                break;
        }

        $question->course_id  = $request->course_id;
        $question->question   = $request->question;
        $question->option_a   = $request->option_a;
        $question->option_b   = $request->option_b;
        $question->option_c   = $request->option_c;
        $question->option_d   = $request->option_d;
        $question->answer     = $answerValue;   
        $question->marks      = $request->marks;
        $question->type       = $request->type;
        $question->is_active  = $request->status; 
        $question->save();

        return redirect()->route('admin-question-index')->with('success', $message);
    }

    public function edit($id)
    {
        try {
            $id = decrypt($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Invalid request');
        }

        $question = Question::find($id);

        if (!$question) {
            return redirect()->back()->with('error', 'Question not found');
        }

        $courses = Course::where('update_by', auth()->id())
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.question.create', compact('question', 'courses'));
    }




    public function destroy($id)
    {
        try {
            $id = decrypt($id);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Question not found');
        }

        $question = Question::find($id);

        if (!$question) {
            return redirect()->back()->with('error', 'Question not found');
        }

        $question->delete();

        return redirect()
            ->route('admin-question-index')
            ->with('success', 'Question deleted successfully');
    }




}
