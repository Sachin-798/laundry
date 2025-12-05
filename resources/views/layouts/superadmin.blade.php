<!DOCTYPE html>
<html>
<head>
    <title>Super Admin Panel</title>
    <style>
        body{
            margin:0;
            font-family: Arial,sans-serif;
            background:#f3f4f6;
        }
        .header{
            background:#111827;
            color:white;
            padding:15px;
            font-size:20px;
        }
        .layout{
            display:flex;
        }
        .sidebar{
            width:230px;
            min-height:100vh;
            background:#1f2933;
            color:white;
        }
        .sidebar a{
            display:block;
            color:white;
            padding:12px;
            text-decoration:none;
            border-bottom:1px solid #374151;
        }
        .sidebar a:hover{
            background:#374151;
        }
        .content{
            padding:20px;
            flex:1;
        }
        .footer{
            background:#e5e7eb;
            padding:10px;
            text-align:center;
            font-size:13px;
        }

        /* Notification settings (custom design) */
        .card{
            background:white;
            padding:15px;
            box-shadow:0 2px 5px rgba(0,0,0,.1);
            border-radius:8px;
            margin-bottom:20px;
        }
        .btn{
            padding:10px 15px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        .btn-success{
            background:#10b981;
            color:white;
        }
        .form-control{
            width:100%;
            padding:8px;
            margin-top:5px;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="header">
    SUPER ADMIN PANEL
</div>

<div class="layout">

    <div class="sidebar">
        <a href="{{ route('superadmin.dashboard') }}">Dashboard</a>
        <a href="{{ route('superadmin.admins.index') }}">Admins</a>
        <a href="{{ route('superadmin.customers') }}">Customers</a>
        <a href="{{ route('superadmin.orders.index') }}">Orders</a>
        <a href="{{ route('superadmin.services.index') }}">Services</a>
        <a href="{{ route('superadmin.categories.index') }}">Categories</a>
        <a href="{{ route('superadmin.earnings.index') }}">Earnings</a>
        <a href="{{ route('superadmin.reports') }}">Reports</a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
           Logout
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
        </form>
    </div>

    <div class="content">

        {{-- NOTIFICATION SETTINGS SHOULD BE HERE --}}
        <div class="card">
            <h3>System Notification Settings</h3>

            <form action="{{ route('superadmin.settings.update') }}" method="POST">
                @csrf

                <label>Order Alerts:</label>
                <select name="order_alerts" class="form-control">
                    <option value="1" {{ \App\Models\Setting::first()->order_alerts == 1 ? 'selected' : '' }}>ON</option>
                    <option value="0" {{ \App\Models\Setting::first()->order_alerts == 0 ? 'selected' : '' }}>OFF</option>

                </select>

                <button class="btn btn-success">Update</button>
            </form>
        </div>

        {{-- MAIN PAGE CONTENT --}}
        @yield('content')

    </div>

</div>

<div class="footer">
    © {{ date('Y') }} Laundry Super Admin Panel
</div>

</body>
</html>
