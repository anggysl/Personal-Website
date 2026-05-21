<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
</head>
<body>

<h1>Edit Riwayat Pendidikan</h1>

<a href="{{ route('education.index') }}">
    Kembali
</a>

<form action="{{ route('education.update', $education->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div>
        <label>Nama Sekolah</label><br>
        <input type="text"
               name="school_name"
               value="{{ $education->school_name }}">
    </div>

    <br>

    <div>
        <label>Degree</label><br>
        <input type="text"
               name="degree"
               value="{{ $education->degree }}">
    </div>

    <br>

    <div>
        <label>Tahun Mulai</label><br>
        <input type="number"
               name="start_year"
               value="{{ $education->start_year }}">
    </div>

    <br>

    <div>
        <label>Tahun Selesai</label><br>
        <input type="number"
               name="end_year"
               value="{{ $education->end_year }}">
    </div>

    <br>

    <button type="submit">
        Update
    </button>

</form>

</body>
</html>