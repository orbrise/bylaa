<?php

namespace App\Http\Controllers\Web;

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
            'supportEmail' => (string) $request->query('support_email', 'support@bylaa.com'),
            'unsubscribeUrl' => (string) $request->query('unsubscribe_url', url('/my-account/notifications')),
            'listing1Url' => (string) $request->query('listing1_url', url('/ads')),
            'listing2Url' => (string) $request->query('listing2_url', url('/ads')),
            'listing3Url' => (string) $request->query('listing3_url', url('/ads')),
            'tip1Url' => (string) $request->query('tip1_url', url('/anti-scam')),
            'tip2Url' => (string) $request->query('tip2_url', url('/ads')),
            'planName' => (string) $request->query('plan_name', 'PRO MEMBER'),
            'planStatusLabel' => (string) $request->query('plan_status', 'Active'),
        ];

        if ($selectedTemplate === 'account-reset-password') {
            $data['expiresInMinutes'] = (int) $request->query(
                'expires_minutes',
                (int) config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60)
            );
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
