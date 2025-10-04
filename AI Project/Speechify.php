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
        Speechify AI
      </h2>
      <div class="lightweight-line"></div>
    </div>

    <!-- IMAGE + DESCRIPTION -->
    <div class="row align-items-center gy-4">
      <div class="col-md-5 text-center">
        <img src="img/AI Tools/Speechify.png" alt="Speechify AI Image" class="img-fluid rounded shadow-none w-100" style="max-height: 300px; object-fit: contain;">
      </div>
      <div class="col-md-7">
        <div class="content-box p-4 rounded border" style="color: #ccc; background: rgba(0, 255, 255, 0.05);">
          <h4 class="text-info mb-3"><b>🧠 About Speechify AI</b></h4>
          <p>Speechify is a powerful AI text-to-speech (TTS) tool that converts written content into high-quality spoken audio. It is designed to improve reading speed, accessibility, and comprehension for users across all platforms.</p>
          <a href="https://speechify.com/" target="_blank" class="btn shadow-custom mt-3">Visit Tool</a>
        </div>
      </div>
    </div>

    <!-- FEATURES -->
    <div class="features-section mt-5 p-4 rounded border" style="background: transparent;">
      <h4 class="mb-4 text-white">✨ Features of Speechify AI</h4>
      <div class="row g-4">
        <?php
          $features = [
            "Natural-sounding voices",
            "Supports multiple languages",
            "Speed control for playback",
            "OCR for reading from images",
            "Cross-device sync",
            "Browser extension available",
            "Mobile & desktop apps",
            "Premium celebrity voices",
            "Offline listening"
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
      <h4 class="mb-3 text-white">✨ How To Use Speechify AI</h4>
      <button id="toggle-steps-btn" class="btn btn-outline-info fw-bold mb-3 px-4 py-2 shadow-custom">Show Steps</button>
      <ul id="steps-list" class="text-white" style="display: none; padding-left: 20px;">
        <li><strong>Step 1:</strong> Go to <a href="https://speechify.com/" target="_blank">speechify.com</a> and sign up for an account.</li>
        <li><strong>Step 2:</strong> Upload or paste the text you want to convert to audio.</li>
        <li><strong>Step 3:</strong> Choose your preferred voice and language.</li>
        <li><strong>Step 4:</strong> Adjust speed and tone settings if needed.</li>
        <li><strong>Step 5:</strong> Play, download, or sync the audio to your device.</li>
      </ul>
    </div>

    <!-- ADVANTAGES & DISADVANTAGES -->
    <div class="row mt-5 g-4">
      <div class="col-md-6">
        <div class="advantages-box p-4 rounded border bg-transparent text-white">
          <h4 class="mb-4">✨ Advantages</h4>
          <ul style="list-style-type: disc; padding-left: 1.25rem;">
            <li>Improves reading speed and retention</li>
            <li>Multiple voices and accents</li>
            <li>Mobile friendly</li>
            <li>Supports accessibility needs</li>
          </ul>
        </div>
      </div>
      <div class="col-md-6">
        <div class="disadvantages-box p-4 rounded border bg-transparent text-white">
          <h4 class="mb-4">✨ Disadvantages</h4>
          <ul style="list-style-type: disc; padding-left: 1.25rem;">
            <li>Free version has limited voices</li>
            <li>Offline mode only for premium users</li>
            <li>Some advanced voices are locked</li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- CUSTOM STYLES + SCRIPT -->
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
</style>

<script>
  document.getElementById('toggle-steps-btn').addEventListener('click', function () {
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
