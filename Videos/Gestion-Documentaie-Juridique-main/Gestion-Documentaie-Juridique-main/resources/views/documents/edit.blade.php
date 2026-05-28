<x-app-layout>
@push('title') Modifier document @endpush

@include('partials.page-title', [
    'crumbs' => 'Productivité / <a href="'.route('documents.index').'">Brouillons</a> / <b>'.e($document->titre).'</b>',
    'title'  => 'Modifier — '.$document->titre,
])

<div class="card" style="max-width:920px">
    <div class="card-body">
        <form method="POST" action="{{ route('documents.update', $document) }}" enctype="multipart/form-data">
            @include('documents._form')
        </form>
    </div>
</div>
</x-app-layout>
