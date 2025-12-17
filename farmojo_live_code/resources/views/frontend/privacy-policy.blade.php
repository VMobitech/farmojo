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
                    <h4 class="ph-title">Privacy Policy</h4>
                    <ul class="agri-ul">
                        <li><a href="{{ route('/') }}">Home</a></li>
                        <li><a class="active">Privacy-Policy</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Page Header Section Ending Here -->
        
		<style>
		    .section-wrapper {
    max-width: 100% !important;
    padding-left: 15px; /* optional */
    padding-right: 15px; /* optional */
}


        .about-us.about-page .section-wrapper p {
            
            max-width : 100%;
        }
        
        .section-wrapper ul {
            
            padding-left : 20px;
        }
        
        .section-wrapper h4 {
    font-size: 21px;
    color: #4f8f15;
}

        .about-us.about-page .section-wrapper h5 {
    margin-bottom: 9px;
    font-size: 16px;
    color: #156806;
}
        
        .section-wrapper ul li {
            
            margin-bottom : 10px;
        }
		</style>
<!-- Privacy Policy Content Start Here -->
<section class="about-us about-page padding-abt">
    <div class="container">
        <div class="section-wrapper">
            <p><b>Effective Date:</b> [01-12-2025]</p>
            <p><b>Last Updated:</b> [01-12-2025]</p>

            <p>Farmojo (“we,” “our,” or “us”) is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our mobile application and related services (collectively, the “Service”).</p>

            <p>By using Farmojo, you agree to the terms of this Privacy Policy.</p>

            <hr>

            <h4>1. Information We Collect</h4>
            <h5>a. Personal Information</h5>
            <p>We may collect the following information when you create an account or interact with our app:</p>
            <ul>
                <li>Name</li>
                <li>Phone number / Email address</li>
                <li>Location information (only if you enable it)</li>
                <li>Profile details related to farming activities</li>
            </ul>

            <h5>b. Usage & Device Information</h5>
            <p>Automatically collected data may include:</p>
            <ul>
                <li>Device type, operating system, and unique device ID</li>
                <li>App usage statistics</li>
                <li>Log files and crash reports</li>
                <li>Cookies and similar tracking technologies</li>
            </ul>

            <h5>c. Farming & Business Data</h5>
            <p>To provide agri-tech services, we may collect:</p>
            <ul>
                <li>Crop details</li>
                <li>Farm location</li>
                <li>Purchase/sales information</li>
                <li>Preferences and interactions within the app</li>
            </ul>

            <hr>

            <h4>2. How We Use Your Information</h4>
            <ul>
                <li>Provide, operate, and maintain the Farmojo platform</li>
                <li>Improve user experience and app performance</li>
                <li>Offer personalized recommendations and agri-insights</li>
                <li>Communicate updates, alerts, or service-related messages</li>
                <li>Ensure security and prevent fraudulent activities</li>
                <li>Comply with legal and regulatory requirements</li>
            </ul>

            <hr>

            <h4>3. Sharing of Information</h4>
            <p>We do not sell your data. We may share information only in these cases:</p>
            <ul>
                <li><b>Service Providers:</b> For analytics, hosting, messaging, or customer support</li>
                <li><b>Legal Requirements:</b> If required to comply with law, regulation, or court order</li>
                <li><b>Business Transfers:</b> In case of merger, acquisition, or restructuring</li>
            </ul>
            <p>All third parties are required to follow strict confidentiality rules.</p>

            <hr>

            <h4>4. Data Storage & Security</h4>
            <p>We use industry-standard security measures to protect your data. While we strive to ensure safety, no electronic transmission is 100% secure.</p>

            <hr>

            <h4>5. Your Rights & Choices</h4>
            <p>Depending on your region, you may:</p>
            <ul>
                <li>Access the data we hold about you</li>
                <li>Request correction or deletion of personal information</li>
                <li>Opt out of marketing communications</li>
                <li>Disable location access at any time through your device settings</li>
            </ul>

            <hr>

            <h4>6. Children’s Privacy</h4>
            <p>Farmojo is not intended for children under 13. We do not knowingly collect data from minors.</p>

            <hr>

            <h4>7. Third-Party Links</h4>
            <p>Our app may contain links to external websites or services. We are not responsible for their privacy practices.</p>

            <hr>

            <h4>8. Changes to This Privacy Policy</h4>
            <p>We may update this Privacy Policy from time to time. Any changes will be posted within the app along with the updated “Effective Date.”</p>

            <hr>

            <h4>9. Contact Us</h4>
            <p>If you have any questions about this Privacy Policy, please contact us at:</p>
            <p>
                Farmojo Support<br>
                Email: support@farmojo.com<br>
                Phone: +91 9701930011<br>
            </p>
        </div>
    </div>
</section>
        
	@include('frontend.layouts.footer')
        