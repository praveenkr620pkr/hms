@extends('layout/layout')

@section('content')

  <!-- Banner Section Two -->
  <section class="banner-section-two">
    <div class="bg bg-image tm-gsap-img-parallax overflow-hidden">
      <img class="img-fit-cover" src="images/banner/banner-2.jpg" alt="">
    </div>
    <div class="anim-icons">
      <img class="image-1" src="images/icons/map-shape1.png" alt="">
    </div>
    <div class="auto-container">
      <div class="row">
        <!-- Content Column -->
        <div class="content-column col-lg-7 col-md-6">
          <div class="inner-column">
            <div class="offer-text mb-0 wow fadeInUp" data-wow-delay="300ms">
              <div class="star-rating">
                <i class="fa-sharp fa-solid fa-star-sharp"></i>
                <i class="fa-sharp fa-solid fa-star-sharp"></i>
                <i class="fa-sharp fa-solid fa-star-sharp"></i>
                <i class="fa-sharp fa-solid fa-star-sharp"></i>
                <i class="fa-sharp fa-solid fa-star-sharp"></i>
              </div>
            </div>
            <h1 class="title wow fadeInUp" data-wow-delay="600ms">Your perfect getaway Awaits, book today</h1>
            <div class="text wow fadeInUp" data-wow-delay="800ms">Lorem ipsum dolor sit amet consectetur adipiscing elit tincidunt ter jrthendrerit cursus integer ridiculus eros bibendum dictum</div>
          </div>
          <div class="btn-box wow fadeInUp" data-wow-delay="900ms">
            <a href="page-services.html" class="theme-btn btn-style-two"><span class="btn-title">ROOM & SUITES</span></a>
            <div class="video-box">
              <a href="https://www.youtube.com/watch?v=Fvae8nxzVz4" class="play-btn" data-caption="" data-fancybox=""><i class="icon fa fa-play"></i></a>
              <div class="video-text">HOW IT WORK</div>
            </div>
          </div>
        </div>
        <!-- Form Column -->
        <div class="booking-form-column bg-light-style col-lg-5 col-md-6">
          <div class="inner-column wow fadeInRight" data-wow-delay="200ms">
            <div class="sec-title">
              <h3>Hotel Booking</h3>
            </div>
            <form class="bk-form">
              <div class="frm-field">
                <input type="text" name="check-in" class="date-pick" placeholder="Check in" />
                <img src="images/icons/mail.png" alt="" /> </div>
              <div class="frm-field">
                <input type="text" name="check-in" class="date-pick" placeholder="Check out" />
                <img src="images/icons/mail.png" alt="" /> </div>
              <div class="frm-field">
                <input type="number" name="number" placeholder="Adult" /> </div>
              <div class="frm-field">
                <input type="number" name="number" placeholder="Children" /> </div>
              <div class="form-submit">
                <button type="submit">Check Availability</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Banner Section -->

  <!-- About Section -->
  <section class="about-section">
    <div class="auto-container">
      <div class="row">
        <!-- Content Column -->
        <div class="content-column col-lg-6 order-lg-2 wow fadeInRight" data-wow-delay="600ms">
          <div class="inner-column">
            <div class="sec-title">
              <span class="sub-title style-two">About us</span>
              <h2>We Provide Outdoor <br />Activities To All</h2>
              <div class="text-2">Our activities around the world and across various Hotel Service sectors.</div>
              <div class="text">With over four decades of experience providing solutions to large-scale enterprises throughout the globe, we offer end-to-end logistics tailored for specific markets.</div>
            </div>
            <ul class="list-style-two">
              <li><i class="icon fa fa-circle-check"></i> Introduce  best the revauto and their services.</li>
              <li><i class="icon fa fa-circle-check"></i> Highlight featured on revauto project.</li>
              <li><i class="icon fa fa-circle-check"></i> Revauto mission statement or philosophy.</li>
            </ul>
            <div class="btn-box">
              <a href="page-about.html" class="theme-btn btn-style-four"><span class="btn-title">Discover More</span></a>
            </div>
          </div>
        </div>
        <!-- Image Column -->
        <div class="image-column col-md-8 col-lg-6">
          <div class="inner-column wow fadeInLeft">
            <figure class="image-1 overlay-anim wow reveal-left tm-gsap-img-parallax overflow-hidden"><img src="images/resource/about1-1.jpg" alt=""></figure>
            <figure class="image-2 overlay-anim wow reveal-left tm-gsap-img-parallax overflow-hidden"><img src="images/resource/about1-2.jpg" alt=""></figure>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--Emd About Section -->

  <!-- Marquee Section -->
  <section class="marquee-section pt-0">
    <div class="marquee marquee-style-one">
      <div class="marquee-group">
        <div class="text text-style2" data-text="BOOKING">Rooms & Suites</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
        <div class="text" data-text="TOUR">Hoteler</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
        <div class="text text-style2" data-text="ONLINE">Rooms & Suites</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
        <div class="text" data-text="PRE- BOOKING">Hoteler</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
      </div>
      <div class="marquee-group">
        <div class="text text-style2" data-text="BOOKING">Rooms & Suites</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
        <div class="text" data-text="TOUR">Hoteler</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
        <div class="text text-style2" data-text="ONLINE">Rooms & Suites</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
        <div class="text" data-text="PRE- BOOKING">Hoteler</div>
        <span class="text divider "> <i class="icon fa-sharp fa-solid fa-star"></i> </span>
      </div>
    </div>
  </section>
  <!--End Marquee Section -->

  <!-- service-section -->
  <section class="service-section">
    <div class="anim-icons">
      <img class="image-1" src="images/icons/shape-1.png" alt="">
      <img class="image-2" src="images/icons/shape-2.png" alt="">
    </div>
    <div class="auto-container">
      <div class="sec-title text-center">
        <span class="sub-title">Hoteler SERVICES</span>
        <h2>Hotel Facilities</h2>
      </div>
      <div class="row">
        <!-- service-block -->
        <div class="service-block col-lg-4 col-sm-6">
          <div class="inner-box wow fadeIn" data-wow-delay="100ms">
            <div class="icon-box wow fadeInUp"><i class="flaticon-bed-2"></i></div>
            <div class="content-box">
              <h4 class="title"><a href="room-details.html">Room Service</a></h4>
              <div class="text">Orci varius natoque penatibus magnis ders disney parturient ridiculus</div>
            </div>
          </div>
        </div>
        <!-- service-block -->
        <div class="service-block col-lg-4 col-sm-6">
          <div class="inner-box wow fadeIn" data-wow-delay="200ms">
            <div class="icon-box wow fadeInUp"><i class="flaticon-travel"></i></div>
            <div class="content-box">
              <h4 class="title"><a href="room-details.html">Pick Up & Drop</a></h4>
              <div class="text">Orci varius natoque penatibus magnis ders disney parturient ridiculus</div>
            </div>
          </div>
        </div>
        <!-- service-block -->
        <div class="service-block col-lg-4 col-sm-6">
          <div class="inner-box wow fadeIn" data-wow-delay="300ms">
            <div class="icon-box wow fadeInUp"><i class="flaticon-wifi"></i></div>
            <div class="content-box">
              <h4 class="title"><a href="room-details.html">Fibre Internet</a></h4>
              <div class="text">Orci varius natoque penatibus magnis ders disney parturient ridiculus</div>
            </div>
          </div>
        </div>
        <!-- service-block -->
        <div class="service-block col-lg-4 col-sm-6">
          <div class="inner-box wow fadeIn" data-wow-delay="400ms">
            <div class="icon-box wow fadeInUp"><i class="flaticon-breakfast"></i></div>
            <div class="content-box">
              <h4 class="title"><a href="room-details.html">Breakfast</a></h4>
              <div class="text">Orci varius natoque penatibus magnis ders disney parturient ridiculus</div>
            </div>
          </div>
        </div>
        <!-- service-block -->
        <div class="service-block col-lg-4 col-sm-6">
          <div class="inner-box wow fadeIn" data-wow-delay="500ms">
            <div class="icon-box wow fadeInUp"><i class="flaticon-swimming-pool"></i></div>
            <div class="content-box">
              <h4 class="title"><a href="room-details.html">Swimming Pool</a></h4>
              <div class="text">Orci varius natoque penatibus magnis ders disney parturient ridiculus</div>
            </div>
          </div>
        </div>
        <!-- service-block -->
        <div class="service-block col-lg-4 col-sm-6">
          <div class="inner-box wow fadeIn" data-wow-delay="600ms">
            <div class="icon-box wow fadeInUp"><i class="flaticon-car"></i></div>
            <div class="content-box">
              <h4 class="title"><a href="room-details.html">Parking Space</a></h4>
              <div class="text">Orci varius natoque penatibus magnis ders disney parturient ridiculus</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End service-section -->

  <!-- pricing-section -->
  <section class="pricing-section">
    <div class="anim-icons">
      <img class="image-1" src="images/icons/shape-13.png" alt="">
      <img class="image-2" src="images/icons/shape-14.png" alt="">
    </div>
    <div class="auto-container">
      <!-- pricing-block -->
      <div class="pricing-block">
        <div class="inner-box">
          <div class="row">
            <div class="image-column col-lg-6 col-md-6">
              <div class="inner-column">
                <div class="text">Hoteler</div>
                <div class="image-box">
                  <figure class="image-1 overlay-anim wow reveal-left tm-gsap-img-parallax overflow-hidden"><img src="images/resource/pricing1-1.jpg" alt=""></figure>
                  <figure class="image-2 overlay-anim wow reveal-left"><img src="images/resource/pricing1-2.jpg" alt=""></figure>
                </div>
              </div>
            </div>
            <div class="content-column col-lg-6 col-md-6">
              <div class="inner-column wow fadeInLeft">
                <h3 class="pricing-title">Double Room <br />Suite</h3>
                <span class="pricing-amount">$250<span>/ Night</span></span>
                <div class="list-box">
                  <ul class="list-style-two">
                    <li><i class="icon fa fa-circle-check"></i> Pick & Drop Service</li>
                    <li><i class="icon fa fa-circle-check"></i> Swimming Pool</li>
                  </ul>
                  <ul class="list-style-two">
                    <li><i class="icon fa fa-circle-check"></i> City Tour Guide</li>
                    <li><i class="icon fa fa-circle-check"></i> Fibre Internet</li>
                  </ul>
                </div>
                <div class="text">Lorem ipsum dolor sit amet consectetur adipiscing elit aliquet et vivamus nostra torquent porttitor</div>
                <div class="btn-box">
                  <a href="page-pricing.html" class="btn-style-four">Book Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- pricing-block -->
      <div class="pricing-block mb-0">
        <div class="inner-box content-align-left">
          <div class="row">
            <div class="image-column col-lg-6 col-md-6">
              <div class="inner-column">
                <div class="text">Hoteler</div>
                <div class="image-box">
                  <figure class="image-1 overlay-anim wow reveal-right tm-gsap-img-parallax overflow-hidden"><img src="images/resource/pricing1-3.jpg" alt=""></figure>
                  <figure class="image-2 overlay-anim wow reveal-right"><img src="images/resource/pricing1-4.jpg" alt=""></figure>
                </div>
              </div>
            </div>
            <div class="content-column col-lg-6 col-md-6">
              <div class="inner-column wow fadeInLeft">
                <h3 class="pricing-title">Couple Room <br />Suite</h3>
                <span class="pricing-amount">$250<span>/ Night</span></span>
                <div class="list-box">
                  <ul class="list-style-two">
                    <li><i class="icon fa fa-circle-check"></i> Pick & Drop Service</li>
                    <li><i class="icon fa fa-circle-check"></i> Swimming Pool</li>
                  </ul>
                  <ul class="list-style-two">
                    <li><i class="icon fa fa-circle-check"></i> City Tour Guide</li>
                    <li><i class="icon fa fa-circle-check"></i> Fibre Internet</li>
                  </ul>
                </div>
                <div class="text">Lorem ipsum dolor sit amet consectetur adipiscing elit aliquet et vivamus nostra torquent porttitor</div>
                <div class="btn-box">
                  <a href="page-pricing.html" class="btn-style-four">Book Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End pricing-section -->

  <!-- service-section-two -->
  <section class="service-section-two pt-0 pb-0">
    <div class="auto-container">
      <div class="sec-title text-center"> <span class="sub-title">Roomaroo Luxury Rooms</span>
        <h2>Escape the Ordinary</h2>
      </div>
    </div>
    <div class="outer-box" data-background="images/background/bg1.jpg">

      <div class="service-two-slider">
        <!-- service-block -->
        <div class="service-block-two" data-bg="images/background/bg1.jpg">
          <div class="inner-box">
            <div class="content">
              <div class="category">Bedroom</div>
              <h3 class="title">The Fox House</h3>
            </div>
            <div class="overlay-content">
              <div class="category">Bedroom</div>
              <h3 class="title"><a href="room-details.html">The Fox House</a></h3>
            </div>
          </div>
        </div>

        <!-- service-block -->
        <div class="service-block-two" data-bg="images/background/bg2.jpg">
          <div class="inner-box">
            <div class="content">
              <div class="category">Furniture</div>
              <h3 class="title">Minimalism</h3>
            </div>
            <div class="overlay-content">
              <div class="category">Furniture</div>
              <h3 class="title"><a href="room-details.html">Minimalism</a></h3>
            </div>
          </div>
        </div>

        <!-- service-block -->
        <div class="service-block-two" data-bg="images/background/bg1.jpg">
          <div class="inner-box">
            <div class="content">
              <div class="category">Interior</div>
              <h3 class="title">House Lighting</h3>
            </div>
            <div class="overlay-content">
              <div class="category">Interior</div>
              <h3 class="title"><a href="room-details.html">House Lighting</a></h3>
            </div>
          </div>
        </div>

        <!-- service-block -->
        <div class="service-block-two" data-bg="images/background/bg2.jpg">
          <div class="inner-box">
            <div class="content">
              <div class="category">Bedroom</div>
              <h3 class="title">The Fox House</h3>
            </div>
            <div class="overlay-content">
              <div class="category">Bedroom</div>
              <h3 class="title"><a href="room-details.html">The Fox House</a></h3>
            </div>
          </div>
        </div>

        <!-- service-block -->
        <div class="service-block-two" data-bg="images/background/bg1.jpg">
          <div class="inner-box">
            <div class="content">
              <div class="category">Furniture</div>
              <h3 class="title">Minimalism</h3>
            </div>
            <div class="overlay-content">
              <div class="category">Furniture</div>
              <h3 class="title"><a href="room-details.html">Minimalism</a></h3>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
  <!-- End service-section -->

  <!-- Testimonial Section -->
  <section class="testimonial-section">
    <div class="testimonial-pattrn1-1 bounce-y"></div>
    <div class="auto-container">
      <div class="sec-title text-center"> <span class="sub-title">Testimonial</span>
        <h2>What they say?</h2>
      </div>
      <div class="carousel-outer col-lg-10 offset-lg-1">
        <div class="testimonial-single-slider">

          <!-- Testimonial Block -->
          <div class="testimonial-block">
            <div class="inner-box text-center">
              <div class="rating">
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
              </div>
              <div class="text">Suspendisse sit amet neque euismod, convallis quam eget, dignissim massa. Aliquam blandit risus purus, in congue nunc venenatis id. Pellentesque habitant morbi tristique senectus</div>
              <div class="info-box">
                <h4 class="name">Robert Fox -</h4>
                <span class="designation">Co Founder</span>
              </div>
            </div>
          </div>

          <!-- Testimonial Block -->
          <div class="testimonial-block">
            <div class="inner-box text-center">
              <div class="rating">
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
              </div>
              <div class="text">Suspendisse sit amet neque euismod, convallis quam eget, dignissim massa. Aliquam blandit risus purus, in congue nunc venenatis id. Pellentesque habitant morbi tristique senectus</div>
              <div class="info-box">
                <h4 class="name">Robert Fox -</h4>
                <span class="designation">Co Founder</span>
              </div>
            </div>
          </div>

          <!-- Testimonial Block -->
          <div class="testimonial-block">
            <div class="inner-box text-center">
              <div class="rating">
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
                <i class="icon fa fa-star"></i>
              </div>
              <div class="text">“  Suspendisse sit amet neque euismod, convallis quam eget, dignissim massa. Aliquam blandit risus purus, in congue nunc venenatis id. Pellentesque habitant morbi tristique senectus ”</div>
              <div class="info-box">
                <h4 class="name">Robert Fox -</h4>
                <span class="designation">Co Founder</span>
              </div>
            </div>
          </div>
        </div>
        <div class="image-box">
          <figure class="image client1 bounce-x overlay-anim">
            <a href="#"><img src="images/resource/client1.png" alt="Image"></a>
          </figure>
          <figure class="image client2 bounce-y overlay-anim">
            <a href="#"><img src="images/resource/client2.png" alt="Image"></a>
          </figure>
          <figure class="image client3 bounce-x overlay-anim">
            <a href="#"><img src="images/resource/client3.png" alt="Image"></a>
          </figure>
          <figure class="image client4 bounce-x overlay-anim">
            <a href="#"><img src="images/resource/client4.png" alt="Image"></a>
          </figure>
          <figure class="image client5 bounce-y overlay-anim">
            <a href="#"><img src="images/resource/client5.png" alt="Image"></a>
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- End Testimonial Section -->

  <!-- Contact Section -->
  <section class="contact-section">
    <div class="bg bg-image wow reveal-top tm-gsap-img-parallax overflow-hidden">
      <img src="images/background/bg-contact1.jpg" alt="Image">
    </div>
    <div class="icon icon-contact-shape1" style="background-image: url(images/icons/shape-4.png)"></div>
    <div class="auto-container">
      <div class="outer-box">
        <div class="row">

          <!-- Form Column -->
          <div class="form-column col-lg-8 offset-lg-4 col-md-12 col-sm-12">
            <div class="inner-column">
              <!-- Contact Form -->
              <div class="contact-form wow fadeInLeft">
                <div class="icon-anchor-1 bounce-y"></div>
                <div class="sec-title">
                  <span class="sub-title style-three">Contact Us</span>
                  <h2>Get in Touch</h2>
                </div>

                <!--Contact Form-->
                <form method="post" action="https://html.kodesolution.com/2025/hoteler-html/get" id="contact-form">
                  <div class="row">

                    <div class="form-group col-lg-6 col-md-6">
                      <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group col-lg-6 col-md-6">
                      <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group col-lg-6 col-md-6">
                      <input type="tex" name="phone" placeholder="Check In" required>
                    </div>
                    <div class="form-group col-lg-6 col-md-6">
                      <input type="text" name="subject" placeholder="Check Out" required>
                    </div>
                    <div class="form-group col-lg-12">
                      <textarea name="textarea" placeholder="Write a Message" rows="2"></textarea>
                    </div>
                    <div class="form-group col-lg-12">
                      <button type="submit" class="theme-btn btn-style-one bg-dark" name="submit-form"><span class="btn-title">Check Availability</span></button>
                    </div>
                  </div>
                </form>
              </div>
              <!--End Contact Form -->

              <div class="contact-block">
                <div class="inner-box">
                  <figure class="image icon-contact1"><img src="images/icons/icon-call-2.png" alt="Image"></figure>
                  <div class="content-box">
                    <figure class="icon-img"><img src="images/icons/icon-call-1.png" alt=""></figure>
                    <span class="text">Call us for any inquiry</span>
                    <a class="text-two" href="#/">(010) 612 45 741</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Contact Section -->

  <!-- news-section -->
  <section class="news-section">
    <div class="auto-container">
      <div class="sec-title text-center wow fadeInUp">
        <span class="sub-title">Hoteler Hotel News</span>
        <h2>Latest News Update</h2>
      </div>
      <div class="row">
        <!-- News Block -->
        <div class="news-block-four col-lg-4 col-md-6 wow fadeInUp">
          <div class="inner-box">
            <div class="image-box">
              <figure class="image">
                <a href="news-details.html">
                  <img src="images/resource/news1-1.jpg" alt="Image">
                  <img src="images/resource/news1-1.jpg" alt="Image">
                </a>
              </figure>
            </div>
            <div class="content-box">
              <ul class="post-meta">
                <li class="categories"><a href="news-details.html">Hotel Booking</a></li>
                <li class="date">May 25, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Retore Lighting Design best in The Hotel</a></h4>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block-four col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="300ms">
          <div class="inner-box">
            <div class="image-box">
              <figure class="image">
                <a href="news-details.html">
                  <img src="images/resource/news1-2.jpg" alt="Image">
                  <img src="images/resource/news1-2.jpg" alt="Image">
                </a>
              </figure>
            </div>
            <div class="content-box">
              <ul class="post-meta">
                <li class="categories"><a href="news-details.html">Room Service</a></li>
                <li class="date">May 25, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Swimming Benefits is Good For Your Health</a></h4>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block-four col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="600ms">
          <div class="inner-box">
            <div class="image-box">
              <figure class="image">
                <a href="news-details.html">
                  <img src="images/resource/news1-3.jpg" alt="Image">
                  <img src="images/resource/news1-3.jpg" alt="Image">
                </a>
              </figure>
            </div>
            <div class="content-box">
              <ul class="post-meta">
                <li class="categories"><a href="news-details.html">Hotel Guide</a></li>
                <li class="date">May 25, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Available Now Health Club For Your Fitness</a></h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End news section -->

  @endsection