<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkTrack | Home</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <style>
        body {
            font-family: 'Manrope', sans-serif;
            /* background-color: #FAF7F2;
            color: #30231F;
            font-size: 15px; */
        }

        h1,
        h2,
        h3,
        .brand-heading,
        .hero h1 {
            font-family: 'Bricolage Grotesque', sans-serif;
        }

        .navbar {
            background-color: #fff;
            border-bottom: 1px solid #e9e0d6;
            padding: 10px;
        }

        .brand {
            color: #49362E;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .navbar a {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }


        .hero {
            position: relative;
            padding: 110px 0;
            text-align: center;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.45;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }


        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 55px;
            font-weight: 600;
            line-height: 1.2;
            letter-spacing: -1px;
            color: #30231F;
        }

        .hero p {
            color: #81756c;
            max-width: 600px;
            margin: 20px auto;
            font-size: 16px;
            line-height: 1.9;
        }

        .btn-main {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #A47750;
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s ease;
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
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 600;
            word-spacing: 2px;
            letter-spacing: 0px;
            color: #49362E;
        }

        .about-card {
            background-color: #FAF7F2;
            padding: 30px 20px;
            border: 1px solid #e9e0d6;
            border-radius: 12px;
            height: 100%;
            transition: 0.3s ease;
            margin: 5px 5px;
        }

        .about-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(48, 35, 31, 0.08);
        }

        .about-card i {
            color: #A47750;
            font-size: 30px;
        }

        .about-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            margin-top: 15px;
            margin-bottom: 10px color: #49362E;
        }

        .about-card p {
            font-size: 14px;
            color: #81756c;
            line-height: 1.8;
            margin-bottom: 0;
        }

        footer {
            background-color: #30231F;
            color: #FAF7F2;
            padding: 20px;
            text-align: center;
        }


        @media (max-width: 576px) {
            .hero {
                padding: 80px 0;
            }

            .hero h1 {
                font-size: 38px;
            }

            .about h2 {
                font-size: 30px;
            }
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand brand" href="{{ route('home')}}">
                <i class="bi bi-buildings"></i> WorkTrack
            </a>

            <div class="ms-auto">
                <a href="#about" class="btn btn-link text-decoration-none" style="color:#49362E;">About</a>

                <a href="{{route('login')}}" class="btn btn-main ms-2">
                    Login
                </a>
            </div>
        </div>
    </nav>


    <section class="hero">

        <img src="{{ asset('images/hero-bg1.png') }}" alt="" class="hero-bg">
        <div class="container hero-content">
            <h1>Manage Your WorkForce Smarter.</h1>
            <p> Welcome to WorkTrack — a simple and efficient employee
                management system designed to organize your workforce,
                manage departments and keep everything in one place.</p>

            <a href="{{route('login') }}" class="btn btn-main">
                Get Started <i class="bi bi-arrow-right"></i>
            </a>
    </section>

    <section class="about" id="about">
        <div class="container text-center">
            <h2>About WorkTrack</h2>
            <p class="text-muted mt-3">
                WorkTrack helps organizations manage employee information
                and departments efficiently through one centralized platform.
                It makes workforce management simple, organized and accessible.
            </p>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <div class="about-card">
                    <i class="bi bi-people"></i>
                    <h5>Employee Management</h5>
                    <p>Keep employee information organized and easily accessible,including personal details, job roles,
                        and contact information.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card">
                    <i class="bi bi-building"></i>
                    <h5>Department Management</h5>
                    <p>Organize departments and maintain workforce structure by assigning employees to their respective
                        departments.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card">
                    <i class="bi bi-grid"></i>
                    <h5>Centralized Dashboard</h5>
                    <p>View important workforce information in one place and gain insights into employee and department
                        data through a centralized dashboard. </p>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <p class="mb-0">
            &copy; {{ date('Y') }} WorkTrack. All rights reserved.
        </p>
    </footer>
</body>

</html>