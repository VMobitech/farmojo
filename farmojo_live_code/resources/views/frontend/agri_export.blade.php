
<style>
   
.error-message {
  color: red;
  font-size: 0.9em;
  margin-top: 4px;
  display: block;
}
    .form-container {
      margin: 0 auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

   

    /* Grid container */
    .form-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 35px;
    }

    /* Form groups style */
    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
    }

    input,
    select {
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .radio-group {
      display: flex;
      gap: 20px;
      align-items: center;
      margin-top: 6px;
    }

    .form-group.required label::after {
      content: " *";
      color: red;
    }

    /* Make the radio group full width and span all columns */
    .radio-group-container {
      grid-column: 1 / -1; /* span all 3 columns */
    }

   .button {
  width: 200px; /* smaller fixed width */
  padding: 12px;
  margin: 20px auto 0; /* top margin and auto for horizontal centering */
  display: block; /* allows margin auto to center it */
  background-color: #26740a;
  color: white;
  border: none;
  font-size: 16px;
  border-radius: 4px !important;
  cursor: pointer;
}

button:hover {
  background-color: #539217;
}

    /* Responsive adjustments */
    @media (max-width: 900px) {
      .form-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
      .radio-group {
        flex-direction: column;
        gap: 10px;
      }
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
                        <li class="active">
                            <a>Services</a>
                            <ul class="agri-ul">
                                <li><a href="{{ route('market.price') }}">Market Prices</a></li>
                                <li><a href="{{ route('trade.hub') }}">Trade Hub</a></li>
                                <li><a href="{{ route('agri.news') }}">Agri News</a></li>
                                <li><a href="{{ route('crop.essentials') }}">Crop Essentials</a></li>
                                <li><a href="{{ route('agri.events') }}">Agri Events</a></li>
                                <li><a href="{{ route('agri.guide') }}">Agri Guide</a></li>
                                <li class="active"><a href="{{ route('agri.export') }}">Agri Exports</a></li>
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
                    <h4 class="ph-title">Agri Exports</h4>
                    <ul class="agri-ul">
                        <li><a href="index.php">Home</a></li>
                        <li><a class="active">Agri Exports</a></li>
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
                                            <img src="{{ asset('frontend/assets/images/cat/agri_exports.jpeg') }}" alt="">
                                        </div>
                                        <div class="post-content">
                                            <h4>Export from India – Take Your Agri Commodities to the Global Market</h4>
                                           
                                            <p class="just">Farmojo’s Export from India service is your gateway to international trade success. Whether you’re dealing in grains, spices, fresh produce, or organic products like cow dung, we provide everything you need to enter and thrive in the global market.</p>
                                            <h5>Here’s how we help you export with confidence:</h5>
                                            <p class="just"><b>Verified Global Buyers :</b> Instantly connect with importers across the Middle East, Africa, Southeast Asia, and more. Our network includes buyers specifically looking for organic materials like cow dung for agriculture and energy solutions.</p>
                                           
                                            <p class="just"><b>Export-Ready Commodities:</b> From millets and mangoes to fertilizers and gobar, we support a wide range of agricultural exports, ensuring you have full flexibility in what you trade.</p>
                                            <p class="just"><b>Cow Dung Priority Trade :</b> With rising demand in regions like Kuwait and Saudi Arabia for cow dung in date palm cultivation, we prioritize gobar exporters with specialized resources and market insights.</p>
                                            <p class="just"><b>Live Export Leads & Pricing :</b> Access real-time data on demand, pricing trends, and active requirements from international buyers, helping you plan shipments profitably.</p>
                                            <p class="just"><b>Documentation & Compliance Help :</b>Get guidance on export documentation, certifications (like APEDA), packaging standards, and government incentives so you stay compliant and competitive.</p>
                                            <p class="just"><b>Training & Support : </b>Whether you’re a first-time exporter or scaling your trade, our learning resources cover everything from logistics to customs clearance.</p>
                                            <p class="just"><b>Marketplace Visibility : </b>List your export-ready products on Farmojo, and increase your visibility among global agri-buyers looking for trusted Indian suppliers.</b></p>
                                            <p class="just">Whether you're a farmer, aggregator, or agri entrepreneur — Farmojo’s Export from India feature simplifies the process and helps you grow globally with confidence.</p>
                                            <p class="just"><b>Export Made Easy. Profits Made Bigger. Only on Farmojo.</b></p>
                                      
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
                                      <li>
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
                                          <a href="{{ route('agri.events') }}" class="d-flex flex-wrap justify-content-between">
                                              <span><i class="icofont-double-right"></i>Agri Events</span>
                                          </a>
                                      </li>
                                      <li>
                                          <a href="{{ route('agri.guide') }}" class="d-flex flex-wrap justify-content-between">
                                              <span><i class="icofont-double-right"></i>Agri Guide</span>
                                          </a>
                                      </li>
                                      <li class="active">
                                          <a href="{{ route('agri.export') }}" class="active d-flex flex-wrap justify-content-between">
                                              <span><i class="icofont-double-right"></i>Agri Export</span>
                                          </a>
                                      </li>
                                  </ul>

                                </div>
                            </aside>
                        </div>
                    </div>
                     <div class="form-container">
    <h4 class="center">Ready to Export from India? Let’s Get You Started</h4>
    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <form action="{{ route('agri.submit') }}" method="POST" id="contact-form">
     @csrf

        <div class="form-grid">
          <div class="form-group required">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', session('contact_data.name')) }}">
            @error('name') <span class="error-message">{{ $message }}</span> @enderror
          </div>

          <div class="form-group required">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', session('contact_data.email')) }}">
            @error('email') <span class="error-message">{{ $message }}</span> @enderror
          </div>

          <div class="form-group required">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', session('contact_data.phone')) }}">
            @error('phone') <span class="error-message">{{ $message }}</span> @enderror
          </div>

          <div class="form-group required">
            <label for="city">City</label>
            <input type="text" id="city" name="city" value="{{ old('city', session('contact_data.city')) }}">
            @error('city') <span class="error-message">{{ $message }}</span> @enderror
          </div>

          <div class="form-group required">
            <label for="district">District</label>
            <input type="text" id="district" name="district" value="{{ old('district', session('contact_data.district')) }}">
            @error('district') <span class="error-message">{{ $message }}</span> @enderror
          </div>

          <div class="form-group required">
            <label for="state">State</label>
            <input type="text" id="state" name="state" value="{{ old('state', session('contact_data.state')) }}">
            @error('state') <span class="error-message">{{ $message }}</span> @enderror
          </div>

          <div class="form-group required radio-group-container">
            <label>Have You Exported Before?</label>
            <div class="radio-group">
              <label><input type="radio" name="is_interested" value="Yes" {{ old('is_interested', session('contact_data.is_interested')) == 'Yes' ? 'checked' : '' }}> Yes</label>
              <label><input type="radio" name="is_interested" value="No" {{ old('is_interested', session('contact_data.is_interested')) == 'No' ? 'checked' : '' }}> No</label>
            </div>
            @error('is_interested') <span class="error-message">{{ $message }}</span> @enderror
          </div>
        </div>
        <br>


        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>

        <button id="contact" class="button" type="submit" style="margin: auto;">Submit</button>
      </form>

  </div>
                </div>
            </div>
        </div>
        <div id="success_tic" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <a class="close" href="#" data-bs-dismiss="modal">&times;</a>
      <div class="page-body">
    <div class="head">  
     <h4 style="margin-top:5px;">Request has been sent successfully.</h4>
    </div>

  <h1 style="text-align:center;"><div class="checkmark-circle">
  <div class="background"></div>
  <div class="checkmark draw"></div>
</div>

  </div>
</div>
    </div>

  </div>
  
		<!-- sponsor section start here -->
	
        <!-- sponsor section ending here -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
        <!-- <script>
$(document).ready(function () {
  // Clear error messages on input change
  $('#name, #email, #phone, #city, #district, #state').on('change input', function () {
    $('#' + this.id + '_error').text('');
  });

  $('input[name="exported_before"]').on('change', function () {
    $('#exported_error').text('');
  });

  $('#contact').click(function (e) {
    e.preventDefault();

    // Gather form values
    var name = $('#name').val().trim();
    var email = $('#email').val().trim();
    var phone = $('#phone').val().trim();
    var city = $('#city').val();
    var district = $('#district').val();
    var state = $('#state').val();
    var exported = $('input[name="exported_before"]:checked').val();

    // Basic validation
    var isValid = true;

    if (name === "") {
      $('#name_error').text('Name is required');
      isValid = false;
    }

    if (email === "") {
      $('#email_error').text('Email is required');
      isValid = false;
    }

    if (phone === "") {
      $('#phone_error').text('Phone is required');
      isValid = false;
    }

    if (city === "") {
      $('#city_error').text('Please select a city');
      isValid = false;
    }

    if (district === "") {
      $('#district_error').text('Please select a district');
      isValid = false;
    }

    if (state === "") {
      $('#state_error').text('Please select a state');
      isValid = false;
    }

    if (!exported) {
      $('#exported_error').text('Please select an option');
      isValid = false;
    }

    if (isValid) {
      // Submit via AJAX
      $.ajax({
        type: "POST",
        url: 'e_mail.php',
        data: {
          name: name,
          email: email,
          phone: phone,
          city: city,
          district: district,
          state: state,
          exported_before: exported
        },
        dataType: 'json',
        success: function (result) {
          if (result.status == 200) {
                            $('#success_tic').modal('show');
                            $("#form1")[0].reset();
                        } else {
                            alert('Failed to send email');
                        }
        },
        error: function () {
          alert("Server error. Please try again later.");
        }
      });
    }
  });
});
</script> -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
		@include('frontend.layouts.footer')
        