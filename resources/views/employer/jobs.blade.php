<!DOCTYPE html>
<html>
<head>
<title>My Jobs</title>
</head>
<body>

<h2>My Posted Jobs</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<a href="/employer/job/create">Post New Job</a>

<table border="1" cellpadding="8">
<tr>
    <th>Title</th>
    <th>Location</th>
    <th>Salary</th>
    <th>Last Date</th>
    <th>Applicants</th>
</tr>

@foreach($jobs as $job)
<tr>
    <td>{{ $job->title }}</td>
    <td>{{ $job->location }}</td>
    <td>{{ $job->salary }}</td>
    <td>{{ $job->last_date }}</td>
    <td>
        <a href="/employer/job/{{ $job->id }}/applicants">
            View Applicants
        </a>
    </td>
</tr>
@endforeach
</table>

<br>
<a href="/employer/dashboard">Back to Dashboard</a>

</body>
</html>
