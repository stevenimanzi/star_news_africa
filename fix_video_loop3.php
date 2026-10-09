<?php
$path = "resources/views/components/ad-space.blade.php";
$content = file_get_contents($path);

// Replace video tag attributes (removing 'loop' and adding id)
$content = preg_replace(
    "/<video autoplay loop muted playsinline preload=\"auto\" class=\"img-fluid/s",
    "<video id=\"ad-video-{{ \$ad->id }}\" autoplay muted playsinline preload=\"auto\" class=\"img-fluid",
    $content
);

// Inject script after video container
$script = "<script>
    document.addEventListener(\"DOMContentLoaded\", function() {
        const video = document.getElementById(\"ad-video-{{ \$ad->id }}\");
        if (video) {
            video.addEventListener(\"timeupdate\", function() {
                if (video.duration && video.currentTime >= video.duration - 0.2) {
                    video.currentTime = 0;
                    video.play();
                }
            });
        }
    });
</script>";

$content = preg_replace(
    "/<\/video>\s*<\/a>/s",
    "</video>\n            </a>\n            $script",
    $content
);

file_put_contents($path, $content);
echo "Replaced";
