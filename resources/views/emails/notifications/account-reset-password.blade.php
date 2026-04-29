{{-- Password reset — inline styles + tables. Data from UserResetPassword / AccountUpdateNotification / preview. --}}
@php
    $broker = config('auth.defaults.passwords');
    $expireMins = isset($expiresInMinutes) ? (int) $expiresInMinutes : (int) config('auth.passwords.'.$broker.'.expire', 60);
    $salutationName = isset($userName) && $userName !== null && trim((string) $userName) !== '' ? trim((string) $userName) : 'there';
    $appName = $appName ?? config('app.name');
    $brandDisplay = strtolower(explode(' ', trim((string) $appName))[0] ?: 'bylaa');
    $supportAddr = $supportEmail ?? 'support@bylaa.com';
    $supportMailto = 'mailto:'.$supportAddr;
    $fbUrl = $socialFacebookUrl ?? '#';
    $igUrl = $socialInstagramUrl ?? '#';
    $twUrl = $socialTwitterUrl ?? '#';
    $copyrightYear = (int) date('Y');
    $brandShortUpper = strtoupper(explode(' ', trim((string) $appName))[0] ?: 'BYLAA');
    $supportPhoneDisplay = $supportPhone ?? env('SUPPORT_PHONE', '+971 50 000 0000');
    $supportPhoneTelHref = $supportPhoneTel ?? env('SUPPORT_PHONE_TEL', 'tel:+971500000000');
    $whatsappHref = $whatsappSupportUrl ?? env('WHATSAPP_SUPPORT_URL', 'https://wa.me/971500000000');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Reset your password — {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        /* Contact strip: 3-across from 768px; stack one row each on narrow screens. */
        @media only screen and (max-width: 767px) {
            td.account-reset-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.account-reset-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.account-reset-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.account-reset-contact-grid td.account-reset-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#EEF0F6; font-family:'Inter', Helvetica, Arial, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#EEF0F6; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:32px 12px; margin:0; vertical-align:top;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:10px; border:1px solid #E5E7EB; overflow:hidden;">

                    {{-- Brand header --}}
                    <tr>
                        <td align="center" style="padding:40px 32px 20px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" width="120" height="40" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:140px; max-width:100%; height:auto; margin:0 auto; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; color:#1F2937;" />
                        </td>
                    </tr>

                    {{-- Heading + sub --}}
                    <tr>
                        <td align="center" style="padding:8px 32px 4px 32px; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:25px; font-weight:600; line-height:1.3; text-align:center; color:#3F3F3F;">Reset Your Password</h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 40px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; line-height:1.5; text-align:center; color:#6D6D6D;">We received a request to reset your {{ $brandDisplay }} account password.</p>
                        </td>
                    </tr>

                    {{-- Salutation + copy --}}
                    <tr>
                        <td style="padding:0 32px 40px 32px; margin:0; vertical-align:top;">
                            <p style="margin:auto; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; width:87%; font-size:16px; font-weight:500; line-height:1.6; text-align:left; color:#6D6D6D;">Hello <strong style="color:#383838; font-weight:600; font-size:16px;">{{ $salutationName }}</strong>, <br>
                                We received a request to reset the password for your {{ $brandDisplay }} account associated with this email address. If you made this request, click the button below to create a new password:</p>
                        </td>

                    </tr>

                    {{-- CTA --}}
                    <tr>
                        <td align="center" style="padding:0 32px 15px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; margin:0 auto;">
                                <tr>
                                    <td align="center" style="border-radius:8px; background-color:#7B7BFF; mso-padding-alt:0;">
                                        <a href="{{ $resetUrl ?? $actionUrl ?? '#' }}" target="_blank" rel="noopener noreferrer" style="display:inline-block; width:290px; padding:12px 40px; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:17px; font-weight:600; line-height:1.25; text-align:center; text-decoration:none; color:#FFFFFF; border-radius:5px; letter-spacing:0.02em;">Reset Password</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Expiration --}}
                    <tr>
                        <td align="center" style="padding:0 32px 24px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; line-height:1.5; text-align:center; color:#6E7D8A;">This reset link expires in {{ $expireMins }} {{ $expireMins === 1 ? 'minute' : 'minutes' }}.</p>
                        </td>
                    </tr>

                    {{-- Security box --}}
                    <tr>
                        <td style="padding:0 32px 15px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:90%; margin:0 auto; border-collapse:collapse; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td align="center" style="padding:18px 20px; margin:0; vertical-align:top;">
                                        <p style="margin:0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:12px; font-weight:500; line-height:1.6; text-align:center; color:#8596A6;">If you did not request a password reset, you can safely ignore this email. Your password will remain unchanged and your account stays secure.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact row (email / phone / WhatsApp) — responsive stack on small screens --}}
                    <tr>
                        <td class="account-reset-contact-outer" style="padding:4px 24px 8px 24px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-reset-contact-grid" style="width:90%; margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td class="account-reset-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 0 8px 6px; vertical-align:middle;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse;">
                                            <tr>
                                                <td valign="middle" style="padding:0 4px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/mail.png') }}" width="28" height="28" alt="" style="display:block; border:0; outline:none; width:19px; height:14px;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportMailto }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportAddr }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="account-reset-contact-col" width="34%" align="center" valign="middle" style="width:30%; padding:8px 0; vertical-align:middle;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/call.png') }}" width="28" height="28" alt="" style="display:block; border:0; outline:none; width:20px; height:20px;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportPhoneTelHref }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportPhoneDisplay }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="account-reset-contact-col" width="33%" align="center" valign="middle" style="width:30%; padding:8px 0; vertical-align:middle;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/whatsapp.png') }}" width="28" height="28" alt="" style="display:block; border:0; outline:none; width:23px; height:23px;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">WhatsApp Support</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Support --}}
                    <tr>
                        <td align="center" style="padding:0 32px 16px 32px; margin:0; vertical-align:top;">
                            <p style="margin:12px 0 0 0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif;  font-size:15px; line-height:1.5; color:#8596A6; text-align:center;">Need help? <a href="{{ $supportMailto }}" style="color:#FF7262; font-weight:500; font-size:15px; text-decoration:none; font-family:'Inter', Helvetica, Arial, sans-serif;">Contact Support</a></p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 50px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0 0 12px 0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; line-height:1.6; color:#8596A6; text-align:center;">
                                <a href="{{ $fbUrl }}" style="color:#8596A6; text-decoration:none; margin:0 8px; font-family:'Inter', Helvetica, Arial, sans-serif;">Facebook</a>
                                <a href="{{ $igUrl }}" style="color:#8596A6; text-decoration:none; margin:0 8px; font-family:'Inter', Helvetica, Arial, sans-serif;">Instagram</a>
                                <a href="{{ $twUrl }}" style="color:#8596A6; text-decoration:none; margin:0 8px; font-family:'Inter', Helvetica, Arial, sans-serif;">Twitter</a>
                            </p>
                            <p style="margin:0; padding:0; font-family:'Inter', Helvetica, Arial, sans-serif; font-size:13px; line-height:1.4; color:#8596A6; text-align:center;">&copy; {{ $brandShortUpper }} {{ $copyrightYear }}. All Rights Reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
