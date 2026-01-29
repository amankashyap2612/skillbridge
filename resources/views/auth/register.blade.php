<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from html.themehour.net/edmate/sign-in.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 14 Jan 2026 10:44:41 GMT -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title -->
    <title> Edmate Learning Dashboard HTML Template</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('public/admin/assets/images/logo/favicon.png')}}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/bootstrap.min.css')}}">
    <!-- file upload -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/file-upload.css')}}">
    <!-- file upload -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/plyr.css')}}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('public/assets/css/dataTables.dataTables.min.css')}}">
    <!-- full calendar -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/full-calendar.css')}}">
    <!-- jquery Ui -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/jquery-ui.css')}}">
    <!-- editor quill Ui -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/editor-quill.css')}}">
    <!-- apex charts Css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/apexcharts.css')}}">
    <!-- calendar Css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/calendar.css')}}">
    <!-- jvector map Css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/jquery-jvectormap-2.0.5.css')}}">
    <!-- Main css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/main.css')}}">
</head> 
<body>  
  <div class="preloader">
    <div class="loader"></div>
  </div> 
<div class="side-overlay"></div> 

    <section class="auth d-flex">
        <div class="auth-left bg-main-50 flex-center p-24">
            <img src="{{asset('public/admin/assets/images/thumbs/auth-img2.png')}}" alt="">
        </div>
        <div class="auth-right py-40 px-24 flex-center flex-column">
            <div class="auth-right__inner mx-auto w-100">
                <a href="#" class="auth-right__logo">
                    <img src="{{asset('public/admin/assets/images/logo/logo.png')}}" alt="">
                </a>
                <h2 class="mb-8">Sign Up </h2>
                <p class="text-gray-600 text-15 mb-32">Please sign in to your account and start the adventure</p>
                <form action="{{ route('user_register') }}" method="POST">
                    @csrf
                    {{-- NAME --}}
                    <div class="mb-24">
                        <label class="form-label mb-8 h6">Username</label>
                        <div class="position-relative">
                            <input type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control py-11 ps-40 @error('name') is-invalid @enderror"
                                placeholder="Type your username"
                                autocomplete="off"
                                oninput="this.value = this.value.replace(/[^A-Za-z .]/g,'')">

                            <span class="position-absolute top-50 translate-middle-y ms-16 text-gray-600 d-flex">
                                <i class="ph ph-user"></i>
                            </span>
                        </div>

                        @error('name')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="mb-24">
                        <label class="form-label mb-8 h6">Email</label>
                        <div class="position-relative">
                            <input type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control py-11 ps-40 @error('email') is-invalid @enderror"
                                placeholder="Type your email address"
                                autocomplete="off">

                            <span class="position-absolute top-50 translate-middle-y ms-16 text-gray-600 d-flex">
                                <i class="ph ph-envelope"></i>
                            </span>
                        </div>

                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- PHONE --}}
                    <div class="mb-24">
                        <label class="form-label mb-8 h6">Phone</label>
                        <div class="position-relative">
                            <input type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="form-control py-11 ps-40 @error('phone') is-invalid @enderror"
                                placeholder="Type your phone number"
                                maxlength="12"
                                autocomplete="off"
                                oninput="this.value = this.value.replace(/[^0-9]/g,'')">

                            <span class="position-absolute top-50 translate-middle-y ms-16 text-gray-600 d-flex">
                                <i class="ph ph-phone"></i>
                            </span>
                        </div>

                        @error('phone')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- PASSWORD --}}
                     <div class="mb-24">
                        <label class="form-label mb-8 h6">Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control py-11 ps-40" id="current-password" placeholder="Enter Current Password" value="{{ old('password') }}" name="password">
                            <span class="toggle-password position-absolute top-50 inset-inline-end-0 me-16 translate-middle-y ph ph-eye-slash" id="#current-password"></span>
                            <span class="position-absolute top-50 translate-middle-y ms-16 text-gray-600 d-flex"><i class="ph ph-lock"></i></span>
                        </div>  
                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror

                        <span class="text-gray-900 text-15 mt-4 d-block">
                            Must be at least 8 characters
                        </span>
                    </div>

                    <button type="submit" class="btn btn-main rounded-pill w-100">
                        Sign Up
                    </button>

                    <p class="mt-32 text-gray-600 text-center">
                        Already have an account?
                        <a href="{{ route('user_login') }}" class="text-main-600">
                            Log In
                        </a>
                    </p>
                </form>

            </div>
        </div>
    </section>

        <!-- Jquery js -->
    <script src="{{asset('public/admin/assets/js/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{asset('public/admin/assets/js/boostrap.bundle.min.js')}}"></script>
    <!-- Phosphor Js -->
    <script src="{{asset('public/admin/assets/js/phosphor-icon.js')}}"></script>
    <!-- file upload -->
    <script src="{{asset('public/admin/assets/js/file-upload.js')}}"></script>
    <!-- file upload -->
    <script src="{{asset('public/admin/assets/js/plyr.js')}}"></script>
    <!-- dataTables -->
    <script src="{{asset('public/assets/js/dataTables.min.js')}}"></script>
    <!-- full calendar -->
    <script src="{{asset('public/admin/assets/js/full-calendar.js')}}"></script>
    <!-- jQuery UI -->
    <script src="{{asset('public/admin/assets/js/jquery-ui.js')}}"></script>
    <!-- jQuery UI -->
    <script src="{{asset('public/admin/assets/js/editor-quill.js')}}"></script>
    <!-- apex charts -->
    <script src="{{asset('public/admin/assets/js/apexcharts.min.js')}}"></script>
    <!-- jvectormap Js -->
    <script src="{{asset('public/admin/assets/js/jquery-jvectormap-2.0.5.min.js')}}"></script>
    <!-- jvectormap world Js -->
    <script src="{{asset('public/admin/assets/js/jquery-jvectormap-world-mill-en.js')}}"></script>

    <!-- main js -->
    <script src="{{asset('public/admin/assets/js/main.js')}}"></script>


    </body> 
</html>