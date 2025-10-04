<?php 
    include 'header.php';
?>   

<!-- Google Font: Agbalumo -->
<link href="https://fonts.googleapis.com/css2?family=Agbalumo&display=swap" rel="stylesheet">

<!-- ##### Our Recent Work Area Start ##### -->
<!-- ✅ Our Image Generator AI Tools Section Start -->
<section class="our_recent_work_area section-padding-100 clearfix">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <!-- ✅ Heading -->
        <div class="section-heading text-center">
          <div class="heading-boxed-container mx-auto text-center">
            <h2 class="title ai-heading-glow">Image Generator AI Tools</h2>
          </div>
          <br><br>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- Adobe Firefly -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur mx-1">
          <img src="img/AI Tools/Adobe_Firefly.png" class="card-img-top p-3 ai-img" alt="Adobe Firefly">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Adobe Firefly</h5>
            <div class="explore-container mt-4">
              <a href="Adobe-Firefly.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Canva AI -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur mx-1">
          <img src="img/AI Tools/canva.png" class="card-img-top p-3 ai-img" alt="Canva AI">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Canva AI</h5>
            <div class="explore-container mt-4">
              <a href="Canva.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Bing Image Creator -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur mx-1">
          <img src="img/AI Tools/bing.jpg" class="card-img-top p-3 ai-img" alt="Bing Image Creator">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Bing Image Creator</h5>
            <div class="explore-container mt-4">
              <a href="Bing.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- DeepAI -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur mx-1">
          <img src="img/AI Tools/deep.png" class="card-img-top p-3 ai-img" alt="DeepAI">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">DeepAI</h5>
            <div class="explore-container mt-4">
              <a href="Deep.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Runway ML -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur mx-1">
          <img src="img/AI Tools/runway.png" class="card-img-top p-3 ai-img" alt="Runway ML">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Runway ML</h5>
            <div class="explore-container mt-4">
              <a href="RunwayML.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Fotor AI Art -->
      <div class="col-12 col-md-6 col-lg-4 mb-4">
        <div class="card ai-tool-card h-100 text-white rounded-4 border-0 bg-transparent backdrop-blur mx-1">
          <img src="img/AI Tools/fotor.png" class="card-img-top p-3 ai-img" alt="Fotor AI Art">
          <div class="card-body text-center d-flex flex-column justify-content-between">
            <h5 class="card-title fw-bold text-info">Fotor AI Art</h5>
            <div class="explore-container mt-4">
              <a href="Footer-ART.php?id=1" class="btn btn-outline-info btn-sm w-100">Explore</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ✅ Styles (Same as Previous) -->
<style>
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
    font-weight: 800;
  }

  .heading-boxed-container {
    background: rgba(0, 255, 255, 0.05);
    border: 1px solid rgba(0, 255, 255, 0.2);
    border-radius: 20px;
    padding: 25px 30px;
    max-width: 700px;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.08);
  }

  .ai-heading-glow {
    font-family: 'Agbalumo', cursive !important;
    font-size: 2.4rem;
    font-weight: 800;
    text-transform: uppercase;
    color: #000000;
    letter-spacing: 1.5px;
    text-shadow: 0 0 5px #000000, 0 0 5px #0ff, 0 0 10px #00ffff88;
    margin-bottom: 0;
  }

  .breadcumb-area {
    background: transparent !important;
    background-color: transparent !important;
    box-shadow: none !important;
  }
</style>

<?php 
    include 'footer.php';
?>
