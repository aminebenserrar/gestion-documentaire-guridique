<a href="{{ route('reviews.lab', $doc) }}" class="kanban-card {{ $priority }}" style="text-decoration:none;color:inherit;display:block">
    <div class="ref">DOC-{{ str_pad($doc->id, 5, '0', STR_PAD_LEFT) }}</div>
    <h4>{{ $doc->titre }}</h4>
    @include('partials.status-badge', ['status' => $doc->statut])
    <div class="meta">
        <span><i data-lucide="clock" style="width:12px;height:12px;vertical-align:-2px"></i> {{ optional($doc->dateCreation)->diffForHumans() }}</span>
        <div class="avatars"><span>{{ $ini }}</span></div>
    </div>
</a>
