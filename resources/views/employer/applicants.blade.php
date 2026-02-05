<!DOCTYPE html>
<html>
<head>
<title>Job Applicants</title>
</head>
<body>

<h2>Applicants for: {{ $job->title }}</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Resume</th>
</tr>

@foreach($applications as $app)
<tr>
    <td>{{ $app->name }}</td>
    <td>{{ $app->email }}</td>
    <td>{{ $app->phone }}</td>
    <td>
        @if($app->resume)
            <a href="{{ asset('storage/'.$app->resume) }}" target="_blank">
                Download Resume
            </a>
        @else
            No Resume
        @endif
    </td>
</tr>
@endforeach

</table>

<br>
<a href="/employer/jobs">Back to Jobs</a>

</body>
</html>
