<h1>Volunteers Report</h1>
<table border="1">
    <tr>
        <th>User</th>
        <th>Opportunity</th>
        <th>Organization</th>
        <th>Hours</th>
        <th>Status</th>
    </tr>
    @foreach($volunteers as $vol)
    <tr>
        <td>{{ $vol->user->name }}</td>
        <td>{{ $vol->serviceOpportunity->title }}</td>
        <td>{{ $vol->serviceOpportunity->organization->name }}</td>
        <td>{{ $vol->hours_contributed }}</td>
        <td>{{ $vol->status }}</td>
    </tr>
    @endforeach
</table>

