<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-primary text-white text-center">
            <h2>Data Pegawai</h2>
        </div>
        <div class="card-body">

            <div class="mb-3">
                <h5 class="fw-bold">Nama:</h5>
                <p>{{ $name }}</p>
            </div>

            <div class="mb-3">
                <h5 class="fw-bold">Umur:</h5>
                <p>{{ $my_age }} tahun</p>
            </div>

            <div class="mb-3">
                <h5 class="fw-bold">Hobi:</h5>
                <ul class="list-group list-group-flush">
                    @foreach($hobbies as $hobby)
                        <li class="list-group-item">{{ $hobby }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <h5 class="fw-bold">Tanggal Harus Wisuda:</h5>
                    <p>{{ $tgl_harus_wisuda }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Sisa Waktu Belajar:</h5>
                    <p>{{ $time_to_study_left }} hari</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <h5 class="fw-bold">Semester Saat Ini:</h5>
                    <p>{{ $current_semester }}</p>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">Pesan:</h5>
                    <p class="text-danger fw-semibold">{{ $message }}</p>
                </div>
            </div>

            <div class="mb-3">
                <h5 class="fw-bold">Cita-cita:</h5>
                <p>{{ $future_goal }}</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
