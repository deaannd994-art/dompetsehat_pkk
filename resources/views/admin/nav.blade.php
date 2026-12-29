<nav class="admin-nav" aria-label="Menu Pengurus PKK">
  <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Ringkasan</a>
  <a href="{{ route('admin.groups.index') }}" class="admin-nav-link {{ request()->routeIs('admin.groups.*') ? 'active' : '' }}">🌸 Kelompok PKK</a>
  <a href="{{ route('admin.tips.index') }}" class="admin-nav-link {{ request()->routeIs('admin.tips.*') ? 'active' : '' }}">💡 Tips Harian</a>
  <a href="{{ route('admin.announcements.index') }}" class="admin-nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">📣 Pengumuman</a>
  <a href="{{ route('admin.ojk.index') }}" class="admin-nav-link {{ request()->routeIs('admin.ojk.*') ? 'active' : '' }}">🛡️ Referensi OJK</a>
</nav>
