<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;

class FrontController extends Controller
{
    public function index(){
        $services = Service::all();
        return view('frontend.home', compact('services'));
    }

    public function category(){
        return view('services.category');
    }

    public function pickup(){
        return view('services.pickup');
    }

    public function address(Request $request){

        // ✅ pickup date session me store kar rahe
        session(['pickup_date' => $request->pickup_date]);

        return view('services.address');
    }

    public function products(){
        return view('services.products');
    }

    public function wash(){
        return view('services.wash');
    }

    public function storeOrder(Request $request){

        // ✅ Validation
        $request->validate([
            'name' => 'required|string',
            'mobile' => 'required|string',
            'address' => 'required|string',
        ]);

        // ✅ Customer create/update
        $customer = Customer::updateOrCreate(
            ['mobile' => $request->mobile],
            [
                'admin_id' => 1,
                'name' => $request->name,
                'address' => $request->address,
                'status' => 'active'
            ]
        );

        // ✅ Order create
        $order = Order::create([
            'admin_id' => 1,
            'customer_id' => $customer->id,

            // snapshot data (important)
            'customer_name' => $request->name,
            'mobile' => $request->mobile,
            'address' => $request->address,

            'pickup_date' => session('pickup_date'),
            'category' => $request->category ?? null,
            'service_id' => $request->service_id ?? null,

            'items' => json_encode($request->items ?? []),

            'total' => 0,
            'status' => 'pending',
        ]);

        return redirect('/')->with('success', 'Order submitted successfully. Order ID: '.$order->id);
    }
}
