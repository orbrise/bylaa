@component('mail::message')
# {{ $title }}

{{ $greeting }}

{{ $body }}

Your listing is now visible to buyers.

@if(!empty($actionUrl) && !empty($actionText))
@component('mail::button', ['url' => $actionUrl])
{{ $actionText }}
@endcomponent
@endif

Regards,<br>
{{ $appName }}
@endcomponent
