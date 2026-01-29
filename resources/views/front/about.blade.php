 @extends('layouts.app')
		 <!-- Preloader -->
		
		@section('content')

		<!-- Start Mini Cart -->
		<div id="mini_cart" class="min_cart_wrapper">
			<div class="cart_drawer">
				<div class="cart_top">
					<a href="#" class="cart_close"><i class="bx bx-x"></i></a>
					<h3 class="title">Courses List</h3>
					<span class="cart_number">4</span>
				</div>
				
				<div class="mini_cart_list">
					<ul>					
						<li class="d-flex">
							<div class="thumb_img_cartmini">
								<a href="#" class="mc_img">
									<img src="{{ asset('public/assets/img/courses/1.jpg') }}" alt="">
								</a>
							</div>	
							
							<div class="product-detail">
								<h3 class="product_name_mini">
									 <a href="#">Professional Ceramic Moulding for Beginners</a>
								</h3>
								<div class="product_info">
									<div class="product_quanity"></div>
									<div class="product_price">
										<span class="price_sale">
											<span class="quantity">3 × <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span>250.00</bdi></span></span>								</span>
									</div>
								</div>
							</div>
							
							<div class="produc_remove">
								<a href="#" class="remove-product" aria-label="Remove Professional Ceramic Moulding for Beginners from cart" data-product_id="861" data-cart_item_key="f9a40a4780f5e1306c46f1c8daecee3b" data-product_sku=""><i class="bx bx-trash"></i></a>						
							</div>
						</li>		
						
										
						<li class="d-flex">
							<div class="thumb_img_cartmini">
								<a href="#" class="mc_img">
									<img src="{{ asset('public/assets/img/courses/2.jpg') }}" alt="">						
								</a>
							</div>	
							
							<div class="product-detail">
								<h3 class="product_name_mini">
									 <a href="#">
										WordPress for Beginners – Master WordPress							
									</a>
								</h3>
								<div class="product_info">
									<div class="product_quanity"></div>
									<div class="product_price">
										<span class="price_sale">
											<span class="quantity">1 × <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span>270.00</bdi></span></span>								</span>
									</div>
								</div>
							</div>
							
							<div class="produc_remove">
								<a href="#" class="remove-product"><i class="bx bx-trash"></i></a>						
							</div>
						</li>		
					</ul>
				</div>

				<div class="cart_drawer_btm">
					<div class="sub-total">
					<strong>Subtotal:</strong> <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span>1,020.00</bdi></span>	</div>

					<div class="bottom_group">
					<a href="#" class="button-viewcart">
						<span>View Cart</span>
					</a>
					<a href="#" class="button-checkout">
						<span>Checkout</span>
					</a>
					</div>
				</div>										
			</div>
		</div>			
		<!-- End Mini Cart -->		
		
		
		<!-- Start Popup Search Box -->
		<div id="popup_searchbox" class="popup_searchbox_wrapper">
			<div class="searchbox_drawer position-relative">
				<a href="#" class="popup_close"><i class="bx bx-x"></i></a>				
				<div class="popup_searchform text-center">
					<div class="col-lg-7 mx-auto">
						<form action="#" class="position-relative" method="get">
							<input type="text" placeholder="What are you looking For?">
							<button type="submit"><i class="ph ph-magnifying-glass"></i> Search</button>
						</form>
					</div>									
				</div>									
			</div>
		</div>			
		<!-- End Popup Search Box -->

		<!-- Start Main Banner -->
		<section class="main-banner" style="background-image: url({{ asset('public/assets/img/bg/main-banner.jpg') }});">
			<div class="container text-center">
				<div class="mbanner_content">
					<h2>About</h2>
					<p><a href="#">Home</a> <i class="ph ph-caret-right"></i> About</p>
				</div>
			</div>
			<img src="{{ asset('public/assets/img/shapes/blshape.svg') }}" alt="" class="blshape">
			<img src="{{ asset('public/assets/img/shapes/brshape.svg') }}" alt="" class="brshape">			
		</section>
		<!-- End Main Banner -->
		
		<section class="features section-padding">
			<div class="container">
				<div class="feature_slider owl-carousel wow fadeInUp">
					<div class="feature_item">
						<div class="ficon">
							<img src="{{ asset('public/assets/img/icons/features/clock.svg') }}" alt="">
						</div>
						<h3>Why Study At Eduplus</h3>
						<p>Aliquam arcu mauris consequat ut ante 
						sit amet iaculis suscipit ipsum 
						Praesent tempor gravida</p>
						<a href="#">Learn More..</a>
					</div>	

					<div class="feature_item">
						<div class="ficon">
							<img src="{{ asset('public/assets/img/icons/features/certificate.svg') }}" alt="">
						</div>					
						<h3>Certification Guarantee</h3>
						<p>Aliquam arcu mauris consequat ut ante 
						sit amet iaculis suscipit ipsum 
						Praesent tempor gravida</p>
						<a href="#">Learn More..</a>
					</div>		

					<div class="feature_item">
						<div class="ficon">
							<img src="{{ asset('public/assets/img/icons/features/graduation-hat.svg') }}" alt="">
						</div>
						<h3>Graduate Admission</h3>
						<p>Aliquam arcu mauris consequat ut ante 
						sit amet iaculis suscipit ipsum 
						Praesent tempor gravida</p>
						<a href="#">Learn More..</a>
					</div>		

					<div class="feature_item">
						<div class="ficon">
							<img src="{{ asset('public/assets/img/icons/features/teacher.svg') }}" alt="">
						</div>						
						<h3>Skilled Lecturers</h3>
						<p>Aliquam arcu mauris consequat ut ante 
						sit amet iaculis suscipit ipsum 
						Praesent tempor gravida</p>
						<a href="#">Learn More..</a>
					</div>
					
					<div class="feature_item">
						<div class="ficon">
							<img src="{{ asset('public/assets/img/icons/features/clock.svg') }}" alt="">
						</div>
						<h3>Why Study At Eduplus</h3>
						<p>Aliquam arcu mauris consequat ut ante 
						sit amet iaculis suscipit ipsum 
						Praesent tempor gravida</p>
						<a href="#">Learn More..</a>
					</div>					
				</div>
				
				<div class="features_btn text-center">
					<p>Trusted by The Worlds <a href="#">Best University <i class="ph ph-arrow-right"></i></a></p>
				</div>
			</div>
		</section>
		<!-- End Features -->
		
	<section class="about-us section-padding">
		<div class="container">
			<div class="row">
				<div class="col-xl-6 col-12 align-self-center wow fadeInUp">
					<div class="about-img position-relative">
						<div class="about_badge">
							<img src="{{ asset('public/assets/img/icons/graduate.svg') }}" alt="">
							<h4>Experience Advisor</h4>
						</div>
						
						<img src="{{ asset('public/assets/img/about/1.jpg') }}" class="about_img_1" alt="">
						<img src="{{ asset('public/assets/img/about/2.jpg') }}" class="about_img_2" alt="">
						<h2 class="ab_wmark">EST 1950</h2>
						
						<img src="{{ asset('public/assets/img/shapes/ab_wave.svg') }}" class="ab_top_shape aniupDown position-absolute" alt="">
						<img src="{{ asset('public/assets/img/shapes/ab_dots.svg') }}" class="ab_btm_shape position-absolute" alt="">
						<img src="{{ asset('public/assets/img/shapes/ab_shape.svg') }}" class="ab_right_shape anileftRight position-absolute" alt="">
					</div>
				</div><!-- End Col -->	

				<div class="col-xl-6 col-12 align-self-center wow fadeInUp">
					<div class="about-content position-relative">
						<div class="section-title mb30">
							<span>
								<span class="ticon">
									<img src="{{ asset('public/assets/img/icons/title-icon.svg') }}" alt=""> 
								</span> 						
								About Our Edplus				
							</span>

							<h2>We create unique digital media experiences.</h2>
							<img src="{{ asset('public/assets/img/shapes/title.svg') }}" alt="">
						</div>
						
						<p>
							At University Edplus, we are driven by the transformative power of education and the 
							limitless potential within each individual. Founded in 1971, we have remained steadfast in 
							our commitment to nurturing intellectual curiosity, promoting academic excellence, 
							cultivating a dynamic campus community.
						</p>
						
						<div class="d-flex gap-4 aitem_wrap mb-4">
							<div class="about_item">
								<img src="{{ asset('public/assets/img/icons/about/1.svg') }}" alt="">
								<h4>Our Mission</h4>
								<p>
									Magna aliquaenim minim quis 
									nostrud exercitation ulamco labor 
									is Lorem ipsum.
								</p>
							</div>							
							
							<div class="about_item">
								<img src="{{ asset('public/assets/img/icons/about/2.svg') }}" alt="">
								<h4>Our Vision</h4>
								<p>
									Magna aliquaenim minim quis 
									nostrud exercitation ulamco labor 
									is Lorem ipsum.
								</p>
							</div>
						</div>
						<a href="#" class="blue_btn">View All Program</a>
						
						<img src="{{ asset('public/assets/img/icons/about/ed_cap.svg') }}" class="ab_book_shape aniupDown position-absolute" alt="">
					</div>
				</div><!-- End Col -->
			</div>
		</div>
	</section>
	<!-- End About Us -->
		
		<!-- Start Counter Up -->
		<section class="counter-up  nmt100 position-relative z-1">
			<div class="container" >
				<div class="counter_bg" style="background-image: url({{ asset('public/assets/img/bg/counter.svg') }});" >
					<div class="row">
						<div class="col-xxl-3 col-xl-4  col-md-6 col-12 mx-xl-auto wow fadeInUp ">
							<div class="counter-item">
								<div class="coicon">
									<img src="{{ asset('public/assets/img/icons/counter/peoples.svg') }}" alt="">
								</div>
								
								<div class="ccontent">
									<h3><span class="count">118</span>k</h3>
									<span>Our Happy Students</span>
								</div>
							</div>
						</div><!-- End Col -->					
						
						<div class="col-xxl-3 col-xl-4 col-md-6 col-12 mx-xl-auto wow fadeInUp">
							<div class="counter-item">
								<div class="coicon">
									<img src="{{ asset('public/assets/img/icons/counter/graduate-hat.svg') }}" alt="">
								</div>
								
								<div class="ccontent">
									<h3><span class="count">150</span>k</h3>
									<span>Enrolled Learner</span>
								</div>
							</div>
						</div><!-- End Col -->		
						
						<div class="col-xxl-3 col-xl-4 col-md-6 col-12 mx-xl-auto wow fadeInUp">
							<div class="counter-item">
								<div class="coicon">
									<img src="{{ asset('public/assets/img/icons/counter/expert.svg') }}" alt="">
								</div>
								
								<div class="ccontent">
									<h3><span class="count">120</span>+</h3>
									<span>Expert Instructor </span>
								</div>
							</div>
						</div><!-- End Col -->			

						<div class="col-xxl-3 col-xl-4 col-md-6 col-12 mx-xl-auto wow fadeInUp d-xl-none d-xxl-block">
							<div class="counter-item">
								<div class="coicon">
									<img src="{{ asset('public/assets/img/icons/counter/satisfaction.svg') }}" alt="">
								</div>
								
								<div class="ccontent">
									<h3><span class="count">96</span>%</h3>
									<span>Satisfaction Rate </span>
								</div>
							</div>
						</div><!-- End Col -->
					</div>
				</div>
			</div>
		</section>
		<!-- End Counter Up -->

		<!-- Start Working Area -->
		<section class="working-area section-padding">
			<div class="container">
				<div class="section-title text-center wow fadeInUp">
					<span>Working Process</span>
					<h2>How It Work</h2>
					<img src="{{ asset('public/assets/img/shapes/title.svg') }}" alt="">
				</div>	

				
				<div class="video_area" style="background-image: url({{ asset('public/assets/img/video.jpg') }});">
					<div class="row wow fadeInUp">
						<div class="col-lg-6 col-md-7 align-self-center text-center">							
							<h2>Intro <br> Video</h2>
						</div>
						
						<div class="col-lg-6 col-md-5 align-self-center text-center">		
							<a href="https://www.youtube.com/watch?v=qmqjJLzoxks" class="vplay_btn"><i class="ph ph-play"></i></a>
						</div>							
					</div>	
					<img src="{{ asset('public/assets/img/shapes/dots.svg') }}" alt="" class="dot_shape anileftRight">
					<img src="{{ asset('public/assets/img/shapes/multiarrow.svg') }}" alt="" class="marrow_shape aniupDown">
				</div>
						
			</div>
		</section>
		<!-- End Working Area -->

		<!-- Start Testimonials Two -->
		<section class="testimonials-two section-padding position-relative" style="background-image: url({{ asset('public/assets/img/bg/testimonials-2.svg') }});">
			<div class="container">
				<div class="row">
					<div class="col-xl-6 col-12 wow fadeInUp">
						<div class="section-title">
							<span>Testimonials</span>
							<h2>People’s Say About Our <br>
							Edplus</h2>
							<img src="{{ asset('public/assets/img/shapes/title.svg') }}" alt="">
						</div>
					</div><!-- End Col-->
				</div>
				
				<div class="row">
					<div class="col-lg-4 col-12 text-center wow fadeInUp">
						<div class="test_badge" style="background-image: url({{ asset('public/assets/img/bg/testimonials2.jpg') }});">
							<h4>4.8</h4>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<i class="fa-solid fa-star"></i>
							<span>5 Star Rating</span>
						</div>
					</div><!-- End Col-->
					
					<div class="col-lg-8 col-12 wow fadeInUp">
						<div class="testimonial2_slider position-relative owl-carousel">			
							<div class="testimonial2_item">
								<div class="tes_top">
									<img src="{{ asset('public/assets/img/testimonials/1.png') }}" alt="">
									<div class="tes_tdes ">
										<h4>John Smith</h4>
										<span>Australia</span>
									</div>
								</div>
								
								<p>
									Duis rhoncus orci utedn metus rhoncus, non is dictum purus
									bibendum. Suspendisse id orci sit amet justo interdum hendrerit
									sagittis.            
								</p>
																
								<div class="tes_rating">
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
								</div>
								<img src="{{ asset('public/assets/img/icons/quote.svg') }}" alt="" class="quote_shape2 position-absolute">
							</div>								
							
							<div class="testimonial2_item">
								<div class="tes_top">
									<img src="{{ asset('public/assets/img/testimonials/2.png') }}" alt="">
									<div class="tes_tdes ">
										<h4>John Smith</h4>
										<span>Australia</span>
									</div>
								</div>
								
								<p>
									Duis rhoncus orci utedn metus rhoncus, non is dictum purus
									bibendum. Suspendisse id orci sit amet justo interdum hendrerit
									sagittis.            
								</p>
																
								<div class="tes_rating">
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
								</div>
								<img src="{{ asset('public/assets/img/icons/quote.svg') }}" alt="" class="quote_shape2 position-absolute">
							</div>							
							
							<div class="testimonial2_item">
								<div class="tes_top">
									<img src="{{ asset('public/assets/img/testimonials/1.png') }}" alt="">
									<div class="tes_tdes ">
										<h4>John Smith</h4>
										<span>Australia</span>
									</div>
								</div>
								
								<p>
									Duis rhoncus orci utedn metus rhoncus, non is dictum purus
									bibendum. Suspendisse id orci sit amet justo interdum hendrerit
									sagittis.            
								</p>
																
								<div class="tes_rating">
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
									<i class="fa-solid fa-star"></i>
								</div>
								<img src="{{ asset('public/assets/img/icons/quote.svg') }}" alt="" class="quote_shape2 position-absolute">
							</div>								
						
						</div>						
											
					</div><!-- End Col-->
				</div>
			</div>
		</section>
		<!-- End Testimonials Two -->

		<!-- Start Instructors -->
		<section class="instructors section-padding">
			<div class="container">
				<div class="section-title text-center wow fadeInUp">
					<span>Instructors</span>
					<h2>Our Expert Instructors</h2>
					<img src="{{ asset('public/assets/img/shapes/title.svg') }}" alt="">
				</div>
				
				<div class="instructor-slider position-relative owl-carousel wow fadeInUp">	
					<div class="teacher_item">
						<div class="teacher_image">
							<img src="{{ asset('public/assets/img/teachers/ins/1.png') }}" alt="">
							<ul class="tsocial_links">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
						
						<div class="teacher_content">
							<h4><a href="#">MD. Monaym Billah</a></h4>
							<span>English Lecturer</span>
							<div class="ins_meta">
								<span><i class="fa-solid fa-book"></i> 250 Lessons</span>
								<span><i class="fa-solid fa-graduation-cap"></i> 125 Students</span>
							</div>
						</div>
					</div>
					<!-- End instructor_item -->	

					<div class="teacher_item">
						<div class="teacher_image">
							<img src="{{ asset('public/assets/img/teachers/ins/2.png') }}" alt="">
							<ul class="tsocial_links">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
						
						<div class="teacher_content">
							<h4><a href="#">MD. Monaym Billah</a></h4>
							<span>English Lecturer</span>
							<div class="ins_meta">
								<span><i class="fa-solid fa-book"></i> 250 Lessons</span>
								<span><i class="fa-solid fa-graduation-cap"></i> 125 Students</span>
							</div>
						</div>
					</div>			
					<!-- End instructor_item -->				

					<div class="teacher_item">
						<div class="teacher_image">
							<img src="{{ asset('public/assets/img/teachers/ins/3.png') }}" alt="">
							<ul class="tsocial_links">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
						
						<div class="teacher_content">
							<h4><a href="#">MD. Monaym Billah</a></h4>
							<span>Web Developer</span>
							<div class="ins_meta">
								<span><i class="fa-solid fa-book"></i> 250 Lessons</span>
								<span><i class="fa-solid fa-graduation-cap"></i> 125 Students</span>
							</div>
						</div>
					</div>
					<!-- End instructor_item -->						

					<div class="teacher_item">
						<div class="teacher_image">
							<img src="{{ asset('public/assets/img/teachers/ins/4.png') }}" alt="">
							<ul class="tsocial_links">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
						
						<div class="teacher_content">
							<h4><a href="#">MD. Monaym Billah</a></h4>
							<span>Web Developer</span>
							<div class="ins_meta">
								<span><i class="fa-solid fa-book"></i> 250 Lessons</span>
								<span><i class="fa-solid fa-graduation-cap"></i> 125 Students</span>
							</div>
						</div>
					</div>
					<!-- End instructor_item -->
							
					<div class="teacher_item">
						<div class="teacher_image">
							<img src="{{ asset('public/assets/img/teachers/ins/1.png') }}" alt="">
							<ul class="tsocial_links">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
						
						<div class="teacher_content">
							<h4><a href="#">MD. Monaym Billah</a></h4>
							<span>Web Developer</span>
							<div class="ins_meta">
								<span><i class="fa-solid fa-book"></i> 250 Lessons</span>
								<span><i class="fa-solid fa-graduation-cap"></i> 125 Students</span>
							</div>
						</div>
					</div>
					<!-- End instructor_item -->						
				
							
					<div class="teacher_item">
						<div class="teacher_image">
							<img src="{{ asset('public/assets/img/teachers/ins/2.png') }}" alt="">
							<ul class="tsocial_links">
								<li><a href="#"><i class="fa-brands fa-facebook"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
								<li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
							</ul>
						</div>
						
						<div class="teacher_content">
							<h4><a href="#">MD. Monaym Billah</a></h4>
							<span>Web Developer</span>
							<div class="ins_meta">
								<span><i class="fa-solid fa-book"></i> 250 Lessons</span>
								<span><i class="fa-solid fa-user"></i> 125 Students</span>
							</div>
						</div>
					</div>
					<!-- End instructor_item -->
				</div>
			</div>
		</section>		
		<!-- End Instructors -->
		
		<!-- Start Client two -->
		<div class="client-two pb100">
			<div class="container">
				<div class="client_slider2 position-relative owl-carousel wow fadeInUp">
					<a href="#"><img src="{{ asset('public/assets/img/clients/1.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/2.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/3.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/4.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/5.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/1.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/2.svg') }}" alt=""></a>
					<a href="#"><img src="{{ asset('public/assets/img/clients/3.svg') }}" alt=""></a>
				</div>
			</div>
		</div>
		<!-- End Client -->

		<!-- Start CTA2 -->
		<section class="container pb100">
			<div class="row">
				<div class="col-xl-6">
					<div class="cta2 " style="background-image: url({{ asset('public/assets/img/bg/cta_bg.svg') }});">
						<div class="cta-content wow fadeInUp">							
							<h2>
								Get Free <span>Courses</span>
								<img src="{{ asset('public/assets/img/shapes/cta_line.svg') }}" class="ctitle_shape" alt="">
							</h2>
							
							<p>
								Top instructors from around the world teach<br>
								millions of student on EduPlus 
							</p>
							<a href="#" class="white_btn round_btn">Apply Now</a>
						</div>
						<img src="{{ asset('public/assets/img/cta/1.png') }}" class="cta_img" alt="">
						<img src="{{ asset('public/assets/img/shapes/ccircle.svg') }}" class="ccircle_shape" alt="">
					</div>
				</div>	<!-- End Coll -->			
				
				<div class="col-xl-6">
					<div class="cta2 color_green" style="background-image: url({{ asset('public/assets/img/bg/cta_bg.svg') }});">
						<div class="cta-content wow fadeInUp">							
							<h2>
								Become a <span>Tutor</span>
								<img src="{{ asset('public/assets/img/shapes/cta_line.svg') }}" class="ctitle_shape" alt="">
							</h2>
							
							<p>
								Top instructors from around the world teach<br>
								millions of student on EduPlus 
							</p>
							<a href="#" class="white_btn round_btn">Register Now</a>
						</div>
						<img src="{{ asset('public/assets/img/cta/2.png') }}" class="cta_img" alt="">
						<img src="{{ asset('public/assets/img/shapes/ccircle.svg') }}" class="ccircle_shape" alt="">
					</div>
				</div>
			</div>			
		</section>	
		<!-- End cta -->
		
		@include('layouts.footer')
		<!-- End Footer -->
		@endsection