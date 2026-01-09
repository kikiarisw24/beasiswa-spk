@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Hasil Ranking Beasiswa</h3>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Ranking</th>
                    <th>Nama Peserta</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ranking as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $row['participant']->nama }}</td>
                        <td>{{ number_format($row['score'], 4) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
