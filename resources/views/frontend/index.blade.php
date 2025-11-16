@extends('frontend.layouts.layouts')

@section('section')
<section class="tf__banner" style="background: url(frontend/images/banner_bg.jpg);">
    <div class="container">
      <div class="row justify-content-between">
        <div class="col-xxl-6 col-md-10 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
          <div class="tf__banner_text">
            <h5>Discover your journey</h5>
            {{-- <h1>The Best <span>Certified Training</span> Courses</h1> --}}
            <h1>THE BEST <span>CERTIFIED TRAINING</span> COURSES</h1>
            {{-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry Lorem Ipsum is simply dummy text of the printing and typesetting industry. </p> --}}
            <p>In the dynamic landscape of education and professional development, the pursuit of certified courses has become integral to staying relevant
              and competitive. The best certified courses not only equip individuals with specialized knowledge but also carry the weight of industry
              recognition, validating one's skills and expertise. </p>
            <a class="tf__common_btn" href="#">All Course <i class="far fa-long-arrow-right"></i></a> </div>
        </div>
        <div class="col-xxl-6 col-lg-6  wow fadeInRight" data-wow-duration="1s">
          <div class="tf__banner_img">
            <div class="img"> <img src="{{ asset('frontend/images/banner_img.png')}}" alt="banner" class="img-fluid w-100"> </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--==============================
          BANNER END
      ===============================-->
  <!--==============================
          CATEGORY START
      ===============================-->
  <!--  <section class="tf__category pt_110 xs_pt_75 pb_120 xs_pb_80" style="background: url(images/category_bg.jpg);">
          <div class="container">
              <div class="row">
                  <div class="col-xl-6 col-md-9 col-lg-7 m-auto">
                      <a href="#" class="tf__section_heading heading_center  mb_30">
                          <h2>Explore Our Categories</h2>
                          <p>Take your learning organization to the next level. to the next level. Who will
                              share their knowledge to people around the world.</p>
                      </a>
                  </div>
              </div>
              <div class="row">
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_1">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_1.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>Data Science</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_2">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_2.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>Finance</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_3">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_3.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>Content Writing</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_4">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_4.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>English</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_2">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_5.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>Development</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_4">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_6.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>Email Marketing</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_2">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_7.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>Chemistry</h3>
                      </a>
                  </div>
                  <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                      <a href="#" class="tf__category_item category_3">
                          <div class="tf__category_logo">
                              <img src="images/category_icon_8.png" alt="category" class="img-fluid w-100">
                          </div>
                          <h3>IT / Technology</h3>
                      </a>
                  </div>
              </div>
          </div>
      </section> -->
  <!--==============================
          CATEGORY END
      ===============================-->
  <!--==============================
          ABOUT US END
      ===============================-->
  <section class="tf__about_us pt_80 pb_60" style="background: url(frontend/images/about_section_bg.jpg);">
    <div class="container">
      <div class="row justify-content-between">
        <div class="col-xl-5 col-md-9 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
          <div class="tf__about_us_img">
            <div class="img_1"> <img src="frontend/images/about-_img_1.jpg" alt="about us" class="img-fluid w-100"> </div>
            <div class="img_2"> <img src="frontend/images/about-_img_2.jpg" alt="about us" class="img-fluid w-100"> </div>
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-duration="1s">
          <div class="tf__about_us_text">
            <div class="tf__section_heading mb_25">
              <h2>ABOUT RAGHAV EDUCON</h2>
            </div>
            {{-- <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p> --}}
            <p>Raghav Gorup of Education is established with a mission to be Center of Excellence in management Education, IT Education, Research And Consultancy
              Education of RG is aimed to changing the mindset of the young Generation encouraging them towards independent thinking and relealizing them
              inner parental for their own benefit and that their Organizatios. We at RG place great emphasis and the holistic development of there to be tomorrow
              executive by in calculating in them positive attitude, value commitment and dedication to make noticeable contribution in the organization endeavor</p>
            <ul class="d-flex flex-wrap">
              <li> <span> <i class="fas fa-star"></i> </span>
                <h4>Build your career</h4>
                <!--  <p>Online course quickly from anywhere.</p> -->
              </li>
              <li> <span> <i class="fas fa-pencil-ruler"></i> </span>
                <h4>Grow your skill</h4>
                <!--  <p>Online course quickly from anywhere.</p> -->
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--==============================
          ABOUT US END
      ===============================-->
  <!--==============================
          COURSES START
      ===============================-->
  <section class="tf__courses pt_60 pb_60" style="background: url(frontend/images/courses_bg.jpg);">
    <div class="container">
      <div class="row">
        <div class="col-xl-6 col-md-9 col-lg-7 m-auto">
          <div class="tf__section_heading heading_center mb_30">
            <h2>Our Courses</h2>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="our_courses">
          <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img"> <img src="frontend/images/courses_img_1.jpg" alt="courses" class="img-fluid w-100"> <a class="category" href="#">NSDC</a> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">NSDC</a> </div>
              <!--  <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                              <li>
                                  <span>
                                      <img src="images/user_icon.svg" alt="user" class="img-fluid w-100">
                                  </span>
                                  110 Students
                              </li>
                              <li>
                                  <span>
                                      <img src="images/doller_icon.svg" alt="user" class="img-fluid w-100">
                                  </span>
                                  80.00
                              </li>
                          </ul> -->
            </div>
          </div>
          <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img"> <img src="frontend/images/courses_img_2.jpg" alt="courses" class="img-fluid w-100"> <a class="category sky" href="#">Professional Courses</a> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Professional Courses</a> </div>
            </div>
          </div>
          <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img"> <img src="frontend/images/courses_img_3.jpg" alt="courses" class="img-fluid w-100"> <a class="category green" href="#">Vocational Courses</a> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Vocational Courses</a> </div>
            </div>
          </div>
          <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img"> <img src="frontend/images/courses_img_3.jpg" alt="courses" class="img-fluid w-100"> <a class="category sky" href="#">Competative Courses</a> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Competative Courses</a> </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
          <div class="box1"><i class="fas fa-user" aria-hidden="true"></i> Become  A Training Center</div>
        </div>
        <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
          <div class="box2"><i class="fas fa-graduation-cap" aria-hidden="true"></i>Find A training Center</div>
        </div>
        <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
          <div class="box3"><i class="fas fa-users" aria-hidden="true"></i>Become An Industry Partner</div>
        </div>
      </div>
    </div>
  </section>
  <!--==============================
          COURSES END
      ===============================-->
  <!--==============================
          STUDENT CHOOSE START
      ===============================-->
  <section class="tf__related_item pt_60 xs_pt_70 pb_60 xs_pb_60"
          style="background: url(frontend/images/student_choose_bg.jpg);">
    <div class="container">
      <div class="row">
        <div class="col-xl-6 col-md-9 col-lg-7 m-auto">
          <div class="tf__section_heading heading_center">
            <h2>Trending Courses</h2>
          </div>
        </div>
      </div>
      <div class="row ">
        <div class="blog_slider">
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/data_entry.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Domestic Data Entry Operator</a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/Helpdesk.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Domestic IT Helpdesk Attendant</a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/Web-Developer.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Web Developer<br>
                </a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/Desktop-Publishing.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Associate - Desktop Publishing</a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/data_entry.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Domestic Data Entry Operator</a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/Helpdesk.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Domestic IT Helpdesk Attendant</a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/Web-Developer.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Web Developer<br>
                </a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 wow fadeInUp" data-wow-duration="1s" style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
            <div class="tf__single_courses">
              <div class="tf__single_courses_img2"> <img src="frontend/images/Desktop-Publishing.jpg" alt="courses" class="img-fluid w-100"> </div>
              <div class="tf__single_courses_text"> <a class="title" href="#">Associate - Desktop Publishing</a> </div>
              <ul class="tf__single_courses_footer d-flex flex-wrap justify-content-between">
                <li> IT-ITeS Sector Skills Council </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--==============================
          STUDENT CHOOSE END
      ===============================-->
  <!--==============================
          EVENT START
      ===============================-->
  <section class="tf__event pt_60 pb_60" style="background: url(frontend/images/event_bg.jpg);">
    <div class="container">
      <div class="row">
        <div class="col-xl-8 col-md-9 col-lg-8 m-auto">
          <div class="tf__section_heading heading_center">
            <h2>FIND THE RIGHT ONLINE COURSES FOR YOU</h2>
            <p>Our commitment to excellence is woven into every aspect of our virtual classrooms, where cutting-edge content meets engaging instructional
              design.</p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_event">
            <div class="tf__single_event_date"> <img src="frontend/images/video.jpg" alt="event" class="img-fluid w-100"> </div>
            <div class="tf__single_event_text">
              <h3>Bachelor of Arts (BA)</h3>
              <ul>
                <!--  <li><i class="fal fa-stopwatch"></i> 9.00 AM</li> -->
                <li><i class="far fa-book"></i>12 Lessons</li>
              </ul>
              <p>Turn your aspirations into accomplishments with the flexibility of online learning for a BA</p>
              <a href="#">View Details <i class="far fa-long-arrow-right"></i></a> </div>
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_event">
            <div class="tf__single_event_date"> <img src="frontend/images/video.jpg" alt="event" class="img-fluid w-100"> </div>
            <div class="tf__single_event_text">
              <h3>Bachelor of Business Administration (BBA)</h3>
              <ul>
                <!--  <li><i class="fal fa-stopwatch"></i> 9.00 AM</li> -->
                <li><i class="far fa-book"></i>12 Lessons</li>
              </ul>
              <p>Our online BBA program redefines business education, making it accessible, flexible, and tailored to your ambitions</p>
              <a href="#">View Details <i class="far fa-long-arrow-right"></i></a> </div>
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_event">
            <div class="tf__single_event_date"> <img src="frontend/images/video.jpg" alt="event" class="img-fluid w-100"> </div>
            <div class="tf__single_event_text">
              <h3>Bachelor of Library Science</h3>
              <ul>
                <!--  <li><i class="fal fa-stopwatch"></i> 9.00 AM</li> -->
                <li><i class="far fa-book"></i>12 Lessons</li>
              </ul>
              <p>Embrace the digital realm of library science. Our online B.Lib program is the gateway to a world of information management,
                connecting passionate learners to a dynamic and evolving field."</p>
              <a href="#">View Details <i class="far fa-long-arrow-right"></i></a> </div>
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_event">
            <div class="tf__single_event_date"> <img src="frontend/images/video.jpg" alt="event" class="img-fluid w-100"> </div>
            <div class="tf__single_event_text">
              <h3>Bachelor of Commerce</h3>
              <ul>
                <!--  <li><i class="fal fa-stopwatch"></i> 9.00 AM</li> -->
                <li><i class="far fa-book"></i>12 Lessons</li>
              </ul>
              <p>Elevate your understanding of commerce without leaving your comfort zone.</p>
              <a href="#">View Details <i class="far fa-long-arrow-right"></i></a> </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--==============================
          EVENT END
      ===============================-->
  <!--==============================
          TESTIMONIAL START
      ===============================-->
      
          
     
  <section class="tf__testimonial pt_110 xs_pt_75 pb_115 xs_pb_75"
          style="background: url(frontend/images/testimonial_bg.jpg);">
    <div class="container">
      <div class="row">
        <div class="col-xl-6 col-md-9 col-lg-7 m-auto text-center">
          <div class="tf__section_heading mb_60">
            <h2>TESTIMONLAS</h2>
            
            <p>Take your learning organization to the next level. to the next level. Who will
              share their knowledge to people around the world.</p>
          </div>
        </div>
      </div>
      <div class="row testi_slider">
        @foreach (testimonials() as $_testimonials)
        <div class="col-xl-4 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_testimonial">
         
            <div class="img"> <img src="{{ asset('testimonials_image/' . $_testimonials->file) }}" alt="testimonial" class="img-fluid w-100"> </div>
       
            <h4>{{ $_testimonials->name }}</h4>
          
            <span>{{ $_testimonials->designation }}</span>
            <p class="rating"> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> </p>
              <p>{{ $_testimonials->testimonials_content }}</p>
          </div>
        </div>
        @endforeach
        {{-- <div class="col-xl-4 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_testimonial">
            <div class="img"> <img src="frontend/images/testimonial_img_2.jpg" alt="testimonial" class="img-fluid w-100"> </div>
            <h4>Leslie Alexander</h4>
            <span>Dog Trainer</span>
            <p class="rating"> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> </p>
            <p class="description">Lorem ipsum dolor sit amet consectetur. Hac ullamcorper nisi con velit
              eget dignissim pharetra at. Libero ultrices semper aliquet fusce aliquam nunc. Platea cursus
              in duis semper non lectus. Facili nibh duis viverra faucibus a turpis.</p>
          </div>
        </div> --}}
        {{-- <div class="col-xl-4 wow fadeInUp" data-wow-duration="1s">
          <div class="tf__single_testimonial">
            <div class="img"> <img src="{{asset('frontend/images/testimonial_img_1.jpg')}}" alt="testimonial" class="img-fluid w-100"> </div>
            <h4>Leslie Alexander</h4>
            <span>Dog Trainer</span>
            <p class="rating"> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> <i class="fas fa-star"></i> </p>
            <p class="description">Lorem ipsum dolor sit amet consectetur. Hac ullamcorper nisi con velit
              eget dignissim pharetra at. Libero ultrices semper aliquet fusce aliquam nunc. Platea cursus
              in duis semper non lectus. Facili nibh duis viverra faucibus a turpis.</p>
          </div>
        </div> --}}
      </div>
    </div>
  </section>
 
  <!--==============================
          TESTIMONIAL END
      ===============================-->
  <!--==============================
          CERTIFICATE START
      ===============================-->
  <section class="tf__certificate" style="background: url(frontend/images/certificate_bg.jpg);">
    <div class="tf__certificate_overlay pt_60 pb_60 xs_pb_5">
      <div class="container">
        <div class="row">
          <div class="col-xl-3 col-md-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_certificate"> <span> <img src="{{asset('frontend/images/certificate_icon_1.png')}}" alt="icon" class="img-fluid w-100"> </span>
              <h4>Online Certification</h4>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_certificate"> <span> <img src="{{asset('frontend/images/certificate_icon_2.png')}}" alt="icon" class="img-fluid w-100"> </span>
              <h4>Top Instructors</h4>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_certificate"> <span> <img src="frontend/images/certificate_icon_3.png" alt="icon" class="img-fluid w-100"> </span>
              <h4>Unlimited Access</h4>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-lg-3 wow fadeInUp" data-wow-duration="1s">
            <div class="tf__single_certificate"> <span> <img src="frontend/images/certificate_icon_4.png" alt="icon" class="img-fluid w-100"> </span>
              <h4>Experienced Members</h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--==============================
          CERTIFICATE END
      ===============================-->
  <!--==============================
          INSTRUCTOR START
      ===============================-->
  <section class="tf__instructor" style="background: url(frontend/images/instructor_bg.jpg);">
    <div class="tf__instructor_overlay  pt_110 xs_pt_75 pb_80 xs_pb_40">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-md-9 col-lg-7 m-auto">
            <div class="tf__section_heading heading_center mb_35 xs_mb_30">
              <h2>Center Lifecycle</h2>
              <p>5 steps towards building a skilled nation</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection