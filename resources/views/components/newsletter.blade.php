<div class="newsletter-section py-5 bg-white border-top border-bottom mt-5">
    <div class="container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <div class="mb-4">
                    <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2 rounded-pill" style="letter-spacing: 1px; font-weight: 600;">STAY INFORMED</span>
                    <h3 class="fw-bold mb-3" style="font-family: serif; font-size: 2.2rem;">Subscribe to our Daily Briefing</h3>
                    <p class="text-muted" style="font-size: 1.1rem;">Get the most important African stories delivered directly to your inbox every morning. No spam, ever.</p>
                </div>
                
                <form id="newsletterForm" onsubmit="submitNewsletter(event)" class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                    <input type="email" id="newsletterEmail" class="form-control form-control-lg border-secondary shadow-none" placeholder="Enter your email address" required style="max-width: 400px; border-radius: 30px; padding-left: 20px;">
                    <button type="submit" id="newsletterBtn" class="btn btn-primary btn-lg px-4" style="border-radius: 30px; font-weight: 600;">Subscribe</button>
                </form>
                <div id="newsletterMessage" class="mt-3 fw-bold" style="display: none;"></div>
            </div>
        </div>
    </div>
</div>

<script>
function submitNewsletter(e) {
    e.preventDefault();
    const btn = document.getElementById('newsletterBtn');
    const msg = document.getElementById('newsletterMessage');
    const email = document.getElementById('newsletterEmail').value;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
    
    fetch('{{ route('frontend.subscribe') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        msg.style.display = 'block';
        if(data.success) {
            msg.className = 'mt-3 fw-bold text-success';
            msg.innerHTML = '<i class="fa fa-check-circle"></i> ' + data.message;
            document.getElementById('newsletterEmail').value = '';
        } else {
            msg.className = 'mt-3 fw-bold text-danger';
            msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + (data.message || 'Error subscribing.');
        }
    })
    .catch(error => {
        msg.style.display = 'block';
        msg.className = 'mt-3 fw-bold text-danger';
        msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> An error occurred.';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = 'Subscribe';
    });
}
</script>
