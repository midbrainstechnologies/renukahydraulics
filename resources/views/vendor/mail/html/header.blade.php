@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://drive.google.com/uc?export=view&id=19bFqsQnqmGTAMYlj_IEcvv5dfKKieaan" style="width: 100% !important"  class="logo" alt="Company Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
