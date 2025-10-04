<?php include 'header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">

<section class="tool-detail-section py-5" style="background: transparent; margin-top: 100px;">
  <div class="container">

<!-- ✅ CENTERED WITHIN ROW -->
<div class="d-flex justify-content-center mb-5">
  <div class="glass-heading-container d-inline-flex align-items-center px-4 py-2">
    <!-- <img src="img/icons/book-icon.png" alt="Book Icon" style="width: 35px; margin-right: 14px;"> -->
    <h2 class="glass-heading-text mb-0">Machine Learning AI Books</h2>
  </div>
</div>


    <!-- IMAGE + DESCRIPTION -->
    <div class="row align-items-center gy-4">
      <div class="col-md-5 text-center">
        <img src="img/ai tools/Book_3.jpg" alt="Book Image" class="img-fluid rounded shadow-none w-100" style="max-height: 300px; object-fit: contain;">
      </div>
      <div class="col-md-7">
        <div class="content-box p-4 rounded border" style="color: #ccc; background: rgba(0, 255, 255, 0.05);">
          <h4 class="text-info mb-3"><b>🧠 About the Book</b></h4>
          <p><strong>Author : </strong> Aurelien Geron</p>
          <p><strong>Description : </strong> This bestselling book offers a practical approach to machine learning using Python libraries like Scikit-Learn, Keras, and TensorFlow. It combines theory with real-world examples to help you build, train, and deploy ML models with confidence.</p>
          <p><strong>Price:</strong> ₹850</p>
          <a href="payment.php" target="_blank" class="btn shadow-custom mt-3">Buy Now</a>
        </div>
      </div>
    </div>

    <!-- TOPICS COVERED WITH TOGGLE -->
    <div class="topics-section mt-5 p-4 rounded border bg-transparent">
      <h4 class="mb-3 text-white">📘 Topics Covered</h4>
      <button id="toggle-topics-btn" class="btn btn-outline-info fw-bold mb-3 px-4 py-2 shadow-custom">Show Topics</button>
      <ul id="topics-list" class="text-white" style="display: none; padding-left: 20px;">
        <li>Machine Learning basics with Scikit-Learn</li>
        <li>Neural networks with Keras and TensorFlow</li>
        <li>Data preprocessing and pipelines</li>
        <li>Model evaluation and hyperparameter tuning</li>
        <li>Deep learning for image classification</li>
        <li>Natural Language Processing with RNNs and Transformers</li>
        <li>Training & deploying ML systems</li>
        <li>Best practices for model debugging</li>
      </ul>
    </div>

  </div>
</section>

<!-- ✅ STYLES -->
<style>

  /* ✅ Glass Look + Border + Blur */
.glass-heading-container {
  background: rgba(255, 255, 255, 0.05);
  border: 1.5px solid rgba(0, 255, 255, 0.3);
  border-radius: 14px;
  backdrop-filter: blur(10px);
  box-shadow: 0 0 15px rgba(0, 255, 255, 0.15);
}

/* ✅ Stylish Gradient Text */
.glass-heading-text {
  font-family: 'Agbalumo';
  color: #00ff33;
  text-shadow: 0 0 5px #000000;
  font-size: 2.7rem;
  font-weight: 700;
  letter-spacing: 1.2px;
  background: linear-gradient(90deg, #00f6ff, #0ff, #00f6ff);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 2px 3px 3px #000000;
}


  .section-title-box {
    display: inline-flex;
    align-items: center;
    background: rgba(0, 255, 255, 0.05);
    border: 1.5px solid #0ff;
    padding: 12px 24px;
    border-radius: 15px;
    backdrop-filter: blur(4px);
    box-shadow: 0 0 12px rgba(0, 255, 255, 0.2);
  }

  .section-heading {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.5rem;
    font-weight: 900;
    background: linear-gradient(90deg, #0ff, #00f6ff, #0ff);
    background-size: 200% auto;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shine 2s linear infinite;
    letter-spacing: 1.5px;
    text-transform: uppercase;
  }

  .shadow-custom {
    background-color: transparent;
    color: #0ff;
    border: 2px solid #0ff;
    transition: all 0.3s ease-in-out;
  }
  .shadow-custom:hover {
    background-color: #0ff;
    color: #000;
    font-weight: bold;
    box-shadow: 0 0 5px #0ff;
    transform: scale(1.05);
  }

  ul {
    padding-left: 1.25rem;
  }

  ul li {
    margin-bottom: 0.5rem;
  }
</style>

<!-- ✅ SCRIPT -->
<script>
  document.getElementById('toggle-topics-btn').addEventListener('click', function () {
    const list = document.getElementById('topics-list');
    if (list.style.display === 'none') {
      list.style.display = 'block';
      this.textContent = 'Hide Topics';
    } else {
      list.style.display = 'none';
      this.textContent = 'Show Topics';
    }
  });
</script>

<?php include 'footer.php'; ?>
