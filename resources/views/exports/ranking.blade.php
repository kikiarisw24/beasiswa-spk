<table>
    <thead>
        <tr>
            <th>Rank</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Beasiswa</th>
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
                <td>{{ $ranking->scholarship->name }}</td>
                <td>{{ $ranking->final_score }}</td>
                <td>
                    {{ $ranking->rank <= $ranking->scholarship->quota ? 'Lulus' : 'Tidak Lulus' }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
