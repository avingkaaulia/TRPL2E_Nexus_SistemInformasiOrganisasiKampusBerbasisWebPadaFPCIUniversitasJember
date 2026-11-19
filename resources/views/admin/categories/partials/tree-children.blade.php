@if($children->count() > 0)
    <div class="tree-children"
         style="margin-left: 24px; padding-left: 14px; border-left: 2px dashed #5C6844;">

        @foreach($children as $child)
            @php
                $grandChildren = $categories->where('parent_id', $child->id_category);
                $totalPostCount = $child->total_posts ?? $child->getTotalPostCountAttribute();
            @endphp

            <div class="tree-child mb-2">
                <div class="d-flex justify-content-between align-items-center gap-2 py-1">

                    {{-- Informasi kategori --}}
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <i class="bi bi-folder"
                           style="color: #5C6844; font-size: 15px;"></i>

                        <strong style="font-size: 15px;">
                            {{ $child->category_name }}
                        </strong>

                        @if($grandChildren->count() > 0)
                            <span class="badge bg-info">
                                {{ $grandChildren->count() }} sub
                            </span>
                        @endif

                        <span class="badge bg-secondary">
                            Direct: {{ DB::table('posts')->where('id_post_category', $child->id_category)->count() }}
                        </span>

                        <span class="badge bg-success">
                            Total: {{ $totalPostCount }} post
                        </span>
                    </div>

                    {{-- Tombol edit --}}
                    <div class="flex-shrink-0">
                        <a href="{{ route('admin.categories.edit', $child->id_category) }}"
                           class="btn btn-sm btn-warning d-flex align-items-center justify-content-center"
                           style="width: 38px; height: 34px; border-radius: 9px;"
                           title="Edit kategori">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </div>

                </div>

                {{-- Subkategori berikutnya --}}
                @if($grandChildren->count() > 0)
                    @include('admin.categories.partials.tree-children', [
                        'children' => $grandChildren,
                        'level' => $level + 1,
                        'categories' => $categories
                    ])
                @endif
            </div>
        @endforeach
    </div>
@endif
