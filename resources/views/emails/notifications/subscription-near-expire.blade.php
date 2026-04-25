@component('mail::message')
# {{ $title }}

{{ $greeting }}

{{ $body }}

Renew early to avoid interruption of your account benefits.

@if(!empty($actionUrl) && !empty($actionText))
@component('mail::button', ['url' => $actionUrl])
{{ $actionText }}
@endcomponent
@endif

Regards,<br>
{{ $appName }}
@endcomponent
