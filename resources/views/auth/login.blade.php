<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Modern Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(120, 219, 255, 0.3) 0%, transparent 50%);
            animation: float 20s infinite linear;
            z-index: -1;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            position: relative;
        }

        .login-box {
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem 2rem;
            border-radius: 25px;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.25),
                inset 0 1px 0 0 rgba(255, 255, 255, 0.2);
            transform: translateY(0);
            transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.4), 
                transparent);
            animation: shine 3s infinite;
        }

        .login-box::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                from 0deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent 30%
            );
            animation: rotate 20s linear infinite;
            z-index: -1;
        }

        .login-box:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 
                0 40px 80px -20px rgba(0, 0, 0, 0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2.2rem;
            box-shadow: 
                0 10px 30px rgba(102, 126, 234, 0.4),
                0 0 0 10px rgba(102, 126, 234, 0.1);
            animation: floatLogo 6s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        .logo::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.3) 50%,
                transparent 70%
            );
            animation: shineLogo 6s infinite;
        }

        .logo i {
            animation: spinSlow 20s linear infinite;
        }

        h2 {
            color: #333;
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: textGlow 3s ease-in-out infinite;
            position: relative;
        }

        .subtitle {
            color: #666;
            font-size: 1rem;
            font-weight: 400;
            position: relative;
            display: inline-block;
        }

        .subtitle::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #667eea, transparent);
            animation: subtitleLine 3s ease-in-out infinite;
        }

        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }

        label {
            font-size: 0.9rem;
            margin-bottom: 10px;
            color: #555;
            display: block;
            font-weight: 600;
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            padding-left: 5px;
        }

        label::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 4px;
            height: 0;
            background: linear-gradient(to bottom, #667eea, #764ba2);
            border-radius: 2px;
            transform: translateY(-50%);
            transition: height 0.3s ease;
        }

        .input-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 20px;
            color: #888;
            font-size: 1.2rem;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 2;
        }

        input {
            width: 100%;
            padding: 18px 20px 18px 55px;
            border-radius: 15px;
            border: 2px solid transparent;
            background: linear-gradient(#f8f9fa, #f8f9fa) padding-box,
                      linear-gradient(135deg, #667eea, #764ba2) border-box;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            font-size: 16px;
            font-family: 'Poppins', sans-serif;
            color: #333;
            box-shadow: 
                0 5px 20px rgba(0, 0, 0, 0.05),
                inset 0 2px 5px rgba(255, 255, 255, 0.8);
        }

        input:focus {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 30px rgba(102, 126, 234, 0.2),
                inset 0 2px 5px rgba(255, 255, 255, 0.8);
            animation: inputPulse 2s infinite;
        }

        input:focus + .input-icon {
            color: #667eea;
            transform: scale(1.3) translateX(5px);
            animation: iconFloat 1s ease-in-out infinite;
        }

        .input-focus-label {
            transform: translateY(-10px);
            color: #667eea;
            font-size: 0.8rem;
            padding-left: 15px;
        }

        .input-focus-label::before {
            height: 100%;
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            z-index: 2;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .password-toggle:hover {
            color: #667eea;
            transform: scale(1.2) rotate(15deg);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        button[type="submit"] {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 700;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            margin-top: 10px;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 10px 30px rgba(102, 126, 234, 0.4),
                0 5px 15px rgba(0, 0, 0, 0.1);
        }

        button[type="submit"]:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 
                0 20px 40px rgba(102, 126, 234, 0.5),
                0 10px 25px rgba(0, 0, 0, 0.15);
            letter-spacing: 2px;
        }

        button[type="submit"]:active {
            transform: translateY(-2px) scale(0.98);
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.3), 
                transparent);
            transition: left 0.7s;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.1) 0%, 
                transparent 50%, 
                rgba(255, 255, 255, 0.1) 100%);
            animation: buttonShine 3s infinite;
        }

        .error {
            color: #ff4757;
            background: linear-gradient(135deg, 
                rgba(255, 71, 87, 0.1), 
                rgba(255, 71, 87, 0.05));
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border-left: 5px solid #ff4757;
            animation: errorPulse 2s ease-in-out infinite;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 71, 87, 0.2);
        }

        .error ul {
            list-style-type: none;
        }

        .error li {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            animation: slideIn 0.5s ease-out forwards;
            opacity: 0;
            transform: translateX(-20px);
        }

        .error li:nth-child(1) { animation-delay: 0.1s; }
        .error li:nth-child(2) { animation-delay: 0.2s; }
        .error li:nth-child(3) { animation-delay: 0.3s; }

        .error li::before {
            content: '⚡';
            margin-right: 12px;
            font-size: 1.1rem;
            animation: spinIcon 2s linear infinite;
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.95rem;
            color: #666;
            position: relative;
        }

        .register-link a {
            color: #667eea;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            padding: 5px 10px;
            border-radius: 8px;
            background: linear-gradient(135deg, 
                rgba(102, 126, 234, 0.1), 
                rgba(118, 75, 162, 0.1));
        }

        .register-link a:hover {
            color: #764ba2;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .register-link a::before,
        .register-link a::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            border: 2px solid #667eea;
            opacity: 0;
            animation: linkOrbit 4s linear infinite;
        }

        .register-link a::before {
            top: -5px;
            left: -5px;
            border-radius: 50% 50% 0 50%;
        }

        .register-link a::after {
            bottom: -5px;
            right: -5px;
            border-radius: 50% 50% 50% 0;
        }

        .register-link a:hover::before,
        .register-link a:hover::after {
            opacity: 1;
        }

        @media (max-width: 480px) {
            .login-box {
                padding: 2rem 1.5rem;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            .logo {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }
        }

        /* ANIMASI KEYFRAMES KEREN */
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(10px, -10px) rotate(90deg); }
            50% { transform: translate(0, -20px) rotate(180deg); }
            75% { transform: translate(-10px, -10px) rotate(270deg); }
        }

        @keyframes shine {
            0% { left: -100%; }
            20%, 100% { left: 100%; }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes floatLogo {
            0%, 100% { 
                transform: translateY(0) rotate(0deg);
                box-shadow: 
                    0 10px 30px rgba(102, 126, 234, 0.4),
                    0 0 0 10px rgba(102, 126, 234, 0.1);
            }
            50% { 
                transform: translateY(-20px) rotate(180deg);
                box-shadow: 
                    0 20px 50px rgba(102, 126, 234, 0.6),
                    0 0 0 15px rgba(102, 126, 234, 0.2);
            }
        }

        @keyframes shineLogo {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes textGlow {
            0%, 100% { 
                filter: drop-shadow(0 0 5px rgba(102, 126, 234, 0.5));
            }
            50% { 
                filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.8));
            }
        }

        @keyframes subtitleLine {
            0%, 100% { width: 0; left: 50%; }
            50% { width: 100%; left: 0; }
        }

        @keyframes inputPulse {
            0%, 100% { 
                box-shadow: 
                    0 15px 30px rgba(102, 126, 234, 0.2),
                    inset 0 2px 5px rgba(255, 255, 255, 0.8);
            }
            50% { 
                box-shadow: 
                    0 15px 30px rgba(102, 126, 234, 0.4),
                    inset 0 2px 5px rgba(255, 255, 255, 0.8),
                    0 0 20px rgba(102, 126, 234, 0.6);
            }
        }

        @keyframes iconFloat {
            0%, 100% { transform: scale(1.3) translateX(5px) translateY(0); }
            50% { transform: scale(1.3) translateX(5px) translateY(-5px); }
        }

        @keyframes buttonShine {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        @keyframes errorPulse {
            0%, 100% { 
                box-shadow: 0 5px 20px rgba(255, 71, 87, 0.1);
                transform: scale(1);
            }
            50% { 
                box-shadow: 0 10px 30px rgba(255, 71, 87, 0.2);
                transform: scale(1.01);
            }
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes spinIcon {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes linkOrbit {
            0% { transform: rotate(0deg); opacity: 0.5; }
            50% { opacity: 1; }
            100% { transform: rotate(360deg); opacity: 0.5; }
        }

        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(30px) scale(0.9);
                filter: blur(10px);
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        .login-box {
            animation: fadeIn 1s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Particle effects */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: particleFloat 4s linear infinite;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <!-- Particles -->
            <div class="particles" id="particles"></div>
            
            <div class="header">
                <div class="logo">
                    <i class="fas fa-bolt"></i>
                </div>
                <h2>Cek Jajanan Lu</h2>
                <p class="subtitle">Sign in to your account to continue</p>
            </div>

            <!-- Menampilkan pesan error jika ada -->
            @if ($errors->any())
                <div class="error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul> 
                </div> 
            @endif

            <form action="{{route('login')}}" method="POST" id="loginForm">
                @csrf <!-- Token CSRF untuk keamanan -->
                <div class="form-group">
                    <label for="email" id="emailLabel">Email Address</label>
                    <div class="input-container">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Enter your email">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password" id="passwordLabel">Password</label>
                    <div class="input-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <button type="submit" id="submitBtn">
                        <span class="btn-text">Sign In</span>
                        <span class="btn-loading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Authenticating...
                        </span>
                    </button>
                </div>
            </form>
            <div class="register-link">
                Don't have an account? <a href="{{ route('register') }}">Create an account</a>
            </div>
        </div>
    </div>

    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                particle.style.animationDuration = `${3 + Math.random() * 3}s`;
                particle.style.background = `rgba(${Math.random() * 255}, ${Math.random() * 255}, 255, 0.6)`;
                particlesContainer.appendChild(particle);
            }
        }

        // Toggle password visibility dengan animasi keren
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Animasi toggle dengan efek 3D
            const icon = this.querySelector('i');
            this.style.transform = 'scale(0.8) rotate(90deg)';
            this.style.transition = 'all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
            
            setTimeout(() => {
                if (type === 'text') {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
                
                this.style.transform = 'scale(1.2) rotate(0deg)';
                
                // Particle effect
                for(let i = 0; i < 5; i++) {
                    createParticle(this.getBoundingClientRect().x + 20, this.getBoundingClientRect().y + 20);
                }
                
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 300);
            }, 150);
        });

        // Create particle effect
        function createParticle(x, y) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.position = 'fixed';
            particle.style.left = `${x}px`;
            particle.style.top = `${y}px`;
            particle.style.width = '8px';
            particle.style.height = '8px';
            particle.style.background = `radial-gradient(circle, #667eea, #764ba2)`;
            particle.style.borderRadius = '50%';
            particle.style.pointerEvents = 'none';
            particle.style.zIndex = '1000';
            particle.style.animation = `particleFloat 1s ease-out forwards`;
            
            document.body.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 1000);
        }

        // Animasi input email
        const emailInput = document.getElementById('email');
        const emailLabel = document.getElementById('emailLabel');
        const emailIcon = document.querySelector('.fa-envelope');
        
        emailInput.addEventListener('focus', function() {
            emailLabel.classList.add('input-focus-label');
            createPulseEffect(this);
        });
        
        emailInput.addEventListener('blur', function() {
            if (!this.value) {
                emailLabel.classList.remove('input-focus-label');
            }
        });
        
        emailInput.addEventListener('input', function() {
            if (this.value) {
                // Create typing effect particles
                if (this.value.length % 5 === 0) {
                    const rect = this.getBoundingClientRect();
                    createParticle(rect.x + rect.width - 50, rect.y + 15);
                }
            }
        });

        // Animasi input password
        const passwordLabel = document.getElementById('passwordLabel');
        const passwordIcon = document.querySelector('.fa-lock');
        
        passwordInput.addEventListener('focus', function() {
            passwordLabel.classList.add('input-focus-label');
            createPulseEffect(this);
        });
        
        passwordInput.addEventListener('blur', function() {
            if (!this.value) {
                passwordLabel.classList.remove('input-focus-label');
            }
        });
        
        passwordInput.addEventListener('input', function() {
            if (this.value) {
                // Create strength meter effect
                const strength = Math.min(this.value.length / 15, 1);
                this.style.background = `linear-gradient(#f8f9fa, #f8f9fa) padding-box,
                                      linear-gradient(135deg, 
                                          #667eea ${strength * 50}%, 
                                          #764ba2 ${strength * 100}%) border-box`;
                
                // Create typing effect
                if (this.value.length % 3 === 0) {
                    const rect = this.getBoundingClientRect();
                    createParticle(rect.x + rect.width - 50, rect.y + 15);
                }
            }
        });

        // Create pulse effect
        function createPulseEffect(element) {
            const pulse = document.createElement('div');
            pulse.style.position = 'absolute';
            pulse.style.borderRadius = '15px';
            pulse.style.background = 'radial-gradient(circle, rgba(102,126,234,0.3), transparent)';
            pulse.style.width = '100%';
            pulse.style.height = '100%';
            pulse.style.top = '0';
            pulse.style.left = '0';
            pulse.style.animation = 'inputPulse 0.5s ease-out forwards';
            pulse.style.pointerEvents = 'none';
            pulse.style.zIndex = '1';
            
            element.parentElement.appendChild(pulse);
            
            setTimeout(() => {
                pulse.remove();
            }, 500);
        }

        // Form submission dengan animasi keren
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                // Shake animation for empty fields
                const inputs = [emailInput, passwordInput];
                inputs.forEach(input => {
                    if (!input.value) {
                        input.style.animation = 'none';
                        setTimeout(() => {
                            input.style.animation = 'subtleBounce 0.5s ease';
                            setTimeout(() => {
                                input.style.animation = '';
                            }, 500);
                        }, 10);
                        
                        // Create error particle
                        createParticle(
                            input.getBoundingClientRect().x + input.offsetWidth / 2,
                            input.getBoundingClientRect().y
                        );
                    }
                });
                
                return false;
            }
            
            // Show loading animation
            btnText.style.display = 'none';
            btnLoading.style.display = 'block';
            submitBtn.disabled = true;
            
            // Create loading particles
            const loadingInterval = setInterval(() => {
                const rect = submitBtn.getBoundingClientRect();
                createParticle(
                    rect.x + Math.random() * rect.width,
                    rect.y + Math.random() * rect.height
                );
            }, 100);
            
            // Simulate API call
            setTimeout(() => {
                clearInterval(loadingInterval);
                
                // Success animation
                submitBtn.style.background = 'linear-gradient(135deg, #2ed573, #1dd1a1)';
                btnLoading.innerHTML = '<i class="fas fa-check"></i> Access Granted!';
                
                // Create success particles
                for(let i = 0; i < 20; i++) {
                    setTimeout(() => {
                        const rect = submitBtn.getBoundingClientRect();
                        createParticle(
                            rect.x + rect.width / 2,
                            rect.y + rect.height / 2
                        );
                    }, i * 50);
                }
                
                // Submit form after animation
                setTimeout(() => {
                    loginForm.submit();
                }, 1500);
            }, 2000);
        });

        // Initialize on load
        window.addEventListener('load', function() {
            createParticles();
            
            // Auto focus with animation
            setTimeout(() => {
                emailInput.focus();
                
                // Create focus animation
                emailInput.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    emailInput.style.transform = '';
                }, 300);
                
                // Create welcome particles
                for(let i = 0; i < 10; i++) {
                    setTimeout(() => {
                        createParticle(
                            Math.random() * window.innerWidth,
                            Math.random() * window.innerHeight
                        );
                    }, i * 100);
                }
            }, 500);
        });

        // Add subtleBounce animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes subtleBounce {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>