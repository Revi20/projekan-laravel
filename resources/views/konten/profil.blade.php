{{-- halaman profil saya --}}
@extends('layouts.main')
@section('title', $title)

@section('content')
<h1>Profil Saya</h1>
<div class="row mb-2">
    <div class="col-md-3">
        <img src="{{ asset('images/profile.jpg') }}" class="img-fluid rounded-circle" alt="Foto Profil" style="width: 150px; height: 150px;">
    </div>

    <div class="col-md-9">
        <table class="table table-striped">
            <tbody>
                @foreach ($dataprofil as $item)
                    <tr>
                        <th>Nama</th>
                        <td>: {{ $item->nama }}</td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td>: {{ $item->nim }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>: {{ $item->kelas }}</td>
                    </tr>
                    <tr>
                        <th>Prodi</th>
                        <td>: {{ $item->prodi }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
