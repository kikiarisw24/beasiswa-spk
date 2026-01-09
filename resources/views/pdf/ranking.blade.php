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

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        table th {
            background-color: #f2f2f2;
        }

        .lulus {
            font-weight: bold;
            color: green;
        }

        .tidak {
            font-weight: bold;
            color: red;
        }
    </style>
</head>

<body>

    <h1>HASIL SELEKSI BEASISWA</h1>
    <h3>{{ $scholarship->name }}</h3>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Nama Mahasiswa</th>
                <th>NIM</th>
                <th>Skor Akhir</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rankings as $ranking)
                <tr>
                    <td>{{ $ranking->rank }}</td>
                    <td>{{ $ranking->participant->nama_lengkap }}</td>
                    <td>{{ $ranking->participant->nim }}</td>
                    <td>{{ number_format($ranking->final_score, 3) }}</td>
                    <td class="{{ $ranking->rank <= $scholarship->quota ? 'lulus' : 'tidak' }}">
                        {{ $ranking->rank <= $scholarship->quota ? 'Lulus' : 'Tidak Lulus' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
