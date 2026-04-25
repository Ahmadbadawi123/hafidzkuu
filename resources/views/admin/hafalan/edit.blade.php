<h2>Edit Nilai</h2>

<form action="{{ route('hafalan.update', $data->id) }}" method="POST">
@csrf
@method('PUT')

<input type="number" name="naghom" value="{{ $data->naghom }}"><br><br>
<input type="number" name="adab" value="{{ $data->adab }}"><br><br>
<input type="number" name="kelancaran" value="{{ $data->kelancaran }}"><br><br>
<input type="number" name="tajwid" value="{{ $data->tajwid }}"><br><br>
<input type="number" name="makhroj" value="{{ $data->makhroj }}"><br><br>
<input type="number" name="nilai" value="{{ $data->nilai }}"><br><br>

<button type="submit">Update</button>
</form>