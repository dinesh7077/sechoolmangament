@extends('frontend.layouts.layouts')

@section('section')
    {{-- <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no, target-densityDpi=device-dpi" />
<title>Raghav Educon</title>
<link rel="shortcut icon" type="image/x-icon" href="favicon.ico">

<link rel="stylesheet" href="css/all.min.css">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/animate.css">
<link rel="stylesheet" href="css/nice-select.css">
<link rel="stylesheet" href="css/slick.css">
<link rel="stylesheet" href="css/venobox.min.css">
<link rel="stylesheet" href="css/videoPlayer.min.css">
<link rel="stylesheet" href="css/spacing.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/responsive.css">
<link rel="stylesheet" href="css/menu.css">
</head>

<body> --}}

    {{-- <section class="tf__topbar">
  <div class="container">
    <div class="row">
      <div class="col-md-1">
        <div class="impotant-news"> News:</div>
      </div>
      <div class="col-md-11">
        <div class="tf__topbar_text">
          <div class="marquee">
            <div class="track">
              <div class="content">Certified Training Certified Training Certified Training Certified Training Certified Training Certified Training Certified Training Certified Training Certified Training</div>
            </div>
            <!-- <span class="close_topbar"><i class="far fa-times"></i></span> -->
          </div>
        </div>
      </div>
    </div>
  </div>
</section> --}}


    <!--==============================
            MENU START
        ===============================-->
    {{-- <nav class="navbar-expand-lg tf__main_menu">
  <div class="container">
    <div class="row">
      <div class="col-lg-3"> <a class="navbar-brand" href="index.html"> <img src="images/logo.jpg" class="img-fluid w-100"> </a> <a class="toggleMenu" href="#"> <i class="far fa-bars menu_bar_icon"></i> </a> </div>
      <div class="col-lg-9">
        <div class="navbar-collapse mtb-40">
          <ul class="nav2">
            <li ><a href="index.html">Home</a> </li>
            <li><a href="about.html" class="active">About us</a></li>
            <li  class="test"> <a href="#" class="parent">Our Courses <i class="far fa-angle-down" aria-hidden="true"></i></a>
              <ul>
                <li> <a href="#">NSDC</a>
                  <ul>
                    <li><a href="health-care.html">Health Care</a></li>
                    <li><a href="#">Management</a></li>
                    <li><a href="#">BFSI</a></li>
                    <li><a href="#">Constructiont</a></li>
                    <li><a href="#">IT</a></li>
                  </ul>
                </li>
                <li> <a href="#">Professional Management</a>
                  <ul>
                    <li><a href="#">HealthCare</a></li>
                    <li><a href="#">Management</a></li>
                    <li><a href="#">BFSI</a></li>
                    <li><a href="#">Constructiont</a></li>
                    <li><a href="#">IT</a></li>
                  </ul>
                </li>
                <li> <a href="#">Vocational Courses</a>
                  <ul>
                    <li><a href="#">Vocational Course 1</a></li>
                    <li><a href="#">Vocational Course 2</a></li>
                    <li><a href="#">Vocational Course 3</a></li>
                    <li><a href="#">Vocational Course 4</a></li>
                  </ul>
                </li>
                <li> <a href="#">Competative Courses</a>
                  <ul>
                    <li><a href="#">Competative Course 1</a></li>
                    <li><a href="#">Competative Course 2</a></li>
                    <li><a href="#">Competative Course 3</a></li>
                    <li><a href="#">Competative Course 4</a></li>
                  </ul>
                </li>
              </ul>
            </li>
            <!-- <li> <a href="#">Gallery</a> </li> -->
            <li> <a href="contact.html">Enquiry</a> </li>
            <li> <a href="contact.html">Contact Us</a> </li>
            <div class="tf__right_menu d-flex flex-wrap">
              <li><a class="signin" href="#">+91 0000 000 000</a></li>
            </div>
          </ul>
        </div>
      </div>
    </div>
  </div>
</nav> --}}

    <!--==============================
            MENU END
        ===============================-->


    <!--==============================
            BREADCRUMB START
        ===============================-->
    <section class="tf__breadcrumb" style="background: url(frontend/images/breadcrumb_bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tf__breadcrumb_text">
                        <h1>About Us</h1>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
            BREADCRUMB END
        ===============================-->
    <section>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tf__breadcrumb_text">

                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li class="active2">About us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--==============================
            ABOUT PAGE START
        ===============================-->
    <section class="tf__about_us pt_120 xs_pt_80 pb_120 xs_pb_80"
        style="background: url(frontend/images/about_section_bg.jpg);">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-xl-5 col-md-9 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                    <div class="tf__about_us_img">
                        <div class="img_1">
                            <img src="{{ asset('frontend/images/about-_img_1.jpg') }}" alt="about us"
                                class="img-fluid w-100">
                        </div>
                        <div class="img_2">
                            <img src="{{ asset('frontend/images/about-_img_2.jpg') }}" alt="about us"
                                class="img-fluid w-100">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                    <div class="tf__about_us_text">
                        <div class="tf__section_heading mb_25">
                            <h2>ABOUT RAGHAV EDUCON</h2>
                        </div>
                        <p>Raghav Gorup of Education is established with a mission to be Center of Excellence in management
                            Education, IT Education, Research And Consultancy
                            Education of RG is aimed to changing the mindset of the young Generation encouraging them
                            towards independent thinking and relealizing them
                            inner parental for their own benefit and that their Organizatios. We at RG place great emphasis
                            and the holistic development of there to be tomorrow
                            executive by in calculating in them positive attitude, value commitment and dedication to make
                            noticeable contribution in the organization endeavor
                        </p>
                        <ul class="d-flex flex-wrap">
                            <li>
                                <span>
                                    <i class="fas fa-star"></i>
                                </span>
                                <h4>Build your career</h4>

                            </li>
                            <li>
                                <span>
                                    <i class="fas fa-pencil-ruler"></i>
                                </span>
                                <h4>Grow your skill</h4>

                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>







    <!--==============================
            ABOUT PAGE END
        ===============================-->



    <!--==============================
            FOOTER START
        ===============================-->
    {{-- <section class="tf__footer" style="background: url(images/footer_bg.png);">
  <div class="tf__footer_overlay pt_60 xs_pt_60">
    <div class="container">
      <div class="row justify-content-between">
        <div class="col-xl-3 col-md-8 col-lg-7">
          <div class="tf__footer_content">
            <h3> About Info</h3>
            <p class="footer_description">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. </p>
            <ul class="social_link d-flex flex-wrap">
              <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
              <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
              <li><a href="#"><i class="fab fa-twitter"></i></a></li>
              <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="col-xl-2 col-md-6 col-lg-5">
          <div class="tf__footer_content">
            <h3>Explore links</h3>
            <ul class="footer_link">
              <li><a href="index.html">Home</a></li>
              <li><a href="about.html">About Us</a></li>
              <li><a href="#">Gallery</a></li>
              <li><a href="#">Enquiry</a></li>
              <li><a href="contact.html">Contact Us</a></li>
            </ul>
          </div>
        </div>
        <div class="col-xl-3 col-md-6 col-lg-5 order-lg-4">
          <div class="tf__footer_content tf__footer_location">
            <h3>Get in touch</h3>
            <p> <i class="fas fa-map-marker-alt"></i> <span>Lorem Ipsum is simply dummy text of the printing and typesetting industry.  Delhi</span> </p>
            <p> <i class="fas fa-phone-alt"></i> <span>+91 0000 000 000</span> <span>+91 0000 000 000</span> </p>
            <p> <i class="fas fa-envelope"></i> <span>info@example.com</span> </p>
          </div>
        </div>
        <div class="col-xl-3 col-md-8 col-lg-5 order-xl-4">
          <div class="tf__footer_content">
            <h3>Subscribe</h3>
            <p>You made it so simple. My new site is so much faster and easier to work with than my old
              site. I just choose the page, make the change.</p>
            <form>
              <input type="text" placeholder="Subscribe">
              <button type="submit">Subscribe</button>
            </form>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-12">
          <div class="tf__footer_bottom">
            <p>Raghav Educon © 2023, All Rights Reserved </p>
            <ul>
              <li><a href="https://www.akswebsoft.com" title="AKS Websoft Consulting Pvt. Ltd." target="_blank"> <img src="images/aks.png" alt="AKS Websoft Consulting Pvt. Ltd."></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> --}}
    <!--==============================
            FOOTER END
        ===============================-->
    <!--==============================
            SCROLL BUTTON START
        ===============================-->
    {{-- <div class="tf__scroll_btn"><i class="far fa-long-arrow-up"></i></div> --}}
    <!--==============================
            SCROLL BUTTON END
        ===============================-->
    <!-- <script type="text/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script> -->
    <!--jquery library js-->
    {{-- <script src="js/jquery-3.7.0.min.js"></script>
<!--bootstrap js-->
<script src="js/bootstrap.bundle.min.js"></script>
<!--font-awesome js-->
<script src="js/Font-Awesome.js"></script>
<!--nice select js-->
<script src="js/jquery.nice-select.min.js"></script>
<!--slick slider js-->
<script src="js/slick.min.js"></script>
<!--sticky sidebar js-->
<script src="js/sticky_sidebar.js"></script>
<!--venobox js-->
<script src="js/venobox.min.js"></script>
<!--wow js-->
<script src="js/wow.min.js"></script>
<!--video player js-->
<script src="js/videoPlayer.min.js"></script>
<!--main/custom js-->
<script src="js/main.js"></script> --}}


    {{-- </body>

 
</html> --}}
@endsection
