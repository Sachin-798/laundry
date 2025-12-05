@extends('layouts.superadmin')

@section('content')

<h2>All Admins</h2>

@if(session('success'))
<div style="background:#d1fae5;padding:10px;margin-bottom:10px;color:#065f46">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('superadmin.admins.create') }}">+ Add New Admin</a>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Action</th>
</tr>

@foreach($admins as $admin)
<tr>
    <td>{{ $admin->id }}</td>
    <td>{{ $admin->name }}</td>
    <td>{{ $admin->email }}</td>
    <td>
        <form method="POST" action="{{ route('superadmin.admins.delete',$admin->id) }}">
            @csrf
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection
