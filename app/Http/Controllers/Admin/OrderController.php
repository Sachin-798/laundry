<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class OrderController extends Controller
{
    // list all orders (or filter pending)
    public function index(){
        $orders = Order::with('customer')->orderBy('created_at','desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    // show single order and items
    public function show($id){
        $order = Order::with(['customer','items','payment'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // accept order -> status to accepted (admin can then add items)
   public function accept($id)
{
    $order = Order::with('customer')->findOrFail($id);

    // ✅ Order status update
    $order->status = 'accepted';
    $order->save();

    // ✅ Customer status update (check added)
    if($order->customer){
        $order->customer->status = 'active';
        $order->customer->save();
    }

    return back()->with('success', 'Order accepted successfully.');
}


    // reject order
    public function reject($id)
{
    $order = Order::with('customer')->findOrFail($id);

    // order status
    $order->status = 'rejected';
    $order->save();

    // customer safe check
    if($order->customer){
        $order->customer->status = 'rejected';
        $order->customer->save();
    }

    return back()->with('success','Order rejected successfully.');
}


    // add order items (array of items) and update total
    public function addItems(Request $request, $id){
        $request->validate([
            'items' => 'required|array',
            'items.*.cloth' => 'required|string',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|integer|min:0',
        ]);

        $order = Order::findOrFail($id);

        // delete old items (if any) and re-add — optional
        $order->items()->delete();

        $total = 0;
        foreach($request->items as $it){
            $sub = $it['qty'] * $it['price'];
            $total += $sub;
            OrderItem::create([
                'order_id' => $order->id,
                'cloth' => $it['cloth'],
                'qty' => $it['qty'],
                'price' => $it['price'],
            ]);
        }

        $order->total = $total;
        $order->status = 'processing'; // after items added
        $order->save();

        return back()->with('success','Items saved and total updated: '.$total);
    }

    // mark completed and create payment record
    public function complete(Request $request, $id){
        $order = Order::findOrFail($id);

        // create or update payment
        $payment = $order->payment;
        if(!$payment){
            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total,
                'status' => 'paid', // or unpaid depending on workflow
            ]);
        } else {
            $payment->amount = $order->total;
            $payment->status = 'paid';
            $payment->save();
        }

        $order->status = 'completed';
        $order->save();

        return back()->with('success','Order marked completed and payment recorded.');
    }
}
