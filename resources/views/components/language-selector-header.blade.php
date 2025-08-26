<div class="nav-item dropdown">
    <a class="nav-link dropdown-toggle btn btn-outline-secondary ms-2 px-3" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown">
        @switch(app()->getLocale())
            @case('fr')
                <i class="fas fa-flag me-1"></i> FR
                @break
            @case('en')
                <i class="fas fa-flag me-1"></i> EN
                @break
            @case('es')
                <i class="fas fa-flag me-1"></i> ES
                @break
            @default
                <i class="fas fa-globe me-1"></i> {{ strtoupper(app()->getLocale()) }}
        @endswitch
    </a>
    <ul class="dropdown-menu">
        <li>
            <a class="dropdown-item {{ app()->getLocale() == 'fr' ? 'active' : '' }}" 
               href="{{ request()->fullUrlWithQuery(['lang' => 'fr']) }}">
                <i class="fas fa-flag me-2"></i> Français
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ app()->getLocale() == 'en' ? 'active' : '' }}" 
               href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}">
                <i class="fas fa-flag me-2"></i> English
            </a>
        </li>
        <li>
            <a class="dropdown-item {{ app()->getLocale() == 'es' ? 'active' : '' }}" 
               href="{{ request()->fullUrlWithQuery(['lang' => 'es']) }}">
                <i class="fas fa-flag me-2"></i> Español
            </a>
        </li>
    </ul>
</div>