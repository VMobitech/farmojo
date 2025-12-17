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
									<li><i class="icofont-envelope"></i><span><a href="mailto:farmojoapp@gmail.com" style="color:#fff">farmojoapp@gmail.com</a></span></li>
									<li><a href="tel:+91 970 193 00 11" style="color:#fff"><i class="icofont-phone"></i><span>+91 970 193 00 11</span></a></li>
									
								</ul>
							</div>
						</div>
						<div class="col-lg-5 col-12">
							<div class="ht-right">
								<div class="scocial-media">
									<a href="https://www.facebook.com/profile.php?id=61576306973607" target="_blank" class="facebook"><i class="icofont-facebook"></i></a>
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
												<a href="#">Categories</a>
												<ul class="agri-ul">
													<li><a href="{{ route('market.price') }}">Market Prices</a></li>
													<li><a href="{{ route('trade.hub') }}">Trade Hub</a></li>
													<li><a href="{{ route('agri.news') }}">Agri News</a></li>
													<li><a href="{{ route('crop.essentials') }}">Crop Essentials</a></li>
													<li><a href="{{ route('agri.events') }}">Agri Events</a></li>
													<li><a href="{{ route('agri.guide') }}">Agri Guide</a></li>
												</ul>
											</li>
											<li><a href="{{ route('contact.us') }}">Contact Us</a></li>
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
      
        <section class="about-us about-page padding-abt">
        <div class="container">
				<div class="section-header wow fadeInUp" data-wow-delay="0.3s">
					<h3>Categories</h3>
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
										<a href="#"><h5>Market Prices</h5></a>
										<p>Stay up to date with real-time prices of fruits, vegetables, grains. </p>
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
										<a href="#"><h5>Trade Hub</h5></a>
										<p>A dynamic online marketplace connecting farmers directly. </p>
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
										<a href="#"><h5>Agri News</h5></a>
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
										<a href="#"><h5>Crop Essentials</h5></a>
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
										<a href="#"><h5>Agri Events</h5></a>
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
										<a href="#"><h5>Agri Guide</h5></a>
										<p>Your complete knowledge base for farming success.</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
</section>

	
		<footer class="footer-section pb-0" style="padding-top:30px">
			<div class="container">
				<div class="footer-top">
					<div class="row">
						<div class="col-xl-3 col-md-6 col-12">
							<div class="footer-item">
								<div class="footer-inner">
									<div class="footer-logo">
										<img src="{{ asset('frontend/assets/images/farmojo.png') }}" alt="footer-logo" style="width: 200px;">
									</div>

									<div class="footer-desc">
									<h5 class=""><a href="#" target="_blank" style="font-size: 20px;color: #fff;"><i class="fa fa-download white" aria-hidden="true"></i> Download Profile</a></h5>
										
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-md-6 col-12">
							<div class="footer-item footer-addtess">
								<div class="footer-inner">
									<div class="footer-title">
										<h5>Policies</h5>
									</div>
									<div class="footer-body">
										<ul class="agri-ul">
											<li>
												<div class="detalis">
													<p><a href="{{ route('/') }}" style="color:#fff">Home</a></p>
												</div>
											</li>
											<li>
												<div class="detalis">
													<p><a href="{{ route('about.us') }}" style="color:#fff">About Us</a></p>
												</div>
											</li>
											<li>
												<div class="detalis">
													<p><a href="{{ route('categories') }}" style="color:#fff">Categories</a></p>
												</div>
											</li>
											<li>
												<div class="detalis">
													<p><a href="{{ route('contact.us') }}" style="color:#fff">Contact Us</a></p>
												</div>
											</li>
										</ul>

									</div>
								</div>
							</div>
						</div>
                        <div class="col-xl-3 col-md-6 col-12">
							<div class="footer-item footer-addtess">
								<div class="footer-inner">
									<div class="footer-title">
										<h5>Location</h5>
									</div>
									<div class="footer-body">
										<ul class="agri-ul">
											<li>
												<div class="icon">
													<i class="icofont-google-map"></i>
												</div>
												<div class="detalis">
													<p>#209, 2nd floor, hive          space,
                                                white field road,
                                                kondapur, hyderabad,
                                                Telangana 500084.</p>
												</div>
											</li>
											<li>
												<div class="icon">
													<i class="icofont-phone"></i>
												</div>
												<div class="detalis">
												<a href="tel:+91 9701930011">	<p>+91 9701930011 </p></a>
												</div>
											</li>
											<li>
												<div class="icon">
													<i class="icofont-envelope"></i>
												</div>
												<div class="detalis">
													<p><a href="mailto:farmojoapp@gmail.com" style="color:#fff">farmojoapp@gmail.com</a>
</p>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						
						<div class="col-xl-3 col-md-6 col-12">
							<div class="footer-item footer-gallery">
								<div class="footer-inner">
									<div class="footer-title">
										<h5 style="place-self: center;">Follow Us</h5>
									</div>
									<div class="ht-right">
								<div class="scocial-media" style="display: flex
;">
									<a href="https://www.facebook.com/profile.php?id=61576306973607" target="_blank" class="facebook"><i class="icofont-facebook"></i></a>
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
				</div>
				<div class="footer-bottom">
					<div class="row">
						<div class="col-md-6">
						<p>Copyright © 2024-2025 Farmojo</p>
				
						</div>
						<div class="col-md-6"><p class="white center" style="color: #fff;">
                                Powered By <i class="fa fa-heart" aria-hidden="true" style="color: red;"></i>   <span><a href="https://versatileitsol.com" target="_blank" style="color: #fff;">Versatile IT Solutions.</a></span>
                                </p>
				
						</div>
						</div>
					</div>
			</div>
		</footer>
		<!-- footer section ending here -->

		<!-- scrollToTop start here -->
		<a href="#" class="scrollToTop"><i class="icofont-swoosh-up"></i><span class="pluse_1"></span><span class="pluse_2"></span></a>
		<!-- scrollToTop ending here -->

		
		<script src="{{ asset('frontend/assets/js/jquery.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/fontawesome.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/waypoints.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/bootstrap.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/swiper.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/jquery.countdown.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/jquery.counterup.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/isotope.pkgd.min.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/lightcase.js') }}"></script>
		<script src="{{ asset('frontend/assets/js/functions.js') }}"></script>

	</body>
</html>
        