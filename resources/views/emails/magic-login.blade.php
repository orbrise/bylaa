<x-mail::message>
# Sign in to {{ config('app.name') }}

This link will sign you in without a password. It expires in **{{ $expiresInMinutes }} minute@unless($expiresInMinutes === 1)s@endunless**.

If you did not request this, you can ignore this email.

<x-mail::button :url="$actionUrl">
Sign in
</x-mail::button>

This link is single-use. For a new link, return to the login page and use “Send magic login link” again.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
