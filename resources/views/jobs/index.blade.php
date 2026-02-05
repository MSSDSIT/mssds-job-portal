<!DOCTYPE html>
<html>
<head>
<title>MSSDS Job Listings</title>
</head>
<body>

<h2>Available Jobs</h2>

@foreach($jobs as $job)
<div style="border:1px solid #ccc; padding:10px; margin:10px">

<h3>{{ $job->title }}</h3>
<p><b>Location:</b> {{ $job->location }}</p>
<p><b>Salary:</b> {{ $job->salary }}</p>

<a href="/job/{{ $job->id }}">View & Apply</a>

</div>
@endforeach

</body>
</html>
