<?php

namespace App\Http\Middleware\Concerns;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait RedirectsAdminPermissionDenied
{
    /**
     * Redirect with flash error without creating a loop when "back" is the forbidden URL.
     */
    protected function redirectPermissionDenied(Request $request, string $message): RedirectResponse
    {
        $dashboard = route('admin.dashboard');
        $previous = url()->previous();

        if ($previous === '' || $previous === null) {
            return redirect()->to($dashboard)->with('error', $message);
        }

        if (rtrim($previous, '/') === rtrim($request->fullUrl(), '/')) {
            return redirect()->to($dashboard)->with('error', $message);
        }

        $prevPath = parse_url($previous, PHP_URL_PATH);
        $currPath = '/'.$request->path();

        if ($prevPath === null || $prevPath === '') {
            return redirect()->to($dashboard)->with('error', $message);
        }

        if (rtrim($prevPath, '/') === rtrim($currPath, '/')) {
            return redirect()->to($dashboard)->with('error', $message);
        }

        return redirect()->to($previous)->with('error', $message);
    }
}
