@extends('layout/pages_layout')

@section('pages')

<!-- Start main-content -->
<section class="page-title" style="background-image: url(images/background/page-title-bg.png);">
		<div class="auto-container">
			<div class="title-outer text-center">
				<h1 class="title">News Grid</h1>
				<ul class="page-breadcrumb">
					<li><a href="index.html">Home</a></li>
					<li>News</li>
				</ul>
			</div>
		</div>
</section>
<!-- end main-content -->

<!-- news-section -->
<section class="news-section">
    <div class="auto-container">
      <div class="row">
        <!-- News Block -->
        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
          <div class="inner-box wow fadeInLeft">
            <div class="image-box">
              <figure class="image overlay-anim"><a href="news-details.html"><img src="images/resource/news-1.jpg" alt=""></a></figure>
              <span class="date">DEC<br /><small>20</small></span>
            </div>
            <div class="content-box">
              <ul class="post-info">
                <li><i class="fa fa-user"></i>Admin</li>
                <li><i class="fa fa-comments"></i>October 19, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Retore Lighting Design <br />in The Hotel</a></h4>
              <a href="news-details.html" class="read-more">Read More<i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="100ms">
          <div class="inner-box wow fadeInLeft" data-wow-delay="200ms">
            <div class="image-box">
              <figure class="image overlay-anim"><a href="news-details.html"><img src="images/resource/news-2.jpg" alt=""></a></figure>
              <span class="date">DEC<br /><small>20</small></span>
            </div>
            <div class="content-box">
              <ul class="post-info">
                <li><i class="fa-solid fa-user"></i>Admin</li>
                <li><i class="fa-solid fa-comments"></i>0 comments</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Swiming Benefits is <br />Good For Your Health</a></h4>
              <a href="news-details.html" class="read-more">Read More<i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="200ms">
          <div class="inner-box wow fadeInLeft" data-wow-delay="300ms">
            <div class="image-box">
              <figure class="image overlay-anim"><a href="news-details.html"><img src="images/resource/news-3.jpg" alt=""></a></figure>
              <span class="date">DEC<br /><small>20</small></span>
            </div>
            <div class="content-box">
              <ul class="post-info">
                <li><i class="fa-solid fa-user"></i>Category</li>
                <li><i class="fa-solid fa-comments"></i>October 19, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Avalible Now Health <br />Club For Your Fitness </a></h4>
              <a href="news-details.html" class="read-more">Read More<i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="300ms">
          <div class="inner-box wow fadeInLeft">
            <div class="image-box">
              <figure class="image overlay-anim"><a href="news-details.html"><img src="images/resource/news-1.jpg" alt=""></a></figure>
              <span class="date">DEC<br /><small>20</small></span>
            </div>
            <div class="content-box">
              <ul class="post-info">
                <li><i class="fa fa-user"></i>Admin</li>
                <li><i class="fa fa-comments"></i>October 19, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Retore Lighting Design <br />in The Hotel</a></h4>
              <a href="news-details.html" class="read-more">Read More<i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
          <div class="inner-box wow fadeInLeft" data-wow-delay="200ms">
            <div class="image-box">
              <figure class="image overlay-anim"><a href="news-details.html"><img src="images/resource/news-2.jpg" alt=""></a></figure>
              <span class="date">DEC<br /><small>20</small></span>
            </div>
            <div class="content-box">
              <ul class="post-info">
                <li><i class="fa-solid fa-user"></i>Admin</li>
                <li><i class="fa-solid fa-comments"></i>0 comments</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Swiming Benefits is <br />Good For Your Health</a></h4>
              <a href="news-details.html" class="read-more">Read More<i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <!-- News Block -->
        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="500ms">
          <div class="inner-box wow fadeInLeft" data-wow-delay="300ms">
            <div class="image-box">
              <figure class="image overlay-anim"><a href="news-details.html"><img src="images/resource/news-3.jpg" alt=""></a></figure>
              <span class="date">DEC<br /><small>20</small></span>
            </div>
            <div class="content-box">
              <ul class="post-info">
                <li><i class="fa-solid fa-user"></i>Category</li>
                <li><i class="fa-solid fa-comments"></i>October 19, 2025</li>
              </ul>
              <h4 class="title"><a href="news-details.html">Avalible Now Health <br />Club For Your Fitness </a></h4>
              <a href="news-details.html" class="read-more">Read More<i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- End news section -->

@endsection