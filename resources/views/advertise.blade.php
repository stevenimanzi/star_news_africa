<x-layout>
  <div class="container-xl my-5">
    
    <!-- Hero Section -->
    <div class="text-center mb-5">
      <h1 class="display-5 fw-bold" style="color: var(--secondary);">Kwamamaza kuri Star News Africa</h1>
      <p class="lead text-muted mx-auto mt-3" style="max-width: 700px;">
        Geza ubutumwa bw'itangazo ryawe ku bantu benshi muri Afurika. Waba ushaka amatangazo ya videwo, amabango asanzwe, cyangwa amatangazo ahoraho ku rupapuro, dufite igisubizo cyiza cy'itangazo ryawe.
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
            <h3 class="fw-bold mb-4 text-white" style="color: white !important;">Tuvugishe</h3>
            <p class="mb-4" style="color: rgba(255,255,255,0.8) !important;">Vugana n'itsinda ryacu ry'amatangazo cyangwa ukoreshe iyi form kugira ngo utwoherereze amakuru y'itangazo ryawe.</p>

            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                <i class="fa fa-envelope fa-lg"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Twandikire kuri Imeyili</span>
                <strong>imanzilabs@gmail.com</strong>
              </div>
            </div>

            <div class="d-flex align-items-center mb-4">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                <i class="fa fa-phone fa-lg"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Duhamagare</span>
                <strong>+250 761 944 01</strong>
              </div>
            </div>

            <div class="d-flex align-items-center">
              <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                <i class="fa fa-map-marker-alt fa-lg"></i>
              </div>
              <div>
                <span class="d-block text-white-50 small">Aho Turi</span>
                <strong>Kigali, u Rwanda</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Request Form -->
      <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
          <div class="card-body">
            <h3 class="fw-bold mb-4 text-dark">Saba Kwamamaza</h3>

            <form action="{{ route('frontend.advertise.submit') }}" method="POST">
              @csrf

              <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Amazina Yombi <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="Jean Uwimana" required>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Imeyili <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="jean@urugero.com" required>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Nimero ya Telefone</label>
                  <input type="text" name="phone" class="form-control" placeholder="+250 780 000 000">
                </div>

                <!-- Company -->
                <div class="col-md-6">
                  <label class="form-label fw-bold">Izina ry'Ikigo</label>
                  <input type="text" name="company" class="form-control" placeholder="Ikigo cyangwa ubucuruzi bwawe">
                </div>

                <!-- Placement Preference -->
                <div class="col-12">
                  <label class="form-label fw-bold">Aho Wifuza Itangazo Rigaragara <span class="text-danger">*</span></label>
                  <select name="placement" class="form-select" required>
                    <option value="" disabled selected>Hitamo aho</option>
                    <option value="masthead">Hejuru y'Urupapuro (Top Banner)</option>
                    <option value="mid-article">Hagati mu Nkuru</option>
                    <option value="floating-overlay">Rihoraho (Videwo/Ifoto)</option>
                    <option value="sidebar">Ku Ruhande (Sidebar)</option>
                    <option value="footer">Hasi y'Urupapuro (Footer)</option>
                    <option value="other">Ahandi / Sinzi neza</option>
                  </select>
                </div>

                <!-- Message -->
                <div class="col-12">
                  <label class="form-label fw-bold">Ibisobanuro by'Itangazo <span class="text-danger">*</span></label>
                  <textarea name="message" rows="5" class="form-control" placeholder="Tubwire intego z'itangazo ryawe, ingengo y'imari, n'igihe ushaka ko ritangira..." required></textarea>
                </div>

                <!-- Submit -->
                <div class="col-12 mt-4 text-end">
                  <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill" style="background: var(--primary); border: none;">
                    Ohereza Icyifuzo <i class="fa fa-paper-plane ms-2"></i>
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
