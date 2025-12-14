@extends('layouts.app')  

@section('title','Buat Data Jajanan')

@section('breadcrumb')

 <ol class="breadcrumb float-sm-right">
 <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
 <li class="breadcrumb-item active">Form Buat Jajanan</li>
 </ol>

@end section

@section('content')
<div class = "row">
    <div class = "col-md-12">
        <div class = "card card-warning">
            <div class = "card-header">
                <h3 class = "card-title">Form Buat Jajanan</h3>
            </div>
<!--Buat form untuk menapilkan data dosen yang dipilih-->
            <form action="{{route('jajanans.store')}}" method="POST">
                @csrf
                <div class = "card-body">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{old('nama')}}"placeholder="Masukkan Nama">
                        @error('nama')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">   
                        <label for="jenis">Jenis</label>
                        <input type="text" name="jenis" class="form-control" value="{{old('jenis')}}" placeholder="Masukkan Jenis">
                        @error('jenis')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="text" name="harga" class="form-control" value="{{old('harga')}}" placeholder="Masukkan Harga">
                        @error('harga')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" value="{{old('deskripsi')}}" placeholder="Masukkan Deskripsi">
                        @error('deskripsi')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tersedia">Tersedia</label>
                        <input type="text" name="tersedia" class="form-control" value="{{old('tersedia')}}" placeholder="Masukkan Ketersediaan">
                        @error('tersedia')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>                                        
                    <div class ="card-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{route('jajanans.index')}}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
            
            
