<x-layout title="Guhagarika Amakuru - Star News Africa">

<div class="container-xl px-3 px-sm-4 my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card border-0 shadow-sm p-4 p-md-5 text-center" style="border-radius: 20px;">
                <div class="mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 72px; height: 72px; background: #fee2e2; color: #dc2626; font-size: 28px;">
                        <i class="fa fa-envelope-open-text"></i>
                    </span>
                </div>
                
                <h2 class="fw-bold mb-2" style="color: #0f2b5c; font-size: 24px;">Guhagarika amakuru byagenze neza</h2>
                <p class="text-muted mb-4" style="font-size: 15px; line-height: 1.6;">
                    Imeli yawe <strong>{{ $email }}</strong> yakiriwe neza, ntabwo uzongera kwakira ubutumwa bwa buri gitondo bwa Star News Africa.
                </p>

                <div class="p-3 bg-light rounded-3 mb-4 text-start small text-muted">
                    <i class="fa fa-info-circle me-1 text-primary"></i> 
                    Niba wibeshye cyangwa wifuza kongera kwakira amakuru agezweho mu gihe kiri imbere, ushobora kwiyandikisha igihe icyo ari cyo cyose munsi y'urubuga rwacu.
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ url('/') }}" class="btn text-white px-4 py-2 fw-bold" style="background: #0f2b5c; border-radius: 50px; font-size: 14px;">
                        <i class="fa fa-home me-2"></i> Subira Ahabanza
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</x-layout>
