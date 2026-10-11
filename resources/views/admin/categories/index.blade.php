@extends('admin.layout')

@section('title', 'Manage Categories')

@section('content')
<div class="row g-4">
    <!-- Categories List -->
    <div class="col-md-8">
        <div class="admin-panel">
            <div class="admin-panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="fw-bold mb-0">Categories List</h5>
                    <a href="#categoryFormCard" class="btn btn-primary btn-sm fw-bold d-md-none text-nowrap shadow-sm" onclick="setTimeout(function(){document.getElementById('categoryNameInput')?.focus();}, 150);">
                        <i class="fa fa-plus me-1"></i> Record New Category
                    </a>
                </div>
                <div class="d-flex gap-2">
                    <form id="bulkDeleteForm" action="{{ route('admin.categories.bulk-destroy') }}" method="POST" class="d-none me-2" onsubmit="return confirm('Are you sure you want to delete all selected categories?')">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                            <i class="fa fa-trash me-1"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                        </button>
                    </form>
                    <div class="table-search">
                        <i class="fa fa-search"></i>
                        <input type="text" placeholder="Search categories...">
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Created At</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="{{ $category->id }}" class="form-check-input row-checkbox" form="bulkDeleteForm"></td>
                            <td class="fw-bold">{{ $category->name }}</td>
                            <td class="text-muted">{{ $category->slug }}</td>
                            <td>{{ $category->created_at->format('M d, Y') }}</td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-light border"><i class="fa fa-pen text-primary"></i></a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this category?')"><i class="fa fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                No categories found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
    
    <!-- Add/Edit Category Form -->
    <div class="col-md-4" id="categoryFormCard">
        <div class="admin-panel bg-light border-0 shadow-sm">
            <h5 class="fw-bold mb-4">{{ isset($category) ? 'Edit Category' : 'Add New Category' }}</h5>
            <form action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" method="POST">
                @csrf
                @if(isset($category))
                    @method('PUT')
                @endif
                <div class="mb-3">
                    <label class="form-label fw-bold">Name <span class="text-danger">*</span></label>
                    <input type="text" id="categoryNameInput" name="name" class="form-control" required placeholder="e.g. Technology" value="{{ $category->name ?? '' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Icon Class (FontAwesome)</label>
                    <input type="text" name="icon" class="form-control" placeholder="e.g. fa-laptop" value="{{ $category->icon ?? 'fa-newspaper' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Brand Color (Hex)</label>
                    <input type="text" name="color" class="form-control" placeholder="e.g. #1a56db" value="{{ $category->color ?? '#1a56db' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ $category->sort_order ?? 0 }}">
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">{{ isset($category) ? 'Update Category' : 'Create Category' }}</button>
                @if(isset($category))
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light w-100 mt-2 border">Cancel Edit</a>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
