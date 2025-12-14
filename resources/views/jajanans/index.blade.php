@extends('layouts.app')  

@section('title','Data Jajanan')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}" class="text-decoration-none">
                <i class="fas fa-home mr-2"></i>Home
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <i class="fas fa-utensils mr-2"></i>Data Jajanan
        </li>
    </ol>
</nav>
@endsection

@section('content')
<!-- Alert Success -->
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown shadow-lg" role="alert">
    <div class="d-flex align-items-center">
        <div class="flex-shrink-0">
            <i class="fas fa-check-circle fa-2x text-success"></i>
        </div>
        <div class="flex-grow-1 ms-3">
            <h6 class="alert-heading mb-1">Berhasil!</h6>
            <p class="mb-0">{{ $message }}</p>
        </div>
        <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

<!-- Main Card -->
<div class="card shadow-lg border-0">
    <!-- Card Header -->
    <div class="card-header bg-gradient-primary text-white py-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-1">
                    <i class="fas fa-utensils mr-2"></i>Data Jajanan
                </h3>
                <p class="mb-0 text-white-50">
                    <i class="fas fa-info-circle mr-1"></i>
                    Total {{ $jajanans->count() }} item jajanan
                </p>
            </div>
            <div>
                <a href="{{ route('jajanans.create') }}" class="btn btn-light btn-lg shadow-sm px-4">
                    <i class="fas fa-plus-circle mr-2"></i>Tambah Jajanan
                </a>
            </div>
        </div>
    </div>

    <!-- Card Body -->
    <div class="card-body p-0">
        <!-- Search & Stats -->
        <div class="p-4 bg-light">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="searchInput" 
                               placeholder="Cari jajanan...">
                        <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 mt-3 mt-md-0">
                    <div class="row">
                        <div class="col-4">
                            <div class="stats-card bg-white shadow-sm rounded p-3 text-center">
                                <h4 class="text-primary mb-0">{{ $jajanans->count() }}</h4>
                                <small class="text-muted">Total Item</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-card bg-white shadow-sm rounded p-3 text-center">
                                <h4 class="text-success mb-0">{{ $jajanans->where('tersedia', 1)->count() }}</h4>
                                <small class="text-muted">Status: 1</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="stats-card bg-white shadow-sm rounded p-3 text-center">
                                <h4 class="text-danger mb-0">{{ $jajanans->where('tersedia', 0)->count() }}</h4>
                                <small class="text-muted">Status: 0</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center py-3" style="width: 70px;">
                            <i class="fas fa-list-ol"></i>
                        </th>
                        <th class="py-3">
                            <i class="fas fa-tag mr-2"></i>Nama
                        </th>
                        <th class="py-3">
                            <i class="fas fa-list mr-2"></i>Jenis
                        </th>
                        <th class="py-3">
                            <i class="fas fa-money-bill-wave mr-2"></i>Harga
                        </th>
                        <th class="py-3">
                            <i class="fas fa-align-left mr-2"></i>Deskripsi
                        </th>
                        <th class="text-center py-3" style="width: 100px;">
                            <i class="fas fa-binary mr-2"></i>Status
                        </th>
                        <th class="text-center py-3" style="width: 140px;">
                            <i class="fas fa-cogs mr-2"></i>Aksi
                        </th>
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse($jajanans as $jajanan)
                    <tr class="{{ $jajanan->tersedia == 0 ? 'bg-light' : '' }} animate__animated animate__fadeIn">
                        <!-- No -->
                        <td class="text-center align-middle">
                            <div class="number-circle bg-primary text-white shadow-sm">
                                {{ $loop->iteration }}
                            </div>
                        </td>

                        <!-- Nama -->
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-warning text-white shadow-sm mr-3">
                                    <i class="fas fa-cookie-bite"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 {{ $jajanan->tersedia == 0 ? 'text-muted' : '' }}">
                                        {{ $jajanan->nama }}
                                    </h6>
                                    <small class="text-muted">ID: {{ $jajanan->id }}</small>
                                </div>
                            </div>
                        </td>

                        <!-- Jenis -->
                        <td class="align-middle">
                            <span class="badge badge-pill bg-info text-white px-3 py-2 shadow-sm">
                                {{ $jajanan->jenis }}
                            </span>
                        </td>

                        <!-- Harga -->
                        <td class="align-middle">
                            <div class="price-display">
                                <span class="{{ $jajanan->tersedia == 0 ? 'text-muted' : 'text-success' }} fw-bold">
                                    Rp {{ number_format($jajanan->harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </td>

                        <!-- Deskripsi -->
                        <td class="align-middle">
                            <div class="deskripsi-text">
                                @if($jajanan->deskripsi)
                                    {{ Str::limit($jajanan->deskripsi, 50) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>

                        <!-- Status (Tampilkan angka 1 atau 0 saja) -->
                        <td class="text-center align-middle">
                            @if($jajanan->tersedia == 1)
                            <span class="status-badge status-1">1</span>
                            @else
                            <span class="status-badge status-0">0</span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td class="text-center align-middle">
                            <div class="btn-group shadow-sm" role="group">
                                <!-- Edit -->
                                <a href="{{ route('jajanans.edit', $jajanan->id) }}" 
                                   class="btn btn-primary btn-sm rounded-start" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete -->
                                <form action="{{ route('jajanans.destroy', $jajanan->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger btn-sm rounded-end"
                                            onclick="return confirm('Yakin hapus {{ $jajanan->nama }}?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <!-- Empty State -->
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-icon mb-4">
                                    <i class="fas fa-utensils fa-4x text-muted opacity-50"></i>
                                </div>
                                <h4 class="text-muted mb-3">Belum ada data jajanan</h4>
                                <p class="text-muted mb-4">Mulai tambahkan jajanan pertama Anda</p>
                                <a href="{{ route('jajanans.create') }}" class="btn btn-primary btn-lg px-4 shadow">
                                    <i class="fas fa-plus-circle mr-2"></i>Tambah Jajanan Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    <i class="fas fa-info-circle mr-1"></i>
                    Menampilkan {{ $jajanans->count() }} dari {{ $jajanans->count() }} data
                </div>
                <div class="total-summary">
                    <span class="badge bg-primary px-3 py-2">
                        Total Nilai: Rp {{ number_format($jajanans->sum('harga'), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom Styles */
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    
    .card {
        border-radius: 15px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    
    .card-header {
        border-bottom: 0;
        background: linear-gradient(45deg, #4e54c8, #8f94fb);
    }
    
    .breadcrumb {
        background-color: transparent;
        padding: 0;
        margin-bottom: 1.5rem;
    }
    
    .breadcrumb-item.active {
        color: #6c757d;
        font-weight: 500;
    }
    
    .alert {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    
    .btn-close {
        background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23000'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
        opacity: 0.7;
        width: 1em;
        height: 1em;
        padding: 0.25em;
    }
    
    .number-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 16px;
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    }
    
    .avatar-circle {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        background: linear-gradient(45deg, #ff9966, #ff5e62);
    }
    
    .stats-card {
        border-radius: 10px;
        transition: transform 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 18px;
        font-weight: bold;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }
    
    .status-1 {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
        border: 2px solid #218838;
    }
    
    .status-0 {
        background: linear-gradient(45deg, #dc3545, #e83e8c);
        color: white;
        border: 2px solid #c82333;
    }
    
    .table th {
        border-top: 0;
        font-weight: 600;
        color: #495057;
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1.25rem 0.75rem;
        border-top: 1px solid #f1f1f1;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05) !important;
        transform: translateY(-2px);
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }
    
    .badge-pill {
        border-radius: 20px;
        padding: 8px 16px;
        font-weight: 500;
    }
    
    .price-display {
        font-size: 16px;
        font-weight: 600;
    }
    
    .deskripsi-text {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .btn-group .btn {
        border-radius: 8px;
        margin: 0 2px;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-group .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    
    .btn-primary {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-danger {
        background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
        border: none;
    }
    
    .btn-light {
        background: white;
        color: #495057;
        border: none;
        font-weight: 600;
    }
    
    .empty-state {
        padding: 3rem 1rem;
    }
    
    .empty-icon {
        opacity: 0.3;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }
        
        .card-header .btn {
            margin-top: 15px;
            width: 100%;
        }
        
        .stats-card {
            margin-bottom: 10px;
        }
        
        .table-responsive {
            border: 0;
        }
        
        .table thead {
            display: none;
        }
        
        .table tr {
            display: block;
            margin-bottom: 1.5rem;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 1rem;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f0f0f0;
            text-align: right !important;
        }
        
        .table td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #495057;
            font-size: 14px;
            min-width: 120px;
            text-align: left;
        }
        
        .table td:last-child {
            border-bottom: 0;
            justify-content: center;
            padding-top: 1.5rem;
        }
        
        .deskripsi-text {
            max-width: none;
            white-space: normal;
            text-align: left;
        }
        
        .avatar-circle {
            width: 40px;
            height: 40px;
            font-size: 18px;
        }
        
        .status-badge {
            width: 35px;
            height: 35px;
            font-size: 16px;
        }
        
        .btn-group {
            justify-content: center;
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Search functionality
        $('#searchInput').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('#dataTable tr').each(function() {
                const text = $(this).text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });
        
        // Clear search
        $('#clearSearch').click(function() {
            $('#searchInput').val('').focus();
            $('#dataTable tr').show();
        });
        
        // Add data labels for responsive table
        const headers = [];
        $('thead th').each(function() {
            headers.push($(this).text().replace(/[\n\r]+|[\s]{2,}/g, ' ').trim());
        });
        
        $('tbody tr').each(function() {
            $(this).find('td').each(function(index) {
                if (headers[index]) {
                    $(this).attr('data-label', headers[index]);
                }
            });
        });
        
        // Add animation to cards on load
        $('.stats-card').each(function(index) {
            $(this).css('animation-delay', (index * 0.1) + 's');
        });
    });
</script>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush