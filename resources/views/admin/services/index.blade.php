@extends('layouts.admin')

@section('content')
<h2>All Services</h2>

@if(session('success'))
  <p>{{ session('success') }}</p>
@endif

<a href="/admin/services/create">Add New Service</a>

<table border="1">
  <tr>
    <th>Image</th>
    <th>Name</th>
    <th>Details</th>
    <th>Action</th>
  </tr>

  @foreach($services as $service)
  <tr>
    <td><img src="/{{ $service->image }}" width="80"></td>
    <td>{{ $service->title }}</td>
    <td>{{ $service->description }}</td>
    <td>
      <a href="/admin/services/delete/{{ $service->id }}">Delete</a>
    </td>
  </tr>
  @endforeach

</table>
@endsection