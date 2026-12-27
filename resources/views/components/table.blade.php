@props(['sticky' => false])
<div class="table-wrap {{ $sticky ? 'sticky-head' : '' }}" {{ $attributes }}><table>{{ $slot }}</table></div>
