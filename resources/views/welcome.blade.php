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
</head>
<body>

  <!-- Preloader -->
  <!-- <div class="preloader">
    <div class="preloader-inner">
      <div class="preloader-icon">
        <span></span>
        <span></span>
      </div>
    </div>
  </div> -->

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
                 <li><a href="{{ route ('house.rent') }}">House Rent</a></li>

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
 
          
         <form action="{{ route('welcome.home') }}" method="GET" style="display: contents;">
           <div class="col-lg-5 col-md-7 d-xs-none">
            <div class="main-menu-search">
              <div class="navbar-search search-style-5">

               <div class="search-select">
                 <select name="category">
                   <option selected>All</option>
                   <option>Option 01</option>
                   <option>Option 02</option>
                  </select>
                </div>

              <div class="search-input">
               <input type="text" name="q" placeholder="Search">
                </div>

              <div class="search-btn">
                   <button type="submit"><i class="lni lni-search-alt"></i></button>
                </div>

                 </div>
               </div>
           </div>
          </form>

        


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

  <!-- ================= Hero Area ================= -->
  <section class="hero-area mt-4">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-12">
          <div class="hero-slider">
            <div class="single-slider p-5 text-white" style="background-image: url('{{asset('images/hero/slider-bg1.jpg') }}'); background-size: cover;">
              <h2><span>No restocking fee ($35 savings)</span> M75 Sport Watch</h2>
              <p>Lorem ipsum dolor sit amet, consectetur elit, sed do eiusmod tempor incididunt ut labore dolore magna aliqua.</p>
              <h3><span>Now Only</span> $320.99</h3>
              <a href="{{ route ('product.shop') }}" class="btn btn-primary mt-3">Shop Now</a>
            </div>
          </div>
        </div>

        <div class="col-lg-4 col-12">
          <div class="hero-small-banner mb-3 p-4 text-white" style="background-image: url('{{ asset ('images/hero/slider-bnr.jpg') }} '); background-size: cover;">
            <h2><span>New Line Required</span> iPhone 12 Pro Max</h2>
            <h3>$259.99</h3>
          </div>

          <div class="hero-small-banner style2 p-4 text-white bg-primary">
            <h2>Weekly Sale!</h2>
            <p>Save up to 50% off all online store items this week.</p>
            <a href="{{ route ('product.shop') }}" class="btn btn-light">Shop Now</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ================= End Hero ================= -->

  <!-- ================= Featured Categories ================= -->
  <section class="featured-categories section mt-5">
    <div class="container">
      <div class="section-title text-center mb-4">
        <h2>Featured Categories</h2>
        <p>There are many variations of passages of Lorem Ipsum available, but most have suffered alteration.</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="card p-3 text-center">
            <h3>TV & Audios</h3>
            <img src="{{asset('images/featured-categories/fetured-item-1.png')}}" class="img-fluid mb-3" alt="">
            <a href="product-grids.html" class="btn btn-outline-primary btn-sm">View All</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="card p-3 text-center">
            <h3>Desktop & Laptop</h3>
            <img src="{{asset('images/featured-categories/fetured-item-2.png')}}" class="img-fluid mb-3" alt="">
            <a href="product-grids.html" class="btn btn-outline-primary btn-sm">View All</a>
          </div>
        </div>

        <div class="col-lg-4 col-md-6">
          <div class="card p-3 text-center">
            <h3>Smart Phones</h3>
            <img src="{{asset('images/featured-categories/fetured-item-5.png')}}" class="img-fluid mb-3" alt="">
            <a href="product-grids.html" class="btn btn-outline-primary btn-sm">View All</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="trending-product section">
<div class="container">
<div class="row">
<div class="col-12">
<div class="section-title">
<h2>Trending Product</h2>
<p>There are many variations of passages of Lorem Ipsum available, but the majority have
suffered alteration in some form.</p>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-1.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
 <div class="product-info">
