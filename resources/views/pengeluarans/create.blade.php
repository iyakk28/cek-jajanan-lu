@extends('layouts.app')  

@section('title','Buat Data Pengeluaran')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
    <li class="breadcrumb-item active">Form Buat Pengeluaran</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Buat Pengeluaran</h3>
            </div>

            <form action="{{ route('pengeluarans.store') }}" method="POST">
                @csrf
                <div class="card-body">

                    {{-- Tanggal --}}
                    <div class="form-group">   
                        <label for="tanggal">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                               value="{{ old('tanggal') }}">
                        @error('tanggal')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jumlah --}}
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" id="jumlah" name="jumlah" class="form-control"
                               value="{{ old('jumlah') }}" placeholder="Masukkan Jumlah">
                        @error('jumlah')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Total Harga (Auto Hitung) --}}
                    <div class="form-group">
                        <label for="total_harga">Total Harga</label>
                        <input type="text" id="total_harga" name="total_harga"
                               class="form-control" placeholder="Total Harga"
                               value="{{ old('total_harga') }}" readonly>
                        @error('total_harga')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control"
                               value="{{ old('deskripsi') }}" placeholder="Masukkan Deskripsi">
                        @error('deskripsi')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pilih Jajanan --}}
                    <div class="form-group">
                        <label for="jajanan_id">Nama Jajanan</label>
                        <select name="jajanan_id" id="jajanan_id" class="form-control">
                            <option value="">--Pilih Jajanan--</option>
                            @foreach($jajanans as $jajanan)
                                <option value="{{ $jajanan->id }}"
                                        data-harga="{{ $jajanan->harga }}">
                                    {{ $jajanan->nama }} - {{ $jajanan->jenis }} 
                                    (Rp {{ number_format($jajanan->harga) }})
                                </option>
                            @endforeach
                        </select>
                        @error('jajanan_id')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Pilih Orang --}}
                    <div class="form-group">
                        <label for="orang_id">Nama Orang</label>
                        <select name="orang_id" id="orang_id" class="form-control">
                            <option value="">--Pilih Orang--</option>
                            @foreach($orangs as $orang)
                                <option value="{{ $orang->id }}">
                                    {{ $orang->nama }} 
                                </option>
                            @endforeach
                        </select>
                        @error('orang_id')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pengeluarans.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- SCRIPT AUTO HITUNG TOTAL HARGA --}}
<script>
    function hitungTotal() {
        let harga = parseFloat(
            document.querySelector('#jajanan_id option:checked')?.dataset?.harga || 0
        );

        let jumlah = parseInt(document.getElementById('jumlah').value || 0);
        let total = harga * jumlah;

        document.getElementById('total_harga').value = total;
    }

    document.getElementById('jajanan_id').addEventListener('change', hitungTotal);
    document.getElementById('jumlah').addEventListener('input', hitungTotal);
</script>

@endsection
