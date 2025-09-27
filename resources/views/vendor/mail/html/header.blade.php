@props(['url'])
<tr>
<td class="header">
<a href="https://part-mart.net/" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://app.part-mart.net/storage/vendors/images/logo.svg" class="logo" alt="Part Mart Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
