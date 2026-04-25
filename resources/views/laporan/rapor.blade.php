<h2>RAPOR</h2>

Nama: {{ $siswa->nama }} <br>
NIS: {{ $siswa->nis }} <br>
Kelas: {{ $siswa->kelas }}

<table border="1">
@foreach($hafalan as $h)
<tr>
    <td>{{ $h->surat }}</td>
    <td>{{ $h->naghom }}</td>
</tr>
@endforeach
</table>