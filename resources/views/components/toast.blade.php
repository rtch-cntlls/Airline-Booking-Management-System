<script>
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        },
        showIcon: false, 
        customClass: {
            popup: 'modern-toast-popup',
            title: 'modern-toast-title'
        }
    });

    @if(session('success') || $errors->any())
        Toast.fire({
            html: '<div style="text-align: left; font-weight: 500;">{{ session('success') ?? $errors->first() }}</div>'
        });
    @endif
</script>

<style>
    .modern-toast-popup {
        border-radius: 8px !important;
        background: #ffffff !important;
        border-left: 5px solid #212529 !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
        padding: 1rem !important;
        color: #212529 !important;
    }
</style>