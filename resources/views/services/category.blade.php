<form method="GET" action="{{ route('step.items') }}">
<input type="hidden" name="service_id" value="{{ request('service_id') }}">

<label><input type="radio" name="category" value="men" required> Men</label><br>
<label><input type="radio" name="category" value="women"> Women</label><br>
<label><input type="radio" name="category" value="kids"> Kids</label><br>
<label><input type="radio" name="category" value="home"> Home Care</label><br>

<button>Continue</button>
</form>
