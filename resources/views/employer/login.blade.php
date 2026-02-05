<!DOCTYPE html>
<html>
<head>
<title>Employer Login</title>
</head>
<body>

<h2>Employer Login</h2>

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif

<form method="POST" action="/employer/login">
@csrf

<input type="email" name="email" placeholder="Email"><br><br>
<input type="password" name="password" placeholder="Password"><br><br>

<button type="submit">Login</button>

</form>

</body>
</html>
