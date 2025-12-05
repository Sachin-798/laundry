@extends('layouts.superadmin')

@section('content')

<h2>Create Admin</h2>

<form method="POST" action="{{ route('superadmin.admins.store') }}">
@csrf

<input type="text" name="name" placeholder="Name" required><br><br>

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<input type="password" name="password_confirmation" placeholder="Confirm Password" required><br><br>

<button>Create Admin</button>

</form>

@endsection
