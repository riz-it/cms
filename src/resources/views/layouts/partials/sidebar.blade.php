<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}">
                        <i data-feather="home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title mt-2">Content</li>

                @can('article-list')
                    <li>
                        <a href="{{ route('articles.index') }}">
                            <i data-feather="file-text"></i>
                            <span>Artikel</span>
                        </a>
                    </li>
                @endcan

                @can('category-list')
                    <li>
                        <a href="{{ route('categories.index') }}">
                            <i data-feather="tag"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                @endcan

                @can('media-list')
                    <li>
                        <a href="{{ route('media.index') }}">
                            <i data-feather="image"></i>
                            <span>Media Library</span>
                        </a>
                    </li>
                @endcan

                <li class="menu-title mt-2">Management</li>

                @can('user-list')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i data-feather="users"></i>
                            <span>Manajemen User</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{ route('users.index') }}">Daftar User</a></li>
                            @can('role-list')
                                <li><a href="{{ route('roles.index') }}">Role & Hak Akses</a></li>
                            @endcan
                            @can('permission-list')
                                <li><a href="{{ route('permissions.index') }}">Izin (Permissions)</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                @can('setting-list')
                    <li class="menu-title mt-2">Settings</li>
                    <li>
                        <a href="{{ route('settings.index') }}">
                            <i data-feather="settings"></i>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                @endcan
            </ul>
        </div>
    </div>
</div>
