<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $category = Category::select(
        'categories.*',
            DB::raw('COUNT(courses.id) as courses_count')
        )
        ->leftJoin('courses', 'courses.category_id', '=', 'categories.id')
        ->where('categories.is_active', 1)
        ->groupBy('categories.id')
        ->orderBy('categories.id', 'desc')
        ->limit(9)
        ->get();
        
        return view('welcome',compact('category'));
    }

    public function all_categories()
    {
        $category = Category::select(
        'categories.*',
            DB::raw('COUNT(courses.id) as courses_count')
        )
        ->leftJoin('courses', 'courses.category_id', '=', 'categories.id')
        ->where('categories.is_active', 1)
        ->groupBy('categories.id')
        ->orderBy('categories.id', 'desc') 
        ->get();
        
        return view('front.courses.all_category',compact('category'));
    }


   public function courses_show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        return view('front.courses.all_courses', compact('category'));
    } 

    // public function courses_ajax(Request $request, $slug)
    // {
    //     $category = Category::where('slug', $slug)->firstOrFail();
    //     $page   = (int) $request->get('page', 1);
    //     $limit  = 6;  
    //     $search = $request->get('search');

    //     $query = Course::where('category_id', $category->id);

    //     if (!empty($search)) {
    //         $query->where(function ($q) use ($search) {
    //             $q->where('title', 'like', "%{$search}%")
    //               ->orWhere('description', 'like', "%{$search}%");
    //         });
    //     }

    //     $totalRecords = $query->count();

    //     $courses = $query
    //         ->orderBy('id', 'desc')
    //         ->skip(($page - 1) * $limit)
    //         ->take($limit)
    //         ->get();

    //     return response()->json([
    //         'data'  => $courses,
    //         'total' => $totalRecords,
    //         'limit' => $limit,
    //         'page'  => $page
    //     ]);
    // }

   public function courses_ajax(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $page   = (int) $request->get('page', 1);
        $limit  = 6;
        $search = $request->get('search');

        $query = Course::query()
            ->where('courses.category_id', $category->id) 
            ->leftJoin('users', 'users.id', '=', 'courses.update_by') 
            ->leftJoin('exam_attempts', 'exam_attempts.course_id', '=', 'courses.id')

            ->select(
                'courses.*',
                'users.name as author_name', 
                DB::raw('COUNT(DISTINCT exam_attempts.user_id) as attempt_count')
            ) 
            ->groupBy('courses.id', 'users.name'); 
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('courses.title', 'like', "%{$search}%")
                ->orWhere('courses.description', 'like', "%{$search}%");
            });
        } 
        $totalRecords = (clone $query)->get()->count();
        $courses = $query
            ->orderBy('courses.id', 'desc')
            ->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();
        return response()->json([
            'data'  => $courses,
            'total' => $totalRecords,
            'limit' => $limit,
            'page'  => $page
        ]);
    }



    public function contact()
    {
        return view('front.contact');
    }

    public function about()
    {
        return view('front.about');
    }


}
