<x-layout title="Advertise with Us">
<x-slot name="seo">
<x-seo 
    title="Advertise With Us - Star News Africa"
    description="Reach millions of engaged readers across Africa with high-impact advertising and sponsored features on Star News Africa."
    url="https://starnewsafrica.com/advertise"
/>
</x-slot>

  <div class="container-xl px-3 px-sm-4 my-5 py-4">
    
    <!-- Hero Section -->
    <div class="text-center mb-5">
      <div class="text-uppercase fw-bold text-primary mb-2" style="letter-spacing: 1.5px; font-size: 0.85rem;">PARTNER WITH US</div>
      <h1 class="display-4 fw-bold" style="color: var(--secondary); font-family: 'Playfair Display', serif;">Advertise on Star News Africa</h1>
      <p class="lead text-muted mx-auto mt-3" style="max-width: 740px; font-size: 1.15rem; line-height: 1.8;">
        Amplify your brand message to an influential, rapidly growing audience across Africa and the global diaspora. Whether you need digital display banners, video highlights, sponsored features, or tailored campaigns, we deliver measurable results.
      </p>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show text-center rounded-3 mb-4" role="alert">
        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="row g-4 justify-content-center">
      <!-- Contact Information -->
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, var(--secondary), #1e3a5f); color: white;">
          <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-4 text-white" style="font-family: 'Playfair Display', serif;">Direct Ad Desk</h3>
            <p class="mb-4 text-white-50" style="line-height: 1.7;">
              Connect directly with our commercial team or submit the quote form to receive our media kit, rate cards, and customized placement options.
            </p>

            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                <i class="fa fa-envelope fa-lg text-white"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Commercial Email</span>
                <strong class="text-white">imanzilabs@gmail.com</strong>
              </div>
            </div>

            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                <i class="fa fa-phone fa-lg text-white"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Advertising Hotline</span>
                <strong class="text-white">+250 761 944 01</strong>
              </div>
            </div>

            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px;">
                <i class="fa fa-map-marker-alt fa-lg text-white"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Location</span>
                <strong class="text-white">Kigali, Rwanda</strong>
              </div>
            </div>

            <hr class="border-light opacity-25 my-4">

            <div>
              <div class="text-white small fw-semibold"><i class="fa fa-check-circle text-success me-1"></i> Guaranteed Impressions & Clicks</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Request Form -->
      <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3 p-md-4 bg-white border">
          <div class="card-body">
            <h3 class="fw-bold mb-2 text-dark" style="font-family: 'Playfair Display', serif;">Request an Advertising Proposal</h3>
            <p class="text-muted small mb-4">Provide details about your campaign and we will prepare a tailored strategy for your brand.</p>

            <form action="{{ route('frontend.advertise.submit') }}" method="POST">
              @csrf

              <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-dark small">Contact Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="John Doe" style="border-radius: 10px; padding: 12px 14px;" required>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-dark small">Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="john@company.com" style="border-radius: 10px; padding: 12px 14px;" required>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-dark small">Phone Number</label>
                  <input type="text" name="phone" class="form-control" placeholder="+250 780 000 000" style="border-radius: 10px; padding: 12px 14px;">
                </div>

                <!-- Company -->
                <div class="col-md-6">
                  <label class="form-label fw-semibold text-dark small">Company / Organization</label>
                  <input type="text" name="company" class="form-control" placeholder="Brand or Agency Name" style="border-radius: 10px; padding: 12px 14px;">
                </div>

                <!-- Placement Preference -->
                <div class="col-12">
                  <label class="form-label fw-semibold text-dark small">Desired Placement <span class="text-danger">*</span></label>
                  <select name="placement" class="form-select" style="border-radius: 10px; padding: 12px 14px;" required>
                    <option value="" disabled selected>Select placement</option>
                    <option value="masthead">Top Masthead Banner (Highest Visibility)</option>
                    <option value="mid-article">Mid-Article In-Stream Banner</option>
                    <option value="floating-overlay">Floating Video / Corner Overlay</option>
                    <option value="sidebar">Sidebar Sticky Banner</option>
                    <option value="footer">Footer Banner</option>
                    <option value="sponsored">Sponsored Editorial / Feature Article</option>
                    <option value="other">Multi-Channel Package / Custom Campaign</option>
                  </select>
                </div>

                <!-- Message -->
                <div class="col-12">
                  <label class="form-label fw-semibold text-dark small">Campaign Details & Goals <span class="text-danger">*</span></label>
                  <textarea name="message" rows="5" class="form-control" placeholder="Tell us about your campaign objectives, target audience, budget, and estimated flight dates..." style="border-radius: 10px; padding: 12px 14px;" required></textarea>
                </div>

                <!-- Submit -->
                <div class="col-12 mt-4 text-end">
                  <button type="submit" class="btn btn-primary px-5 py-3 fw-bold rounded-pill shadow-sm" style="background: var(--primary); border: none;">
                    Submit Inquiry <i class="fa fa-paper-plane ms-2"></i>
                  </button>
                </div>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>
