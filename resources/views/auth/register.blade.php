<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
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

        /* Floating Particles */
        .particle {
            position: fixed;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            pointer-events: none;
            animation: floatParticle 10s linear infinite;
        }

        /* Card with Holographic Effect */
        .card {
            border: none;
            border-radius: 25px;
            box-shadow: 
                0 25px 50px -12px rgba(0,0,0,0.25),
                0 0 100px rgba(102, 126, 234, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            animation: slideIn 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        /* Card Shine Effect */
        .card::before {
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
            pointer-events: none;
        }

        /* Animated Header */
        .card-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            text-align: center;
            padding: 40px 30px;
            border-bottom: none;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to right,
                transparent 20%,
                rgba(255, 255, 255, 0.1) 50%,
                transparent 80%
            );
            animation: shineHeader 6s infinite;
        }

        .card-header h3 {
            margin: 0;
            font-weight: 700;
            font-size: 2rem;
            position: relative;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        /* Animated Icon */
        .header-icon {
            display: inline-block;
            margin-bottom: 15px;
            animation: iconFloat 4s ease-in-out infinite;
        }

        .header-icon i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #fff, rgba(255,255,255,0.8));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-body {
            padding: 40px;
        }

        /* Animated Input Groups */
        .input-group {
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(#f8f9fa, #f8f9fa) padding-box,
                      linear-gradient(135deg, transparent, #4f46e5) border-box;
            border: 2px solid transparent;
        }

        .input-group:focus-within {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 30px rgba(79, 70, 229, 0.2),
                0 5px 15px rgba(0,0,0,0.1);
            border-color: #4f46e5;
            animation: inputPulse 2s infinite;
        }

        .input-group-text {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            color: white;
            padding: 0 20px;
            transition: all 0.3s ease;
        }

        .form-control {
            padding: 15px;
            border: none;
            background: transparent;
            transition: all 0.3s ease;
            font-size: 16px;
            box-shadow: none !important;
        }

        .form-control:focus {
            background: transparent;
        }

        /* Password Strength Animation */
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            margin-top: 5px;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
        }

        .strength-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.6), transparent);
            animation: shine 2s infinite;
        }

        .strength-weak .strength-bar {
            width: 30%;
            background: linear-gradient(90deg, #dc2626, #ef4444);
        }

        .strength-medium .strength-bar {
            width: 60%;
            background: linear-gradient(90deg, #ea580c, #f97316);
        }

        .strength-strong .strength-bar {
            width: 100%;
            background: linear-gradient(90deg, #16a34a, #22c55e);
        }

        /* Terms Checkbox Animation */
        .form-check-input {
            width: 20px;
            height: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-check-input:checked {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-color: #4f46e5;
            transform: scale(1.1);
            box-shadow: 0 0 10px rgba(79, 70, 229, 0.5);
        }

        .form-check-input:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-weight: bold;
            animation: checkMark 0.3s ease;
        }

        /* Animated Button */
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            padding: 18px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 18px;
            letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            position: relative;
            overflow: hidden;
            box-shadow: 
                0 10px 30px rgba(79, 70, 229, 0.4),
                0 5px 15px rgba(0,0,0,0.1);
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 
                0 20px 40px rgba(79, 70, 229, 0.5),
                0 10px 25px rgba(0,0,0,0.15);
            letter-spacing: 2px;
        }

        .btn-primary:active {
            transform: translateY(-2px) scale(0.98);
        }

        .btn-primary::before {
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

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.1) 0%, 
                transparent 50%, 
                rgba(255, 255, 255, 0.1) 100%);
            animation: buttonShine 3s infinite;
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 24px;
            height: 24px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
            margin-right: 10px;
        }

        /* Animated Alert */
        .alert {
            border-radius: 15px;
            border: none;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            animation: slideDown 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
            position: relative;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        .alert-success::before {
            background: linear-gradient(to bottom, #16a34a, #22c55e);
        }

        .alert-danger::before {
            background: linear-gradient(to bottom, #dc2626, #ef4444);
        }

        /* Divider Animation */
        .divider {
            position: relative;
            margin: 30px 0;
            text-align: center;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #dee2e6, transparent);
            animation: lineExpand 2s ease-in-out infinite;
        }

        .divider span {
            background: white;
            padding: 0 20px;
            position: relative;
            z-index: 1;
            color: #6c757d;
            font-weight: 600;
        }

        /* Modal Animations */
        .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            animation: modalSlideIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
        }

        /* Keyframe Animations */
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(10px, -10px) rotate(90deg); }
            50% { transform: translate(0, -20px) rotate(180deg); }
            75% { transform: translate(-10px, -10px) rotate(270deg); }
        }

        @keyframes floatParticle {
            0% {
                transform: translateY(100vh) rotate(0deg);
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

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.9);
                filter: blur(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        @keyframes shine {
            0% { left: -100%; }
            20%, 100% { left: 100%; }
        }

        @keyframes shineHeader {
            0% { transform: translateX(-100%) rotate(25deg); }
            100% { transform: translateX(100%) rotate(25deg); }
        }

        @keyframes iconFloat {
            0%, 100% {
                transform: translateY(0) scale(1);
                filter: drop-shadow(0 5px 15px rgba(255,255,255,0.3));
            }
            50% {
                transform: translateY(-10px) scale(1.1);
                filter: drop-shadow(0 10px 25px rgba(255,255,255,0.5));
            }
        }

        @keyframes inputPulse {
            0%, 100% {
                box-shadow: 
                    0 15px 30px rgba(79, 70, 229, 0.2),
                    0 5px 15px rgba(0,0,0,0.1);
            }
            50% {
                box-shadow: 
                    0 15px 30px rgba(79, 70, 229, 0.4),
                    0 5px 15px rgba(0,0,0,0.1),
                    0 0 20px rgba(79, 70, 229, 0.6);
            }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes checkMark {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }

        @keyframes buttonShine {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes lineExpand {
            0%, 100% { width: 0; left: 50%; }
            50% { width: 100%; left: 0; }
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes successConfetti {
            0% {
                transform: translateY(-100px) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card {
                margin: 20px;
            }
            
            .card-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Particles -->
    <div id="particles"></div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <div class="header-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3>Create Account</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4 text-center" style="animation: fadeIn 1s ease-out 0.2s both;">
                            🚀 Buat akun baru untuk mulai menggunakan layanan kami
                        </p>
                        
                        <div id="message" class="alert d-none"></div>
                        
                        <form id="registerForm">
                            @csrf
                            
                            <!-- Name Input -->
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <label for="name" class="form-label fw-bold" style="color: #333;">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control" 
                                               id="name" 
                                               name="name"
                                               placeholder="Enter your full name"
                                               required
                                               value="{{ old('name') }}">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Email Input -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold" style="color: #333;">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email"
                                           placeholder="Enter your email"
                                           required
                                           value="{{ old('email') }}">
                                </div>
                                <div id="emailStatus" class="email-status mt-2"></div>
                                <small class="text-muted">✨ Kami tidak akan membagikan email Anda kepada siapa pun</small>
                            </div>
                            
                            <!-- Password Inputs -->
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="password" class="form-label fw-bold" style="color: #333;">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control" 
                                               id="password" 
                                               name="password"
                                               placeholder="Enter password"
                                               required
                                               minlength="8">
                                        <button type="button" class="input-group-text toggle-password" style="cursor: pointer;">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="passwordStrength" class="password-strength mt-3">
                                        <div class="strength-bar"></div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label for="password_confirmation" class="form-label fw-bold" style="color: #333;">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control" 
                                               id="password_confirmation" 
                                               name="password_confirmation"
                                               placeholder="Confirm password"
                                               required
                                               minlength="8">
                                        <button type="button" class="input-group-text toggle-password" style="cursor: pointer;">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="passwordMatch" class="password-strength mt-3"></div>
                                </div>
                            </div>
                            
                            <!-- Terms Checkbox -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                    <label class="form-check-label" for="terms">
                                        ✅ Saya menyetujui <a href="#" class="text-decoration-none fw-bold" data-bs-toggle="modal" data-bs-target="#termsModal" style="color: #4f46e5;">Syarat dan Ketentuan</a> serta <a href="#" class="text-decoration-none fw-bold" data-bs-toggle="modal" data-bs-target="#privacyModal" style="color: #4f46e5;">Kebijakan Privasi</a>
                                    </label>
                                    <div class="invalid-feedback" id="termsError">
                                        Anda harus menyetujui syarat dan ketentuan
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary w-100 mb-4" id="submitBtn" style="height: 55px;">
                                <span id="btnText">🚀 Create Account</span>
                                <span id="btnLoading" style="display: none;">
                                    <span class="loading"></span>Creating Account...
                                </span>
                            </button>
                            
                            <!-- Divider -->
                            <div class="divider">
                                <span>Sudah punya akun?</span>
                            </div>
                            
                            <!-- Login Link -->
                            <div class="text-center">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100" style="padding: 12px; border-radius: 12px; border-width: 2px;">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In to Account
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">📜 Syarat dan Ketentuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="accordion" id="termsAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    Ketentuan Umum
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    Dengan mendaftar dan menggunakan akun ini, Anda menyetujui semua syarat dan ketentuan yang berlaku.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    Penggunaan Akun
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    Anda bertanggung jawab penuh atas keamanan akun dan password Anda.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Privasi Data
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#termsAccordion">
                                <div class="accordion-body">
                                    Data pribadi Anda akan dilindungi sesuai dengan kebijakan privasi kami.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyModalLabel">🔒 Kebijakan Privasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Kami mengumpulkan data yang Anda berikan saat mendaftar dan menggunakan layanan kami.</p>
                    <p>Data Anda digunakan untuk memberikan layanan, mengelola akun, dan meningkatkan pengalaman pengguna.</p>
                    <p>Kami menerapkan langkah-langkah keamanan yang wajar untuk melindungi data pribadi Anda.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.width = `${Math.random() * 10 + 5}px`;
                particle.style.height = particle.style.width;
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                particle.style.animationDuration = `${5 + Math.random() * 10}s`;
                particle.style.background = `radial-gradient(circle, 
                    rgba(${Math.floor(Math.random() * 100 + 155)}, 
                         ${Math.floor(Math.random() * 100 + 155)}, 
                         255, 0.6), 
                    transparent)`;
                particlesContainer.appendChild(particle);
            }
        }

        // Create success confetti
        function createConfetti() {
            const colors = ['#4f46e5', '#7c3aed', '#8b5cf6', '#a78bfa', '#c4b5fd'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.style.position = 'fixed';
                confetti.style.width = '10px';
                confetti.style.height = '10px';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
                confetti.style.left = `${Math.random() * 100}%`;
                confetti.style.top = '-20px';
                confetti.style.zIndex = '9999';
                confetti.style.opacity = '0.8';
                confetti.style.animation = `successConfetti ${2 + Math.random() * 3}s ease-out forwards`;
                confetti.style.animationDelay = `${Math.random() * 1}s`;
                
                document.body.appendChild(confetti);
                
                setTimeout(() => {
                    confetti.remove();
                }, 4000);
            }
        }

        // Initialize particles
        createParticles();

        // Toggle password visibility with animation
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input');
                const icon = this.querySelector('i');
                
                // Animate button
                this.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
        
        // Password strength indicator with animation
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strengthElement = document.getElementById('passwordStrength');
            
            // Remove all classes
            strengthElement.classList.remove('strength-weak', 'strength-medium', 'strength-strong');
            
            if (password.length === 0) {
                strengthElement.style.opacity = '0';
                return;
            }
            
            strengthElement.style.opacity = '1';
            strengthElement.style.transition = 'opacity 0.3s ease';
            
            let strength = 0;
            let strengthClass = '';
            
            if (password.length >= 8) strength++;
            if (password.length >= 12) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            if (strength <= 2) {
                strengthClass = 'strength-weak';
            } else if (strength <= 4) {
                strengthClass = 'strength-medium';
            } else {
                strengthClass = 'strength-strong';
            }
            
            // Add class with animation
            strengthElement.classList.add(strengthClass);
            
            // Add shake animation for weak passwords
            if (strengthClass === 'strength-weak') {
                this.style.animation = 'none';
                setTimeout(() => {
                    this.style.animation = 'inputPulse 0.5s ease';
                }, 10);
            }
            
            // Check password match
            checkPasswordMatch();
        });
        
        // Password confirmation check with animation
        document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);
        
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchElement = document.getElementById('passwordMatch');
            
            matchElement.innerHTML = '';
            
            if (confirmPassword.length === 0) {
                return;
            }
            
            const icon = document.createElement('i');
            const text = document.createElement('span');
            
            if (password === confirmPassword) {
                icon.className = 'fas fa-check-circle me-2';
                icon.style.color = '#16a34a';
                text.textContent = 'Password cocok ✓';
                text.style.color = '#16a34a';
                text.style.fontWeight = 'bold';
                
                // Add success animation
                matchElement.style.animation = 'none';
                setTimeout(() => {
                    matchElement.style.animation = 'slideDown 0.5s ease';
                }, 10);
            } else {
                icon.className = 'fas fa-times-circle me-2';
                icon.style.color = '#dc2626';
                text.textContent = 'Password tidak cocok';
                text.style.color = '#dc2626';
                text.style.fontWeight = 'bold';
                
                // Add shake animation
                document.getElementById('password_confirmation').style.animation = 'none';
                setTimeout(() => {
                    document.getElementById('password_confirmation').style.animation = 'inputPulse 0.5s ease';
                }, 10);
            }
            
            matchElement.appendChild(icon);
            matchElement.appendChild(text);
        }
        
        // Email availability check with animation
        let emailCheckTimeout;
        document.getElementById('email').addEventListener('input', function(e) {
            const email = e.target.value;
            const emailStatus = document.getElementById('emailStatus');
            
            // Clear previous timeout
            clearTimeout(emailCheckTimeout);
            
            // Validate email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                emailStatus.innerHTML = '';
                return;
            }
            
            // Show checking animation
            emailStatus.innerHTML = `
                <div class="d-flex align-items-center">
                    <div class="loading" style="width: 16px; height: 16px; margin-right: 8px;"></div>
                    <span>Memeriksa ketersediaan email...</span>
                </div>
            `;
            emailStatus.style.color = '#6c757d';
            
            // Debounce the API call
            emailCheckTimeout = setTimeout(() => {
                fetch('{{ route("register") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    const icon = document.createElement('i');
                    const text = document.createElement('span');
                    
                    if (data.available) {
                        icon.className = 'fas fa-check-circle me-2';
                        icon.style.color = '#16a34a';
                        text.textContent = '✓ Email tersedia';
                        text.style.color = '#16a34a';
                        text.style.fontWeight = 'bold';
                        
                        // Add success animation
                        emailInput.style.borderColor = '#16a34a';
                        emailInput.style.animation = 'none';
                        setTimeout(() => {
                            emailInput.style.animation = 'inputPulse 1s ease';
                        }, 10);
                    } else {
                        icon.className = 'fas fa-times-circle me-2';
                        icon.style.color = '#dc2626';
                        text.textContent = 'Email sudah terdaftar';
                        text.style.color = '#dc2626';
                        text.style.fontWeight = 'bold';
                        
                        // Add error animation
                        emailInput.style.borderColor = '#dc2626';
                        emailInput.style.animation = 'none';
                        setTimeout(() => {
                            emailInput.style.animation = 'inputPulse 0.5s ease';
                        }, 10);
                    }
                    
                    emailStatus.innerHTML = '';
                    emailStatus.appendChild(icon);
                    emailStatus.appendChild(text);
                })
                .catch(error => {
                    console.error('Error checking email:', error);
                    emailStatus.innerHTML = '';
                });
            }, 500);
        });
        
        // Form submission with cool animations
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;
            const terms = document.getElementById('terms').checked;
            const messageElement = document.getElementById('message');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');
            const emailInput = document.getElementById('email');
            
            // Reset message
            messageElement.classList.add('d-none');
            messageElement.classList.remove('alert-success', 'alert-danger');
            
            // Validate with animations
            let hasError = false;
            
            if (!name.trim()) {
                animateError(document.getElementById('name'), 'Nama lengkap wajib diisi');
                hasError = true;
            }
            
            if (!email) {
                animateError(emailInput, 'Email wajib diisi');
                hasError = true;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                animateError(emailInput, 'Format email tidak valid');
                hasError = true;
            }
            
            if (password.length < 8) {
                animateError(document.getElementById('password'), 'Password minimal 8 karakter');
                hasError = true;
            }
            
            if (password !== passwordConfirmation) {
                animateError(document.getElementById('password_confirmation'), 'Password tidak cocok');
                hasError = true;
            }
            
            if (!terms) {
                const termsCheckbox = document.getElementById('terms');
                termsCheckbox.parentElement.style.animation = 'none';
                setTimeout(() => {
                    termsCheckbox.parentElement.style.animation = 'inputPulse 0.5s ease';
                }, 10);
                hasError = true;
            }
            
            if (hasError) return;
            
            // Show loading animation
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'block';
            
            // Add loading animation to button
            submitBtn.style.background = 'linear-gradient(135deg, #7c3aed, #a78bfa)';
            
            // Create particles effect
            const loadingInterval = setInterval(() => {
                createParticleEffect(submitBtn);
            }, 100);
            
            try {
                const response = await fetch('{{ route("register") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        password: password,
                        password_confirmation: passwordConfirmation,
                        terms: terms
                    })
                });
                
                const data = await response.json();
                
                clearInterval(loadingInterval);
                
                if (data.success) {
                    // Success animation
                    submitBtn.style.background = 'linear-gradient(135deg, #16a34a, #22c55e)';
                    btnLoading.innerHTML = '<i class="fas fa-check me-2"></i>Account Created Successfully!';
                    
                    // Create confetti effect
                    createConfetti();
                    
                    // Show success message
                    showMessage('success', data.message + ' 🎉 Redirecting...');
                    
                    // Clear form with animation
                    setTimeout(() => {
                        document.getElementById('registerForm').reset();
                        document.getElementById('passwordStrength').classList.remove('strength-weak', 'strength-medium', 'strength-strong');
                        document.getElementById('passwordMatch').innerHTML = '';
                        document.getElementById('emailStatus').innerHTML = '';
                        
                        // Reset button
                        setTimeout(() => {
                            submitBtn.disabled = false;
                            btnText.style.display = 'block';
                            btnLoading.style.display = 'none';
                            submitBtn.style.background = 'linear-gradient(135deg, #4f46e5, #7c3aed)';
                        }, 500);
                    }, 500);
                    
                    // Redirect to login after 3 seconds
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 3000);
                    }
                } else {
                    // Error animation
                    submitBtn.style.animation = 'none';
                    setTimeout(() => {
                        submitBtn.style.animation = 'inputPulse 0.5s ease';
                    }, 10);
                    
                    showMessage('error', data.message || 'Gagal membuat akun. ❌');
                    submitBtn.disabled = false;
                    btnText.style.display = 'block';
                    btnLoading.style.display = 'none';
                    submitBtn.style.background = 'linear-gradient(135deg, #4f46e5, #7c3aed)';
                }
            } catch (error) {
                clearInterval(loadingInterval);
                console.error('Error:', error);
                showMessage('error', 'Connection error. Please try again later. 🌐');
                submitBtn.disabled = false;
                btnText.style.display = 'block';
                btnLoading.style.display = 'none';
                submitBtn.style.background = 'linear-gradient(135deg, #4f46e5, #7c3aed)';
            }
        });
        
        // Animate error on input
        function animateError(input, message) {
            input.style.borderColor = '#dc2626';
            input.style.animation = 'none';
            setTimeout(() => {
                input.style.animation = 'inputPulse 0.5s ease';
            }, 10);
            
            showMessage('error', message);
        }
        
        // Create particle effect for loading
        function createParticleEffect(element) {
            const rect = element.getBoundingClientRect();
            const particle = document.createElement('div');
            
            particle.style.position = 'fixed';
            particle.style.width = '4px';
            particle.style.height = '4px';
            particle.style.background = 'radial-gradient(circle, #4f46e5, #7c3aed)';
            particle.style.borderRadius = '50%';
            particle.style.left = `${rect.x + Math.random() * rect.width}px`;
            particle.style.top = `${rect.y + rect.height}px`;
            particle.style.zIndex = '9998';
            particle.style.opacity = '0.8';
            particle.style.animation = `successConfetti ${1 + Math.random()}s ease-out forwards`;
            
            document.body.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 2000);
        }
        
        function showMessage(type, text) {
            const messageElement = document.getElementById('message');
            const icon = type === 'success' ? '🎉' : '⚠️';
            
            messageElement.innerHTML = `
                <div class="d-flex align-items-center">
                    <span style="font-size: 1.5rem; margin-right: 10px;">${icon}</span>
                    <span>${text}</span>
                </div>
            `;
            messageElement.className = `alert alert-${type === 'success' ? 'success' : 'danger'}`;
            messageElement.classList.remove('d-none');
            
            // Auto-hide success messages after 5 seconds
            if (type === 'success') {
                setTimeout(() => {
                    messageElement.classList.add('d-none');
                }, 5000);
            }
        }
        
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effect to all inputs
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('mouseenter', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('mouseleave', function() {
                    if (document.activeElement !== this) {
                        this.parentElement.style.transform = 'translateY(0)';
                    }
                });
            });
            
            // Auto focus on name input with animation
            setTimeout(() => {
                const nameInput = document.getElementById('name');
                nameInput.focus();
                nameInput.parentElement.style.animation = 'none';
                setTimeout(() => {
                    nameInput.parentElement.style.animation = 'inputPulse 1.5s ease';
                }, 100);
            }, 1000);
        });
    </script>
</body>
</html>