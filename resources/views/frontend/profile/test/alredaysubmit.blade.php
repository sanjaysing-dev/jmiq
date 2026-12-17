<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Test Already Submitted</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background:#f8f9fa; display:flex; justify-content:center; align-items:center; height:100vh;">

<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'info',
        title: 'Test Already Submitted',
        text: 'You have already completed this test. Redirecting to homepage...',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        background: '#ffffff',
        color: '#333'
    });

    // 🔁 Redirect after 4 seconds
    setTimeout(() => {
        window.location.href = "{{ url('/') }}"; // redirect to main site
    }, 4000);
});
</script>

</body>
</html>
