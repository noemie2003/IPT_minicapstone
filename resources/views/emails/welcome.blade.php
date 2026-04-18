<!DOCTYPE html>
<html>
<head>
    <title>Welcome to VolunteerHub</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 20px; text-align: center; border-radius: 10px 10px 0 0; color: white;">
        <h1 style="margin: 0; font-size: 32px;">Welcome to VolunteerHub! 🎉</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">You're ready to make a difference!</p>
    </div>

    <div style="background: white; padding: 40px 30px; border-radius: 0 0 10px 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <h2 style="color: #333; font-size: 24px; margin-bottom: 20px;">Hello {{ $user->name }}!</h2>

        <p>Thank you for joining VolunteerHub. Your account is now active and ready to use:</p>

        <div style="background: #f8f9ff; padding: 20px; border-left: 5px solid #667eea; margin: 30px 0; border-radius: 5px;">
            <h3 style="margin-top: 0; color: #667eea;">Your Account Details</h3>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Dashboard:</strong> <a href="{{ config('app.url') }}/dashboard" style="color: #667eea; text-decoration: none; font-weight: bold;">Login Now</a></p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
            <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px;">
                <i style="font-size: 48px; margin-bottom: 10px; display: block;" class="fas fa-users"></i>
                <h4 style="margin: 0 0 10px 0;">Manage Volunteers</h4>
                <p style="margin: 0; opacity: 0.9; font-size: 14px;">Track hours, status, images</p>
            </div>

            <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 10px;">
                <i style="font-size: 48px; margin-bottom: 10px; display: block;" class="fas fa-calendar-check"></i>
                <h4 style="margin: 0 0 10px 0;">Opportunities</h4>
                <p style="margin: 0; opacity: 0.9; font-size: 14px;">Create & assign opportunities</p>
            </div>

            <div style="text-align: center; padding: 20px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 10px;">
                <i style="font-size: 48px; margin-bottom: 10px; display: block;" class="fas fa-file-pdf"></i>
                <h4 style="margin: 0 0 10px 0;">Reports</h4>
                <p style="margin: 0; opacity: 0.9; font-size: 14px;">Generate PDF reports</p>
            </div>
        </div>

        <div style="text-align: center; padding: 30px; background: #f8f9fa; border-radius: 10px; margin: 30px 0;">
            <p style="margin: 0 0 20px 0; font-size: 16px;">Need help getting started?</p>
            <a href="{{ config('app.url') }}/dashboard" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);">
                Go to Dashboard
            </a>
        </div>

        <p style="text-align: center; color: #666; font-size: 14px; margin-top: 40px;">
            Best regards,<br>
            <strong>The VolunteerHub Team</strong>
        </p>
    </div>
</body>
</html>

