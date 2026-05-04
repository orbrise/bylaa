{{-- Ad active — HTML email: tables + inline styles only. Images are placeholders. --}}
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Your ad is now active</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        /* Contact strip: 3-across from 768px; stack email / phone / WhatsApp on narrow screens. */
        @media only screen and (max-width: 767px) {
            td.ad-activated-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.ad-activated-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.ad-activated-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.ad-activated-contact-grid td.ad-activated-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }

        /* Package upsell icons: wrapper sets 20×20px; SVG fills box */
        span.ad-activated-pkg-icon-wrap svg {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            max-width: 100%;
            max-height: 100%;
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F3F4F6; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F3F4F6; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:24px 12px; margin:0; vertical-align:top;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:8px; border:1px solid #E5E7EB;">

                    {{-- Header: logo + tagline --}}
                    <tr>
                        <td align="center" style="padding:32px 24px 0px 24px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" width="170" height="45" alt="bylaa logo" style="display:block; border:0; outline:none; text-decoration:none; width:170px; height:45px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; color:#1F2937;" />
                            <p style="margin:10px 0 0 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:16px; font-weight:600; letter-spacing:0.12em; line-height:1.5; color:#445F77; text-align:center; text-transform:uppercase;">Buy • Sell • Rent with Confidence</p>
                        </td>
                    </tr>

                    {{-- Success illustration --}}
                    <tr>
                        <td align="center" style="padding:0 24px 0 24px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/Ad-activated.png') }}"alt="Ad Activated" style="display:block; border:0; outline:none; text-decoration:none;  width:200px; height:200px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:14px; color:#6B7280;" />
                        </td>
                    </tr>

                    {{-- Headline + subtext --}}
                    <tr>
                        <td align="center" style="padding:0 32px 8px 32px; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:22px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F;">🎉 YOUR AD IS NOW ACTIVE!</h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 30px 24px 30px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; width:80%; font-size:15px; font-weight:400; line-height:1.5; text-align:center; color:#6E7D8A;">Your listing has been approved and is now visible to thousands of buyers on Bylaa.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 0 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; height:1px; background-color:#E7E7E7;  overflow:hidden; mso-table-lspace:0; mso-table-rspace:0;"></p>
                        </td>
                    </tr>
                    {{-- Live ad card --}}
                    <tr>
                        <td style="padding:0 32px 15px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#FFFFFF; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding: 10px 0; margin:0; vertical-align:top;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td style="width:120px; max-width:120px; padding:0 16px 0 0; vertical-align:top;" width="120">
                                                    <img src="{{ @$adImageUrl ?: 'https://placehold.co/120x90/E5E7EB/6B7280?text=Listing' }}"  alt="Listing" style="display:block; border:0; outline:none; text-decoration:none; width:120px; height:90px; border-radius:8px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:11px; color:#666666;" />
                                                </td>
                                                <td style="padding:0; margin:0; vertical-align:top;">
                                                    <p style="margin:5px 0 0 0; padding:0; line-height:1.35;">
                                                        <span style="font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:18px; max-width: 100px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; font-weight:500; color:#4E4F50; vertical-align:middle;">{{ @$adTitleDisplay ?? 'Ad Title Not Available' }}</span><span style="display:inline-block; margin-left:20px; padding:4px 8px; font-size:15px; background-color:#D1FAE5; color:#11A96F; border:1px solid #0BC47D; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:10px; font-weight:600; line-height:1.2; border-radius:999px; text-transform:uppercase; letter-spacing:0.04em; vertical-align:middle; white-space:nowrap;">LIVE NOW</span>
                                                    </p>
                                                    <p style="margin:3px 0 5px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:18px; font-weight:600; line-height:1.2; color:#FF7262;">{{ @$adPriceDisplay ?? 'PKR:1230.00' }}</p>
                                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                                        <tr>
                                                            <td style="width:60%; padding:0 8px 0 0; vertical-align:top;">
                                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                                                    <tr>

                                                                        <td style="padding:0; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:13px; color:#6E7D8A; line-height:1.4;">{{ @$adCategoryDisplay ?? 'Category : Cars' }}</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                            <td style="width:50%; padding:0; vertical-align:middle;">
                                                                <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                                                    <tr>
                                                                        <td style="width:20px; padding:0 0 0 0; vertical-align:middle;">
                                                                            <img src="{{ asset('assets/web/images/locationn.png') }}" width="16" height="16" alt="" style="display:block; border:0; width:18px; height:18px;" />
                                                                        </td>
                                                                        <td style="padding:0; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:13px; color:#6E7D8A; line-height:1.4;">{{ @$adLocationDisplay ?? 'Location : Dubai: UAE' }}</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0; margin:0; border-top:1px solid #E7E7E7; vertical-align:top;">
                                        <p style="margin:0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-weight:500; font-size:14px; line-height:1.5; color:#6E7D8A; text-align:left;">Posted Date: {{ @$adPostedDateDisplay }} &bull; Ref: #{{ @$adReferenceDisplay }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Status pink box --}}
                    <tr>
                        <td style="padding:0 32px 30px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#F4F8FF; background-image:linear-gradient(90deg, #F4F8FF 0%, #FFF3F3 100%); background-repeat:no-repeat; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td align="center" style="padding:20px 20px; margin:0; vertical-align:top;">
                                        <p style="margin:0 0 5px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:20px; font-weight:600; line-height:1.5; text-align:center; color:##4E4F50;">GREAT NEWS!</p>
                                        <p style="margin:0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:14px; font-weight:500; line-height:1.55; width:90%; text-align:center; color:#6E7D8A;">Your ad is now searchable and buyers can contact you instantly via chat or phone.</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Primary CTA row --}}
                    <tr>
                        <td style="padding:0 32px 32px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="width:50%; padding:0 6px 0 0; vertical-align:top; text-align:center;" align="center" width="50%">
                                        <a href="{{ @$viewAdUrl }}" target="_blank" rel="noopener noreferrer" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 12px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:18px; font-weight:500; line-height:1.2; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; box-sizing:border-box; text-transform:uppercase;">VIEW MY AD</a>
                                    </td>
                                    <td style="width:50%; padding:0 0 0 6px; vertical-align:top; text-align:center;" align="center" width="50%">
                                        <a href="{{ @$boostAdUrl }}" target="_blank" rel="noopener noreferrer" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 12px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:18px; font-weight:500; line-height:1.2; text-align:center; text-decoration:none; color:#445F77; background-color:#F4F5FF; border-radius:5px; box-sizing:border-box; text-transform:uppercase;">BOOST MY AD</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Upsell light blue --}}
                    <tr>
                        <td style="padding:0 32px 36px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; background-color:#EFF5FE; background-image:linear-gradient(180deg, #EFF5FE 0%, #F9F5FF 50%, #F0F5FE 100%); background-repeat:no-repeat; border-radius:8px; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:25px; margin:0; vertical-align:top;">
                                        <p style="margin:0 0 4px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:22px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F;">WANT MORE VIEWS?</p>
                                        @php
                                            $upsellSimplePackages = $upsellSimplePackages ?? [];
                                        @endphp
                                        <p style="margin:0 0 14px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:16px; font-weight:500; line-height:1.5; text-align:center; color:#6E7D8A;">Boost your listing with any of these simple packages — apply them from your account to reach more buyers:</p>
                                        @if(count($upsellSimplePackages) > 0)
                                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto 20px auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                                <tr>
                                                    @foreach($upsellSimplePackages as $pkg)
                                                        @if(! $loop->first)
                                                            <td style="padding:0 10px 0 10px; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:20px; line-height:1; color:#6E7D8A;">&bull;</td>
                                                        @endif
                                                        <td style="padding:0 6px 0 0; vertical-align:middle; line-height:0;">
                                                            <span class="ad-activated-pkg-icon-wrap" style="display:inline-block; width:30px; height:30px; line-height:0; vertical-align:middle; overflow:hidden;">{!! $pkg['icon_svg'] !!}</span>
                                                        </td>
                                                        <td style="padding:0 4px 0 0; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:15px; font-weight:600; line-height:1.35; color:#4E4F50; white-space:nowrap;">{{ $pkg['title'] ?? 'Package' }}</td>
                                                    @endforeach
                                                </tr>
                                            </table>
                                        @else
                                            <p style="margin:0 0 20px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:15px; line-height:1.55; text-align:center; color:#6E7D8A;">Visit packages in your account to see current boost options for your ads.</p>
                                        @endif
                                        <div align="center" style="text-align:center;">
                                            <a href="{{ @$explorePackagesUrl }}" target="_blank" rel="noopener noreferrer" style="display:inline-block; min-width:240px; padding:14px 24px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:16px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#19222D; border-radius:5px; letter-spacing:0.05em; text-transform:uppercase;">EXPLORE PACKAGES</a>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Tips --}}
                    <tr>
                        <td style="padding:0 32px 8px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0 0 12px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:18px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">TIPS TO SELL FASTER</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 0 32px; margin:0; vertical-align:middle;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:12px 0; margin:0; border-bottom:1px solid #E7E7E7; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5; color:#6E7D8A; text-align:left;">📸 Add clear, high-quality photos</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0; margin:0; border-bottom:1px solid #E7E7E7; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5; color:#6E7D8A; text-align:left;">⚡ Respond quickly to buyer inquiries</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0; margin:0; border-bottom:1px solid #E7E7E7; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5; color:#6E7D8A; text-align:left;">🏷️ Keep your price competitive</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0 16px 0; margin:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5; color:#6E7D8A; text-align:left;">🔗 Share your listing on social media</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 0px 0px 0px; margin:0; ">
                            <p style="margin:0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:15px; line-height:1.5; color:#8596A6; text-align:center;">Need help? </p>
                        </td>
                    </tr>
                    {{-- Contact row (email / phone / WhatsApp) — placeholders; responsive stack on small screens --}}
                    <tr>
                        <td class="ad-activated-contact-outer" style="padding:20px 32px 0 32px; margin:0; vertical-align:top; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="ad-activated-contact-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
                                <tr>
                                    <td class="ad-activated-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/mail.png') }}" width="24" height="18" alt="" style="display:block; border:0; outline:none; width:19px; height:14px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:8px; color:#4E4F50;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportMailto ?? ('mailto:'.($supportAddr ?? 'support@bylaa.com')) }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportAddr ?? 'support@bylaa.com' }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="ad-activated-contact-col" width="34%" align="center" valign="middle" style="width:34%; padding:8px 6px; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/call.png') }}" width="20" height="20" alt="" style="display:block; border:0; outline:none; width:20px; height:20px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:8px; color:#4E4F50;" />
                                                </td>
                                                <td valign="middle" style="vertical-align:middle;">
                                                    <a href="{{ $supportPhoneTelHref }}" style="font-family:'Inter', Helvetica, Arial, sans-serif; font-size:14px; font-weight:400; line-height:1.4; color:#4E4F50; text-decoration:none;">{{ $supportPhoneDisplay }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="ad-activated-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="margin:0 auto; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                            <tr>
                                                <td valign="middle" style="padding:0 5px 0 0; vertical-align:middle;">
                                                    <img src="{{ asset('assets/web/images/whatsapp.png') }}" width="24" height="24" alt="" style="display:block; border:0; outline:none; width:24px; height:24px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:8px; color:#4E4F50;" />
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
                        <td align="center" style="padding:20px 32px 60px 32px; margin:0; vertical-align:top; ">
                            <p style="margin:0 0 16px 0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:13px; line-height:1.6; color:#9CA3AF; text-align:center;">
                                <a href="{{ @$fbUrl }}" style="color:#8596A6; font-size:16px; text-decoration:none; margin:0 6px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Facebook</a>
                                <a href="{{ @$igUrl }}" style="color:#8596A6; font-size:16px; text-decoration:none; margin:0 6px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Instagram</a>
                                <a href="{{ @$twUrl }}" style="color:#8596A6; font-size:16px; text-decoration:none; margin:0 6px; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;">Twitter</a>
                            </p>
                            <p style="margin:0; padding:0; font-family:'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size:14px; line-height:1.4; color:#8596A6; text-align:center;">&copy; BYLAA 2026. All Rights Reserved.</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
