@extends('admin.layouts.admin_layouts')
@section('content')
<div class="dashboard-body">
   <!-- Breadcrumb Start -->
   <div class="breadcrumb mb-24">
      <ul class="flex-align gap-4">
         <li><a href="index-2.html" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
         <li> <span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span> </li>
         <li><span class="text-main-600 fw-normal text-15"> Courses</span></li>
      </ul>
   </div>
   <!-- Breadcrumb End -->
   <!-- Course Tab Start -->
   <div class="card">
      <div class="card-body">
         <div class="mb-24 flex-between gap-16 flex-wrap-reverse">
            <ul class="nav nav-pills common-tab gap-20" id="pills-tab" role="tablist">
                @foreach($categories as $key => $ct)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $key == 0 ? 'active' : '' }}"
                            data-bs-toggle="pill"
                            data-bs-target="#cat-{{ $ct->id }}"
                            type="button">
                            {{ $ct->name }} ({{ $ct->courses_count }})
                        </button>
                    </li>
                @endforeach
            </ul>

            <a href="{{route('admin-create-course')}}" class="btn btn-main rounded-pill py-7 flex-align gap-4 fw-normal">
            <span class="d-flex text-md"><i class="ph ph-plus"></i></span> 
            Create New Course
            </a>
         </div>
         <div class="tab-content mt-24">

            @foreach($categories as $key => $ct)
            <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}" id="cat-{{ $ct->id }}">

                <div class="row g-20">

                    @php
                        $catCourses = $courses->where('category_id', $ct->id);
                    @endphp

                    @forelse($catCourses as $course)
                    
                    <div class="col-xxl-3 col-lg-4 col-sm-6">
                        <div class="card border border-gray-100">
                            <div class="card-body p-8">

                                <a class="bg-main-100 rounded-8 text-center mb-8 h-164 flex-center p-8">
                                    <img src="{{ asset('public/'.$course->thumbnail) }}" alt="{{ $course->title }}">
                                </a>

                                <div class="p-8">
                                    <span class="text-13 py-2 px-10 rounded-pill bg-success-50 text-success-600 mb-16">
                                        {{ $ct->name }}
                                    </span>

                                    <h5 class="mb-0">{{ $course->title }}</h5>
                                    <div class="flex-align gap-8 mt-12">
                                        <span class="text-main-600 flex-shrink-0 text-13 fw-medium">45%</span>
                                        <div class="progress w-100  bg-main-100 rounded-pill h-8" role="progressbar" aria-label="Basic example" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar bg-main-600 rounded-pill" style="width: 45%"></div>
                                        </div>
                                    </div>
                                    <div class="flex-align gap-8 flex-wrap mt-16">
                                        <img src="assets/images/thumbs/user-img3.png" class="w-32 h-32 rounded-circle object-fit-cover" alt="User Image">
                                        <div>
                                            <span class="text-gray-600 text-13">Created by <a href="profile.html" class="fw-semibold text-gray-700 hover-text-main-600 hover-text-decoration-underline">Albert James</a> </span>
                                            <div class="flex-align gap-4">
                                                <span class="text-15 fw-bold text-warning-600 d-flex"><i class="ph-fill ph-star"></i></span>
                                                <span class="text-13 fw-bold text-gray-600">4.9</span>
                                                <span class="text-13 fw-bold text-gray-600">(12k)</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-8 mt-24">
                                        <!-- Detail -->
                                        <a href="{{ route('admin.course.show', $course->slug) }}"
                                        class="btn btn-outline-main rounded-pill py-9 w-100">
                                            Details
                                        </a>

                                        <!-- Edit -->
                                        <a href="{{ route('admin.course.edit',encrypt( $course->id  )) }}"
                                        class="btn btn-main rounded-pill py-9 w-100">
                                            Edit
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                        <div class="col-12 text-center text-muted">
                            No courses found
                        </div>
                    @endforelse

                </div>
            </div>
            @endforeach

            </div>

      </div>
   </div>
   <!-- Course Tab End -->
    
</div>
@endsection