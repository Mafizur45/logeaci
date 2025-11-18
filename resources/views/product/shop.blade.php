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
  <link rel="stylesheet" href="{{asset('shop.css')}}">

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
          <!-- <ul class="sub-category">
            <li><a href="#">Electronics</a></li>
            <li><a href="#">Accessories</a></li>
            <li><a href="#">Televisions</a></li>
            <li><a href="#">Watches</a></li>
          </ul> -->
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

<!-- ==================== PRODUCT GRID ==================== -->
<div class="container my-5">
  <div class="section-title text-center">
    <h2>Trending Products</h2>
    <p>There are many variations of passages of Lorem Ipsum available.</p>
  </div>

  <!-- Topbar -->
  <div class="product-grid-topbar">
    <div class="row align-items-center">
      <div class="col-md-8 d-flex align-items-center flex-wrap gap-2">
        <label for="sorting">Sort by:</label>
        <select id="sorting" class="form-control w-auto">
          <option>Popularity</option>
          <option>Low - High Price</option>
          <option>High - Low Price</option>
          <option>Average Rating</option>
        </select>
        <h6 class="mb-0 text-muted">Showing: 1 - 12 items</h6>
      </div>
      <div class="col-md-4 text-md-end mt-2 mt-md-0">
        <div class="nav nav-tabs">
          <button class="nav-link active me-2"><i class="lni lni-grid-alt"></i></button>
          <button class="nav-link"><i class="lni lni-list"></i></button>
        </div>
      </div>
    </div>
  </div>

  <!-- Products Grid -->
  <div class="row">
    <!-- Product 1 -->
<div class="col-lg-3 col-md-6 col-12">
  <div class="single-product">
    <div class="product-image">
      <img src="{{ asset('images/products/product-1.jpg') }}" alt="Xiaomi Mi Band 5">
      <div class="button">
        <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="1"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Xiaomi Mi Band 5">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>
      </div>
    </div>

    <div class="product-info">
      <span class="category">Watches</span>
      <h5 class="title">
        <a href="#">Xiaomi Mi Band 5</a>
      </h5>
      <ul class="review">
        <li><i class="lni lni-star-filled"></i></li>
        <li><i class="lni lni-star-filled"></i></li>
        <li><i class="lni lni-star-filled"></i></li>
        <li><i class="lni lni-star-filled"></i></li>
        <li><i class="lni lni-star"></i></li>
        <li class="ms-2">4.0 Reviews</li>
      </ul>
      <div class="price">$199.00</div>
    </div>
  </div>
</div>

    <!-- Product 2 -->
    <div class="col-lg-3 col-md-6 col-12">
      <div class="single-product">
        <div class="product-image">
          <img src="{{ asset ('images/products/product-2.jpg') }}" alt="Product">
          <span class="sale-tag">-25%</span>
          <div class="button">
            <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="2"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Speaker">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>
          </div>
        </div>
        <div class="product-info">
          <span class="category">Speaker</span>
          <h5 class="title"><a href="#">Big Power Sound Speaker</a></h5>
          <ul class="review">
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li class="ms-2">5.0 Reviews</li>
          </ul>
          <div class="price">$275.00 <span class="discount-price">$300.00</span></div>
        </div>
      </div>
    </div>

    <!-- Product 3 -->

    <div class="col-lg-3 col-md-6 col-12">
      <div class="single-product">
        <div class="product-image">
          <img src="{{ asset ('images/products/product-3.jpg') }}" alt="Product">
          <span class="sale-tag">-25%</span>
          <div class="button">
            <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="3"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Camera">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>          </div>
        </div>
        <div class="product-info">
          <span class="category">Camera</span>
          <h5 class="title"><a href="#">WiFi Security Camera</a></h5>
          <ul class="review">
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li class="ms-2">5.0 Reviews</li>
          </ul>
          <div class="price">$275.00 <span class="discount-price">$300.00</span></div>
        </div>
      </div>
    </div>

    <!-- Product 4 -->

    <div class="col-lg-3 col-md-6 col-12">
      <div class="single-product">
        <div class="product-image">
          <img src="{{ asset ('images/products/product-4.jpg') }}" alt="Product">
          <span class="sale-tag">-25%</span>
          <div class="button">
             <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="4"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Iphone">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>
          </div>
        </div>
        <div class="product-info">
          <span class="category">Phones</span>
          <h5 class="title"><a href="#">iphone 6x plus</a></h5>
          <ul class="review">
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li><i class="lni lni-star-filled"></i></li>
            <li class="ms-2">5.0 Reviews</li>
          </ul>
          <div class="price">$275.00 <span class="discount-price">$300.00</span></div>
        </div>
      </div>
    </div>


    <!-- Add more products in same structure -->
  </div>
</div>

