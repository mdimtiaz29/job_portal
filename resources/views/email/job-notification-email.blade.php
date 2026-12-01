<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Job Application</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1f2937;">
    
    <!-- Outer Wrapper -->
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f3f4f6; padding: 40px 16px;">
        <tr>
            <td align="center">
                
                <!-- Main Email Card -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);">
                    
                    <!-- Top Brand Header -->
                    <tr>
                        <td style="background-color: #2563eb; padding: 28px 32px; text-align: left;">
                            <span style="display: inline-block; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: #bfdbfe; margin-bottom: 6px;">
                                New Application Alert
                            </span>
                            <h1 style="margin: 0; font-size: 22px; font-weight: 700; color: #ffffff; line-height: 1.3;">
                                {{ data_get($mailData, 'job.title', 'Job Position') }}
                            </h1>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">
                            <p style="margin: 0 0 16px; font-size: 16px; line-height: 1.5; color: #111827;">
                                Hello <strong>{{ data_get($mailData, 'employer.name', 'Employer') }}</strong>,
                            </p>
                            <p style="margin: 0 0 24px; font-size: 15px; line-height: 1.6; color: #4b5563;">
                                You have received a new application for the <strong>{{ data_get($mailData, 'job.title', 'Job Position') }}</strong> position. Here is a summary of the candidate's contact details:
                            </p>

                            <!-- Applicant Details Card -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 28px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <p style="margin: 0 0 14px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                                            Applicant Details
                                        </p>

                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #64748b; width: 30%;">
                                                    Full Name
                                                </td>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 600; color: #0f172a; text-align: right;">
                                                    {{ data_get($mailData, 'user.name', 'N/A') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #64748b;">
                                                    Email Address
                                                </td>
                                                <td style="padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 600; color: #2563eb; text-align: right;">
                                                    @if ($applicantEmail = data_get($mailData, 'user.email'))
                                                        <a href="mailto:{{ $applicantEmail }}" style="color: #2563eb; text-decoration: none;">
                                                            {{ $applicantEmail }}
                                                        </a>
                                                    @else
                                                        Not provided
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0 0; font-size: 14px; color: #64748b;">
                                                    Mobile Number
                                                </td>
                                                <td style="padding: 8px 0 0; font-size: 14px; font-weight: 600; color: #0f172a; text-align: right;">
                                                    @if ($applicantMobile = data_get($mailData, 'user.mobile'))
                                                        <a href="tel:{{ $applicantMobile }}" style="color: #0f172a; text-decoration: none;">
                                                            {{ $applicantMobile }}
                                                        </a>
                                                    @else
                                                        Not provided
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Call to Action Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/my-job/' . data_get($mailData, 'employer.id')) }}" style="display: inline-block; background-color: #2563eb; color: #ffffff; font-size: 15px; font-weight: 600; text-decoration: none; padding: 12px 28px; border-radius: 6px;">
    Review Application
</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 32px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #6b7280; line-height: 1.5;">
                                You received this email because you posted a job listing on <strong>{{ config('app.name') }}</strong>.<br>
                                Log in to your employer dashboard to accept or decline this candidate.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>