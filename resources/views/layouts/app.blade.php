<!DOCTYPE html>
<html lang="en"> 
<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<title>Edplus - Online Education LMS HTML Template</title>	
		<!-- Favicon Icon -->
		<link rel="icon" type="image/x-icon" href="{{ asset('public/assets/img/favicon.png') }}">		
		<!-- Latest Bootstrap min CSS -->
		<link rel="stylesheet" href="{{ asset('public/assets/bootstrap/css/bootstrap.min.css')}}">		
		<!-- Google Font -->	
		<link rel="preconnect" href="https://fonts.googleapis.com/">
		<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Parkinsans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
		<!-- themify-icons CSS -->
		<link rel="stylesheet" href="{{ asset('public/assets/fonts/themify-icons.css') }}">
		<!-- line-awesome CSS -->
		<link rel="stylesheet" href="{{ asset('public/assets/css/line-awesome.css') }}">
		<!-- Box Icons CSS -->
		<link href='{{ asset('public/assets/bootstrap/css/boxicons.min.css') }}' rel='stylesheet'>
		<!-- fontawesome CSS -->
		<link rel="stylesheet" href="{{ asset('public/assets/fonts/fontawesome/css/all.css') }}">
		<!--- owl carousel Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/owlcarousel/css/owl.carousel.min.css') }}">
		<link rel="stylesheet" href="{{ asset('public/assets/owlcarousel/css/owl.theme.default.min.css') }}">	
		<!--Preloader Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/preloader.css') }}">
		<!--jquery-simple-mobilemenu Css-->	
		<link rel="stylesheet" href="{{ asset('public/assets/css/meanmenu.css') }}">	
		<!--swiper-bundle Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/swiper-bundle.min.css') }}">	
		<!--magnific-popup Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/magnific-popup.css') }}">	
		<!--animate Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/animate.css') }}">		
		<!--YouTubePopUp Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/YouTubePopUp.css') }}">	
		 <!--Slick Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/slick.css') }}">	
		<!--slick theme Css-->
		<link rel="stylesheet" href="{{ asset('public/assets/css/slick-theme.css') }}">					
		<!-- Style CSS -->
		<link rel="stylesheet" href="{{ asset('public/assets/css/style.css') }}">
		<!-- Responsive CSS -->		
		<link rel="stylesheet" href="{{ asset('public/assets/css/responsive.css') }}">		

	</head>
	
	<body>
        <div class="preloader_wrap">
			<img src="{{ asset('public/assets/img/pre_logo.svg') }}" class="pre_logo" alt="">
			<span class="preloader"></span>
		</div>
		
	   <!-- Offcanvas Area Start -->
		<div class="fix-area">
			<div class="offcanvas__info">
				<div class="offcanvas__wrapper">
					<div class="offcanvas__content">
						<div class="offcanvas__top d-flex justify-content-between align-items-center">
							<div class="offcanvas__logo">
								<a href="index.html">
									<img src="{{ asset('public/assets/img/logo.svg') }}" alt="Edplus">
								</a>
							</div>
							<div class="offcanvas__close">
								<button>
									<i class="fas fa-times"></i>
								</button>
							</div>
						</div>
						<div class="mobile-menu fix mb-3"></div>  
						<div class="sidebar_contact_info">
							<h3>Contact Info</h3>
							<hr>
							<p>
								 Duis aute irure dolor in reprehenderit in volupta velit esse cillum dolore eu fugiat nulla pariatur. excepteur sint occaecat corporis 
							</p>
							<ul class="scinof">
								<li><i class="ph ph-map-pin"></i> <span>3500 Lenox Road , GA 30326. USA</span></li>
								<li><i class="ph ph-envelope-simple"></i> <span><a href="mailto:support@example.com">support@example.com</a></span></li>
								<li><i class="ph ph-headset"></i> <span><a href="tel:+99925476854">+99925476854</a></span></li>
							</ul>
							
							<h4>Follow On: </h4>
							
							<ul class="hsidebar_social">
								<li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<div class="offcanvas__overlay"></div>
        @include('layouts.header')
        @yield('content') 
        

   
    <script src="{{ asset('public/assets/js/jquery.min.js') }}"></script>
		<!-- bootstrap.bundle js -->
		<script src="{{ asset('public/assets/bootstrap/js/bootstrap.bundle.js') }}"></script>
		<!-- jquery-simple-mobilemenu.min -->
		<script src="{{ asset('public/assets/js/jquery.meanmenu.min.js') }}"></script>
		<!-- modernizer JS -->		
		<script src="{{ asset('public/assets/js/modernizr-2.8.3.min.js') }}"></script>																	
		<!-- owl-carousel min js  -->
		<script src="{{ asset('public/assets/owlcarousel/js/owl.carousel.min.js') }}"></script>
		<!-- phosphor-icons js  -->
		<script src="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1"></script>
		<!-- waypoints -->
		<script src="{{ asset('public/assets/js/jquery.inview.min.js') }}"></script>		
		<!-- magnific-popup js -->	
		<script src="{{ asset('public/assets/js/jquery.magnific-popup.js') }}"></script>	
		<!-- swiper-bundle.min js -->	
		<script src="{{ asset('public/assets/js/swiper-bundle.min.js') }}"></script>	
		<!-- YouTubePopUp js -->		
		<script src="{{ asset('public/assets/js/YouTubePopUp.jquery.js') }}"></script>
		<!-- yvpopup-active js -->		
		<script src="{{ asset('public/assets/js/yvpopup-active.js') }}"></script>		
		<!-- Wow js -->			
		<script src="{{ asset('public/assets/js/wow.js') }}"></script>	
		<!-- Mixitup js -->
		<script src="{{ asset('public/assets/js/mixitup.min.js') }}"></script>		
		<!-- slick js -->			
		<script src="{{ asset('public/assets/js/slick.js') }}"></script>			
		<!-- scroll-top js -->			
		<script src="{{ asset('public/assets/js/scroll-top.js') }}"></script>									
		<!-- scripts js -->
		<script src="{{ asset('public/assets/js/scripts.js') }}"></script>
		<script>
			// START Recomanded
			var mixproduct = mixitup('.course_item');			
			// END Recomanded 
		</script>	
         @yield('js_bottom')	

	</body>
  
</html>
