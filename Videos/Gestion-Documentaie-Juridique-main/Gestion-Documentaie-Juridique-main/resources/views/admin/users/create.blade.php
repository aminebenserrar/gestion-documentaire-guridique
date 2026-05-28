<x-app-layout>
@push('title') Nouvel utilisateur @endpush

@include('partials.page-title', [
    'crumbs' => 'Pilotage / <a href="'.route('admin.users.index').'">Utilisateurs</a> / <b>Nouveau</b>',
    'title'  => 'Inviter un nouvel utilisateur',
])

<div class="card" style="max-width:780px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @include('admin.users._form')
        </form>
    </div>
</div>
</x-app-layout>
