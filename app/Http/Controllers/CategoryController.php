<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $category = Category::where('update_by', auth()->id())->orderBy('id', 'desc')->get();
        return view('admin.courses.category.index',compact('category'));
    }

    public function create()
    {
        return view('admin.courses.category.create');
    }

    public function edit ($id)
    {
        $id = decrypt($id);
        $category = Category::find($id);
        if (!$category) {
            return redirect()->back()->with('error', 'Category not found');
        }
        return view('admin.courses.category.create',compact('category'));
    }


    public function store(CourseCategoryRequest $request)
    { 
        if ($request->id) {
            $category = Category::find($request->id);
            if (!$category) {
                return redirect()->back()->with('error', 'Category not found');
            }
        } else {
            $category = new Category();
        } 
        $category->name        = $request->title;
        $category->description = $request->description ?? null;
        $category->is_active   = $request->is_active;
        $category->update_by   = auth()->id();
        $category->slug        = Str::slug($request->title); 
        if ($request->hasFile('thumbnail')) { 
            if (!empty($category->image_path) && file_exists(public_path($category->image_path))) {
                unlink(public_path($category->image_path));
            }
            $image = $request->file('thumbnail');
            $filename = time() . '_' . $image->getClientOriginalName();
            $path = 'uploads/course-category/' . $filename;
            $image->move(public_path('uploads/course-category'), $filename);
            $category->image_path = $path;
        }
        $category->save();
        return redirect()->route('admin-course-category')->with('success',$request->id
            ? 'Category updated successfully' : 'Category created successfully' );

    }
}
