<nav class="admin-subnav" aria-label="Administration">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Overview</a>
    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">Users</a>
    <a href="{{ route('admin.groups') }}" class="{{ request()->routeIs('admin.groups') ? 'active' : '' }}">Households</a>
    <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">Reports</a>
</nav>
