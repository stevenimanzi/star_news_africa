<x-layout title="404 - Ipaji Ntabwo Yabonetse | Star News Africa">
<div class="container-xl py-5 my-4 text-center">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="mb-4">
                <span class="display-1 fw-bold text-primary" style="font-size: clamp(5rem, 12vw, 8rem); letter-spacing: -3px; line-height: 1;">404</span>
            </div>
            
            <h2 class="fw-bold mb-3 text-dark">Ipaji Ntabwo Yabonetse</h2>
            <p class="text-muted mb-4 lead" style="font-size: 1.05rem; line-height: 1.6;">
                Iyi nkuru cyangwa iyi paji ushakisha ntabwo ikiboneka. Ishobora kuba yimuwe, yasibwe cyangwa umurongo wanditswe nabi.
            </p>

            {{-- Helpful Search Box --}}
            <form action="{{ route('frontend.search') }}" method="GET" class="mb-4">
                <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                    <input type="text" name="q" class="form-control border-0 px-4 py-2" placeholder="Shakisha amakuru ushaka hano..." required style="font-size: 0.95rem;">
                    <button class="btn btn-primary px-4 fw-bold" type="submit">
                        <i class="fa fa-search me-1"></i> Shakisha
                    </button>
                </div>
            </form>

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('frontend.index') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill fw-bold">
                    <i class="fa fa-home me-1"></i> Ahabanza
                </a>
            </div>
        </div>
    </div>
</div>
</x-layout>
