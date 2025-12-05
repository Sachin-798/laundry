@extends('layouts.admin')

@section('content')

<h1>Dashboard</h1>

<div class="box">
    <h2>Total Customers</h2>
    <p>{{ $totalCustomers }}</p>
</div>

<div class="box">
    <h2>Total Orders</h2>
    <p>{{ $totalOrders }}</p>
</div>

<div class="box">
    <h2>Pending Orders</h2>
    <p>{{ $pendingOrders }}</p>
</div>

<div class="box">
    <h2>Total Services</h2>
    <p>{{ $totalServices }}</p>
</div>

@endsection
