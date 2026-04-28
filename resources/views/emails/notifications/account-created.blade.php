@php
    $postUrl = $postAdUrl ?? $actionUrl ?? route('post');
    $exploreUrl = $listingsUrl ?? $exploreListingsUrl ?? route('categoryListing');
    $appName = $appName ?? config('app.name');
    $brandShortUpper = $welcomeBrandUpper ?? strtoupper(explode(' ', trim((string) $appName))[0] ?: 'BYLAA');
    $supportAddr = $supportEmail ?? 'support@bylaa.com';
    $supportMailto = 'mailto:'.$supportAddr;
    $fbUrl = $socialFacebookUrl ?? '#';
    $igUrl = $socialInstagramUrl ?? '#';
    $twUrl = $socialTwitterUrl ?? '#';
    $copyrightYear = (int) date('Y');
    $firstName = isset($userName) && $userName !== null && trim((string) $userName) !== ''
        ? explode(' ', trim((string) $userName))[0]
        : null;
@endphp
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
</head>
<body style="margin:0; padding:0; width:100%; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; background-color:#F8FAFC; font-family:'Inter', Arial, Helvetica, sans-serif;">
    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0; padding:0; width:100%; background-color:#F8FAFC; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
        <tr>
            <td align="center" style="padding:24px 12px 32px 12px; margin:0; vertical-align:top;">

                {{-- CARD 1 --}}
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="max-width:600px; width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:12px;">
                    <tr>
                        <td align="center" style="padding:36px 32px 8px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/LOGO.png') }}" width="200" height="48" alt="bylaa" style="display:block; border:0; outline:none; text-decoration:none; width:145px; height:40px; margin:0 auto; font-family:'Inter', Arial, sans-serif; font-size:14px; color:#1F2937;" />
                            <p style="margin:10px 0 0 0; padding:0; font-family:'Inter', Arial, sans-serif; font-size:14px; font-weight:500; letter-spacing:0.12em; line-height:1.5; color:#9CA3AF; text-align:center; text-transform:uppercase;">Buy. Sell. Connect.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 12px 32px; margin:0; vertical-align:top;">
                            <img src="{{ asset('assets/web/images/Welcomeimg.png') }}" width="320" height="220" alt="" style="display:block; border:0; outline:none; text-decoration:none; width:220px; height:220px; margin:0 auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:12px; color:#64748B;" />
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 8px 32px; margin:0; vertical-align:top;">
                            <h1 style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:25px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.02em;">WELCOME TO <span style="color:#0BC47D;">{{ $brandShortUpper }}!</span></h1>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 8px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; line-height:1.4; text-align:center; color:#3F3F3F;">@if($firstName)Hi {{ $firstName }}, your account has been created successfully.@else Your account has been created successfully.@endif</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 32px 24px 32px; margin:0; vertical-align:top;">
                            <p style="margin:0; padding:0; width:80%; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:16px; font-weight:500; line-height:1.55; text-align:center; color:#6E7D8A;">Start posting ads, explore listings, and connect with buyers and sellers instantly.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:15px 32px 45px 32px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="width:48%; padding:0 6px 0 0; vertical-align:top; text-align:center;" width="48%" align="center">
                                        <a href="{{ $postUrl }}" target="_blank" rel="noopener noreferrer" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 10px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#FFFFFF; background-color:#7B7BFF; border-radius:5px; box-sizing:border-box; letter-spacing:0.04em; text-transform:uppercase;">START POSTING</a>
                                    </td>
                                    <td style="width:48%; padding:0 0 0 6px; vertical-align:top; text-align:center;" width="48%" align="center">
                                        <a href="{{ $exploreUrl }}" target="_blank" rel="noopener noreferrer" style="display:block; width:100%; max-width:260px; margin:0 auto; padding:14px 10px; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:18px; font-weight:600; line-height:1.2; text-align:center; text-decoration:none; color:#445F77; background-color:#F4F5FF; border-radius:5px; box-sizing:border-box; letter-spacing:0.03em; text-transform:uppercase;">EXPLORE NEW LISTINGS</a>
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
                        <td style="padding:0 4px; margin:0; vertical-align:top;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td width="30%" style="width:30%; padding:0 8px; vertical-align:top;" valign="top">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:18px;">
                                            <tr>
                                                <td align="center" style="padding:26px 14px 28px 14px; margin:0; vertical-align:top; text-align:center;">
                                                    <img src="{{ asset('assets/web/images/post-ad-image.png') }}" width="72" height="72" alt="Post ads" style="display:block; border:0; width:52px; height:52px;  margin:0 auto 16px auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:9px; color:#64748B;" />
                                                    <p style="margin:0 0 8px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:600; line-height:1.3; color:#3F3F3F; text-align:center; text-transform:uppercase; letter-spacing:0.02em;">POST ADS FREE</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.5; color:#6E7D8A; text-align:center;">Sell products quickly.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="30%" style="width:30%; padding:0 12px; vertical-align:top;" valign="top">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF; border-radius:18px;">
                                            <tr>
                                                <td align="center" style="padding:26px 14px 28px 14px; margin:0; vertical-align:top; text-align:center;">
                                                    <img src="{{ asset('assets/web/images/search-image.png') }}" width="52" height="52" alt="Explore" style="display:block; border:0; width:65px; height:65px;  margin:0 auto 16px auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:9px; color:#64748B;" />
                                                    <p style="margin:0 0 8px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:15px; font-weight:600; line-height:1.3; color:#3F3F3F; text-align:center; text-transform:uppercase; letter-spacing:0.02em;">EXPLORE LISTINGS</p>
                                                    <p style="margin:0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:13px; font-weight:500; line-height:1.5; color:#6E7D8A; text-align:center;">Discover great deals.</p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td width="30%" style="width:30%; padding:0 8px; vertical-align:top;" valign="top">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%; border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0; background-color:#FFFFFF;  border-radius:18px;">
                                            <tr>
                                                <td align="center" style="padding:26px 14px 28px 14px; margin:0; vertical-align:top; text-align:center;">
                                                    <img src="{{ asset('assets/web/images/message-image.png') }}" width="72" height="72" alt="Connect" style="display:block; border:0; width:52px; height:52px; margin:0 auto 16px auto; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:9px; color:#64748B;" />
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
                            <h2 style="margin:0 0 16px 0; padding:0; font-family:'Inter', Arial, Helvetica, sans-serif; font-size:23px; font-weight:700; line-height:1.3; text-align:center; color:#3F3F3F; text-transform:uppercase; letter-spacing:0.04em;">GETTING STARTED IS EASY</h2>
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="width:100%;  border-collapse:collapse; mso-table-lspace:0; mso-table-rspace:0;">
                                <tr>
                                    <td style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;   font-size:18px; font-weight:500; line-height:1.65; color:#6E7D8A; text-align:center;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Complete your profile to build trust</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;  font-size:18px; font-weight:500; line-height:1.65; color:#6E7D8A; text-align:center;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Add your first listing with clear photos</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;  font-size:18px; font-weight:500; line-height:1.65; color:#6E7D8A; text-align:center;"><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Save favorites to keep track of deals</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; font-family:'Inter', Arial, Helvetica, sans-serif;  font-size:18px; font-weight:500; line-height:1.65; color:#6E7D8A; text-align:center; "><span style="color:#4B5563; font-size:20px; font-weight:700;">✓</span> Get instant responses from our community</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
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
