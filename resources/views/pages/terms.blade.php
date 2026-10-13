<x-layout title="Terms of Service">
<x-slot name="seo">
<x-seo 
    title="Terms of Service - Star News Africa"
    description="Review the Terms of Service governing the use of Star News Africa digital publication and services."
    url="https://starnewsafrica.com/terms"
/>
</x-slot>

<!-- Hero Section -->
<div class="py-5 bg-white border-bottom">
    <div class="container-xl px-3 px-sm-4 py-5 text-center">
        <div class="text-uppercase fw-bold text-primary mb-2" style="letter-spacing: 1.5px; font-size: 0.85rem;">LEGAL AGREEMENT</div>
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1.5px; color: var(--secondary); font-family: 'Playfair Display', Georgia, serif;">Terms of Service</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 700px; font-size: 1.15rem; line-height: 1.8;">
            Last Updated: {{ date('F d, Y') }}
        </p>
    </div>
</div>

<div class="container-xl px-3 px-sm-4 my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <article class="editorial-content" style="font-size: 1.05rem; line-height: 2; color: #334155;">

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">1. Acceptance of Terms</h3>
                <p class="mb-5">
                    By accessing and using the Star News Africa website (<a href="{{ url('/') }}" class="text-primary text-decoration-none">starnewsafrica.com</a>), its digital newsletters, mobile interfaces, or related services, you agree to be bound by these Terms of Service, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws. If you do not agree with any of these terms, you are prohibited from using or accessing this platform.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">2. Intellectual Property & Use License</h3>
                <p class="mb-3">
                    All original articles, investigative reporting, photographs, graphics, trademarks, logos, and digital code published on Star News Africa are the intellectual property of Star News Africa, its founders (Steven IMANZI and Alphonse NKUNDAMAHORO), and respective content contributors.
                </p>
                <p class="mb-3">
                    Permission is granted to temporarily download one copy of the materials on Star News Africa for personal, non-commercial transitory viewing only. Under this license you may not:
                </p>
                <ul class="mb-5" style="line-height: 2;">
                    <li>Modify, republish, or syndicate the materials without explicit prior written authorization;</li>
                    <li>Use the materials for any commercial purpose, public display, or distribution;</li>
                    <li>Attempt to decompile, reverse engineer, or scrape content via automated systems without API consent;</li>
                    <li>Remove any copyright, watermark, or proprietary notations from the materials; or</li>
                    <li>Mirror or frame the materials on any other server or domain.</li>
                </ul>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">3. Reader Conduct & Comments</h3>
                <p class="mb-5">
                    Registered users may submit comments and feedback on published articles. Comments that contain hate speech, defamation, threats, harassment, commercial spam, or violations of privacy will be promptly removed, and associated accounts may be suspended or terminated without prior notice.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">4. Disclaimer of Warranties</h3>
                <p class="mb-5">
                    The materials on Star News Africa are provided on an 'as is' basis. While our editorial desk enforces rigorous verification procedures, Star News Africa makes no warranties, expressed or implied, regarding uninterrupted accessibility or third-party syndications, and hereby disclaims all other warranties including without limitation fitness for a particular purpose.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">5. Limitation of Liability</h3>
                <p class="mb-5">
                    In no event shall Star News Africa, its founders, editors, or service providers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the digital materials on the platform.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">6. Revisions & Errata</h3>
                <p class="mb-5">
                    The materials appearing on Star News Africa could include technical, typographical, or photographic errors. Star News Africa upholds an open correction policy and strives to correct substantiated factual discrepancies promptly with transparent editorial notices.
                </p>

                <div class="my-5 p-4 rounded-4 bg-light border">
                    <h5 class="fw-bold mb-2 text-dark" style="font-family: 'Playfair Display', serif;">Questions Regarding These Terms?</h5>
                    <p class="text-muted small mb-0">For legal inquiries or syndicate licensing permissions, please contact our legal desk at <a href="mailto:legal@starnewsafrica.com" class="text-primary text-decoration-none">legal@starnewsafrica.com</a> or via our <a href="{{ route('frontend.contact') }}" class="text-primary text-decoration-underline">Contact Page</a>.</p>
                </div>

            </article>
        </div>
    </div>
</div>
</x-layout>
