<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'STYLE - Premium Fashion E-Commerce' }}</title>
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
    </style>
    @livewireStyles
</head>
<body>
    <!-- Enhanced Navbar with Dropdown Menus - EXACT COPY from welcome.blade.php -->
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

    <main>
        {{ $slot }}
    </main>

    @livewireScripts
    <script>
        // Mobile Menu Toggle
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });
        }

        // Dropdown Mobile Interaction
        const dropdowns = document.querySelectorAll('.dropdown-menu-custom');
        dropdowns.forEach(dropdown => {
            const link = dropdown.querySelector('.nav-link');
            if (link) {
                link.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        dropdown.classList.toggle('active');
                    }
                });
            }
        });
    </script>
</body>
</html>
