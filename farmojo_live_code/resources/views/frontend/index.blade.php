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
										<li class="active"><a href="{{ route('/') }}">Home</a></li>
										<li><a href="{{ route('about.us') }}">About Us</a></li>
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
<style>
.lab-item {
    
    border-radius: 8px;
    padding: 20px;
    
   
}

.lab-thumb img {
    width: 50px;
    height: auto;
    
}
.mt-auto{margin-top:0px !important;}
</style>
		
        <section class="banner banner-2">
            <div class="banner-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="container">
                            <div class="banner-item">
                                <div class="banner-inner">
                                    <div class="banner-thumb">
                                        <img src="{{ asset('frontend/assets/images/slider/3.png') }}" alt="banner-slider">
                                    </div>
                                    <div class="banner-content">
                                        <h3>Farmojo</h3>
                                        <div class="banner-title">Farm to Table Freshness</div>
                                        <div class="banner-desc">Pure. Organic. Straight from Our Fields to Your Home</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="container">
                            <div class="banner-item">
                                <div class="banner-inner">
                                    <div class="banner-thumb">
                                        <img src="{{ asset('frontend/assets/images/slider/4.png') }}" alt="banner-slider">
                                    </div>
                                    <div class="banner-content">
                                        <h3>Farmojo</h3>
                                        <div class="banner-title">Smart, Sustainable Farming</div>
                                        <div class="banner-desc">Empowering Farmers with Technology & Tradition.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="container">
                            <div class="banner-item">
                                <div class="banner-inner">
                                    <div class="banner-thumb">
                                        <img src="{{ asset('frontend/assets/images/slider/5.png') }}" alt="banner-slider">
                                    </div>
                                    <div class="banner-content">
                                        <h3>Farmojo</h3>
                                        <div class="banner-title">Global Organic Reach</div>
                                        <div class="banner-desc">Grown in India. Delivered Across the World.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				<div class="banner-pagination"></div>
            </div>
        </section>
		<!-- Banner Section Ending Here -->
		<section class="about-us padding-tb">
			<!--<div class="shape-about d-none d-xl-block">-->
			<!--	<img src="assets/images/about/02.png" alt="abs-thumb">-->
			<!--</div>-->
			<div class="container">
				<div class="row">
					<div class="col-lg-6 col-12">
						<div class="about-thumb ml-about-thumb wow fadeInUp" data-wow-delay="0.4s">
							<img src="{{ asset('frontend/assets/images/gal/13.png') }}" alt="about-thumb">
						</div>
					</div>
					<div class="col-lg-6 col-12">
						<div class="section-header text-start wow fadeInUp" data-wow-delay="0.3s">
							<h3>Farmojo – Cultivating Smart Agriculture Together</h3>
							<h5>Empowering Farmers. Enabling Trade. Enhancing Lives.
