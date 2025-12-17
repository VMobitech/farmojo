<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Farmojo</title>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		
		<!-- google fonts -->
		<link href="../../css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&display=swap" rel="stylesheet">
		<link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/assets/images/fav.png') }}">

<link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/icofont.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/lightcase.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/swiper.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">

	</head>

	<body>
		<!-- preloader start here -->
        <!--<div class="preloader">-->
        <!--    <div class="preloader-inner">-->
        <!--        <div class="preloader-icon">-->
        <!--            <span></span>-->
        <!--            <span></span>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
		<!-- preloader ending here -->
		
		<!--search area-->
		<div class="search-input">
			<div class="search-close">
				<i class="fas fa-times"></i>
			</div>
			<form>
				<input type="text" name="text" placeholder="Search Heare">
				<button class="search-btn" type="submit">
					<i class="fas fa-search"></i>
				</button>
			</form>
		</div>
		<!-- search area -->
		
		<!-- Header section start here -->
		<header class="header-section">
			<div class="header-top bg-black d-none d-lg-block">
				<div class="container">
					<div class="row justify-content-center align-items-center">
						<div class="col-lg-7 col-12">
							<div class="ht-left">
								<ul class="agri-ul d-flex flex-wrap">
									<li><i class="icofont-envelope"></i><span><a href="mailto:support@farmojo.com" style="color:#fff">support@farmojo.com</a></span></li>
									<li><a href="tel:+91 970 193 00 11" style="color:#fff"><i class="icofont-phone"></i><span>+91 970 193 00 11</span></a></li>
									
								</ul>
							</div>
						</div>
						<div class="col-lg-5 col-12">
							<div class="ht-right">
								<div class="scocial-media">
									<a href="https://www.facebook.com/people/Farmojo/61577291338498/" target="_blank" class="facebook"><i class="icofont-facebook"></i></a>
									<a href="https://www.instagram.com/farmojo_/" target="_blank" class="instagram"><i class="icofont-instagram"></i></a>
									<a href="https://x.com/Farmojoapp" target="_blank" class="twitter"><i class="icofont-twitter"></i></a>
									<a href="https://www.linkedin.com/company/107094361/admin/dashboard/" target="_blank" target="_blank" class="linkedin"><i class="icofont-linkedin"></i></a>
									<a href="https://www.youtube.com/@Farmojo" target="_blank" class="vimeo"><i class="icofont-youtube"></i></a>
									<a href="https://in.pinterest.com/agritechapp/_profile/" target="_blank" class="pinterest"><i class="icofont-pinterest"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="header-area">
				<div class="container">
					<nav class="navbar navbar-expand-lg">
						<div class="primary-menu">
							<div class="logo">
								<a href="{{ route('/') }}">
									<img src="{{ asset('frontend/assets/images/farmojo.png') }}" alt="logo" style="width:200px">
								</a>
							</div>
							<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
								<i class="icofont-navigation-menu"></i>
							</button>
							<div class="collapse navbar-collapse" id="navbarSupportedContent">
								<div class="main-area">
									<div class="main-menu">
										<ul class="agri-ul">
											<li><a href="{{ route('/') }}">Home</a></li>
											<li class="active"><a href="{{ route('about.us') }}">About Us</a></li>
											<li>
												<a>Services</a>
												<ul class="agri-ul">
													<li><a href="{{ route('market.price') }}">Market Prices</a></li>
													<li><a href="{{ route('trade.hub') }}">Trade Hub</a></li>
													<li><a href="{{ route('agri.news') }}">Agri News</a></li>
													<li><a href="{{ route('crop.essentials') }}">Crop Essentials</a></li>
													<li><a href="{{ route('agri.events') }}">Agri Events</a></li>
													<li><a href="{{ route('agri.guide') }}">Agri guide</a></li>
													<li><a href="{{ route('agri.export') }}">Agri Exports</a></li>
												</ul>
											</li>
										</ul>

									</div>
									<div class="header-btn">
										<a href="{{ route('contact.us') }}" class="lab-btn"><span>Get in Touch</span></a>
									</div>
								</div>
							</div>
						</div>
					</nav>
				</div>
			</div>
		</header>
        <!-- Header section ending here -->

        <!-- Page Header Section Start Here -->
        <section class="page-header bg_img padding-tb">
            <div class="overlay"></div>
            <div class="container">
                <div class="page-header-content-area">
                    <h4 class="ph-title">About Us</h4>
                    <ul class="agri-ul">
                        <li><a href="{{ route('/') }}">Home</a></li>
                        <li><a class="active">About Us</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Page Header Section Ending Here -->
        
		<!-- about section start here -->
		<section class="about-us about-page padding-abt">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6 col-12">
						<div class="about-thumb">
							<img src="{{ asset('frontend/assets/images/gal/13.png') }}" alt="about-thumb">
						</div>
					</div>
					<div class="col-lg-6 col-12">
						<div class="section-wrapper">
                            <h3>Rooted in Nature. Growing with Purpose.</h3>
                            
							<p style="text-align:justify">Farming isn’t just a profession — it’s a way of life. At Farmojo, we honor this legacy by blending age-old agricultural wisdom with cutting-edge agri-tech. Our mission is simple: make farming profitable, sustainable, and transparent for everyone.</p>
							<p style="text-align:justify">Founded to bridge the gap between nature and nourishment, we’re reimagining agriculture with digital tools, community collaboration, and organic principles. Every seed we plant is a promise — to nurture health, restore balance, and uplift those who feed the world.</p>
                            
						</div>
						<div class="">
				   
				    </div>
					</div>
				</div>
				
				<div class="row align-items-center" style="padding-top:10px">
					<div class="col-md-6">
					     <h4>💡 Our Vision</h4>
				<p style="text-align:justify">We envision a future where agriculture is not only productive but also restorative — a world where technology and tradition work together in harmony.</p>
			
				<ul>
				    <li>Organic food becomes the everyday norm.</li>
				    <li>Farmers lead as innovators and stewards of the environment.</li>
				    <li>Farming rejuvenates the Earth, not exhausts it.</li>
				    <p>At Farmojo, we strive to be a global example of sustainable agriculture — creating food systems that are transparent, traceable, and responsible toward people and the planet.
