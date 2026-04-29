@php
    $exploreUrl = $listingsUrl ?? $actionUrl ?? route('categoryListing');
    $postAdUrl = $postAdUrl ?? route('post');
    $listing1Url = $listing1Url ?? $exploreUrl;
    $listing2Url = $listing2Url ?? $exploreUrl;
    $listing3Url = $listing3Url ?? $exploreUrl;
    $tip1Url = $tip1Url ?? url('/anti-scam');
    $tip2Url = $tip2Url ?? $exploreUrl;
    $unsubscribeUrl = $unsubscribeUrl ?? url('/my-account/notifications');
    $supportEmail = $supportEmail ?? 'support@bylaa.com';
    $supportHref = 'mailto:' . $supportEmail;
    $supportPhoneDisplay = $supportPhone ?? env('SUPPORT_PHONE', '+971 50 000 0000');
    $supportPhoneTelHref = $supportPhoneTel ?? env('SUPPORT_PHONE_TEL', 'tel:+971500000000');
    $whatsappHref = $whatsappSupportUrl ?? env('WHATSAPP_SUPPORT_URL', 'https://wa.me/971500000000');
    $facebookUrl = $facebookUrl ?? url('/');
    $instagramUrl = $instagramUrl ?? url('/');
    $twitterUrl = $twitterUrl ?? url('/');
