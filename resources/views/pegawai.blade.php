<!DOCTYPE html>
<html>
<head>
    <title>Profil Pegawai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 2rem;
            background-color: #f5f5f5;
            color: #333;
        }
        h1 {
            color: #2c3e50;
        }
        ul {
            list-style-type: disc;
            margin-left: 20px;
        }
        .info {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>Profil Pegawai</h1>

    <div class="info"><strong>Nama:</strong> {{ $name }}</div>
    <div class="info"><strong>Umur:</strong> {{ $my_age }} tahun</div>

    <div class="info"><strong>Hobi:</strong>
        <ul>
            @foreach($hobbies as $hobby)
                <li>{{ $hobby }}</li>
            @endforeach
        </ul>
    </div>

    <div class="info"><strong>Tanggal Harus Wisuda:</strong> {{ $tgl_harus_wisuda }}</div>
    <div class="info"><strong>Jarak Hari ke Wisuda:</strong> {{ $time_to_study_left }} hari</div>
    <div class="info"><strong>Semester Saat Ini:</strong> {{ $current_semester }}</div>
    <div class="info"><strong>Info Semester:</strong> {{ $semester_info }}</div>
    <div class="info"><strong>Cita-cita:</strong> {{ $future_goal }}</div>
</body>
</html>

