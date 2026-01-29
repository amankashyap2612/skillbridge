@extends('admin.layouts.admin_layouts')

@section('content')
<div class="dashboard-body">

    <div class="breadcrumb mb-24">
        <ul class="flex-align gap-4">
            <li>
                <a href="{{ route('admin-course-index') }}"
                   class="text-gray-200 hover-text-main-600">
                   Courses
                </a>
            </li>
            <li><i class="ph ph-caret-right"></i></li>
            <li class="text-main-600">{{ $course->title }}</li>
        </ul>
    </div>

    <div class="row g-24">
        <!-- LEFT -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">

                    <img src="{{ 'public/'. $course->thumbnail
                        ? asset('public/'.$course->thumbnail)
                        : asset('assets/images/no-course.png') }}"
                        class="w-100 rounded-12 mb-16">

                    <h3 class="mb-12">{{ $course->title }}</h3>

                    <p class="text-gray-600">
                        {!! nl2br(e($course->description)) !!}
                    </p>

                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">

                    <h4 class="mb-16">Course Info</h4>

                    <ul class="list-unstyled">
                        <li class="mb-8">
                            <strong>Price:</strong>
                            ₹{{ number_format($course->price) }}
                        </li>

                        <li class="mb-8">
                            <strong>Language:</strong>
                            {{ strtoupper($course->language ?? 'NA') }}
                        </li>

                        <li class="mb-8">
                            <strong>Lessons:</strong>
                            {{ $course->lessons_count ?? 0 }}
                        </li>

                        <li class="mb-8">
                            <strong>Students:</strong>
                            {{ $course->students_count ?? 0 }}
                        </li>
                    </ul>

                    <a href="" class="btn btn-main w-100 mt-16">
                        Enroll Now
                    </a>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
