@extends('layouts.superadmin')

@section('content')

<h2>📊 System Dashboard</h2>

<style>
.box{
    background:white;
    padding:15px;
    margin:10px 0;
    border-radius:8px;
    box-shadow:0 2px 5px #ccc;
    width:22%;
    text-align:center;
}
.flex-row{
    display:flex;
    justify-content:space-between;
    gap:20px;
}
</style>

<div class="flex-row">
    <div class="box">
        <h3>Total Customers</h3>
        <p>{{ $totalCustomers }}</p>
    </div>

    <div class="box">
        <h3>Total Orders</h3>
        <p>{{ $totalOrders }}</p>
    </div>

    <div class="box">
        <h3>Total Admins</h3>
        <p>{{ $totalAdmins }}</p>
    </div>

    <div class="box">
        <h3>Today's Pickups</h3>
        <p>{{ $todayPickup }}</p>
    </div>

    <div class="box">
        <h3>Pending Work</h3>
        <p>{{ $pendingWork }}</p>
    </div>
</div>

<hr><br>

<h3>📈 Last 7 Days Orders</h3>
<canvas id="ordersChart" height="100"></canvas>

<h3 class="mt-5">💰 Last 7 Days Income</h3>
<canvas id="incomeChart" height="100"></canvas>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Orders chart
    new Chart(document.getElementById('ordersChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($ordersChart->keys()) !!},
            datasets: [{
                label: 'Orders',
                data: {!! json_encode($ordersChart->values()) !!},
                borderWidth: 2
            }]
        }
    });

    // Income chart
    new Chart(document.getElementById('incomeChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($incomeChart->keys()) !!},
            datasets: [{
                label: 'Income',
                data: {!! json_encode($incomeChart->values()) !!},
                borderWidth: 2
            }]
        }
    });
</script>

{{-- NOTIFICATION FORM (OUTSIDE SCRIPT TAG) --}}
<div class="card p-3 mt-4">
    <h4>Send Notification to Admin</h4>

    <form action="{{ route('superadmin.notifications.send') }}" method="POST">
        @csrf
        
        <label>Select Admin:</label>
        <select name="receiver_id" class="form-control">
            @foreach ($admins as $a)
                <option value="{{ $a->id }}">{{ $a->name }} ({{ $a->email }})</option>
            @endforeach
        </select>

        <label class="mt-2">Title:</label>
        <input type="text" name="title" class="form-control">

        <label class="mt-2">Message:</label>
        <textarea name="message" class="form-control"></textarea>

        <button class="btn btn-primary mt-3">Send</button>
    </form>
</div>

@endsection
