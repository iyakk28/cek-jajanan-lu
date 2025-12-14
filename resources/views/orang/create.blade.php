@extends('layouts.app')

@section('title', 'Tambah Orang')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('orangs.index') }}">Data Orang</a></li>
    <li class="breadcrumb-item active">Tambah Orang</li>
</ol>
@endsection

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3 class="card-title">Tambah Orang</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('orangs.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama *</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                @error('nama') <small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('orangs.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
