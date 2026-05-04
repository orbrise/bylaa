<?php

namespace App\Http\Controllers\Web;

use App\Helpers\SettingsHelper;
use App\Services\AdService;
use App\Services\UserNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Mail\Markdown;
use Illuminate\Support\Facades\View;

class EmailTemplatePreviewController
{
    /**
     * Render a browser preview for notification email templates.
     *
     * Query params:
     * - template: account-update|account-created|...|magic-login|...
     * - title, body, greeting, action_text, action_url, app_name, reset_url, expires_minutes (for magic-login)
     */
    public function __invoke(Request $request, Markdown $markdown): Response
    {
        $isLocalEnvironment = app()->environment(['local', 'testing']);
        $isLoopbackHost = in_array($request->getHost(), ['127.0.0.1', 'localhost'], true);

        if (! $isLocalEnvironment && ! $isLoopbackHost) {
            abort(404);
        }

        $allowedTemplates = [
            'account-update' => 'emails.notifications.account-update',
            'account-created' => 'emails.notifications.account-created',
            'account-changed' => 'emails.notifications.account-changed',
            'account-reset-password' => 'emails.notifications.account-reset-password',
            'magic-login' => 'emails.magic-login',
            'ad-package-purchased' => 'emails.notifications.ad-package-purchased',
            'ad-activated' => 'emails.notifications.ad-activated',
            'subscription-created' => 'emails.notifications.subscription-created',
            'subscription-near-expire' => 'emails.notifications.subscription-near-expire',
        ];

        $selectedTemplate = (string) $request->query('template', 'account-update');
        $view = $allowedTemplates[$selectedTemplate] ?? null;

        if ($view === null) {
            return response('Unknown email template.', 404);
        }

        $defaultBody = $selectedTemplate === 'account-update' ? '' : 'Preview email content goes here.';
        $contactDefaults = SettingsHelper::mailContactDefaults();

        $data = [
            'title' => (string) $request->query('title', 'Preview title'),
            'body' => (string) $request->query('body', $defaultBody),
            'greeting' => (string) $request->query('greeting', 'Hello Jane,'),
            'actionText' => (string) $request->query('action_text', 'View'),
            'actionUrl' => (string) $request->query('action_url', url('/')),
            'resetUrl' => (string) $request->query('reset_url', $request->query('action_url', url('/'))),
            'appName' => (string) $request->query('app_name', (string) config('app.name')),
            'expiresInMinutes' => (int) $request->query('expires_minutes', (int) config('app.magic_link.expires', 15) ?: 15),
            'userName' => (string) $request->query('user_name', 'Jane'),
            'activatedOn' => (string) $request->query('activated_on', 'Jan 15, 2026'),
            'validUntilDate' => (string) $request->query('valid_until', 'Feb 15, 2027'),
            'amountPaid' => (string) $request->query('amount_paid', 'PKR 2,999.00'),
            'paymentMethod' => (string) $request->query('payment_method', 'Visa •••• 4242'),
            'transactionId' => (string) $request->query('transaction_id', 'ID-99283'),
            'postAdUrl' => (string) $request->query('post_ad_url', $request->query('action_url', url('/post'))),
            'exploreBenefitsUrl' => (string) $request->query('explore_benefits_url', $request->query('action_url', url('/my-account'))),
            'listingsUrl' => (string) $request->query('listings_url', url('/ads')),
            'supportEmail' => (string) $request->query('support_email', $contactDefaults['supportEmail']),
            'unsubscribeUrl' => (string) $request->query('unsubscribe_url', url('/my-account/notifications')),
            'listing1Url' => (string) $request->query('listing1_url', url('/ads')),
            'listing2Url' => (string) $request->query('listing2_url', url('/ads')),
            'listing3Url' => (string) $request->query('listing3_url', url('/ads')),
            'tip1Url' => (string) $request->query('tip1_url', url('/anti-scam')),
            'tip2Url' => (string) $request->query('tip2_url', url('/ads')),
            'planName' => (string) $request->query('plan_name', 'PRO MEMBER'),
            'planStatusLabel' => (string) $request->query('plan_status', 'Active'),
        ];

        $brandWord = trim(explode(' ', trim((string) $data['appName']))[0] ?? '');
        $brandWord = $brandWord !== '' ? $brandWord : 'bylaa';

        $data['brandDisplay'] = (string) $request->query('brand_display', strtolower($brandWord));
        $data['brandShortUpper'] = (string) $request->query('brand_short_upper', strtoupper($brandWord));
        $data['firstName'] = (string) $request->query('first_name', trim(explode(' ', trim((string) $data['userName']))[0] ?? ''));
        $data['supportAddr'] = (string) $request->query('support_addr', (string) $data['supportEmail']);
        $data['supportMailto'] = (string) $request->query('support_mailto', 'mailto:'.$data['supportAddr']);
        $data['supportHref'] = (string) $request->query('support_href', 'mailto:'.$data['supportAddr']);
        $data['supportPhone'] = (string) $request->query('support_phone_display', $contactDefaults['supportPhone']);
        $data['supportPhoneTel'] = (string) $request->query('support_phone_tel_href', $contactDefaults['supportPhoneTel']);
        $data['supportPhoneDisplay'] = (string) $request->query('support_phone_display', $contactDefaults['supportPhone']);
        $data['supportPhoneTelHref'] = (string) $request->query('support_phone_tel_href', $contactDefaults['supportPhoneTel']);
        $data['whatsappSupportUrl'] = (string) $request->query('whatsapp_href', $contactDefaults['whatsappSupportUrl']);
        $data['whatsappHref'] = (string) $request->query('whatsapp_href', $contactDefaults['whatsappSupportUrl']);
        $data['fbUrl'] = (string) $request->query('fb_url', '#');
        $data['igUrl'] = (string) $request->query('ig_url', '#');
        $data['twUrl'] = (string) $request->query('tw_url', '#');
        $data['facebookUrl'] = (string) $request->query('facebook_url', (string) $data['fbUrl']);
        $data['instagramUrl'] = (string) $request->query('instagram_url', (string) $data['igUrl']);
        $data['twitterUrl'] = (string) $request->query('twitter_url', (string) $data['twUrl']);
        $data['copyrightYear'] = (int) $request->query('copyright_year', (int) date('Y'));
        $data['postUrl'] = (string) $request->query('post_url', (string) $data['postAdUrl']);
        $data['exploreUrl'] = (string) $request->query('explore_url', (string) $data['listingsUrl']);
        $data['name'] = (string) $request->query('name', (string) $data['userName']);
        $data['activated'] = (string) $request->query('activated', (string) $data['activatedOn']);
        $data['validUntil'] = (string) $request->query('valid_until_display', (string) $data['validUntilDate']);
        $data['amount'] = (string) $request->query('amount', (string) $data['amountPaid']);
        $data['payMethod'] = (string) $request->query('pay_method', (string) $data['paymentMethod']);
        $data['txId'] = (string) $request->query('tx_id', (string) $data['transactionId']);
        $data['planNameDisplay'] = (string) $request->query('plan_name_display', (string) $data['planName']);
        $data['planStatusDisplay'] = (string) $request->query('plan_status_display', (string) $data['planStatusLabel']);
        $data['benefitsButtonUrl'] = (string) $request->query('benefits_button_url', (string) $data['exploreBenefitsUrl']);
        $data['salutationName'] = (string) $request->query('salutation_name', ((string) $data['userName']) !== '' ? (string) $data['userName'] : 'there');
        $adService = app(AdService::class);
        $catalog = $adService->simplePackagesCatalogForAdActivatedMail();
        $data['upsellSimplePackages'] = $catalog !== [] ? $catalog : [
            ['slug' => 'top-ad', 'title' => 'Top Ad', 'short_description' => 'Higher placement in search results.', 'icon_svg' => $adService->packageIconSvgForEmail(null, 1)],
            ['slug' => 'gallery-ad', 'title' => 'Gallery Ad', 'short_description' => 'Featured gallery placement.', 'icon_svg' => $adService->packageIconSvgForEmail(null, 2)],
            ['slug' => 'premium-ad', 'title' => 'Premium Ad', 'short_description' => 'Premium styling and visibility.', 'icon_svg' => $adService->packageIconSvgForEmail(null, 3)],
        ];

        if ($selectedTemplate === 'account-reset-password') {
            $data['expiresInMinutes'] = (int) $request->query(
                'expires_minutes',
                (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60)
            );
        }

        if ($selectedTemplate === 'magic-login') {
            $data = app(UserNotificationService::class)->magicLoginMailViewData(
                (string) $request->query('action_url', url('/')),
                (($un = (string) $request->query('user_name', 'Jane')) !== '') ? $un : null,
                $request->query('app_name') !== null ? (string) $request->query('app_name') : null,
            );
            if ($request->has('expires_minutes')) {
                $data['expiresInMinutes'] = (int) $request->query('expires_minutes');
            }
        }

        $htmlOnlyTemplates = [
            'account-update' => 'emails.notifications.account-update',
            'ad-package-purchased' => 'emails.notifications.ad-package-purchased',
            'ad-activated' => 'emails.notifications.ad-activated',
            'account-reset-password' => 'emails.notifications.account-reset-password',
            'magic-login' => 'emails.magic-login',
            'subscription-created' => 'emails.notifications.subscription-created',
            'account-created' => 'emails.notifications.account-created',
        ];

        if (isset($htmlOnlyTemplates[$selectedTemplate])) {
            $html = View::make($htmlOnlyTemplates[$selectedTemplate], $data)->render();

            return response($html, 200)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }

        return response($markdown->render($view, $data)->toHtml(), 200)
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }
}
