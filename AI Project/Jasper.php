<?php include 'header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&display=swap" rel="stylesheet">

<section class="tool-detail-section py-5" style="background: transparent; margin-top: 100px;">
  <div class="container">

    <!-- TOOL TITLE -->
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
        Jasper AI
      </h2>
      <div class="lightweight-line"></div>
    </div>

    <!-- IMAGE + DESCRIPTION -->
    <div class="row align-items-center gy-4">
      <div class="col-md-5 text-center">
        <img src="img/AI Tools/Jasper.png" alt="Jasper AI Image" class="img-fluid rounded shadow-none w-100" style="max-height: 300px; object-fit: contain;">
      </div>
      <div class="col-md-7">
        <div class="content-box p-4 rounded border" style="color: #ccc; background: rgba(0, 255, 255, 0.05);">
          <h4 class="text-info mb-3"><b>🧠 About Jasper AI</b></h4>
          <p>Jasper AI is a powerful AI content generation platform built to help businesses create high-quality marketing content at scale. It supports blogs, ads, social media, emails, and even long-form content—all driven by advanced language models and templates.</p>
          <a href="https://www.jasper.ai/" target="_blank" class="btn shadow-custom mt-3">Visit Tool</a>
        </div>
      </div>
    </div>

    <!-- FEATURES -->
    <div class="features-section mt-5 p-4 rounded border" style="background: transparent;">
      <h4 class="mb-4 text-white">✨ Features of Jasper AI</h4>
      <div class="row g-4">
        <?php
          $features = [
            "Long-form content generation",
            "Blog & article writing",
            "SEO optimization tools",
            "Marketing frameworks (AIDA, PAS)",
            "Content improver",
            "Multilingual support",
            "Plagiarism checker integration",
            "AI art generation (Jasper Art)",
            "Brand tone customization"
          ];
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
      <h4 class="mb-3 text-white">✨ How To Use Jasper AI</h4>
      <button id="toggle-steps-btn" class="btn btn-outline-info fw-bold mb-3 px-4 py-2 shadow-custom">Show Steps</button>
      <ul id="steps-list" class="text-white" style="display: none; padding-left: 20px;">
        <li><strong>Step 1:</strong> Go to Jasper AI's website.</li>
        <li><strong>Step 2:</strong> Create an account or sign in.</li>
        <li><strong>Step 3:</strong> Choose a template or start from scratch.</li>
        <li><strong>Step 4:</strong> Enter relevant inputs (topic, tone, keywords).</li>
        <li><strong>Step 5:</strong> Generate and refine content as needed.</li>
      </ul>
    </div>

    <!-- ADVANTAGES & DISADVANTAGES -->
    <div class="row mt-5 g-4">
      <div class="col-md-6">
        <div class="advantages-box p-4 rounded border bg-transparent text-white">
          <h4 class="mb-4">✨ Advantages of Jasper AI</h4>
          <ul style="list-style-type: disc; padding-left: 1.25rem; color: #fff;">
            <li>Excellent for marketing and SEO content</li>
            <li>Wide range of templates</li>
            <li>High-quality outputs with tone control</li>
            <li>Easy collaboration and workspace tools</li>
            <li>AI art feature for visuals</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="disadvantages-box p-4 rounded border bg-transparent text-white">
          <h4 class="mb-4">✨ Disadvantages of Jasper AI</h4>
          <ul style="list-style-type: disc; padding-left: 1.25rem; color: #fff;">
            <li>Paid plans can be expensive</li>
            <li>Learning curve for new users</li>
            <li>Content may need fact-checking</li>
            <li>No offline access</li>
            <li>Limited creative storytelling options</li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- STYLES & SCRIPT -->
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
