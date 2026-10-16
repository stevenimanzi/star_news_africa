@props(['position', 'fallback' => true])

@php
    $positions = array_map('trim', explode(',', $position));
    
    // Fetch cached active advertisement IDs for requested positions
    $cacheKey = 'active_ad_ids_' . md5(implode('_', $positions) . ($fallback ? '_fb' : ''));
    $activeAdIds = \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function () use ($positions, $fallback) {
        $ids = \App\Models\Advertisement::whereIn('position', $positions)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->orderBy('id', 'asc')
            ->pluck('id')
            ->all();

        if (empty($ids) && $fallback) {
            $ids = \App\Models\Advertisement::where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('start_date')->orWhere('start_date', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', now());
                })
                ->orderBy('id', 'asc')
                ->limit(2)
                ->pluck('id')
                ->all();
        }

        return $ids;
    });

    $ads = !empty($activeAdIds) ? \App\Models\Advertisement::whereIn('id', $activeAdIds)->orderBy('id', 'asc')->get() : collect();
@endphp

@if($ads && $ads->isNotEmpty())
    <div class="ad-space-group ad-space-{{ $position }} d-flex flex-column gap-3 w-100 my-3">
        @foreach($ads as $ad)
            @if(($ad->ad_type === 'image' && $ad->image_path) || ($ad->ad_type === 'video' && $ad->video_path) || ($ad->ad_type === 'code' && $ad->embed_code))
                @php
                    $instanceId = $ad->id . '_' . \Illuminate\Support\Str::random(6);
                    $wrapperClass = 'promo-container promo-' . $position . ' w-100 d-flex justify-content-center align-items-center';
                    if ($position === 'floating-overlay') {
                        $wrapperClass = 'promo-floating-overlay fixed-bottom w-100 bg-dark bg-opacity-75 d-flex justify-content-center p-2 shadow-lg';
                    } elseif ($position === 'masthead') {
                        $wrapperClass = 'promo-masthead w-100 d-flex justify-content-center overflow-hidden rounded-3 shadow-sm';
                    }
                @endphp

                <div class="{{ $wrapperClass }}" id="promo-wrapper-{{ $instanceId }}" style="{{ $position === 'floating-overlay' ? 'z-index: 1040;' : '' }}">
                    @if($position === 'floating-overlay')
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" aria-label="Close" onclick="document.getElementById('promo-wrapper-{{ $instanceId }}').style.display='none'"></button>
                    @endif
                    
                    @if($ad->ad_type === 'image')
                        <a href="{{ $ad->link_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-100 d-block text-center">
                            <img src="{{ str_starts_with($ad->image_path, 'http') ? $ad->image_path : asset('storage/' . $ad->image_path) }}" alt="{{ $ad->alt_text ?? $ad->title ?? 'Advertisement' }}" class="img-fluid w-100 rounded-3 shadow-sm border" style="height: auto; object-fit: contain; {{ $position === 'floating-overlay' ? 'max-height: 90px;' : ($position === 'masthead' ? 'max-height: 100px;' : '') }}">
                        </a>
                    @elseif($ad->ad_type === 'video')
                        <a href="{{ $ad->link_url ?? '#' }}" target="_blank" rel="noopener noreferrer" class="w-100 d-block">
                            <video id="ad-video-{{ $instanceId }}" autoplay muted loop playsinline preload="auto" class="img-fluid w-100 rounded-3 shadow-sm border" style="height: auto; object-fit: contain;">
                                <source src="{{ str_starts_with($ad->video_path, 'http') ? $ad->video_path : asset('storage/' . $ad->video_path) }}">
                                Your browser does not support the video tag.
                            </video>
                        </a>
                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const video = document.getElementById("ad-video-{{ $instanceId }}");
                                if (video) {
                                    video.addEventListener("timeupdate", function() {
                                        if (video.duration && video.currentTime >= video.duration - 0.2) {
                                            video.currentTime = 0;
                                            video.play();
                                        }
                                    });
                                }
                            });
                        </script>
                    @elseif($ad->ad_type === 'code')
                        {!! $ad->embed_code !!}
                    @endif
                </div>
            @endif
        @endforeach
    </div>
@endif
