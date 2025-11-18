<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>লগে আছি</title>
  <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.svg" />

  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Lineicons CSS (for <i class="lni ..."> icons) -->
  <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet">

  <!-- ✅ Your Custom CSS -->
  <link rel="stylesheet" href="{{asset('style.css')}}">
    <link rel="stylesheet" href="{{asset('about.css')}}">

</head>
<body>


  <!-- Header -->
  <header class="header navbar-area">

    <!-- Topbar -->
    <div class="topbar">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-4 col-md-4 col-12">
            <div class="top-left">
              <ul class="menu-top-link">
                <li>
                  <div class="select-position">
                    <select id="select4">
                      <option selected>$ USD</option>
                      <option>€ EURO</option>
                      <option>$ CAD</option>
                      <option>₹ INR</option>
                      <option>¥ CNY</option>
                      <option>৳ BDT</option>
                    </select>
                  </div>
                </li>
                <li>
                  <div class="select-position">
                    <select id="select5">
                      <option selected>English</option>
                      <option>Español</option>
                      <option>Filipino</option>
                      <option>Français</option>
                      <option>العربية</option>
                      <option>हिन्दी</option>
                      <option>বাংলা</option>
                    </select>
                  </div>
                </li>
              </ul>
            </div>
          </div>

          <div class="col-lg-4 col-md-4 col-12">
            <div class="top-middle">
              <ul class="useful-links">
                <li><a href="{{ url ('/') }}">Home</a></li>
                <li><a href="{{ route ('product.about') }}">About Us</a></li>
                <li><a href="{{ route ('product.contact') }}">Contact Us</a></li>
                 <!-- <li><a href="{{ route ('house.rent') }}">House Rent</a></li> -->

              </ul>
            </div>
          </div>

          <div class="col-lg-4 col-md-4 col-12">
            <div class="top-end">
               <div class="user">
                <i class="lni lni-user"></i>
                <!-- Hello -->
              </div> 
              <ul class="user-login">
                <li><a href="{{ route ('login') }}">Sign In</a></li>
                <li><a href="{{ route ('register') }}">Register</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Header Middle -->
    <div class="header-middle">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-3 col-md-3 col-7">
            <a class="navbar-brand" href="index.html">
              <img src="{{ asset ('images/logo/logo.svg') }}" alt="Logo">
            </a>
          </div>

          <div class="col-lg-5 col-md-7 d-xs-none">
            <div class="main-menu-search">
              <div class="navbar-search search-style-5">
                <div class="search-select">
                  <div class="select-position">
                    <div class ="spo">
                    <select>
                      <option selected>All</option>
                      <option>option 01</option>
                      <option>option 02</option>
                    </select>
                    </div>
                  </div>
                </div>
                <div class="search-input">
                  <input type="text" placeholder="Search">
                </div>
                <div class="search-btn">
                  <button><i class="lni lni-search-alt"></i></button>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-2 col-5">
            <div class="middle-right-area">
              <div class="nav-hotline">
                <i class="lni lni-phone"></i>
                <h3>Hotline:
                  <span>(+88) 01798931448</span>
                </h3>
              </div>

              <div class="navbar-cart">
                <div class="wishlist">
                  <a href="#"><i class="lni lni-heart"></i><span class="total-items">0</span></a>
                </div>
               <div class="cart-items">
              <a href="{{ route('cart.index') }}" class="main-btn position-relative">
                 <i class="lni lni-cart"></i>
                <span class="total-items">
                  {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                </span>
                 </a>
                  </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Mega Menu -->
    <div class="container">
      <div class="nav-inner">
        <div class="mega-category-menu">
          <span class="cat-button"><i class="lni lni-menu"></i> All Categories  <h5 class="lon">আমারা আপনাদের সাথে আছি</h5></span>
          <ul class="sub-category">
            <li><a href="#">Electronics</a></li>
            <li><a href="#">Accessories</a></li>
            <li><a href="#">Televisions</a></li>
            <li><a href="#">Watches</a></li>
          </ul>
        </div>
      </div>
    </div>

   </header>

   <!-- ================= Header ================= -->
  <header class="header">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8 col-md-6 col-12">
          <nav class="navbar navbar-expand-lg">
            <button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
              aria-expanded="false" aria-label="Toggle navigation">
              <span class="toggler-icon"></span>
              <span class="toggler-icon"></span>
              <span class="toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
              <ul id="nav" class="navbar-nav ms-auto">
                <li class="nav-item">
                  <a href="index.html" class="active">Home</a>
                </li>
                <li class="nav-item">
                  <a class="dd-menu collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#submenu-1-2"
                    aria-expanded="false">Pages</a>
                  <ul class="sub-menu collapse" id="submenu-1-2">
                    <li><a href="about-us.html">About Us</a></li>
                    <li><a href="faq.html">FAQ</a></li>
                    <li><a href="login.html">Login</a></li>
                    <li><a href="register.html">Register</a></li>
                    <li><a href="mail-success.html">Mail Success</a></li>
                    <li><a href="404.html">404 Error</a></li>
                  </ul>
                </li>
                <li class="nav-item">
                  <a class="dd-menu collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#submenu-1-3"
                    aria-expanded="false">Shop</a>
                  <ul class="sub-menu collapse" id="submenu-1-3">
                    <li><a href="product-grids.html">Shop Grid</a></li>
                    <li><a href="product-list.html">Shop List</a></li>
                    <li><a href="product-details.html">Shop Single</a></li>
                    <li><a href="cart.html">Cart</a></li>
                    <li><a href="checkout.html">Checkout</a></li>
                  </ul>
                </li>
                <li class="nav-item">
                  <a class="dd-menu collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#submenu-1-4"
                    aria-expanded="false">Blog</a>
                  <ul class="sub-menu collapse" id="submenu-1-4">
                    <li><a href="blog-grid-sidebar.html">Blog Grid Sidebar</a></li>
                    <li><a href="blog-single.html">Blog Single</a></li>
                    <li><a href="blog-single-sidebar.html">Blog Single Sidebar</a></li>
                  </ul>
                </li>
                <li class="nav-item">
                  <a href="contact.html">Contact Us</a>
                </li>
              </ul>
            </div>
          </nav>
        </div>

        <div class="col-lg-4 col-md-6 col-12">
          <div class="nav-social text-end">
            <h5 class="title">Follow Us:</h5>
            <ul class="list-inline">
              <li class="list-inline-item"><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
              <li class="list-inline-item"><a href="#"><i class="lni lni-twitter-original"></i></a></li>
              <li class="list-inline-item"><a href="#"><i class="lni lni-instagram"></i></a></li>
              <li class="list-inline-item"><a href="#"><i class="lni lni-skype"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </header>
  <!-- ================= End Header ================= -->

 <!-- About Section -->
<section class="about-us section">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-12 col-12">
<div class="content-left">
<img src="{{ asset ('images/about/about-img.jpg') }}" alt="#">
<a href="https://www.youtube.com/watch?v=r44RKWyfcFw&amp;fbclid=IwAR21beSJORalzmzokxDRcGfkZA1AtRTE__l5N4r09HcGS5Y6vOluyouM9EM" class="glightbox video"><i class="lni lni-play"></i></a>
</div>
</div>
<div class="col-lg-6 col-md-12 col-12">

<div class="content-right">
<h2>ShopGrids - Your Trusted & Reliable Partner.</h2>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam id purus at risus
pellentesque faucibus a quis eros. In eu fermentum leo. Integer ut eros lacus. Proin ut
accumsan leo. Morbi vitae est eget dolor consequat aliquam eget quis dolor. Mauris rutrum
fermentum erat, at euismod lorem pharetra nec. Duis erat lectus, ultrices euismod sagittis.
</p>
<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eius mod tempor incididunt
ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco
laboris nisi aliquip ex ea commodo consequat.</p>
</div>
</div>
</div>
</div>
</section>


<section class="team section">
<div class="container">
<div class="row">
<div class="col-12">
<div class="section-title">
<h2 class="wow fadeInUp" data-wow-delay=".4s">Our Core Team</h2>
<p class="wow fadeInUp" data-wow-delay=".6s">There are many variations of passages of Lorem
Ipsum available, but the majority have suffered alteration in some form.</p>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-3 col-md-6 col-12">

<div class="single-team">
<div class="image">
<img src="{{ asset ('images/team/01.jpg') }}" alt="#">
</div>
<div class="content">
<div class="info">
<h3>Grace Wright</h3>
<h5>Founder, CEO</h5>
<ul class="social">
<!-- <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a> -->
</li>
<li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
</li>
<li><a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
 </li>
</ul>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-team">
<div class="image">
<img src="{{asset('images/team/02.jpg')}}" alt="#">
</div>
<div class="content">
<div class="info">
<h3>Taylor Jackson</h3>
<h5>Financial Director</h5>
<ul class="social">
<!-- <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a> -->
</li>
<li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
</li>
<li><a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
</li>
</ul>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-team">
<div class="image">
<img src="{{asset ('images/team/03.jpg') }}" alt="#">
</div>
<div class="content">
<div class="info">
<h3>Quinton Cross</h3>
<h5>Marketing Director</h5>
<ul class="social">
<!-- <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a> -->
</li>
<li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
</li>
<li><a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
</li>
</ul>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-team">
<div class="image">
<img src="{{ asset ('images/team/04.jpg') }}" alt="#">
</div>
<div class="content">
<div class="info">
<h3>Liana Mullen</h3>
<h5>Lead Designer</h5>
<ul class="social">
<!-- <li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a> -->
</li>
<li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
</li>
<li><a href="javascript:void(0)"><i class="lni lni-skype"></i></a>
</li>
</ul>
</div>
</div>
</div>

</div>
</div>
</div>
</section>


<!-- Footer -->
<footer class="footer">
<div class="footer-top">
<div class="container">
<div class="inner-content">
<div class="row">
<div class="col-lg-3 col-md-4 col-12">
<div class="footer-logo">
<a href="index.html">
<img src="{{ asset ('images/logo/white-logo.svg') }}" alt="#">
</a>
</div>
</div>
<div class="col-lg-9 col-md-8 col-12">
<div class="footer-newsletter">
<h4 class="title">
Subscribe to our Newsletter
<span>Get all the latest information, Sales and Offers.</span>
</h4>
<div class="newsletter-form-head">
<form action="#" method="get" target="_blank" class="newsletter-form">
<input name="EMAIL" placeholder="Email address here..." type="email">
<div class="button">
<button class="btn">Subscribe<span class="dir-part"></span></button>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>


<div class="footer-middle">
<div class="container">
 <div class="bottom-inner">
<div class="row">
<div class="col-lg-3 col-md-6 col-12">

<div class="single-footer f-contact">
<h3>Get In Touch With Us</h3>
<p class="phone">Phone: +1 (900) 33 169 7720</p>
<ul>
<li><span>Monday-Friday: </span> 9.00 am - 8.00 pm</li>
<li><span>Saturday: </span> 10.00 am - 6.00 pm</li>
</ul>
<p class="mail">
<a href="https://demo.graygrids.com/cdn-cgi/l/email-protection#5b282e2b2b34292f1b2833342b3c29323f2875383436"><span class="__cf_email__" data-cfemail="98ebede8e8f7eaecd8ebf0f7e8ffeaf1fcebb6fbf7f5">[email&#160;protected]</span></a>
</p>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-footer our-app">
<h3>Our Mobile App</h3>
<ul class="app-btn">
<li>
<a href="javascript:void(0)">
<i class="lni lni-apple"></i>
<span class="small-title">Download on the</span>
<span class="big-title">App Store</span>
</a>
</li>
<li>
<a href="javascript:void(0)">
<i class="lni lni-play-store"></i>
<span class="small-title">Download on the</span>
<span class="big-title">Google Play</span>
</a>
</li>
</ul>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-footer f-link">
<h3>Information</h3>
<ul>
<li><a href="javascript:void(0)">About Us</a></li>
<li><a href="javascript:void(0)">Contact Us</a></li>
<li><a href="javascript:void(0)">Downloads</a></li>
<li><a href="javascript:void(0)">Sitemap</a></li>
<li><a href="javascript:void(0)">FAQs Page</a></li>
</ul>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-footer f-link">
<h3>Shop Departments</h3>
<ul>
<li><a href="javascript:void(0)">Computers & Accessories</a></li>
<li><a href="javascript:void(0)">Smartphones & Tablets</a></li>
<li><a href="javascript:void(0)">TV, Video & Audio</a></li>
<li><a href="javascript:void(0)">Cameras, Photo & Video</a></li>
<li><a href="javascript:void(0)">Headphones</a></li>
</ul>
</div>
 
</div>
</div>
</div>
</div>
</div>


<div class="footer-bottom">
<div class="container">
<div class="inner-content">
<div class="row align-items-center">
<div class="col-lg-4 col-12">
<div class="payment-gateway">
<span>We Accept:</span>
<img src="{{ asset ('images/footer/credit-cards-footer.png') }}" alt="#">
</div>
</div>
<div class="col-lg-4 col-12">
<div class="copyright">
<p>Designed and Developed by<a href="https://graygrids.com/" rel="nofollow" target="_blank">GrayGrids</a></p>
</div>
</div>
<div class="col-lg-4 col-12">
<ul class="socila">
<li>
<span>Follow Us On:</span>
</li>
<li><a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a></li>
<li><a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a></li>
<li><a href="javascript:void(0)"><i class="lni lni-instagram"></i></a></li>
<li><a href="javascript:void(0)"><i class="lni lni-google"></i></a></li>
</ul>
</div>
</div>
</div>
</div>
</div>

</footer>


  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
