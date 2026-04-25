@component('mail::message')
# {{ $title }}

{{ $greeting }}

{{ $body }}

Thank you for subscribing.

@if(!empty($actionUrl) && !empty($actionText))
@component('mail::button', ['url' => $actionUrl])
{{ $actionText }}
@endcomponent
@endif

Regards,<br>
{{ $appName }}
@endcomponent
