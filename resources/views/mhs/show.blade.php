<!DOCTYPE html>
<html>
<head>
    <title>Struktur Kontrol WebSaya.Com</title>
</head>
<body>
    @if (count($mhs) == 1)
    <p>Jumlah Mahasiswa adalah satu</p>
    @elseif (count($mhs) == 2)
    <p>Jumlah Mahasiswa lebih dari dua</p>
    @else
    <p>Jumlah Mahasiswa adalah lebih dari satu</p>
    @endif
</body>
</html>