@extends('admin.layout')

@section('title', 'Create Advertisement')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Create New Advertisement</h5>
        <a href="{{ route('admin.ads.index') }}" class="btn btn-light btn-sm border">Cancel</a>
    </div>
    
    <form action="{{ route('admin.ads.store') }}" method="POST" enctype="multipart/form-data" data-upload-progress="true">
        @csrf
        <div class="row g-4">
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label fw-bold">Campaign Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required placeholder="Internal name for this ad">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Target Link URL</label>
                    <input type="url" name="link_url" class="form-control" placeholder="https://example.com">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Ad Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*,video/*" required>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Position <span class="text-danger">*</span></label>
                    <select name="position" class="form-control" required>
                        <option value="sidebar-top">Sidebar Top</option>
                        <option value="sidebar-bottom">Sidebar Bottom</option>
                        <option value="mid-article">Mid-Article</option>
                        <option value="footer-banner">Footer Banner</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Ad Type</label>
                    <select name="ad_type" class="form-control">
                        <option value="image">Standard Image</option>
                        <option value="video">Video Ad</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">Start Date (Optional)</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                    <div class="form-text small">Ad will appear at this date automatically.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-muted">End Date (Optional)</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                    <div class="form-text small">Ad will be removed at this date automatically.</div>
                </div>
                
                <div class="mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-save me-2"></i> Save Advertisement</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
