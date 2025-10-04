<?php 
	include 'header.php'
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Responsive Image-Only Slider</title>
  
  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <style>
    .slider-image {
      width: auto;
      height: auto; /* Full screen height */
      object-fit: justify-content; /* Image fully visible */
      background-color: transparent;
      margin-top: 100px;
    }

    @media (max-width: 768px) {
      .slider-image {
        height: auto;
        width: auto; /* smaller height on small screens */
      }
    }
  </style>
</head>
<body>

  <!-- ✅ Image-Only Slider -->
  <div id="fullWidthSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="img/art-work/1.png" class="slider-image" alt="Slide 1">
      </div>

      <div class="carousel-item">
        <img src="img/art-work/2.png" class="slider-image" alt="Slide 2">
      </div>

      <div class="carousel-item">
        <img src="img/art-work/3.png" class="slider-image" alt="Slide 3">
      </div>

    </div>
  </div>

  <!-- ✅ Bootstrap JS CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>



  <!--   <div class="clearfix"></div>
 ✅ Top AI Tools Section Start
<section class="section-padding-100 clearfix" style="background: transparent;">
  <div class="container">
    <div class="row mb-5">
      <div class="col-12 text-center">
         <span class="gradient-text h5"> Top Rated Tools</span>
        <h2 class="fw-bold text-light display-5 splice-title"></h2>
      </div>
    </div> -->

    <!-- 🔹 Glowing Title -->
<div class="container mt-5">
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
      margin-top: 70px">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;">
        🔥 Explore Best AI Tools
      </h2>
    </div>
  </div>

    <div class="row g-4">

    <!-- 🧠 Tool 1 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/chatgpt.svg" class="card-img-top p-3 ai-img" alt="ChatGPT">
          <div class="card-body text-center d-flex flex-column justify-content-between">

            <h5 class="card-title fw-bold text-info">ChatGPT</h5>

            <!-- ✅ Full-Width Explore Container -->
            <div class="explore-container mt-4">
              <a href="ChatGPT.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>

          </div>
        </div>
      </div>

    <!-- 🧠 Tool 2 -->  
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Canva.png" class="card-img-top p-3 ai-img" alt="ChatGPT">
          <div class="card-body text-center d-flex flex-column justify-content-between">

            <h5 class="card-title fw-bold text-info">Canva AI</h5>

            <!-- ✅ Full-Width Explore Container -->
            <div class="explore-container mt-4">
              <a href="Canva.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>

          </div>
        </div>
      </div>

    <!-- 🧠 Tool 3 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Copilot.png" class="card-img-top p-3 ai-img" alt="ChatGPT">
          <div class="card-body text-center d-flex flex-column justify-content-between">

            <h5 class="card-title fw-bold text-info">Copilot</h5>

            <!-- ✅ Full-Width Explore Container -->
            <div class="explore-container mt-4">
              <a href="Ms-Copilot.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>

          </div>
        </div>
      </div>

          <!-- 🧠 Tool 4 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Codeium.png" class="card-img-top p-3 ai-img" alt="ChatGPT">
          <div class="card-body text-center d-flex flex-column justify-content-between">

            <h5 class="card-title fw-bold text-info">Codium</h5>

            <!-- ✅ Full-Width Explore Container -->
            <div class="explore-container mt-4">
              <a href="Codeium.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>

          </div>
        </div>
      </div>

    <!-- 🧠 Tool 5 -->  
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Writersonic.png" class="card-img-top p-3 ai-img" alt="ChatGPT">
          <div class="card-body text-center d-flex flex-column justify-content-between">

            <h5 class="card-title fw-bold text-info">Writesonic</h5>

            <!-- ✅ Full-Width Explore Container -->
            <div class="explore-container mt-4">
              <a href="Writesonic.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>

          </div>
        </div>
      </div>

    <!-- 🧠 Tool 6 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Pictory.png" class="card-img-top p-3 ai-img" alt="ChatGPT">
          <div class="card-body text-center d-flex flex-column justify-content-between">

            <h5 class="card-title fw-bold text-info">Pictory AI</h5>

            <!-- ✅ Full-Width Explore Container -->
            <div class="explore-container mt-4">
              <a href="Pictory.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>

          </div>
        </div>
      </div>

      <!-- Repeat for other tools similarly -->
      <!-- Tool 2 & 3 Code Can Be Duplicated Similarly -->

    </div>
  </div>
