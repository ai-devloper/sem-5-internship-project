<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Title -->
    <title>AI World</title>

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/favicon.ico">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.theme.min.css" />
    <link rel="stylesheet" href="css/responsive.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600&family=Poppins:wght@500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap JS (Dropdown Support) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="darker">

    <!-- Preloader -->
    <div id="preloader">
        <div class="preload-content">
            <div id="dream-load"></div>
        </div>
    </div>

    <!-- Header Area Start -->
    <nav class="navbar navbar-expand-lg navbar-white fixed-top" id="banner">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand" href="Index.php"><span><img src="img/core-img/logo.png" alt="logo"></span></a>

            <!-- ✅ Custom Glowing Toggler -->
<button class="navbar-toggler custom-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
</button>


            <!-- Navbar -->
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="Index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Devloper-info.php">About Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="discover.php" data-toggle="dropdown">AI Tools</a>
                        <div class="dropdown-menu">
                            <a class='dropdown-item' href='Text_Generator.php'>Text Generator</a>
                            <a class='dropdown-item' href='Image_Generator.php'>Image Generator</a>
                            <a class='dropdown-item' href='Code_Generator.php'>Code Generator</a>
                            <a class='dropdown-item' href='Video_Generator.php'>Video Generator</a>
                            <a class='dropdown-item' href='Email_Generator.php'>Email Generator</a>
                            <a class='dropdown-item' href='Audio_Generator.php'>Audio Generator</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="on-sale.html" data-toggle="dropdown">AI Books</a>
                        <div class="dropdown-menu">
                            <a class='dropdown-item' href='ML_Books.php'>Machine Learning</a>
                            <a class='dropdown-item' href='DL_Books.php'>Deep Learning</a>
                            <a class='dropdown-item' href='NLP_Books.php'>Natural Language Processing</a>
                            <a class='dropdown-item' href='AI_Beginners_Books.php'>AI for Beginners</a>
                            <a class='dropdown-item' href='CV_Books.php'>Computer Vision</a>
                        </div>
                    </li>
                    <!-- <li class="nav-item">
                        <a class='nav-link' href='Contribute.php'>Contribute</a>
                    </li> -->
                    <li class="nav-item">
                        <a class='nav-link' href='Help.php'>FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class='nav-link' href='Contact.php'>Contact</a>
                    </li>
                    <li class="nav-item d-flex align-items-center">
  <a href="Login.php">
    <button class="button-85" role="button">Login</button>
  </a>
</li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Header Area End -->

