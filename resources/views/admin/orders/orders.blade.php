@extends('layouts.admin')

@section('content')

<h2>All Orders</h2>

@if(session('success'))
<div style="background:#d1fae5;color:#065f46;padding:10px;margin-bottom:10px">
    {{ session('success') }}
</div>
@endif

<table border="1" cellpadding="8" cellspacing="0" width="100%">

<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Mobile</th>
    <th>Address</th>
    <th>Total</th>
    <th>Status</th>
    <th>Action</th>
</tr>

@foreach($orders as $o)
<tr>
    <td>{{ $o->id }}</td>

    <td>{{ optional($o->customer)->name ?? 'No Name' }}</td>

    <td>{{ optional($o->customer)->mobile ?? '-' }}</td>

    <td>{{ optional($o->customer)->address ?? '-' }}</td>

    <td>₹ {{ $o->total }}</td>

    <td><b>{{ strtoupper($o->status) }}</b></td>

    <td>
        <a href="{{ route('admin.orders.show', $o->id) }}">View</a>

        <br>
        <small>RAW: {{ $o->status }}</small><br>
        <small>LOWER: {{ strtolower(trim($o->status)) }}</small>

        @if(strtolower(trim($o->status)) === 'pending')
        <br><br>
        <form style="display:inline" method="POST" action="{{ route('admin.orders.accept', $o->id) }}">
            @csrf
            <button type="submit">Accept</button>
        </form>

        <form style="display:inline" method="POST" action="{{ route('admin.orders.reject', $o->id) }}">
            @csrf
            <button type="submit">Reject</button>
        </form>
        @endif

    </td>
</tr>
@endforeach

</table>

@endsection
