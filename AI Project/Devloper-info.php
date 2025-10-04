<?php 
    include 'header.php'
?>

<!-- ABOUT HERO SECTION START -->
<br><br><br>
<section class="about-hero py-5">
  <div class="container">
    <!-- Image + About Row -->
    <div class="row align-items-center gy-4">
      <!-- Circular Image -->
      <div class="col-md-6 text-center order-md-1 order-1">
        <div class="img-circle mx-auto">
  <img src="img/authors/Me.jpg" alt="Profile" class="img-fluid rounded-circle border" />
</div>

      </div>

      <!-- Introduction Box -->
      <div class="col-md-6 order-md-2 order-2">
        <div class="intro-box p-4 border rounded h-100">
          <h3 class="fw-bold mb-3"> About Me</h3>
          <ul class="list-unstyled">
            <li><strong> Name:</strong> Harsh Chaudhary</li>
            <li><strong> Age:</strong> 17 Years</li>
            <li><strong> Education:</strong> Diploma – Computer Engineering (5th Semester)</li>
            <li><strong> Skills:</strong> HTML, CSS, JavaScript, Bootstrap, PHP, MySQL</li>
            <li><strong> Projects:</strong> <em>"All AI’s in One Website"</em>, Portfolio Website, Notes App</li>
          </ul>
          <p class="mt-3"><b>🚀 I’m passionate about building real-world, responsive web apps with a clean UI and smooth UX, currently working on my internship project focused on AI tool integration.</b></p>
        </div>
      </div>
    </div>

    <!-- Journey Section -->
    <div class="journey-box mt-5 p-4 border rounded">
      <h3 class="text-center mb-4">✨ My Journey</h3>
      <div class="row">
        <div class="col-12">
          <p class="start-end"><strong>🟢 Start</strong></p>
          <p><strong>Hi, I'm Harsh Chaudhary, a 5th-semester student currently diving deep into the world of web development and AI integration.</strong></p>
          <p><strong>I started this journey with a passion for building responsive, real-world web applications that not only look professional but also solve actual problems.</strong></p>
          <p><strong>This website is part of my internship project titled <em>"AI World"</em>, where I aim to bring together trending AI tools and top AI books in a single platform.</strong></p>
          <p><strong>The site includes categorized tools like text generation, image editing, code assistants, file utilities, and more. Users can view tool details, explore AI books, give feedback, and even connect through the contact section.</strong></p>
          <p><strong>For the admin side, I’ve implemented a login-protected dashboard to manage submissions and keep the content dynamic and up to date.</strong></p>
          <p class="start-end"><strong>🔴 End</strong></p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- ABOUT HERO SECTION END -->

<!-- Benefits & Features -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-12">
      <div class="row gx-4 gy-4">
        <!-- Benefits Table -->
        <div class="col-md-6">
          <div class="table-clean border rounded p-3 h-100">
            <h5 class="text-white text-center mb-3">🎯 Project Benefits</h5>
            <div class="table-responsive">
              <table class="table table-sm text-white mb-0">
                <tbody>
                  <tr><td>✅</td><td>Boosts Web Dev Skills</td></tr>
                  <tr><td>✅</td><td>Internship-Ready Project</td></tr>
                  <tr><td>✅</td><td>One-Stop AI Platform</td></tr>
                  <tr><td>✅</td><td>Real-Time Admin Access</td></tr>
                  <tr><td>✅</td><td>Portfolio Quality Output</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Features Table -->
        <div class="col-md-6">
          <div class="table-clean border rounded p-3 h-100">
            <h5 class="text-white text-center mb-3">🧠 Project Features</h5>
            <div class="table-responsive">
              <table class="table table-sm text-white mb-0">
                <tbody>
                  <tr><td>✔️</td><td>Category-wise AI Tools</td></tr>
                  <tr><td>✔️</td><td>Each Tool Has Detail Page</td></tr>
                  <tr><td>✔️</td><td>Admin Panel with Login</td></tr>
                  <tr><td>✔️</td><td>Fully Responsive Design</td></tr>
                  <tr><td>✔️</td><td>Top AI Books List</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<br><br><br>

<style>
  /* Responsive Image Circle */
  .img-circle img {
    width: 100%;
    max-width: 250px;
    height: auto;
    aspect-ratio: 1 / 1;
    object-fit: cover;
  }

  /* Intro list spacing & colors */
  .intro-box ul li {
    margin-bottom: 8px;
    color: #ddd;
    font-size: 1rem;
  }

  .intro-box p {
    color: #ccc;
    font-size: 0.95rem;
    line-height: 1.7;
  }

  /* Journey Section Styling */
  .journey-box {
    position: relative;
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  /* Start & End styling */
  .start-end {
    font-size: 1.5rem;
    font-weight: 900;
    color: #00e0ff; /* Neon blue */
    text-shadow: 0 0 8px #000000, 0 0 8px #00f0ff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
  }

  /* Normal journey text brightened a bit */
  .journey-box p strong {
    color: #ddd;
  }

  /* Table styling */
  .table-clean {
    background-color: transparent;
    color: white;
    font-size: 0.95rem;
    margin: 20px 20px;
  }

  .table-clean table td {
    padding: 8px 8px;
    vertical-align: middle;
    border: none;
  }

  .table-clean h5 {
    font-weight: 600;
    font-size: 1rem;
    border-bottom: 1px solid #555;
    padding-bottom: 5px;
    text-align: center;
  }

  /* Responsive font size & image on smaller devices */
  @media (max-width: 991.98px) {
    .img-circle img {
      max-width: 200px;
      margin: 20px;
    }
    .start-end {
      font-size: 1.3rem;
    }
  }

  @media (max-width: 575.98px) {
    .img-circle img {
      max-width: 150px;
      margin: 20px;
    }
    .intro-box ul li, .intro-box p {
      font-size: 0.9rem;
    }
    .table-clean {
      margin: 10px 10px;
      font-size: 0.85rem;
    }
    .start-end {
      font-size: 1.1rem;
    }
  }

  .img-circle {
  position: relative;
  z-index: 0;
  display: inline-block;
  padding: 8px;
  border-radius: 50%;
  background: #111;
  cursor: default;
  user-select: none;
  transition: transform 0.3s ease;
}

.img-circle:hover {
  transform: scale(1.05);
}

.img-circle {
  position: relative;
  display: inline-block;
  border-radius: 50%;
  padding: 4px; /* Gives space for the glow border */
  z-index: 1;
}

.img-circle::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 50%;
  padding: 2px;
  background: linear-gradient(
    45deg,
    #ff0000,
    #ff7300,
    #fffb00,
    #48ff00,
    #00ffd5,
    #002bff,
    #7a00ff,
    #ff00c8,
    #ff0000
  );
  background-size: 400%;
  animation: glowing-img-border 20s linear infinite;
  z-index: -1;
  box-sizing: border-box;
}

@keyframes glowing-img-border {
  0% {
    background-position: 0 0;
  }
  50% {
    background-position: 400% 0;
  }
  100% {
    background-position: 0 0;
  }
}

.img-circle img {
  border-radius: 50%;
  display: block;
  width: 100%;
  max-width: 250px;
  height: auto;
  z-index: 2;
  position: relative;
}


</style>

<?php 
    include 'footer.php'
?>
