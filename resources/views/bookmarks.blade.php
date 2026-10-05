<x-layout title="Amakuru Yabitswe - Star News Africa">

<div class="py-5 bg-white border-bottom">
    <div class="container-xl py-5 text-center">
        <h1 class="display-4 fw-bold mb-3" style="letter-spacing: -1px; color: var(--brand-primary);">Amakuru Yabitswe</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 600px; font-size: 1.2rem;">
            Inkuru wabitse kugira ngo uzisome nyuma.
        </p>
    </div>
</div>

<div class="container-xl py-5 my-4">
    @if($articles->isEmpty())
        <div class="text-center py-5">
            <i class="fa fa-bookmark fa-4x text-light mb-4 d-block"></i>
            <h4 class="text-muted mb-3">Nta nkuru zabitswe.</h4>
            <p class="text-muted">Iyo ubonye inkuru ushaka gusoma nyuma, kanda ku ikimenyetso cy'ubwitsi kugira ngo uyibike hano.</p>
            <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4 mt-3">Reba Amakuru</a>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($articles as $article)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm article-card">
                    @if($article->featured_image)
                    <a href="{{ route('frontend.article', $article->slug) }}">
                        <img src="{{ str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image) }}" class="card-img-top object-fit-cover" alt="{{ $article->title }}" style="height: 260px;">
                    </a>
                    @endif
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-2">
                            <a href="{{ route('frontend.category', $article->category->slug) }}" class="badge bg-primary-subtle text-primary text-decoration-none px-2 py-1">{{ $article->category->name }}</a>
                        </div>
                        <h5 class="card-title fw-bold mb-3">
                            <a href="{{ route('frontend.article', $article->slug) }}" class="text-dark text-decoration-none">{{ $article->title }}</a>
                        </h5>
                        <div class="mt-auto d-flex align-items-center justify-content-between text-muted" style="font-size: 0.85rem;">
                            <span>{{ $article->published_at ? $article->published_at->format('M d, Y') : $article->created_at->format('M d, Y') }}</span>
                            <form action="#" method="POST" onsubmit="event.preventDefault(); toggleBookmark({{ $article->id }}, this)">
                                <button class="btn btn-link p-0 text-primary"><i class="fa fa-bookmark"></i> Kuraho</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-5">
            {{ $articles->links() }}
        </div>
    @endif
</div>

<script>
function toggleBookmark(articleId, form) {
    fetch(`/article/${articleId}/bookmark`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Remove the card from the UI
            form.closest('.col').remove();
        }
    });
}
</script>

</x-layout>
