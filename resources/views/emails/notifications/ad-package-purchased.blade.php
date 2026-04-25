@component('mail::message')
# {{ $title }}

{{ $greeting }}

{{ $body }}

Your purchase has been recorded successfully.

@if(!empty($actionUrl) && !empty($actionText))
@component('mail::button', ['url' => $actionUrl])
{{ $actionText }}
@endcomponent
@endif

Regards,<br>
{{ $appName }}
@endcomponent
