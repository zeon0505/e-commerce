<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - STYLE Fashion</title>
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

        .register-container {
            width: 100%;
            max-width: 1400px;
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
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-left {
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

        .register-left h1 {
            font-size: 2.8rem;
            color: #333;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .register-left p {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 50px;
            line-height: 1.6;
            max-width: 300px;
        }

        /* Enhanced cartoon character container */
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
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-20px) scale(1.05);
            }
        }

        /* Character Head */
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

        /* Character Eyes */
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

        .char-eye-left {
            left: 35px;
        }

        .char-eye-right {
            right: 35px;
        }

        .char-pupil {
            width: 15px;
            height: 18px;
            background: #333;
            border-radius: 50%;
            animation: eyeMove 3s ease-in-out infinite;
        }

        @keyframes eyeMove {
            0%, 100% {
                transform: translateX(0);
            }
            50% {
                transform: translateX(3px);
            }
        }

        /* Character Blush */
        .char-blush {
            position: absolute;
            width: 20px;
            height: 15px;
            background: rgba(255, 120, 120, 0.5);
            border-radius: 50%;
            top: 75px;
            animation: blushPulse 2s ease-in-out infinite;
        }

        @keyframes blushPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.5;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }
        }

        .char-blush-left {
            left: 20px;
        }

        .char-blush-right {
            right: 20px;
        }

        /* Character Mouth */
        .char-mouth {
            position: absolute;
            width: 40px;
            height: 20px;
            border: 2px solid #333;
            border-top: none;
            border-radius: 0 0 40px 40px;
            bottom: 25px;
            left: 40px;
            animation: mouthSmile 3s ease-in-out infinite;
        }

        @keyframes mouthSmile {
            0%, 100% {
                transform: scaleY(1);
            }
            50% {
                transform: scaleY(1.2);
            }
        }

        /* Character Body */
        .char-body {
            position: absolute;
            width: 100px;
            height: 80px;
            background: linear-gradient(135deg, #d4a574 0%, #c89968 100%);
            border-radius: 30px 30px 50px 50px;
            bottom: 20px;
            left: 90px;
            box-shadow: 0 10px 25px rgba(212, 165, 116, 0.2);
        }

        /* Character Arms */
        .char-arm {
            position: absolute;
            width: 30px;
            height: 60px;
            background: #f5dcc8;
            border-radius: 20px;
            bottom: 50px;
        }

        .char-arm-left {
            left: 70px;
            animation: armWave 2s ease-in-out infinite;
        }

        .char-arm-right {
            right: 70px;
            animation: armWaveRight 2s ease-in-out infinite;
        }

        @keyframes armWave {
            0%, 100% {
                transform: rotate(0deg);
            }
            50% {
                transform: rotate(-20deg);
            }
        }

        @keyframes armWaveRight {
            0%, 100% {
                transform: rotate(0deg);
            }
            50% {
                transform: rotate(20deg);
            }
        }

        /* Success animation for character */
        .character.success {
            animation: characterDance 0.6s ease-out !important;
        }

        @keyframes characterDance {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            25% {
                transform: translateY(-25px) rotate(-5deg);
            }
            50% {
                transform: translateY(-30px) rotate(0deg);
            }
            75% {
                transform: translateY(-25px) rotate(5deg);
            }
            100% {
                transform: translateY(0) rotate(0deg);
            }
        }

        .register-right {
            background: white;
            padding: 60px 55px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            max-height: 90vh;
            overflow-y: auto;
        }

        .register-right::-webkit-scrollbar {
            width: 8px;
        }

        .register-right::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .register-right::-webkit-scrollbar-thumb {
            background: #d4a574;
            border-radius: 4px;
        }

        .register-right h2 {
            font-size: 2.3rem;
            color: #333;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .register-right > p {
            color: #999;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 20px;
            animation: slideInRight 0.6s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(n+3) {
            animation-delay: calc(0.1s * (var(--index, 1) - 2));
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e8d4c0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafaf8;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #d4a574;
            background: white;
            box-shadow: 0 0 0 4px rgba(212, 165, 116, 0.1);
            transform: translateY(-2px);
        }

        .form-group input.error,
        .form-group select.error {
            border-color: #ff6b6b;
            background-color: rgba(255, 107, 107, 0.05);
            animation: inputShake 0.5s ease-in-out;
        }

        @keyframes inputShake {
            0%, 100% {
                transform: translateX(0);
            }
            25% {
                transform: translateX(-8px);
            }
            75% {
                transform: translateX(8px);
            }
        }

        .error-message {
            color: #ff6b6b;
            font-size: 0.75rem;
            margin-top: 6px;
            display: none;
            animation: slideDown 0.3s ease-out;
            font-weight: 600;
        }

        .error-message.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            font-size: 0.95rem;
            margin-bottom: 18px;
        }

        .checkbox-wrapper input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #d4a574;
        }

        .checkbox-wrapper label {
            margin: 0;
            font-weight: normal;
            cursor: pointer;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #d4a574 0%, #b8885a 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            margin-bottom: 15px;
            box-shadow: 0 5px 20px rgba(212, 165, 116, 0.3);
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(212, 165, 116, 0.4);
        }

        .btn-register:active {
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            color: #999;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #d4a574;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: #b8885a;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            .navbar-links {
                gap: 15px;
            }

            .register-container {
                grid-template-columns: 1fr;
                margin-top: 80px;
            }

            .register-left {
                padding: 40px 20px;
            }

            .register-right {
                padding: 40px 20px;
                max-height: none;
            }

            .character-container {
                width: 200px;
                height: 250px;
            }

            .char-head {
                width: 90px;
                height: 100px;
                left: 55px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">STYLE</div>
        <ul class="navbar-links">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="#product">Product</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}" style="color: #d4a574;">Register</a></li>
        </ul>
    </div>

    <div class="register-container">
        <!-- Left Side with Character -->
        <div class="register-left">
            <h1>Join Our Community</h1>
            <p>Create your account and start shopping today</p>

            <div class="character-container">
                <div class="character" id="character">
                    <div class="char-head">
                        <div class="char-eye char-eye-left">
                            <div class="char-pupil"></div>
                        </div>
                        <div class="char-eye char-eye-right">
                            <div class="char-pupil"></div>
                        </div>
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
        <div class="register-right">
            <h2>Sign Up</h2>
            <p>Create your account to get started</p>

            <form id="registerForm">
                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" id="firstname" placeholder="John" required>
                    <div class="error-message" id="firstnameError"><i class="fas fa-exclamation-circle"></i> First name is required</div>
                </div>

                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" id="lastname" placeholder="Doe" required>
                    <div class="error-message" id="lastnameError"><i class="fas fa-exclamation-circle"></i> Last name is required</div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" placeholder="your@email.com" required>
                    <div class="error-message" id="emailError"><i class="fas fa-exclamation-circle"></i> Invalid email address</div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" placeholder="+62 8xx xxxx xxxx" required>
                    <div class="error-message" id="phoneError"><i class="fas fa-exclamation-circle"></i> Invalid phone number</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="••••••••" required>
                    <div class="error-message" id="passwordError"><i class="fas fa-exclamation-circle"></i> Password must be at least 6 characters</div>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" placeholder="••••••••" required>
                    <div class="error-message" id="confirmError"><i class="fas fa-exclamation-circle"></i> Passwords do not match</div>
                </div>

                <div class="form-group">
                    <label for="country">Country</label>
                    <select id="country" required>
                        <option value="">Select your country</option>
                        <option value="id">Indonesia</option>
                        <option value="my">Malaysia</option>
                        <option value="sg">Singapore</option>
                        <option value="th">Thailand</option>
                        <option value="ph">Philippines</option>
                        <option value="us">United States</option>
                        <option value="uk">United Kingdom</option>
                    </select>
                    <div class="error-message" id="countryError"><i class="fas fa-exclamation-circle"></i> Please select your country</div>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">I agree with Terms & Conditions</label>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" id="newsletter">
                    <label for="newsletter">Subscribe to our newsletter</label>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="login-link">
                Already have an account? <a href="{{ route('login') }}">Login Here</a>
            </div>
        </div>
    </div>

    <script>
        const registerForm = document.getElementById('registerForm');
        const character = document.getElementById('character');
        const inputs = {
            firstname: document.getElementById('firstname'),
            lastname: document.getElementById('lastname'),
            email: document.getElementById('email'),
            phone: document.getElementById('phone'),
            password: document.getElementById('password'),
            confirmPassword: document.getElementById('confirmPassword'),
            country: document.getElementById('country')
        };

        const errors = {
            firstname: document.getElementById('firstnameError'),
            lastname: document.getElementById('lastnameError'),
            email: document.getElementById('emailError'),
            phone: document.getElementById('phoneError'),
            password: document.getElementById('passwordError'),
            confirmPassword: document.getElementById('confirmError'),
            country: document.getElementById('countryError')
        };

        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();

            let hasError = false;

            // Reset all errors
            Object.values(errors).forEach(error => error.classList.remove('show'));
            Object.values(inputs).forEach(input => input.classList.remove('error'));
            character.classList.remove('success');

            // Validation
            if (inputs.firstname.value.trim() === '') {
                errors.firstname.classList.add('show');
                inputs.firstname.classList.add('error');
                hasError = true;
            }

            if (inputs.lastname.value.trim() === '') {
                errors.lastname.classList.add('show');
                inputs.lastname.classList.add('error');
                hasError = true;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(inputs.email.value)) {
                errors.email.classList.add('show');
                inputs.email.classList.add('error');
                hasError = true;
            }

            const phoneRegex = /^(\+\d{1,3})?[\s.-]?\d{7,}$/;
            if (!phoneRegex.test(inputs.phone.value.replace(/\s/g, ''))) {
                errors.phone.classList.add('show');
                inputs.phone.classList.add('error');
                hasError = true;
            }

            if (inputs.password.value.length < 6) {
                errors.password.classList.add('show');
                inputs.password.classList.add('error');
                hasError = true;
            }

            if (inputs.password.value !== inputs.confirmPassword.value) {
                errors.confirmPassword.classList.add('show');
                inputs.confirmPassword.classList.add('error');
                hasError = true;
            }

            if (inputs.country.value === '') {
                errors.country.classList.add('show');
                inputs.country.classList.add('error');
                hasError = true;
            }

            if (!document.getElementById('terms').checked) {
                alert('Please accept the Terms & Conditions');
                hasError = true;
            }

            if (!hasError) {
                character.classList.add('success');
                setTimeout(() => {
                    alert('Registration successful! Welcome to STYLE Fashion!');
                }, 600);
            }
        });

        // Clear errors on input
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
