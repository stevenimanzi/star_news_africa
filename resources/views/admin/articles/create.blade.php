@extends('admin.layout')

@section('title', 'Write Article')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Compose New Article</h5>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-light btn-sm border">Cancel</a>
    </div>
    
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Article Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required placeholder="Enter an engaging title...">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                    <textarea name="content" class="form-control" rows="15" required placeholder="Write your article content here..."></textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Featured Image</label>
                    <div class="mb-2 rounded border bg-light d-flex align-items-center justify-content-center" id="imagePreviewWrap" style="display: none; height: 280px; overflow: hidden;">
                        <img id="imagePreview" src="#" alt="Featured Image" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>
                    <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                    <small class="text-muted mt-1 d-block">Recommended size: 1200x800px</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Additional Images</label>
                    <input type="file" name="gallery_images[]" id="galleryInput" class="form-control" accept="image/*" multiple onchange="previewGallery(event)">
                    <small class="text-muted mt-1 d-block">Optional. Add as many extra images as you like to appear alongside the article.</small>
                    <div id="galleryPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Publish Status</label>
                    <select name="is_published" class="form-control">
                        @if(auth()->user() && auth()->user()->isAdmin())
                            <option value="1">Publish Immediately</option>
                            <option value="0">Save as Draft</option>
                        @else
                            <option value="1">Submit for Review</option>
                            <option value="0">Save as Draft</option>
                        @endif
                    </select>
                </div>
                
                @if(auth()->user() && auth()->user()->isAdmin())
                <div class="mb-3 form-check mt-3">
                    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1">
                    <label class="form-check-label fw-bold text-primary" for="is_featured"><i class="fa fa-star me-1"></i> Feature in Hero Banner</label>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_breaking" name="is_breaking" value="1">
                    <label class="form-check-label fw-bold text-danger" for="is_breaking"><i class="fa fa-bolt me-1"></i> Mark as Breaking News</label>
                </div>
                @endif
                
                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-paper-plane me-2"></i> {{ auth()->user() && auth()->user()->isAdmin() ? 'Publish Article' : 'Submit for Review' }}</button>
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
            document.getElementById('imagePreviewWrap').style.display = 'flex';
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function previewGallery(event) {
        const container = document.getElementById('galleryPreview');
        container.innerHTML = '';
        Array.from(event.target.files).forEach(function (file) {
            const reader = new FileReader();
            reader.onload = function () {
                const thumb = document.createElement('div');
                thumb.className = 'rounded border bg-light d-flex align-items-center justify-content-center';
                thumb.style.cssText = 'width: 90px; height: 90px; overflow: hidden;';
                thumb.innerHTML = `<img src="${reader.result}" style="max-width:100%; max-height:100%; object-fit: contain;">`;
                container.appendChild(thumb);
            };
            reader.readAsDataURL(file);
        });
    }
</script>
@endsection
@endsection
