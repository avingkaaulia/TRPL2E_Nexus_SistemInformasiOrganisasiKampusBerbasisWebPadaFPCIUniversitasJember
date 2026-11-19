{{-- resources/views/admin/categories/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Kelola Kategori - Admin FPCI UNEJ')
@section('page-title', 'Kelola Kategori')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-categories.css') }}">
@endpush

@section('content')
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif


{{-- Daftar kategori --}}
<div class="admin-card category-list-card">
    <div class="admin-card-header">
        <h4>
            <i class="bi bi-tags me-2"></i> Daftar Kategori
        </h4>

        <div class="category-header-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn-add-category">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </a>

            <span class="category-total">
                {{ $categories->count() }} kategori
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="admin-table category-table">
            <thead>
                <tr>
                    <th width="65">ID</th>
                    <th>Nama Kategori</th>
                    <th>Parent</th>
                    <th>Sub Kategori</th>
                    <th>Jumlah Post</th>
                    <th width="80">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    @php
                        $childCount = $categories->where('parent_id', $cat->id_category)->count();
                        $directPostCount = DB::table('posts')->where('id_post_category', $cat->id_category)->count();
                        $totalPostCount = $cat->total_posts ?? \App\Models\PostCategory::getTotalPostCount($cat->id_category);
                    @endphp
                    <tr>
                        <td class="category-id">{{ $cat->id_category }}</td>
                        <td class="category-name-cell">
                            @if($cat->parent_id)
                                <span class="category-indent">↳</span>
                            @endif
                            <strong>{{ $cat->category_name }}</strong>
                            @if($cat->parent_id)
                                <small class="text-muted">(sub)</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge-parent">
                                {{ $cat->parent ? $cat->parent->category_name : 'Kategori Utama' }}
                            </span>
                        </td>
                        <td>
                            @if($childCount > 0)
                                <span class="category-plain-count">{{ $childCount }} sub</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="category-post-count">
                                <span>Direct: <strong>{{ $directPostCount }}</strong></span>
                                <span>Total: <strong>{{ $totalPostCount }}</strong></span>
                            </div>
                        </td>
                        <td class="td-action">
                            <div class="dropdown">
                                <button class="btn-action btn-dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Aksi kategori {{ $cat->category_name }}">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.categories.edit', $cat->id_category) }}">
                                            <i class="bi bi-pencil me-2"></i> Edit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.categories.destroy', $cat->id_category) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="dropdown-item text-danger"
                                                onclick="return confirm('Hapus kategori {{ addslashes($cat->category_name) }}?')"
                                            >
                                                <i class="bi bi-trash me-2"></i> Hapus
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox category-empty-icon"></i>
                            <p class="mt-2 text-muted">Belum ada kategori</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


{{-- Struktur hierarki kategori --}}
<div class="admin-card category-hierarchy-card">

    {{-- Header --}}
    <div class="admin-card-header">
        <h4>
            <i class="bi bi-diagram-3 me-2"></i>
            Struktur Hierarki Kategori
        </h4>
    </div>

    {{-- Isi Struktur Hierarki --}}
    <div class="card-body p-3">
        <div class="category-tree">

            @forelse($categories->where('parent_id', null) as $root)

                @php
                    $rootDirectPosts = DB::table('posts')
                        ->where('id_post_category', $root->id_category)
                        ->count();

                    $totalRootPosts = $root->total_posts
                        ?? \App\Models\PostCategory::getTotalPostCount($root->id_category);
                @endphp

                <div class="tree-item">

                    {{-- Kategori Utama --}}
                    <div class="tree-root">
                        <div class="tree-root-main">
                            <i class="bi bi-folder-fill me-2" aria-hidden="true"></i>

                            <strong>{{ $root->category_name }}</strong>

                            <span class="tree-count">
                                Direct: <strong>{{ $rootDirectPosts }}</strong>
                            </span>

                            <span class="tree-count">
                                Total: <strong>{{ $totalRootPosts }}</strong> post
                            </span>
                        </div>

                        {{-- Tombol Edit Kategori Utama --}}
                        <a
                            href="{{ route('admin.categories.edit', $root->id_category) }}"
                            class="tree-edit-btn"
                            title="Edit kategori {{ $root->category_name }}"
                            aria-label="Edit kategori {{ $root->category_name }}"
                        >
                            <i class="bi bi-pencil-square"></i>
                            <span>Edit</span>
                        </a>
                    </div>

                    {{-- Subkategori --}}
                    @include('admin.categories.partials.tree-children', [
                        'children' => $categories->where('parent_id', $root->id_category),
                        'level' => 1,
                        'categories' => $categories
                    ])

                </div>

            @empty

                <div class="category-tree-empty">
                    <i class="bi bi-folder2-open"></i>
                    <p>Belum ada struktur kategori untuk ditampilkan.</p>
                </div>

            @endforelse

        </div>
    </div>

</div>



@endsection
