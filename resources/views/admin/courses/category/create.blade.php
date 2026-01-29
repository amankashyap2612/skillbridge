@extends('admin.layouts.admin_layouts')

@section('content')
<div class="dashboard-body"> 

    @if(session('success'))
        <div class="alert alert-success mb-16">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-16">{{ session('error') }}</div>
    @endif 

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

    <div class="card">
        <div class="card-header border-bottom border-gray-100">
            <h5 class="mb-0">
                {{ isset($course) ? 'Edit Category' : 'Create Category' }}
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin-course-category-store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="id" value="{{ $category->id ?? '' }}">

                <div class="row gy-20">

                    <div class="col-md-12">
                        <label class="h5 mb-8 fw-semibold">Title *</label>
                        <input type="text"
                               name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $category->name ?? '') }}"
                               placeholder="Enter course title">
                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div> 

                    <div class="col-md-6">
                        <label class="h5 mb-8 fw-semibold">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="">Select</option>
                            <option value="1"
                                {{ old('is_active', $category->is_active ?? '') == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0"
                                {{ old('is_active', $category->is_active ?? '') === 0 ? 'selected' : '' }}>
                                Deactive
                            </option>
                        </select>
                        @error('is_active')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div> 

                    <div class="col-md-6">
                        <label class="h5 mb-8 fw-semibold">
                            Thumbnail {{ isset($category) ? '' : '*' }}
                        </label>

                        <input type="file"
                               name="thumbnail"
                               class="form-control image-input @error('thumbnail') is-invalid @enderror"
                               data-preview="#thumbnailPreview">

                        @error('thumbnail')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="mt-8">
                            <img id="thumbnailPreview"
                                 src="{{ !empty($category->image_path) ? asset('public/' . $category->image_path) : '' }}"
                                 width="120"
                                 class="rounded border"
                                 style="{{ !empty($category->image_path) ? '' : 'display:none' }}">
                        </div>
                    </div> 

                    <div class="col-md-12 text-end mt-16">
                        <a href=" "
                           class="btn btn-outline-main rounded-pill px-20 py-9">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-main rounded-pill px-24 py-9">
                            {{ isset($category) ? 'Update Course' : 'Create Course' }}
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
$(document).on('change', '.image-input', function () {
    let input = this;
    let preview = $($(this).data('preview'));
    if (!input.files || !input.files[0]) return;

    let reader = new FileReader();
    reader.onload = e => preview.attr('src', e.target.result).show();
    reader.readAsDataURL(input.files[0]);
});
</script>
@endsection
