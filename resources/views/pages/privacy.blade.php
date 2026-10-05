<x-layout title="Amabwiriza y'Umutekano - Star News Africa">

<!-- Hero Section -->
<div class="py-5 bg-white border-bottom">
    <div class="container-xl py-5 text-center">
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1.5px; color: var(--brand-primary);">Amabwiriza y'Umutekano</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 700px; font-size: 1.25rem; line-height: 1.8;">
            Byavuguruwe bwa nyuma: {{ date('F d, Y') }}
        </p>
    </div>
</div>

<div class="container-xl my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article class="editorial-content" style="font-size: 1.1rem; line-height: 2; color: #333;">

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">1. Intangiriro</h3>
                <p class="mb-5">
                    Kuri Star News Africa, twubaha ubuzima bwite bwawe kandi twiyemeje kurinda amakuru yawe bwite. Aya mabwiriza y'umutekano azagusobanurira uburyo turinda amakuru yawe bwite igihe usuye urubuga rwacu (uko waba uruye ari ho hose), kandi akakumenyesha uburenganzira bwawe bw'ubuzima bwite n'uburyo amategeko akurinda.
                </p>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">2. Amakuru Tukusanya Kuri Wowe</h3>
                <p class="mb-4">
                    Amakuru bwite ni ayo ashobora kugaragaza umuntu ku giti cye. Dushobora gukusanya, gukoresha, kubika no kohereza amoko atandukanye y'amakuru bwite kuri wowe, dushyize hamwe muri ubu buryo bukurikira:
                </p>
                <ul class="mb-5" style="line-height: 2;">
                    <li><strong>Amakuru y'Umwirondoro:</strong> arimo izina rya mbere, izina ry'umuryango, izina ukoresha cyangwa ikindi kimenyetso nk'icyo.</li>
                    <li><strong>Amakuru yo Kuvugana:</strong> arimo aderesi ya imeyili na nimero za telefoni.</li>
                    <li><strong>Amakuru ya Tekiniki:</strong> arimo aderesi ya IP, amakuru yo kwinjira, ubwoko n'igihembwe by'urubuga ukoresha, igihe n'aho uherereye, ubwoko bw'ibikoresho by'urubuga, sisiteme ikoresha, n'ikindi tekinoroji ry'ibikoresho ukoresha kugera kuri uru rubuga.</li>
                    <li><strong>Amakuru yo Gukoresha:</strong> arimo amakuru ku buryo ukoresha urubuga rwacu, ibicuruzwa n'imirimo yacu.</li>
                </ul>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">3. Uburyo Dukoresha Amakuru Yawe Bwite</h3>
                <p class="mb-4">
                    Dukoresha amakuru yawe bwite gusa igihe amategeko abyemera. Cyane cyane, dukoresha amakuru yawe bwite mu bihe bikurikira:
                </p>
                <ul class="mb-5" style="line-height: 2;">
                    <li>Igihe bikenewe kugira ngo dusohoze amasezerano twagiranye nawe cyangwa dukuriye kuyagirana (urugero, gucunga konti yawe).</li>
                    <li>Igihe bikenewe ku nyungu zacu zemewe (cyangwa iz'undi muntu) kandi inyungu zawe n'uburenganzira bwawe bw'ibanze bitarenze izo nyungu.</li>
                    <li>Igihe bikenewe kugira ngo dubahirize itegeko.</li>
                </ul>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">4. Umutekano w'Amakuru</h3>
                <p class="mb-5">
                    Twashyizeho ingamba zikwiye z'umutekano kugira ngo tubuze ko amakuru yawe bwite atakara, akoreshwa cyangwa agerwaho mu buryo budateganyijwe, ahindurwa cyangwa amenyekanishwa. Byongeye kandi, dukumira uburyo bwo kugera ku makuru yawe bwite ku bakozi, abahagarariye, n'abandi bafite impamvu z'akazi zo kuyamenya. Bazakoresha amakuru yawe bwite gusa hakurikijwe amabwiriza yacu kandi bagomba kubika ibanga.
                </p>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">5. Uburenganzira Bwawe bw'Amategeko</h3>
                <p class="mb-5">
                    Mu bihe runaka, ufite uburenganzira ku byerekeye amategeko arengera amakuru ku byerekeye amakuru yawe bwite. Ufite uburenganzira bwo gusaba kubona, gukosora, gusiba, kugabanya, kohereza, kwanga ko amakuru yawe akoreshwa, no gukuraho uburenganzira igihe bishingiye ku bwemezi bwawe. Niba ushaka gukoresha uburenganzira bwavuzwe haruguru, twandikire.
                </p>

                <div class="my-5 pt-4 border-top">
                    <p class="mb-2 fw-bold" style="font-family: serif; font-size: 1.5rem;">Ufite ibibazo kuri aya mabwiriza?</p>
                    <p>Niba ufite ikibazo cyangwa impungenge ku byerekeye uburyo turengera ubuzima bwite, ntutinye <a href="{{ route('frontend.contact') }}" class="text-primary fw-bold text-decoration-none">kuvugana n'itsinda ryacu</a>.</p>
                </div>

            </article>
        </div>
    </div>
</div>

</x-layout>
