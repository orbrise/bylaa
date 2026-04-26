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
     * - template: account-update|account-created|account-changed|account-reset-password|ad-package-purchased|ad-activated|subscription-created|subscription-near-expire
     * - title, body, greeting, action_text, action_url, app_name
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

        $data = [
            'title' => (string) $request->query('title', 'Preview title'),
            'body' => (string) $request->query('body', 'Preview email content goes here.'),
            'greeting' => (string) $request->query('greeting', 'Hello Jane,'),
            'actionText' => (string) $request->query('action_text', 'View'),
            'actionUrl' => (string) $request->query('action_url', url('/')),
            'resetUrl' => (string) $request->query('reset_url', $request->query('action_url', url('/'))),
            'appName' => (string) $request->query('app_name', (string) config('app.name')),
        ];

        $htmlOnlyTemplates = [
            'ad-package-purchased' => 'emails.notifications.ad-package-purchased',
            'ad-activated' => 'emails.notifications.ad-activated',
            'account-reset-password' => 'emails.notifications.account-reset-password',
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
