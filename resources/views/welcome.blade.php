<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STYLE - Premium Fashion E-Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1a1a2e;
            --secondary: #ffffff;
            --accent: #ff6b6b;
            --accent-light: #ff8787;
            --light-gray: #f8f9fa;
            --text-dark: #1a1a2e;
            --text-light: #666666;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background-color: var(--secondary);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Enhanced Navbar Styles with Dropdown Menus */
        .navbar-custom {
            background-color: var(--secondary);
            border-bottom: 2px solid var(--light-gray);
            padding: 0.8rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-custom .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary) !important;
            letter-spacing: 0.15em;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Nav Menu Container */
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .navbar-custom .nav-link {
            color: var(--text-dark) !important;
            margin: 0;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .navbar-custom .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .navbar-custom .nav-link:hover::after {
            width: 100%;
        }

        .navbar-custom .nav-link:hover {
            color: var(--accent) !important;
        }

        /* Dropdown Menu Styles */
        .dropdown-menu-custom {
            position: relative;
        }

        .dropdown-menu-custom .dropdown-content {
            position: absolute;
            top: 100%;
            left: 0;
            background-color: white;
            border-radius: 10px;
            min-width: 200px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            padding: 0.8rem 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px) scale(0.95);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 100;
            margin-top: 0.5rem;
        }

        .dropdown-menu-custom:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .dropdown-content a {
            display: block;
            padding: 0.8rem 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 3px solid transparent;
            transform: translateX(0);
        }

        .dropdown-content a:hover {
            background: linear-gradient(to right, rgba(255, 107, 107, 0.05), transparent);
            color: var(--accent);
            border-left-color: var(--accent);
            padding-left: 2rem;
            transform: translateX(5px);
        }

        .navbar-cart-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white !important;
            border: none !important;
            padding: 0.6rem 1.5rem !important;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .navbar-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-dark);
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .nav-menu {
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                flex-direction: column;
                background-color: white;
                gap: 0;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .nav-menu.active {
                max-height: 500px;
            }

            .nav-menu .nav-link {
                padding: 1rem 2rem;
                border-bottom: 1px solid var(--light-gray);
                width: 100%;
            }

            .dropdown-menu-custom .dropdown-content {
                position: static;
                opacity: 0;
                visibility: hidden;
                max-height: 0;
                overflow: hidden;
                box-shadow: none;
                transform: none;
                padding: 0;
            }

            .dropdown-menu-custom.active .dropdown-content {
                opacity: 1;
                visibility: visible;
                max-height: 300px;
                padding: 0.5rem 0;
            }
        }

        /* Enhanced Hero Section with Animation */
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 6rem 2rem;
            min-height: 700px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255, 107, 107, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
            z-index: 1;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 500px;
            height: 500px;
            background: rgba(255, 107, 107, 0.08);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
            z-index: 1;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(30px);
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            color: var(--secondary);
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-content h1 span {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-content p {
            font-size: 1.2rem;
            color: #e0e0e0;
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            animation: slideInLeft 1.2s ease;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: var(--secondary);
            padding: 0.9rem 2.8rem;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }

        .btn-secondary-custom {
            background-color: transparent;
            color: var(--secondary);
            padding: 0.9rem 2.8rem;
            border: 2px solid var(--accent);
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-secondary-custom:hover {
            background-color: var(--accent);
            color: var(--secondary);
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
            z-index: 2;
            animation: slideInRight 1s ease;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-image-box {
            width: 100%;
            height: 450px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8787 100%);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 5rem;
            box-shadow: 0 20px 60px rgba(255, 107, 107, 0.3);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 20px 60px rgba(255, 107, 107, 0.3);
            }
            50% {
                box-shadow: 0 20px 80px rgba(255, 107, 107, 0.5);
            }
        }

        /* Product Carousel Section */
        .featured-section {
            padding: 5rem 2rem;
            background-color: var(--light-gray);
        }

        .featured-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 3.5rem;
            position: relative;
        }

        .featured-section h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent) 0%, transparent 100%);
            border-radius: 2px;
        }

        .carousel-container {
            position: relative;
            margin-bottom: 2rem;
        }

        .carousel-wrapper {
            overflow: hidden;
            border-radius: 15px;
        }

        .carousel-inner {
            display: flex;
            gap: 1.5rem;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 1rem;
        }

        .product-card {
            flex: 0 0 calc(25% - 0.375rem);
            min-width: 250px;
            background-color: var(--secondary);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .product-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 280px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8787 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .product-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0);
            transition: background 0.3s ease;
        }

        .product-card:hover .product-image::before {
            background: rgba(0, 0, 0, 0.1);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--accent);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 10;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h3 {
            font-size: 1.1rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .product-info p {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .product-rating {
            font-size: 0.95rem;
            color: var(--accent);
            margin-bottom: 0.8rem;
            font-weight: 600;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .product-button {
            width: 100%;
            padding: 0.7rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .product-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }

        .carousel-controls {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .carousel-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .carousel-btn:hover {
            background: var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3);
        }

        /* Collections Section */
        .collections-section {
            padding: 5rem 2rem;
            background-color: var(--secondary);
        }

        .collections-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 3.5rem;
            position: relative;
        }

        .collections-section h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent) 0%, transparent 100%);
            border-radius: 2px;
        }

        .collection-card {
            background-color: var(--text-dark);
            border-radius: 20px;
            overflow: hidden;
            height: 350px;
            position: relative;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .collection-card:hover {
            transform: scale(1.03);
        }

        .collection-image {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
            overflow: hidden;
        }

        .collection-image::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: move 8s ease-in-out infinite;
        }

        @keyframes move {
            0%, 100% {
                transform: translate(0, 0);
            }
            50% {
                transform: translate(50px, 50px);
            }
        }

        .collection-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            color: white;
            padding: 2rem 1.5rem 1.5rem;
            font-size: 1.5rem;
            font-weight: 800;
            z-index: 10;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--secondary) 100%);
        }

        .testimonials-section h2 {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 3.5rem;
            position: relative;
        }

        .testimonials-section h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent) 0%, transparent 100%);
            border-radius: 2px;
        }

        .testimonial-card {
            background-color: var(--secondary);
            padding: 2.5rem;
            border-radius: 15px;
            border: 2px solid var(--light-gray);
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .testimonial-card:hover {
            border-color: var(--accent);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.15);
        }

        .testimonial-stars {
            font-size: 1.2rem;
            color: var(--accent);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .testimonial-text {
            font-style: italic;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
            line-height: 1.8;
            font-size: 1rem;
        }

        .testimonial-author {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.05rem;
        }

        /* Newsletter Section */
        .newsletter-section {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, #0f3460 100%);
            color: var(--secondary);
            text-align: center;
        }

        .newsletter-section h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .newsletter-section p {
            margin-bottom: 2.5rem;
            color: #e0e0e0;
            font-size: 1.1rem;
        }

        .newsletter-form {
            display: flex;
            max-width: 550px;
            margin: 0 auto;
            gap: 0.8rem;
            animation: slideUp 1s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 50px;
            background-color: var(--secondary);
            color: var(--text-dark);
            font-weight: 600;
        }

        .newsletter-form input::placeholder {
            color: #999;
        }

        .newsletter-form button {
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            color: var(--secondary);
            border: none;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .newsletter-form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
        }

        /* Footer */
        .footer {
            background-color: #0a0a12;
            color: #999;
            padding: 3.5rem 2rem 1.5rem;
        }

        .footer-column h4 {
            color: var(--secondary);
            margin-bottom: 1.5rem;
            font-weight: 800;
            font-size: 1.1rem;
        }

        .footer-column p {
            line-height: 1.8;
            margin-bottom: 0.5rem;
        }

        .footer-column a {
            color: #999;
            text-decoration: none;
            display: block;
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .footer-column a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #333;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .featured-section h2,
            .collections-section h2,
            .testimonials-section h2 {
                font-size: 2rem;
            }

            .product-card {
                flex: 0 0 calc(50% - 0.75rem);
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Navbar with Dropdown Menus -->
    <nav class="navbar-custom">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-shopping-bag"></i> STYLE
            </a>
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="nav-menu" id="navMenu">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-home"></i> Home
                </a>
                <div class="dropdown-menu-custom">
                    <a class="nav-link" href="#products">
                        <i class="fas fa-tshirt"></i> Products
                        <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="{{ route('products.men') }}"><i class="fas fa-mars"></i> Men's Clothing</a>
                        <a href="{{ route('products.women') }}"><i class="fas fa-venus"></i> Women's Clothing</a>
                        <a href="{{ route('products.kids') }}"><i class="fas fa-child"></i> Kids Fashion</a>
                        <a href="{{ route('products.accessories') }}"><i class="fas fa-ring"></i> Accessories</a>
                        <a href="{{ route('products.shoes') }}"><i class="fas fa-shoe-prints"></i> Shoes</a>
                    </div>
                </div>
                <a class="nav-link" href="{{ route('collections') }}">
                    <i class="fas fa-layer-group"></i> Collections
                </a>
                <a class="nav-link" href="{{ route('reviews') }}">
                    <i class="fas fa-star"></i> Reviews
                </a>
                <div class="dropdown-menu-custom">
                    <a class="nav-link" href="#account">
                        <i class="fas fa-user-circle"></i> Account
                        <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i>
                    </a>
                    <div class="dropdown-content">
                        <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Register</a>
                        <a href="{{ route('profile') }}"><i class="fas fa-user"></i> My Profile</a>
                        <a href="{{ route('wishlist') }}"><i class="fas fa-heart"></i> Wishlist</a>
                        <a href="{{ route('settings') }}"><i class="fas fa-cog"></i> Settings</a>
                    </div>
                </div>
                <a class="nav-link" href="{{ route('contact') }}">
                    <i class="fas fa-envelope"></i> Contact
                </a>
                <a href="{{ route('cart') }}" class="navbar-cart-btn" style="text-decoration: none; display: inline-block;">
                    <i class="fas fa-shopping-cart"></i> Cart <span>(0)</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Enhanced Hero Section -->
    <section class="hero" id="home">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1>Express Your <span>Style</span></h1>
                    <p>Discover the latest fashion trends with premium quality and unbeatable prices. Shop your favorite collections today.</p>
                    <div class="hero-buttons">
                        <button class="btn-primary-custom">Shop Now</button>
                        <button class="btn-secondary-custom">Learn More</button>
                    </div>
                </div>
                <div class="col-lg-6 hero-image">
                    <div class="hero-image-box">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Carousel -->
    <section class="featured-section" id="products">
        <div class="container-fluid">
            <h2>Featured Products</h2>
            <div class="carousel-container">
                <div class="carousel-wrapper">
                    <div class="carousel-inner" id="carouselInner">
                        <!-- Product 1 -->
                        <div class="product-card">
                            <div class="product-image">
                                <span class="product-badge">NEW</span>
                                👕
                            </div>
                            <div class="product-info">
                                <h3>Premium T-Shirt</h3>
                                <p>High quality cotton</p>
                                <div class="product-rating">★★★★★ (120)</div>
                                <div class="product-price">$29.99</div>
                                <button class="product-button">Add to Cart</button>
                            </div>
                        </div>

                        <!-- Product 2 -->
                        <div class="product-card">
                            <div class="product-image">
                                <span class="product-badge">SALE</span>
                                👖
                            </div>
                            <div class="product-info">
                                <h3>Slim Fit Jeans</h3>
                                <p>Classic denim style</p>
                                <div class="product-rating">★★★★☆ (85)</div>
                                <div class="product-price">$59.99</div>
                                <button class="product-button">Add to Cart</button>
                            </div>
                        </div>

                        <!-- Product 3 -->
                        <div class="product-card">
                            <div class="product-image">
                                <span class="product-badge">HOT</span>
                                👗
                            </div>
                            <div class="product-info">
                                <h3>Summer Dress</h3>
                                <p>Light and comfortable</p>
                                <div class="product-rating">★★★★★ (200)</div>
                                <div class="product-price">$49.99</div>
                                <button class="product-button">Add to Cart</button>
                            </div>
                        </div>

                        <!-- Product 4 -->
                        <div class="product-card">
                            <div class="product-image">
                                🧥
                            </div>
                            <div class="product-info">
                                <h3>Leather Jacket</h3>
                                <p>Premium quality</p>
                                <div class="product-rating">★★★★★ (150)</div>
                                <div class="product-price">$129.99</div>
                                <button class="product-button">Add to Cart</button>
                            </div>
                        </div>

                        <!-- Product 5 -->
                        <div class="product-card">
                            <div class="product-image">
                                🧢
                            </div>
                            <div class="product-info">
                                <h3>Baseball Cap</h3>
                                <p>Casual and stylish</p>
                                <div class="product-rating">★★★★☆ (95)</div>
                                <div class="product-price">$19.99</div>
                                <button class="product-button">Add to Cart</button>
                            </div>
                        </div>

                        <!-- Product 6 -->
                        <div class="product-card">
                            <div class="product-image">
                                <span class="product-badge">NEW</span>
                                👟
                            </div>
                            <div class="product-info">
                                <h3>Sneaker Shoes</h3>
                                <p>Comfort & style</p>
                                <div class="product-rating">★★★★★ (180)</div>
                                <div class="product-price">$79.99</div>
                                <button class="product-button">Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <div class="carousel-controls">
                <button class="carousel-btn" id="prevBtn" onclick="slideCarousel(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-btn" id="nextBtn" onclick="slideCarousel(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Collections Section -->
    <section class="collections-section" id="collections">
        <div class="container-fluid">
            <h2>Our Collections</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="collection-card">
                        <div class="collection-image">
                            👔
                            <div class="collection-overlay">Formal Wear</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="collection-card">
                        <div class="collection-image">
                            👕
                            <div class="collection-overlay">Casual Wear</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="collection-card">
                        <div class="collection-image">
                            🩱
                            <div class="collection-overlay">Summer Collection</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="collection-card">
                        <div class="collection-image">
                            🧥
                            <div class="collection-overlay">Winter Collection</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section" id="testimonials">
        <div class="container-fluid">
            <h2>What Our Customers Say</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">★★★★★</div>
                        <p class="testimonial-text">"Amazing quality and fast delivery! I'm very satisfied with my purchase."</p>
                        <p class="testimonial-author">- Sarah Johnson</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">★★★★★</div>
                        <p class="testimonial-text">"Best fashion store online! Great prices and excellent customer service."</p>
                        <p class="testimonial-author">- Michael Chen</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">★★★★☆</div>
                        <p class="testimonial-text">"Love the variety of styles. Definitely my go-to store for fashion!"</p>
                        <p class="testimonial-author">- Emma Wilson</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container-fluid">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get exclusive deals and latest fashion trends delivered to your inbox!</p>
            <form class="newsletter-form">
                <input type="email" placeholder="Enter your email" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-md-3 col-sm-6 footer-column">
                    <h4>About STYLE</h4>
                    <p>We're committed to bringing you the latest fashion trends with premium quality and affordable prices.</p>
                </div>
                <div class="col-md-3 col-sm-6 footer-column">
                    <h4>Quick Links</h4>
                    <a href="#"><i class="fas fa-arrow-right"></i> Shop</a>
                    <a href="#"><i class="fas fa-arrow-right"></i> About Us</a>
                    <a href="#"><i class="fas fa-arrow-right"></i> Contact</a>
                    <a href="#"><i class="fas fa-arrow-right"></i> FAQ</a>
                </div>
                <div class="col-md-3 col-sm-6 footer-column">
                    <h4>Customer Service</h4>
                    <a href="#"><i class="fas fa-arrow-right"></i> Shipping Info</a>
                    <a href="#"><i class="fas fa-arrow-right"></i> Returns</a>
                    <a href="#"><i class="fas fa-arrow-right"></i> Track Order</a>
                    <a href="#"><i class="fas fa-arrow-right"></i> Size Guide</a>
                </div>
                <div class="col-md-3 col-sm-6 footer-column">
                    <h4>Follow Us</h4>
                    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
                    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#"><i class="fab fa-pinterest"></i> Pinterest</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 STYLE Fashion. All rights reserved. | Privacy Policy | Terms of Service</p>
            </div>
        </div>
    </footer>

    <!-- Enhanced JavaScript for Carousel and Mobile Menu -->
    <script>
        let currentPosition = 0;
        const carousel = document.getElementById('carouselInner');
        const cardsPerView = 4;
        const cardWidth = carousel.children[0]?.offsetWidth || 250;
        const gap = 24;

        function slideCarousel(direction) {
            const totalCards = carousel.children.length;
            const maxScroll = totalCards - cardsPerView;
            currentPosition += direction;

            if (currentPosition > maxScroll) {
                currentPosition = 0;
            } else if (currentPosition < 0) {
                currentPosition = maxScroll;
            }

            carousel.style.transform = `translateX(-${currentPosition * (cardWidth + gap)}px)`;
        }

        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        menuToggle?.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        // Dropdown toggle for mobile
        const dropdowns = document.querySelectorAll('.dropdown-menu-custom');
        dropdowns.forEach(dropdown => {
            const link = dropdown.querySelector('.nav-link');
            link?.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                        navMenu.classList.remove('active');
                    }
                }
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.navbar-custom')) {
                navMenu.classList.remove('active');
            }
        });
    </script>
</body>
</html>
