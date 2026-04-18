<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Appointment Request</title>
</head>
<body style="margin:0; padding:0; background:#f6f7f8; font-family:Arial, sans-serif; color:#283138;">
    <div style="max-width:680px; margin:0 auto; padding:24px;">
        <div style="background:#ffffff; border:1px solid #e5e7eb; border-radius:8px; overflow:hidden;">
            <div style="background:#57aa46; color:#ffffff; padding:18px 22px;">
                <h1 style="margin:0; font-size:22px; line-height:1.3;">New Appointment Request</h1>
            </div>

            <div style="padding:22px;">
                <p style="margin:0 0 16px;">A new appointment request has been submitted from the Fit2Wellness website.</p>

                <table style="width:100%; border-collapse:collapse; border:1px solid #e5e7eb;">
                    <tbody>
                        <tr>
                            <th style="width:32%; text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Name</th>
                            <td style="padding:12px; border:1px solid #e5e7eb;">{{ $appointment->name }}</td>
                        </tr>
                        <tr>
                            <th style="text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Email</th>
                            <td style="padding:12px; border:1px solid #e5e7eb;">
                                <a href="mailto:{{ $appointment->email }}" style="color:#57aa46;">{{ $appointment->email }}</a>
                            </td>
                        </tr>
                        <tr>
                            <th style="text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Phone</th>
                            <td style="padding:12px; border:1px solid #e5e7eb;">{{ $appointment->phone ?: 'Not provided' }}</td>
                        </tr>
                        <tr>
                            <th style="text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Date</th>
                            <td style="padding:12px; border:1px solid #e5e7eb;">{{ optional($appointment->date)->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <th style="text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Time</th>
                            <td style="padding:12px; border:1px solid #e5e7eb;">{{ $appointment->time }}</td>
                        </tr>
                        <tr>
                            <th style="text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Subject</th>
                            <td style="padding:12px; border:1px solid #e5e7eb;">{{ $appointment->subject }}</td>
                        </tr>
                        <tr>
                            <th style="text-align:left; padding:12px; border:1px solid #e5e7eb; background:#f9fafb;">Message</th>
                            <td style="padding:12px; border:1px solid #e5e7eb; white-space:pre-line;">{{ $appointment->message }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
