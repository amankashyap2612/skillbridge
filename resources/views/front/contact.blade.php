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
							<input type="" placeholder="What are you looking For?">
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
					<h2>Contact Us</h2>
					<p><a href="#">Home</a> <i class="ph ph-caret-right"></i> Contact Us</p>
				</div>
			</div>
			<img src="{{ asset('public/assets/img/shapes/blshape.svg') }}" alt="" class="blshape">
			<img src="{{ asset('public/assets/img/shapes/brshape.svg') }}" alt="" class="brshape">			
		</section>
		<!-- End Main Banner -->

		<!-- Start Contact Us -->
		<section class="contact-us section-padding">
			<div class="container">
				<div class="row">
					<div class="col-xl-6 wow fadeInUp">
						<div class="section-title text-start">
							<h2>We’re always excited to 
							hear <br>from you!</h2>
							<img src="{{ asset('public/assets/img/shapes/title.svg') }}" alt="">
						</div>

						<div class="contact-info">
							<div class="contact-item">
								<div class="cont_icon">
									<i class="ph ph-map-pin"></i>
								</div>
								
								<div class="cont_content">
									<h4>Address</h4>
									<p>
										Studio 89D, Riley Ford, North Michael Harber <br> 
										District, CFTE A65
									</p>
								</div>
							</div>		
							
							<div class="contact-item">
								<div class="cont_icon">
									<i class="ph ph-envelope-simple"></i>
								</div>
								
								<div class="cont_content">
									<h4>Email Address </h4>
									<p>
										<a href="mailto:support@example.com">Support @example.com</a><br>
										<a href="mailto:support@example.com">Info@example.com</a>	
									</p>
								</div>
							</div>	

							<div class="contact-item">
								<div class="cont_icon">
									<i class="ph ph-phone-call"></i>
								</div>
								
								<div class="cont_content">
									<h4>Phone Number</h4>
									<p>
										<a href="tel:support@example.com">+9902145698745</a><br>
										<a href="tel:support@example.com">+9902148746845</a>	
									</p>
								</div>
							</div>
						</div>
					</div><!-- End Col -->	

					<div class="col-xl-6">
						<div class="contact-form" style="background-image: url({{ asset('public/assets/img/bg/contact.png') }});">
							<div class="cf_title wow fadeInUp">
								<h4>Get in Touch</h4>
								<p>
									Fell free to contact with us, we don’t span your email
								</p>
							</div>
							
							<form id="contact-form" action="https://edplus-html.vercel.app/contact.php" class="wow fadeInUp">
								<input type="text" placeholder="Full Name*">
								<input type="email" placeholder="Email Address*">
								<input type="text" placeholder="Subject *">
								<textarea placeholder="Your Message*"></textarea>
								<button type="submit" class="fbtn"> Send Message <i class="ph ph-arrow-right"></i></button>
								<p class="form-message"></p>
							</form>
						</div>
					</div><!-- End Col -->
				</div>
			</div>
		</section>
		<!-- End Contact -->

		<!-- Start Google Map -->
		<div class="google-map wow fadeInUp">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56332585.7385889!2d-165.03701744999995!3d30.485160200000006!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x876b83ef1307fa1f%3A0x322f09166dd3d8e0!2sGraduate%20School%20USA!5e0!3m2!1sen!2sbd!4v1739359335347!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>			
		</div>
		<!-- End Google Map -->

		@include('layouts.footer')
		<!-- End Footer -->

		@endsection