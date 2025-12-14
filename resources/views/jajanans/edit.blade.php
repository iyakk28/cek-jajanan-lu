@extends('layouts.app')

@section('title', 'Edit Jajanan')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Form Edit Jajanan</li>
</ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Edit Jajanan</h3>
            </div>

            <form action="{{ route('jajanans.update', $jajanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="form-control" 
                            value="{{ old('nama', $jajanan->nama) }}"
                            placeholder="Masukkan Nama">
                        @error('nama')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jenis">Jenis</label>
                        <input 
                            type="text" 
                            name="jenis" 
                            class="form-control" 
                            value="{{ old('jenis', $jajanan->jenis) }}"
                            placeholder="Masukkan Jenis">
                        @error('jenis')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input 
                            type="number" 
                            name="harga" 
                            class="form-control" 
                            value="{{ old('harga', $jajanan->harga) }}"
                            placeholder="Masukkan Harga">
                        @error('harga')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input 
                            type="text" 
                            name="deskripsi" 
                            class="form-control" 
                            value="{{ old('deskripsi', $jajanan->deskripsi) }}"
                            placeholder="Masukkan Deskripsi">
                        @error('deskripsi')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="tersedia">Tersedia</label>
                        <select name="tersedia" class="form-control">
                            <option value="1" {{ old('tersedia', $jajanan->tersedia) == 1 ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ old('tersedia', $jajanan->tersedia) == 0 ? 'selected' : '' }}>Tidak</option>
                        </select>
                        @error('tersedia')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('jajanans.index') }}" class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
