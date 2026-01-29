@extends('admin.layouts.admin_layouts')

@section('content')
<div class="dashboard-body">

    {{-- ================= ALERTS ================= --}}
    @if(session('success'))
        <div class="alert alert-success mb-16">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-16">{{ session('error') }}</div>
    @endif

    {{-- ================= BREADCRUMB ================= --}}
    <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="text-gray-200 fw-normal text-15 hover-text-main-600">
                        Home
                    </a>
                </li>
                <li><i class="ph ph-caret-right text-gray-400"></i></li>
                <li>
                    <span class="text-main-600 fw-normal text-15">
                        {{ isset($course) ? 'Edit Course' : 'Create Course' }}
                    </span>
                </li>
            </ul>
        </div>
    </div>

    {{-- ================= CARD ================= --}}
    <div class="card">
        <div class="card-header border-bottom border-gray-100">
            <h5 class="mb-0">
                {{ isset($course) ? 'Edit Course' : 'Course Details' }}
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin-courses-store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                {{-- UPDATE ID --}}
                <input type="hidden" name="id" value="{{ $course->id ?? '' }}">

                <div class="row gy-20">

                    {{-- ================= TITLE ================= --}}
                    <div class="col-md-12">
                        <label class="h5 mb-8 fw-semibold">Course Title *</label>
                        <input type="text"
                               name="title"
                               class="form-control translate @error('title') is-invalid @enderror"
                               value="{{ old('title', $course->title ?? '') }}"
                               placeholder="Enter course title">

                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ================= CATEGORY ================= --}}
                    <div class="col-md-4">
                        <label class="h5 mb-8 fw-semibold">Category *</label>
                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $course->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="h5 mb-8 fw-semibold">Language *</label>
                        <select name="language"
                            id="languageSelect"
                            class="form-select @error('language') is-invalid @enderror">
                        <option value="">Select Language</option>
                        <option value="en">English</option>
                        <option value="hi">Hindi</option>
                    </select>

                        @error('language')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    {{-- ================= PRICE ================= --}}
                    <div class="col-md-4">
                        <label class="h5 mb-8 fw-semibold">Price</label>
                        <input type="number"
                               step="0.01"
                               name="price"
                               class="form-control @error('price') is-invalid @enderror"
                               value="{{ old('price', $course->price ?? '') }}"
                               placeholder="Course price">

                        @error('price')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ================= THUMBNAIL ================= --}}
                    <div class="col-md-6">
                        <label class="h5 mb-8 fw-semibold">
                            Thumbnail {{ isset($course) ? '' : '*' }}
                        </label>

                        <input type="file" name="thumbnail" class="form-control image-input @error('thumbnail') is-invalid @enderror"
                            data-preview="#thumbnailPreview">

                        @error('thumbnail')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="mt-8">
                            <img id="thumbnailPreview"
                                src="{{ !empty($course->thumbnail) ? asset('public/'.$course->thumbnail) : '' }}"
                                width="120"
                                class="rounded border"
                                style="{{ !empty($course->thumbnail) ? '' : 'display:none' }}">
                        </div>
                    </div>

                    {{-- ================= DESCRIPTION ================= --}}
                    <div class="col-md-12">
                        <label class="h5 mb-8 fw-semibold">Description</label>
                        <textarea name="description"
                                  rows="4"
                                  class="form-control translate @error('description') is-invalid @enderror"
                                  placeholder="Course description">{{ old('description', $course->description ?? '') }}</textarea>

                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- ================= BUTTONS ================= --}}
                    <div class="col-md-12 text-end mt-16">
                        <a href="{{ route('admin-create-index') }}"
                           class="btn btn-outline-main rounded-pill px-20 py-9">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-main rounded-pill px-24 py-9">
                            {{ isset($course) ? 'Update Course' : 'Create Course' }}
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(document).ready(function () {
            $(document).on('change', '.image-input', function () {  
                let input = this;
                let previewSelector = $(this).data('preview');
                let previewImg = $(previewSelector);
                if (!input.files || !input.files[0]) return;
                let reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.attr('src', e.target.result).show();
                };
                reader.readAsDataURL(input.files[0]);
            });
            
        });
</script>





@endsection 