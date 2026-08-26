@extends('admin.layout')

@section('title', 'Edit Article')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Edit Article</h5>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-light btn-sm border">Cancel</a>
    </div>
    
    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Article Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ $article->title }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="15" required>{{ $article->content }}</textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $article->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Featured Image</label>
                    <div class="mb-2" style="{{ $article->featured_image ? '' : 'display: none;' }}">
                        <img id="imagePreview" src="{{ $article->featured_image ? asset('storage/' . $article->featured_image) : '#' }}" alt="Featured Image" class="img-fluid rounded" style="max-height: 150px; object-fit: cover;">
                    </div>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <small class="text-muted mt-1 d-block">Recommended size: 1200x800px. Leave empty to keep existing image.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Publish Status</label>
                    <select name="is_published" class="form-control">
                        @if(auth()->user() && auth()->user()->isAdmin())
                            <option value="1" {{ $article->status === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="0" {{ $article->status !== 'published' ? 'selected' : '' }}>Save as Draft / Pending</option>
                        @else
                            <option value="1" {{ $article->status === 'pending' ? 'selected' : '' }}>Submit for Review</option>
                            <option value="0" {{ $article->status === 'draft' ? 'selected' : '' }}>Save as Draft</option>
                        @endif
                    </select>
                </div>
                
                @if(auth()->user() && auth()->user()->isAdmin())
                <div class="mb-3 form-check mt-3">
                    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" {{ $article->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-primary" for="is_featured"><i class="fa fa-star me-1"></i> Feature in Hero Banner</label>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_breaking" name="is_breaking" value="1" {{ $article->is_breaking ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-danger" for="is_breaking"><i class="fa fa-bolt me-1"></i> Mark as Breaking News</label>
                </div>
                @endif
                
                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-save me-2"></i> {{ auth()->user() && auth()->user()->isAdmin() ? 'Update Article' : 'Update & Submit' }}</button>
                </div>
            </div>
        </div>
    </form>
</div>

@section('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('imagePreview');
            output.src = reader.result;
            output.parentElement.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
@endsection
