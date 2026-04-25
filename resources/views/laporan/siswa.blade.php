@foreach($siswa as $s)
<tr>
    <td>{{ $s->nama }}</td>
    <td>{{ $s->nis }}</td>
    <td>{{ $s->kelas }}</td>
    <td>
        <a href="{{ route('laporan.rapor', $s->id) }}" class="btn btn-sm btn-success">
    Lihat Rapor
</a>
    </td>
</tr>
@endforeach