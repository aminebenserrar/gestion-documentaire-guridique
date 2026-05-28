{{-- Usage: @include('partials.page-title', ['crumbs' => 'Module / <b>Page</b>', 'title' => '...', 'actions' => '...']) --}}
<div class="page-title">
    <div>
        @isset($crumbs)<div class="crumbs">{!! $crumbs !!}</div>@endisset
        <h1>{{ $title }}</h1>
    </div>
    @isset($actions)
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">{!! $actions !!}</div>
    @endisset
</div>
