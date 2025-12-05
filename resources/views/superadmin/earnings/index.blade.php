@extends('layouts.superadmin')

@section('content')
<h2>💰 Earnings Dashboard</h2>

<div style="display:flex; gap:20px; margin-bottom:25px;">
    <div class="box">
        <h3>Total Earnings</h3>
        <p>₹ {{ $totalEarnings }}</p>
    </div>

    <div class="box">
        <h3>Today's Earnings</h3>
        <p>₹ {{ $todayEarnings }}</p>
    </div>

    <div class="box">
        <h3>This Month</h3>
        <p>₹ {{ $monthlyEarnings }}</p>
    </div>
</div>

<h3>Admin Wise Earnings</h3>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>Admin</th>
        <th>Total Income</th>
        <th>Commission</th>
    </tr>

    @foreach($adminWiseIncome as $row)
    <tr>
        <td>{{ $row->admin->name ?? 'N/A' }}</td>
        <td>₹ {{ $row->total_income }}</td>
        <td>₹ {{ $row->total_commission }}</td>
    </tr>
    @endforeach
</table>
@endsection
