@props(['position'])

@php
    // Fetch active advertisement for the requested position
    $ad = \App\Models\Advertisement::where('position', $position)
        ->where('is_active', true)
        ->where(function($q) {
            $q->whereNull('start_date')->orWhere('start_date', '<=', now());
        })
        ->where(function($q) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', now());
        })
        ->inRandomOrder()
        ->first();
@endphp

@if($ad && (($ad->ad_type === 'image' && $ad->image_path) || ($ad->ad_type === 'video' && $ad->video_path) || ($ad->ad_type === 'code' && $ad->embed_code)))
    @php
        // Determine classes based on position
        $wrapperClass = 'ad-space ad-' . $position . ' w-full flex justify-center items-center my-4';
        if ($position === 'floating-overlay') {
            $wrapperClass = 'ad-floating-overlay fixed-bottom w-100 bg-dark bg-opacity-75 d-flex justify-content-center p-2 shadow-lg';
        } elseif ($position === 'masthead') {
            $wrapperClass = 'ad-masthead w-100 d-flex justify-content-center overflow-hidden rounded-3 shadow-sm';
        }
    @endphp

    <div class="{{ $wrapperClass }}" id="ad-wrapper-{{ $ad->id }}" style="{{ $position === 'floating-overlay' ? 'z-index: 1040;' : '' }}">
        @if($position === 'floating-overlay')
            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" aria-label="Close" onclick="document.getElementById('ad-wrapper-{{ $ad->id }}').style.display='none'"></button>
        @endif
        
        @if($ad->ad_type === 'image')
            <a href="{{ $ad->link_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-100">
                <img src="{{ str_starts_with($ad->image_path, 'http') ? $ad->image_path : asset('storage/' . $ad->image_path) }}" alt="{{ $ad->alt_text ?? 'Advertisement' }}" class="img-fluid w-100 object-fit-cover" style="{{ $position === 'floating-overlay' ? 'max-height: 90px;' : ($position === 'masthead' ? 'max-height: 100px;' : 'max-height: 250px;') }}">
            </a>
        @elseif($ad->ad_type === 'video')
            <a href="{{ $ad->link_url ?? '#' }}" target="_blank" rel="noopener noreferrer" style="display:block;width:100%; max-width:800px; margin:0 auto;">
                <video autoplay loop muted playsinline class="img-fluid rounded shadow-sm border border-gray-200" style="width:100%;">
                    <source src="{{ str_starts_with($ad->video_path, 'http') ? $ad->video_path : asset('storage/' . $ad->video_path) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </a>
        @elseif($ad->ad_type === 'code')
            {!! $ad->embed_code !!}
        @endif
    </div>
@endif
