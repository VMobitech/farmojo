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
                                        <li><a href="{{ route('about.us') }}">About Us</a></li>
                                        <li class="active">
                                            <a>Services</a>
                                            <ul class="agri-ul">
                                                <li><a href="{{ route('market.price') }}">Market Prices</a></li>
                                                <li><a href="{{ route('trade.hub') }}">Trade Hub</a></li>
                                                <li><a href="{{ route('agri.news') }}">Agri News</a></li>
                                                <li><a href="{{ route('crop.essentials') }}">Crop Essentials</a></li>
                                                <li><a href="{{ route('agri.events') }}">Agri Events</a></li>
                                                <li class="active"><a href="{{ route('agri.guide') }}">Agri guide</a></li>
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
                    <h4 class="ph-title">Agri Events</h4>
                    <ul class="agri-ul">
                        <li><a href="{{ route('/') }}">Home</a></li>
                        <li><a class="active">Agri Events</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Page Header Section Ending Here -->
        
		
        <div class="blog-section blog-single padding-tb">
            <div class="container">
                <div class="section-wrapper">
                    <div class="row justify-content-center">
                        <div class="col-lg-9 col-12">
                            <article>
                                <div class="post-item-2">
                                    <div class="post-inner">
                                        <div class="post-thumb">
											<img src="{{ asset('frontend/assets/images/cat/agri_events.jpeg') }}" alt="blog">
										</div>

                                        <div class="post-content">
                                            <h4>Connect with fellow farmers, industry leaders, and innovators through the Agri Events page:</h4>
                                           
                                            <p class="just"><b>Exhibitions & Trade Shows:</b> Discover new equipment, seeds, and farming tools while meeting the innovators behind them.</p>
                                            <p class="just"><b>Workshops & Training: </b>Hands-on learning sessions to upskill yourself in organic farming, modern irrigation, or digital marketing for farmers.</p>
                                           
                                            <p class="just"><b>Government Awareness Programs: </b>Stay updated on subsidies, loan schemes, and policy updates that can benefit your farm.</p>
                                            <p class="just"><b>Webinars & Online Sessions: </b>Can’t attend in person? Join live or recorded online sessions featuring expert speakers and panel discussions.</p>
                                            <p class="just"><b>Community Networking: </b>Build connections with like-minded farmers and industry stakeholders to share experiences and collaborate.</p>
                                            <p class="just">Never miss a chance to learn, grow, and strengthen your farming community with Farmojo’s comprehensive Agri Events calendar.</p>
                                          
                                        </div>
                                    </div>
                                </div>
                               
                            </article>
                        </div>
                        <div class="col-lg-3 col-md-7 col-12">
                            <aside>
                               

                                <div class="widget widget-category">
    <div class="widget-header">
        <h4>Services</h4>
    </div>
    <ul class="agri-ul widget-wrapper">
        <li class="active">
            <a href="{{ route('market.price') }}" class="d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Market Prices</span>
            </a>
        </li>
        <li>
            <a href="{{ route('trade.hub') }}" class="d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Trade Hub</span>
            </a>
        </li>
        <li>
            <a href="{{ route('agri.news') }}" class="d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Agri News</span>
            </a>
        </li>
        <li>
            <a href="{{ route('crop.essentials') }}" class="d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Crop Essentials</span>
            </a>
        </li>
        <li>
            <a href="{{ route('agri.events') }}" class="active d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Agri Events</span>
            </a>
        </li>
        <li>
            <a href="{{ route('agri.guide') }}" class="d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Agri Guide</span>
            </a>
        </li>
        <li>
            <a href="{{ route('agri.export') }}" class="d-flex flex-wrap justify-content-between">
                <span><i class="icofont-double-right"></i>Agri Export</span>
            </a>
        </li>
    </ul>
</div>

                            </aside>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
		<!-- sponsor section start here -->
	
        <!-- sponsor section ending here -->
        
		<!-- footer section start here -->
		@include('frontend.layouts.footer')
        