<?php 
    include 'header.php'
?>

<!-- ✅ Glowing Title Section (Below Header) -->
<div class="container" style="margin-top: 120px;">
  <div class="d-flex justify-content-center">
    <div class="d-inline-flex align-items-center justify-content-center w-100 px-5 py-4 glow-title-box" style="
      max-width: 900px;
      background: rgba(0, 255, 255, 0.07);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 20px;
      border: 1px solid rgba(0, 255, 255, 0.3);
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.25);
    ">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;
      ">
        ✨ Sign Up to Explore AI Tools
      </h2>
    </div>
  </div>
</div>

     <section class="features section-padding-100 ">

        <div class="container">
            <div class="section-heading text-center">
                
                <div class="dream-dots justify-content-center fadeInUp" data-wow-delay="0.2s">
                     <!-- <span>Signup Now!</span> -->
                </div>
                <!-- <h2 class="fadeInUp" data-wow-delay="0.3s">Signup Form</h2>
                <p class="fadeInUp" data-wow-delay="0.4s">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed quis accumsan nisi Ut ut felis congue nisl hendrerit commodo.</p> -->
            </div>
            <div class="row align-items-center">

                <div class="service-img-wrapper col-lg-5 col-md-12 col-sm-12 no-padding-right">
                    <div class="features-list">
                        <div class="who-we-contant text-center">
                        
                            <div class="signup_form mb-30">
                                <form action="#" method="post" id="main_signup_form" novalidate="">
                                    <div class="row">
                                        <div class="col-12">
                                            <div id="success_fail_info"></div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="group">
                                                <input type="text" name="name" id="name" required="">
                                                <span class="highlight"></span>
                                                <span class="bar"></span>
                                                <label>Full Name</label>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12">
                                            <div class="group" >
                                                <input type="text" name="email" id="email" required="">
                                                <span class="highlight"></span>
                                                <span class="bar"></span>
                                                <label>Email</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="group">
                                                <input type="password" name="password" id="password" required="">
                                                <span class="highlight"></span>
                                                <span class="bar"></span>
                                                <label>Password</label>
                                            </div>
                                        </div>
                                        <div class="col-12 text-center">
                                            <button type="submit" class="more-btn w-100">Signup Now</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <p>Already have an account? <a href='Login.php'>Login Now</a></p>

                            <a class="pricing-item v2">
                                <img src="img/icons/w1.png" width="25" class="wal-icon" alt=""> Connect with Google
                            </a>
                            <a class="pricing-item v2">
                                <img src="img/icons/w2.png" width="25" class="wal-icon" alt="">Connect with Facebook
                            </a>
                        </div>
                    </div>
                </div>

                <div class="service-img-wrapper col-lg-7 col-md-12 col-sm-12 mt-s">
                    <div class="image-box">
                        <img src="img/core-img/platform.png" class="center-block img-responsive phone-img" alt="">
                        <img src="img/core-img/rings.png" class="center-block img-responsive rings " alt="">
                    </div>
                </div> 
                
            </div>
        </div>
    </section>

<?php 
    include 'footer.php'
?>