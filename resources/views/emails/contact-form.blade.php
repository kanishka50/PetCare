<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Form Message</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #374151; max-width: 570px; margin: 0 auto; padding: 20px; background-color: #f3f4f6;">
    <!-- Header -->
    <div style="background-color: #EF4444; padding: 25px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="color: #ffffff; margin: 0; font-size: 18px; font-weight: bold;">{{ config('app.name') }}</h1>
    </div>

    <!-- Content -->
    <div style="background-color: #ffffff; padding: 32px; border: 1px solid #e5e7eb; border-top: none; border-radius: 0 0 8px 8px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);">
        <!-- Title -->
        <h2 style="color: #111827; font-size: 18px; font-weight: bold; margin: 0 0 20px 0;">New Contact Form Message</h2>

        <!-- Subject -->
        <div style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 12px; text-transform: uppercase; margin: 0 0 5px 0;">Subject</p>
            <p style="font-size: 15px; font-weight: 600; color: #111827; margin: 0;">{{ $contactSubject }}</p>
        </div>

        <!-- Contact Details -->
        <div style="margin-bottom: 20px;">
            <p style="color: #6b7280; font-size: 12px; text-transform: uppercase; margin: 0 0 12px 0;">Contact Details</p>

            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 6px 0; color: #6b7280; width: 80px; font-size: 14px;">Name:</td>
                    <td style="padding: 6px 0; font-weight: 500; color: #111827; font-size: 14px;">{{ $name }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #6b7280; font-size: 14px;">Email:</td>
                    <td style="padding: 6px 0; font-weight: 500; color: #111827; font-size: 14px;">
                        <a href="mailto:{{ $email }}" style="color: #EF4444; text-decoration: none;">{{ $email }}</a>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #6b7280; font-size: 14px;">Phone:</td>
                    <td style="padding: 6px 0; font-weight: 500; color: #111827; font-size: 14px;">{{ $phone }}</td>
                </tr>
            </table>
        </div>

        <!-- Message -->
        <div style="margin-bottom: 25px;">
            <p style="color: #6b7280; font-size: 12px; text-transform: uppercase; margin: 0 0 10px 0;">Message</p>
            <div style="background-color: #fef2f2; padding: 16px; border-radius: 6px; border-left: 4px solid #EF4444;">
                <p style="margin: 0; white-space: pre-wrap; color: #374151; font-size: 14px; line-height: 1.6;">{{ $messageContent }}</p>
            </div>
        </div>

        <!-- Reply Button -->
        <div style="text-align: center;">
            <a href="mailto:{{ $email }}?subject=Re: {{ $contactSubject }}"
               style="display: inline-block; background-color: #EF4444; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px;">
                Reply to {{ $name }}
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div style="padding: 20px; text-align: center;">
        <p style="margin: 0; color: #9ca3af; font-size: 12px;">
            This message was sent from the contact form on your website.
        </p>
        <p style="margin: 10px 0 0 0; color: #9ca3af; font-size: 12px;">
            © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </p>
    </div>
</body>
</html>
