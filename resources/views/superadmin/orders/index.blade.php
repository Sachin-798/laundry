@extends('layouts.superadmin')

@section('content')

<h1>All Orders</h1>

@if(session('success'))
<div style="background:#d1fae5;padding:10px;margin-bottom:10px">
    {{ session('success') }}
</div>
@endif

<table width="100%" border="1" cellpadding="8" cellspacing="0">

<tr style="background:#f3f4f6">
    <th>#</th>
    <th>Customer</th>
    <th>Mobile</th>
    <th>Address</th>
    <th>Total</th>
    <th>Status</th>
    <th>Date</th>
    <th>Action</th>
</tr>

@foreach($orders as $o)
<tr>
    <td>{{ $o->id }}</td>

    <td>{{ optional($o->customer)->name ?? 'N/A' }}</td>

    <td>{{ optional($o->customer)->mobile ?? 'N/A' }}</td>

    <td>{{ optional($o->customer)->address ?? 'N/A' }}</td>

    <td>₹ {{ $o->total }}</td>

    <td>
        <b style="
            color:
            {{ $o->status == 'pending' ? 'orange' :
               ($o->status == 'accepted' ? 'blue' :
               ($o->status == 'completed' ? 'green' : 'red')) }};
        ">
        {{ strtoupper($o->status) }}
        </b>
    </td>

    <td>{{ $o->created_at->format('d M Y') }}</td>

    <td>
        <a href="#" style="color:blue">View</a>

        @if($o->status == 'pending')
        <form method="POST" action="{{ route('admin.orders.accept',$o->id) }}" style="display:inline">
            @csrf
            <button style="background:green;color:white">Accept</button>
        </form>

        <form method="POST" action="{{ route('admin.orders.reject',$o->id) }}" style="display:inline">
            @csrf
            <button style="background:red;color:white">Reject</button>
        </form>
        @endif
    </td>
</tr>
@endforeach

</table>

@endsection