</h5>
							<p style="text-align:justify">Farmojo is a next-generation Agritech platform designed to bring transparency, technology, and trust into agriculture. We connect farmers, traders, warehouse owners, and agri consultants through a seamless digital ecosystem. From real-time mandi prices to expert farming advice, and from online trading to subsidy updates, everything you need is right here — in one powerful app.</p>
						</div>
						
						<div class="text-start wow fadeInUp" data-wow-delay="0.6s">
							<a href="{{ route('about.us') }}" class="lab-btn"><span>About Us</span></a>
						</div>
					</div>
				</div>
				
			</div>
		</section>
	<section class="service-section">
            <div class="container">
                <div class="section-header" style="margin-bottom: 15px;">
					<h3>Who We Serve</h3>
				</div>
                <div class="section-wrapper">
					<div class="row justify-content-center">
    <!-- Farmers -->
    <div class="col-xl-6 col-md-6 col-12 d-flex">
        <div class="lab-item flex-fill">
            <div class="lab-inner h-100 d-flex flex-column">
                <div class="lab-thumb">
                    <img src="{{ asset('frontend/assets/images/farmer.png') }}" alt="">
                </div>
                <div class="lab-content mt-auto">
                    <h5>Farmers</h5>
                    <p>Manage your farming journey with ease:</p>
                    <ul>
                        <li>Check daily mandi prices for crops, dairy, and livestock</li>
                        <li>Sell your produce directly to verified buyers</li>
                        <li>Book warehouses and access crop-based financing</li>
                        <li>Learn organic and smart farming techniques via our Knowledge Center</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Traders -->
    <div class="col-xl-6 col-md-6 col-12 d-flex">
        <div class="lab-item flex-fill">
            <div class="lab-inner h-100 d-flex flex-column">
                <div class="lab-thumb">
                    <img src="{{ asset('frontend/assets/images/trade.png') }}" alt="">
                </div>
                <div class="lab-content mt-auto">
                    <h5>Traders</h5>
                    <p>Trade better with premium tools:</p>
                    <ul>
                        <li>Buy and sell agri products with verified listings</li>
                        <li>Access bulk deals and advanced market analytics</li>
                        <li>Connect directly with farmers and warehouse owners</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Warehouse Owners -->
    <div class="col-xl-6 col-md-6 col-12 d-flex">
        <div class="lab-item flex-fill">
            <div class="lab-inner h-100 d-flex flex-column">
                <div class="lab-thumb">
                    <img src="{{ asset('frontend/assets/images/Warehouse.png') }}" alt="">
                </div>
                <div class="lab-content mt-auto">
                    <h5>Warehouse Owners</h5>
                    <p>Make your infrastructure work smarter:</p>
                    <ul>
                        <li>List and promote your storage spaces</li>
                        <li>Offer cold/dry storage with secure, trackable booking</li>
                        <li>Link farmers to financial institutions for warehouse-based loans</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Agri Consultants -->
    <div class="col-xl-6 col-md-6 col-12 d-flex">
        <div class="lab-item flex-fill">
            <div class="lab-inner h-100 d-flex flex-column">
                <div class="lab-thumb">
                    <img src="{{ asset('frontend/assets/images/Consultants.png') }}" alt="">
                </div>
                <div class="lab-content mt-auto">
                    <h5>Agri Consultants</h5>
                    <p>Support the agri community with knowledge:</p>
                    <ul>
                        <li>Publish articles, videos, and farming guides</li>
                        <li>Organize online and offline training events</li>
                        <li>Offer personalized consultations</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

                </div>
            </div>
        </section>
		<!-- Feature Secton Start Here -->
		<section class="feature-section bg_img_1 bg_img padding-tb">
			<div class="shape-feature d-none d-xl-block">
				<img src="{{ asset('frontend/assets/images/feature/shape/01.png') }}" alt="feature-thumb" class="shape-1">
				<img src="{{ asset('frontend/assets/images/feature/shape/02.png') }}" alt="feature-thumb" class="shape-2">
				<img src="{{ asset('frontend/assets/images/feature/shape/03.png') }}" alt="feature-thumb" class="shape-3">
			</div>

			<div class="container">
				<div class="section-header wow fadeInUp" data-wow-delay="0.3s">
					<h3>Services</h3>
					<p>Discover various sections to stay informed, trade smarter, and keep up with agriculture trends.</p>
				</div>
				<div class="section-wrapper">
					<div class="row">
    <div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.4s">
        <div class="feature-item">
            <div class="feature-inner">
                <div class="feature-thumb">
                    <img src="{{ asset('frontend/assets/images/cat/1.png') }}" alt="feature">
                </div>
                <div class="feature-content">
                    <a href="{{ route('market.price') }}"><h5>Market Prices</h5></a>
                    <p>Stay up to date with real-time prices of fruits, vegetables, grains.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.5s">
        <div class="feature-item">
            <div class="feature-inner">
                <div class="feature-thumb">
                    <img src="{{ asset('frontend/assets/images/cat/2.png') }}" alt="feature">
                </div>
                <div class="feature-content">
                    <a href="{{ route('trade.hub') }}"><h5>Trade Hub</h5></a>
                    <p>A dynamic online marketplace connecting farmers directly.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.6s">
        <div class="feature-item">
            <div class="feature-inner">
                <div class="feature-thumb">
                    <img src="{{ asset('frontend/assets/images/cat/3.png') }}" alt="feature">
                </div>
                <div class="feature-content">
                    <a href="{{ route('agri.news') }}"><h5>Agri News</h5></a>
                    <p>Get the latest updates from the agriculture world.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.7s">
        <div class="feature-item">
            <div class="feature-inner">
                <div class="feature-thumb">
                    <img src="{{ asset('frontend/assets/images/cat/4.png') }}" alt="feature">
                </div>
                <div class="feature-content">
                    <a href="{{ route('crop.essentials') }}"><h5>Crop Essentials</h5></a>
                    <p>Find everything you need to grow healthy, high-yield crops.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.8s">
        <div class="feature-item">
            <div class="feature-inner">
                <div class="feature-thumb">
                    <img src="{{ asset('frontend/assets/images/cat/5.png') }}" alt="feature">
                </div>
                <div class="feature-content">
                    <a href="{{ route('agri.events') }}"><h5>Agri Events</h5></a>
                    <p>Discover and register for upcoming agricultural exhibitions.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.9s">
        <div class="feature-item">
            <div class="feature-inner">
                <div class="feature-thumb">
                    <img src="{{ asset('frontend/assets/images/cat/6.png') }}" alt="feature">
                </div>
                <div class="feature-content">
                    <a href="{{ route('agri.guide') }}"><h5>Agri Guide</h5></a>
                    <p>Your complete knowledge base for farming success.</p>
                </div>
            </div>
        </div>
    </div>
