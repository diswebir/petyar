@if($paginator->hasPages())
<nav class="pagination">
  @if($paginator->onFirstPage())<span>قبلی</span>@else<a href="{{ $paginator->previousPageUrl() }}">قبلی</a>@endif
  @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
    @if($page == $paginator->currentPage())<span class="current">{{ \App\Support\Fa::digits($page) }}</span>@else<a href="{{ $url }}">{{ \App\Support\Fa::digits($page) }}</a>@endif
  @endforeach
  @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">بعدی</a>@else<span>بعدی</span>@endif
</nav>
@endif
