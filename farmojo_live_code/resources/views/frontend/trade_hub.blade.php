<!DOCTYPE html>
<html lang="en">
<head>
    <title>Farmojo</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- google fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&display=swap" rel="stylesheet">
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

    {{-- Header --}}
    @include('frontend.layouts.header')

    <!-- Page Header Section Start Here -->
    <section class="page-header bg_img padding-tb">
        <div class="overlay"></div>
        <div class="container">
            <div class="page-header-content-area">
                <h4 class="ph-title">Trade Hub</h4>
                <ul class="agri-ul">
                    <li><a href="{{ route('/') }}">Home</a></li>
                    <li><a class="active">Trade Hub</a></li>
                </ul>
            </div>
        </div>
    </section>
    <!-- Page Header Section Ending Here -->

    <!-- Main Content Section -->
    <div class="blog-section blog-single padding-tb">
        <div class="container">
            <div class="section-wrapper">
                <div class="row justify-content-center">
                    <div class="col-lg-9 col-12">
                        <article>
                            <div class="post-item-2">
                                <div class="post-inner">
                                    <div class="post-thumb">
                                        <img src="{{ asset('frontend/assets/images/cat/trade_hub.jpeg') }}" alt="Trade Hub">
                                    </div>
                                    <div class="post-content">
                                        <h4>The Trade Hub is your digital gateway to a more transparent, efficient, and fair agricultural marketplace. Here’s what you’ll find:</h4>

                                        <p class="just"><b>List Your Produce:</b> Farmers can create detailed listings with photos, descriptions, and pricing, showcasing their fresh produce to interested buyers nationwide.</p>
                                        <p class="just"><b>Explore & Connect:</b> Buyers and traders can browse through hundreds of listings, filter by location or crop, and connect with farmers directly.</p>
                                        <p class="just"><b>Secure & Transparent Deals:</b> Our platform eliminates middlemen, so you can negotiate directly and ensure fair pricing for both sides.</p>
                                        <p class="just"><b>Commission-Free Trading:</b> Unlike traditional marketplaces that charge hefty fees, Farmojo’s Trade Hub is 100% commission-free — your profits stay in your pocket.</p>
                                        <p class="just"><b>Easy-to-Use Interface:</b> Designed for simplicity, our dashboard makes it easy for anyone to post, search, and finalize deals — no tech skills required.</p>
                                        <p class="just"><b>Grow Your Business:</b> Build long-term relationships, explore new markets, and expand your trading network without leaving your farm.</p>
                                        <p class="just">Join the growing community of farmers, traders, and agri-businesses who trust Farmojo’s Trade Hub to simplify agricultural commerce and bring the market to their fingertips.</p>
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
                                    <li><a href="{{ route('market.price') }}" class="d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Market Prices</span></a></li>
                                    <li><a href="{{ route('trade.hub') }}" class="active d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Trade Hub</span></a></li>
                                    <li><a href="{{ route('agri.news') }}" class="d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Agri News</span></a></li>
                                    <li><a href="{{ route('crop.essentials') }}" class="d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Crop Essentials</span></a></li>
                                    <li><a href="{{ route('agri.events') }}" class="d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Agri Events</span></a></li>
                                    <li><a href="{{ route('agri.guide') }}" class="d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Agri Guide</span></a></li>
                                    <li><a href="{{ route('agri.export') }}" class="d-flex flex-wrap justify-content-between"><span><i class="icofont-double-right"></i>Agri Export</span></a></li>
                                </ul>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    @include('frontend.layouts.footer')

</body>
</html>
