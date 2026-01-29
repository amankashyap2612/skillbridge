@extends('admin.layouts.admin_layouts')

@section('content')
<style>
   /* Course Card Full Height */
.course-card {
    height: 100%;
}

/* Image box fixed height */
.course-image {
    height: 160px;
    padding: 12px;
}

/* Image scaling */
.course-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

/* Title spacing consistency */
.course-title {
    min-height: 48px; /* short & long titles balance */
    font-weight: 600;
}

/* Optional hover effect */
.course-card:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

</style>
<div class="dashboard-body">

    <!-- Breadcrumb -->
    <div class="breadcrumb mb-24">
        <ul class="flex-align gap-4">
            <li>
                <a href="#" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a>
            </li>
            <li>
                <span class="text-gray-500 d-flex">
                    <i class="ph ph-caret-right"></i>
                </span>
            </li>
            <li>
                <span class="text-main-600 fw-normal text-15">Category</span>
            </li>
        </ul>
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-body">

            <div class="mb-24 flex-between flex-wrap-reverse">
                <a href="{{ route('admin-course-category-create') }}"
                   class="btn btn-main rounded-pill py-7 flex-align gap-4">
                    <i class="ph ph-plus"></i>
                    Create New Category
                </a>
            </div>

            <div class="row g-20">

                @foreach($category as $ct)
                <div class="col-xxl-3 col-lg-4 col-sm-6">

                    <!-- COURSE CARD -->
                    <div class="card border border-gray-100 h-100 course-card">
                        <div class="card-body p-8 d-flex flex-column">

                            <!-- IMAGE -->
                            <div class="course-image bg-main-100 rounded-8 flex-center mb-16">
                                <img src="{{ asset('public/'.$ct->image_path) }}"
                                     alt="{{ $ct->name }}">
                            </div>

                            <!-- CONTENT -->
                            <div class="d-flex flex-column flex-grow-1 text-center">

                                <h5 class="course-title mt-8 mb-16">
                                    {{ $ct->name }}
                                </h5>

                                <!-- BUTTONS -->
                                <a  href="{{ route('admin.category.edit', encrypt($ct->id)) }}" class="btn btn-outline-main rounded-pill py-9 w-100 mt-24">Continue Classes</a>

                            </div>

                        </div>
                    </div>
                    <!-- END CARD -->

                </div>
                @endforeach

            </div>

        </div>
    </div>

</div>
@endsection
