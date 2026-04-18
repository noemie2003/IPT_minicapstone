<!DOCTYPE html>
<html>
<head>
    <title>Volunteer Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
        }

        .stats {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .stat {
            display: table-cell;
            width: 33%;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }

        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #3498db;
        }

        .stat-label {
            font-size: 11px;
            color: #7f8c8d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-completed {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .image {
            width: 50px;
            height: 50px;
            border-radius: 4px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #7f8c8d;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <h1>Volunteer Management Report</h1>

    <div class="stats">
        <div class="stat">
            <div class="stat-number">{{ $volunteers->count() }}</div>
            <div class="stat-label">Total Volunteers</div>
        </div>
        <div class="stat">
            <div class="stat-number">{{ number_format($volunteers->sum('hours_contributed'), 1) }}</div>
            <div class="stat-label">Total Hours</div>
        </div>
        <div class="stat">
            <div class="stat-number">{{ $volunteers->where('status', 'completed')->count() }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Volunteer</th>
                <th>Opportunity</th>
                <th>Organization</th>
                <th>Status</th>
                <th>Hours</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            @foreach($volunteers as $vol)
            <tr>
                <td>{{ $vol->user->name ?? 'N/A' }}</td>
                <td>{{ $vol->serviceOpportunity->title ?? 'N/A' }}</td>
                <td>{{ $vol->serviceOpportunity->organization->name ?? 'N/A' }}</td>
                <td><span class="status status-{{ strtolower($vol->status) }}">{{ ucfirst($vol->status) }}</span></td>
                <td>{{ number_format($vol->hours_contributed ?? 0, 1) }}</td>
                <td>
                    @if($vol->image)
                        <img src="{{ Storage::url($vol->image) }}" class="image">
                    @else
                        No image
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }} | VolunteerHub System
    </div>
</body>
</html>
