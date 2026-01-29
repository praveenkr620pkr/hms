<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Hotel Booking system</title>
<!-- Stylesheets -->
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/flatpickr.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="css/slick-theme.css">
<link rel="stylesheet" type="text/css" href="css/slick.css">

<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
<link rel="icon" href="images/favicon.png" type="image/x-icon">
<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
  
<!-- CSS here -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.min.css">
  <link rel="stylesheet" href="assets/css/magnific-popup.css">
  <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
  <link rel="stylesheet" href="assets/css/odometer.min.css">
  <link rel="stylesheet" href="assets/css/nice-select.css">
  <link rel="stylesheet" href="assets/css/meanmenu.css">
  <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
<div class="page-wrapper">

  <!-- Preloader -->
  <div class="preloader"></div>

  <!-- Main Header-->
  <header class="main-header header-style-four style-dark"> 
    <div class="header-top">
      <div class="auto-container">
        <div class="inner-box">
          <!-- top-left -->
          <div class="top-left">
            <span ><i class="icon fa-solid fa-envelope"></i>abc123@gmil.com</a></span>
            <span><i class="icon fa-sharp fa-solid fa-phone"></i> 1800 4554 5445</span>
          </div>
          <!-- Top-right -->
          <div class="top-right">
            <ul class="social-icon-one">
              <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
              <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
              <li><a href="#"><i class="fab fa-x-twitter"></i></a></li>
              <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
            </ul>
            <div class="info-language"><div class="select-language">English <i class="icon fa-sharp fa-solid fa-caret-down"></i></div></div>
            <div class="info-user"><a href="/register"><i class="icon fa-light fa-user"></i></a></div>
          </div>
        </div>
      </div>
    </div>
    <div class="auto-container">
      <!-- Main box -->
      <div class="main-box px-sm-0">
        <div class="logo-box">
          <div class="logo"><a href="/"><img src="images/logo-2.png" alt="" title="Hoteler"></a></div>
        </div>
        <!--Nav Box-->
        <div class="nav-outer">
          <nav class="nav main-menu">
            <ul class="navigation">
              <li><a href="/">Home</a>
              </li>
              <li class="dropdown"><a href="#">Rooms & Suites</a>
                <ul>
                  <li><a href="{{ route('rooms')}}">Rooms</a></li>
                  <li><a href="{{ route('rooms-suite')}}">Rooms and Suits</a></li>
                </ul>
              </li>
              <li class="dropdown"><a href="#">Pages</a>
                <ul>
                  <li><a href="{{route('about')}}">About</a></li>
                  <li><a href="{{route('faq')}}">Faq</a></li>
                  <li><a href="{{route('pricing')}}">Pricing</a></li>
                  <li class="dropdown"><a href="#">Services</a>
                    <ul>
                      <li><a href="{{ route('service-list') }}">Services List</a></li>
                      <li><a href="page-service-details.html">Services Details</a></li>
                    </ul>
                  </li>
                  <li class="dropdown"><a href="#">Team</a>
                    <ul>
                      <li><a href="page-team.html">Team List</a></li>
                      <li><a href="page-team-details.html">Team Details</a></li>
                    </ul>
                  </li>
                  <li class="dropdown"><a href="#">Shop</a>
                    <ul>
                      <li><a href="shop-products.html">Products</a></li>
                      <li><a href="shop-products-sidebar.html">Products with Sidebar</a></li>
                      <li><a href="shop-product-details.html">Product Details</a></li>
                      <li><a href="shop-cart.html">Cart</a></li>
                      <li><a href="shop-checkout.html">Checkout</a></li>
                    </ul>
                  </li>
                  <li><a href="page-testimonial.html">Testimonials</a></li>
                  <li><a href="elements.html">Elements</a></li>
                </ul>
              </li>
              <li class="dropdown"><a href="#">News</a>
                <ul>
                  <li><a href="{{route('news-grid')}}">News Grid</a></li>
                  <li><a href="{{route('news-details')}}">News Details</a></li>
                </ul>
              </li>
              <li><a href="{{route('contact')}}">Contact</a></li>
            </ul>
          </nav>
          <!-- Main Menu End-->
        </div>
        <div class="outer-box">
          <div class="ui-btn-outer">
            <button class="ui-btn ui-btn search-btn">
              <span class="icon lnr lnr-icon-search"></span>
            </button>
            <a href="shop-cart.html" class="ui-btn cart-btn">
              <i class="lnr-icon-shopping-cart"></i>
            </a>
          </div>
          <div class="mobile-nav-toggler"><i class="icon lnr-icon-bars"></i></div>
          <!-- Mobile Nav toggler -->
        </div>
      </div>
      <!-- Mobile Menu  -->
      <div class="mobile-menu">
        <div class="menu-backdrop"></div>
        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        <nav class="menu-box">
          <div class="upper-box">
            <div class="nav-logo"><a href="index.html"><img src="images/logo-2.png" alt=""></a></div>
            <div class="close-btn"><i class="icon fa fa-times"></i></div>
          </div>
          <ul class="navigation clearfix">
            <!--Keep This Empty / Menu will come through Javascript-->
          </ul>
          <ul class="contact-list-one">
            <li>
              <!-- Contact Info Box -->
              <div class="contact-info-box">
                <i class="icon lnr-icon-phone-handset"></i>
                <span class="title">Call Now</span>
                <a href="tel:+92880098670">+91 xxxxxxxx55</a>
              </div>
            </li>
            <li>
              <!-- Contact Info Box -->
              <div class="contact-info-box">
                <span class="icon lnr-icon-envelope1"></span>
                <span class="title">Send Email</span>
                <a href="https://html.kodesolution.com/cdn-cgi/l/email-protection#9df5f8f1edddfef2f0edfcf3e4b3fef2f0"><span class="__cf_email__" data-cfemail="e48c818894a4878b8994858a9dca878b89">abc123@gmail.com</span></a>
              </div>
            </li>
            <li>
              <!-- Contact Info Box -->
              <div class="contact-info-box">
                <span class="icon lnr-icon-clock"></span>
                <span class="title">Send Email</span>
                Mon - Sat 10:00 - 6:00,<br> Sunday - CLOSED
              </div>
            </li>
          </ul>
          <ul class="social-links">
            <li><a href="#"><i class="fab fa-x-twitter"></i></a></li>
            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
            <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          </ul>
        </nav>
      </div><!-- End Mobile Menu -->
      <!-- Header Search -->
      <div class="search-popup">
        <span class="search-back-drop"></span>
        <button class="close-search"><span class="fa fa-times"></span></button>
        <div class="search-inner">
          <form method="post" action="https://html.kodesolution.com/2025/hoteler-html/index.html">
            <div class="form-group">
              <input type="search" name="search-field" value="" placeholder="Search..." required="">
              <button type="submit"><i class="fa fa-search"></i></button>
            </div>
          </form>
        </div>
      </div>
      <!-- End Header Search -->

      <!-- Sticky Header  -->
      <div class="sticky-header">
        <div class="auto-container">
          <div class="inner-container">
            <!--Logo-->
            <div class="logo">
              <a href="index.html"><img src="images/logo-2.png" alt=""></a>
            </div>
            <!--Right Col-->
            <div class="nav-outer">
              <!-- Main Menu -->
              <nav class="main-menu">
                <div class="navbar-collapse show collapse clearfix">
                  <ul class="navigation clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                  </ul>
                </div>
              </nav><!-- Main Menu End-->
              <!--Mobile Navigation Toggler-->
              <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
            </div>
          </div>
        </div>
      </div><!-- End Sticky Menu -->
    </div>
  </header>
  <!--End Main Header -->

 @yield('content')

  <!-- Main Footer -->
  <footer class="main-footer footer-style-one">
    <!-- Widgets Section -->
    <div class="widgets-section">
      <div class="auto-container">
        <div class="row">
          <!-- Footer Column -->
          <div class="footer-column col-lg-4 col-sm-6">
            <div class="footer-widget about-widget wow fadeInLeft">
              <div class="widget-content">
                <div class="logo"><a href="#"> <img src="images/logo-2.png" alt=""></a></div>
                <div class="text mb-0">Feel free to reach out if you want collaborate with us, or simply chat.</div>
              </div>
            </div>
            <div class="footer-widget news-widget wow fadeInLeft" data-wow-delay="400ms">
              <div class="subscribe-form-three">
                <form method="post" action="#">
                  <div class="form-group">
                    <input type="email" name="email" class="email" value="" placeholder="Email Address" required="">
                    <button type="button" class="theme-btn btn-style-one"><span class="btn-title"><i class="fa fa-paper-plane"></i></span></button>
                  </div>
                </form>
              </div>
            </div>
            <div class="footer-widget widget-social wow fadeInLeft" data-wow-delay="300ms">
              <h4 class="widget-title">Follow Us</h4>
              <div class="widget-content">
                <ul class="social-icon">
                  <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                  <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                  <li><a href="#"><i class="fa-brands fa-linkedin"></i></a></li>
                  <li><a href="#"><i class="fa-brands fa-whatsapp"></i></a></li>
                </ul>
              </div>
            </div>
          </div>
          <!-- Footer Column -->
          <div class="footer-column col-lg-3 col-sm-6 mb-0 ps-xl-5">
            <div class="footer-widget links-widget ps-xl-5 wow fadeInLeft" data-wow-delay="200ms">
              <h4 class="widget-title">Services</h4>
              <div class="widget-content">
                <ul class="user-links">
                  <li><a href="#/">Store Directory</a></li>
                  <li><a href="#/">Top Hotels</a></li>
                  <li><a href="#/">Quick Links</a></li>
                  <li><a href="#/">Important Links</a></li>
                  <li><a href="#/">Insights</a></li>
                  <li><a href="#/">Knowledge Center</a></li>
                </ul>
              </div>
            </div>                       
          </div>
          <!-- Footer Column -->
          <div class="footer-column col-lg-2 col-sm-6 mb-0 ps-xl-4">
            <div class="footer-widget links-widget ps-xl-4 wow fadeInLeft" data-wow-delay="200ms">
              <h4 class="widget-title">Company</h4>
              <div class="widget-content">
                <ul class="user-links">
                  <li><a href="#/">Home</a></li>
                  <li><a href="#/">About Us</a></li>
                  <li><a href="#/">Services</a></li>
                  <li><a href="#/">Career</a></li>
                  <li><a href="#/">Contact</a></li>
                </ul>
              </div>
            </div>                       
          </div>
          <!-- footer column -->
          <div class="footer-column col-lg-3 col-sm-6">
            <div class="footer-widget info-widget ps-xl-5 ms-xl-5 mb-30 wow fadeInLeft" data-wow-delay="300ms">
              <h4 class="widget-title">New York</h4>
              <div class="widget-content">
                <!-- Contact List -->
                <div class="contact-list">
                  <div class="inner">
                    <div class="list-info">2464 Royal Ln. Mesa, New Jersey 45463</div>
                    <div class="list-info">(000) 222-0000</div>
                    <div class="list-info">abc123@gmail.com</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="footer-widget info-widget ps-xl-5 ms-xl-5 wow fadeInLeft" data-wow-delay="300ms">
              <h4 class="widget-title">London</h4>
              <div class="widget-content">
                <!-- Contact List -->
                <div class="contact-list">
                  <div class="inner">
                    <div class="list-info">1901 Thorn ridge Cir. Shiloh, Hawaii 81063</div>
                    <div class="list-info">(000) 000-0000</div>
                    <div class="list-info">abc123@gmail.com</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--  Footer Bottom -->
    <div class="footer-bottom">
      <div class="auto-container">
        <div class="inner-container">
          <div class="copyright-text">© 2025 <span>P.K</span> Pvt.Lmt.</div>
        </div>
      </div>
    </div>
  </footer>
  <!--End Main Footer -->
  
  <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-arrow-up"></span></div>
  

</div><!-- End Page Wrapper -->

<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="js/jquery.js"></script> 
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/slick.min.js"></script>
<script src="js/slick-animation.min.js"></script>
<script src="js/wow.js"></script>
<script src="js/appear.js"></script>
<script src="js/mixitup.js"></script>
<script src="js/flatpickr.js"></script>
<script src="js/swiper.min.js"></script>
<script src="js/gsap.min.js"></script>
<script src="js/ScrollTrigger.min.js"></script>
<script src="js/SplitText.min.js"></script>
<script src="js/splitType.js"></script>
<script src="js/script.js"></script>
<script src="js/script-gsap.js"></script>
<script>
  // Background image area start here ***
  $("[data-background").each(function () {
    $(this).css(
      "background-image",
      "url( " + $(this).attr("data-background") + "  )"
    );
  });

  // Background image hover change area start here ***
  $(".service-block-two").hover(function () {
    let newBackground = $(this).data("bg");
    $(".service-section-two .outer-box")
      .attr("data-background", newBackground)
      .css("background-image", "url(" + newBackground + ")");
  });
</script>
</body>
</html>