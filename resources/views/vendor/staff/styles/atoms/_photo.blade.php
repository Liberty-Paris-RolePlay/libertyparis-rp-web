{{-- Le cadre fixe la taille, l'image le remplit en étant recadrée : jamais déformée. --}}
<div class="staff-photo">
    @if($photo = $staff->photoUrl())
        @php($portrait = $staff->image ? \Azuriom\Support\Thumbnail::for('staff', $staff->image) : null)
        @if($portrait)<a href="{{ $photo }}" class="position-absolute top-0 start-0 w-100 h-100">@endif
        <img src="{{ $portrait['url'] ?? $photo }}" alt="{{ $staff->name }}" loading="lazy" decoding="async"
             @if($portrait && $portrait['width']) width="{{ $portrait['width'] }}" height="{{ $portrait['height'] }}" @endif>
        @if($portrait)</a>@endif
    @else
        <i class="bi bi-person-fill" aria-hidden="true"></i>
    @endif
</div>
