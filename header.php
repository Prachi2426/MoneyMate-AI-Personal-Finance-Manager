<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MoneyMate | Your Personal Finance Companion</title>

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div id="loader">

    <div class="spinner"></div>

</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container-fluid">

        <!-- BRAND -->
        <div>

            <a class="navbar-brand fw-bold"
               href="dashboard.php"
               style="font-size:28px;">

                MoneyMate

            </a>

            <div style="font-size:12px; color:#d1d5db; margin-top:-6px;">

                Your Personal Finance Companion

            </div>

        </div>

        <!-- MOBILE TOGGLE -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- NAVIGATION -->
        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center gap-2">

                <!-- DASHBOARD -->
                <li class="nav-item">

                    <a class="nav-link fw-semibold"
                       href="dashboard.php">

                        Dashboard

                    </a>

                </li>

                <!-- ADD TRANSACTION -->
                <li class="nav-item">

                    <a class="nav-link fw-semibold"
                       href="dashboard.php#addTransaction">

                        Add Transaction

                    </a>

                </li>

                <!-- PROFILE -->
                <li class="nav-item">

                    <a class="nav-link fw-semibold"
                       href="profile.php">

                        Profile

                    </a>

                </li>

                <!-- LOGOUT -->
                <li class="nav-item">

                    <a class="nav-link text-danger fw-semibold"
                       href="logout.php">

                        Logout

                    </a>

                </li>

                <!-- DARK MODE BUTTON -->
                <li class="nav-item ms-2">

                    <button id="dark-mode-toggle"
                            type="button"
                            class="btn btn-light btn-sm px-3">

                        🌙 Dark Mode

                    </button>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- MAIN CONTAINER -->
<div class="container mt-4">

<!-- DARK MODE SCRIPT -->
<script>

function updateDarkModeToggle(theme) {

    const toggle = document.getElementById("dark-mode-toggle");

    if (!toggle) return;

    if (theme === "dark") {

        toggle.innerHTML = "☀️ Light Mode";

        toggle.classList.remove("btn-light");

        toggle.classList.add("btn-secondary");

    } else {

        toggle.innerHTML = "🌙 Dark Mode";

        toggle.classList.remove("btn-secondary");

        toggle.classList.add("btn-light");
    }
}

function toggleDarkMode() {

    const isDark = document.body.classList.toggle("dark-mode");

    localStorage.setItem("theme", isDark ? "dark" : "light");

    updateDarkModeToggle(isDark ? "dark" : "light");
}

function loadSavedTheme() {

    const savedTheme = localStorage.getItem("theme") || "light";

    if (savedTheme === "dark") {

        document.body.classList.add("dark-mode");
    }

    updateDarkModeToggle(savedTheme);
}

document.addEventListener("DOMContentLoaded", function () {

    loadSavedTheme();

    const toggle = document.getElementById("dark-mode-toggle");

    if (toggle) {

        toggle.addEventListener("click", toggleDarkMode);
    }
});

</script>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>