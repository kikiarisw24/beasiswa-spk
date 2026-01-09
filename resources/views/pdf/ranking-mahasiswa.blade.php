<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Ranking Beasiswa</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h1 {
            text-align: center;
            margin-bottom: 4px;
        }

        h3 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 6px;
        }

        .label {
            width: 35%;
            font-weight: bold;
        }

        .status-lulus {
            color: green;
            font-weight: bold;
        }

        .status-tidak {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>HASIL SELEKSI BEASISWA</h1>
    <h3>{{ $scholarship->name }}</h3>

    <table>
        <tr>
            <td class="label">Nama Mahasiswa</td>
            <td>{{ $participant->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">NIM</td>
            <td>{{ $participant->nim }}</td>
        </tr>
        <tr>
            <td class="label">Program Studi</td>
            <td>{{ $participant->prodi }}</td>
        </tr>
        <tr>
            <td class="label">Skor Akhir</td>
            <td>{{ number_format($ranking->final_score, 3) }}</td>
        </tr>
        <tr>
            <td class="label">Peringkat</td>
            <td>{{ $ranking->rank }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="{{ $ranking->rank <= $scholarship->quota ? 'status-lulus' : 'status-tidak' }}">
                {{ $ranking->rank <= $scholarship->quota ? 'LULUS' : 'TIDAK LULUS' }}
            </td>
        </tr>
    </table>

</body>

</html>
