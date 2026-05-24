<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        MoneyMate | Your Personal Finance Companion
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css"
          rel="stylesheet">

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter',sans-serif;
        }

        :root{
            --primary:#335eea;
            --dark:#161c2d;
            --gray:#6b7280;
            --light:#f8fafc;
        }

        body{
            background:#f8fafc;
            overflow-x:hidden;
        }

        a{
            text-decoration:none;
        }

        /* HERO SECTION */

        .hero-section{

            min-height:100vh;

            display:flex;

            align-items:center;

            padding:60px 0;
        }

        .hero-title{

            font-size:58px;

            font-weight:700;

            line-height:1.2;

            color:var(--dark);
        }

        .hero-title span{
            color:var(--primary);
        }

        .hero-text{

            margin-top:25px;

            font-size:20px;

            line-height:32px;

            color:var(--gray);

            max-width:550px;
        }

        .hero-buttons{

            margin-top:40px;

            display:flex;

            gap:18px;

            flex-wrap:wrap;
        }

        .primary-btn{

            background:var(--primary);

            color:white;

            padding:16px 32px;

            border-radius:14px;

            font-size:17px;

            font-weight:600;

            transition:0.3s ease;

            display:inline-flex;

            align-items:center;

            gap:10px;

            box-shadow:0 10px 25px rgba(51,94,234,0.25);
        }

        .primary-btn:hover{

            transform:translateY(-3px);

            background:#2449c9;

            color:white;
        }

        .secondary-btn{

            background:white;

            color:var(--dark);

            padding:16px 32px;

            border-radius:14px;

            font-size:17px;

            font-weight:600;

            border:1px solid #e5e7eb;

            transition:0.3s ease;
        }

        .secondary-btn:hover{

            transform:translateY(-3px);

            background:#f3f4f6;

            color:var(--dark);
        }

        /* IMAGE */

        .hero-image{

            width:100%;

            max-width:250px;

            height:auto;

            animation:float 4s ease-in-out infinite;
        }

        @keyframes float{

            0%{
                transform:translateY(0px);
            }

            50%{
                transform:translateY(-12px);
            }

            100%{
                transform:translateY(0px);
            }
        }

        /* FOOTER */

        footer{

            background:var(--primary);

            color:white;

            text-align:center;

            padding:18px;

            font-size:15px;
        }

        /* RESPONSIVE */

        @media(max-width:991px){

            .hero-section{

                text-align:center;
            }

            .hero-title{

                font-size:42px;
            }

            .hero-text{

                margin-left:auto;
                margin-right:auto;
            }

            .hero-buttons{

                justify-content:center;
            }

            .hero-image{

                margin-top:50px;
            }
        }

        @media(max-width:576px){

            .hero-title{

                font-size:34px;
            }

            .hero-text{

                font-size:17px;

                line-height:28px;
            }

            .primary-btn,
            .secondary-btn{

                width:100%;

                justify-content:center;
            }
        }

    </style>

</head>

<body>

<!-- HERO SECTION -->

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT SIDE -->

            <div class="col-lg-6">

                <h1 class="hero-title">

                    Manage Money Smarter with
                    <span>MoneyMate</span>

                </h1>

                <p class="hero-text">

                    Your Personal Finance Companion for tracking expenses,
                    managing budgets, recurring transactions,
                    and gaining AI-powered financial insights.

                </p>

                <div class="hero-buttons">

                    <a href="dashboard.php"
                       class="primary-btn">

                        Get Started
                        <i class="ri-arrow-right-line"></i>

                    </a>

                    <a href="user_login.php"
                       class="secondary-btn">

                        Login

                    </a>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="col-lg-6 text-center">

                <img src="WhatsApp%20Image%202026-03-05%20at%2010.28.57%20PM.jpeg"
                     alt="MoneyMate Banner"
                     class="hero-image">

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer>

    © <?php echo date('Y'); ?>
    MoneyMate. All Rights Reserved.

</footer>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>