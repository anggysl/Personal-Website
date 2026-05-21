<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
</head>
<body>

<h1>Tambah Riwayat Pendidikan</h1>

<a href="{{ route('education.index') }}">
    Kembali
</a>

<form action="{{ route('education.store') }}" method="POST">

    @csrf

    <div>
        <label>Nama Sekolah</label><br>
        <input type="text" name="school_name">
    </div>

    <br>

    <div>
        <label>Degree</label><br>
        <input type="text" name="degree">
    </div>

    <br>

    <div>
        <label>Tahun Mulai</label><br>
        <input type="number" name="start_year">
    </div>

    <br>

    <div>
        <label>Tahun Selesai</label><br>
        <input type="number" name="end_year">
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>