<!-- ==================== SPECIAL OFFER ==================== -->
<section class="special-offer py-5 bg-light">
  <div class="container">
    <div class="section-title text-center mb-5">
      <h2>Special Offer</h2>
      <p>Check out our special offers for this month.</p>
    </div>

    <div class="row">
      <!-- Product 1 -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="single-product">
          <div class="product-image">
            <img src="{{ asset ('images/products/product-3.jpg') }}" alt="Product">
            <span class="sale-tag">-20%</span>
            <div class="button">
            <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="5"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Xiaomi Mi Band 5">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>            </div>
          </div>
          <div class="product-info text-center">
            <span class="category">Camera</span>
            <h4 class="title"><a href="#">WiFi Security Camera</a></h4>
            <ul class="review">
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li class="ms-2">5.0 Reviews</li>
            </ul>
            <div class="price">$399.00 <span class="discount-price">$499.00</span></div>
          </div>
        </div>
      </div>

      <!-- Product 2 -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="single-product">
          <div class="product-image">
            <img src="{{ asset ('images/products/product-8.jpg') }}" alt="Product">
            <span class="new-tag">New</span>
            <div class="button">
            <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="6"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Xiaomi Mi Band 5">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>            </div>
          </div>
          <div class="product-info text-center">
            <span class="category">Laptop</span>
            <h4 class="title"><a href="#">Apple MacBook Air</a></h4>
            <ul class="review">
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li class="ms-2">5.0 Reviews</li>
            </ul>
            <div class="price">$899.00</div>
          </div>
        </div>
      </div>

      <!-- Product 3 -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="single-product">
          <div class="product-image">
            <img src="{{asset ('images/products/product-6.jpg') }}" alt="Product">
            <div class="button">
           <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="7"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Xiaomi Mi Band 5">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>            </div>
          </div>
          <div class="product-info text-center">
            <span class="category">Speaker</span>
            <h4 class="title"><a href="#">Mini Bluetooth Speaker</a></h4>
            <ul class="review">
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star"></i></li>
              <li class="ms-2">4.0 Reviews</li>
            </ul>
            <div class="price">$70.00</div>
          </div>
        </div>
      </div>

      <!-- Product 4 -->
      <div class="col-lg-3 col-md-6 col-12">
        <div class="single-product">
          <div class="product-image">
            <img src="{{asset ('images/products/product-7.jpg') }}" alt="Product">
            <span class="sale-tag">-50%</span>
            <div class="button">
            <form action="{{ route('cart.add') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="8"> {{-- Product ID --}}
          <input type="hidden" name="name" value="Xiaomi Mi Band 5">
          <input type="hidden" name="price" value="199.00">
          <button type="submit" class="btn">
            <i class="lni lni-cart"></i> Add to Cart
          </button>
        </form>            </div>
          </div>
          <div class="product-info text-center">
            <span class="category">Headphones</span>
            <h4 class="title"><a href="#">PX7 Wireless Headphones</a></h4>
            <ul class="review">
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star-filled"></i></li>
              <li><i class="lni lni-star"></i></li>
              <li class="ms-2">4.0 Reviews</li>
            </ul>
            <div class="price">$100.00 <span class="discount-price">$200.00</span></div>
          </div>
        </div>
      </div>

    </div> <!-- End row -->
  </div>
</section>


<!-- ==================== FOOTER ==================== -->
<footer class="footer">
  <div class="container py-5">
    <div class="row mb-4">
      <div class="col-md-4">
        <img src="{{ asset ('images/logo/white-logo.svg') }}" alt="Logo" class="img-fluid mb-2">
      </div>
      <div class="col-md-8">
        <form class="d-flex gap-2">
          <input type="email" class="form-control" placeholder="Email address">
          <button class="btn btn-primary">Subscribe</button>
        </form>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3">
        <h5>Contact Us</h5>
        <p>Phone: +1 (900) 33 169 7720</p>
        <p>Email: info@example.com</p>
      </div>
      <div class="col-md-3">
        <h5>Our App</h5>
        <a href="#" class="btn btn-outline-light mb-2 w-100">App Store</a>
        <a href="#" class="btn btn-outline-light w-100">Google Play</a>
      </div>
      <div class="col-md-3">
        <h5>Information</h5>
        <ul class="list-unstyled">
          <li><a href="#">About Us</a></li>
          <li><a href="#">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Shop Departments</h5>
        <ul class="list-unstyled">
          <li><a href="#">Computers & Accessories</a></li>
          <li><a href="#">Smartphones & Tablets</a></li>
        </ul>
      </div>
    </div>

    <div class="row mt-4 pt-3 border-top border-secondary align-items-center">
      <div class="col-md-4">
        <img src="{{ asset ('images/footer/credit-cards-footer.png') }}" alt="Payments" class="img-fluid">
      </div>
      <div class="col-md-4 text-center">
        <p class="mb-0">Designed & Developed by GrayGrids</p>
      </div>
      <div class="col-md-4 text-end">
        <ul class="list-unstyled d-flex gap-2 justify-content-end mb-0">
          <li><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
          <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
          <li><a href="#"><i class="lni lni-instagram"></i></a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>


  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
