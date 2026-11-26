<a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><x-icon name="layout-dashboard" :size="18"/><span x-show="!collapsed || drawer">Ringkasan</span></a>
<<<<<<< HEAD
<a href="{{ route('admin.verifikasi.index') }}" class="side-link {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}"><x-icon name="shield-check" :size="18"/><span x-show="!collapsed || drawer">Antrean Verifikasi</span></a>
<a href="{{ route('admin.ulasan') }}" class="side-link {{ request()->routeIs('admin.ulasan') ? 'active' : '' }}"><x-icon name="messages-square" :size="18"/><span x-show="!collapsed || drawer">Moderasi Ulasan</span></a>
<a href="{{ route('admin.sektor.index') }}" class="side-link {{ request()->routeIs('admin.sektor.*') ? 'active' : '' }}"><x-icon name="building-2" :size="18"/><span x-show="!collapsed || drawer">Sektor Fasilitas</span></a>
<a href="{{ route('admin.pengguna') }}" class="side-link {{ request()->routeIs('admin.pengguna') ? 'active' : '' }}"><x-icon name="users" :size="18"/><span x-show="!collapsed || drawer">Manajemen Pengguna</span></a>
=======
<a href="{{ route('admin.verifikasi.index') }}" class="side-link {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}"><x-icon name="clipboard-list" :size="18"/><span x-show="!collapsed || drawer">Laporan Masuk</span></a>
<a href="{{ route('admin.ulasan') }}" class="side-link {{ request()->routeIs('admin.ulasan') ? 'active' : '' }}"><x-icon name="messages-square" :size="18"/><span x-show="!collapsed || drawer">Ulasan Masuk</span></a>
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
<a href="{{ route('admin.profil') }}" class="side-link {{ request()->routeIs('admin.profil') ? 'active' : '' }}"><x-icon name="user" :size="18"/><span x-show="!collapsed || drawer">Profil</span></a>