</section>

<!-- ✅ Styles -->
<style>
  .splice-title {
    background: linear-gradient(90deg, #00f2fe, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: spliceGradient 4s infinite linear;
    display: inline-block;
  }

  @keyframes spliceGradient {
    0% {
      background-position: 0% 50%;
    }
    100% {
      background-position: 100% 50%;
    }
  }

  .ai-tool-card {
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(12px);
    transition: all 0.4s ease;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.1);
  }

  .ai-tool-card:hover {
    transform: scale(1.04);
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.4);
    font-weight: bolder;
  }

  .ai-img {
    transition: transform 0.3s ease;
    height: 200px;
    object-fit: contain;
  }

  .ai-tool-card:hover .ai-img {
    transform: scale(1.08);
    font-weight: bolder;
  }

  /* ✅ Button Container Full Width */
  .explore-container {
    background: rgba(255, 255, 255, 0.05);
    padding: 10px;
    border-radius: 15px;
    border: 1px solid rgba(0, 255, 255, 0.2);
    transition: 0.3s;
  }

  /* ✅ Hover on Card -> Same effect as hover on container */
  .ai-tool-card:hover .explore-container {
    background: rgba(0, 255, 255, 0.08);
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
  }

  .explore-container a.btn {
    font-weight: 600;
  }
</style>

    <!-- 🔹 Glowing Title -->
<div class="container mt-5">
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
      margin-top: 70px">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;">
        📚 Trending AI Books
      </h2>
    </div>
  </div>

    <div class="row g-4">

      <!-- 📘 Book 1 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Book_6.jpg" class="card-img-top p-3 ai-img" alt="Book 1">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">The Hundred-Page ML Book</h5>
            <div class="explore-container mt-4">
              <a href="ML_Book_5_Detail.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- 📘 Book 2 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Book_2.jpg" class="card-img-top p-3 ai-img" alt="Book 2">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Machine Learning Yearning</h5>
            <div class="explore-container mt-4">
              <a href="ML_Book_3_Detail.php?id=2" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- 📘 Book 3 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/Book_3.jpg" class="card-img-top p-3 ai-img" alt="Book 3">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Hands-On ML with TensorFlow</h5>
            <div class="explore-container mt-4">
              <a href="ML_Book_1_Detail.php?id=3" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- 📘 Book 4 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/DL_Book_1.jpg" class="card-img-top p-3 ai-img" alt="Book 2">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info"> Deep Learning </h5>
            <div class="explore-container mt-4">
              <a href="DL_book_1_detail.php?id=2" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- 📘 Book 5 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/NLP_Book_1.jpg" class="card-img-top p-3 ai-img" alt="Book 2">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Speech and Language Processing</h5>
            <div class="explore-container mt-4">
              <a href="NLP_book_1_detail.php?id=2" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- 📘 Book 6 -->
      <div class="col-12 col-md-6 col-lg-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur">
          <img src="img/AI Tools/DL_Book_2.jpg" class="card-img-top p-3 ai-img" alt="Book 2">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Deep Learning with Python</h5>
            <div class="explore-container mt-4">
              <a href="DL_book_2_detail.php?id=2" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- ✅ Trending AI Books Section End -->

  <!-- Demo Video Section Start -->
