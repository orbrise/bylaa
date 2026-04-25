@component('mail::message')
# {{ $title }}

{{ $greeting }}

{{ $body }}

If this change was not made by you, please review your account activity immediately.

@if(!empty($actionUrl) && !empty($actionText))
@component('mail::button', ['url' => $actionUrl])
{{ $actionText }}
@endcomponent
@endif

Regards,<br>
{{ $appName }}
@endcomponent
