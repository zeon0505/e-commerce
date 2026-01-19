<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - STYLE Fashion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5e6d3 0%, #e8d4c0 50%, #dcc5ad 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
        }

        .navbar-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .navbar-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-links a:hover {
            color: #d4a574;
        }

        .login-container {
            width: 100%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.8s ease-out;
            background: white;
            margin-top: 80px;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-left {
            background: linear-gradient(135deg, #f5e6d3 0%, #e8d4c0 100%);
            padding: 80px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-left h1 {
            font-size: 2.8rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .login-left p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 50px;
            line-height: 1.6;
            max-width: 300px;
        }

        /* Character CSS (Same as Register) */
        .character-container {
            position: relative;
            width: 320px;
            height: 400px;
            margin: 0 auto;
            perspective: 1000px;
        }

        .character {
            position: relative;
            width: 100%;
            height: 100%;
            animation: characterJump 3s ease-in-out infinite;
        }

        @keyframes characterJump {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }

        .char-head {
            position: absolute;
            width: 120px;
            height: 130px;
            background: #f5dcc8;
            border-radius: 70px 70px 80px 80px;
            top: 10px;
            left: 80px;
            box-shadow: 0 10px 30px rgba(212, 165, 116, 0.3);
        }

        .char-eye {
            position: absolute;
            width: 30px;
            height: 40px;
            background: white;
            border-radius: 50%;
            border: 2px solid #333;
            top: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .char-eye-left { left: 35px; }
        .char-eye-right { right: 35px; }
        .char-pupil {
            width: 15px; height: 18px; background: #333; border-radius: 50%;
            animation: eyeMove 3s ease-in-out infinite;
        }
        @keyframes eyeMove { 0%, 100% { transform: translateX(0); } 50% { transform: translateX(3px); } }
        
        .char-blush {
            position: absolute; width: 20px; height: 15px;
            background: rgba(255, 120, 120, 0.5); border-radius: 50%; top: 75px;
            animation: blushPulse 2s ease-in-out infinite;
        }
        @keyframes blushPulse { 0%, 100% { transform: scale(1); opacity: 0.5; } 50% { transform: scale(1.1); opacity: 0.7; } }
        .char-blush-left { left: 20px; }
        .char-blush-right { right: 20px; }

        .char-mouth {
            position: absolute; width: 40px; height: 20px;
            border: 2px solid #333; border-top: none; border-radius: 0 0 40px 40px;
            bottom: 25px; left: 40px;
            animation: mouthSmile 3s ease-in-out infinite;
        }
        @keyframes mouthSmile { 0%, 100% { transform: scaleY(1); } 50% { transform: scaleY(1.2); } }

        .char-body {
            position: absolute; width: 100px; height: 80px;
            background: linear-gradient(135deg, #d4a574 0%, #c89968 100%);
            border-radius: 30px 30px 50px 50px; bottom: 20px; left: 90px;
            box-shadow: 0 10px 25px rgba(212, 165, 116, 0.2);
        }

        .char-arm {
            position: absolute; width: 30px; height: 60px;
            background: #f5dcc8; border-radius: 20px; bottom: 50px;
        }
        .char-arm-left { left: 70px; animation: armWave 2s ease-in-out infinite; }
        .char-arm-right { right: 70px; animation: armWaveRight 2s ease-in-out infinite; }
        @keyframes armWave { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(-20deg); } }
        @keyframes armWaveRight { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(20deg); } }

        .character.success { animation: characterDance 0.6s ease-out !important; }
        @keyframes characterDance { 0%, 100% { transform: translateY(0) rotate(0deg); } 25% { transform: translateY(-25px) rotate(-5deg); } 50% { transform: translateY(-30px) rotate(0deg); } 75% { transform: translateY(-25px) rotate(5deg); } }

        .login-right {
            background: white;
            padding: 60px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            font-size: 2.3rem;
            color: #333;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .login-right > p {
            color: #999;
            margin-bottom: 40px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 25px;
            animation: slideInRight 0.6s ease-out;
            animation-fill-mode: both;
        }
        .form-group:nth-child(n) { animation-delay: 0.1s; }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }

        .form-group label {
            display: block; margin-bottom: 10px; color: #333; font-weight: 600; font-size: 0.95rem;
        }

        .form-group input {
            width: 100%; padding: 14px 18px; border: 2px solid #e8d4c0; border-radius: 10px;
            font-size: 1rem; transition: all 0.3s ease; background: #fafaf8; font-family: 'Poppins', sans-serif;
        }
        .form-group input:focus {
            outline: none; border-color: #d4a574; background: white;
            box-shadow: 0 0 0 4px rgba(212, 165, 116, 0.1); transform: translateY(-2px);
        }
        .form-group input.error {
            border-color: #ff6b6b; background-color: rgba(255, 107, 107, 0.05); animation: inputShake 0.5s ease-in-out;
        }
        @keyframes inputShake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-8px); } 75% { transform: translateX(8px); } }

        .error-message {
            color: #ff6b6b; font-size: 0.75rem; margin-top: 6px; display: none; animation: slideDown 0.3s ease-out; font-weight: 600;
        }
        .error-message.show { display: block; }

        .btn-login {
            width: 100%; padding: 15px; background: linear-gradient(135deg, #d4a574 0%, #b8885a 100%);
            color: white; border: none; border-radius: 10px; font-size: 1.05rem; font-weight: 700;
            cursor: pointer; transition: all 0.3s ease; margin-top: 20px; margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(212, 165, 116, 0.3);
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(212, 165, 116, 0.4); }
        .btn-login:active { transform: translateY(-1px); }

        .register-link { text-align: center; color: #999; font-size: 0.9rem; }
        .register-link a { color: #d4a574; text-decoration: none; font-weight: 700; transition: color 0.3s; }
        .register-link a:hover { color: #b8885a; }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .navbar-links { gap: 15px; }
            .login-container { grid-template-columns: 1fr; margin-top: 80px; }
            .login-left { padding: 40px 20px; }
            .login-right { padding: 40px 20px; }
            .character-container { width: 200px; height: 250px; }
            .char-head { width: 90px; height: 100px; left: 55px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">STYLE</div>
        <ul class="navbar-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#product">Product</a></li>
            <li><a href="{{ route('login') }}" style="color: #d4a574;">Login</a></li>
            <li><a href="{{ route('register') }}">Register</a></li>
        </ul>
    </div>

    <div class="login-container">
        <!-- Left Side with Character -->
        <div class="login-left">
            <h1>Welcome Back!</h1>
            <p>We are so happy to see you again. Login to continue.</p>

            <div class="character-container">
                <div class="character" id="character">
                    <div class="char-head">
                        <div class="char-eye char-eye-left"><div class="char-pupil"></div></div>
                        <div class="char-eye char-eye-right"><div class="char-pupil"></div></div>
                        <div class="char-blush char-blush-left"></div>
                        <div class="char-blush char-blush-right"></div>
                        <div class="char-mouth"></div>
                    </div>
                    <div class="char-body">
                        <div class="char-arm char-arm-left"></div>
                        <div class="char-arm char-arm-right"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div class="login-right">
            <h2>Sign In</h2>
            <p>Enter your credentials to access your account</p>

            <form id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="your@email.com" required>
                    <div class="error-message" id="emailError"><i class="fas fa-exclamation-circle"></i> Invalid email address</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="••••••••" required>
                    <div class="error-message" id="passwordError"><i class="fas fa-exclamation-circle"></i> Password is required</div>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Login Now
                </button>

                <div class="register-link">
                    Don't have an account? <a href="{{ route('register') }}">Register Here</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const character = document.getElementById('character');
        const inputs = {
            email: document.getElementById('email'),
            password: document.getElementById('password')
        };
        const errors = {
            email: document.getElementById('emailError'),
            password: document.getElementById('passwordError')
        };

        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            let hasError = false;

            // Reset
            Object.values(errors).forEach(error => error.classList.remove('show'));
            Object.values(inputs).forEach(input => input.classList.remove('error'));
            character.classList.remove('success');

            // Validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(inputs.email.value)) {
                errors.email.classList.add('show');
                inputs.email.classList.add('error');
                hasError = true;
            }

            if (inputs.password.value.trim() === '') {
                errors.password.classList.add('show');
                inputs.password.classList.add('error');
                hasError = true;
            }

            if (!hasError) {
                character.classList.add('success');
                // Simulate Login
                const btn = document.getElementById('loginBtn');
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
                
                setTimeout(() => {
                    alert('Login successful! Redirecting...');
                    window.location.href = "{{ route('home') }}";
                }, 1000);
            }
        });

        // Input reset
        Object.entries(inputs).forEach(([key, input]) => {
            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    this.classList.remove('error');
                    errors[key].classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
