@extends('layouts.app')
@section('content') 
<div id="mini_cart" class="min_cart_wrapper">
   <div class="cart_drawer">
      <div class="cart_top">
         <a href="#" class="cart_close"><i class="bx bx-x"></i></a>
         <h3 class="title">Courses List</h3>
         <span class="cart_number">4</span>
      </div>
   </div>
</div> 
<div id="popup_searchbox" class="popup_searchbox_wrapper">
   <div class="searchbox_drawer position-relative">
      <a href="#" class="popup_close"><i class="bx bx-x"></i></a>
      <div class="popup_searchform text-center">
         <div class="col-lg-7 mx-auto">
            <form action="#" class="position-relative" method="get">
               <input type="text" placeholder="What are you looking For?">
               <button type="submit">
               <i class="ph ph-magnifying-glass"></i> Search
               </button>
            </form>
         </div>
      </div>
   </div>
</div> 
<section class="main-banner" style="background-image: url({{ asset('public/assets/img/bg/main-banner.jpg') }});">
   <div class="container text-center">
      <div class="mbanner_content">
         <h2>{{ $category->name }}</h2>
         <p>
            <a href="{{ url('/') }}">Home</a>
            <i class="ph ph-caret-right"></i>
            {{ $category->name }}
         </p>
      </div>
   </div>
   <img src="{{ asset('assets/img/shapes/blshape.svg') }}" class="blshape" alt="">
   <img src="{{ asset('assets/img/shapes/brshape.svg') }}" class="brshape" alt="">
</section> 
<section class="courses section-padding">
   <div class="container">
      <!-- TOP BAR -->
      <div class="row align-items-center course_top mb-5">
         <div class="col-md-6 col-12 wow fadeInUp">
            <p class="ccount_result">
               Showing <span id="showingCount">0</span>
               <span>Courses</span> of
               <span id="totalCount">0</span> result
            </p>
         </div>
         <!-- SEARCH -->
         <div class="col-md-6 col-12 text-md-end wow fadeInUp">
            <div class="csearch_form">
               <form action="javascript:void(0)">
                  <input type="text"
                     class="csearch_input"
                     id="courseSearch"
                     placeholder="write topic and hit enter">
               </form>
            </div>
         </div>
      </div>
      <!-- COURSES LIST (AJAX LOAD HERE) -->
      <div class="row gy-4 course_item" id="courseContainer">
         <!-- courses will load here -->
      </div>
      <!-- PAGINATION -->
      <div class="col-12 text-center wow fadeInUp mt-4">
         <div class="post_pagination">
            <ul id="pagination"></ul>
         </div>
      </div>
   </div>
</section>
@include('layouts.footer')
@endsection
{{-- ================= JS ================= --}}
@section('js_bottom')
<script>
   jQuery(document).ready(function ($) {
   
       let currentPage = 1;
   
       function loadCourses(page = 1) {
           currentPage = page;
   
           $.ajax({
               url: "{{ url('courses/category/'.$category->slug.'/ajax') }}",
               type: "GET",
               data: {
                   page: page,
                   search: $('#courseSearch').val()
               },
               beforeSend: function () {
                   $('#courseContainer').html(
                       '<div class="col-12 text-center">Loading...</div>'
                   );
               },
               success: function (res) {
   
                   let html = '';
   
                   if (!res.data || res.data.length === 0) {
                       
                       html = '<div class="col-12 text-center">No courses found</div>';
                   } else {
                       const basePath = "{{ asset('public') }}";
                       res.data.forEach(course => {
                            html += `
                                <div class="col-lg-6 col-12 wow fadeInUp">
                                    <div class="single_course course_style5 h-100">
                                        <div class="row h-100">
                                
                                            <!-- IMAGE -->
                                            <div class="col-xl-6 col-12">
                                                <div class="course_img h-100">
                                                    <div class="ccategory">
                                                        <a href="#">{{ $category->name }}</a>
                                                    </div>
                                                    <img src="${course.thumbnail ? basePath + '/' + course.thumbnail : basePath + '/assets/img/courses/1.jpg'}" alt="">
                                                </div>
                                            </div>
                                
                                            <!-- CONTENT -->
                                            <div class="col-xl-6 col-12 d-flex">
                                                <div class="course_content d-flex flex-column w-100">
                                
                                                    <!-- RATING -->
                                                    <div class="crating_number mb-2">
                                                        <i class="fa-solid fa-star"></i>
                                                        <i class="fa-solid fa-star"></i>
                                                        <i class="fa-solid fa-star"></i>
                                                        <i class="fa-solid fa-star"></i>
                                                        <i class="fa-regular fa-star"></i>
                                                        <span>(${course.rating ?? '4.8'} / ${course.rating_count ?? '3'} Rating)</span>
                                                    </div>
                                
                                                    <!-- TITLE -->
                                                    <h3 class="mb-2">
                                                        <a href="course-details/${course.slug ?? course.id}">
                                                            ${course.title}
                                                        </a>
                                                    </h3>
                                
                                                    <!-- META -->
                                                    <div class="cmeta d-flex gap-4 mb-3">
                                                        <div class="single_meta">
                                                            <i class="fa-regular fa-user"></i>
                                                            ${course.attempt_count ?? 0} Students
                                                        </div>
                                                        <div class="single_meta">
                                                            <i class="fa-solid fa-book"></i>
                                                            ${course.lessons ?? 0} Lessons
                                                        </div>
                                                    </div>
                                
                                                    <!-- PUSH CONTENT UP -->
                                                    <div class="mt-auto">
                                                        <div class="cbtm d-flex justify-content-between align-items-center">
                                                            <div class="c_price">
                                                                ${
                                                                    course.price 
                                                                    ? '₹ ' + Number(course.price).toLocaleString('en-IN')
                                                                    : 'Free'
                                                                }
                                                            </div>
                                
                                                            <div class="c_author">
                                                                <img src="${course.author_image ?? '{{ asset('assets/img/courses/author/1.png') }}'}" alt="">
                                                                <a href="#">${course.author_name ?? 'AMAN KASHYAP'}</a>
                                                            </div>
                                                        </div>
                                
                                                        <!-- START QUIZ (END ME FIXED) -->
                                                        <div class="mt-3 text-end">
                                                            <a  target="_blank" href="{{ url('quiz/start') }}/${course.slug}"
                                                            class="btn btn-primary btn-sm">
                                                                Start Quiz
                                                            </a>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>`;   
                       });
                   }
   
                   $('#courseContainer').html(html);
   
                   // COUNTS
                   $('#showingCount').text(res.data.length);
                   $('#totalCount').text(res.total);
   
                   // PAGINATION
                   let totalPages = Math.ceil(res.total / res.limit);
                   let pagination = '';
   
                   for (let i = 1; i <= totalPages; i++) {
                       pagination += `
                        <li class="${i === currentPage ? 'active' : ''}">
                            <a href="javascript:void(0)" onclick="loadCourses(${i})">${i}</a>
                        </li>`;
                   }
                   $('#pagination').html(pagination);
               }
           });
       }
   
        window.loadCourses = loadCourses; 
       $('#courseSearch').on('keyup', function () {
           loadCourses(1);
       }); 
       loadCourses();
   });
</script>
@endsection