@extends('frontend.layouts.layouts')

@section('section')
    <!--==============================
            MENU START
        ===============================-->

    <!--==============================
            MENU END
        ===============================-->


    <!--==============================
            BREADCRUMB START
        ===============================-->
    <section class="tf__breadcrumb login__breadcrumb">
        <!--  <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tf__breadcrumb_text">
                            <h1>About Us</h1>
                           
                        </div>
                    </div>
                </div>
            </div> -->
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
                            <li class="active2">Login</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!--==============================
            ABOUT PAGE START
        ===============================-->
    <section class="tf__about_us pt_30  pb_60">
        <div class="container">
            <div class="login-25 col-md-8 offset-md-2">
                <div class="row">
                    <div class="col-lg-6 pl-0 form-section">
                        <div class="form-inner">
                            <h3> Raghav Educon Login</h3>

                            <form action="{{ route('student.costom_login') }}" method="POST">
                                @csrf
                                <div class="form-group position-relative clearfix">
                                    <input name="email" type="email" class="form-control" placeholder="Email Address" required>

                                </div>
                                <div class="form-group clearfix position-relative password-wrapper">
                                    <input name="password" type="password" class="form-control" placeholder="Password" required>

                                </div>
                                <!-- <div class="checkbox form-group clearfix">
                            
                                <a href="#" class="link-light float-start forgot-password">Forgot your password?</a>
                            </div> -->
                                <div class="form-group clearfix mb-0">
                                    <button type="submit" class="btn-primary btn-lg btn-theme">Login</button>
                                </div>
                                <div class="extra-login clearfix">
                                    <span>Or Login With</span>
                                </div>
                            </form>
                            <div class="clearfix"></div>

                            <p>Don't have an account yet? <a href="{{ route('student.ragister') }}" class="thembo"> Register
                                    here</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 pl-0 align-self-center form-text">
                        <div class="info clearfix align-self-center">
                            <img src="{{ asset('frontend/images/login_img.jpg') }}">
                        </div>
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
@endsection
