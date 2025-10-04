<?php include 'header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">

<section class="tool-detail-section py-5" style="background: transparent; margin-top: 100px;">
  <div class="container">

    <!-- ✅ CENTERED SECTION HEADING -->
    <div class="d-flex justify-content-center mb-5">
      <div class="glass-heading-container d-inline-flex align-items-center px-4 py-2">
        <h2 class="glass-heading-text mb-0">📘 Transformers for NLP</h2>
      </div>
    </div>

    <!-- ✅ IMAGE + DESCRIPTION -->
    <div class="row align-items-center gy-4">
      <div class="col-md-5 text-center">
        <img src="img/ai tools/NLP_Book_3.jpg" alt="Transformers for NLP Book" class="img-fluid rounded shadow-none w-100" style="max-height: 300px; object-fit: contain;">
      </div>
      <div class="col-md-7">
        <div class="content-box p-4 rounded border" style="color: #ccc; background: rgba(0, 255, 255, 0.05);">
          <h4 class="text-info mb-3"><b>🧠 About the Book</b></h4>
          <p><strong>Author :</strong> Denis Rothman</p>
          <p><strong>Description :</strong> This book dives deep into how Transformer-based models like BERT, GPT, and T5 work. It provides theoretical understanding as well as practical implementations using Python and Hugging Face libraries.</p>
          <p><strong>Price :</strong> ₹720</p>
          <a href="https://www.packtpub.com/product/transformers-for-natural-language-processing-second-edition/9781803247338" target="_blank" class="btn shadow-custom mt-3">Buy Now</a>
        </div>
      </div>
    </div>

    <!-- ✅ TOPICS TOGGLE -->
    <div class="topics-section mt-5 p-4 rounded border bg-transparent">
      <h4 class="mb-3 text-white">📘 Topics Covered</h4>
      <button id="toggle-topics-btn" class="btn btn-outline-info fw-bold mb-3 px-4 py-2 shadow-custom">Show Topics</button>
      <ul id="topics-list" class="text-white" style="display: none; padding-left: 20px;">
        <li>Transformer Architecture Explained</li>
        <li>Self-Attention Mechanisms</li>
        <li>Hands-on with BERT, GPT, T5</li>
        <li>Training Custom Transformer Models</li>
        <li>Transfer Learning for NLP</li>
        <li>Tokenization Techniques</li>
        <li>Fine-Tuning Transformers</li>
        <li>Hugging Face & PyTorch Implementations</li>
      </ul>
    </div>

  </div>
</section>

<!-- ✅ STYLES -->
<style>
  .glass-heading-container {
    background: rgba(255, 255, 255, 0.05);
    border: 1.5px solid rgba(0, 255, 255, 0.3);
    border-radius: 14px;
    backdrop-filter: blur(10px);
    box-shadow: 0 0 15px rgba(0, 255, 255, 0.15);
  }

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