</div>

				</div>
			</div>
		</section>
		<!-- Feature Secton ending Here -->

		<!-- about section start here -->
		
		<!-- about section ending here -->

		<!-- product section start here -->
		<section class="product-section padding-tb">
			<div class="container">
				<div class="section-header wow fadeInUp" data-wow-delay="0.4s">
					<h3>Farmojo Visual Gallery</h3>
					<p>A glimpse into our journey of smart farming, sustainability, and organic practices.</p>
				</div>
				<div class="section-wrapper wow fadeInUp" data-wow-delay="0.5s">
					<!-- <ul class="agri-ul product-filter-name">
						<li data-filter="*" class="active">See All</li>
						<li data-filter=".fruits">Fruits</li>
						<li data-filter=".wheat">Wheat</li>
						<li data-filter=".vegetable">Vegetable</li>
						<li data-filter=".milk">Milk</li>
						<li data-filter=".honey">Honey</li>
					</ul> -->

					<div class="grid">
	    				<div class="product-item fruits">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/1.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">Drone Use
Smart crop spraying</span>
								</div>
		    				</div>
						</div>
						<div class="product-item wheat">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/2.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">AgriTech
Digital crop analysis</span>
								</div>
		    				</div>
						</div>
						<div class="product-item honey">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/3.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">Team Work
Field farming crew</span>
								</div>
		    				</div>
						</div>
						<div class="product-item milk">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/4.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">Ploughing
Tractor in action</span>
								</div>
		    				</div>
						</div>
						<div class="product-item wheat">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/5.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">Fruits
Freshly picked</span>
								</div>
		    				</div>
						</div>
						<div class="product-item vegetable">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/6.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">Inspection
Crop check</span>
								</div>
		    				</div>
						</div>
						<div class="product-item milk">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/7.png') }}" alt="product">
								</div>
								<div class="product-content">
								<span class="product-name">	Greenhouse
Controlled farming</span>
								</div>
		    				</div>
						</div>
						<div class="product-item vegetable">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/8.png') }}" alt="product">
								</div>
								<div class="product-content">
								<span class="product-name">	Storage
Cool & fresh</span>
								</div>
		    				</div>
						</div>
						<div class="product-item milk">
		    				<div class="product-inner">
		    					<div class="product-thumb">
		    						<img src="{{ asset('frontend/assets/images/gal/9.png') }}" alt="product">
								</div>
								<div class="product-content">
									<span class="product-name">Veggies
