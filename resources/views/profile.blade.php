<x-layout>
<x-slot name="seo">
    <title>Umwirondoro Wanjye - Star News Africa</title>
</x-slot>

<div class="container-xl py-5" style="background-color: #f8fafc; min-height: 70vh;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center mb-4">
                <i class="fa fa-user-circle text-primary me-3" style="font-size: 2rem;"></i>
                <h3 class="fw-bold mb-0 text-dark" style="font-family: 'Playfair Display', serif;">Umwirondoro Wanjye</h3>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; border: none; background-color: #d1fae5; color: #065f46;">
                    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">
                {{-- Left Column: User Summary --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center py-5 px-4 h-100" style="border-radius: 20px;">
                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center text-white mb-3 shadow" style="width:100px; height:100px; background:linear-gradient(135deg,#1a56db,#1e3a5f); font-size:40px; font-weight:bold;">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1, 'UTF-8')) }}
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                        <p class="text-muted small mb-3">{{ $user->email }}</p>
                        <span class="badge bg-light text-secondary border px-3 py-2" style="border-radius: 20px;">
                            {{ ucfirst($user->role == 'reader' ? 'Munyabigwi' : $user->role) }}
                        </span>
                        
                        <hr class="my-4 text-muted">
                        <div class="text-start">
                            <p class="text-muted small mb-2"><i class="fa fa-calendar-alt me-2 w-15px text-center"></i> Yiyandikishije ku wa {{ $user->created_at->format('F j, Y') }}</p>
                            @if($user->articles()->count() > 0)
                            <p class="text-muted small mb-0"><i class="fa fa-newspaper me-2 w-15px text-center"></i> {{ $user->articles()->count() }} yanditse</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right Column: Update Form --}}
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm p-4 p-md-5" style="border-radius: 20px;">
                        <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">Vugurura Umwirondoro</h5>
                        
                        <form method="POST" action="{{ route('frontend.profile.update') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark small mb-2">Amazina yawe</label>
                                <div class="position-relative">
                                    <i class="fa fa-user position-absolute text-muted" style="left:16px;top:50%;transform:translateY(-50%);pointer-events:none;font-size:14px;"></i>
                                    <input type="text" name="name" class="form-control py-2 ps-5 pe-4" style="border-radius:12px;border:1.5px solid #e2e8f0;background:#f8fafc;" value="{{ old('name', $user->name) }}" required>
                                </div>
                                @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark small mb-2">Imeyili yawe</label>
                                <div class="position-relative">
                                    <i class="fa fa-envelope position-absolute text-muted" style="left:16px;top:50%;transform:translateY(-50%);pointer-events:none;font-size:14px;"></i>
                                    <input type="email" name="email" class="form-control py-2 ps-5 pe-4" style="border-radius:12px;border:1.5px solid #e2e8f0;background:#f8fafc;" value="{{ old('email', $user->email) }}" required>
                                </div>
                                @error('email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                            </div>

                            <div class="mb-4 pt-3 border-top">
                                <h6 class="fw-bold text-dark mb-3">Hindura ijambo banga</h6>
                                <p class="text-muted small mb-4">Siga ubusa niba udashaka guhindura ijambo banga ryawe.</p>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="position-relative">
                                            <i class="fa fa-lock position-absolute text-muted" style="left:16px;top:50%;transform:translateY(-50%);pointer-events:none;font-size:14px;"></i>
                                            <input type="password" name="password" class="form-control py-2 ps-5 pe-4" style="border-radius:12px;border:1.5px solid #e2e8f0;background:#f8fafc;" placeholder="Ijambo banga rishya">
                                        </div>
                                        @error('password') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="position-relative">
                                            <i class="fa fa-lock position-absolute text-muted" style="left:16px;top:50%;transform:translateY(-50%);pointer-events:none;font-size:14px;"></i>
                                            <input type="password" name="password_confirmation" class="form-control py-2 ps-5 pe-4" style="border-radius:12px;border:1.5px solid #e2e8f0;background:#f8fafc;" placeholder="Emeza ijambo banga rishya">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end mt-5">
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" style="border-radius:12px; background:linear-gradient(135deg, #1a56db, #1e3a5f); border:none; box-shadow: 0 4px 12px rgba(26,86,219,0.2);">
                                    <i class="fa fa-save me-2"></i> Bika Impinduka
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-layout>
