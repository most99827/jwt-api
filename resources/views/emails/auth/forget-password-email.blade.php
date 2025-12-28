<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password Email</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table align="center" width="100%" style="max-width: 600px; margin: auto; background-color: #ffffff; border-spacing: 0; padding: 20px; border: 1px solid #dddddd;">
        <tr>
            <td style="text-align: center; padding: 20px 0;">
                <img src="https://corexc.com/wp-content/uploads/2022/02/CEC_Logo_horizontal_1-copy.jpg" alt="Core Expert" style="max-width: 160px; height: auto;">
            </td>
        </tr>
        <tr>
            <td style="padding: 20px; font-size: 16px; color: #333;">
                <p>Dear {{ $userName }},</p>
                <p>We received a request to reset your password for your account associated with {{ $email }}.</p>
                <p>Your forget password code is {{ $code }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding: 20px; font-size: 12px; color: #777; text-align: center; border-top: 1px solid #dddddd;">
                <p>This is a system-generated message. Do not reply to this message.</p>
                <p>© 2021, Core Experts Consulting. All rights reserved.</p>
            </td>
        </tr>
    </table>
</body>
</html>
