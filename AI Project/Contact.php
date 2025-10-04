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
      margin-bottom: 80px;
    ">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;
      ">
        🤖 Contact the Creator of This Platform
      </h2>
    </div>
  </div>
</div>

<!-- ✅ Contact Form -->
<div class="row justify-content-center">
  <div class="col-12 col-md-10 col-lg-8">
    <div class="contact_form">
      <form id="main_contact_form" action="connect.php" method="POST">
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="group wow fadeInUp" data-wow-delay="0.2s">
              <input type="text" name="name" id="name" required>
              <span class="highlight"></span>
              <span class="bar"></span>
              <label>Name</label>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <div class="group wow fadeInUp" data-wow-delay="0.3s">
              <input type="email" name="email" id="email" required>
              <span class="highlight"></span>
              <span class="bar"></span>
              <label>Email</label>
            </div>
          </div>
          <div class="col-12">
            <div class="group wow fadeInUp" data-wow-delay="0.4s">
              <input type="text" name="subject" id="subject" required>
              <span class="highlight"></span>
              <span class="bar"></span>
              <label>Subject</label>
            </div>
          </div>
          <div class="col-12">
            <div class="group wow fadeInUp" data-wow-delay="0.5s">
              <textarea name="message" id="message" required></textarea>
              <span class="highlight"></span>
              <span class="bar"></span>
              <label>Message</label>
            </div>
          </div>
          <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.6s" style="margin-bottom: 0px;">
            <button type="submit" class="more-btn">Send Message</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ✅ Workspace Location Section -->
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
      margin-bottom: 80px;
    ">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;
      ">
        📌 My AI Workspace Location
      </h2>
    </div>
  </div>
</div>

<!-- ✅ Google Map Embed Section -->
<div class="container mb-5">
  <div class="d-flex justify-content-center">
    <div class="w-100" style="
      max-width: 1000px;
      overflow: hidden;
      border-radius: 20px;
      border: 1px solid rgba(0, 255, 255, 0.2);
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      margin-top: 40px;
    ">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m21!1m12!1m3!1d385.4904694366047!2d73.0411474486194!3d24.000019576098037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m6!3e6!4m0!4m3!3m2!1d24.00020906056357!2d73.04136507683309!5e1!3m2!1sen!2sin!4v1749919940566!5m2!1sen!2sin"
        width="100%" height="450" style="border:0;" allowfullscreen=""
        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</div>

<!-- ✅ Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function(){
  $("#main_contact_form").on("submit", function(e){
    e.preventDefault(); // prevent page reload

    $.ajax({
      type: "POST",
      url: "connect.php",
      data: $(this).serialize(),
      success: function(){
        Swal.fire({
          title: '🚀 Message Sent!',
          text: 'Thanks! Your message has been successfully delivered.',
          icon: 'success',
          background: '#0b0e1a',
          color: '#e0f7ff',
          confirmButtonText: 'Awesome!',
          confirmButtonColor: '#00ffff',
          customClass: {
            popup: 'swal2-glow'
          }
        });
        $("#main_contact_form")[0].reset();
      },
      error: function(){
        Swal.fire({
          title: '❌ Error!',
          text: 'Something went wrong. Please try again.',
          icon: 'error',
          background: '#0b0e1a',
          color: '#ffe6e6',
          confirmButtonText: 'Retry',
          confirmButtonColor: '#ff0066',
          customClass: {
            popup: 'swal2-glow-error'
          }
        });
      }
    });
  });
});

// ✅ Custom Glow CSS
const style = document.createElement('style');
style.textContent = `
.swal2-glow {
  border: 1px solid rgba(0, 255, 255, 0.4);
  box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
  border-radius: 20px;
}
.swal2-glow-error {
  border: 1px solid rgba(255, 0, 100, 0.4);
  box-shadow: 0 0 25px rgba(255, 0, 100, 0.3);
  border-radius: 20px;
}
.swal2-confirm {
  background: linear-gradient(90deg, #ff00ff, #00ffff);
  color: #fff !important;
  box-shadow: 0 0 15px rgba(0,255,255,0.4);
  border-radius: 10px !important;
}
`;
document.head.appendChild(style);
</script>

<?php 
include 'footer.php'
?>
