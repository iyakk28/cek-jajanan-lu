@extends('layouts.app')

@section('title', 'Edit Orang')

@section('breadcrumb')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('orangs.index') }}">Data Orang</a></li>
    <li class="breadcrumb-item active">Edit Orang</li>
</ol>
@endsection

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3 class="card-title">Edit Orang</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('orangs.update', $orang->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama *</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama', $orang->nama) }}" required>
                @error('nama') <small class="text-danger">{{ $message }}</small>@enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control">{{ old('alamat', $orang->alamat) }}</textarea>
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="text" name="telepon" class="form-control"
                       value="{{ old('telepon', $orang->telepon) }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('orangs.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
