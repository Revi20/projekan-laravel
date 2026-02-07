{{-- halaman daftar prodi --}}
@extends('layouts.main')
@section('title', $title)
@section('content')
    <h2>Nama: {{ $mhs}}</h2>
    {{-- Table data prodi di Polindra --}}
    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">KODE</th>
                <th scope="col">NAMA PRODI</th>
            </tr>
        </thead>
        <tbody>
        {{-- Melakukan looping data dari controller --}}
    @foreach ($dataprodi as $p)
            <tr>
                <td>{{ $p->kd_prodi }}</td>
                <td>{{ $p->nama_prodi }}</td>
            </tr>
    @endforeach
        </tbody>
    </table>
@endsection