@if (session('success') || session('error'))
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 10800">
    @if (session('success'))
        <div class="toast text-bg-success border-0" role="alert" aria-live="polite" aria-atomic="true" data-bs-autohide="true" data-bs-delay="4500">
            <div class="d-flex">
                <div class="toast-body">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="toast text-bg-danger border-0 mt-2" role="alert" aria-live="polite" aria-atomic="true" data-bs-autohide="true" data-bs-delay="4500">
            <div class="d-flex">
                <div class="toast-body">{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var bs = window.bootstrap;
    if (!bs || !bs.Toast) {
        return;
    }
    document.querySelectorAll('.toast-container .toast').forEach(function (el) {
        bs.Toast.getOrCreateInstance(el).show();
    });
});
</script>
@endif
