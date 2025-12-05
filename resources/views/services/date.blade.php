<form method="POST" action="{{ route('step.address') }}">
@csrf

<h3>Select Pickup Date</h3>

<input type="date" name="pickup_date" required>

<button>Continue</button>
</form>
