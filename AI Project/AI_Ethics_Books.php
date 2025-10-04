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

<!-- ✅ AI ETHICS & SOCIETY BOOKS SECTION START -->
<section class="our_recent_work_area section-padding-100 clearfix" style="background: transparent;">
    <div class="container">

        <!-- ✅ Glowing Section Heading -->
        <div class="section-heading text-center mb-5">
            <h2>⚖️ AI Ethics & Society Books</h2>
        </div>

        <!-- ✅ Book Grid -->
        <div class="row">
            <?php
            $books = [
                ["Weapons of Math Destruction", "₹550", "AI_Eth_Book_1.jpg"],
                ["Race After Technology", "₹600", "AI_Eth_Book_2.jpg"],
                ["The Ethics of Artificial Intelligence", "₹500", "AI_Eth_Book_3.jpg"],
                ["Life 3.0", "₹720", "AI_Eth_Book_4.jpg"],
                ["Technically Wrong", "₹520", "AI_Eth_Book_5.jpg"]
            ];

            foreach ($books as $book) {
                echo '
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="card border border-info rounded-4 shadow-lg book-card">
                        <img src="img/ai tools/' . $book[2] . '" class="card-img-top rounded-4" alt="' . $book[0] . '">
                        <div class="card-body text-white text-center">
                            <h5 class="fw-bold">' . $book[0] . '</h5>
                            <p class="fw-bold">' . $book[1] . '</p>
                            <div class="btn-wrapper">
                                <a href="#" class="btn btn-outline-info rounded-pill px-4 fw-bold btn-glow">Explore</a>
                                <a href="#" class="btn btn-outline-success rounded-pill px-4 fw-bold btn-glow">' . ($book[1] == "₹0" ? "Download" : "Buy Now") . '</a>
                            </div>
                        </div>
                    </div>
                </div>';
            }
            ?>
        </div>

    </div>
</section>

<?php 
    include 'footer.php';
?>