@endphp
{{-- Marketplace update — 600px table, inline CSS only. --}}
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Marketplace Update | BYLAA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        /* Contact strip: 3-across from 768px; stack email / phone / WhatsApp on narrow screens. */
        @media only screen and (max-width: 767px) {
            td.account-update-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.account-update-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.account-update-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.account-update-contact-grid td.account-update-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F8FAFC; font-family:'Inter', Arial, Helvetica, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F8FAFC; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
        <tr>
            <td align="center" style="padding:24px 12px 32px 12px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px;  font-family:'Inter', Arial, Helvetica, sans-serif;">

                    {{-- Brand header --}}
                    <tr>
                        <td align="center" style="padding:36px 32px 8px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" width="200" height="48" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:145px; height:40px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                            <p style="margin:10px 0 20px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:14px; font-weight:500; letter-spacing:0.12em; line-height:1.5; color:#9CA3AF; text-align:center; text-transform:uppercase;">Pakistan’s Premier Marketplace</p>
                        </td>
                    </tr>

                    {{-- Hero image (full width inside card) --}}
                    <tr>
                        <td style="padding:0; margin:0; vertical-align:top; line-height:0; font-size:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <img src="{{ asset('assets/web/images/laptop-imagee.png') }}" alt="" style="display:block; border:0; outline:none; text-decoration:none; width:600px;  height:350px; margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; color:#64748B;" />
                        </td>
                    </tr>

                    {{-- Light blue band --}}
                    <tr>
                        <td style="padding:28px 28px 24px 28px; margin:0; vertical-align:top; background-color:#EFF5FE;  font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:25px; font-weight:700; line-height:1.35; color:#3F3F3F; text-align:center;">Stay in the Loop with BYLAA</p>
                            <p style="margin:0 0 10px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; line-height:1.55; color:#6D6D6D; text-align:center;">Latest listings, hot deals, and marketplace updates delivered to your inbox.</p>
                        </td>
                    </tr>

                    @if(!empty($body))
                    <tr>
                        <td style="padding:20px 28px 0 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:400; line-height:1.55; color:#475569; text-align:center;">{{ $body }}</p>
                        </td>
                    </tr>
@endif

                    {{-- Primary CTA --}}
                    <tr>
                        <td style="padding:40px 28px 30px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td align="center" style="padding:0; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <a href="{{ $exploreUrl }}" target="_blank" rel="noopener noreferrer" style="display:block; width:100%; padding:16px 16px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; text-transform:uppercase; letter-spacing:0.04em; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; box-sizing:border-box;">EXPLORE NEW LISTINGS</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="height:20px; line-height:20px; font-size:20px; mso-line-height-rule:exactly;">&nbsp;</td>
                    </tr>

                    {{-- Featured listings header --}}
                    <tr>
                        <td style="padding:0 28px 16px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:22px; font-weight:700; line-height:1.4; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.03em;"><span style="color:#FF6B6B; font-family:'Inter', Arial, Helvetica, sans-serif;">┃</span> FEATURED LISTINGS</p>
                        </td>
                    </tr>

                    {{-- Listing 1 --}}
                    <tr>
                        <td style="padding:0 28px 12px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; border:1px solid #E2E8F0; border-radius:10px; overflow:hidden; background-color:#FAFCFF; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td width="150" style="width:150px; max-width:150px; padding:14px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <img src="https://placehold.co/150x120/FEF08A/854D0E?text=Car+1" width="150" height="120" alt="" style="display:block; border:0; width:150px; height:120px; max-width:100%; border-radius:8px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:10px; color:#64748B;" />
                                    </td>
                                    <td style="padding:14px 14px 14px 0; margin:0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:600; line-height:1.35; color:#4E4F50; text-transform:uppercase; letter-spacing:0.02em;">NISSAN KICKS 2019 USA FOR SALE</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:20px; font-weight:700; line-height:1.3; color:#3771C8;">AED 25,000.00</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.45; color:#445F77;">Peugeot Rifter 2023</p>
                                        <a href="{{ $listing1Url }}" target="_blank" rel="noopener noreferrer" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.4; color:#FF7262; text-decoration:none;">View Details &rarr;</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Listing 2 --}}
                    <tr>
                        <td style="padding:0 28px 12px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; border:1px solid #E2E8F0; border-radius:10px; overflow:hidden; background-color:#FAFCFF; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td width="150" style="width:150px; max-width:150px; padding:14px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <img src="https://placehold.co/150x120/E5E7EB/374151?text=Car+2" width="150" height="120" alt="" style="display:block; border:0; width:150px; height:120px; max-width:100%; border-radius:8px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:10px; color:#64748B;" />
                                    </td>
                                    <td style="padding:14px 14px 14px 0; margin:0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:600; line-height:1.35; color:#4E4F50; text-transform:uppercase; letter-spacing:0.02em;">NISSAN KICKS 2019 USA FOR SALE</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:20px; font-weight:700; line-height:1.3; color:#3771C8;">AED 25,000.00</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.45; color:#445F77;">Peugeot Rifter 2023</p>
                                        <a href="{{ $listing2Url }}" target="_blank" rel="noopener noreferrer" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.4; color:#FF7262; text-decoration:none;">View Details &rarr;</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Listing 3 --}}
                    <tr>
                        <td style="padding:0 28px 8px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; border:1px solid #E2E8F0; border-radius:10px; overflow:hidden; background-color:#FAFCFF; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td width="150" style="width:150px; max-width:150px; padding:14px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <img src="https://placehold.co/150x120/F1F5F9/0F172A?text=Car+3" width="150" height="120" alt="" style="display:block; border:0; width:150px; height:120px; max-width:100%; border-radius:8px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:10px; color:#64748B;" />
                                    </td>
                                    <td style="padding:14px 14px 14px 0; margin:0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:600; line-height:1.35; color:#4E4F50; text-transform:uppercase; letter-spacing:0.02em;">NISSAN KICKS 2019 USA FOR SALE</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:20px; font-weight:700; line-height:1.3; color:#3771C8;">AED 25,000.00</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.45; color:#445F77;">Peugeot Rifter 2023</p>
                                        <a href="{{ $listing3Url }}" target="_blank" rel="noopener noreferrer" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.4; color:#FF7262; text-decoration:none;">View Details &rarr;</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="height:8px; line-height:8px; font-size:8px; mso-line-height-rule:exactly;">&nbsp;</td>
                    </tr>

                    {{-- Smart buying tips --}}
                    <tr>
                        <td style="padding:28px 28px 26px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:23px; font-weight:700; line-height:1.4; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.03em;"><span style="color:#FF6B6B; font-family:'Inter', Arial, Helvetica, sans-serif;">┃</span> SMART BUYING TIPS</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 28px 24px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;  border-radius:10px; background-color:#FAFCFF; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td style="padding:18px 20px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:600; line-height:1.35; color:#4E4F50;">How to avoid scams online?</p>
                                        <p style="margin:0 0 10px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.55; color:#8596A6;">Learn the red flags to watch for when communicating with sellers on BYLAA.</p>
                                        <a href="{{ $tip1Url }}" target="_blank" rel="noopener noreferrer" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.4; color:#FF7262; text-decoration:none; text-transform:uppercase; letter-spacing:0.04em;">READ MORE &rarr;</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 28px 28px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; border-radius:10px; background-color:#FAFCFF; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td style="padding:18px 20px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:600; line-height:1.35; color:#4E4F50;">Best time to sell your car?</p>
                                        <p style="margin:0 0 10px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.55; color:#8596A6;">Timing matters: list when demand is high, keep your ad complete with clear photos, and price competitively to attract serious buyers faster.</p>
                                        <a href="{{ $tip2Url }}" target="_blank" rel="noopener noreferrer" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; line-height:1.4; color:#FF7262; text-decoration:none; text-transform:uppercase; letter-spacing:0.04em;">READ MORE &rarr;</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Secondary CTA (coral) --}}
                    <tr>
                        <td style="padding:0 28px 24px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FAFCFF; border-radius:12px;  font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td style="padding:30px 22px; margin:0; vertical-align:top; text-align:center; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <p style="margin:0 0 8px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:27px; font-weight:700; line-height:1.35; color:#3F3F3F; text-align:center; text-transform:uppercase; letter-spacing:0.02em;">POST YOUR AD <span style="color:#FF7262; font-family:'Inter', Arial, Helvetica, sans-serif;">FREE</span> TODAY</p>
                                        <p style="margin:0 0 20px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; line-height:1.5; color:#8596A6; text-align:center;">Ready to sell? Millions of buyers are waiting.</p>
                                        <a href="{{ $postAdUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-block; text-decoration:none; padding:0 10px 0 20px; margin:5px 0 0 0;  background-color:#FF7262; border-radius:5px; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                                <tr>
                                                    <td style="padding:12px 8px 12px 18px; margin:0; vertical-align:middle; line-height:0; font-family:'Inter', Arial, Helvetica, sans-serif; ">
                                                        <img src="{{ asset('assets/web/images/pluss.png') }}" width="28" height="28" alt="" style="display:block; border:0; outline:none; text-decoration:none; width:20px; height:20px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:8px; color:#FFFFFF;" />
                                                    </td>
                                                    <td style="padding:12px 30px 12px 0px; margin:0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:500; line-height:1.2; color:#FFFFFF; text-align:left; text-transform:none;">Post free ad</td>
                                                </tr>
                                            </table>
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact row (email / phone / WhatsApp) — placeholders; responsive stack on small screens --}}
                    <tr>
                        <td class="account-update-contact-outer" style="padding:8px 28px 0 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-update-contact-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td class="account-update-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/mail.png') }}" width="24" height="18" alt="" style="display:block; border:0; outline:none; width:19px; height:14px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:8px; color:#4E4F50;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportHref }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportEmail }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="account-update-contact-col" width="34%" align="center" valign="middle" style="width:34%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
                                    <td class="account-update-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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

                    {{-- Email footer --}}
                    <tr>
                        <td style="padding:40px 28px 50px 28px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <p style="margin:0 0 12px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; line-height:1.5; color:#8596A6; text-align:center;">Need help? <a href="{{ $supportHref }}" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; color:#FF7262; text-decoration:none;">{{ $supportEmail ?? 'support@bylaa.com' }}</a></p>
                            <p style="width:80%;  margin:0 auto 20px auto; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:500; line-height:1.6; color:#8596A6; text-align:center;">You are receiving this because you signed up for BYLAA updates.  <a href="{{ $unsubscribeUrl }}" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; color:#8596A6; text-decoration:underline;">Unsubscribe from this list</a></p>
                            <p style="margin:0 0 16px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:400; line-height:1.6; color:#8596A6; text-align:center;">
                                <a href="{{ $facebookUrl }}" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; color:#8596A6; text-decoration:none; padding:0 6px;">Facebook</a>
                                <a href="{{ $instagramUrl }}" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; color:#8596A6; text-decoration:none; padding:0 6px;">Instagram</a>
                                <a href="{{ $twitterUrl }}" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; color:#8596A6; text-decoration:none; padding:0 6px;">Twitter</a>
                            </p>
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.5; color:#8596A6; text-align:center;">&copy; BYLAA 2026. All Rights Reserved.</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>
</html>
