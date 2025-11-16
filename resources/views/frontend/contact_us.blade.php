@extends('frontend.layouts.layouts')

@section('section')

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
                        <h1>contact us</h1>
                         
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
                            <li class="active2">Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--==============================
        CONTACT PAGE START
    ===============================-->
    <section class="tf__contact_page"> 
        <div class="container">
        
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="row">
            <div class="col">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
            <div class="row">
                <h2>Get In Touch With Us</h2>
                <div class="col-xl-6">
                    <div class="row">
                        


 <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="tf__contact_info">
                                <i class="fas fa-map-marker-alt"></i>
                                <h3>Office</h3>
                                 
                                <p>Near IIMT College, Panchsheel Colony, Ramghat Road, Aligarh 202001 (U.P) INDIA</p>
                            </div>
                        </div>


                        <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="tf__contact_info">
                                <i class="fas fa-envelope"></i>
                                <h3>Email</h3>
                                
                                <p>www.raghaveducon.org</p>
                            </div>
                        </div>
                       
                        <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="tf__contact_info">
                                <i class="fas fa-phone-alt"></i>
                                <h3>Phone</h3>
                                <p>+91 8881022224</p>
                            </div>
                        </div>
                        <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="tf__contact_info">
                                <i class="fas fa-clock"></i>
                                <h3>Working Hours</h3>
                                 <p>09:00am - 10:00pm</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-duration="1s">
                    <form class="tf__contact_form" id="contactForm" class="contact-form-style text-center">
                        @csrf
                        
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="tf__form_single_input">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" placeholder="Name">
                                </div>
                            </div>
                            <!-- Other form fields (email, phone, message) go here -->
                            <div class="col-xl-12">
                                <div class="tf__form_single_input">
                                    <label>Email</label>
                                    <input type="email" name="email" placeholder="example@gmail.com">
                                </div>
                            </div>

                            <div class="col-xl-12 col-md-6">
                                <div class="tf__form_single_input">
                                    <label>Phone</label>
                                    <input type="tel" name="phone" maxlength="10" max="10" placeholder="Phone">
                                </div>
                            </div>


                            {{-- <label>Name</label>
                            <input type="text" name="name" placeholder="Name">
                        </div>
                    </div>
                    <div class="col-xl-12 col-md-6">
                        <div class="tf__form_single_input">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="example@gmail.com">
                        </div>
                    </div>
                    <div class="col-xl-12 col-md-6">
                        <div class="tf__form_single_input">
                            <label>Phone</label>
                            <input type="tel" name="phone" maxlength="10" max="10" placeholder="Phone">
                        </div>
                    </div> --}}





                            
                            <div class="col-xl-12">
                                <div class="tf__form_single_input">
                                    <label for="message">Message</label>
                                    <textarea rows="4" name="message" id="message" placeholder="Type here.."></textarea>
                                </div>
                                <button type="submit" class="tf__common_btn">Send message</button>
                            </div>
                        </div>
                    </form>
                </div>  
                <div class="col-12 wow fadeInUp pb_60 xs_pb_60" data-wow-duration="1s">
                    <div class="tf__contact_map mt_120 xs_mt_80">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3525.4779093170987!2d78.10358037422766!3d27.91799071617177!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3974a5ac89a6d49b%3A0x62a80c3b3ab9c766!2sPanchsheel%20colony%20Aligarh!5e0!3m2!1sen!2sin!4v1701422927263!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
        CONTACT PAGE END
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
-->
<!-- Load jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Load toastr after jQuery -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
        
            contactForm.addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent default form submission
        
                const formData = new FormData(contactForm);
        
                fetch("{{ route('enquiry') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    body: formData,
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        toastr.success("Message sent successfully!");
                        contactForm.reset();
                    } else {
                        toastr.error(data.message || "Error: Something went wrong");
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    toastr.error("Error: Something went wrong");
                });
            });
        });
        </script>
        

@endsection