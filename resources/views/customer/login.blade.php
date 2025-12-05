<!doctype html>
<html>
<head>
<title>Customer Login</title>
</head>
<body>

<h2>Customer Login / Register</h2>

<form method="POST" action="{{ route('customer.doLogin') }}">
@csrf

<input type="text" name="name" placeholder="Full Name" required><br><br>

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="text" name="mobile" placeholder="Phone Number" required><br><br>

<select name="state" required>
    <option value="">Select State</option>
    <option value="Rajasthan">Rajasthan</option>
    <option value="Delhi">Delhi</option>
    <option value="MP">Madhya Pradesh</option>
</select><br><br>

<select name="city" required>
    <option value="">Select City</option>
    <option value="Jaipur">Jaipur</option>
    <option value="Delhi">Delhi</option>
    <option value="Indore">Indore</option>
</select><br><br>

<textarea name="address" placeholder="Full Address" required></textarea><br><br>

<button type="submit">Submit</button>
</form>

</body>
</html>
