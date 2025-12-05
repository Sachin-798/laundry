@extends('layouts.superadmin')

@section('content')

<h1>System Reports</h1>

<div style="margin-top:15px">

    {{-- Users Report --}}
    <div class="box">
        <h2>Admins</h2>
        <p>Total Admin Users</p>
        <b>{{ \App\Models\User::where('role','admin')->count() }}</b>
    </div>

    <div class="box">
        <h2>Customers</h2>
        <p>Total Customers</p>
        <b>{{ \App\Models\User::where('role','customer')->count() }}</b>
    </div>

    {{-- Orders Report --}}
    <div class="box">
        <h2>Total Orders</h2>
        <p>All System Orders</p>
        <b>{{ \App\Models\Order::count() }}</b>
    </div>

    {{-- Services --}}
    <div class="box">
        <h2>Services</h2>
        <p>Available Services</p>
        <b>{{ \App\Models\Service::count() }}</b>
    </div>

</div>

<hr>

<h2>Order Summary</h2>

<table border="1" width="100%" cellpadding="8" cellspacing="0">
<tr style="background:#e5e7eb">
    <th>Status</th>
    <th>Total Orders</th>
</tr>

<tr>
    <td>Pending</td>
    <td>{{ \App\Models\Order::where('status','pending')->count() }}</td>
</tr>

<tr>
    <td>Accepted</td>
    <td>{{ \App\Models\Order::where('status','accepted')->count() }}</td>
</tr>

<tr>
    <td>Rejected</td>
    <td>{{ \App\Models\Order::where('status','rejected')->count() }}</td>
</tr>

<tr>
    <td>Completed</td>
    <td>{{ \App\Models\Order::where('status','completed')->count() }}</td>
</tr>

</table>

<hr>

<h2>Income Report (Basic)</h2>

<table border="1" cellpadding="8" width="100%">
<tr style="background:#e5e7eb">
    <th>Total Revenue</th>
</tr>
<tr>
    <td>₹ {{ \App\Models\Order::sum('total') }}</td>
</tr>
</table>

@endsection
