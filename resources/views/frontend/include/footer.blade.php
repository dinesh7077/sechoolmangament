<section class="tf__footer" style="background: url({{asset('frontend/images/footer_bg.png')}});">
    <div class="tf__footer_overlay pt_60 xs_pt_60">
      <div class="container">
        <div class="row justify-content-between">
          <div class="col-xl-3 col-md-8 col-lg-7">
            <div class="tf__footer_content">
              <h3>ABOUT INFO</h3>
              <p class="footer_description">A haven where the seeds of learning are sown, cultivated, and ultimately harvested to shape the future. </p>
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
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about_us') }}">About Us</a></li>
                <li><a href="#">Gallery</a></li>
                <li><a href="#">Enquiry</a></li>
                <li><a href="{{ route('contact_us') }}">Contact Us</a></li>
              </ul>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 col-lg-5 order-lg-4">
            <div class="tf__footer_content tf__footer_location">
              <h3>GET IN TOUCH</h3>
              <p> <i class="fas fa-map-marker-alt"></i> <span>Near IIMT College, Panchsheel Colony, Ramghat Road, Aligarh 202001 (U.P) INDIA</span> </p>
              <p> <i class="fas fa-phone-alt"></i> <span>+91 8881022224</span> <span>+91 8881022224</span> </p>
              <p> <i class="fas fa-envelope"></i> <span>www.raghaveducon.org</span> </p>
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
                <li><a href="#"> <img src="{{ asset('frontend/images/hexa_global_logo.jpg') }}"></a></li>
                            </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>