<x-layouts.auth title="Home">

@push('styles')
<style>
    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #ff5fa2, #f956a5ff);
        min-height: 100vh;
    }

    .page-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem;
    }

    .content {
        max-width: 1200px;
        width: 100%;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 4rem;
        align-items: center;
    }

    /* LEFT */
    .left {
        color: white;
    }

    .logo {
        width: 90px;
        height: 90px;
        background: white;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
        box-shadow: 0 20px 60px rgba(255,95,162,.4);
    }

    .logo i {
        font-size: 2.8rem;
        background: linear-gradient(135deg, #ff5fa2, #ff9acb);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .title {
        font-size: 3.2rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1rem;
    }

    .subtitle {
        font-size: 1.1rem;
        opacity: .95;
        max-width: 480px;
        line-height: 1.7;
    }

    /* RIGHT */
    .right {
        background: white;
        border-radius: 28px;
        padding: 3rem;
        box-shadow: 0 30px 80px rgba(255,95,162,.35);
    }

    .card {
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        border: 1px solid #ffe0ec;
        margin-bottom: 1.5rem;
        transition: .3s;
    }

    .card:last-child {
        margin-bottom: 0;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 45px rgba(255,95,162,.25);
    }

    .card-icon {
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, #ff5fa2, #ff9acb);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.2rem;
    }

    .card-icon i {
        color: white;
        font-size: 1.8rem;
    }

    .card h3 {
        margin-bottom: .6rem;
        color: #2d3748;
    }

    .card p {
        font-size: .95rem;
        color: #718096;
        margin-bottom: 1.5rem;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .85rem 2.2rem;
        border-radius: 50px;
        background: linear-gradient(135deg, #ff5fa2, #ff9acb);
        color: white;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 10px 30px rgba(255,95,162,.45);
        transition: .3s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(255,95,162,.6);
        color: white;
    }

    /* RESPONSIVE */
    @media(max-width: 900px){
        .content {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .subtitle {
            margin: auto;
        }
    }
</style>
@endpush

<div class="page-wrapper">
    <div class="content">

        <!-- LEFT -->
        <div class="left">
            <div class="logo">
                <i class="fas fa-hospital-alt"></i>
            </div>
            <h1 class="title">Sistem Poliklinik</h1>
            <p class="subtitle">
                Platform manajemen layanan kesehatan modern
                untuk meningkatkan efisiensi dan kenyamanan pasien.
            </p>
        </div>

        <!-- RIGHT -->
        <div class="right">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <h3>Login</h3>
                <p>Masuk untuk mengakses sistem poliklinik</p>
                <a href="{{ route('login') }}" class="btn">
                    Masuk Sekarang
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3>Registrasi</h3>
                <p>Daftar sebagai pasien baru</p>
                <a href="{{ route('register') }}" class="btn">
                    Daftar Gratis
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>
</div>

</x-layouts.auth>
