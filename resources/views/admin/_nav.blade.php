<nav class="admin-nav" aria-label="Secciones de administración">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'activo' : '' }}">
        📊 Panel
    </a>
    <a href="{{ route('admin.reportes.index') }}" class="{{ request()->routeIs('admin.reportes.*') ? 'activo' : '' }}">
        🗂️ Reportes
    </a>
    <a href="{{ route('reportes.index') }}">🌐 Ver sitio público</a>
</nav>
