@extends('layouts.app')  

@section('title','Edit Data Pengeluaran')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Form Edit Pengeluaran</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Edit Pengeluaran</h3>
            </div>
            <form action="{{ route('pengeluarans.update', $pengeluaran->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <!-- Tanggal -->
                    <div class="form-group">   
                        <label for="tanggal">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $pengeluaran->tanggal) }}">
                        @error('tanggal')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah -->
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" id="jumlah" name="jumlah" class="form-control" value="{{ old('jumlah', $pengeluaran->jumlah) }}" placeholder="Masukkan Jumlah">
                        @error('jumlah')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Total Harga -->
                    <div class="form-group">
                        <label for="total_harga">Total Harga</label>
                        <input type="number" id="total_harga" name="total_harga" class="form-control" value="{{ old('total_harga', $pengeluaran->total_harga) }}" placeholder="Total Harga" readonly>
                        @error('total_harga')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $pengeluaran->deskripsi) }}" placeholder="Masukkan Deskripsi">
                        @error('deskripsi')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pilih Jajanan -->
                    <div class="form-group">
                        <label for="jajanan">Jajanan</label>
                        <select id="jajanan" name="jajanan_id" class="form-control">
                            <option value="">--Pilih Jajanan--</option>
                            @foreach($jajanans as $jajanan)
                                <option value="{{ $jajanan->id }}" 
                                    {{ old('jajanan_id', $pengeluaran->jajanan_id) == $jajanan->id ? 'selected' : '' }}
                                    data-harga="{{ $jajanan->harga }}">
                                    {{ $jajanan->nama }} - {{ $jajanan->jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('jajanan_id')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Pilih Orang -->
                    <div class="form-group">
                        <label>Untuk Orang</label>
                        <select name="orang_id" class="form-control">
                            <option value="">-- Pilih Orang --</option>
                            @foreach($orangs as $orang)
                                <option value="{{ $orang->id }}" 
                                    {{ old('orang_id', $pengeluaran->orang_id) == $orang->id ? 'selected' : '' }}>
                                    {{ $orang->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('orang_id')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pengeluarans.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const jumlahInput = document.getElementById('jumlah');
    const totalHargaInput = document.getElementById('total_harga');
    const jajananSelect = document.getElementById('jajanan');

    function updateTotalHarga() {
        const jumlah = parseFloat(jumlahInput.value) || 0;
        const selectedOption = jajananSelect.options[jajananSelect.selectedIndex];
        const harga = parseFloat(selectedOption.dataset.harga) || 0;
        totalHargaInput.value = jumlah * harga;
    }

    // Event listener
    jumlahInput.addEventListener('input', updateTotalHarga);
    jajananSelect.addEventListener('change', updateTotalHarga);

    // Inisialisasi saat page load
    window.addEventListener('DOMContentLoaded', updateTotalHarga);
</script>
@endsection
