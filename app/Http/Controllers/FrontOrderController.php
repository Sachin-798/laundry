<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class FrontOrderController extends Controller
{
    // CUSTOMER ORDER SUBMIT
    public function store(Request $request)
    {
        Order::create([
            'customer_name' => $request->name,
            'mobile' => $request->mobile,
            'address' => $request->address,
            'pickup_date' => $request->pickup_date,
            'items' => json_encode($request->items),
            'status' => 'pending'
        ]);

        return redirect('/')->with('success','Order submitted successfully');
    }
}
