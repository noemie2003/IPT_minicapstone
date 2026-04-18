<!DOCTYPE html>
<html>
<head>
    <title>VolunteerHub - Detailed Report</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background: #f4f7fa; padding: 20px; }
        .container { max-width: 700px; margin: 0 auto; background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; padding: 40px 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; font-weight: 700; }
        .header p { margin: 10px 0 0 0; opacity: 0.95; font-size: 16px; }
        .content { padding: 40px 30px; }
        .summary { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; text-align: center; }
        .summary h2 { margin: 0 0 10px 0; font-size: 24px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0; }
        .stat { text-align: center; padding: 20px; background: rgba(255,255,255,0.2); border-radius: 10px; }
        .stat-number { font-size: 32px; font-weight: bold; margin-bottom: 5px; }
        .attachment-notice { background: #fef3c7; border-left: 5px solid #f59e0b; padding: 20px; border-radius: 8px; margin: 30px 0; }
        .btn { display: inline-block; background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: 600; box-shadow: 0 6px 20px rgba(79,70,229,0.4); margin: 20px 0; }
        .footer { background: #1f2937; color: #d1d5db; padding: 30px 30px; text-align: center; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 VolunteerHub Report</h1>
            <p>Complete volunteer statistics & analytics</p>
        </div>

        <div class="content">
            <div class="summary">
                <h2>Total Volunteers: {{ count($volunteers ?? []) }}</h2>
                <p>Generated on {{ date('F d, Y \\a\\t g:i A') }}</p>
            </div>

            <div class="attachment-notice">
                <h3>📎 Report PDF Attached</h3>
                <p>Your complete volunteer report in professional letter format is attached to this email. The PDF contains the exact same detailed information and statistics shown in your dashboard.</p>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ config('app.url') }}/dashboard" class="btn">View Dashboard</a>
                <a href="{{ config('app.url') }}/reports?download=pdf" class="btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">Regenerate PDF</a>
            </div>

            <p style="color: #6b7280; font-style: italic; text-align: center;">
                This email contains the identical report data as your PDF attachment and dashboard view.
            </p>
        </div>

        <div class="footer">
            <p>VolunteerHub Team | Making community service count</p>
            <p><a href="{{ config('app.url') }}" style="color: #9ca3af;">{{ config('app.url') }}</a></p>
        </div>
    </div>
</body>
</html>