</p>
				</ul>
						
                    </div>
                    <div class="col-lg-6 col-12">
						<div class="about-thumb">
							<img src="{{ asset('frontend/assets/images/vision.png') }}" alt="about-thumb">
						</div>
					</div>
					</div>
					<div class="row align-items-center" style="padding-top:10px">
					     <div class="col-lg-6 col-12">
						<div class="about-thumb">
							<img src="{{ asset('frontend/assets/images/mission2.png') }}" alt="about-thumb">
						</div>
					</div>
					<div class="col-md-6">
					    <h4>🌱 Our Mission</h4>
						<p>Our mission is to redefine Indian agriculture through innovation, inclusion, and integrity — making farming more rewarding and food more responsible.</p>
						<h6>Our mission is built on three pillars:</h6>
						<ul>
						    <li><b>Foster Organic Culture</b>
Inspire both farmers and consumers to choose chemical-free, nature-based practices through education and awareness.
</li>
						    <li><b>Empower Farmers</b>
Equip farmers with the data, tools, training, and fair market access they need to thrive in a modern, digital economy.</li>
						    <li><b>Ensure Safe Food for All</b>
Deliver residue-free, ethically grown food that nurtures health and supports a cleaner, greener food chain — from seed to table.</li>
						    
						</ul>
					
                    </div>
					
</div>
<div class="row align-items-center">
    <div class="col-lg-6 col-12">
						<div class="section-wrapper">
                            	<h4>🌍 Our Core Values</h4>
						<p style="text-align:justify">Our values are the root system that keeps us grounded and growing — guiding every decision we make and every relationship we build.</p>
						<ul>
						<li><b>Sustainability</b>
We design every process to preserve nature — from soil to supply chain — while reducing waste and emissions.
</li>
						<li> <b>Transparency</b>
We share openly — whether it’s pricing, sourcing, or farming methods — so users always know what they’re getting and why.
</li>
						<li><b>Integrity</b>
We commit to the highest standards in ethics, quality, and service — because trust is the foundation of our ecosystem.</li>

