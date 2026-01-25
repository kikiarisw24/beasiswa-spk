<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Beasiswa</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        .kop {
            width: 100%;
            border-bottom: 3px solid #000;
            margin-bottom: 15px;
        }

        .kop td {
            vertical-align: middle;
        }

        .logo {
            width: 90px;
        }

        .instansi {
            text-align: center;
        }

        .instansi h1 {
            font-size: 16px;
            margin: 0;
            font-weight: bold;
        }

        .instansi p {
            margin: 2px 0;
            font-size: 11px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px;
        }

        table.data th {
            background: #f0f0f0;
            text-align: center;
        }

        .ttd {
            width: 100%;
            margin-top: 40px;
        }

        .ttd td {
            width: 33%;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- ================= KOP SURAT ================= --}}
    <table class="kop">
        <tr>
            <td width="15%">
                <img src="{{ public_path('images/logo-kampus.png') }}" class="logo">
            </td>
            <td class="instansi">
                <h1>UNIVERSITAS CONTOH INDONESIA</h1>
                <p>Fakultas Teknologi Informasi</p>
                <p>Jl. Pendidikan No. 1, Kota Contoh, Indonesia</p>
                <p>Email: info@universitascontoh.ac.id | Telp: (021) 123456</p>
            </td>
            <td width="15%"></td>
        </tr>
    </table>

    {{-- ================= JUDUL ================= --}}
    <h3 style="text-align:center; margin-bottom:5px;">
        LAPORAN HASIL SELEKSI BEASISWA
    </h3>
    <p style="text-align:center; margin-top:0;">
        Tanggal Cetak: {{ date('d F Y') }}
    </p>

    {{-- ================= TABEL DATA ================= --}}
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
                <th>IPK</th>
                <th>Skor Akhir</th>
                <th>Peringkat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $row)
                <tr>
                    <td align="center">{{ $i + 1 }}</td>
                    <td>{{ $row['nim'] }}</td>
                    <td>{{ $row['nama'] }}</td>
                    <td>{{ $row['prodi'] }}</td>
                    <td align="center">{{ number_format($row['ipk'], 2) }}</td>
                    <td align="center">{{ number_format($row['final_score'], 2) }}</td>
                    <td align="center">{{ $row['rank'] }}</td>
                    <td align="center">{{ $row['status'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ================= TANDA TANGAN ================= --}}
    <table class="ttd">
        <tr>
            <td></td>
            <td></td>
            <td>
                <p>
                    Kota Contoh, {{ date('d F Y') }}<br>
                    Pimpinan Institusi
                </p>

                <br><br>

                {{-- Jika ingin tanda tangan --}}
                <img src="{{ public_path('images/ttd-pimpinan.png') }}" height="60">

                <p>
                    <strong>Dr. Nama Pimpinan</strong><br>
                    NIP. 198001012010011001
                </p>
            </td>
        </tr>
    </table>

</body>

</html>
