{{-- Ad package purchase success — HTML email (inline styles only; image URLs are placeholders) --}}
@php
    $supportAddr = $supportEmail ?? 'support@bylaa.com';
    $supportHref = 'mailto:'.$supportAddr;
    $supportPhoneDisplay = $supportPhone ?? env('SUPPORT_PHONE', '+971 50 000 0000');
    $supportPhoneTelHref = $supportPhoneTel ?? env('SUPPORT_PHONE_TEL', 'tel:+971500000000');
    $whatsappHref = $whatsappSupportUrl ?? env('WHATSAPP_SUPPORT_URL', 'https://wa.me/971500000000');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Package purchased successfully</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        @media only screen and (min-width: 768px) {
            .package-purchased-btn-primary,
            .package-purchased-btn-secondary {
                font-size: 18px !important;
                line-height: 1.2 !important;
            }
        }

        /* Contact strip: 3-across from 768px; stack email / phone / WhatsApp on narrow screens. */
        @media only screen and (max-width: 767px) {
            td.ad-package-purchased-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.ad-package-purchased-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.ad-package-purchased-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.ad-package-purchased-contact-grid td.ad-package-purchased-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F3F4F6; font-family:'Inter', Arial, Helvetica, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F3F4F6; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:24px 12px; margin:0; vertical-align:top;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:8px; overflow:hidden; border:1px solid #E5E7EB;">

                    {{-- Header: logo + tagline --}}
                    <tr>
                        <td align="center" style="padding:32px 24px 0px 24px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}"  alt="bylaa logo" style="display:block; border:0; outline:none; text-decoration:none; width:145px; height:40px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; color:#1F2937;" />
                            <p style="margin:12px 0 0 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:500; letter-spacing:0.12em; line-height:1.4; color:#8596A6; text-align:center; text-transform:uppercase;">PROMOTE FASTER. SELL SMARTER.</p>
                        </td>
                    </tr>

                    {{-- Success illustration --}}
                    <tr>
                        <td align="center" style="padding:0 24px 15px 24px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/packageimage.png') }}"alt="Package purchased successfully" style="display:block; border:0; outline:none; text-decoration:none;  width:240px; height:180px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; color:#6B7280;" />
                        </td>
                    </tr>

                    {{-- Main heading + subtitle --}}
                    <tr>
                        <td align="center" style="padding:0 32px 8px 32px; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:24px; font-weight:700; line-height:1.25; text-align:center;  letter-spacing:-0.02em;">
                                <span style="color:#3F3F3F;">PACKAGE PURCHASED </span><span style="color:#FF7262;">SUCCESSFULLY!</span>
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 20px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; width:80%; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:500; line-height:1.5; text-align:center; color:#6E7D8A;">Your ad promotion package is now active and ready to bring more views.</p>
                        </td>
                    </tr>

                    {{-- Greeting --}}
                    <tr>
                        <td style="padding:0 32px 14px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:500; line-height:1.6; text-align:left; color:#6E7D8A;">Hello <strong style="color:#434343; font-weight:600; font-size:18px;">[John Smith]</strong>, <br> Thank you for choosing BYLAA Premium Promotions. Your selected package has been activated for the following ad:</p>
                        </td>

                    </tr>
                    <tr>
                        <td style="padding:5px 32px 5px 32px; margin:0; vertical-align:top;">
                            <hr style="margin:0; padding:0; border:1px solid #E7E7E7; border-radius:8px; overflow:hidden; mso-table-lspace:0; mso-table-rspace:0;">
                        </td>
                    </tr>

                    {{-- Product card --}}
                    <tr>
                        <td style="padding:0 32px 5px 15px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; border:1px solid #E5E7EB; border-radius:8px; overflow:hidden; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding: 10px 14px 10px 14px; margin:0; vertical-align:top; width:120px;" width="120">
                                        <img src="https://placehold.co/120x90/E5E7EB/6B7280?text=Ad+image" width="120" height="100" alt="Ad thumbnail" style="display:block; border:0; outline:none; text-decoration:none; width:120px; height:90px; max-width:100%; border-radius:12px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; color:#6B7280;" />
                                    </td>
                                    <td style="padding:16px 16px 16px 0; margin:0; vertical-align:middle;">
                                        <p style="margin:0 0 2px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:600; line-height:1.3; color:#4E4F50;">Brand New Audi A5</p>
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:500; line-height:1.45; color:#6E7D8A;">Audi A5 Full Optional Look Like Brand New…</p>
                                        <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:400; line-height:1.3; color:#6E7D8A;">Ref: #BYL-782910</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 32px 32px; margin:0; vertical-align:top;">
                            <hr style="margin:0; padding:0; border:1px solid #E7E7E7; border-radius:8px; overflow:hidden; mso-table-lspace:0; mso-table-rspace:0;">
                        </td>
                    </tr>


                    {{-- Package details box --}}
                    <tr>
                        <td style="padding:0 32px 28px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding: 30px 20px 20px 20px; margin:0; vertical-align:top;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:500; line-height:1.4; color:#6E7D8A;">Selected Package</p>
                                        <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:22px; font-weight:600; line-height:1.3; color:#4E4F50; display:inline-block; vertical-align:middle;">PRO PACKAGE</p>
                                        <span style="display:inline-block; margin-left:8px;  padding:4px 10px; background-color:#D1FAE5; color:#11A96F; border-color:#0BC47D; border-width:1px; border-style:solid; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:11px; font-weight:700; line-height:1; border-radius:999px; vertical-align:middle; text-transform:capitalize;">Active</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:0 20px; margin:0; vertical-align:top; border-top:1px dashed #E7E7E7;  ">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="width:32px; padding:10px 0; vertical-align:middle; font-size:0; line-height:0;">
                                                    <span style="display:inline-block; width:20px; height:20px; background-color:#FB923C; border-radius:50%; line-height:20px; font-size:0;">&nbsp;</span>
                                                </td>
                                                <td style="padding:10px 8px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:600; font-size:15px; color:#4E4F50;">1 Month Top Ad</td>
                                                <td align="right" style="padding:10px 0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:600; font-size:15px; color:#4E4F50; white-space:nowrap;">Included</td>
                                            </tr>
                                            <tr>
                                                <td style="width:32px; padding:10px 0; vertical-align:middle; font-size:0; line-height:0;">
                                                    <span style="display:inline-block; width:20px; height:20px; background-color:#2DD4BF; border-radius:50%; line-height:20px; font-size:0;">&nbsp;</span>
                                                </td>
                                                <td style="padding:10px 8px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:600; font-size:15px; color:#4E4F50;">1 Month Gallery Ad</td>
                                                <td align="right" style="padding:10px 0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:600; font-size:15px; color:#4E4F50; white-space:nowrap;">Included</td>
                                            </tr>
                                            <tr>
                                                <td style="width:32px; padding:10px 0; vertical-align:middle; font-size:0; line-height:0;">
                                                    <span style="display:inline-block; width:20px; height:20px; background-color:#A78BFA; border-radius:50%; line-height:20px; font-size:0;">&nbsp;</span>
                                                </td>
                                                <td style="padding:10px 8px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:600; font-size:15px; color:#4E4F50;">1 Month FREE Premium Ad</td>
                                                <td align="right" style="padding:10px 0; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:500; font-size:15px; color:#11A96F; white-space:nowrap;">FREE</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 20px 8px 20px; margin:0; border-top:1px dashed #E7E7E7; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:2px 0; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:500; font-size:15px; color:#6E7D8A;">Duration</td>
                                                <td align="right" style="padding:4px 0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:600; color:#4E4F50;">1 Month</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:2px 20px 30px 20px; margin:0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; color:#4E4F50; text-transform:uppercase; letter-spacing:0.04em;">TOTAL PAID</td>
                                                <td align="right" style="padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; color:#FF7262;">PKR 1249.00</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- What happens now --}}
                    <tr>
                        <td align="center" style="padding:8px 32px 32px 32px; margin:0; vertical-align:top;">
                            <h2 style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:23px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.05em;">WHAT HAPPENS NOW?</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 40px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td width="50%" style="width:50%; padding:0 8px 0 0; margin:0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:16px 22px; text-align:left; margin:0; vertical-align:top;">
                                                    <img src="{{ asset('assets/web/images/CHART.png') }}" width="40" height="40" alt="Visibility" style="display:block; margin:0 0 8px 0; border:0; width:25px; height:25px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:10px; color:#6B7280;" />
                                                    <p style="margin:0 0 6px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:17px; font-weight:600; line-height:1.3; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">MAXIMIZED VISIBILITY</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:500; line-height:1.45; color:#6E7D8A;">Your ad is now prioritised.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="50%" style="width:50%; padding:0 0 0 8px; margin:0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="padding:16px 22px; text-align:left; margin:0; vertical-align:top;">
                                                    <img src="{{ asset('assets/web/images/BOLT.png') }}" width="40" height="40" alt="Faster selling" style="display:block; margin:0 0 8px 0 ; border:0; width:25px; height:25px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:10px; color:#6B7280;" />
                                                    <p style="margin:0 0 6px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:17px; font-weight:600; line-height:1.3; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">FASTER SELLING</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; font-weight:500; line-height:1.45; color:#6E7D8A;">Up to 10x more inquiries.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- CTA buttons --}}
                    <tr>
                        <td style="padding:0 32px 32px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="width:50%; padding:0 6px 0 0; vertical-align:top; text-align:center;" align="center" width="30%">
                                        <a href="#" target="_blank" rel="noopener noreferrer" class="package-purchased-btn-primary" style="display:inline-block; width:100%; padding:14px 12px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; box-sizing:border-box; letter-spacing:0.04em; text-transform:uppercase;">VIEW MY AD</a>
                                    </td>
                                    <td style="width:50%; padding:0 0 0 6px; vertical-align:top; text-align:center;" align="center" width="70%">
                                        <a href="#" target="_blank" rel="noopener noreferrer" class="package-purchased-btn-secondary" style="display:inline-block; width:100%; padding:14px 12px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#445F77; background-color:#F4F5FF; border-radius:5px; box-sizing:border-box; letter-spacing:0.04em; text-transform:uppercase;">POST ANOTHER AD</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact row (email / phone / WhatsApp) — placeholders; responsive stack on small screens --}}
                    <tr>
                        <td class="ad-package-purchased-contact-outer" style="padding:0 32px 10px 32px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="ad-package-purchased-contact-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td class="ad-package-purchased-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/mail.png') }}" width="24" height="18" alt="" style="display:block; border:0; outline:none; width:19px; height:14px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:8px; color:#4E4F50;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportHref }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportAddr }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="ad-package-purchased-contact-col" width="34%" align="center" valign="middle" style="width:34%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
                                    <td class="ad-package-purchased-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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

                    {{-- Footer: support, social, copyright --}}
                    <tr>
                        <td align="center" style="padding:0 32px 40px 32px; margin:0; vertical-align:top;">
                            <p style="margin:20px 0 2px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:500; font-size:14px; line-height:1.5; color:#8596A6; text-align:center;">Need help with your promotion? </p>
                            <a href="{{ $supportHref }}" style="font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; color:#FF7262; font-weight:500; text-decoration:none;">{{ $supportAddr }}</a>
                            <p style="margin:16px 0 16px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:500; font-size:15px; line-height:1.6; color:#8596A6; text-align:center;">
                                <a href="#" style="font-family:'Inter', Arial, Helvetica, sans-serif; color:#9CA3AF; text-decoration:none; margin:0 6px;">Facebook</a>
                                <a href="#" style="font-family:'Inter', Arial, Helvetica, sans-serif; color:#9CA3AF; text-decoration:none; margin:0 6px;">Instagram</a>
                                <a href="#" style="font-family:'Inter', Arial, Helvetica, sans-serif; color:#9CA3AF; text-decoration:none; margin:0 6px;">Twitter</a>
                            </p>
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:500; font-size:13px; line-height:1.4; color:#8596A6; text-align:center;">&copy; BYLAA 2026. All Rights Reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
