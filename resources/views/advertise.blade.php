<x-layout>
  <div class="container-xl my-5">
    
    <!-- Hero Section -->
    <div class="text-center mb-5">
      <h1 class="display-5 fw-bold" style="color: var(--secondary);">Kwamamaza na Star News Africa</h1>
      <p class="lead text-muted mx-auto mt-3" style="max-width: 700px;">
        Hit audiences across Africa with our high-impact ad placements. Whether you're looking for premium video ads, standard banner ads, or sticky overlay ads, we have the perfect solution for your campaign.
      </p>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="row justify-content-center">
      <!-- Contact Information -->
      <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100" style="background: linear-gradient(135deg, var(--secondary), #1e3a5f); color: white;">
          <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-4">Get in Touch</h3>
            <p class="mb-4 text-white-50">Reach out to our advertising team directly or use the form to send us your campaign details.</p>
            
            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                <i class="fa fa-envelope fa-lg"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Email Us</span>
                <strong>imanzilabs@gmail.com</strong>
              </div>
            </div>

            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                <i class="fa fa-phone fa-lg"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Call Us</span>
                <strong>+250 761 944 01</strong>
              </div>
            </div>

            <div class="d-flex align-items-center">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                <i class="fa fa-map-marker-alt fa-lg"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Location</span>
                <strong>Kigali, Rwanda</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Request Form -->
      <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
          <div class="card-body">
            <h3 class="fw-bold mb-4 text-dark">Submit Ad Request</h3>
            
            <form action="{{ route('frontend.advertise.submit') }}" method="POST">
              @csrf
              
              <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                
                <!-- Email -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="johndoe@example.com" required>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Phone Number</label>
                  <input type="text" name="phone" class="form-control" placeholder="+250 780 000 000">
                </div>

                <!-- Company -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Company Name</label>
                  <input type="text" name="company" class="form-control" placeholder="Your Agency or Business">
                </div>

                <!-- Placement Preference -->
                <div class="col-12">
                  <label class="form-label fw-bold">Preferred Ad Placement <span class="text-danger">*</span></label>
                  <select name="placement" class="form-select" required>
                    <option value="" disabled selected>Select a placement</option>
                    <option value="masthead">Masthead (Top Banner / Leaderboard)</option>
                    <option value="mid-article">Mid-Article (Inside News Content)</option>
                    <option value="floating-overlay">Floating Overlay (Sticky Video/Image)</option>
                    <option value="sidebar">Sidebar (Square / Skyscraper)</option>
                    <option value="footer">Footer Banner</option>
                    <option value="other">Other / Not Sure</option>
                  </select>
                </div>

                <!-- Message -->
                <div class="col-12">
                  <label class="form-label fw-bold">Campaign Details <span class="text-danger">*</span></label>
                  <textarea name="message" rows="5" class="form-control" placeholder="Tell us about your campaign objectives, budget, and desired timeline..." required></textarea>
                </div>

                <!-- Submit -->
                <div class="col-12 mt-4 text-end">
                  <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill" style="background: var(--primary); border: none;">
                    Send Request <i class="fa fa-paper-plane ms-2"></i>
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