<section class="demo-video-section py-5" style="background: transparent;">
  <div class="container">

    <!-- Glowing Section Heading -->
    <!-- <div class="text-center mb-5">
      <h2 class="glow-heading">🌐 Website Demo Preview</h2>
      <p class="text-light">Explore how our AI tool platform works in just 60 seconds!</p>
    </div> -->
    <div class="container mt-5">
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
      margin-top: 70px;">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;">
        🌐 Website Demo Preview
      </h2>
    </div>
  </div>


    <!-- Video with Glowing Frame -->
    <div class="glow-video-wrapper mx-auto">
      <div class="video-inner ratio ratio-16x9">
        <iframe class="video-embed" src="img/AI Tools/Demo.mp4" 
                title="Website Demo Video" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen></iframe>
      </div>
    </div>

  </div>
</section>


<style>
  
  /* Glow Heading */
.glow-heading {
  font-family: 'Orbitron', sans-serif;
  color: #00ffff;
  font-size: 2rem;
  text-transform: uppercase;
  letter-spacing: 2px;
  text-shadow: 0 0 8px #00f0ff, 0 0 16px #1e90ff;
}

/* Glass Frame */
.glass-video-frame {
  max-width: 960px;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
  backdrop-filter: blur(15px);
  -webkit-backdrop-filter: blur(15px);
  background: rgba(0, 0, 0, 0.2);
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 10px;
}

/* Responsive Embed */
.video-embed {
  border-radius: 10px;
}

/* Section Heading */
.glow-heading {
  font-family: 'Orbitron', sans-serif;
  color: #00ffff;
  font-size: 2rem;
  text-transform: uppercase;
  text-shadow: 0 0 8px #00f0ff, 0 0 16px #1e90ff;
}

/* Outer Glowing Frame (like button-85) */
.glow-video-wrapper {
  max-width: 960px;
  margin: 0 auto;
  position: relative;
  z-index: 0;
  border-radius: 15px;
  padding: 8px;
}

.glow-video-wrapper::before {
  content: "";
  position: absolute;
  top: -2px;
  left: -2px;
  width: calc(100% + 4px);
  height: calc(100% + 4px);
  border-radius: 15px;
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
  z-index: -1;
  filter: blur(5px);
  animation: glowing-button-85 20s linear infinite;
}

/* Inner Glass Frame */
.video-inner {
  border-radius: 10px;
  overflow: hidden;
  background: rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.08);
}

/* Embedded Video */
.video-embed {
  border-radius: 10px;
}

/* Glowing Animation */
@keyframes glowing-button-85 {
  0% { background-position: 0 0; }
  50% { background-position: 400% 0; }
  100% { background-position: 0 0; }
}


</style>

<!-- ✅ Use the SAME STYLES as your AI Tools section -->
<style>
  .splice-title {
    background: linear-gradient(90deg, #00f2fe, #4facfe, #00f2fe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: spliceGradient 4s infinite linear;
    display: inline-block;
  }

  @keyframes spliceGradient {
    0% {
      background-position: 0% 50%;
    }
    100% {
      background-position: 100% 50%;
    }
  }

  .ai-tool-card {
    background: rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(12px);
    transition: all 0.4s ease;
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.1);
  }

  .ai-tool-card:hover {
    transform: scale(1.04);
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.4);
    font-weight: bolder;
  }

  .ai-img {
    transition: transform 0.3s ease;
    height: 200px;
    object-fit: contain;
  }

  .ai-tool-card:hover .ai-img {
    transform: scale(1.08);
    font-weight: bolder;
  }

  .explore-container {
    background: rgba(255, 255, 255, 0.05);
    padding: 10px;
    border-radius: 15px;
    border: 1px solid rgba(0, 255, 255, 0.2);
    transition: 0.3s;
  }

  .ai-tool-card:hover .explore-container {
    background: rgba(0, 255, 255, 0.08);
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
  }

  .explore-container a.btn {
    font-weight: 600;
  }
</style>

<!-- ✅ Contact Section START (Below FAQ) -->
<!-- Glowing Title: Contact -->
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
<!-- ✅ Contact Section END -->

<?php 
	include 'footer.php'
?>