<li class="nav-item dropdown {{ Route::is('admin.nutrition.*') ? 'active' : '' }}">
    <a href="javascript:;" class="nav-link has-dropdown"><i
            class="fas fa-dumbbell"></i><span>{{ __('Nutrition Schedule') }}</span></a>

    <ul class="dropdown-menu">
        @adminCan('nutrition.routine.management')
            <li class="{{ Route::is('admin.nutrition.routine.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.nutrition.routine.index') }}">
                    {{ __('Routine List') }}
                </a>
            </li>
        @endadminCan
        @adminCan('nutrition.schedule.management')
            <li class="{{ Route::is('admin.nutrition.assign.routine.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.nutrition.assign.routine.index') }}">
                    {{ __('Assign Routine') }}
                </a>
            </li>
        @endadminCan
    </ul>
</li>