<span class="category">Watches</span>
<h4 class="title">
<a href="product-grids.html">Xiaomi Mi Band 5</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star"></i></li>
<li><span>4.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$199.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{asset ('images/products/product-2.jpg') }}" alt="#">
<span class="sale-tag">-25%</span>
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Speaker</span>
<h4 class="title">
<a href="product-grids.html">Big Power Sound Speaker</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$275.00</span>
<span class="discount-price">$300.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{asset ('images/products/product-3.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Camera</span>
<h4 class="title">
<a href="product-grids.html">WiFi Security Camera</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$399.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-4.jpg') }}" alt="#">
<span class="new-tag">New</span>
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Phones</span>
<h4 class="title">
<a href="product-grids.html">iphone 6x plus</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$400.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-5.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Headphones</span>
<h4 class="title">
<a href="product-grids.html">Wireless Headphones</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$350.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-6.jpg') }}" alt="#">
<div class="button">
 <a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Speaker</span>
<h4 class="title">
<a href="product-grids.html">Mini Bluetooth Speaker</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star"></i></li>
<li><span>4.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$70.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-7.jpg') }}" alt="#">
<span class="sale-tag">-50%</span>
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Headphones</span>
<h4 class="title">
<a href="product-grids.html">PX7 Wireless Headphones</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star"></i></li>
<li><span>4.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$100.00</span>
<span class="discount-price">$200.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-3 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{asset ('images/products/product-8.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Laptop</span>
<h4 class="title">
<a href="product-grids.html">Apple MacBook Air</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
 <li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$899.00</span>
</div>
</div>
</div>

</div>
</div>
</div>
</section>


<section class="banner section">
<div class="container">
<div class="row">
<div class="col-lg-6 col-md-6 col-12">
<div class="single-banner" style="background-image:url('{{asset('images/banner/banner-1-bg.jpg') }}')">
<div class="content">
<h2>Smart Watch 2.0</h2>
<p>Space Gray Aluminum Case with <br>Black/Volt Real Sport Band </p>
<div class="button">
<a href="product-grids.html" class="btn">View Details</a>
</div>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6 col-12">
<div class="single-banner custom-responsive-margin" style="background-image:url('{{ asset ('images/banner/banner-2-bg.jpg') }} ')">
<div class="content">
<h2>Smart Headphone</h2>
<p>Lorem ipsum dolor sit amet, <br>eiusmod tempor
incididunt ut labore.</p>
<div class="button">
<a href="product-grids.html" class="btn">Shop Now</a>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

<section class="special-offer section">
<div class="container">
<div class="row">
<div class="col-12">
<div class="section-title">
<h2>Special Offer</h2>
<p>There are many variations of passages of Lorem Ipsum available, but the majority have
suffered alteration in some form.</p>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-8 col-md-12 col-12">
<div class="row">
<div class="col-lg-4 col-md-4 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{asset ('images/products/product-3.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to
Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Camera</span>
<h4 class="title">
<a href="product-grids.html">WiFi Security Camera</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$399.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-4 col-md-4 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-8.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to
Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Laptop</span>
<h4 class="title">
<a href="product-grids.html">Apple MacBook Air</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$899.00</span>
</div>
</div>
</div>

</div>
<div class="col-lg-4 col-md-4 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset ('images/products/product-6.jpg') }}" alt="#">
<div class="button">
<a href="product-details.html" class="btn"><i class="lni lni-cart"></i> Add to
Cart</a>
</div>
</div>
<div class="product-info">
<span class="category">Speaker</span>
<h4 class="title">
<a href="product-grids.html">Bluetooth Speaker</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star"></i></li>
<li><span>4.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$70.00</span>
</div>
</div>
</div>

</div>
</div>

<div class="single-banner right" style="background-image:url('{{ asset ('images/banner/banner-3-bg.jpg') }} ');margin-top: 30px;">
<div class="content">
<h2>Samsung Notebook 9 </h2>
<p>Lorem ipsum dolor sit amet, <br>eiusmod tempor
incididunt ut labore.</p>
<div class="price">
<span>$590.00</span>
</div>
<div class="button">
<a href="product-grids.html" class="btn">Shop Now</a>
</div>
</div>
</div>

</div>
<div class="col-lg-4 col-md-12 col-12">
<div class="offer-content">
<div class="image">
<img src="{{ asset ('images/offer/offer-image.jpg') }}" alt="#">
<span class="sale-tag">-50%</span>
</div>
<div class="text">
<h2><a href="product-grids.html">Bluetooth Headphone</a></h2>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><span>5.0 Review(s)</span></li>
</ul>
<div class="price">
<span>$200.00</span>
<span class="discount-price">$400.00</span>
</div>
<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry incididunt ut
eiusmod tempor labores.</p>
</div>
<!-- <div class="box-head">
<div class="box">
<h1 id="days">000</h1>
<h2 id="daystxt">Days</h2>
</div>
<div class="box">
<h1 id="hours">00</h1>
<h2 id="hourstxt">Hours</h2>
</div>
<div class="box">
<h1 id="minutes">00</h1>
<h2 id="minutestxt">Minutes</h2>
</div>
<div class="box">
<h1 id="seconds">00</h1>
<h2 id="secondstxt">Secondes</h2>
</div>
</div>
<div style="background: rgb(204, 24, 24);" class="alert">
<h1 style="padding: 50px 80px;color: white;">We are sorry, Event ended ! </h1>
</div> -->
</div>
</div>
</div>
</div>
</section>


<section class="home-product-list section">
<div class="container">
<div class="row">
<div class="col-lg-4 col-md-4 col-12 custom-responsive-margin">
<h4 class="list-title">Best Sellers</h4>

<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/01.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">GoPro Hero4 Silver</a>
</h3>
<span>$287.99</span>
</div>
</div>


<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/02.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">Puro Sound Labs BT2200</a>
</h3>
<span>$95.00</span>
</div>
</div>


<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/03.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">HP OfficeJet Pro 8710</a>
</h3>
<span>$120.00</span>
</div>
</div>

</div>
<div class="col-lg-4 col-md-4 col-12 custom-responsive-margin">
<h4 class="list-title">New Arrivals</h4>

<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/04.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">iPhone X 256 GB Space Gray</a>
</h3>
<span>$1150.00</span>
</div>
</div>


<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/05.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">Canon EOS M50 Mirrorless Camera</a>
</h3>
<span>$950.00</span>
</div>
</div>


<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/06.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">Microsoft Xbox One S</a>
</h3>
<span>$298.00</span>
</div>
</div>

</div>
<div class="col-lg-4 col-md-4 col-12">
<h4 class="list-title">Top Rated</h4>

<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{asset('images/home-product-list/07.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">Samsung Gear 360 VR Camera</a>
</h3>
<span>$68.00</span>
</div>
</div>


<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{asset ('images/home-product-list/08.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">Samsung Galaxy S9+ 64 GB</a>
</h3>
<span>$840.00</span>
</div>
</div>
<div class="single-list">
<div class="list-image">
<a href="product-grids.html"><img src="{{ asset ('images/home-product-list/09.jpg') }}" alt="#"></a>
</div>
<div class="list-info">
<h3>
<a href="product-grids.html">Zeus Bluetooth Headphones</a>
</h3>
<span>$28.00</span>
</div>
</div>

</div>
</div>
</div>
</section>
<div class="brands">
<div class="container">
<div class="row">
<div class="col-lg-6 offset-lg-3 col-md-12 col-12">
<h2 class="title">Popular Brands</h2>
</div>
</div>
<div class="brands-logo-wrapper">
<div class="brands-logo-carousel d-flex align-items-center justify-content-between">
<div class="brand-logo">
<img src="{{asset('images/brands/01.png')}}" alt="#">
</div>
<div class="brand-logo">
<img src="{{asset('images/brands/02.png')}}" alt="#">
</div>
<div class="brand-logo">
<img src="{{asset('images/brands/03.png')}}" alt="#">
</div>
<div class="brand-logo">
<img src="{{asset('images/brands/04.png')}}" alt="#">
</div>
<div class="brand-logo">
<img src="{{asset('images/brands/05.png')}}" alt="#">
</div>
<div class="brand-logo">
<img src="{{asset('images/brands/06.png')}}" alt="#">
</div>
<div class="brand-logo">
<img src="{{asset('images/brands/03.png')}}" alt="#">
</div>
<div class="brand-logo">
 <img src="{{asset('images/brands/04.png')}}" alt="#">
</div>
</div>
</div>
</div>
</div>


<section class="blog-section section">
<div class="container">
<div class="row">
<div class="col-12">
<div class="section-title">
<h2>Our Latest News</h2>
<p>There are many variations of passages of Lorem
Ipsum available, but the majority have suffered alteration in some form.</p>
</div>
</div>
</div>
<div class="row">
<div class="col-lg-4 col-md-6 col-12">

<div class="single-blog">
<div class="blog-img">
<a href="blog-single-sidebar.html">
<img src="{{asset ('images/blog/blog-1.jpg') }}" alt="#">
</a>
</div>
<div class="blog-content">
<a class="category" href="javascript:void(0)">eCommerce</a>
<h4>
<a href="blog-single-sidebar.html">What information is needed for shipping?</a>
</h4>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
incididunt.</p>
<div class="button">
<a href="javascript:void(0)" class="btn">Read More</a>
</div>
</div>
</div>

</div>
<div class="col-lg-4 col-md-6 col-12">

<div class="single-blog">
<div class="blog-img">
<a href="blog-single-sidebar.html">
<img src="{{ asset ('images/blog/blog-2.jpg') }}" alt="#">
</a>
</div>
<div class="blog-content">
<a class="category" href="javascript:void(0)">Gaming</a>
<h4>
<a href="blog-single-sidebar.html">Interesting fact about gaming consoles</a>
</h4>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
incididunt.</p>
<div class="button">
<a href="javascript:void(0)" class="btn">Read More</a>
</div>
</div>
</div>

</div>
<div class="col-lg-4 col-md-6 col-12">

<div class="single-blog">
<div class="blog-img">
<a href="blog-single-sidebar.html">
<img src="{{ asset ('images/blog/blog-3.jpg') }}" alt="#">
</a>
</div>
<div class="blog-content">
<a class="category" href="javascript:void(0)">Electronic</a>
<h4>
<a href="blog-single-sidebar.html">Electronics, instrumentation & control engineering
</a>
</h4>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor
incididunt.</p>
 <div class="button">
<a href="javascript:void(0)" class="btn">Read More</a>
</div>
</div>
</div>

</div>
</div>
</div>
</section>


<section class="shipping-info">
<div class="container">
<ul>

<li>
<div class="media-icon">
<i class="lni lni-delivery"></i>
</div>
<div class="media-body">
<h5>Free Shipping</h5>
<span>On order over $99</span>
</div>
</li>

<li>
<div class="media-icon">
<i class="lni lni-support"></i>
</div>
<div class="media-body">
<h5>24/7 Support.</h5>
<span>Live Chat Or Call.</span>
</div>
</li>

<li>
<div class="media-icon">
<i class="lni lni-credit-cards"></i>
</div>
<div class="media-body">
<h5>Online Payment.</h5>
<span>Secure Payment Services.</span>
</div>
</li>

<li>
<div class="media-icon">
<i class="lni lni-reload"></i>
</div>
<div class="media-body">
<h5>Easy Return.</h5>
<span>Hassle Free Shopping.</span>
</div>
</li>
</ul>
</div>
</section>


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
