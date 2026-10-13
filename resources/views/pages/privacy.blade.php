<x-layout title="Privacy Policy">
<x-slot name="seo">
<x-seo 
    title="Privacy Policy - Star News Africa"
    description="Read the Privacy Policy of Star News Africa. Learn how we collect, safeguard, and use personal information."
    url="https://starnewsafrica.com/privacy"
/>
</x-slot>

<!-- Hero Section -->
<div class="py-5 bg-white border-bottom">
    <div class="container-xl px-3 px-sm-4 py-5 text-center">
        <div class="text-uppercase fw-bold text-primary mb-2" style="letter-spacing: 1.5px; font-size: 0.85rem;">LEGAL & PRIVACY</div>
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1.5px; color: var(--secondary); font-family: 'Playfair Display', Georgia, serif;">Privacy Policy</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 700px; font-size: 1.15rem; line-height: 1.8;">
            Last Updated: {{ date('F d, Y') }}
        </p>
    </div>
</div>

<div class="container-xl px-3 px-sm-4 my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <article class="editorial-content" style="font-size: 1.05rem; line-height: 2; color: #334155;">

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">1. Introduction</h3>
                <p class="mb-5">
                    At Star News Africa, we respect your privacy and are committed to protecting your personal data. This privacy notice explains how we look after your personal information when you visit our website (regardless of where you visit it from), interact with our newsletter, or use our digital services, and informs you of your privacy rights and how the law protects you.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">2. Information We Collect</h3>
                <p class="mb-3">
                    Personal data means any information relating to an identified or identifiable individual. We may collect, use, store, and transfer different kinds of personal data about you, grouped as follows:
                </p>
                <ul class="mb-5" style="line-height: 2;">
                    <li><strong>Identity Data:</strong> includes your first name, last name, username, or similar identifier when creating a reader account or leaving comments.</li>
                    <li><strong>Contact Data:</strong> includes your email address, phone number, and physical contact details when contacting our desk or submitting inquiries.</li>
                    <li><strong>Technical Data:</strong> includes internet protocol (IP) address, browser type and version, time zone setting, browser plug-in types, operating system, and platform.</li>
                    <li><strong>Usage Data:</strong> includes information about how you navigate and interact with our articles, newsletters, and multimedia content.</li>
                </ul>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">3. How We Use Your Data</h3>
                <p class="mb-3">
                    We will only use your personal data when the law allows us to. Most commonly, we will use your personal data in the following circumstances:
                </p>
                <ul class="mb-5" style="line-height: 2;">
                    <li>To authenticate your reader account and enable reader interactions (likes, comments, profile updates).</li>
                    <li>To deliver tailored editorial content and newsletters with your consent.</li>
                    <li>Where it is necessary for our legitimate interests (or those of a third party) to analyze web traffic, enhance cyber security, and improve digital journalism performance.</li>
                    <li>Where we need to comply with a legal or regulatory obligation.</li>
                </ul>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">4. Cookies & Analytics</h3>
                <p class="mb-5">
                    Our platform uses standard HTTP cookies and privacy-respecting analytics tools to recognize returning visitors, remember session preferences (such as language and themes), and analyze aggregated readership numbers. You can choose to configure your browser to reject all or some cookies, though some website features may not function optimally.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">5. Data Security</h3>
                <p class="mb-5">
                    We have implemented appropriate technological and organizational security safeguards to prevent your personal data from being accidentally lost, unauthorizedly accessed, altered, or disclosed. Access to your personal data is restricted to employees, contractors, and administrators on a strict need-to-know basis under binding confidentiality duties.
                </p>

                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; font-size: 1.85rem; color: #0f172a;">6. Your Legal Rights</h3>
                <p class="mb-5">
                    Depending on applicable data protection laws, you have rights in relation to your personal data, including the right to request access, correction, deletion, or restriction of your information, or to unsubscribe from communications at any time. To exercise any of these rights, please contact our privacy compliance desk.
                </p>

                <div class="my-5 p-4 rounded-4 bg-light border">
                    <h5 class="fw-bold mb-2 text-dark" style="font-family: 'Playfair Display', serif;">Questions or Privacy Inquiries?</h5>
                    <p class="text-muted small mb-3">If you have questions regarding this Privacy Policy or wish to submit a data request, please reach out to our team:</p>
                    <p class="mb-0 fw-semibold text-primary"><i class="fa fa-envelope me-2"></i>privacy@starnewsafrica.com &nbsp;&bull;&nbsp; <a href="{{ route('frontend.contact') }}" class="text-decoration-underline text-primary">Contact Page</a></p>
                </div>

            </article>
        </div>
    </div>
</div>
</x-layout>
