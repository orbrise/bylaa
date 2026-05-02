{{-- Welcome / account created — three cards, inline CSS only. --}}
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Welcome to {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style type="text/css">
        /* Larger button label on wider viewports (requires class + viewport meta). */
        @media only screen and (min-width: 768px) {
            .account-created-btn-primary,
            .account-created-btn-secondary {
                font-size: 18px !important;
                line-height: 1.2 !important;
            }
        }

        /*
            Three feature cards: on narrow screens stack full-width so each reads as a real card
            (33% columns look like thin strips on phones). Tablet/desktop unchanged.
        */
        @media only screen and (max-width: 767px) {
            td.account-created-features-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.account-created-feature-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.account-created-feature-col:last-child {
                padding-bottom: 0 !important;
            }

            table.account-created-feature-card {
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
            }

            td.account-created-contact-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            td.account-created-contact-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 14px !important;
                box-sizing: border-box !important;
            }

            td.account-created-contact-col:last-child {
                padding-bottom: 0 !important;
            }

            table.account-created-contact-grid td.account-created-contact-col table {
                margin-left: auto !important;
                margin-right: auto !important;
            }

            /* Primary CTAs: stack one button per row; Explore first, Start posting second (DOM is reversed visually). */
            td.account-created-cta-outer {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }

            table.account-created-cta-grid tr {
                display: flex !important;
                flex-direction: column-reverse !important;
                width: 100% !important;
            }

            td.account-created-cta-col {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                padding-bottom: 12px !important;
                box-sizing: border-box !important;
            }

            td.account-created-cta-col:first-child {
                padding-bottom: 0 !important;
            }

            td.account-created-cta-col a.account-created-btn-primary,
            td.account-created-cta-col a.account-created-btn-secondary {
                max-width: 100% !important;
            }

            p.account-created-intro-copy {
                width: 90% !important;
                max-width: 90% !important;
            }

            table.account-created-points-table {
                margin: 0 !important;
            }
        }

        @media only screen and (min-width: 768px) {
            .getting-started-btn{
                font-size: 23px !important;
                line-height: 1.3 !important;
            }
        }
        @media only screen and (min-width: 768px) {
            .points-text{
                font-size: 18px !important;
                line-height: 1.4 !important;
            }

            table.account-created-points-table {
                margin: 0 0 0 80px !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F8FAFC; font-family:'Inter', Arial, Helvetica, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F8FAFC; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:24px 12px 32px 12px; margin:0; vertical-align:top;">

                {{-- CARD 1 --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px;">
                    <tr>
                        <td align="center" style="padding:36px 32px 8px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" width="170" height="45" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:170px; height:45px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                            <p style="margin:10px 0 0 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:14px; font-weight:500; letter-spacing:0.12em; line-height:1.5; color:#9CA3AF; text-align:center; text-transform:uppercase;">Buy. Sell. Connect.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 12px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/Welcomeimg_new.png') }}" width="320" height="220" alt="" style="display:block; border:0; outline:none; text-decoration:none; width:220px; height:220px; margin:0 auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; color:#64748B;" />
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:25px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">WELCOME TO <span style="color:#0BC47D;">{{ $brandShortUpper }}!</span></h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:8px 0; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; line-height:1.4; text-align:center; color:#3F3F3F;">@if($firstName)Hi {{ $firstName }}, your account has been created successfully.@else Your account has been created successfully.@endif</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:4px 0 20px 0; margin:0; vertical-align:top;">
                            <p class="account-created-intro-copy" style="margin:0; padding:0; width:70%; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:500; line-height:1.55; text-align:center; color:#6E7D8A;">Start posting ads, explore listings, and connect with buyers and sellers instantly.</p>
                        </td>
                    </tr>
                    <tr>
                        <td class="account-created-cta-outer" style="padding:15px 32px 45px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-created-cta-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td class="account-created-cta-col" style="width:48%; padding:0 6px 0 0; vertical-align:top; text-align:center;" width="48%" align="center">
                                        <a href="{{ $postUrl }}" target="_blank" rel="noopener noreferrer" class="account-created-btn-primary" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 10px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; line-height:1.2; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; box-sizing:border-box;  text-transform:uppercase;">START POSTING</a>
                                    </td>
                                    <td class="account-created-cta-col" style="width:48%; padding:0 0 0 6px; vertical-align:top; text-align:center;" width="48%" align="center">
                                        <a href="{{ $exploreUrl }}" target="_blank" rel="noopener noreferrer" class="account-created-btn-secondary" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 10px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:500; line-height:1.2; text-align:center; text-decoration:none; color:#445F77; background-color:#F4F5FF; border-radius:5px; box-sizing:border-box;  text-transform:uppercase;">EXPLORE NEW LISTINGS</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                    <tr>
                        <td style="height:16px; line-height:16px; font-size:16px; mso-line-height-rule:exactly;">&nbsp;</td>
                    </tr>
                </table>

                {{-- CARD 2: three separate white feature cards (row on #F8FAFC) --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                    <tr>
                        <td class="account-created-features-outer" style="padding:0 4px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td class="account-created-feature-col" width="33%" style="width:33%; padding:0 8px; vertical-align:top;" valign="top">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-created-feature-card" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:18px;">
                                            <tr>
                                                <td align="center" style="padding:20px 14px 20px 14px; margin:0; vertical-align:top; text-align:center;">
                                                    <img src="{{ asset('assets/web/images/post-ad-image.png') }}" width="72" height="72" alt="Post ads" style="display:block; border:0; width:42px; height:42px;  margin:0 auto 16px auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:9px; color:#64748B;" />
                                                    <p style="margin:0 0 8px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:600; line-height:1.3; color:#3F3F3F; text-align:center; text-transform:uppercase; letter-spacing:0.02em;">POST ADS FREE</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.5; color:#6E7D8A; text-align:center;">Sell products quickly.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="account-created-feature-col" width="33%" style="width:33%; padding:0 12px; vertical-align:top;" valign="top">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-created-feature-card" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:18px;">
                                            <tr>
                                                <td align="center" style="padding:26px 14px 28px 14px; margin:0; vertical-align:top; text-align:center;">
                                                    <img src="{{ asset('assets/web/images/search-image.png') }}" width="52" height="52" alt="Explore" style="display:block; border:0; width:55px; height:55px;  margin:0 auto 16px auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:9px; color:#64748B;" />
                                                    <p style="margin:0 0 8px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:600; line-height:1.3; color:#3F3F3F; text-align:center; text-transform:uppercase; letter-spacing:0.02em;">EXPLORE LISTINGS</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.5; color:#6E7D8A; text-align:center;">Discover great deals.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="account-created-feature-col" width="33%" style="width:33%; padding:0 8px; vertical-align:top;" valign="top">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-created-feature-card" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF;  border-radius:18px;">
                                            <tr>
                                                <td align="center" style="padding:20px 14px 20px 14px; margin:0; vertical-align:top; text-align:center;">
                                                    <img src="{{ asset('assets/web/images/message-image.png') }}" width="72" height="72" alt="Connect" style="display:block; border:0; width:42px; height:42px; margin:0 auto 16px auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:9px; color:#64748B;" />
                                                    <p style="margin:0 0 8px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:600; line-height:1.3; color:#3F3F3F; text-align:center; text-transform:uppercase; letter-spacing:0.02em;">CONNECT EASILY</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.5; color:#6E7D8A; text-align:center;">Chat with buyers.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                    <tr>
                        <td style="height:16px; line-height:16px; font-size:16px; mso-line-height-rule:exactly;">&nbsp;</td>
                    </tr>
                </table>

                {{-- CARD 3: Getting started + footer --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px; ">
                    <tr>
                        <td style="padding:45px 32px 18px 32px; margin:0; vertical-align:top;">
                            <h2 class="getting-started-btn" style="margin:0 0 16px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-weight:700; font-size:18px; line-height:1.2; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">GETTING STARTED IS EASY</h2>
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-created-points-table" style="width:100%; margin:0; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td class="points-text" style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;   font-size:15px; font-weight:500; line-height:1.3; color:#6E7D8A; text-align:left;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Complete your profile to build trust</td>
                                </tr>
                                <tr>
                                    <td class="points-text" style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;  font-size:15px; font-weight:500; line-height:1.3; color:#6E7D8A; text-align:left;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Add your first listing with clear photos</td>
                                </tr>
                                <tr>
                                    <td class="points-text" style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;  font-size:15px; font-weight:500; line-height:1.3; color:#6E7D8A; text-align:left;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Save favorites to keep track of deals</td>
                                </tr>
                                <tr>
                                    <td class="points-text" style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;  font-size:15px; font-weight:500; line-height:1.3; color:#6E7D8A; text-align:left;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Get instant responses from our community</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact row (email / phone / WhatsApp) — placeholders; responsive stack on small screens --}}
                    <tr>
                        <td class="account-created-contact-outer" style="padding:8px 32px 20px 32px; margin:0; vertical-align:top; font-family:'Inter', Arial, Helvetica, sans-serif;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" class="account-created-contact-grid" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; font-family:'Inter', Arial, Helvetica, sans-serif;">
                                <tr>
                                    <td class="account-created-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
                                    <td class="account-created-contact-col" width="34%" align="center" valign="middle" style="width:34%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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
                                    <td class="account-created-contact-col" width="33%" align="center" valign="middle" style="width:33%; padding:8px 6px; vertical-align:middle; font-family:'Inter', Arial, Helvetica, sans-serif;">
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

                    {{-- Footer: need help, social, copyright --}}
                    <tr>
                        <td align="center" style="padding:10px 32px 40px 32px; margin:0; vertical-align:top; ">
                            <p style="margin:10px 0 4px 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:15px; line-height:1.5; color:#8596A6; text-align:center;">Need help?
                            <a href="{{ $supportMailto }}" style="color:#FF7262; font-weight:500; font-size:15px; text-decoration:none; font-family:'Inter', Arial, sans-serif;">{{ $supportAddr }}</a> </p>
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
