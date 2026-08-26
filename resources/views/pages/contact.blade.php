<x-layout title="Twandikire - Contact Us">

<!-- Hero Section -->
<div class="py-5 bg-white border-bottom">
    <div class="container-xl py-5 text-center">
        <h1 class="display-3 fw-bold mb-4" style="letter-spacing: -1.5px; color: var(--brand-primary);">Contact Us</h1>
        <p class="lead mb-0 text-muted mx-auto" style="max-width: 700px; font-size: 1.25rem; line-height: 1.8;">
            We'd love to hear from you. Reach out to our team!
        </p>
    </div>
</div>

<div class="container-xl mb-5 pb-5">
    <div class="row g-5">
        
        <!-- Contact Information -->
        <div class="col-lg-5">
            <h3 class="fw-bold mb-4">Get in Touch</h3>
            <p class="text-muted mb-4">
                Whether you have a news tip, a question about advertising, or just want to say hello, our team is ready to assist you.
            </p>
            
            <div class="d-flex align-items-start mb-4">
                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                    <i class="fa fa-envelope fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Email Us</h5>
                    <p class="text-muted mb-0">info@starnewsafrica.com</p>
                    <p class="text-muted mb-0">editor@starnewsafrica.com</p>
                </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                    <i class="fa fa-phone fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Call Us</h5>
                    <p class="text-muted mb-0">+250 788 123 456</p>
                    <p class="text-muted mb-0">Mon-Fri, 8:00 AM - 5:00 PM</p>
                </div>
            </div>
            
            <div class="d-flex align-items-start mb-4">
                <div class="bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                    <i class="fa fa-map-marker-alt fa-lg"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-1">Our Office</h5>
                    <p class="text-muted mb-0">KN 4 Ave, Kigali City Tower<br>Kigali, Rwanda</p>
                </div>
            </div>

            <!-- Social Media -->
            <div class="mt-5">
                <h5 class="fw-bold mb-3">Follow Us</h5>
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="btn btn-dark rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="btn btn-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="btn btn-info rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="bg-white p-5 rounded shadow-sm h-100">
                <h3 class="fw-bold mb-4">Send a Message</h3>
                <form action="#" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required placeholder="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required placeholder="john@example.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="subject" required placeholder="How can we help?">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="message" rows="5" required placeholder="Your message here..."></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary fw-bold px-5 py-2 w-100" onclick="alert('Thank you for contacting us! We will get back to you soon.'); return false;">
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
