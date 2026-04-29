@php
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

    $name = isset($userName) && trim((string) ($userName ?? '')) !== '' ? trim((string) $userName) : 'Member';
    $activated = isset($activatedOn) && trim((string) ($activatedOn ?? '')) !== '' ? trim((string) $activatedOn) : '—';
    $validUntil = isset($validUntilDate) && trim((string) ($validUntilDate ?? '')) !== ''
        ? trim((string) $validUntilDate)
        : (isset($expiresOn) && trim((string) ($expiresOn ?? '')) !== '' ? trim((string) $expiresOn) : '—');
    $amount = isset($amountPaid) && trim((string) ($amountPaid ?? '')) !== '' ? trim((string) $amountPaid) : '—';
    $payMethod = isset($paymentMethod) && trim((string) ($paymentMethod ?? '')) !== '' ? trim((string) $paymentMethod) : '—';
    $txId = isset($transactionId) && trim((string) ($transactionId ?? '')) !== '' ? trim((string) $transactionId) : '—';
    $planNameDisplay = isset($planName) && trim((string) ($planName ?? '')) !== '' ? trim((string) $planName) : 'PRO MEMBER';
    $planStatusDisplay = isset($planStatusLabel) && trim((string) ($planStatusLabel ?? '')) !== '' ? trim((string) $planStatusLabel) : 'Active';
    $postUrl = $postAdUrl ?? $actionUrl ?? url('/post');
    $benefitsButtonUrl = $exploreBenefitsUrl ?? $benefitsUrl ?? $actionUrl ?? url('/my-account');
