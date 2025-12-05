<h2>Select Pickup Date & Time</h2>

<form method="POST" action="/address">
@csrf

<input type="date" name="pickup_date" required><br><br>
<input type="time" name="pickup_time" required><br><br>

<button>Continue</button>
</form>
