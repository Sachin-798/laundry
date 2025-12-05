<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerAuthController extends Controller
{
    public function showLogin() {
        return view('customer.login');
    }

    public function doLogin(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|digits:10',
            'state' => 'required',
            'city' => 'required',
            'address' => 'required',
        ]);

        $customer = Customer::updateOrCreate(
            ['mobile' => $request->mobile],
            [
                'name' => $request->name,
                'email' => $request->email,
                'state' => $request->state,
                'city' => $request->city,
                'address' => $request->address,
                'status' => 'active',
            ]
            );

          session(['customer_id' => $customer->id]);
          $redirect = session('redirect_after_login', '/');
          session()->forget('redirect_after_login');

          return redirect($redirect)->with('success','Login successful');

    }
}
