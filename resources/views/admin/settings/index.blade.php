@extends('admin.layout')

@section('title', 'Platform Settings')

@section('content')
<div class="row g-4">
    <div class="col-md-8 mx-auto">
        <div class="admin-panel">
            <div class="admin-panel-header">
                <h5 class="fw-bold mb-0">Global Settings</h5>
            </div>
            
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                
                <h6 class="fw-bold text-primary mb-3">General Information</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'Star News Africa' }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Contact Email</label>
                    <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email'] ?? 'contact@starnewsafrica.com' }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Support Phone</label>
                    <input type="text" name="support_phone" class="form-control" value="{{ $settings['support_phone'] ?? '+250 788 000 000' }}">
                </div>

                <hr class="my-4">
                
                <h6 class="fw-bold text-primary mb-3">Social Media Links</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold"><i class="fab fa-facebook text-primary me-2"></i> Facebook URL</label>
                    <input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? 'https://facebook.com/starnewsafrica' }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold"><i class="fab fa-twitter text-info me-2"></i> Twitter (X) URL</label>
                    <input type="url" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] ?? 'https://twitter.com/starnewsafrica' }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold"><i class="fab fa-instagram text-danger me-2"></i> Instagram URL</label>
                    <input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? 'https://instagram.com/starnewsafrica' }}">
                </div>

                <div class="mt-5 text-end">
                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
