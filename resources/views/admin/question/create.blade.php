@extends('admin.layouts.admin_layouts')

@section('content')
<div class="dashboard-body">

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- BREADCRUMB --}}
    <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
        <div class="breadcrumb mb-0">
            <ul class="flex-align gap-4">
                <li>
                    <a href="{{ route('dashboard') }}" class="text-gray-200 fw-normal text-15">
                        Home
                    </a>
                </li>
                <li><i class="ph ph-caret-right text-gray-400"></i></li>
                <li>
                    <span class="text-main-600 fw-normal text-15">
                        {{ isset($question) ? 'Edit Question' : 'Add Question' }}
                    </span>
                </li>
            </ul>
        </div>
    </div>

    {{-- CARD --}}
    <div class="card">
        <div class="card-header border-bottom border-gray-100">
            <h5 class="mb-0">Question Details</h5>
        </div>

        <div class="card-body">
            <form action="{{route('admin-question-store') }}"
                  method="POST">
                @csrf 

                <div class="row gy-20">

                    {{-- COURSE --}}
                    <div class="col-md-6">
                        <label class="h5 mb-8 fw-semibold">Course *</label>
                        <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                            <option value="">Select Course</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ old('course_id', $question->course_id ?? '') == $course->id ? 'selected' : '' }}>
                                    {{ $course->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- DIFFICULTY --}}
                    <div class="col-md-3">
                        <label class="h5 mb-8 fw-semibold">Difficulty *</label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="">Select</option>
                            <option value="easy" {{ old('type', $question->type ?? '') == 'easy' ? 'selected' : '' }}>Easy</option>
                            <option value="medium" {{ old('type', $question->type ?? '') == 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="hard" {{ old('type', $question->type ?? '') == 'hard' ? 'selected' : '' }}>Hard</option>
                        </select>
                        @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- MARKS --}}
                    <div class="col-md-3">
                        <label class="h5 mb-8 fw-semibold">Marks *</label>
                        <input type="number" name="marks"
                               class="form-control @error('marks') is-invalid @enderror"
                               value="{{ old('marks', $question->marks ?? 1) }}">
                        @error('marks') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- QUESTION --}}
                    <div class="col-md-12">
                        <label class="h5 mb-8 fw-semibold">Question *</label>
                        <textarea name="question" rows="3"
                            class="form-control auto-grow @error('question') is-invalid @enderror"
                            placeholder="Enter question">{{ old('question', $question->question ?? '') }}</textarea>
                        @error('question') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- OPTIONS --}}
                    @foreach(['a','b','c','d'] as $opt)
                        <div class="col-md-6">
                            <label class="h5 mb-8 fw-semibold">Option {{ strtoupper($opt) }} *</label>
                            <textarea name="option_{{ $opt }}" rows="2"
                                class="form-control auto-grow @error('option_'.$opt) is-invalid @enderror"
                                placeholder="Option {{ strtoupper($opt) }}">{{ old('option_'.$opt, $question->{'option_'.$opt} ?? '') }}</textarea>
                            @error('option_'.$opt) <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    @endforeach 
                    <div class="col-md-3">
                        <label class="h5 mb-8 fw-semibold">Correct Answer *</label>
                        <select name="correct_answer"
                                class="form-select @error('correct_answer') is-invalid @enderror">
                            <option value="">Select</option>

                            <option value="A"
                                {{ old('correct_answer', ($question->answer ?? '') == ($question->option_a ?? '') ? 'A' : '') == 'A' ? 'selected' : '' }}>
                                Option A
                            </option>
                            <option value="B"
                                {{ old('correct_answer', ($question->answer ?? '') == ($question->option_b ?? '') ? 'B' : '') == 'B' ? 'selected' : '' }}>
                                Option B
                            </option>

                            <option value="C"
                                {{ old('correct_answer', ($question->answer ?? '') == ($question->option_c ?? '') ? 'C' : '') == 'C' ? 'selected' : '' }}>
                                Option C
                            </option>

                            <option value="D"
                                {{ old('correct_answer', ($question->answer ?? '') == ($question->option_d ?? '') ? 'D' : '') == 'D' ? 'selected' : '' }}>
                                Option D
                            </option>
                        </select>

                        @error('correct_answer')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-3">
                        <label class="h5 mb-8 fw-semibold">Status *</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="1" {{ old('status', $question->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $question->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- BUTTONS --}}
                    <div class="col-md-12 text-end mt-16">
                        <a href="{{ route('admin-question-index') }}"
                           class="btn btn-outline-secondary px-20 py-9">
                            Cancel
                        </a>
                        <button type="submit"
                                class="btn btn-primary px-24 py-9">
                            {{ isset($question) ? 'Update Question' : 'Add Question' }}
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
    $('.auto-grow').each(function () {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    }).on('input', function () {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
});
</script>
@endsection
