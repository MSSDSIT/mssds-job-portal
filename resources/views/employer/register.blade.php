<!DOCTYPE html>
<html>
<head>
    <title>Employer Registration - MSSDS Job Portal</title>
</head>
<body>

<h2>Employer Registration</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/employer/register" enctype="multipart/form-data">
@csrf

<input type="text" name="company_name" placeholder="Company Name"><br><br>
<input type="text" name="contact_person" placeholder="Contact Person"><br><br>
<input type="email" name="email" placeholder="Email"><br><br>
<input type="text" name="phone" placeholder="Phone"><br><br>
<input type="text" name="empanelment_id" placeholder="Empanelment ID"><br><br>

<label>Upload Empanelment Document:</label><br>
<input type="file" name="document"><br><br>

<button type="submit">Register</button>

</form>

</body>
</html>
