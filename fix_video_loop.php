<?php
$path = "resources/views/components/ad-space.blade.php";
$content = file_get_contents($path);

$search = '<video autoplay loop muted playsinline preload="auto" class="img-fluid w-100 rounded shadow-sm border border-gray-200" style="height: auto; object-fit: contain;">';
$replace = '<video id="ad-video-{{ $ad->id }}" autoplay muted playsinline preload="auto" class="img-fluid w-100 rounded shadow-sm border border-gray-200" style="height: auto; object-fit: contain;">';

$search2 = 'Your browser does not support the video tag.
                </video>
            </a>';
$replace2 = 'Your browser does not support the video tag.
                </video>
            </a>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const video = document.getElementById("ad-video-{{ $ad->id }}");
                    if (video) {
                        video.addEventListener("timeupdate", function() {
                            // Loop smoothly 0.15 seconds before the actual end
                            if (video.duration && video.currentTime >= video.duration - 0.15) {
                                video.currentTime = 0;
                                video.play();
                            }
                        });
                    }
                });
            </script>';

$content = str_replace($search, $replace, $content);
$content = str_replace($search2, $replace2, $content);

file_put_contents($path, $content);
echo "Replaced";
