$.ajax({
    url: '/login',
    method: 'POST',
    success: function (data) {
        if (data.success) {
            console.log('Request succeeded:', data);
        } else {
            alert(data.message);
        }
    },
    error: function (xhr, status, error) {
        if (xhr.status === 401) {
            alert('Unauthorized access. Please log in as an admin.');
            window.location.href = '/login';
        } else {
            console.log('Error:', error);
        }
    }
});
