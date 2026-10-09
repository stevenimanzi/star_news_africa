<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);
$js = "function toggleBookmark(id) {
    const btn = document.getElementById('bookmark-btn');
    const icon = document.getElementById('bookmark-icon');
    const text = document.getElementById('bookmark-text');
    
    fetch(`/article/\${id}/bookmark`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            if(data.bookmarked) {
                btn.classList.remove('btn-light');
                btn.classList.add('btn-primary', 'text-white');
                icon.classList.remove('text-secondary');
                icon.classList.add('text-white');
                text.innerText = 'Byabitswe';
            } else {
                btn.classList.add('btn-light');
                btn.classList.remove('btn-primary', 'text-white');
                icon.classList.add('text-secondary');
                icon.classList.remove('text-white');
                text.innerText = 'Bika Usome Nyuma';
            }
        } else if (typeof showToast === 'function') {
            showToast(data.message || 'Ntibyashoboye kubika iyi nkuru.', 'error');
        }
    })
    .catch(error => {
        if (typeof showToast === 'function') {
            showToast('Habaye ikosa. Ongera ugerageze.', 'error');
        }
    });
}
";

// Use preg_replace to just wipe the block from function toggleBookmark to its end.
$content = preg_replace('/function toggleBookmark\(id\) \{.*?\n\}\n/s', '', $content);
file_put_contents($path, $content);
echo "Replaced";
