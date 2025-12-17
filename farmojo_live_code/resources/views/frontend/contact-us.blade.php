<style>
.contact-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    padding: 20px;
    border: 1px solid #eee;
    background-color: #fff;
    text-align: center;
}

.contac-top .row > div {
    display: flex;
}

.contact-details p,
.contact-details a {
    margin: 0;
}

</style>

@php
    $contactData = session('contact_data', []);
@endphp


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
                                        <li>
                                            <a>Services</a>
                                            <ul class="agri-ul">
                                                <li><a href="{{ route('market.price') }}">Market Prices</a></li>
                                                <li><a href="{{ route('trade.hub') }}">Trade Hub</a></li>
                                                <li><a href="{{ route('agri.news') }}">Agri News</a></li>
                                                <li><a href="{{ route('crop.essentials') }}">Crop Essentials</a></li>
                                                <li><a href="{{ route('agri.events') }}">Agri Events</a></li>
                                                <li><a href="{{ route('agri.guide') }}">Agri Guide</a></li>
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
						</div>
					</nav>
				</div>
			</div>
		</header>
       
        <section class="page-header bg_img padding-tb">
            <div class="overlay"></div>
            <div class="container">
                <div class="page-header-content-area">
                    <h4 class="ph-title">Contact Us</h4>
                    <ul class="agri-ul">
                        <li><a href="{{ route('/') }}">Home</a></li>
                        <li><a class="active">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- Page Header Section Ending Here -->
        
        <!-- Contact Us Section Start Here -->
        <section class="about-us about-page padding-abt">
        <div class="contact-section padding-tb">
            <div class="container">
                <div class="contac-top">
    <div class="row justify-content-center">
        <!-- Address -->
        <div class="col-xl-4 col-lg-6 col-12">
            <div class="contact-item">
                <div class="contact-icon pb-10">
                    <i class="icofont-google-map"></i>
                </div>
                <div class="contact-details">
                    <p>#209, 2nd floor, Hive space,<br>
                    Whitefield Road,<br>
                    Kondapur, Hyderabad,<br>
                    Telangana 500084.</p>
                </div>
            </div>
        </div>

        <!-- Phone -->
        <div class="col-xl-4 col-lg-6 col-12">
            <div class="contact-item">
                <div class="contact-icon pb-10">
                    <a href="tel:+919701930011">
                        <i class="icofont-phone"></i>
                    </a>
                </div>
                <div class="contact-details">
                    <a href="tel:+919701930011">
                        <p>+91 9701930011</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Email -->
        <div class="col-xl-4 col-lg-6 col-12">
            <div class="contact-item">
                <div class="contact-icon pb-10">
                    <i class="icofont-envelope"></i>
                </div>
                <div class="contact-details">
                    <a href="mailto:farmojoapp@gmail.com">
                        <p>farmojoapp@gmail.com</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

                <div class="contac-bottom">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-12">
                            <div class="location-map">
                                <div id="map">
                               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3806.0523962785196!2d78.36790837414287!3d17.457206100792114!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb93f3223b8ff9%3A0x44fce4fdecfaaa6d!2sHive%20Space-%20Co-working%20Space%7C%20Meeting%20Rooms%20for%20Rent%7C%20Managed%20Office%20Spaces%7C%20Rent%20a%20Desk!5e0!3m2!1sen!2sin!4v1749724744540!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe> </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="contact-form">
                                {{-- Success message --}}
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif
                                <form action="{{ route('contact.submit') }}" method="POST" class="comment-form">
                                @csrf

                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="name" placeholder="Name*" value="{{ old('name', $contactData['name'] ?? '') }}">
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <input type="email" name="email" placeholder="Email*" value="{{ old('email', $contactData['email'] ?? '') }}">
                                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="subject" placeholder="Subject*" value="{{ old('subject', $contactData['subject'] ?? '') }}">
                                        @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="phone" placeholder="Phone*" value="{{ old('phone', $contactData['phone'] ?? '') }}">
                                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <textarea name="message" cols="30" rows="5" placeholder="Message*">{{ old('message', $contactData['message'] ?? '') }}</textarea>
                                        @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>

                                    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                                </div>

                                <button type="submit" class="lab-btn">
                                    <span>Submit</span>
                                </button>
                            </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </section>
      <div id="success_tic" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <a class="close" href="#" data-bs-dismiss="modal">&times;</a>
      <div class="page-body">
    <div class="head">  
     <h3 style="margin-top:5px;">Request has been sent successfully.</h3>
      <h5>We will get back to you soon.</h5>
    </div>

  <h1 style="text-align:center;"><div class="checkmark-circle">
  <div class="background"></div>
  <div class="checkmark draw"></div>
</div>

  </div>
</div>
    </div>

  </div>
  
  <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    
    $('#name').on('input', function () {
        $('#name_error').text('');
    });

    $('#phone').on('input', function () {
        $('#phone_error').text('');
    });

    $('#email').on('input', function () {
        $('#email_error').text('');
    });

    $('#subject').on('input', function () {
        $('#subject_error').text('');
    });

    $("#contact").click(function(e){
        e.preventDefault();
        
        var name = $('#name').val();
        var email = $('#email').val();
        var phone = $('#phone').val();
        var subject = $('#subject').val();
        var message = $('#message').val();
        
        // Check if all fields are filled
        if (name == "" || phone == "" || email == "" || subject == "" || message == "") {
            alert("All fields are required");
        } else {
            if (name == "") {
                $('#name_error').text('Name is required');
            } else if (phone == "") {
                $('#phone_error').text('Phone number is required');
            } else if (email == "") {
                $('#email_error').text('Email is required');
            } else if (subject == "") {
                $('#subject_error').text('Subject is required');
            } else {
                $('#name_error').text('');
                $('#phone_error').text('');
                $('#email_error').text('');
                $('#subject_error').text('');
                
                $.ajax({
                    type: "POST",
                    url: 'mail.php',
                    data: { 
                        name: name, 
                        email: email, 
                        phone: phone, 
                        subject: subject,
                        message: message 
                    },
                    dataType: 'json',
                    success: function(result){
                        if (result.status == 200) {
                            $('#success_tic').modal('show');
                            $("#form1")[0].reset();
                        } else {
                            alert('Failed to send email');
                        }
                    }
                });
            }
        }
    });
});
</script> -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
		 @include('frontend.layouts.footer')