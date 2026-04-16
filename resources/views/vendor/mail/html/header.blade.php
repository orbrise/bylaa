@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img
    src="{{ rtrim((string) config('app.url'), '/') . '/assets/web/images/logo/logo.svg' }}"
    class="logo"
    alt="{{ config('app.name') }}"
    style="max-height: 52px; width: auto;"
>
</a>
</td>
</tr>
