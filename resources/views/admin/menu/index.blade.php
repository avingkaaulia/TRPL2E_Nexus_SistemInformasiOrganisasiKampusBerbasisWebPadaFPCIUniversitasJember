
{{-- resources/views/admin/menu/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Menu - Admin FPCI UNEJ')
@section('page-title', 'Kelola Menu Navigasi')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="menu-page">

    <div class="admin-card menu-list-card">

        {{-- HEADER --}}
        <div class="admin-card-header menu-header">
            <div class="menu-heading">
                <div class="menu-heading-icon">
                    <i class="bi bi-list-ul"></i>
                </div>
                <div>
                    <h4>Daftar Menu Navigasi</h4>
                    <p>Kelola menu navigasi website FPCI UNEJ</p>
                </div>
            </div>

            <div class="menu-header-actions">
                <span class="menu-total">
                    Total Menu: {{ $menus->count() }}
                </span>

                <a href="{{ route('admin.menu.create') }}" class="btn-add-menu">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Menu
                </a>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="admin-table menu-table">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Parent</th>
                        <th>Link</th>
                        <th class="text-center" width="90">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td>
                            @if($menu->id_menu_parent > 0)
                                <span class="menu-child">
                                    <i class="bi bi-arrow-return-right"></i>
                                    {{ $menu->menu_label }}
                                </span>
                            @else
                                <strong>{{ $menu->menu_label }}</strong>
                            @endif
                        </td>

                        <td>
                            @if($menu->parent)
                                <span class="menu-parent">
                                    {{ $menu->parent->menu_label }}
                                </span>
                            @else
                                <span class="menu-parent main-parent">

                                    Main Menu
                                </span>
                            @endif
                        </td>

                        <td>
                            <code class="menu-link">
                                {{ $menu->link }}
                            </code>
                        </td>

                        {{-- AKSI --}}
                        <td class="text-center">
                            <div class="dropdown">
                                <button
                                    class="btn-action btn-dropdown"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('admin.menu.edit', $menu->id_menu) }}">
                                            <i class="bi bi-pencil me-2"></i>
                                            Edit Menu
                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>
                                        <form action="{{ route('admin.menu.destroy', $menu->id_menu) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="dropdown-item text-danger"
                                                onclick="return confirm('Hapus menu {{ $menu->menu_label }}?')">
                                                <i class="bi bi-trash me-2"></i>
                                                Hapus Menu
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-inbox menu-empty-icon"></i>
                            <p class="mt-2 text-muted">Belum ada menu navigasi</p>

                            <a href="{{ route('admin.menu.create') }}"
                               class="btn-add-menu">
                                <i class="bi bi-plus-circle"></i>
                                Tambah Menu Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
