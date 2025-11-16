@extends('frontend.layouts.layouts')

@section('section')
    <!--==============================
                        MENU END
                    ===============================-->


    <!--==============================
                        BREADCRUMB START
                    ===============================-->
    <section class="tf__breadcrumb" style="background: url('{{ asset('/frontend/images/breadcrumb_bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tf__breadcrumb_text">
                        {{-- @foreach ($courses as $_course)
                            <h1>{{ $_course->sub_category_name }}</h1>
                        @endforeach --}}
                        <h1>{{ $course->sub_category_name }}</h1>


                        <!--    <ul>
                                            <li><a href="#">Courses</a></li>
                                             <li><a href="#">Our Courses</a></li>
                                              <li><a href="#">NSDC</a></li>
                                            <li>Health Care</li>
                                        </ul> -->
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
                            <li><a href="#">Our Courses</a></li>
                            <li><a href="#">NSDC</a></li>
                            <li class="active2">Health Care</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
                        COURSES DETAILS PAGE START
                    ===============================-->
    <section class="tf__courses_details_page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 wow fadeInUp" data-wow-duration="1s">
                    <div class="tf__courses_details_area">
                        <!--    <div class="tf__courses_details_img">
                                            <img src="images/course_details_img.jpg" alt="course" class="img-fluid w-100">
                                        </div> -->

                        <div class="tf__course_overview">
                            <h3>{{ $course->sub_category_name }}</h3>
                            {{-- {!! strip_tags($course->content) !!} --}}
                            {!! $course->content !!}
                            {{-- <p>Lorem ipsum dolor sit amet consectetur. Condimentum et eget faucibus tempor.
                                Amet odio diam mattis volutpat sed platea sed pulvinar. Arcu ut urna
                                sagittis sit eu ante ut urna facilisis. In viverra dui malesuada adipiscing
                                velit erat eu. Commodo justo id amet scelerisque gravida id neque. Euismod
                                nisi venenatis arcu nibh pellentesque nam bibendum proin consequat. Lectus
                                congue congue vitae enim dignissim justo. Sagittis eu et tellus morbi
                                maecenas egestas ullamcorper euismod vulputate. Nulla in elit in amet vitae
                                aliquam.</p>
                            <h3>What will you learn from this course?</h3>
                            <p>Lectus congue congue vitae enim dignissim justo. Sagittis eu et tellus morbi
                                maecenas egestas ullamcorper euismod vulputate. Nulla in elit in amet vitae
                                aliquam.</p>
                            <ul>
                                <li>Basic knowledge and detailed understanding of CSS3 to create attract
                                    websites</li>
                                <li>Details Idea about HTMLS, Creating Basic Web Pages using HTMLS</li>
                                <li>Web Page Layout Design and Slider Creation </li>
                                <li>Image Insert method af web site </li>
                                <li>Creating Styling Web Pages Using CSS3</li>

                            </ul>
                            <h3>Details about the course</h3>
                            <p>Being able to speak Engltst' fluently iS an important skill in this age.
                                Having spoken English skills can help you
                                advance in every stage ot lite. Acquiring English speaking SkillS or correct
                                pronunciation ot English is very
                                important.</p>
                            <p>There are many people who know English well, but teel reluctant to speak
                                English due to lack Ot confidence. Ten
                                Minute School brings you the spoken English.</p> --}}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="tf__related_item pt_60 xs_pt_60 pb_60 xs_pb_60 mt">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 m-auto">
                    <div class="tf__section_heading heading_center mb_5">
                        <h2>Some More Courses Video For You</h2>
                    </div>
                </div>
            </div>
            <div class="row">

                @if (session('USER_LOGIN'))
                    @foreach ($more_course as $item)
                        {{-- <h1></h1> --}}
                        @php
                            $videoId = getYoutubeVideoId($item->video_url);
                        @endphp

                        <div class="col-xl-3 wow fadeInUp" data-wow-duration="1s">
                            <div class="video_outer">
                                <div class="video_frame">
                                    {{-- <img src="{{ asset('frontend/images/video_2.jpg') }}">https://www.youtube.com/embed/ --}}

                                    <iframe width="560" height="315"
                                        src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>


                                    {{-- <iframe  src="https://www.youtube.com/embed/{{ $item->video_url }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"  allowfullscreen></iframe> --}}
                                </div>

                                <div class="video_outer_content">
                                    {{-- <h2>Healthcare Field with Full Case Study </h2> --}}
                                    <h2>{{ $item->video_title }}</h2>
                                </div>

                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info">
                        Please log in to access the videos.
                    </div>
                @endif



                {{-- <div class="col-xl-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="video_outer">
                        <div class="video_frame">
                            <img src="{{ asset('frontend/images/video_2.jpg') }}">
                        </div>

                        <div class="video_outer_content">
                            <h2>Healthcare Field with Full Case Study </h2>
                        </div>

                    </div>
                </div> --}}
                {{-- <div class="col-xl-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="video_outer">
                        <div class="video_frame">
                            <img src="{{ asset('frontend/images/video_2.jpg') }}">
                        </div>

                        <div class="video_outer_content">
                            <h2>Healthcare Field with Full Case Study </h2>
                        </div>

                    </div>
                </div> --}}

                {{-- <div class="col-xl-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="video_outer">
                        <div class="video_frame">
                            <img src="{{ asset('frontend/images/video_2.jpg') }}">
                        </div>

                        <div class="video_outer_content">
                            <h2>Healthcare Field with Full Case Study </h2>
                        </div>

                    </div>
                </div> --}}



            </div>
        </div>
    </section>
    <!--==============================
                        COURSES DETAILS PAGE END
                    ===============================-->


    <!--==============================
                        FOOTER START
                    ===============================-->

    <!--==============================
                        FOOTER END
                    ===============================-->
    <!--==============================
                        SCROLL BUTTON START
                    ===============================-->
    <div class="tf__scroll_btn"><i class="far fa-long-arrow-up"></i></div>
    <!--==============================
                        SCROLL BUTTON END
                    ===============================-->
    <!-- <script type="text/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script> -->
    <!--jquery library js-->
@endsection
