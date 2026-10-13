@extends('admin.layout')

@section('title', 'Edit Article')

@section('styles')
<style>
    .editor-wrapper {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        padding: 24px;
        box-sizing: border-box;
    }
    .title-input {
        font-size: 20px;
        font-weight: 700;
        border-radius: 8px;
        padding: 12px 16px;
        border: 1px solid var(--border-color);
    }
    .title-input:focus {
        border-color: var(--brand-primary);
        box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.15);
    }
    .image-dropzone {
        height: 220px;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        background-color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .image-dropzone:hover {
        border-color: var(--brand-primary);
        background-color: #f1f5f9;
    }
    .image-dropzone img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .tox-tinymce {
        border-radius: 10px !important;
        border: 1px solid var(--border-color) !important;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        max-width: 100% !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .tox .tox-toolbar, .tox .tox-toolbar__primary, .tox .tox-toolbar__overflow {
        flex-wrap: wrap !important;
        max-width: 100% !important;
    }
    .sidebar-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        padding: 20px;
        margin-bottom: 20px;
        box-sizing: border-box;
    }
    @media (max-width: 767.98px) {
        .editor-wrapper {
            padding: 14px 12px !important;
            border-radius: 10px !important;
        }
        .title-input {
            font-size: 15px !important;
            padding: 10px 12px !important;
        }
        .sidebar-card {
            padding: 16px 14px !important;
            border-radius: 10px !important;
        }
        .image-dropzone {
            height: 180px !important;
        }
        .tox .tox-toolbar__group {
            padding: 0 1px !important;
        }
        .tox .tox-tbtn {
            height: 30px !important;
            width: 30px !important;
            margin: 1px 0 !important;
        }
        .tox .tox-tbtn--select {
            width: auto !important;
            min-width: 65px !important;
            max-width: 110px !important;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-panel border-0 bg-transparent p-0">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Article</h4>
            <p class="text-muted small mb-0">
                @if($isAdmin && $article->author)
                    Written by: <strong>{{ $article->author->name }}</strong> ({{ $article->author->email }}) &bull;
                @endif
                Last updated {{ $article->updated_at->diffForHumans() }}
            </p>
        </div>
        <div class="d-flex gap-2 w-100 w-sm-auto justify-content-start justify-content-sm-end">
            @if($article->status === 'published')
                <a href="{{ route('frontend.article', $article->slug) }}" target="_blank" class="btn btn-outline-primary btn-sm px-3 fw-semibold text-nowrap">
                    <i class="fa fa-external-link-alt me-1"></i> View Live
                </a>
            @endif
            <a href="{{ route('admin.articles.index') }}" class="btn btn-light border px-3 py-2 fw-semibold text-nowrap">
                <i class="fa fa-arrow-left me-1"></i> Back to Articles
            </a>
        </div>
    </div>

    @if(!$isAdmin)
    <div class="alert alert-info mb-4 p-3 border-0 shadow-sm d-flex align-items-start" style="border-radius: 10px; background-color: #eff6ff; border-left: 4px solid #3b82f6 !important;">
        <i class="fa fa-info-circle text-primary fs-4 me-3 mt-1"></i>
        <div>
            <strong class="text-dark">Editorial Review Notice:</strong>
            <span class="text-muted">Any updates made to this article will be submitted to the <strong>Chief Editor</strong> for approval before appearing on the website.</span>
        </div>
    </div>
    @elseif($article->status === 'pending')
    <div class="alert alert-warning mb-4 p-3 border-0 shadow-sm d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3" style="border-radius: 10px; background-color: #fef3c7; border-left: 4px solid #f59e0b !important;">
        <div class="d-flex align-items-start">
            <i class="fa fa-hourglass-half text-warning fs-4 me-3 mt-1"></i>
            <div>
                <strong class="text-dark">Pending Chief Editor Approval:</strong>
                <span class="text-muted">Submitted by <strong>{{ $article->author->name ?? 'a journalist' }}</strong> for publication review.</span>
            </div>
        </div>
        <form action="{{ route('admin.articles.approve', $article->id) }}" method="POST" class="m-0 w-100 w-sm-auto" onsubmit="return confirm('Approve and publish this article immediately?')">
            @csrf
            <button type="submit" class="btn btn-success btn-sm fw-bold px-3 w-100 w-sm-auto text-nowrap">
                <i class="fa fa-check me-1"></i> Approve & Publish Now
            </button>
        </form>
    </div>
    @endif

    {{-- Local Draft Recovery Banner --}}
    <div id="draftRecoveryBanner" class="alert alert-warning mb-4 p-3 border-0 shadow-sm d-none flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3" style="border-radius: 10px; background-color: #fffbeb; border-left: 4px solid #f59e0b !important;">
        <div class="d-flex align-items-center">
            <i class="fa fa-history text-warning fs-4 me-3"></i>
            <div>
                <strong class="text-dark">Inyandiko yabitse muri mushakisha (Unsaved Edits Found):</strong>
                <span class="text-muted d-block small" id="draftTimestamp">Twabonye impinduka utari warabitsije. Urashaka kuzigarura?</span>
            </div>
        </div>
        <div class="d-flex gap-2 w-100 w-sm-auto justify-content-end">
            <button type="button" class="btn btn-warning btn-sm fw-bold px-3 text-dark shadow-sm" onclick="restoreDraft()">
                <i class="fa fa-undo me-1"></i> Garura Impinduka (Restore)
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm px-2" onclick="dismissDraft()">
                <i class="fa fa-times"></i> Reka
            </button>
        </div>
    </div>

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" id="articleForm" onsubmit="if(typeof tinymce !== 'undefined') tinymce.triggerSave();">
        @csrf
        @method('PUT')
        <div class="row g-4">
            {{-- Main Big Editing Canvas (Like Microsoft Word) --}}
            <div class="col-lg-8 col-xl-9">
                <div class="editor-wrapper shadow-sm">
                    {{-- Title Input --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-bold text-dark fs-6 mb-0">Article Headline / Title <span class="text-danger">*</span></label>
                            <span id="autosaveIndicator" class="badge bg-light text-muted border small d-none" style="font-weight: 500;">
                                <i class="fa fa-check-circle text-success me-1"></i> <span id="autosaveText">Draft saved locally</span>
                            </span>
                        </div>
                        <input type="text" name="title" class="form-control title-input" required value="{{ old('title', $article->title) }}">
                    </div>

                    {{-- SEO Keywords Input --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark fs-6">SEO Keywords (Comma separated)</label>
                        <input type="text" name="seo_keywords" class="form-control" placeholder="e.g. news, rwanda, politics, health, 2026..." value="{{ old('seo_keywords', $article->seo_keywords) }}">
                        <div class="form-text small text-muted"><i class="fa fa-info-circle me-1"></i> Enter up to 10 keywords separated by commas to strengthen your SEO ranking.</div>
                    </div>

                    {{-- Microsoft Word Rich Content Area --}}
                    <div class="mb-3">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-1 mb-2">
                            <label class="form-label fw-bold text-dark fs-6 mb-0">
                                <i class="fa fa-file-alt text-primary me-1"></i> Article Body (Word Processor) <span class="text-danger">*</span>
                            </label>
                            <span class="badge bg-light text-muted border text-wrap d-none d-sm-inline-block">
                                <i class="fa fa-expand me-1"></i> Use Fullscreen in toolbar for expanded view
                            </span>
                        </div>
                        <textarea id="articleEditor" name="content" class="form-control" style="min-height: 450px;">{{ old('content', $article->content) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Right Sidebar Publishing & Media Controls --}}
            <div class="col-lg-4 col-xl-3">
                {{-- Publish Status Card --}}
                <div class="sidebar-card shadow-sm">
                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-paper-plane text-primary me-2"></i>Publishing Desk</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Choose Category --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Action / Status</label>
                        <select name="is_published" class="form-select fw-semibold">
                            @if($isAdmin)
                                <option value="1" {{ $article->status === 'published' ? 'selected' : '' }}>Published (Live)</option>
                                <option value="0" {{ $article->status !== 'published' ? 'selected' : '' }}>Save as Draft / Pending</option>
                            @else
                                <option value="1" {{ $article->status === 'pending' ? 'selected' : '' }}>Submit for Chief Editor Review</option>
                                <option value="0" {{ $article->status === 'draft' ? 'selected' : '' }}>Save as Draft (Private)</option>
                            @endif
                        </select>
                    </div>

                    @if($isAdmin)
                    <div class="mb-2 form-check">
                        <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-bold text-dark" for="is_featured">
                            <i class="fa fa-star text-warning me-1"></i> Hero Banner Feature
                        </label>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_breaking" name="is_breaking" value="1" {{ old('is_breaking', $article->is_breaking) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-bold text-danger" for="is_breaking">
                            <i class="fa fa-bolt text-danger me-1"></i> Breaking News Flag
                        </label>
                    </div>
                    @endif

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm" id="submitBtn">
                            <i class="fa fa-save me-2"></i> {{ $isAdmin ? 'Update Article' : 'Update & Submit' }}
                        </button>
                    </div>
                </div>

                {{-- Featured Image Box with Icon Placeholder (No Broken Image) --}}
                <div class="sidebar-card shadow-sm">
                    @php
                        $hasExistingImg = !empty($article->featured_image);
                        $imgUrl = $hasExistingImg ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : '';
                    @endphp

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0"><i class="fa fa-image text-primary me-2"></i>Featured Cover Image</h6>
                        <button type="button" class="btn btn-sm text-danger p-0 {{ $hasExistingImg ? '' : 'd-none' }}" id="clearImageBtn" onclick="clearFeaturedImage()" title="Remove/Change Image">
                            <i class="fa fa-times-circle"></i> Remove
                        </button>
                    </div>
                    <p class="text-muted small mb-2">Main article cover image.</p>

                    <div class="image-dropzone mb-3" id="imageDropzone">
                        {{-- Icon Placeholder when no image is present --}}
                        <div id="imagePlaceholder" class="text-center p-3 {{ $hasExistingImg ? 'd-none' : '' }}">
                            <div class="mb-2 mx-auto d-inline-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm border" style="width: 52px; height: 52px;">
                                <i class="fa fa-image fa-2x text-primary"></i>
                            </div>
                            <div class="fw-bold text-dark small">No image provided</div>
                            <small class="text-muted d-block mt-1">Recommended: 1200x800px</small>
                        </div>

                        {{-- Preview image (with safe error handler to avoid broken icon) --}}
                        <img id="imagePreview" 
                             src="{{ $imgUrl }}" 
                             alt="Featured Image" 
                             class="{{ $hasExistingImg ? '' : 'd-none' }}"
                             onerror="this.classList.add('d-none'); document.getElementById('imagePlaceholder').classList.remove('d-none');">
                    </div>

                    <input type="file" name="image" id="featuredImageInput" class="form-control form-control-sm" accept="image/*" onchange="handleImagePreview(event)">
                    <small class="text-muted mt-1 d-block" style="font-size: 11px;">Leave empty to keep existing image</small>
                </div>

                {{-- Additional Gallery Images --}}
                <div class="sidebar-card shadow-sm">
                    <h6 class="fw-bold text-dark mb-2"><i class="fa fa-images text-info me-2"></i>Extra Gallery Photos</h6>

                    @if($article->images->isNotEmpty())
                    <label class="form-label small fw-bold text-muted mb-1">Existing Gallery Photos:</label>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($article->images as $image)
                        <div class="position-relative" style="width: 120px;">
                            <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center shadow-sm w-100" style="height: 80px; overflow: hidden;">
                                <img src="{{ asset('storage/' . $image->image_path) }}" style="width:100%; height:100%; object-fit: cover;" onerror="this.parentElement.innerHTML='<i class=\'fa fa-image text-muted\'></i>';">
                            </div>
                            <label class="position-absolute top-0 end-0 bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; margin: 3px; cursor: pointer;" title="Check to delete image">
                                <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="form-check-input m-0" style="cursor: pointer;">
                            </label>
                            <input type="text" name="existing_gallery_captions[{{ $image->id }}]" value="{{ $image->caption }}" class="form-control form-control-sm mt-1" style="font-size:11px; padding:2px 5px;" placeholder="Caption...">
                        </div>
                        @endforeach
                    </div>
                    <small class="text-muted d-block mb-3" style="font-size: 11px;">Check the top-right box on any photo to remove it on save.</small>
                    @endif

                    <label class="form-label small fw-bold text-muted mb-1">Add More Photos:</label>
                    <input type="file" name="gallery_images[]" id="galleryInput" class="form-control form-control-sm" accept="image/*" multiple onchange="handleGalleryPreview(event)">
                    <div id="galleryPreview" class="d-flex flex-wrap gap-2 mt-3"></div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
{{-- TinyMCE 6 Rich Text Editor (Word Processor) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const isMobile = window.innerWidth < 768;
        tinymce.init({
            selector: '#articleEditor',
            min_height: isMobile ? 380 : 620,
            height: isMobile ? 440 : 650,
            menubar: isMobile ? false : 'file edit view insert format tools table help',
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount', 'codesample', 'directionality'
            ],
            toolbar1: isMobile
                ? 'undo redo | blocks | bold italic underline | forecolor | alignleft aligncenter alignright | bullist numlist | link image | fullscreen'
                : 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | removeformat',
            toolbar2: isMobile
                ? false
                : 'alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table link image media hr | fullscreen preview code',
            toolbar_mode: 'sliding',
            mobile: {
                menubar: false,
                toolbar_mode: 'floating',
                toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | fullscreen'
            },
            font_family_formats: 'Outfit=outfit,sans-serif; Inter=inter,sans-serif; Arial=arial,helvetica,sans-serif; Georgia=georgia,palatino; Times New Roman=times new roman,times; Courier New=courier new,courier;',
            font_size_formats: '11px 12px 14px 16px 18px 20px 24px 28px 32px 36px',
            content_style: `
                body {
                    font-family: 'Outfit', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                    font-size: ${isMobile ? '15px' : '16px'};
                    line-height: 1.65;
                    padding: ${isMobile ? '14px' : '24px'};
                    color: #1e293b;
                    background-color: #ffffff;
                    box-sizing: border-box;
                }
                img {
                    max-width: 100%;
                    height: auto;
                    border-radius: 8px;
                    margin: 12px 0;
                    display: inline-block;
                }
                h1, h2, h3, h4 {
                    font-weight: 700;
                    color: #0f172a;
                    margin-top: 1.2em;
                    margin-bottom: 0.6em;
                }
                blockquote {
                    border-left: 4px solid #1a56db;
                    padding-left: 16px;
                    margin-left: 0;
                    font-style: italic;
                    color: #475569;
                }
                table {
                    border-collapse: collapse;
                    width: 100%;
                    margin: 16px 0;
                }
                table td, table th {
                    border: 1px solid #cbd5e1;
                    padding: 8px 12px;
                }
            `,
            image_title: true,
            automatic_uploads: true,
            image_caption: true,
            image_advtab: true,
            images_upload_handler: function (blobInfo, progress) {
                return new Promise(function (resolve, reject) {
                    const formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    formData.append('_token', '{{ csrf_token() }}');

                    fetch('{{ route("admin.articles.upload-editor-image") }}', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('HTTP error ' + response.status);
                        }
                        return response.json();
                    })
                    .then(result => {
                        if (result && result.location) {
                            resolve(result.location);
                        } else {
                            reject('Image upload failed');
                        }
                    })
                    .catch(error => {
                        reject('Image upload failed: ' + error.message);
                    });
                });
            },
            setup: function (editor) {
                editor.on('input change keyup', function () {
                    debounceAutosave();
                });
                editor.on('init', function () {
                    setTimeout(checkDraftRecovery, 300);
                });
            },
            branding: false,
            promotion: false,
            statusbar: true,
            contextmenu: false,
            elementpath: true
        });
    });

    // Handle Featured Image Preview with Placeholder Fallback
    function handleImagePreview(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('imagePlaceholder');
        const clearBtn = document.getElementById('clearImageBtn');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                placeholder.classList.add('d-none');
                clearBtn.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            clearFeaturedImage();
        }
    }

    function clearFeaturedImage() {
        const input = document.getElementById('featuredImageInput');
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('imagePlaceholder');
        const clearBtn = document.getElementById('clearImageBtn');

        input.value = '';
        preview.src = '';
        preview.classList.add('d-none');
        placeholder.classList.remove('d-none');
        clearBtn.classList.add('d-none');
    }

    // Handle Extra Gallery Images Preview
    let galleryFiles = new DataTransfer();

    function handleGalleryPreview(event) {
        const input = document.getElementById('galleryInput');
        
        Array.from(event.target.files).forEach(file => {
            if (galleryFiles.items.length < 5) {
                galleryFiles.items.add(file);
            } else {
                alert('You can only upload up to 5 images.');
            }
        });
        
        input.files = galleryFiles.files;
        renderGalleryPreview();
    }

    function removeGalleryImage(index) {
        const input = document.getElementById('galleryInput');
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
        const container = document.getElementById('galleryPreview');
        container.innerHTML = '';
        
        Array.from(galleryFiles.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const thumbWrapper = document.createElement('div');
                thumbWrapper.style.width = '120px';
                const thumb = document.createElement('div');
                thumb.className = 'rounded-3 border bg-light shadow-sm position-relative w-100';
                thumb.style.cssText = 'height: 80px; overflow: hidden;';
                thumb.innerHTML = `
                    <img src="${e.target.result}" style="width:100%; height:100%; object-fit: cover;">
                    <button type="button" onclick="removeGalleryImage(${index})" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; border-radius: 0 0 0 4px; font-size: 10px;">
                        <i class="fa fa-times"></i>
                    </button>
                `;
                const captionInput = document.createElement('input');
                captionInput.type = 'text';
                captionInput.name = 'gallery_captions[]';
                captionInput.className = 'form-control form-control-sm mt-1';
                captionInput.style.cssText = 'font-size:11px; padding:2px 5px;';
                captionInput.placeholder = 'Caption...';
                
                thumbWrapper.appendChild(thumb);
                thumbWrapper.appendChild(captionInput);
                container.appendChild(thumbWrapper);
            };
            reader.readAsDataURL(file);
        });
    }

    // ==========================================
    // Professional Autosave & Crash Recovery (Edit)
    // ==========================================
    const DRAFT_KEY = 'star_news_draft_edit_{{ $article->id }}';
    const ORIGINAL_TITLE = {!! json_encode($article->title) !!};
    let autosaveTimer = null;

    function debounceAutosave() {
        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(saveDraft, 2500);
    }

    function saveDraft() {
        try {
            const title = document.querySelector('input[name="title"]')?.value || '';
            const category_id = document.querySelector('select[name="category_id"]')?.value || '';
            const seo_keywords = document.querySelector('input[name="seo_keywords"]')?.value || '';
            let content = '';
            if (typeof tinymce !== 'undefined' && tinymce.get('articleEditor')) {
                content = tinymce.get('articleEditor').getContent();
            } else {
                content = document.getElementById('articleEditor')?.value || '';
            }

            if (title.trim().length > 3 || content.trim().length > 15) {
                const draft = {
                    title: title,
                    category_id: category_id,
                    seo_keywords: seo_keywords,
                    content: content,
                    timestamp: new Date().toISOString()
                };
                localStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
                showAutosaveBadge();
            }
        } catch (e) {
            console.warn('Autosave failed:', e);
        }
    }

    function showAutosaveBadge() {
        const badge = document.getElementById('autosaveIndicator');
        const text = document.getElementById('autosaveText');
        if (badge && text) {
            badge.classList.remove('d-none');
            const now = new Date();
            text.innerText = 'Yabitse: ' + now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
    }

    function checkDraftRecovery() {
        try {
            const saved = localStorage.getItem(DRAFT_KEY);
            if (!saved) return;
            const draft = JSON.parse(saved);
            const currentContent = typeof tinymce !== 'undefined' && tinymce.get('articleEditor') 
                ? tinymce.get('articleEditor').getContent() 
                : (document.getElementById('articleEditor')?.value || '');

            // Only prompt if draft differs from current content
            const isDifferent = (draft.title && draft.title !== ORIGINAL_TITLE) || 
                                (draft.content && draft.content.trim() !== currentContent.trim());

            if (isDifferent) {
                const banner = document.getElementById('draftRecoveryBanner');
                const ts = document.getElementById('draftTimestamp');
                if (banner && ts) {
                    const dateObj = new Date(draft.timestamp);
                    const dateFormatted = !isNaN(dateObj) ? dateObj.toLocaleString() : 'aheruka';
                    ts.innerText = `Twabonye impinduka utari warabitsije zo ku ya ${dateFormatted}. Urashaka kuzigarura?`;
                    banner.classList.remove('d-none');
                    banner.classList.add('d-flex');
                }
            }
        } catch (e) {
            console.warn('Draft recovery check failed:', e);
        }
    }

    function restoreDraft() {
        try {
            const saved = localStorage.getItem(DRAFT_KEY);
            if (!saved) return;
            const draft = JSON.parse(saved);
            if (draft.title) document.querySelector('input[name="title"]').value = draft.title;
            if (draft.category_id) document.querySelector('select[name="category_id"]').value = draft.category_id;
            if (draft.seo_keywords) document.querySelector('input[name="seo_keywords"]').value = draft.seo_keywords;
            if (draft.content) {
                if (typeof tinymce !== 'undefined' && tinymce.get('articleEditor')) {
                    tinymce.get('articleEditor').setContent(draft.content);
                } else {
                    document.getElementById('articleEditor').value = draft.content;
                }
            }
            const banner = document.getElementById('draftRecoveryBanner');
            if (banner) {
                banner.classList.add('d-none');
                banner.classList.remove('d-flex');
            }
            showAutosaveBadge();
        } catch (e) {
            console.warn('Failed to restore draft:', e);
        }
    }

    function dismissDraft() {
        const banner = document.getElementById('draftRecoveryBanner');
        if (banner) {
            banner.classList.add('d-none');
            banner.classList.remove('d-flex');
        }
        localStorage.removeItem(DRAFT_KEY);
    }

    // Attach listeners on title and inputs
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelector('input[name="title"]')?.addEventListener('input', debounceAutosave);
        document.querySelector('input[name="seo_keywords"]')?.addEventListener('input', debounceAutosave);
        document.querySelector('select[name="category_id"]')?.addEventListener('change', debounceAutosave);

        // Clear draft when submitting successfully
        document.getElementById('articleForm')?.addEventListener('submit', function () {
            localStorage.removeItem(DRAFT_KEY);
        });
    });
</script>
@endsection
