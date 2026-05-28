<x-app-layout>
@push('title') Nouveau document @endpush

@include('partials.page-title', [
    'crumbs' => 'Productivité / <a href="'.route('documents.index').'">Brouillons</a> / <b>Nouveau</b>',
    'title'  => 'Saisie d\'un nouveau document',
])

<div class="card" style="max-width:920px">
    <div class="card-body">
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
            @include('documents._form')
        </form>
    </div>
</div>
</x-app-layout>
