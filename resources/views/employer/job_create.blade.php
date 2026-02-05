<!DOCTYPE html>
<html>
<head>
<title>Post Job</title>
</head>
<body>

<h2>Post New Job</h2>

<form method="POST" action="/employer/job/store">
@csrf

<input type="text" name="title" placeholder="Job Title"><br><br>

<input type="text" name="sector" placeholder="Sector / Skill"><br><br>

<input type="text" name="location" placeholder="Location"><br><br>

<input type="text" name="salary" placeholder="Salary Range"><br><br>

<label>Last Date to Apply:</label><br>
<input type="date" name="last_date"><br><br>

<textarea name="description" placeholder="Job Description"></textarea><br><br>

<button type="submit">Post Job</button>

</form>

<br>
<a href="/employer/dashboard">Back to Dashboard</a>

</body>
</html>
