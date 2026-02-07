@extends('layouts.master')

@section('title', 'Profil Mahasiswa')

@section('content')
    <h2>Profil Saya</h2>
    
    <div class="row mb-2">
        <div class="col-md-3">
            <!-- Gambar Profil dengan ukuran yang lebih kecil -->
            <img src="{{ asset('images/profile.jpg') }}" class="img-fluid rounded-circle" alt="Foto Profil" style="width: 150px; height: 150px;">
        </div>
        <div class="col-md-9">
            <!-- Informasi Profil -->
            <div class="row mb-2">
                <div class="col-md-3"><strong>Nama:</strong></div>
                <div class="col-md-9">Revi Nur Fadillah</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3"><strong>NIM:</strong></div>
                <div class="col-md-9">2307077</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3"><strong>Kelas:</strong></div>
                <div class="col-md-9">D4 SIKC 2C</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3"><strong>Program Studi:</strong></div>
                <div class="col-md-9">Sistem Informasi Kota Cerdas</div>
            </div>
            <div class="row mb-2">
                <div class="col-md-3"><strong>Semester:</strong></div>
                <div class="col-md-9">3</div>
            </div>
        </div>
    </div>
@endsection
