@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo-v2.1.png" class="logo" alt="Laravel Logo">
@else
<span style="color: #b61c32; font-size: 22px; font-weight: 700; letter-spacing: -0.01em;">{!! $slot !!}</span>
@endif
</a>
</td>
</tr>
