<!DOCTYPE html>
<html>
<head>
    <title>Admin - Employer Approvals</title>
</head>
<body>

<h2>Employer Registrations</h2>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8">
<tr>
    <th>Company</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
</tr>

@foreach($employers as $emp)
<tr>
    <td>{{ $emp->company_name }}</td>
    <td>{{ $emp->contact_person }}</td>
    <td>{{ $emp->email }}</td>
    <td>{{ $emp->status }}</td>
    <td>
        @if($emp->status == 'pending')
            <a href="/admin/employer/approve/{{ $emp->id }}">Approve</a> |
            <a href="/admin/employer/reject/{{ $emp->id }}">Reject</a>
        @else
            —
        @endif
    </td>
</tr>
@endforeach

</table>

</body>
</html>