<!-- Custom Navbar Styles -->
<!-- Custom Navbar Styles -->
<style>
    /* 🔷 Transparent + Blur Effect */
    #banner {
        background: rgba(0, 0, 0, 0.2);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    /* 🔷 On scroll - darker background */
    .scrolled {
        background: rgba(0, 0, 0, 0.6) !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    /* 🔷 Navbar Link Style */
    .navbar-nav .nav-link {
        color: #fff !important;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    /* 🔷 Hover Effect */
    .navbar-nav .nav-link {
    position: relative;
    padding-bottom: 5px;
}

.navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 3px;
    bottom: 0;
    left: 50%;
    background: linear-gradient(90deg, #00ffff, #00ff95, #00ffff);
    transition: all 0.3s ease;
    transform: translateX(-50%);
    border-radius: 50px;
}

.navbar-nav .nav-link:hover::after {
    width: 80%;
}

/* 🔷 Navbar Link Hover Effect with Gradient Text */
.navbar-nav .nav-link:hover {
    color: transparent !important;
    background-image: linear-gradient(90deg, #00f0ff, #1e90ff, #7f00ff);
    background-clip: text;
    -webkit-background-clip: text;
    text-shadow: none;
    transition: all 0.3s ease;
    font-weight: bolder;
}



    /* 🔷 Dropdown Menu */
    .dropdown-menu {
        background-color: white !important;
        border: none;
        border-radius: 10px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        padding: 10px 0;
        min-width: 240px;
    }

    /* 🔷 Dropdown Item Style */
    .dropdown-menu .dropdown-item {
        color: #000 !important;
        font-weight: 500;
        padding: 10px 20px;
        transition: background-color 0.3s ease;
        border-radius: 5px;
    }

    .dropdown-menu .dropdown-item:hover {
        background-color: #f0f0f0 !important;
        color: #000 !important;
    }

    /* 🔷 Show dropdown on hover (Desktop) */
    @media (min-width: 992px) {
        .navbar-nav .dropdown:hover > .dropdown-menu {
            display: block;
        }
    }

    /* 🔷 Remove ▼ arrow from dropdown toggles */
    .navbar .dropdown-toggle::after {
        display: none !important;
    }

    .button-85 {
        padding: 0.6em 2em;
        border: none;
        outline: none;
        color: rgb(255, 255, 255);
        background: #111;
        cursor: pointer;
        position: relative;
        z-index: 0;
        border-radius: 10px;
        user-select: none;
        -webkit-user-select: none;
        touch-action: manipulation;
        font-family: 'Orbitron', sans-serif;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 14px;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .button-85:before {
        content: "";
        background: linear-gradient(
            45deg,
            #ff0000,
            #ff7300,
            #fffb00,
            #48ff00,
            #00ffd5,
            #002bff,
            #7a00ff,
            #ff00c8,
            #ff0000
        );
        position: absolute;
        top: -2px;
        left: -2px;
        background-size: 400%;
        z-index: -1;
        filter: blur(5px);
        -webkit-filter: blur(5px);
        width: calc(100% + 4px);
        height: calc(100% + 4px);
        animation: glowing-button-85 20s linear infinite;
        transition: opacity 0.3s ease-in-out;
        border-radius: 10px;
    }

    @keyframes glowing-button-85 {
        0% {
            background-position: 0 0;
        }
        50% {
            background-position: 400% 0;
        }
        100% {
            background-position: 0 0;
        }
    }

    .button-85:after {
        z-index: -1;
        content: "";
        position: absolute;
        width: 100%;
        height: 100%;
        background: #222;
        left: 0;
        top: 0;
        border-radius: 10px;
    }

    .navbar-nav .nav-item {
        margin-right: 25px;
    }

    .navbar-nav .nav-item:last-child {
        margin-right: 0;
    }

    /* 🌌 Custom Neon Toggler */
.custom-toggler {
  border: none;
  background: linear-gradient(90deg, #00ffff, #8a2be2);
  border-radius: 10px;
  padding: 8px;
  transition: 0.3s ease;
  box-shadow: 0 0 10px rgba(0, 255, 255, 0.5);
}

.custom-toggler:hover {
  box-shadow: 0 0 20px rgba(138, 43, 226, 0.8);
  transform: scale(1.1);
}

/* 🍔 Custom Hamburger icon */
.custom-toggler .navbar-toggler-icon {
  background-image: none;
  position: relative;
  width: 24px;
  height: 2px;
  background-color: #fff;
  display: inline-block;
  box-shadow: 0 6px #fff, 0 -6px #fff;
  transition: 0.3s ease;
}

/* 🔄 Animation when toggled */
.custom-toggler[aria-expanded="true"] .navbar-toggler-icon {
  box-shadow: none;
  transform: rotate(45deg);
}
.custom-toggler[aria-expanded="true"] .navbar-toggler-icon::after {
  transform: rotate(-90deg);
}

    /* ✅ Mobile navbar open state style fix */
    @media (max-width: 991.98px) {
        .navbar-collapse {
            background: rgba(0, 0, 0, 0.6) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 0 0 15px 15px;
            padding: 20px;
            transition: all 0.3s ease-in-out;
        }

        .navbar-nav .nav-item {
            margin-bottom: 10px;
        }
    }


</style>


<script>
    // Scroll listener to apply blur background
    window.addEventListener("scroll", function () {
        const navbar = document.getElementById("banner");
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });
</script>

</body>
</html>
