@extends('layouts.app')

@section('title','Dashboard Utama')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Dashboard</li>
</ol>
@endsection

@section('content')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --info-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
        min-height: 100vh;
    }

    /* Glassmorphism Card */
    .glass-card {
        backdrop-filter: blur(20px);
        background: rgba(255, 255, 255, 0.75);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 
            0 15px 35px rgba(50, 50, 93, 0.1),
            0 5px 15px rgba(0, 0, 0, 0.07);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        overflow: hidden;
    }

    .glass-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
        border-radius: 20px 20px 0 0;
    }

    .glass-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 
            0 25px 50px rgba(50, 50, 93, 0.15),
            0 15px 25px rgba(0, 0, 0, 0.1);
        background: rgba(255, 255, 255, 0.85);
    }

    /* Gradient Background for Specific Cards */
    .glass-card.jajanan::before { background: var(--success-gradient); }
    .glass-card.pengeluaran::before { background: var(--warning-gradient); }
    .glass-card.orang::before { background: var(--secondary-gradient); }

    /* Icon Circle */
    .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        color: white;
        margin-bottom: 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        transition: transform 0.3s ease;
    }

    .glass-card:hover .icon-circle {
        transform: scale(1.1) rotate(5deg);
    }

    .icon-circle.jajanan { background: var(--success-gradient); }
    .icon-circle.pengeluaran { background: var(--warning-gradient); }
    .icon-circle.orang { background: var(--secondary-gradient); }

    /* Stats Number */
    .stats-number {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2c3e50, #4ca1af);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
        line-height: 1;
    }

    /* Link Styling */
    .modern-link {
        display: inline-flex;
        align-items: center;
        padding: 12px 24px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        color: #2c3e50;
        margin-top: 20px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .modern-link:hover {
        background: white;
        border-color: #667eea;
        color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.2);
    }

    .modern-link i {
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .modern-link:hover i {
        transform: translateX(5px);
    }

    /* Welcome Section */
    .welcome-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 40px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(30deg);
    }

    .welcome-section h2 {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        position: relative;
    }

    .welcome-section p {
        font-size: 1.1rem;
        opacity: 0.9;
        position: relative;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .glass-card {
            padding: 20px;
        }
        
        .stats-number {
            font-size: 2.5rem;
        }
        
        .welcome-section {
            padding: 30px 20px;
        }
        
        .welcome-section h2 {
            font-size: 2rem;
        }
    }
</style>

<div class="container-fluid py-4">

    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>👋 Selamat Datang!</h2>
                <p>Anda telah berhasil login ke dashboard monitoring pengeluaran dan jajanan.</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-none d-md-block">
                    <i class="fas fa-chart-line fa-4x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mt-4">

        <!-- Jajanan Card -->
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="glass-card jajanan h-100">
                <div class="icon-circle jajanan">
                    <i class="fas fa-cookie-bite"></i>
                </div>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <p class="text-muted mb-2 fw-semibold text-uppercase small">Total Jajanan</p>
                        <div class="stats-number">{{ $totalJajanan }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                            <i class="fas fa-store me-1"></i> Menu
                        </span>
                    </div>
                </div>
                <a href="{{ route('jajanans.index') }}" class="modern-link w-100 text-center justify-content-center">
                    Lihat Jajanan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Pengeluaran Card -->
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="glass-card pengeluaran h-100">
                <div class="icon-circle pengeluaran">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <p class="text-muted mb-2 fw-semibold text-uppercase small">Total Pengeluaran</p>
                        <div class="stats-number">{{ $totalPengeluaran }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                            <i class="fas fa-chart-bar me-1"></i> Data
                        </span>
                    </div>
                </div>
                <a href="{{ route('pengeluarans.index') }}" class="modern-link w-100 text-center justify-content-center">
                    Lihat Pengeluaran <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Orang Card -->
        <div class="col-xl-4 col-lg-4 col-md-6 mb-4">
            <div class="glass-card orang h-100">
                <div class="icon-circle orang">
                    <i class="fas fa-users"></i>
                </div>
                <div class="d-flex justify-content-between align-items-end">
                    <div>
                        <p class="text-muted mb-2 fw-semibold text-uppercase small">Total Orang</p>
                        <div class="stats-number">{{ $totalOrang }}</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                            <i class="fas fa-user-friends me-1"></i> Users
                        </span>
                    </div>
                </div>
                <a href="{{ route('orangs.index') }}" class="modern-link w-100 text-center justify-content-center">
                    Lihat Orang <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@endsection