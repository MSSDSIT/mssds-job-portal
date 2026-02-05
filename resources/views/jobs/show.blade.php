<!DOCTYPE html>
<html>
<head>
<title>Job Details</title>
</head>
<body>

<h2>{{ $job->title }}</h2>

<p><b>Sector:</b> {{ $job->sector }}</p>
<p><b>Location:</b> {{ $job->location }}</p>
<p><b>Salary:</b> {{ $job->salary }}</p>
<p><b>Last Date:</b> {{ $job->last_date }}</p>

<p>{{ $job->description }}</p>

<hr>

<h3>Apply for this Job</h3>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/job/apply/{{ $job->id }}" enctype="multipart/form-data">
@csrf

<input type="text" name="name" placeholder="Your Name"><br><br>
<input type="email" name="email" placeholder="Your Email"><br><br>
<input type="text" name="phone" placeholder="Phone Number"><br><br>

<label>Upload Resume:</label><br>
<input type="file" name="resume"><br><br>

<button type="submit">Apply Now</button>

</form>

<br>
<a href="/jobs">Back to Job Listings</a>

</body>
</html>
