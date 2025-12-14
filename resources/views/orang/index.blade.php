@extends('layouts.app')

@section('title', 'Data Orang')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-users"></i> Data Orang</li>
    </ol>
</nav>
@endsection

@section('content')
<!-- Alert sukses -->
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-check-circle fa-lg mr-3"></i>
        <div>
            <h5 class="alert-heading mb-1">Sukses!</h5>
            <p class="mb-0">{{ $message }}</p>
        </div>
    </div>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<!-- Card Data Orang -->
<div class="card card-primary shadow-lg">
    <div class="card-header bg-gradient-primary d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
            <i class="fas fa-users mr-2"></i>Daftar Orang
            <span class="badge badge-light ml-2">{{ $orangs->count() }} Data</span>
        </h3>
        <div class="card-tools">
            <a href="{{ route('orangs.create') }}" class="btn btn-light btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Orang
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Search Bar -->
        <div class="p-3 bg-light border-bottom">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                </div>
                <input type="text" id="searchInput" class="form-control" placeholder="Cari nama, alamat, atau telepon...">
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 60px;" class="text-center">#</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse($orangs as $orang)
                    <tr class="animate__animated animate__fadeIn">
                        <td class="text-center">
                            <span class="badge badge-primary rounded-circle p-2">
                                {{ $loop->iteration }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-info text-white mr-3">
                                    {{ strtoupper(substr($orang->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <strong class="d-block">{{ $orang->nama }}</strong>
                                    <small class="text-muted">ID: {{ $orang->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 250px;" title="{{ $orang->alamat }}">
                                <i class="fas fa-map-marker-alt text-danger mr-1"></i>
                                {{ $orang->alamat }}
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-phone text-success mr-2"></i>
                                <a href="tel:{{ $orang->telepon }}" class="text-decoration-none">
                                    {{ $orang->telepon }}
                                </a>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Tombol Edit -->
                                <a href="{{ route('orangs.edit', $orang->id) }}" 
                                   class="btn btn-outline-primary" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Tombol Hapus -->
                                <form action="{{ route('orangs.destroy', $orang->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirmDelete()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Data Kosong</h4>
                                <p class="text-muted">Belum ada data orang yang tersedia.</p>
                                <a href="{{ route('orangs.create') }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus mr-1"></i> Tambah Data Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($orangs->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Menampilkan {{ $orangs->firstItem() }} - {{ $orangs->lastItem() }} dari {{ $orangs->total() }} data
            </div>
            <div>
                {{ $orangs->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    /* Custom Styles */
    .card {
        border-radius: 10px;
        border: none;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: 0;
        padding: 1rem 1.5rem;
    }
    
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 16px;
    }
    
    .empty-state {
        padding: 3rem 1rem;
    }
    
    .table th {
        border-top: 0;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
    }
    
    .btn-group .btn {
        border-radius: 4px !important;
        margin: 0 2px;
        padding: 0.375rem 0.75rem;
    }
    
    .badge.rounded-circle {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .text-truncate {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    /* Hover effects */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
        transform: translateY(-1px);
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            border: 0;
        }
        
        .table thead {
            display: none;
        }
        
        .table tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        
        .table td {
            display: block;
            text-align: right;
            padding: 0.5rem 1rem;
            border-bottom: 1px solid #dee2e6;
            position: relative;
        }
        
        .table td:before {
            content: attr(data-label);
            position: absolute;
            left: 1rem;
            width: 45%;
            padding-right: 10px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            font-size: 12px;
            color: #6c757d;
        }
        
        .table td:last-child {
            border-bottom: 0;
        }
        
        .btn-group {
            justify-content: flex-end;
        }
        
        .avatar-circle {
            margin-left: auto;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#dataTable tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });
    
    // Clear search
    document.getElementById('clearSearch').addEventListener('click', function() {
        document.getElementById('searchInput').value = '';
        const rows = document.querySelectorAll('#dataTable tr');
        rows.forEach(row => row.style.display = '');
    });
    
    // Custom delete confirmation
    function confirmDelete() {
        return confirm('Yakin ingin menghapus data ini?');
    }
    
    // Add data-label attribute for responsive table
    document.addEventListener('DOMContentLoaded', function() {
        const tableHeaders = document.querySelectorAll('thead th');
        const tableRows = document.querySelectorAll('tbody tr');
        
        tableRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (tableHeaders[index]) {
                    cell.setAttribute('data-label', tableHeaders[index].textContent);
                }
            });
        });
    });
</script>

<!-- Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endpush