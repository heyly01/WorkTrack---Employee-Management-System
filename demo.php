
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkTrack | Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #FAF7F2;
            color: #30231F;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #e9e0d6;
        }

        .brand {
            color: #49362E;
            font-size: 25px;
            font-weight: 700;
        }

        .hero {
            padding: 110px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 52px;
            font-weight: 700;
            color: #30231F;
        }

        .hero p {
            color: #81756c;
            max-width: 600px;
            margin: 20px auto;
            font-size: 17px;
            line-height: 1.8;
        }

        .btn-main {
            background-color: #A47750;
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
        }

        .btn-main:hover {
            background-color: #49362E;
            color: white;
        }

        .about {
            background-color: white;
            padding: 65px 0;
            border-top: 1px solid #e9e0d6;
        }

        .about h2 {
            color: #49362E;
            font-weight: 700;
        }

        footer {
            background-color: #30231F;
            color: #FAF7F2;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>

<body>

  
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand brand" href="{{ route('home') }}">
                <i class="bi bi-buildings"></i> WorkTrack
            </a>

            <div class="ms-auto">
                <a href="#about" class="btn btn-link text-decoration-none"
                    style="color:#49362E;">About</a>

                <a href="{{ route('login') }}" class="btn btn-main ms-2">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">

            <h1>Manage Your Workforce Smarter.</h1>

            <p>
                Welcome to WorkTrack — a simple and efficient employee
                management system designed to organize your workforce,
                manage departments and keep everything in one place.
            </p>

            <a href="{{ route('login') }}" class="btn btn-main">
                Get Started <i class="bi bi-arrow-right"></i>
            </a>

        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container text-center">

            <h2>About WorkTrack</h2>

            <p class="text-muted mt-3">
                WorkTrack helps organizations manage employee information
                and departments efficiently through one centralized platform.
                It makes workforce management simple, organized and accessible.
            </p>

        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p class="mb-0">
            &copy; {{ date('Y') }} WorkTrack. All rights reserved.
        </p>
    </footer>

</body>
</html>
