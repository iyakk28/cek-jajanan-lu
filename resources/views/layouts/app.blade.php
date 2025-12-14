<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Aplikasi Pengeluaran Jajan')</title>
  
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
  <!-- Custom Style -->
  <style>
    :root {
      --primary-color: #4f46e5;
      --success-color: #10b981;
      --warning-color: #f59e0b;
      --danger-color: #ef4444;
    }
    
    body {
      font-family: 'Source Sans Pro', sans-serif;
    }
    
    /* Sidebar Modern */
    .main-sidebar {
      background: linear-gradient(180deg, #1f2937 0%, #111827 100%) !important;
    }
    
    .brand-link {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 15px 20px !important;
    }
    
    .brand-text {
      font-weight: 700 !important;
      font-size: 1.2rem;
      letter-spacing: 0.5px;
    }
    
    /* Active Menu */
    .nav-sidebar > .nav-item > .nav-link.active {
      background: linear-gradient(90deg, rgba(79, 70, 229, 0.2) 0%, rgba(79, 70, 229, 0.1) 100%) !important;
      border-left: 4px solid var(--primary-color) !important;
      color: white !important;
      font-weight: 600;
    }
    
    .nav-sidebar > .nav-item > .nav-link.active i {
      color: var(--primary-color) !important;
    }
    
    /* Hover Effect */
    .nav-sidebar > .nav-item > .nav-link:hover:not(.active) {
      background: rgba(255, 255, 255, 0.05) !important;
      transform: translateX(5px);
      transition: all 0.3s ease;
    }
    
    /* User Panel */
    .user-panel {
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding-bottom: 15px;
    }
    
    .user-panel .info a {
      font-weight: 600;
      font-size: 15px;
    }
    
    /* Badge Styling */
    .badge-danger {
      background: var(--danger-color) !important;
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    /* Navbar */
    .main-header {
      background: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      border-bottom: none;
    }
    
    /* Content Header */
    .content-header h1 {
      font-weight: 700;
      color: #1f2937;
      position: relative;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
    
    .content-header h1:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 3px;
      background: var(--primary-color);
      border-radius: 3px;
    }
    
    /* Cards */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }
    
    .card-header {
      background: white;
      border-bottom: 1px solid rgba(0,0,0,0.05);
      border-radius: 12px 12px 0 0 !important;
      font-weight: 600;
      font-size: 1.1rem;
    }
    
    /* Footer */
    .main-footer {
      background: #f8fafc;
      border-top: 1px solid #e5e7eb;
      padding: 20px;
      color: #6b7280;
      font-size: 14px;
    }
    
    /* Login/Logout Button */
    .nav-link.text-danger {
      color: var(--danger-color) !important;
      transition: all 0.3s ease;
    }
    
    .nav-link.text-danger:hover {
      background: rgba(239, 68, 68, 0.1) !important;
      color: #dc2626 !important;
    }
    
    /* Table Styling */
    .table {
      border-radius: 8px;
      overflow: hidden;
    }
    
    .table thead th {
      background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
      border: none;
      font-weight: 600;
      color: #475569;
      padding: 15px;
    }
    
    .table tbody tr:hover {
      background-color: rgba(79, 70, 229, 0.05);
    }
    
    /* Form Controls */
    .form-control:focus, .custom-select:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
    }
    
    /* Buttons */
    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
    }
    
    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    
    .content-wrapper {
      animation: fadeIn 0.5s ease;
    }
    
    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    
    ::-webkit-scrollbar-track {
      background: #f1f5f9;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
  
  @yield('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('dashboard') }}" class="nav-link font-weight-bold">
          <i class="fas fa-home mr-1"></i>Home
        </a>
      </li>
    </ul>
  </nav>

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
      <img src="{{ asset('dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-bold">💰 Cek Jajanan Lu</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
        <div class="image">
          <img src="{{ asset('dist/img/logoo.jpg') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Kelompok 3</a>
          <small class="text-muted">Administrator</small>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{ route('orangs.index') }}" class="nav-link {{ request()->is('orangs*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user-circle"></i>
              <p>Orang</p>
              <span class="badge badge-danger float-right"></span>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{ route('jajanans.index') }}" class="nav-link {{ request()->is('jajanans*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-hamburger"></i>
              <p>Jajanan</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="{{ route('pengeluarans.index') }}" class="nav-link {{ request()->is('pengeluarans') && !request()->is('pengeluarans/grafik') ? 'active' : '' }}">
              <i class="nav-icon fas fa-money-bill-wave"></i>
              <p>Pengeluaran</p>
              <span class="badge badge-danger float-right"></span>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('pengeluarans.grafik') }}" class="nav-link {{ request()->is('pengeluarans/grafik') ? 'active' : '' }}">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>Grafik Pengeluaran</p>
            </a>
          </li>
          
          <li class="nav-item mt-4">
            <a href="{{ route('logout') }}" class="nav-link text-danger"
              onclick="event.preventDefault();document.getElementById('logout-form').submit();">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">@yield('title')</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              @yield('breadcrumb')
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Alert Messages -->
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        
        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            @foreach($errors->all() as $error)
              {{ $error }}<br>
            @endforeach
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        
        @yield('content')
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; {{ date('Y') }} JajanTracker</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 0.0.1
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
</div>

<!-- jQuery -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<!-- jQuery UI -->
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('dist/js/adminlte.js') }}"></script>

<!-- Custom Scripts -->
<script>
  $(function () {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
      $('.alert').alert('close');
    }, 5000);
    
    // Add animation to cards on hover
    $('.card').hover(
      function() {
        $(this).css('transform', 'translateY(-3px)');
      },
      function() {
        $(this).css('transform', 'translateY(0)');
      }
    );
    
    // Tooltip initialization
    $('[data-toggle="tooltip"]').tooltip();
  });
</script>

@yield('scripts')
</body>
</html>