<?php 
    include 'header.php';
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
        🚀 Suggest a New AI Tool/Book
      </h2>
    </div>
  </div>
</div>

<!-- ✅ Selection Boxes -->
<div class="container mb-5">
  <div class="row justify-content-center text-center" id="selection-boxes">
    <!-- Suggest Tool Box -->
    <div class="col-md-5 m-3" onclick="showForm('tool')"
      style="cursor: pointer; background: rgba(0, 255, 255, 0.05); backdrop-filter: blur(10px); border-radius: 15px; padding: 40px; border: 2px solid rgba(0,255,255,0.2); transition: 0.3s;">
      <img src="img/AI Tools/Add_AI_Tool.png" alt="Suggest Tool" width="250">
      <h3 class="mt-3 text-white">Suggest an AI Tool</h3>
    </div>

    <!-- Suggest Book Box -->
    <div class="col-md-5 m-3" onclick="showForm('book')"
      style="cursor: pointer; background: rgba(0, 255, 255, 0.05); backdrop-filter: blur(10px); border-radius: 15px; padding: 40px; border: 2px solid rgba(0,255,255,0.2); transition: 0.3s;">
      <img src="img/AI Tools/Add_AI_Book.png" alt="Suggest Book" width="250">
      <h3 class="mt-3 text-white">Suggest an AI Book</h3>
    </div>
  </div>

  <!-- 🔽 Tool Form -->
  <div id="tool-form" class="form-area" style="display: none;">
    <form action="#" method="post" class="text-white" style="max-width: 750px; margin: auto;">
      <h4 class="mb-4 text-center">🧠 Submit New AI Tool</h4>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Tool Category (e.g. Text Generator)" required>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Tool Name" required>
      </div>
      <div class="mb-3">
        <input type="url" class="form-control custom-field" placeholder="Tool Website Link" required>
      </div>
      <div class="mb-3">
        <textarea class="form-control custom-field" placeholder="Short Description" rows="4" required></textarea>
      </div>
      <div class="mb-3">
        <textarea class="form-control custom-field" placeholder="Key Features (comma separated or bullet points)" rows="3"></textarea>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Your Name">
      </div>
      <div class="mb-3">
        <input type="email" class="form-control custom-field" placeholder="Your Email ID (optional)">
      </div>
      <div class="mb-3 text-center">
        <button type="submit" class="btn btn-info px-4 py-2">Submit Tool</button>
      </div>
    </form>
  </div>

  <!-- 🔽 Book Form -->
  <div id="book-form" class="form-area" style="display: none;">
    <form action="#" method="post" class="text-white" style="max-width: 750px; margin: auto;">
      <h4 class="mb-4 text-center">📘 Submit New AI Book</h4>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Book Category (e.g. NLP, ML, Deep Learning)" required>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Book Title" required>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Author Name" required>
      </div>
      <div class="mb-3">
        <input type="url" class="form-control custom-field" placeholder="Book Buy/Info Link" required>
      </div>
      <div class="mb-3">
        <textarea class="form-control custom-field" placeholder="Short Summary" rows="4" required></textarea>
      </div>
      <div class="mb-3">
        <input type="text" class="form-control custom-field" placeholder="Your Name">
      </div>
      <div class="mb-3">
        <input type="email" class="form-control custom-field" placeholder="Your Email ID (optional)">
      </div>
      <div class="mb-3 text-center">
        <button type="submit" class="btn btn-info px-4 py-2">Submit Book</button>
      </div>
    </form>
  </div>
</div>

<!-- ✅ CSS for Styled Inputs (No shadow, attractive format) -->
<style>
  .custom-field {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(0, 255, 255, 0.3);
    color: white;
    padding: 12px 15px;
    border-radius: 12px;
    transition: 0.3s ease;
  }

  .custom-field:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid #0ff;
    box-shadow: inset 0 0 0 1px #0ff;
  }

  .custom-field::placeholder {
    color: rgba(255, 255, 255, 0.6);
  }

  .btn-info {
    background: #0ff;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    transition: 0.3s ease;
  }

  .btn-info:hover {
    background: #00e5e5;
    color: black;
  }
</style>

<!-- ✅ Toggle Script -->
<script>
  function showForm(type) {
    document.getElementById('selection-boxes').style.display = 'none';
    document.getElementById('tool-form').style.display = type === 'tool' ? 'block' : 'none';
    document.getElementById('book-form').style.display = type === 'book' ? 'block' : 'none';
  }
</script>

<?php 
    include 'footer.php';
?>
