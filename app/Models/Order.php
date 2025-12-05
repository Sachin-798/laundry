<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'admin_id',
    'customer_id',
    'service_id',
    'category',
    'pickup_date',
    'customer_name',
    'mobile',
    'address',
    'items',
    'total',
    'status'];

    public function customer(){
        return $this->belongsTo(Customer::class);
    }

    public function items(){
        return $this->hasMany(OrderItem::class);
    }

    public function payment(){
        return $this->hasOne(Payment::class);
    }
    
}