Farm produce</span>
								</div>
		    				</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- product section ending here -->

		<!-- agricul farm section start here -->
		<section class="agricul-farm-section padding-tb bg_img_1 bg_img ">
            <div class="container">
                <div class="section-wrapper">
                    <div class="row">
                        <div class="col-lg-7 col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="farm-left">
								<div class="agricul-farm-thumb">
									<img src="{{ asset('frontend/assets/images/export-f.png') }}" alt="agricul-farm">
								</div>
								
                            </div>
						</div>
                        <div class="col-lg-5 col-12 wow fadeInUp" data-wow-delay="0.4s">
                            <div class="farm-right">
                                <div class="section-header text-center text-lg-start">
                                    <h3>Farmojo — Growing Beyond Borders.</h3>
									<p style="text-align:justify">At Farmojo, we believe great food knows no boundaries. From humble roots in India to thriving supply hubs across the UAE and North America, our organic network is growing strong.</p>
                                    <p style="text-align:justify">We empower local farmers with global access — ensuring their harvest reaches new markets while maintaining the purity and freshness that defines us.</p>
                                    <p style="text-align:justify">Whether it’s farm-fresh produce or sustainable farming solutions, Farmojo is committed to delivering quality across continents, one crop at a time.</p>
									<!--<a href="#" class="lab-btn"><span>Read More</span></a>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
		<!-- agricul farm section ending here -->

		<!-- team member section start here -->
		<!--<section class="team-member-section padding-tb">-->
		<!--	<div class="container">-->
		<!--		<div class="section-header wow fadeInUp" data-wow-delay="0.3s">-->
		<!--			<h3>Our Farmojo Team</h3>-->
		<!--			<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>-->
		<!--		</div>-->
		<!--		<div class="section-wrapper">-->
		<!--			<div class="row">-->
		<!--				<div class="col-xl-3 col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay="0.4s">-->
		<!--					<div class="team-item">-->
		<!--						<div class="team-inner">-->
		<!--							<div class="team-thumb">-->
		<!--								<img src="assets/images/profile.png" alt="team-image">-->
		<!--							</div>-->
		<!--							<div class="team-content">-->
		<!--								<a href="#"><h5>Name</h5></a>-->
		<!--								<p></p>-->
		<!--								<div class="team-social">-->
		<!--									<a href="#" class="twitter"><i class="fab fa-twitter"></i></a>-->
		<!--									<a href="#" class="behance"><i class="fab fa-behance"></i></a>-->
		<!--									<a href="#" class="instagram"><i class="fab fa-instagram"></i></a>-->
		<!--									<a href="#" class="vimeo"><i class="fab fa-vimeo-v"></i></a>-->
		<!--									<a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>-->
		<!--								</div>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--				</div>-->
		<!--				<div class="col-xl-3 col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay="0.5s">-->
		<!--					<div class="team-item">-->
		<!--						<div class="team-inner">-->
		<!--							<div class="team-thumb">-->
		<!--								<img src="assets/images/profile.png" alt="team-image">-->
		<!--							</div>-->
		<!--							<div class="team-content">-->
		<!--								<a href="#"><h5>Name</h5></a>-->
		<!--								<p></p>-->
		<!--								<div class="team-social">-->
		<!--									<a href="#" class="twitter"><i class="fab fa-twitter"></i></a>-->
		<!--									<a href="#" class="behance"><i class="fab fa-behance"></i></a>-->
		<!--									<a href="#" class="instagram"><i class="fab fa-instagram"></i></a>-->
		<!--									<a href="#" class="vimeo"><i class="fab fa-vimeo-v"></i></a>-->
		<!--									<a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>-->
		<!--								</div>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--				</div>-->
		<!--				<div class="col-xl-3 col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay="0.6s">-->
		<!--					<div class="team-item">-->
		<!--						<div class="team-inner">-->
		<!--							<div class="team-thumb">-->
		<!--								<img src="assets/images/profile.png" alt="team-image">-->
		<!--							</div>-->
		<!--							<div class="team-content">-->
		<!--								<a href="#"><h5>Name</h5></a>-->
		<!--								<p></p>-->
		<!--								<div class="team-social">-->
		<!--									<a href="#" class="twitter"><i class="fab fa-twitter"></i></a>-->
		<!--									<a href="#" class="behance"><i class="fab fa-behance"></i></a>-->
		<!--									<a href="#" class="instagram"><i class="fab fa-instagram"></i></a>-->
		<!--									<a href="#" class="vimeo"><i class="fab fa-vimeo-v"></i></a>-->
		<!--									<a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>-->
		<!--								</div>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--				</div>-->
		<!--				<div class="col-xl-3 col-lg-4 col-sm-6 col-12 wow fadeInUp" data-wow-delay="0.7s">-->
		<!--					<div class="team-item">-->
		<!--						<div class="team-inner">-->
		<!--							<div class="team-thumb">-->
		<!--								<img src="assets/images/profile.png" alt="team-image">-->
		<!--							</div>-->
		<!--							<div class="team-content">-->
		<!--								<a href="#"><h5>Name</h5></a>-->
		<!--								<p></p>-->
		<!--								<div class="team-social">-->
		<!--									<a href="#" class="twitter"><i class="fab fa-twitter"></i></a>-->
		<!--									<a href="#" class="behance"><i class="fab fa-behance"></i></a>-->
		<!--									<a href="#" class="instagram"><i class="fab fa-instagram"></i></a>-->
		<!--									<a href="#" class="vimeo"><i class="fab fa-vimeo-v"></i></a>-->
		<!--									<a href="#" class="linkedin"><i class="fab fa-linkedin-in"></i></a>-->
		<!--								</div>-->
		<!--							</div>-->
		<!--						</div>-->
		<!--					</div>-->
		<!--				</div>-->
		<!--			</div>-->
		<!--		</div>-->
		<!--	</div>-->
		<!--</section>-->
		<!-- team member section ending here -->

		<!-- agricul farm section start here -->
		<!--<section class="agricul-fruits-section bg_img_1 bg_img">-->
  <!--          <div class="container">-->
  <!--              <div class="section-wrapper">-->
  <!--                  <div class="row flex-row-reverse align-items-center">-->
  <!--                      <div class="col-lg-6 col-12 wow fadeInUp" data-wow-delay="0.4s">-->
  <!--                          <div class="fruits-left">-->
		<!--						<div class="agricul-fruits-thumb">-->
		<!--							<img src="assets/images/farm/02.png" alt="agricul-farm">-->
		<!--						</div>-->
  <!--                          </div>-->
		<!--				</div>-->
  <!--                      <div class="col-lg-6 col-12 wow fadeInUp" data-wow-delay="0.4s">-->
  <!--                          <div class="fruits-right">-->
  <!--                              <div class="section-header text-center text-lg-start">-->
  <!--                                  <h2>Fresh Farmojo Fruits <span>in Our Store</span></h2>-->
		<!--							<p>Conveniently customize proactiv web services globally nterfaces without globally continually aggregate without globally .  </p>-->
		<!--							<a href="#" class="lab-btn"><span>Buy Now</span></a>-->
  <!--                              </div>-->
  <!--                          </div>-->
  <!--                      </div>-->
  <!--                  </div>-->
  <!--              </div>-->
  <!--          </div>-->
  <!--      </section>-->
		<!-- agricul farm section ending here -->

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
											<p style="text-align:justify">
												<span class="img-left">
													<img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quote">
												</span>
												Farmojo has been a game-changer for my farm! The market data and price tracking features have helped me make informed decisions, and the ability to communicate directly with traders has streamlined my entire sales process. It’s an essential tool for anyone in the agriculture industry.
												<span class="img-right">
													<img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quote">
												</span>
											</p>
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
											<p style="text-align:justify">
												<span class="img-left">
													<img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quote">
												</span>
												As a warehouse owner, Farmojo has simplified how I connect with both farmers and traders. The platform is easy to navigate, and the real-time updates on market trends have helped me optimize inventory and manage operations more effectively. Highly recommended!
												<span class="img-right">
													<img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quote">
												</span>
											</p>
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
											<p style="text-align:justify">
												<span class="img-left">
													<img src="{{ asset('frontend/assets/images/qute.png') }}" alt="quote">
												</span>
												I’ve been using Farmojo for a few months now, and it has completely transformed the way I do business. The ability to access up-to-date market data and make trades directly through the app has made my work much easier. I can’t imagine running my operations without it!
												<span class="img-right">
													<img src="{{ asset('frontend/assets/images/quete-left.png') }}" alt="quote">
												</span>
											</p>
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

		<!-- blog section start here -->
		<!-- <section class="blog-section padding-tb bg_img_1 bg_img">
			<div class="container">
				<div class="section-header wow fadeInUp" data-wow-delay="0.3s">
					<h3>Agricul Farm Recent Blog</h3>
					<p>Conveniently customize proactive  services leveraged interfaces without Globally </p>
				</div>
				<div class="section-wrapper">
					<div class="row justify-content-center">
						<div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.4s">
							<div class="post-item">
								<div class="post-inner">
									<div class="post-thumb">
										<a href="blog-single.html">
											<img src="assets/images/blog/01.jpg" alt="blog">
										</a>
										<div class="meta-date">
											<div class="md-pre">
												<h5>24</h5>
												<p>Aug</p>
											</div>
										</div>
									</div>
									<div class="post-content">
										<a href="blog-single.html"><h5>Tips For Ripening Your Fruits & Vegetable</h5></a>
										<div class="meta-post">
											<p><span class="admin-name">Admin <a href="#">Kh. Rasel</a></span><span class="comment-name"><a href="#">10 comments</a></span></p>
										</div>
										<div class="text-btn">
											<a href="blog-single.html">Read More</a>
										</div>   
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.5s">
							<div class="post-item">
								<div class="post-inner">
									<div class="post-thumb">
										<a href="blog-single.html">
											<img src="assets/images/blog/02.jpg" alt="blog">
										</a>
										<div class="meta-date">
											<div class="md-pre">
												<h5>25</h5>
												<p>Aug</p>
											</div>
										</div>
									</div>
									<div class="post-content">
										<a href="blog-single.html"><h5>Benefits of a Raw Food for your Health </h5></a>
										<div class="meta-post">
											<p><span class="admin-name">Admin <a href="#">Mazadul Islam</a></span><span class="comment-name"><a href="#">10 comments</a></span></p>
										</div>
										<div class="text-btn">
											<a href="blog-single.html">Read More</a>
										</div>   
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-4 col-md-6 col-12 wow fadeInUp" data-wow-delay="0.6s">
							<div class="post-item">
								<div class="post-inner">
									<div class="post-thumb">
										<a href="blog-single.html">
											<img src="assets/images/blog/03.jpg" alt="blog">
										</a>
										<div class="meta-date">
											<div class="md-pre">
												<h5>26</h5>
												<p>Aug</p>
											</div>
										</div>
									</div>
									<div class="post-content">
										<a href="blog-single.html"><h5>Superfoods You Should be Eating For Health</h5></a>
										<div class="meta-post">
											<p><span class="admin-name">Admin <a href="#">Rubal Ahmed</a></span><span class="comment-name"><a href="#">10 comments</a></span></p>
										</div>
										<div class="text-btn">
											<a href="blog-single.html">Read More</a>
										</div>   
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section> -->
		<!-- blog section ending here -->

		<!-- sponsor section start here -->
		<!--<div class="sponsor-section padding-tb">-->
		<!--	<div class="container">-->
		<!--		<div class="section-wrapper wow fadeInUp" data-wow-delay="0.4s">-->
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