<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{

   public function index()
    {
        $userId = auth()->id(); 
        $categories = \DB::table('categories as c')
            ->leftJoin('courses as co', function ($join) use ($userId) {
                $join->on('co.category_id', '=', 'c.id')
                    ->where('co.update_by', $userId);
            })
            ->where('c.update_by', $userId)
            ->select(
                'c.id',
                'c.name',
                \DB::raw('COUNT(co.id) as courses_count')
            )
            ->groupBy('c.id', 'c.name')
            ->orderBy('c.id', 'desc')
            ->get();
    
        $courses = Course::where('update_by', $userId)
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.courses.index', compact('categories', 'courses'));
    }


    public function detail($slug)
    {
        $course = DB::table('courses')->where('slug', $slug)->first();
        return view('admin.courses.detail', compact('course'));
    }

    public function edit($id)
    {
        $id = decrypt($id);
        $course = Course::findOrFail($id);
        $categories = Category::where('update_by', auth()->id())->orderBy('id', 'desc')->get();
        return view('admin.courses.create', compact('course','categories'));
    }


    public function create(){
        $categories = Category::where('update_by', auth()->id())->orderBy('id', 'desc')->get();
        return view('admin.courses.create', compact('categories'));
    }

    public function upload_videos()
    {
        return view('admin.courses.upload_videos');
    }

    public function store(CourseRequest $request)
    { 
        if ($request->id) {
            $course = Course::find($request->id);
            if (!$course) {
                return redirect()->back()->with('error', 'Course not found');
            }
        } else {
            $course = new Course();
            $course->students_count = 0;
            $course->update_by = auth()->id();
        } 
        $course->slug = Str::slug($request->title);
        if ($request->hasFile('thumbnail')) {
            $image = $request->file('thumbnail');
            $filename = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/courses'), $filename);
            $course->thumbnail = 'uploads/courses/'.$filename;
        }
        $course->category_id   = $request->category_id;
        $course->title         = $request->title;
        $course->description   = $request->description;
        $course->price         = $request->price;
        $course->language      = $request->language
        ;
        $course->save();

        return redirect()->back()->with('success', $request->id ? 'Course updated successfully'
                : 'Course created successfully'
            );
    }
}
