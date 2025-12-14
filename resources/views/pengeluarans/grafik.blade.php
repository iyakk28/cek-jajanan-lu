@extends('layouts.app')

@section('title', 'Grafik Pengeluaran')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Grafik Pengeluaran</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Grafik Pengeluaran per Tanggal</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart">
                    <canvas id="pengeluaranChart" height="100"></canvas>
                </div>
            </div>
            <div class="card-footer">
                <div class="row">
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <h5 class="description-header">Rp {{ number_format($pengeluarans->sum('total_harga'), 0, ',', '.') }}</h5>
                            <span class="description-text">TOTAL PENGELUARAN</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <h5 class="description-header">Rp {{ number_format($pengeluarans->avg('total_harga'), 0, ',', '.') }}</h5>
                            <span class="description-text">RATA-RATA PER TRANSAKSI</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block border-right">
                            <h5 class="description-header">{{ $pengeluarans->unique('orang_id')->count() }}</h5>
                            <span class="description-text">JUMLAH ORANG</span>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="description-block">
                            <h5 class="description-header">{{ $pengeluarans->unique('jajanan_id')->count() }}</h5>
                            <span class="description-text">JENIS JAJANAN</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Pengeluaran per Orang</h3>
            </div>
            <div class="card-body">
                <canvas id="orangChart" height="150"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Pengeluaran per Jajanan</h3>
            </div>
            <div class="card-body">
                <canvas id="jajananChart" height="150"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(function () {
        // Data dari controller
        const labels = {!! json_encode($pengeluarans->pluck('tanggal')->map(fn($date) => \Carbon\Carbon::parse($date)->format('d M'))->toArray()) !!};
        const totalHarga = {!! json_encode($pengeluarans->pluck('total_harga')) !!};
        const jumlah = {!! json_encode($pengeluarans->pluck('jumlah')) !!};
        const jajanan = {!! json_encode($pengeluarans->pluck('jajanan.nama')) !!};
        const orang = {!! json_encode($pengeluarans->pluck('orang.nama')) !!};
        
        // Data agregat untuk chart orang
        const orangData = {!! json_encode($orangSummary) !!};
        const orangLabels = Object.keys(orangData);
        const orangValues = Object.values(orangData);
        
        // Data agregat untuk chart jajanan
        const jajananData = {!! json_encode($jajananSummary) !!};
        const jajananLabels = Object.keys(jajananData);
        const jajananValues = Object.values(jajananData);

        // Chart Utama - Pengeluaran per Tanggal
        const ctx = document.getElementById('pengeluaranChart').getContext('2d');
        const pengeluaranChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Total Harga (Rp)',
                        data: totalHarga,
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            afterLabel: function(context) {
                                const index = context.dataIndex;
                                return [
                                    `Orang: ${orang[index]}`,
                                    `Jajanan: ${jajanan[index]}`,
                                    `Jumlah: ${jumlah[index]} item`
                                ];
                            }
                        }
                    },
                    legend: {
                        position: 'top',
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Chart Orang
        const orangCtx = document.getElementById('orangChart').getContext('2d');
        new Chart(orangCtx, {
            type: 'doughnut',
            data: {
                labels: orangLabels,
                datasets: [{
                    data: orangValues,
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', 
                        '#9966FF', '#FF9F40', '#8AC926', '#1982C4'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: Rp ${value.toLocaleString('id-ID')} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });

        // Chart Jajanan
        const jajananCtx = document.getElementById('jajananChart').getContext('2d');
        new Chart(jajananCtx, {
            type: 'bar',
            data: {
                labels: jajananLabels,
                datasets: [{
                    label: 'Total Pengeluaran (Rp)',
                    data: jajananValues,
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endsection

<style>
.description-block {
    text-align: center;
    padding: 10px 0;
}
.description-block .description-header {
    margin: 0;
    font-size: 1.2rem;
    font-weight: bold;
    color: #333;
}
.description-block .description-text {
    font-size: 0.85rem;
    color: #6c757d;
}
.border-right {
    border-right: 1px solid #dee2e6 !important;
}
.chart {
    position: relative;
    min-height: 300px;
}
</style>