<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;


class AdminController extends Controller
{
    public function dashboard()
    {
        $data = [
            'totalCustomers' => Customer::count(),
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status','pending')->count(),
            'totalServices' => Service::count()
        ];
        

        

        return view('admin.dashboard', $data);
    }
    public function orders(){
            $orders = Order::with('customer')->latest()->get();
             return view('admin.orders.orders', compact('orders'));
          }

          public function customers()
{
    $customers = Customer::orderBy('created_at', 'desc')->get();
    return view('admin.customers', compact('customers'));
}

public function notifications()
{
    $notifications = Notification::where('admin_id', auth()->id())
        ->orderBy('id', 'desc')
        ->get();

    return view('admin.notifications.index', compact('notifications'));
}

}


