@extends('layouts.master')

@section('title', 'Data Mahasiswa')

@section('content')
    <h2>Data Mahasiswa</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Program Studi</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>2307077</td>
                <td>Revi Nur Fadillah</td>
                <td>Sistem Informasi Kota Cerdas</td>
                <td>3</td>
            </tr>
            <tr>
                <td>2307078</td>
                <td>Salma</td>
                <td>Sistem Informasi Kota Cerdas</td>
                <td>2</td>
            </tr>
            <tr>
                <td>2307066</td>
                <td>Daffa Arka</td>
                <td>Teknik Mesin</td>
                <td>4</td>
            </tr>
            <tr>
                <td>2307099</td>
                <td>nana</td>
                <td>Teknik Informatika</td>
                <td>1</td>
            </tr>
            <tr>
                <td>2307098</td>
                <td>muthia</td>
                <td>keperawatan</td>
                <td>3</td>
            </tr>
        </tbody>
    </table>
@endsection
