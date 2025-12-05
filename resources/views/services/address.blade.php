<h2>Enter Full Address</h2>

<form method="POST" action="{{ route('order.store') }}">
    @csrf

    <input type="hidden" name="pickup_date" value="{{ request('pickup_date') }}">

    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="text" name="mobile" placeholder="Mobile Number" required><br><br>
    <input type="text" name="address" placeholder="Full Address" required><br><br>

    <button>Submit Order</button>
</form>
