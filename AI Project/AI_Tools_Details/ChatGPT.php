<?php include 'header.php'; ?>

<!-- GOOGLE FONT FOR TITLE -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">

<section class="tool-detail-section py-5" style="background: transparent; margin-top: 100px;">
  <div class="container">

    <!-- TITLE -->
    <div class="text-center mb-4">
      <h2 style="
        font-size: 3rem;
        font-weight: 900;
        color: transparent;
        -webkit-text-stroke: 2px #0ff;
        text-shadow: 0 0 2px #030303, 0 0 5px #0ff;
        font-family: sans-serif;
        letter-spacing: 1.5px;
        text-transform: uppercase;">
        ChatGPT
      </h2>
      <div class="lightweight-line"></div>
    </div>

    <!-- IMAGE + CONTENT ROW -->
    <div class="row align-items-center gy-4">
      <!-- Image Left -->
      <div class="col-md-5 text-center">
        <img src="img/AI Tools/chatgpt.svg" alt="ChatGPT Image" class="img-fluid rounded shadow-none w-100" style="max-height: 300px; object-fit: justify-content">
      </div>

      <!-- Content Right -->
      <div class="col-md-7">
        <div class="content-box p-4 rounded border" style="color: #ccc; background: rgba(0, 255, 255, 0.05);">
          <h4 class="text-info mb-3"><b>🧠 About ChatGPT</b></h4>
          <p>ChatGPT was launched by OpenAI in 2022. It is based on advanced language models like GPT-3 and GPT-4. ChatGPT can understand and generate human-like text, making it useful in customer service, content creation, coding help, education, and more.</p>
          <a href="https://chat.openai.com/" target="_blank" class="btn shadow-custom mt-3">Visit Tool</a>
        </div>
      </div>
    </div>

    <!-- FEATURES -->
    <div class="features-section mt-5 p-4 rounded border" style="background: transparent;">
      <h4 class="mb-4 text-white">✨ Features of ChatGPT</h4>
      <div class="row g-4">
        <?php
          $features = [
            "Natural language",
            "Smart responses",
            "Multilingual",
            "Summarization",
            "Continued chats",
            "Code support",
            "Creative writing",
            "Tone control",
            "Quick replies",
            "Smart context"
          ];
          $features = array_slice($features, 0, 9); // only take first 9
          foreach ($features as $feature):
        ?>
          <div class="col-md-4 col-sm-6">
            <div class="feature-box p-3 rounded border bg-transparent text-white text-center">
              <?= $feature ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- HOW TO USE -->
    <div class="how-to-use-section mt-5 p-4 rounded border bg-transparent">
      <h4 class="mb-3 text-white">✨ How To Use ChatGPT</h4>
      <button id="toggle-steps-btn" class="btn btn-outline-info fw-bold mb-3 px-4 py-2 shadow-custom">Show Steps</button>
      <ul id="steps-list" class="text-white" style="display: none; padding-left: 20px;">
        <li><strong>Step 1:</strong> Open the ChatGPT interface (web or app).</li>
        <li><strong>Step 2:</strong> Sign in or create an account.</li>
        <li><strong>Step 3:</strong> Type your question or prompt.</li>
        <li><strong>Step 4:</strong> Click "Submit" or press Enter.</li>
        <li><strong>Step 5:</strong> Read and interact with the response.</li>
        <li><strong>Step 6:</strong> Use the generated content.</li>
      </ul>
    </div>

    <!-- ADVANTAGES & DISADVANTAGES -->
    <div class="row mt-5 g-4">
      <div class="col-md-6">
        <div class="advantages-box p-4 rounded border bg-transparent text-white">
          <h4 class="mb-4">✨ Advantages of ChatGPT</h4>
          <ul style="list-style-type: disc; padding-left: 1.25rem; color: #fff;">
            <li>Fast answers</li>
            <li>Multilingual</li>
            <li>Easy to use</li>
            <li>Creative output</li>
            <li>Constant updates</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="disadvantages-box p-4 rounded border bg-transparent text-white">
          <h4 class="mb-4">✨ Disadvantages of ChatGPT</h4>
          <ul style="list-style-type: disc; padding-left: 1.25rem; color: #fff;">
            <li>May be wrong</li>
            <li>No real thinking</li>
            <li>Can be biased</li>
            <li>Needs clear input</li>
            <li>Internet required</li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- CUSTOM CSS -->
<style>
  .lightweight-line {
    height: 4px;
    width: calc(100% - 40px);
    margin: 0 20px;
    background-color: rgba(0, 255, 255, 0.3);
    border-radius: 10px;
  }

  .feature-box {
    border: 1.5px solid #0ff;
    transition: background-color 0.3s ease;
    cursor: default;
    margin-bottom: 20px;
  }
  .feature-box:hover {
    background-color: rgba(0, 255, 255, 0.2);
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

<!-- JS for toggling steps -->
<script>
  document.getElementById('toggle-steps-btn').addEventListener('click', function() {
    const stepsList = document.getElementById('steps-list');
    if (stepsList.style.display === 'none') {
      stepsList.style.display = 'block';
      this.textContent = 'Hide Steps';
    } else {
      stepsList.style.display = 'none';
      this.textContent = 'Show Steps';
    }
  });
</script>

<?php include 'footer.php'; ?>
