<li class="nav-item">
    <a href="{{ route('profile.theme') }}" class="nav-link @if(! dark_theme($defaultDark ?? false)) d-none @endif" data-theme-value="light" aria-label="{{ trans('messages.theme.light') }}">
        <i class="bi bi-sun" title="{{ trans('messages.theme.light') }}" data-bs-toggle="tooltip" data-bs-placement="bottom"></i>
    </a>
    <a href="{{ route('profile.theme') }}" class="nav-link @if(dark_theme($defaultDark ?? false)) d-none @endif" data-theme-value="dark" aria-label="{{ trans('messages.theme.dark') }}">
        <i class="bi bi-moon-stars" title="{{ trans('messages.theme.dark') }}" data-bs-toggle="tooltip" data-bs-placement="bottom"></i>
    </a>
</li>
