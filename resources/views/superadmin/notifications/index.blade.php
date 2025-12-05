@extends('layouts.superadmin')

@section('content')

<h2>📢 Send Notification to Admin</h2>

<style>
.box {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 5px #ccc;
    max-width: 600px;
}
</style>

<div class="box">
    @if(session('success'))
        <div style="background:#d1fae5;padding:10px;margin-bottom:10px;border-radius:5px;color:#065f46;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('superadmin.notifications.send') }}" method="POST">
        @csrf
        
        <label>Select Admin:</label>
        <select name="admin_id" class="form-control" required>
            <option value="">-- Select Admin --</option>
            @foreach ($admins as $admin)
                <option value="{{ $admin->id }}">{{ $admin->name }} ({{ $admin->email }})</option>
            @endforeach
        </select>

        <label class="mt-2">Title:</label>
        <input type="text" name="title" class="form-control" required>

        <label class="mt-2">Message:</label>
        <textarea name="message" class="form-control" rows="4" required></textarea>

        <button class="btn btn-primary mt-3">Send Notification</button>
    </form>
</div>

<hr>

<h3 class="mt-4">📜 Sent Notifications History</h3>

@if(isset($notifications) && count($notifications) > 0)
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Admin</th>
                <th>Title</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($notifications as $n)
                <tr>
                    <td>{{ $n->admin->name }}</td>
                    <td>{{ $n->title }}</td>
                    <td>{{ $n->message }}</td>
                    <td>{{ $n->created_at->format('d M, Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No notifications sent yet.</p>
@endif

@endsection