@endphp
{{-- Account upgraded / subscription — inline styles + tables. --}}
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Your account has been upgraded — {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        @media only screen and (min-width: 768px) {
            .subscription-created-btn-primary,
            .subscription-created-btn-secondary {
                font-size: 18px !important;
                line-height: 1.2 !important;
            }
        }

        /* Benefit grid: 2×2 from 768px up; stack one card per row on narrow screens. */
        @media only screen and (max-width: 767px) {
            td.subscription-benefits-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.subscription-benefit-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            table.subscription-benefits-grid tr:last-child td.subscription-benefit-col:last-child {
                padding-bottom: 0 !important;
            }

            table.subscription-benefit-card {
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
            }

            td.subscription-created-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.subscription-created-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.subscription-created-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.subscription-created-contact-grid td.subscription-created-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F8FAFC; font-family:'Inter', Arial, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F8FAFC; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:24px 12px; margin:0; vertical-align:top;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px; border:1px solid #E2E8F0; overflow:hidden;">

                    <tr>
                        <td align="center" style="padding:32px 32px 8px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" alt="{{ ucfirst($brandDisplay) }}" style="display:block; border:0; outline:none; text-decoration:none; width:140px; height:40px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                            <p style="margin:10px 0 0 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:14px; font-weight:500; letter-spacing:0.1em; line-height:1.5; color:#8596A6; text-align:center; text-transform:uppercase;">PROMOTE FASTER. SELL SMARTER.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:20px 32px 20px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/subscription.png') }}" width="220" height="200" alt="" style="display:block; border:0; outline:none; text-decoration:none;  width:120px; height:120px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:12px; color:#64748B;" />
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 10px 32px; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:25px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">YOUR ACCOUNT HAS BEEN UPGRADED!</h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 24px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:16px; font-weight:500; line-height:1.5; text-align:center; color:#6E7D8A;">Congratulations! Your {{ ucfirst($brandDisplay) }} account is now upgraded and premium features are ready to use.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 20px 24px 20px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:20px 20px 10px 20px; margin:0; vertical-align:top;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:13px; font-weight:500; line-height:1.3; color:#6E7D8A; text-transform:uppercase; letter-spacing:0.05em;">MEMBER NAME</p>
                                        <p style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:17px; font-weight:600; line-height:1.3; color:#4E4F50;">{{ $name }}</p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 20px 20px 20px; margin:0; vertical-align:top;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:13px; font-weight:500; line-height:1.3; color:#6E7D8A; text-transform:uppercase; letter-spacing:0.05em;">NEW PLAN</p>
                                        <p style="margin:0; padding:0; line-height:1.4;">
                                            <span style="font-family:'Inter', Arial, sans-serif; font-size:17px; font-weight:600; line-height:1.3; color:#4E4F50; vertical-align:middle; text-transform:uppercase;">{{ $planNameDisplay }}</span>
                                            <span style="display:inline-block; margin-left:6px; padding:3px 8px; background-color:#D1FAE5; color:#11A96F; font-family:'Inter', Arial, sans-serif; font-size:12px; font-weight:600; line-height:1.2; border:1px solid #0BC47D; border-radius:999px; text-transform:capitalize; vertical-align:middle;">{{ $planStatusDisplay }}</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 20px 20px 20px; margin:0; border-top:1px solid #E7E7E7; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="width:50%; padding:5px 8px 0 0; vertical-align:top; font-family:'Inter', Arial, sans-serif; font-size:15px;  line-height:1.5;">
                                                    <span style="font-weight:500; color:#6E7D8A;">Activated On</span><br />
                                                    <span style="color:#3F3F3F; font-weight:600; font-size:16px;">{{ $activated }}</span>
                                                </td>
                                                <td style="width:50%; text-align:right; padding:5px 0 0 0; vertical-align:top; font-family:'Inter', Arial, sans-serif; font-size:15px;  line-height:1.5;">
                                                    <span style="font-weight:500; color:#6E7D8A;">Valid Until</span><br />
                                                    <span style="color:#3F3F3F; font-weight:600; font-size:16px;">{{ $validUntil }}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:30px 32px 40px 32px; margin:0; vertical-align:top;">
                            <h2 style="margin:0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:23px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">YOU NOW GET ACCESS TO:</h2>
                        </td>
                    </tr>
                    <tr>
                        <td class="subscription-benefits-outer" style="padding:0 24px 8px 24px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="subscription-benefits-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td class="subscription-benefit-col" width="48%" style="width:48%; padding:0 6px 12px 0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="subscription-benefit-card" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:14px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/CHART.png') }}" width="200" height="48" alt="{{ ucfirst($brandDisplay) }}" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 2px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase;">HIGHER VISIBILITY</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:500; line-height:1.45; color:#6E7D8A;">Get noticed by 10x more buyers.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="subscription-benefit-col" width="48%" style="width:48%; padding:0 0 12px 6px; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="subscription-benefit-card" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:14px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                   <img src="{{ asset('assets/web/images/badgee.png') }}" width="200" height="48" alt="{{ ucfirst($brandDisplay) }}" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 2px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase;">PRIORITY PLACEMENT</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:500; line-height:1.45; color:#6E7D8A;">Stay at the top of search results.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="subscription-benefit-col" width="48%" style="width:48%; padding:0 6px 0 0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="subscription-benefit-card" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:14px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/BOLT.png') }}" width="200" height="48" alt="{{ ucfirst($brandDisplay) }}" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 2px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase;">FASTER SELLING</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:500; line-height:1.45; color:#6E7D8A;">Professional tools for quicker deals.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="subscription-benefit-col" width="48%" style="width:48%; padding:0 0 0 6px; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="subscription-benefit-card" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:14px; margin:0; font-family:'Inter', Arial, sans-serif; text-align:left;">
                                                    <img src="{{ asset('assets/web/images/paint.png') }}" width="200" height="48" alt="{{ ucfirst($brandDisplay) }}" style="display:block; border:0; outline:none; text-decoration:none; width:25px; height:25px; margin:0 0 10px 0; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                                                    <p style="margin:0 0 2px 0; padding:0; font-size:15px; font-weight:600; line-height:1.25; color:#3F3F3F; text-transform:uppercase;">AD POSTING LIMITS</p>
                                                    <p style="margin:0; padding:0; font-size:13px; font-weight:500; line-height:1.45; color:#6E7D8A;">Increased capacity for your ads.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px 32px 40px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#ECFEFF; background-image:linear-gradient(90deg, #E6F0FF 0%,  #D9F2F6 100%); background-repeat:no-repeat; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:16px 18px; margin:0; font-family:'Inter', Arial, sans-serif;font-size:16px; font-weight:500; line-height:1.55; text-align:center; color:#6E7D8A;">
                                        <span style="font-size:16px; vertical-align:middle;">⭐</span>
                                        <span style="color:#6E7D8A;"> Your upgraded account helps you reach more buyers and grow faster on {{ ucfirst($brandDisplay) }}.</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 40px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="width:48%; padding:0 6px 0 0; vertical-align:top; text-align:center;" width="48%" align="center">
                                        <a href="{{ $postUrl }}" target="_blank" rel="noopener noreferrer" class="subscription-created-btn-primary" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 10px; font-family:'Inter', Arial, sans-serif; font-size:11px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; box-sizing:border-box; letter-spacing:0.04em; text-transform:uppercase;">POST NEW AD</a>
                                    </td>
                                    <td style="width:48%; padding:0 0 0 6px; vertical-align:top; text-align:center;" width="48%" align="center">
                                        <a href="{{ $benefitsButtonUrl }}" target="_blank" rel="noopener noreferrer" class="subscription-created-btn-secondary" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 10px; font-family:'Inter', Arial, sans-serif; font-size:11px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#445F77; background-color:#F4F5FF; border-radius:5px; box-sizing:border-box; letter-spacing:0.04em; text-transform:uppercase;">EXPLORE MY BENEFITS</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 28px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0 0 12px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:16px; font-weight:600; line-height:1.3; color:#4E4F50; text-align:left; text-transform:uppercase; letter-spacing:0.05em;">BILLING SUMMARY</p>
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;  border-top:1px solid #E7E7E7;">
                                <tr>
                                    <td style="padding:12px 0;font-family:'Inter', Arial, sans-serif; font-size:15px; color:#8596A6; text-align:left;">Amount Paid</td>
                                    <td align="right" style="padding:12px 0;  font-family:'Inter', Arial, sans-serif; font-size:15px; font-weight:600; color:#4E4F50; text-align:right;">{{ $amount }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0; font-family:'Inter', Arial, sans-serif; font-size:15px; color:#8596A6; text-align:left;">Payment Method</td>
                                    <td align="right" style="padding:12px 0; font-family:'Inter', Arial, sans-serif; font-size:15px; font-weight:600; color:#4E4F50; text-align:right;">{{ $payMethod }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0 16px 0; border-bottom:1px solid #E7E7E7; font-family:'Inter', Arial, sans-serif; font-size:15px; color:#8596A6; text-align:left;">Transaction ID</td>
                                    <td align="right" style="padding:12px 0; border-bottom:1px solid #E7E7E7;  font-family:'Inter', Arial, sans-serif; font-size:15px; font-weight:600; color:#4E4F50; text-align:right;">{{ $txId }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact row (email / phone / WhatsApp) — placeholders; responsive stack on small screens --}}
                    <tr>
                        <td class="subscription-created-contact-outer" style="padding:8px 32px 0 32px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="subscription-created-contact-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td class="subscription-created-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
                                    <td class="subscription-created-contact-col" width="34%" align="center" valign="middle" style="width:34%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
                                    <td class="subscription-created-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