</ul>
                            
						</div>
						<div class="">
				   
				    </div>
					</div>
					<div class="col-lg-6 col-12">
						<div class="about-thumb">
							<img src="{{ asset('frontend/assets/images/values1.png') }}" alt="about-thumb">
						</div>

					</div>
					
				</div>
			</div>
		</section>
        <!-- about section ending here -->
        
        <!-- counter up section start here -->
		<div class="counterup-section padding-tb bg_counter bg_img">
			<div class="overlay"></div>
			<div class="container">
				<div class="section-wrapper">
					<div class="row justify-content-center">
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="counter-item">
								<div class="counter-inner">
									<div class="counter-thumb">
										<img src="{{ asset('frontend/assets/images/counter/01.png') }}" alt="counter">
									</div>
									<div class="counter-content">
										<h3 class="count-number">5050</h3>
										<p class="count-title">Organic Tomato</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="counter-item">
								<div class="counter-inner">
									<div class="counter-thumb">
										<img src="{{ asset('frontend/assets/images/counter/02.png') }}" alt="counter">
									</div>
									<div class="counter-content">
										<h3 class="count-number">6200</h3>
										<p class="count-title">Organic Blueberry</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="counter-item">
								<div class="counter-inner">
									<div class="counter-thumb">
										<img src="{{ asset('frontend/assets/images/counter/03.png') }}" alt="counter">
									</div>
									<div class="counter-content">
										<h3 class="count-number">8100</h3>
										<p class="count-title">Organic Orange</p>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6 col-12">
							<div class="counter-item">
								<div class="counter-inner">
									<div class="counter-thumb">
										<img src="{{ asset('frontend/assets/images/counter/04.png') }}" alt="counter">
									</div>
									<div class="counter-content">
										<h3 class="count-number">6300</h3>
										<p class="count-title">Organic Carrot</p>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
		<!-- counter up section ending here -->

		<!-- Histori section Start here -->
		<!-- <section class="history-section padding-tb pb-0">
			<div class="container">
				<div class="section-header text-start">
					<h3>History</h3>
					<h3>25 Years Agricul Farm Traditions</h3>
				</div>
				<div class="section-wrapper">
					<div class="history-item">
						<div class="history-inner">
							<div class="history-thumb">
								<img src="assets/images/history/01.jpg" alt="history">
							</div>
							<div class="history-content">
								<div class="hc-left">
									<h3>Since</h3>
									<h2>1995</h2>
								</div>
								<div class="hc-right">
									<p>Continually productize compelling elated them setting up to website with all theme imperdienttmolestieo continually productiz compellin quality for packedq for packed with all elated themes setting up to website and creating pages compellin  quality for packed with all elated themes setting website.Continually productize compelling quality elated them website with all them imp creating pages compelling quality for packed with all elated themes setting up to website .</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section> -->
		<!-- Histori section ending here -->

		<!-- testimonial section start here -->
		<section class="testimonial-section padding-tb">
			<div class="container">
				<div class="section-header wow fadeInUp" data-wow-delay="0.3s">
					<h4>Stories from Our Network </h4>
					<p>From smallholder farmers to large-scale retailers, our partners and beneficiaries trust Farmojo for reliable service, quality organic produce, and a seamless farm-to-market experience. These are their voices — the real impact of Farmojo in action.</p>
					
				</div>
				<div class="section-wrapper wow fadeInUp" data-wow-delay="0.4s">
					<div class="testi-slider">
						<div class="swiper-wrapper">
							<div class="swiper-slide">
								<div class="testi-item">
									<div class="testi-inner">
										<div class="testi-head">
											<div class="testi-thumb">
												<img src="{{ asset('frontend/assets/images/profile.png') }}" alt="testimonial">
											</div>
											<div class="testi-clients">
												<h5>Ravi Kumar</h5>
												<p>Farmer</p>
												<div class="rating">
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="far fa-star"></i>
												</div>
											</div>
										</div>
										<div class="testi-body">
											<p style="text-align:justify"><span class="img-left"><img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quete"></span>Farmojo has been a game-changer for my farm! The market data and price tracking features have helped me make informed decisions, and the ability to communicate directly with traders has streamlined my entire sales process. It’s an essential tool for anyone in the agriculture industry.”<span class="img-right"><img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quete"></span></p>
										</div>
									</div>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="testi-item">
									<div class="testi-inner">
										<div class="testi-head">
											<div class="testi-thumb">
												<img src="{{ asset('frontend/assets/images/profile.png') }}" alt="testimonial">
											</div>
											<div class="testi-clients">
												<h5>Sneha Verma</h5>
												<p>Warehouse Owner</p>
												<div class="rating">
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="far fa-star"></i>
												</div>
											</div>
										</div>
										<div class="testi-body">
											<p style="text-align:justify"><span class="img-left"><img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quete"></span>As a warehouse owner, Farmojo has simplified how I connect with both farmers and traders. The platform is easy to navigate, and the real-time updates on market trends have helped me optimize inventory and manage operations more effectively. Highly recommended!<span class="img-right"><img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quete"></span></p>
										</div>
									</div>
								</div>
							</div>
							<div class="swiper-slide">
								<div class="testi-item">
									<div class="testi-inner">
										<div class="testi-head">
											<div class="testi-thumb">
												<img src="{{ asset('frontend/assets/images/profile.png') }}" alt="testimonial">
											</div>
											<div class="testi-clients">
											<h5>Pooja Reddy</h5>
												<p>Trader</p>
												<div class="rating">
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
													<i class="fas fa-star"></i>
												</div>
											</div>
										</div>
										<div class="testi-body">
											<p style="text-align:justify"><span class="img-left"><img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quete"></span>I’ve been using Farmojo for a few months now, and it has completely transformed the way I do business. The ability to access up-to-date market data and make trades directly through the app has made my work much easier. I can’t imagine running my operations without it!<span class="img-right"><img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quete"></span></p>
										</div>
									</div>
								</div>
							</div>
							<div class="swiper-slide">
							<div class="testi-item">
								<div class="testi-inner">
									<div class="testi-head">
										<div class="testi-thumb">
											<img src="{{ asset('frontend/assets/images/profile.png') }}" alt="testimonial">
										</div>
										<div class="testi-clients">
											<h5>Mohammed Ali</h5>
											<p>Agri Consultant</p>
											<div class="rating">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
											</div>
										</div>
									</div>
									<div class="testi-body">
										<p style="text-align:justify">
											<span class="img-left">
												<img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quote">
											</span>
											Farmojo has been instrumental in connecting me with potential clients. The educational resources are especially valuable, and they have helped me gain new insights on how to better manage my agricultural business. This app is a must-have for anyone in the agri-business.
											<span class="img-right">
												<img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quote">
											</span>
										</p>
									</div>
								</div>
							</div>
						</div>

						</div>
					</div>
				</div>
			</div>
		</section>
        <!-- testimonial section ending here -->
        
		<!-- sponsor section start here -->
		<!--<div class="sponsor-section bg-sopnsor1 padding-tb">-->
		<!--	<div class="container">-->
		<!--		<div class="section-wrapper">-->
		<!--			<div class="sponsor-slider">-->
		<!--				<div class="swiper-wrapper">-->
		<!--					<div class="swiper-slide">-->
		<!--						<div class="sponsor-item">-->
		<!--							<div class="sponsor-thumb">-->
		<!--								<a href="#"><img src="assets/images/sponsor/01.png" alt="sponsor"></a>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--					<div class="swiper-slide">-->
		<!--						<div class="sponsor-item">-->
		<!--							<div class="sponsor-thumb">-->
		<!--								<a href="#"><img src="assets/images/sponsor/02.png" alt="sponsor"></a>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--					<div class="swiper-slide">-->
		<!--						<div class="sponsor-item">-->
		<!--							<div class="sponsor-thumb">-->
		<!--								<a href="#"><img src="assets/images/sponsor/03.png" alt="sponsor"></a>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--					<div class="swiper-slide">-->
		<!--						<div class="sponsor-item">-->
		<!--							<div class="sponsor-thumb">-->
		<!--								<a href="#"><img src="assets/images/sponsor/04.png" alt="sponsor"></a>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--					<div class="swiper-slide">-->
		<!--						<div class="sponsor-item">-->
		<!--							<div class="sponsor-thumb">-->
		<!--								<a href="#"><img src="assets/images/sponsor/05.png" alt="sponsor"></a>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--				</div>-->
		<!--			</div>-->
		<!--		</div>-->
		<!--	</div>-->
		<!--</div>-->
        <!-- sponsor section ending here -->
        
	@include('frontend.layouts.footer')
        