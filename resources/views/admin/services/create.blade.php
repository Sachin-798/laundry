@extends('layouts.admin')

@section('content')
<h2>Add New Service</h2>

<form method="POST" action="/admin/services/store" enctype="multipart/form-data">
@csrf

<input type="text" name="title" placeholder="Service Name" required><br><br>

<textarea name="description" placeholder="Service Details" required></textarea><br><br>

<input type="file" name="image" required><br><br>

<button>Add Service</button>

</form>
@endsection