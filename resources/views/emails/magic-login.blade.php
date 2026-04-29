{{-- Magic link login — two-card HTML email; inline styles. Data from MagicLoginLinkMail / preview. --}}
@php
    $salutationName = isset($userName) && $userName !== null && trim((string) $userName) !== '' ? trim((string) $userName) : 'there';
    $appName = $appName ?? config('app.name');
    $brandDisplay = strtolower(explode(' ', trim((string) $appName))[0] ?: 'bylaa');
    $brandShortUpper = strtoupper(explode(' ', trim((string) $appName))[0] ?: 'BYLAA');
    $supportAddr = $supportEmail ?? env('MAIL_SUPPORT_EMAIL', 'support@bylaa.com');
    $supportMailto = 'mailto:'.$supportAddr;
    $supportPhoneDisplay = $supportPhone ?? env('SUPPORT_PHONE', '+971 50 000 0000');
    $supportPhoneTelHref = $supportPhoneTel ?? env('SUPPORT_PHONE_TEL', 'tel:+971500000000');
    $whatsappHref = $whatsappSupportUrl ?? env('WHATSAPP_SUPPORT_URL', 'https://wa.me/971500000000');
    $fbUrl = $socialFacebookUrl ?? (env('SOCIAL_FACEBOOK_URL') ?: '#');
    $igUrl = $socialInstagramUrl ?? (env('SOCIAL_INSTAGRAM_URL') ?: '#');
    $twUrl = $socialTwitterUrl ?? (env('SOCIAL_TWITTER_URL') ?: '#');
    $copyrightYear = (int) date('Y');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Your sign-in link — {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        /* Contact strip: 3-across from 768px; stack email / phone / WhatsApp on narrow screens. */
        @media only screen and (max-width: 767px) {
            td.magic-login-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.magic-login-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.magic-login-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.magic-login-contact-grid td.magic-login-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F8FAFC; font-family:'Inter', Arial, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F8FAFC; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:24px 12px 32px 12px; margin:0; vertical-align:top;">

                {{-- CARD 1: Action --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px; border:1px solid #E2E8F0; overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:36px 32px 8px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" width="200" height="48" alt="{{ ucfirst($brandDisplay) }}" style="display:block; border:0; outline:none; text-decoration:none; width:145px; height:40px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                            <p style="margin:10px 0 0 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:13px; font-weight:500; letter-spacing:0.12em; line-height:1.5; color:#9CA3AF; text-align:center; text-transform:uppercase;">FAST &bull; SECURE &bull; PASSWORDLESS LOGIN</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 16px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/magic-link.png') }}" width="240" height="160" alt="" style="display:block; border:0; outline:none; text-decoration:none;  width:130px; height:130px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:12px; color:#64748B;" />
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 8px 32px; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:25px; font-weight:700; line-height:1.35; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">📑 LOGIN WITH A MAGIC LINK</h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 20px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; width:80%; font-size:17px; font-weight:500; line-height:1.5; text-align:center; color:#6E7D8A;">Click the secure button below to instantly sign in to your {{ ucfirst($brandDisplay) }} account.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 10px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:500; line-height:1.6; text-align:left; color:#6E7D8A;">Hello <strong style="color:#383838; font-weight:600; font-size:16px;">{{ $salutationName }}</strong>, <br>
                                We received a request to sign in to your {{ ucfirst($brandDisplay) }} account using a magic link. This secure link lets you log in instantly without needing your password.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 10px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; height:1px; line-height:1px; border-top:1px solid #E7E7E7; font-size:0;">&nbsp;</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:32px 32px 24px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td align="center" style="padding:0; margin:0; vertical-align:top;">
                                        <a href="{{ $actionUrl }}" target="_blank" rel="noopener noreferrer" style="display:block; width:85%; padding:14px 24px; font-family:'Inter', Arial, sans-serif; font-size:18px; font-weight:600; line-height:1.25; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; letter-spacing:0.05em; text-transform:uppercase; box-sizing:border-box;">LOG IN NOW</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:10px 32px 25px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse;  border:1px solid #FFBB5D; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:12px 10px; margin:0; vertical-align:top; font-family:'Inter', Arial, sans-serif; font-size:15px; font-weight:500; line-height:1.5; text-align:center; color:#FF7262;">⏰ This magic link will expire in {{ $expiresInMinutes }} {{ (int) $expiresInMinutes === 1 ? 'minute' : 'minutes' }} for your security.</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 30px 32px; margin:0; vertical-align:top; text-align:center;">
                            <p style="margin:0 0 20px 0; padding:0; font-family:'Inter', Arial, sans-serif; text-align:center; font-size:14px; line-height:1.5; color:#6E7D8A;">If you did not request this login, you can safely ignore this email.</p>
                            <p style="margin:0 0 14px 0; padding:0; font-family:'Inter', Arial, sans-serif; text-align:center; font-size:14px; line-height:1.5; color:#6E7D8A;">If the button doesn&rsquo;t work, copy and paste this secure link into your browser:</p>
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#F4F5FF;  border-radius:5px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:12px 14px; margin:0; font-family:'Inter', Arial, sans-serif, monospace; font-size:15px; line-height:1.45; word-break:break-all; color:#6E7D8A;">{{ $actionUrl }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                {{-- Gap between cards --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                    <tr>
                        <td style="height:16px; line-height:16px; font-size:16px; mso-line-height-rule:exactly;">&nbsp;</td>
                    </tr>
                </table>

                {{-- CARD 2: Features + footer --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px; border:1px solid #E2E8F0; overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:60px 32px 50px 32px; margin:0; vertical-align:top;">
                            <h2 style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:23px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">WHY USE MAGIC LINK LOGIN?</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 24px 8px 24px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td width="50%" style="width:50%; padding:0 6px 12px 0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:16px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/key.png') }}" width="200" height="48" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 4px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">NO PASSWORD</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:400; line-height:1.45; color:#6E7D8A;">No need to remember complex keys.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="width:50%; padding:0 0 12px 6px; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:16px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/security.png') }}" width="200" height="48" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 4px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">FAST &amp; SECURE</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:400; line-height:1.45; color:#6E7D8A;">Encrypted, one-time access.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%" style="width:50%; padding:0 6px 0 0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:16px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/hand.png') }}" width="200" height="48" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 4px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">ONE-CLICK</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:400; line-height:1.45; color:#6E7D8A;">Sign in instantly via your inbox.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="width:50%; padding:0 0 0 6px; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:16px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/verify.png') }}" width="200" height="48" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 4px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">VERIFIED</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:400; line-height:1.45; color:#6E7D8A;">Protected verification link.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact row (email / phone / WhatsApp) — placeholders; responsive stack on small screens --}}
                    <tr>
                        <td class="magic-login-contact-outer" style="padding:32px 32px 0 32px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="magic-login-contact-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td class="magic-login-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/mail.png') }}" width="24" height="18" alt="" style="display:block; border:0; outline:none; width:19px; height:14px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:8px; color:#4E4F50;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportMailto }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportAddr }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="magic-login-contact-col" width="34%" align="center" valign="middle" style="width:34%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/call.png') }}" width="20" height="20" alt="" style="display:block; border:0; outline:none; width:20px; height:20px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:8px; color:#4E4F50;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportPhoneTelHref }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportPhoneDisplay }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="magic-login-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/whatsapp.png') }}" width="24" height="24" alt="" style="display:block; border:0; outline:none; width:24px; height:24px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:8px; color:#4E4F50;" />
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

                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding:24px 32px 28px 32px; margin:0; vertical-align:top; ">
                            <p style="margin:10px 0 4px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:15px; line-height:1.5; color:#8596A6; text-align:center;">Need help with your promotion? </p>
                            <a href="{{ $supportMailto }}" style="color:#FF7262; font-weight:500; font-size:15px; text-decoration:none; font-family:'Inter', Arial, sans-serif;">{{ $supportAddr }}</a>
                            <p style="margin:16px 0 12px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:13px; line-height:1.6; color:#9CA3AF; text-align:center;">
                                <a href="{{ $fbUrl }}" style="color:#8596A6; text-decoration:none;font-size:15px;  margin:0 8px; font-family:'Inter', Arial, sans-serif;">Facebook</a>
                                <a href="{{ $igUrl }}" style="color:#8596A6; text-decoration:none;font-size:15px;  margin:0 8px; font-family:'Inter', Arial, sans-serif;">Instagram</a>
                                <a href="{{ $twUrl }}" style="color:#8596A6; text-decoration:none;font-size:15px;  margin:0 8px; font-family:'Inter', Arial, sans-serif;">Twitter</a>
                            </p>
                            <p style="margin:20px 0 0 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:13px; line-height:1.4; color:#8596A6; text-align:center;">&copy; {{ $brandShortUpper }} {{ $copyrightYear }}. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>
