<?php
foreach (['create.blade.php', 'edit.blade.php'] as $file) {
    $path = "resources/views/admin/articles/" . $file;
    $content = file_get_contents($path);

    // 1. Add contextmenu: false to TinyMCE
    if (strpos($content, "contextmenu: false") === false) {
        $content = str_replace(
            "statusbar: true,",
            "statusbar: true,\n            contextmenu: false,",
            $content
        );
    }
    
    // 2. Add multiple max text to gallery input
    $content = str_replace(
        "Optional extra photos for reader view.",
        "Hitamo amafoto kugera kuri 5 (Up to 5 images).",
        $content
    );

    // 3. Replace handleGalleryPreview function
    $oldGalleryFunc = '/function handleGalleryPreview.*?\}\);[\s]*\}/s';
    $newGalleryFunc = 'let galleryFiles = new DataTransfer();

    function handleGalleryPreview(event) {
        const input = document.getElementById(\'galleryInput\');
        
        Array.from(event.target.files).forEach(file => {
            if (galleryFiles.items.length < 5) {
                galleryFiles.items.add(file);
            } else {
                alert(\'You can only upload up to 5 images.\');
            }
        });
        
        input.files = galleryFiles.files;
        renderGalleryPreview();
    }

    function removeGalleryImage(index) {
        const input = document.getElementById(\'galleryInput\');
        const dt = new DataTransfer();
        
        for (let i = 0; i < galleryFiles.files.length; i++) {
            if (i !== index) {
                dt.items.add(galleryFiles.files[i]);
            }
        }
        
        galleryFiles = dt;
        input.files = galleryFiles.files;
        renderGalleryPreview();
    }

    function renderGalleryPreview() {
        const container = document.getElementById(\'galleryPreview\');
        container.innerHTML = \'\';
        
        Array.from(galleryFiles.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const thumb = document.createElement(\'div\');
                thumb.className = \'rounded-3 border bg-light shadow-sm position-relative\';
                thumb.style.cssText = \'width: 76px; height: 76px; overflow: hidden;\';
                thumb.innerHTML = `
                    <img src="${e.target.result}" style="width:100%; height:100%; object-fit: cover;">
                    <button type="button" onclick="removeGalleryImage(${index})" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; border-radius: 0 0 0 4px; font-size: 10px;">
                        <i class="fa fa-times"></i>
                    </button>
                `;
                container.appendChild(thumb);
            };
            reader.readAsDataURL(file);
        });
    }';
    
    $content = preg_replace($oldGalleryFunc, $newGalleryFunc, $content);
    file_put_contents($path, $content);
}
echo "Replaced";
