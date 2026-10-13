<x-layout title="Contact Us">
<x-slot name="seo">
<x-seo 
    title="Contact Us - Star News Africa"
    description="Get in touch with Star News Africa. Contact our newsroom, editors, and business team in Kigali, Rwanda."
    url="https://starnewsafrica.com/contact"
/>
</x-slot>

<!-- Hero Section -->
<div class="py-5 bg-white border-bottom">
    <div class="container-xl px-3 px-sm-4 py-5 text-center">
        <div class="text-uppercase fw-bold text-primary mb-2" style="letter-spacing: 1.5px; font-size: 0.85rem;">GET IN TOUCH</div>
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1.5px; color: var(--secondary); font-family: 'Playfair Display', Georgia, serif;">Contact Us</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 700px; font-size: 1.25rem; line-height: 1.8;">
            Have a breaking story, an inquiry, or want to collaborate? Our team is always ready to connect with you.
        </p>
    </div>
</div>

<div class="container-xl px-3 px-sm-4 my-5 py-4">
    <div class="row g-5">

        <!-- Contact Information -->
        <div class="col-lg-5">
            <h3 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif; color: #0f172a;">Reach Our Team</h3>
            <p class="text-muted mb-4" style="line-height: 1.7;">
                Whether you have an editorial lead, an advertising request, or feedback on our coverage, our newsroom and operations departments are here to assist you.
            </p>

            <div class="d-flex align-items-start mb-4">
                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 50px; height: 50px;">
                    <i class="fa fa-envelope fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark" style="font-size: 1rem;">Email Us</h5>
                    <p class="text-muted mb-0 small">General Inquiries: <a href="mailto:info@starnewsafrica.com" class="text-primary text-decoration-none">info@starnewsafrica.com</a></p>
                    <p class="text-muted mb-0 small">Newsroom / Editorial: <a href="mailto:editor@starnewsafrica.com" class="text-primary text-decoration-none">editor@starnewsafrica.com</a></p>
                </div>
            </div>

            <div class="d-flex align-items-start mb-4">
                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 50px; height: 50px;">
                    <i class="fa fa-phone fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark" style="font-size: 1rem;">Phone & WhatsApp</h5>
                    <p class="text-muted mb-0 small">+250 788 123 456 / +250 761 944 01</p>
                    <p class="text-muted mb-0 small">Monday - Friday: 8:00 AM - 6:00 PM (CAT)</p>
                </div>
            </div>

            <div class="d-flex align-items-start mb-4">
                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 50px; height: 50px;">
                    <i class="fa fa-map-marker-alt fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1 text-dark" style="font-size: 1rem;">Headquarters</h5>
                    <p class="text-muted mb-0 small">KN 4 Ave, Kigali City Tower<br>Kigali, Rwanda</p>
                </div>
            </div>

            <!-- Social Media -->
            <div class="mt-4 pt-3 border-top">
                <h6 class="fw-bold mb-3 text-dark">Follow Our Official Channels</h6>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="btn btn-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-info rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 40px; height: 40px;"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border h-100">
                <h3 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; color: #0f172a;">Send Us a Message</h3>
                <p class="text-muted small mb-4">Fill out the form below and a representative will get back to you within 24 hours.</p>

                <form action="#" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required placeholder="John Doe" style="border-radius: 10px; padding: 12px 14px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark small">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required placeholder="john@example.com" style="border-radius: 10px; padding: 12px 14px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark small">Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="subject" required placeholder="How can we help you?" style="border-radius: 10px; padding: 12px 14px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark small">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="message" rows="5" required placeholder="Type your message here..." style="border-radius: 10px; padding: 12px 14px;"></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary fw-bold px-5 py-3 w-100 rounded-pill shadow-sm" style="background: var(--primary); border: none;" onclick="alert('Thank you for contacting Star News Africa! We will respond shortly.'); return false;">
                                Send Message <i class="fa fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
</x-layout>
