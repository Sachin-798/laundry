<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <style>
        body{margin:0;font-family:Arial;background:#f4f6f9;}
        .header{height:60px;background:#1565c0;color:white;padding:15px;font-size:20px;}
        .layout{display:flex;}
        .sidebar{width:220px;background:#222d32;color:white;min-height:100vh;}
        .sidebar a{display:block;padding:12px;color:white;text-decoration:none;border-bottom:1px solid #333;}
        .sidebar a:hover{background:#1a2226;}
        .content{padding:20px;flex:1;}
        .box{width:200px;background:white;padding:15px;margin:15px;display:inline-block;
             box-shadow:0 0 5px #ccc;text-align:center;}
        .footer{background:#ddd;padding:10px;text-align:center;font-size:13px;}
    </style>
</head>
<body>

<div class="header">
    Laundry Admin Panel
</div>

<div class="layout">

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.customers') }}">Customers</a>
        <a href="{{ route('admin.orders') }}">Orders</a>
       
        <a href="#">Logout</a>
    </div>

    <!-- Page Content -->
    <div class="content">
        @yield('content')
    </div>

</div>

<div class="footer">
    © {{ date('Y') }} Laundry Management System
</div>

</body>
</html>
