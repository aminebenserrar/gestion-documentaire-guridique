<x-app-layout>
@push('title') Modifier {{ $user->nom }} @endpush

@include('partials.page-title', [
    'crumbs' => 'Pilotage / <a href="'.route('admin.users.index').'">Utilisateurs</a> / <b>'.e($user->nom).'</b>',
    'title'  => 'Modifier le compte de '.$user->nom,
])

<div class="card" style="max-width:780px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @include('admin.users._form')
        </form>
    </div>
</div>
</x-app-layout>
