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

<!-- ✅ NLP BOOKS SECTION START -->
<section class="our_recent_work_area section-padding-100 clearfix" style="background: transparent;">
    <div class="container">

        <!-- ✅ Glowing Section Heading -->
        <div class="section-heading text-center mb-5">
            <h2>📗 Natural Language Processing (NLP) Books</h2>
        </div>

        <!-- ✅ Book Grid -->
        <div class="row">

            <!-- Book 1 -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="card border border-info rounded-4 shadow-lg book-card">
                    <img src="img/ai tools/NLP_Book_1.jpg" class="card-img-top rounded-4" alt="Speech and Language Processing">
                    <div class="card-body text-white text-center">
                        <h5 class="fw-bold">Speech and Language Processing</h5>
                        <p class="fw-bold">₹1100</p>
                        <div class="btn-wrapper">
                            <a href="NLP_Book_1_detail.php" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
                            <a href="NLP_Book_1_detail.php" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book 2 -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="card border border-info rounded-4 shadow-lg book-card">
                    <img src="img/ai tools/NLP_Book_2.jpg" class="card-img-top rounded-4" alt="Natural Language Processing with Python (NLTK Book)">
                    <div class="card-body text-white text-center">
                        <h5 class="fw-bold">Natural Language Processing with Python (NLTK Book)</h5>
                        <p class="fw-bold">₹900</p>
                        <div class="btn-wrapper">
                            <a href="NLP_Book_2_detail.php" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
                            <a href="NLP_Book_2_detail.php" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book 3 -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="card border border-info rounded-4 shadow-lg book-card">
                    <img src="img/ai tools/NLP_Book_3.jpg" class="card-img-top rounded-4" alt="Transformers for NLP">
                    <div class="card-body text-white text-center">
                        <h5 class="fw-bold">Transformers for NLP</h5>
                        <p class="fw-bold">₹720</p>
                        <div class="btn-wrapper">
                            <a href="NLP_Book_3_detail.php" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
                            <a href="NLP_Book_3_detail.php" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book 4 -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="card border border-info rounded-4 shadow-lg book-card">
                    <img src="img/ai tools/NLP_Book_4.jpg" class="card-img-top rounded-4" alt="Practical NLP with Python">
                    <div class="card-body text-white text-center">
                        <h5 class="fw-bold">Practical NLP with Python</h5>
                        <p class="fw-bold">₹780</p>
                        <div class="btn-wrapper">
                            <a href="NLP_Book_4_detail.php" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
                            <a href="NLP_Book_4_detail.php" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book 5 -->
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="card border border-info rounded-4 shadow-lg book-card">
                    <img src="img/ai tools/NLP_Book_5.jpg" class="card-img-top rounded-4" alt="NLP with Transformers">
                    <div class="card-body text-white text-center">
                        <h5 class="fw-bold">NLP with Transformers</h5>
                        <p class="fw-bold">₹890</p>
                        <div class="btn-wrapper">
                            <a href="NLP_Book_5_detail.php" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
                            <a href="NLP_Book_5_detail.php" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">Buy Now</a>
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
