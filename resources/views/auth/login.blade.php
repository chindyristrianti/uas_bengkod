<x-layouts.auth title="Login">
    @push('styles')
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                background: linear-gradient(135deg, #f956a5ff 0%, #f956a5ff 100%);
                min-height: 100vh;
                font-family: 'Inter', sans-serif;
                padding: 2rem;
                overflow-x: hidden;
            }

            .login-container {
                max-width: 1100px;
                margin: auto;
                min-height: calc(100vh - 4rem);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .login-box {
                background: #fff;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,.2);
                display: grid;
                grid-template-columns: 1fr 1fr;
                width: 100%;
                overflow: hidden;
                animation: fadeUp .6s ease;
            }

            @keyframes fadeUp {
                from {opacity:0; transform:translateY(30px)}
                to {opacity:1; transform:none}
            }

            /* LEFT PANEL (SAMA SEPERTI REGISTER) */
            .login-info {
                background: linear-gradient(135deg, #f956a5ff 0%, #f956a5ff 100%);
                color: #fff;
                padding: 3rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
            }

            .info-icon {
                width: 120px;
                height: 120px;
                background: rgba(255,255,255,.2);
                border-radius: 30px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3.5rem;
                margin-bottom: 2rem;
            }

            .info-title {
                font-size: 2rem;
                font-weight: 800;
                margin-bottom: 1rem;
            }

            .info-subtitle {
                font-size: 1rem;
                opacity: .95;
                line-height: 1.6;
            }

            /* RIGHT FORM */
            .login-form-side {
                padding: 2.5rem;
            }

            .login-header {
                text-align: center;
                margin-bottom: 2rem;
            }

            .login-icon {
                width: 70px;
                height: 70px;
                background: linear-gradient(135deg, #f956a5ff 0%, #f956a5ff 100%);
                color: #fff;
                border-radius: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                margin: auto auto 1rem;
            }

            .login-header h1 {
                font-size: 1.6rem;
                font-weight: 800;
                color: #2d3748;
            }

            .login-header p {
                color: #718096;
                font-size: .9rem;
            }

            .form-group {
                margin-bottom: 1.3rem;
            }

            .form-label {
                font-weight: 600;
                font-size: .9rem;
                margin-bottom: .5rem;
                display: block;
            }

            .input-group {
                position: relative;
            }

            .input-icon {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                color: #a0aec0;
            }

            .form-control {
                width: 100%;
                padding: .9rem 1rem .9rem 2.8rem;
                border-radius: 12px;
                border: 2px solid #e2e8f0;
                transition: .3s;
            }

            .form-control:focus {
                outline: none;
                border-color: #f956a5ff;
            }

            .btn-submit {
                width: 100%;
                background: linear-gradient(135deg, #f956a5ff 0%, #f956a5ff 100%);
                border: none;
                color: #fff;
                padding: .9rem;
                border-radius: 12px;
                font-weight: 700;
                cursor: pointer;
                margin-top: .5rem;
            }

            .divider {
                display: flex;
                align-items: center;
                margin: 1.5rem 0;
            }

            .divider::before,
            .divider::after {
                content: '';
                flex: 1;
                height: 1px;
                background: #e2e8f0;
            }

            .divider span {
                padding: 0 1rem;
                color: #a0aec0;
                font-size: .85rem;
            }

            .register-section {
                background: #f7fafc;
                padding: 1.3rem;
                border-radius: 12px;
                text-align: center;
            }

            .btn-register {
                border: 2px solid #f956a5ff;
                color: #f956a5ff;
                padding: .7rem 2rem;
                border-radius: 10px;
                display: inline-flex;
                gap: .5rem;
                text-decoration: none;
                font-weight: 600;
            }

            .btn-register:hover {
                background: #f956a5ff;
                color: #fff;
            }

            @media(max-width:992px){
                .login-box{grid-template-columns:1fr}
                .login-info{display:none}
            }
        </style>
    @endpush

    <div class="login-container">
        <div class="login-box">

            <!-- LEFT SIDE (SIMPLE) -->
            <div class="login-info">
                <div class="info-icon">
                    <i class="fas fa-user-lock"></i>
                </div>
                <h2 class="info-title">Selamat Datang Kembali</h2>
                <p class="info-subtitle">
                    Silakan login untuk mengakses layanan Sistem Poliklinik
                </p>
            </div>

            <!-- RIGHT FORM -->
            <div class="login-form-side">
                <div class="login-header">
                    <div class="login-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <h1>Welcome Back!</h1>
                    <p>Login ke Sistem Poliklinik</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" required>
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" required>
                            <i class="fas fa-lock input-icon"></i>
                        </div>
                    </div>

                    <button class="btn-submit">
                        <i class="fas fa-sign-in-alt"></i> Login Sekarang
                    </button>
                </form>

                <div class="divider"><span>ATAU</span></div>

                <div class="register-section">
                    <p>Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="btn-register">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-layouts.auth>
