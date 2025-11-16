@extends('frontend.layouts.layouts')

@section('section')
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
                            <li class="active2">Change Password</li>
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
                            <form action="{{ route('student.change_password.post') }}" method="POST">
                                @csrf
                                <h3>Change Password</h3>


                                <div class="form-group position-relative clearfix">
                                    <input name="current_password" type="text" class="form-control"
                                        placeholder="Old Password" required>
                                        @error('current_password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror

                                </div>
                                <div class="form-group clearfix position-relative password-wrapper">
                                    <input name="new_password" type="password" class="form-control"
                                        placeholder="New Password" value="{{ old('new_password') }}" required>
                                        @error('new_password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group clearfix position-relative password-wrapper">
                                    <input name="confirm_password" type="password" class="form-control"
                                        placeholder="Confirm Password" value="{{ old('confirm_password') }}" required>
                                        @error('confirm_password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>




                                <div class="checkbox form-group clearfix">
                                    <!--    <div class="form-check float-start">
                                            <input class="form-check-input" type="checkbox" id="rememberme">
                                            <label class="form-check-label" for="rememberme">
                                                Remember me
                                            </label>
                                        </div> -->
                                    <!--  <a href="#" class="link-light float-start forgot-password">Forgot your password?</a> -->
                                </div>

                                <div class="form-group clearfix mb-0">
                                    <button type="submit" class="btn-primary btn-lg btn-theme">Update</button>
                                </div>





                            </form>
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
