<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Project Consultation Enquiry — CasaVee Interiors</title>
</head>
<body style="margin: 0; padding: 32px 16px; background-color: #f1ede4; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #0f0e0d;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width: 640px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e2ddd3;">
        <tr>
            <td style="background-color: #0f0e0d; padding: 28px 32px; border-bottom: 2px solid #cda67b;">
                <p style="margin: 0; font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase; color: #cda67b;">
                    CasaVee Interiors &bull; Client Enquiry &amp; Booking
                </p>
                <h1 style="margin: 8px 0 0; font-size: 22px; font-weight: 500; color: #ffffff;">
                    New Project Enquiry from {{ $enquiry['full_name'] }}
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 32px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; font-size: 14px;">
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459; width: 40%;">Full Name</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; font-weight: 600;">{{ $enquiry['full_name'] }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Email Address</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">
                            <a href="mailto:{{ $enquiry['email'] }}" style="color: #0f0e0d; text-decoration: underline;">{{ $enquiry['email'] }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">WhatsApp Number</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['whatsapp'] }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Country &amp; City</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['location'] }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Consultation Format</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; font-weight: 600;">
                            {{ $enquiry['consultation_type'] === 'online' ? 'Online Consultation' : 'In-Person Consultation' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Type of Project</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['project_type'] ?: 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Property Type</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['property_type'] ?: 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Approximate Space Size</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['space_size'] ?: 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Estimated Budget</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['budget'] ?: 'Not specified' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8; color: #6e6459;">Expected Commencement Date</td>
                        <td style="padding: 10px 0; border-bottom: 1px solid #ebe5d8;">{{ $enquiry['commencement_date'] ?: 'Not specified' }}</td>
                    </tr>
                </table>

                <div style="margin-top: 24px; padding: 20px; background-color: #f8f6f1; border-left: 3px solid #cda67b;">
                    <p style="margin: 0 0 8px; font-size: 11px; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; color: #6e6459;">
                        Client's Vision &amp; Project Description
                    </p>
                    <p style="margin: 0; font-size: 14px; line-height: 1.7; white-space: pre-line; color: #0f0e0d;">{{ $enquiry['vision'] }}</p>
                </div>
            </td>
        </tr>
        <tr>
            <td style="background-color: #f8f6f1; padding: 18px 32px; font-size: 12px; color: #6e6459; border-top: 1px solid #ebe5d8;">
                Sent from the CasaVee Interiors website contact &amp; consultation form.
            </td>
        </tr>
    </table>
</body>
</html>
