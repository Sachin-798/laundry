@extends('layouts.admin')

@section('content')
<!doctype html>
<html>
<head><title>Order #{{ $order->id }}</title></head>
<body>
<h2>Order #{{ $order->id }}</h2>
<p>Customer: {{ $order->customer->name }} ({{ $order->customer->mobile }})</p>
<p>Status: {{ $order->status }}</p>

<h3>Items</h3>
@if($order->items->count())
    <ul>
    @foreach($order->items as $it)
        <li>{{ $it->cloth }} - Qty: {{ $it->qty }} - Price: {{ $it->price }}</li>
    @endforeach
    </ul>
    <p>Total: {{ $order->total }}</p>
@else
    <p>No items yet.</p>
@endif

@if($order->status == 'accepted' || $order->status == 'processing' || $order->status == 'pending')
    <h3>Add / Update Items</h3>
    <form method="POST" action="{{ route('admin.orders.addItems', $order->id) }}">
        @csrf
        <div id="items">
            <div>
                <input name="items[0][cloth]" placeholder="Cloth description" required>
                <input name="items[0][qty]" placeholder="Qty" required>
                <input name="items[0][price]" placeholder="Price" required>
            </div>
        </div>
        <button type="button" onclick="addItem()">Add More</button>
        <button>Save Items & Calculate</button>
    </form>
@endif

@if($order->status != 'completed' && $order->items->count())
    <form method="POST" action="{{ route('admin.orders.complete', $order->id) }}">
        @csrf
        <button>Mark as Completed & Record Payment</button>
    </form>
@endif

<script>
let idx = 1;
function addItem(){
    const div = document.createElement('div');
    div.innerHTML = `<input name="items[${idx}][cloth]" placeholder="Cloth description" required>
                     <input name="items[${idx}][qty]" placeholder="Qty" required>
                     <input name="items[${idx}][price]" placeholder="Price" required>`;
    document.getElementById('items').appendChild(div);
    idx++;
}
</script>
</body>
</html>
@endsection