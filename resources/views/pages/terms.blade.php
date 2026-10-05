<x-layout title="Amategeko - Star News Africa">

<!-- Hero Section -->
<div class="py-5 bg-white border-bottom">
    <div class="container-xl py-5 text-center">
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1.5px; color: var(--brand-primary);">Amategeko y'Ikoreshwa</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 700px; font-size: 1.25rem; line-height: 1.8;">
            Byavuguruwe bwa nyuma: {{ date('F d, Y') }}
        </p>
    </div>
</div>

<div class="container-xl my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article class="editorial-content" style="font-size: 1.1rem; line-height: 2; color: #333;">

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">1. Amategeko</h3>
                <p class="mb-5">
                    Ukoresheje urubuga rwa Star News Africa, wemeye kubahiriza aya mategeko y'ikoreshwa, amategeko yose ariho, kandi wemeye ko ufite inshingano zo kubahiriza amategeko yaho abarizwa. Niba utemeranya n'ayo mategeko, ntukwiye gukoresha cyangwa kwinjira kuri uru rubuga. Ibikubiye muri uru rubuga birinzwe n'amategeko arengera uburenganzira bw'umuhanzi n'ibimenyetso by'ubucuruzi.
                </p>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">2. Uruhushya rwo Gukoresha</h3>
                <p class="mb-4">
                    Uruhushya ruratangwa rwo gukuramo by'agateganyo kopi imwe y'ibikubiye (amakuru cyangwa porogaramu) ku rubuga rwa Star News Africa, ku bw'inyungu bwite, kureba gusa bidafite intego z'ubucuruzi. Uru ni uruhushya, ntabwo ari uguhererekanya ubwenegihugu, kandi muri uru ruhushya ntushobora:
                </p>
                <ul class="mb-4" style="line-height: 2;">
                    <li>Guhindura cyangwa gukoporora ibikubiye;</li>
                    <li>Gukoresha ibikubiye ku bw'intego z'ubucuruzi, cyangwa kubigaragaza mu ruhame (ku bw'ubucuruzi cyangwa atari ubucuruzi);</li>
                    <li>Kugerageza gusesengura cyangwa guhindura uburyo porogaramu iri ku rubuga rwa Star News Africa yakozwe;</li>
                    <li>Gukuraho ibimenyetso by'uburenganzira bw'umuhanzi cyangwa ibindi bimenyetso by'ubwite kuri ibyo bikubiye; cyangwa</li>
                    <li>Kohereza ibyo bikubiye ku wundi muntu cyangwa kubishyira kuri seriveri indi.</li>
                </ul>
                <p class="mb-5">
                    Uru ruhushya ruzahita ruhagarara mu gihe unyuranyije n'ayo mabwiriza, kandi Star News Africa ishobora kururangiza igihe icyo ari cyo cyose. Igihe kurangira kw'uru ruhushya cyangwa kureba ibyo bikubiye birangiye, ugomba gusiba ibyo wakuyemo byose, waba mu buryo bwa mudasobwa cyangwa byanditswe.
                </p>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">3. Kwiyegurira Inshingano</h3>
                <p class="mb-4">
                    Ibikubiye ku rubuga rwa Star News Africa bitangwa uko biri. Star News Africa ntabwo itanga ubwishingizi, ku buryo bugaragara cyangwa butagaragara, kandi biyegurira inshingano zose zirimo, hatarobanuwe, ubwishingizi bw'uko ibicuruzwa bikwiye igitego runaka, cyangwa ko ibikubiye bitarenga ku burenganzira bw'abandi.
                </p>
                <p class="mb-5">
                    Byongeye kandi, Star News Africa ntitanga ubwishingizi cyangwa amasezerano ku byerekeye ukuri, ibisubizo bishoboka, cyangwa ukwizerwa kw'ikoreshwa ry'ibikubiye ku rubuga rwayo cyangwa ibindi bijyanye n'ibyo bikubiye cyangwa ku yandi masite ahuza n'uru rubuga.
                </p>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">4. Imbibi z'Inshingano</h3>
                <p class="mb-5">
                    Star News Africa cyangwa abayihaye ibicuruzwa ntibazigera babazwa ku byangijika (harimo, hatarobanuwe, igihombo cy'amakuru cyangwa inyungu, cyangwa kubera guhagarara kw'ubucuruzi) biva ku ikoreshwa cyangwa kudashobora gukoresha ibikubiye ku rubuga rwa Star News Africa, n'ubwo Star News Africa cyangwa uhagarariye Star News Africa yaba yaramenyeshejwe ako kanya cyangwa mu nyandiko amahirwe y'uko ibyo byangijika byashoboka. Kubera ko amategeko amwe adakwirakwiza imbibi z'ubwishingizi butagaragara, izo mbibi zishobora kutakugenda.
                </p>

                <h3 class="fw-bold mb-4" style="font-family: serif; font-size: 2rem;">5. Ivugurura n'Ikosora</h3>
                <p class="mb-5">
                    Ibikubiye ku rubuga rwa Star News Africa bishobora kuba birimo amakosa ya tekiniki, ay'imyandikire, cyangwa ay'amafoto. Star News Africa ntabwo itanga ubwishingizi ko ibikubiye ku rubuga rwayo ari ukuri, byuzuye cyangwa bigezweho. Star News Africa ishobora guhindura ibikubiye ku rubuga rwayo igihe icyo ari cyo cyose nta menyesha. Ariko Star News Africa ntabwo yiyemeza kuvugurura ibyo bikubiye.
                </p>

                <div class="my-5 pt-4 border-top">
                    <p class="mb-2 fw-bold" style="font-family: serif; font-size: 1.5rem;">Ufite ibibazo ku Mategeko yacu?</p>
                    <p>Niba ufite ikibazo ku byerekeye aya Mategeko y'Ikoreshwa, <a href="{{ route('frontend.contact') }}" class="text-primary fw-bold text-decoration-none">twandikire</a>.</p>
                </div>

            </article>
        </div>
    </div>
</div>

</x-layout>
