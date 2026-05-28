@php
    $map = [
        'SAISI'   => ['cls' => 'badge-saisi',   'label' => 'Saisi'],
        'VALIDE'  => ['cls' => 'badge-valide',  'label' => 'Validé'],
        'ARCHIVE' => ['cls' => 'badge-archive', 'label' => 'Archivé'],
        'REJETE'  => ['cls' => 'badge-rejete',  'label' => 'Rejeté'],
    ];
    $info = $map[$status] ?? ['cls' => 'badge-saisi', 'label' => $status];
@endphp
<span class="badge {{ $info['cls'] }}">{{ $info['label'] }}</span>
