@extends('layouts.superadmin')

@section('content')

<h2>All Customers</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">

<tr style="background:#eee;font-weight:bold">
    <td>ID</td>
    <td>Name</td>
    <td>Mobile</td>
    <td>Email</td>
    <td>Address</td>
    <td>Status</td>
    <td>Joined</td>
</tr>

@foreach($customers as $c)
<tr>
    <td>{{ $c->id }}</td>
    <td>{{ $c->name }}</td>
    <td>{{ $c->mobile }}</td>
    <td>{{ $c->email ?? '-' }}</td>
    <td>{{ $c->address }}</td>
    <td>
        @if($c->status == 'active')
            <span style="color:green">LOGGED IN</span>
        @else
            {{ strtoupper($c->status) }}
        @endif
    </td>
    <td>{{ $c->created_at->format('d M Y') }}</td>
</tr>
@endforeach

</table>

@endsection
