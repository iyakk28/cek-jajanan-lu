@extends('layouts.app')

@section('title', 'Data Pengeluaran')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-home mr-1"></i>Home
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <i class="fas fa-money-bill-wave mr-1"></i>Data Pengeluaran
        </li>
    </ol>
</nav>
@endsection

@section('content')
@if ($message = Session::get('success'))
<div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown shadow-sm" role="alert">
    <div class="d-flex align-items-center">
        <i class="fas fa-check-circle fa-lg mr-3"></i>
        <div>
            <h6 class="alert-heading mb-1">Berhasil!</h6>
            <p class="mb-0">{{ $message }}</p>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
</div>
@endif

<div class="card card-danger shadow-lg">
    <div class="card-header bg-gradient-danger text-white d-flex justify-content-between align-items-center py-3">
        <div>
            <h3 class="card-title mb-0">
                <i class="fas fa-money-bill-wave mr-2"></i>Daftar Pengeluaran
                <span class="badge badge-light ml-2">{{ $pengeluarans->count() }} Transaksi</span>
            </h3>
            @php
                $totalPengeluaran = $pengeluarans->sum('total_harga');
            @endphp
            <small class="text-white-50">
                <i class="fas fa-wallet mr-1"></i>Total: Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </small>
        </div>
        <div class="card-tools">
            <a href="{{ route('pengeluarans.create') }}" class="btn btn-light btn-sm font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Pengeluaran
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <!-- Filter & Search -->
        <div class="p-3 bg-light border-bottom">
            <div class="row">
                <div class="col-md-8 mb-2 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                        <input type="text" id="searchInput" class="form-control border-left-0" placeholder="Cari deskripsi, nama jajanan, atau orang...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0">
                                <i class="fas fa-filter text-muted"></i>
                            </span>
                        </div>
                        <select id="filterBulan" class="form-control border-left-0">
                            <option value="">Semua Bulan</option>
                            <option value="01">Januari</option>
                            <option value="02">Februari</option>
                            <option value="03">Maret</option>
                            <option value="04">April</option>
                            <option value="05">Mei</option>
                            <option value="06">Juni</option>
                            <option value="07">Juli</option>
                            <option value="08">Agustus</option>
                            <option value="09">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="text-center py-3" style="width: 60px;">
                            <i class="fas fa-hashtag"></i>
                        </th>
                        <th class="py-3">
                            <i class="fas fa-calendar-alt mr-2"></i>Tanggal
                        </th>
                        <th class="py-3 text-center">
                            <i class="fas fa-box mr-2"></i>Jumlah
                        </th>
                        <th class="py-3">
                            <i class="fas fa-money-bill-wave mr-2"></i>Total Harga
                        </th>
                        <th class="py-3">
                            <i class="fas fa-align-left mr-2"></i>Deskripsi
                        </th>
                        <th class="py-3">
                            <i class="fas fa-cookie-bite mr-2"></i>Jajanan
                        </th>
                        <th class="py-3">
                            <i class="fas fa-user mr-2"></i>Orang
                        </th>
                        <th class="text-center py-3" style="width: 140px;">
                            <i class="fas fa-cogs mr-2"></i>Aksi
                        </th>
                    </tr>
                </thead>
                <tbody id="dataTable">
                    @forelse($pengeluarans as $pengeluaran)
                    <tr class="animate__animated animate__fadeIn">
                        <!-- No -->
                        <td class="text-center align-middle">
                            <div class="number-circle bg-danger text-white">
                                {{ $loop->iteration }}
                            </div>
                        </td>

                        <!-- Tanggal -->
                        <td class="align-middle">
                            <div class="d-flex flex-column">
                                <strong class="text-dark">
                                    {{ date('d M Y', strtotime($pengeluaran->tanggal)) }}
                                </strong>
                                <small class="text-muted">
                                    {{ date('H:i', strtotime($pengeluaran->tanggal)) }}
                                </small>
                            </div>
                        </td>

                        <!-- Jumlah -->
                        <td class="text-center align-middle">
                            <span class="badge badge-info badge-pill px-3 py-2">
                                {{ $pengeluaran->jumlah }}
                            </span>
                        </td>

                        <!-- Total Harga -->
                        <td class="align-middle">
                            <div class="text-danger font-weight-bold">
                                <i class="fas fa-arrow-circle-down mr-1"></i>
                                Rp {{ number_format($pengeluaran->total_harga, 0, ',', '.') }}
                            </div>
                            <small class="text-muted">
                                @php
                                    $hargaSatuan = $pengeluaran->total_harga / ($pengeluaran->jumlah ?: 1);
                                @endphp
                                @ Rp {{ number_format($hargaSatuan, 0, ',', '.') }}/item
                            </small>
                        </td>

                        <!-- Deskripsi -->
                        <td class="align-middle">
                            <div class="deskripsi-text" title="{{ $pengeluaran->deskripsi }}">
                                {{ Str::limit($pengeluaran->deskripsi, 40) }}
                            </div>
                        </td>

                        <!-- Jajanan -->
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-warning text-white mr-2">
                                    <i class="fas fa-cookie-bite"></i>
                                </div>
                                <div>
                                    <strong class="d-block">{{ $pengeluaran->jajanan->nama ?? '-' }}</strong>
                                    <small class="text-muted">{{ $pengeluaran->jajanan->jenis ?? '' }}</small>
                                </div>
                            </div>
                        </td>

                        <!-- Orang -->
                        <td class="align-middle">
                            @if($pengeluaran->orang)
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-info text-white mr-2">
                                    {{ strtoupper(substr($pengeluaran->orang->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <strong class="d-block">{{ $pengeluaran->orang->nama }}</strong>
                                    <small class="text-muted">{{ $pengeluaran->orang->telepon ?? '' }}</small>
                                </div>
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td class="text-center align-middle">
                            <div class="btn-group btn-group-sm" role="group">
                                <!-- Edit -->
                                <a href="{{ route('pengeluarans.edit', $pengeluaran->id) }}" 
                                   class="btn btn-outline-primary rounded-circle mr-1" 
                                   data-toggle="tooltip" 
                                   title="Edit Pengeluaran">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <!-- Delete -->
                                <button type="button" 
                                        class="btn btn-outline-danger rounded-circle delete-btn"
                                        data-id="{{ $pengeluaran->id }}"
                                        data-deskripsi="{{ $pengeluaran->deskripsi }}"
                                        data-jumlah="Rp {{ number_format($pengeluaran->total_harga, 0, ',', '.') }}"
                                        data-toggle="tooltip"
                                        title="Hapus Pengeluaran">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                                
                                <!-- Hidden Form -->
                    <form action="{{route('pengeluarans.destroy',$pengeluaran->id)}}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pengeluaran ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" onclick="$(this).closest('form').submit();">Hapus</button>
                    </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <!-- Empty State -->
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-icon mb-3">
                                    <i class="fas fa-money-bill-wave fa-4x text-muted"></i>
                                </div>
                                <h4 class="text-muted mb-2">Belum ada data pengeluaran</h4>
                                <p class="text-muted mb-4">Mulai catat pengeluaran pertama Anda</p>
                                <a href="{{ route('pengeluarans.create') }}" class="btn btn-danger btn-lg px-4">
                                    <i class="fas fa-plus mr-2"></i>Tambah Pengeluaran
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary & Pagination -->
        @if($pengeluarans->count() > 0)
        <div class="card-footer bg-white border-top">
            <div class="row">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="summary-box bg-danger text-white rounded p-3 mr-3">
                            <i class="fas fa-wallet fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="mb-1 text-danger">
                                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </h5>
                            <small class="text-muted">Total Pengeluaran</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-right">
                    <div class="text-muted">
                        Menampilkan {{ $pengeluarans->count() }} transaksi
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom Styles */
    .card {
        border-radius: 12px;
        overflow: hidden;
        border: none;
    }
    
    .card-header {
        border-bottom: 0;
        padding: 1.25rem 1.5rem;
    }
    
    .number-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }
    
    .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }
    
    .summary-box {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .deskripsi-text {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        cursor: help;
    }
    
    .badge-pill {
        font-size: 12px;
        padding: 0.5rem 1rem;
    }
    
    .btn-outline-primary, .btn-outline-danger {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50% !important;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .btn-outline-danger:hover {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 87, 108, 0.3);
    }
    
    .empty-state {
        padding: 3rem 1rem;
    }
    
    .empty-icon {
        opacity: 0.5;
    }
    
    /* Table hover effects */
    .table-hover tbody tr {
        transition: all 0.3s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(220, 53, 69, 0.05);
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
        .table-responsive {
            border: 0;
        }
        
        .table thead {
            display: none;
        }
        
        .table tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 1rem;
        }
        
        .table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .table td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #666;
            font-size: 13px;
            min-width: 120px;
        }
        
        .table td:last-child {
            border-bottom: 0;
            justify-content: center;
            padding-top: 1rem;
        }
        
        .btn-group {
            justify-content: center;
        }
        
        .deskripsi-text {
            max-width: none;
            white-space: normal;
        }
    }
    
    @media (max-width: 576px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start !important;
        }
        
        .card-tools {
            margin-top: 10px;
            width: 100%;
        }
        
        .card-tools a {
            width: 100%;
            text-align: center;
        }
        
        .table td:before {
            min-width: 100px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Search functionality
        $('#searchInput').on('keyup', function() {
            const value = $(this).val().toLowerCase();
            $('#dataTable tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
        
        // Filter by month
        $('#filterBulan').change(function() {
            const selectedMonth = $(this).val();
            if (!selectedMonth) {
                $('#dataTable tr').show();
                return;
            }
            
            $('#dataTable tr').each(function() {
                const dateText = $(this).find('td:nth-child(2) strong').text();
                if (dateText) {
                    // Extract month from date (assuming format: "01 Jan 2023")
                    const month = dateText.split(' ')[1];
                    const monthMap = {
                        'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04',
                        'Mei': '05', 'Jun': '06', 'Jul': '07', 'Agu': '08',
                        'Sep': '09', 'Okt': '10', 'Nov': '11', 'Des': '12'
                    };
                    
                    const rowMonth = monthMap[month] || '00';
                    $(this).toggle(rowMonth === selectedMonth);
                }
            });
        });
        
        // Delete confirmation
        $('.delete-btn').click(function() {
            const id = $(this).data('id');
            const deskripsi = $(this).data('deskripsi');
            const jumlah = $(this).data('jumlah');
            
            Swal.fire({
                title: 'Hapus Pengeluaran?',
                html: `<div class="text-left">
                    <p>Yakin ingin menghapus pengeluaran:</p>
                    <div class="alert alert-danger py-2">
                        <strong>${deskripsi}</strong><br>
                        <small>Jumlah: ${jumlah}</small>
                    </div>
                    <p class="text-danger"><small>Data yang dihapus tidak dapat dikembalikan</small></p>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                backdrop: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $(`#delete-form-${id}`).submit();
                }
            });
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
    });
</script>

<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endpush
