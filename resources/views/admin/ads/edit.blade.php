@extends('admin.layout')

@section('title', 'Edit Advertisement')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Edit Advertisement</h5>
        <a href="{{ route('admin.ads.index') }}" class="btn btn-light btn-sm border">Cancel</a>
    </div>
    
    <form action="{{ route('admin.ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data" data-upload-progress="true">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Campaign Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" value="{{ $ad->title }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Target Link URL</label>
                    <input type="url" name="link_url" class="form-control" value="{{ $ad->link_url }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Ad Image</label>
                    @if($ad->image_path)
                        <div class="mb-2">
                            <img src="{{ str_starts_with($ad->image_path, 'http') ? $ad->image_path : asset('storage/' . $ad->image_path) }}" alt="Ad Image" class="img-fluid rounded" style="max-height: 100px;">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control" accept="image/*,video/*">
                    <small class="text-muted mt-1 d-block">Leave empty to keep existing image.</small>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Position <span class="text-danger">*</span></label>
                    <select name="position" class="form-control" required>
                        <option value="sidebar-top" {{ $ad->position == 'sidebar-top' ? 'selected' : '' }}>Sidebar Top</option>
                        <option value="sidebar-bottom" {{ $ad->position == 'sidebar-bottom' ? 'selected' : '' }}>Sidebar Bottom</option>
                        <option value="mid-article" {{ $ad->position == 'mid-article' ? 'selected' : '' }}>Mid-Article</option>
                        <option value="footer-banner" {{ $ad->position == 'footer-banner' ? 'selected' : '' }}>Footer Banner</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Ad Type</label>
                    <select name="ad_type" class="form-control">
                        <option value="image" {{ $ad->ad_type == 'image' ? 'selected' : '' }}>Standard Image</option>
                        <option value="video" {{ $ad->ad_type == 'video' ? 'selected' : '' }}>Video Ad</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">Start Date (Optional)</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $ad->start_date ? \Carbon\Carbon::parse($ad->start_date)->format('Y-m-d') : '') }}">
                    <div class="form-text small">Ad will appear at this date automatically.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">End Date (Optional)</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $ad->end_date ? \Carbon\Carbon::parse($ad->end_date)->format('Y-m-d') : '') }}">
                    <div class="form-text small">Ad will be removed at this date automatically.</div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-save me-2"></i> Update Advertisement</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
