<?php 
    include 'header.php';
?>   

<!-- Google Font: Agbalumo -->
<link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">

<style>
    .btn-glow:hover {
        box-shadow: 0 0 15px #0ff;
        transform: scale(1.05);
        transition: 0.3s ease;
    }

    .book-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: transparent;
        min-height: 500px;
        padding-bottom: 20px;
        transition: 0.3s ease;
    }

    .book-card:hover {
        box-shadow: 0 0 8px rgba(0, 255, 255, 0.4);
        transform: translateY(-5px);
    }

    .card-img-top {
        padding: 10px;
        height: 270px;
        object-fit: contain;
    }

    .card-body h5 {
        font-size: 1.1rem;
        min-height: 60px;
    }

    .card-body p {
        font-size: 1rem;
        margin-top: 5px;
        color: #0ff;
    }

    .section-heading h2 {
        font-family: 'Agbalumo';
        font-size: 2.7rem;
        color: #00ff33;
        text-shadow: 0 0 10px #000000;
        background: rgba(0, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        padding: 15px 25px;
        border-radius: 12px;
        display: inline-block;
    }

    .btn-wrapper {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
    }

    @media (max-width: 576px) {
        .book-card {
            min-height: 550px;
        }
        .card-body h5 {
            font-size: 1rem;
        }
        .card-body p {
            font-size: 0.95rem;
        }
    }
</style>

<!-- ✅ AI BOOKS SECTION START -->
<!-- ✅ Machine Learning AI Books Section Start -->
<section class="our_recent_work_area section-padding-100 clearfix" style="background: transparent;">
  <div class="container">

    <!-- ✅ Glowing Section Heading with Transparent Background -->
    <div class="section-heading text-center mb-5">
      <h2>📘 Machine Learning AI Books</h2>
    </div>

    <!-- ✅ Book Grid -->
    <div class="row">
      
      <!-- Book 1 -->
      <div class="col-lg-4 col-md-6 mb-5">
        <div class="card border border-info rounded-4 shadow-lg book-card">
          <img src="img/ai tools/Book_3.jpg" class="card-img-top rounded-4" alt="Hands-On ML with Scikit-Learn, Keras, & TensorFlow">
          <div class="card-body text-white text-center">
            <h5 class="fw-bold">Hands-On ML with Scikit-Learn, Keras, & TensorFlow</h5>
            <p class="fw-bold">₹850</p>
            <div class="btn-wrapper">
              <a href="ML_Book_1_Detail.php?id=1" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
              <a href="payment.php?book=Hands-On+ML+with+Scikit-Learn%2C+Keras%2C+%26+TensorFlow&price=%E2%82%B9850" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Book 2 -->
      <div class="col-lg-4 col-md-6 mb-5">
        <div class="card border border-info rounded-4 shadow-lg book-card">
          <img src="img/ai tools/Book_4.jpg" class="card-img-top rounded-4" alt="Pattern Recognition and Machine Learning">
          <div class="card-body text-white text-center">
            <h5 class="fw-bold">Pattern Recognition and Machine Learning</h5>
            <p class="fw-bold">₹950</p>
            <div class="btn-wrapper">
              <a href="ML_Book_2_Detail.php?id=2" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
              <a href="payment.php?book=Pattern+Recognition+and+Machine+Learning&price=%E2%82%B9950" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Book 3 -->
      <div class="col-lg-4 col-md-6 mb-5">
        <div class="card border border-info rounded-4 shadow-lg book-card">
          <img src="img/ai tools/Book_2.jpg" class="card-img-top rounded-4" alt="Machine Learning Yearning">
          <div class="card-body text-white text-center">
            <h5 class="fw-bold">Machine Learning Yearning</h5>
            <p class="fw-bold">₹0</p>
            <div class="btn-wrapper">
              <a href="ML_Book_3_Detail.php?id=3" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
              <a href="#" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Download</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Book 4 -->
      <div class="col-lg-4 col-md-6 mb-5">
        <div class="card border border-info rounded-4 shadow-lg book-card">
          <img src="img/ai tools/Book_5.jpg" class="card-img-top rounded-4" alt="Introduction to ML with Python">
          <div class="card-body text-white text-center">
            <h5 class="fw-bold">Introduction to ML with Python</h5>
            <p class="fw-bold">₹799</p>
            <div class="btn-wrapper">
              <a href="ML_Book_4_Detail.php?id=4" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
              <a href="payment.php?book=Introduction+to+ML+with+Python&price=%E2%82%B8799" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Book 5 -->
      <div class="col-lg-4 col-md-6 mb-5">
        <div class="card border border-info rounded-4 shadow-lg book-card">
          <img src="img/ai tools/Book_6.jpg" class="card-img-top rounded-4" alt="The Hundred-Page ML Book">
          <div class="card-body text-white text-center">
            <h5 class="fw-bold">The Hundred-Page ML Book</h5>
            <p class="fw-bold">₹500</p>
            <div class="btn-wrapper">
              <a href="ML_Book_5_Detail.php?id=5" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
              <a href="payment.php?book=The+Hundred-Page+ML+Book&price=%E2%82%B9500" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
            </div>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>


<?php 
    include 'footer.php';
?>
