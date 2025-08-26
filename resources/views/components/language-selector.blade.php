<div class="dropdown">
    <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" id="languageSelector" data-bs-toggle="dropdown">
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
    </button>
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