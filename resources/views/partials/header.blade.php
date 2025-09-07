<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visu Traders | Premium Tea Blends</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --tea-green: #D8E9D5;
            --sky-white: #F5F9F6;
            --dark-tea: #6B8E6B;
            --accent: #C6A769;
            --dark: #2C3E2C;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            background-color: var(--sky-white);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
        }
        
        /* Navigation */
        .navbar {
            padding: 20px 0;
            transition: all 0.3s ease;
            background-color: rgba(245, 249, 246, 0.95) !important;
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--dark);
            font-size: 1.8rem;
        }
        
        .nav-link {
            color: var(--dark);
            font-weight: 500;
            margin: 0 10px;
            position: relative;
        }
        
        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--dark-tea);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover:after {
            width: 100%;
        }
        
        .nav-link:hover {
            color: var(--dark-tea);
        }
        
        /* Hero Slider */
        .carousel-item {
            height: 90vh;
            min-height: 500px;
            background: no-repeat center center scroll;
            background-size: cover;
        }
        
        .carousel-caption {
            bottom: 180px;
            padding-left: 100px;
            padding-right: 100px;
        }
        
        .carousel-caption h5 {
            font-size: 45px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 25px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .carousel-caption p {
            width: 60%;
            margin: auto;
            font-size: 18px;
            line-height: 1.9;
            color: white;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }
        
        /* Banner Section */
        .banner {
            background: linear-gradient(to right, var(--dark-tea), var(--tea-green));
            padding: 50px 0;
            color: white;
        }
        
        .banner-content {
            padding: 20px;
        }
        
        /* Feature Cards */
        .feature-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background-color: var(--tea-green);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: var(--dark-tea);
            margin-bottom: 20px;
        }
        
        /* Button Styles */
        .btn-primary {
            background: linear-gradient(to right, var(--dark-tea), var(--tea-green));
            border: none;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 500;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, var(--tea-green), var(--dark-tea));
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            color: var(--dark);
        }
        
        /* Section Padding */
        section {
            padding: 80px 0;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 60px;
            color: var(--dark);
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -15px;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(to right, var(--dark-tea), var(--tea-green));
        }
        
        /* Tea-themed elements */
        .tea-leaf-decoration {
            position: absolute;
            width: 120px;
            height: 120px;
            opacity: 0.1;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cpath d='M30,50 Q50,30 70,50 T90,70 T70,90 T50,70 T30,90 T10,70 T30,50' fill='%236B8E6B'/%3E%3C/svg%3E");
            background-size: contain;
            z-index: 0;
        }
        
        .tea-product {
            background-color: var(--sky-white);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .tea-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
        }
        
        .bg-tea-light {
            background-color: var(--tea-green);
        }
        
        .text-tea-dark {
            color: var(--dark-tea);
        }
        
        /* Newsletter Section */
        .newsletter-form {
            background: var(--tea-green);
            padding: 30px;
            border-radius: 15px;
        }
        
        .form-control {
            border: none;
            border-radius: 30px;
            padding: 15px 25px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-leaf me-2 text-tea-dark"></i>Visu Traders
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('aboutus') ? 'active' : '' }}" href="{{ url('aboutus') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('products') ? 'active' : '' }}" href="{{ url('products') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('contactus') ? 'active' : '' }}" href="{{ url('contactus') }}" href="#">Contact Us</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="btn btn-primary ms-lg-3" href="#">Shop Now</a>
                    </li> -->
                </ul>
            </div>
        </div>
    </nav>