@extends('admin.layouts.admin_layouts')

@section('content')
<style>
/* Header */
#QuestionTable thead th {
    background: #f8fafc;
    font-weight: 600;
    border-bottom: 1px solid #e5e7eb;
}

/* Rows */
#QuestionTable tbody tr {
    border-bottom: 1px solid #f1f5f9;
}

#QuestionTable tbody tr:hover {
    background: #f8fafc;
}

/* Checkbox */
#QuestionTable input[type="checkbox"] {
    transform: scale(1.05);
}

/* Badges */
.badge {
    font-size: 12px;
    padding: 5px 8px;
    border-radius: 6px;
}

/* Search box */
.dataTables_filter input {
    border-radius: 6px;
    padding: 4px 10px;
    border: 1px solid #d1d5db;
}

/* Length dropdown */
.dataTables_length select {
    border-radius: 6px;
    padding: 4px 8px;
}
.dataTables_length,
.dataTables_filter,
.dataTables_info,
.dataTables_paginate {
    padding: 15px;
}

</style>

<div class="dashboard-body">

    <div class="d-flex justify-content-between align-items-center mb-5">
        <h5 class="fw-semibold mb-0">Question Bank</h5>

        <a href="{{ route('admin-question-create') }}"
           class="btn btn-primary btn-sm">
            <i class="fa fa-plus me-1"></i> Add Question
        </a>
    </div> 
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


    <div class="card border-0 shadow-sm ">
        <div class="card-body p-0 mt-5">

            <div class="table-responsive">
                <table id="QuestionTable" class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="40">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>Question</th>
                            <th>Answer</th>
                            <th width="90" class="text-center">Type</th>
                            <th width="110" class="text-center">Course</th>
                            <th width="90" class="text-center">Status</th>
                            <th width="90" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
@section('scripts')
<script>
$(function () {

    $('#QuestionTable').DataTable({
        processing: true,
        serverSide: true,

        responsive: false, // ❌ THIS REMOVES ARROWS
        autoWidth: false,

        ajax: "{{ route('admin-question-get') }}",

        order: [[1, 'desc']],

        columns: [
            { data: 'sn', orderable:false, searchable:false, className:'text-center' },
            { data: 'question' },
            { data: 'answer' },
            { data: 'type', className:'text-center' },
            { data: 'course_id', className:'text-center' },
            { data: 'is_active', className:'text-center' },
            { data: 'action', orderable:false, searchable:false, className:'text-center' }
        ],

        dom:
            "<'row px-3 pt-3'<'col-md-6'l><'col-md-6 text-end'f>>" +
            "<'row'<'col-12'tr>>" +
            "<'row px-3 pb-3'<'col-md-6'i><'col-md-6 text-end'p>>",

        language: {
            search: "",
            searchPlaceholder: "Search questions...",
            lengthMenu: "_MENU_ entries"
        }
    });

});
</script>
@endsection
