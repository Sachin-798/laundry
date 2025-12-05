<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Order;
use App\Models\Service;
use App\Models\Payment;
use App\Models\Customer;
use App\Models\Notification;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    // ========================= DASHBOARD =============================

    public function dashboard()
    {
        $totalCustomers = User::where('role', 'customer')->count();
        $totalOrders = Order::count();
        $totalAdmins = User::where('role', 'admin')->count();

        $todayPickup = Order::whereDate('created_at', today())
                            ->where('status', 'pending')
                            ->count();

        $pendingWork = Order::whereIn('status', ['accepted', 'in-progress'])->count();

        // Orders last 7 days
        $ordersChart = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->pluck('total', 'date');

        // Income last 7 days
        $incomeChart = Payment::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(amount) as total_income')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->pluck('total_income', 'date');

        // ⭐ Dashboard ke liye Admin list (required for notifications card)
        $admins = User::where('role', 'admin')->get();

        return view('superadmin.dashboard', compact(
            'totalCustomers',
            'totalOrders',
            'totalAdmins',
            'todayPickup',
            'pendingWork',
            'ordersChart',
            'incomeChart',
            'admins'
        ));
    }

    // ========================= ADMINS =============================

    public function admins()
    {
        $admins = User::where('role','admin')->orderBy('created_at','desc')->get();
        return view('superadmin.admins.index', compact('admins'));
    }

    public function createAdmin()
    {
        return view('superadmin.admins.create');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
        ]);

        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'admin',
        ]);

        return redirect()->route('superadmin.admins.index')->with('success','Admin created.');
    }

    public function deleteAdmin($id)
    {
        $admin = User::where('role','admin')->findOrFail($id);
        $admin->delete();
        return back()->with('success','Admin deleted.');
    }

    // ========================= CUSTOMERS =============================

    public function customers()
    {
        $customers = Customer::orderBy('created_at', 'desc')->get();
        return view('superadmin.customers', compact('customers'));
    }

    // ========================= ORDERS =============================

    public function orders()
    {
        $orders = Order::with('customer')->latest()->get();
        return view('superadmin.orders.index', compact('orders'));
    }
    public function reports() 
    {
         // placeholder 
         return view('superadmin.reports'); }
         
        

    // ========================= EARNINGS =============================

    public function earnings()
    {
        $totalEarnings = Payment::sum('amount');
        $todayEarnings = Payment::whereDate('created_at', today())->sum('amount');
        $monthlyEarnings = Payment::whereMonth('created_at', date('m'))->sum('amount');

        // IMPORTANT FIX: payments table me admin_id hona chahiye
        $adminWiseIncome = Payment::select(
            'admin_id',
            DB::raw('SUM(admin_earning) as total_income'),
            DB::raw('SUM(commission) as total_commission')
        )
        ->groupBy('admin_id')
        ->with(['admin'])  // relation fix
        ->get();

        return view('superadmin.earnings.index', compact(
            'totalEarnings',
            'todayEarnings',
            'monthlyEarnings',
            'adminWiseIncome'
        ));
    }

    // ========================= NOTIFICATIONS =============================

    public function notifications()
    {
        $admins = User::where('role', 'admin')->get();

        $notifications = Notification::with('admin')->latest()->get();

        return view('superadmin.notifications.index', compact('admins', 'notifications'));
    }

    public function sendNotification(Request $request)
    {
        $request->validate([
            'admin_id' => 'required',
            'title' => 'required',
            'message' => 'required',
        ]);

        Notification::create([
            'admin_id' => $request->admin_id,
            'title' => $request->title,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Notification Sent!');
    }

    // ========================= SYSTEM SETTINGS =============================

    public function updateSettings(Request $request)
    {
        $settings = Setting::first();

        $settings->update([
            'order_alerts' => $request->order_alerts == 1 ? 1 : 0
        ]);

        return back()->with('success', 'Settings Updated!');
    }

    // New Order + Auto Alert
    public function storeOrder(Request $request)
    {
        $order = Order::create([
            'admin_id' => $request->admin_id,
            // other columns here...
        ]);

        if (Setting::first()->order_alerts == 1) {
            Notification::create([
                'admin_id' => $order->admin_id,
                'title'    => 'New Order Assigned',
                'message'  => 'You have received a new order #' . $order->id
            ]);
        }

        return back()->with('success', 'Order Created & Notification Sent');
    }
}
