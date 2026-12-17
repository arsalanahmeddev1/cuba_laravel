@php
    $modules = dynamic_sidebar();
@endphp

<div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
    <div class="logo-wrapper dashboard-brand-logo-wrap">
        <a href="{{ route('admin.dashboard') }}">
            <img class="img-fluid for-light dashboard-brand-logo" src="{{ $dashboardBranding['logoLight'] }}" alt="" />
            <img class="img-fluid for-dark dashboard-brand-logo" src="{{ $dashboardBranding['logoDark'] }}" alt="" />
        </a>

        <div class="back-btn">
            <i class="fa-solid fa-angle-left"></i>
        </div>
    </div>

    <nav class="sidebar-main">
        <div class="left-arrow" id="left-arrow">
            <i data-feather="arrow-left"></i>
        </div>

        <div id="sidebar-menu">
            <ul class="sidebar-links" id="simple-bar">
                <li class="back-btn">
                    <div class="mobile-back text-end">
                        <span>Back</span>
                        <i class="fa-solid fa-angle-right ps-2" aria-hidden="true"></i>
                    </div>
                </li>

                <li class="pin-title sidebar-main-title">
                    <div>
                        <h6>Pinned</h6>
                    </div>
                </li>

                @foreach ($modules as $module)
                    @php
                        $hasChildren = $module->children && $module->children->count() > 0;
                    @endphp

                    <li class="sidebar-list">
                        <i class="fa-solid fa-thumbtack"></i>

                        <a
                            href="{{ $hasChildren ? '#' : (Route::has($module->route_name) ? route($module->route_name) : '#') }}"
                            class="sidebar-link sidebar-title {{ $hasChildren ? '' : 'link-nav' }}"
                            @if ($hasChildren) aria-expanded="false" @endif
                        >
                            <span class="theme-icons">
                                <i class="{{ $module->icon }}"></i>
                            </span>

                            <span>{{ $module->name }}</span>

                            @if ($hasChildren)
                                <div class="according-menu">
                                    <i class="fa-solid fa-angle-right"></i>
                                </div>
                            @endif
                        </a>

                        @if ($hasChildren)
                            <ul class="sidebar-submenu">
                                @foreach ($module->children as $child)
                                    @php
                                        $hasGrandChildren = $child->children && $child->children->count() > 0;
                                    @endphp
                                    <li>
                                        @if ($hasGrandChildren)
                                            <a class="submenu-title" href="#">{{ $child->name }}</a>
                                            <ul class="sidebar-submenu">
                                                @foreach ($child->children as $grand)
                                                    <li>
                                                        <a href="{{ Route::has($grand->route_name) ? route($grand->route_name) : '#' }}">
                                                            {{ $grand->name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <a href="{{ Route::has($child->route_name) ? route($child->route_name) : '#' }}">
                                                {{ $child->name }}
                                            </a>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="right-arrow" id="right-arrow">
            <i data-feather="arrow-right"></i>
        </div>
    </nav>
</div>
