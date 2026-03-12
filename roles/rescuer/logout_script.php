<script>
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        // Clear sessionStorage
        sessionStorage.clear();
        
        // Call PHP logout
        fetch('/local-VitalWear/logout.php', {
            method: 'POST'
        }).then(() => {
            // Redirect to login
            window.location.href = '/local-VitalWear/index.html';
        }).catch(error => {
            console.error('Logout error:', error);
            // Still redirect even if fetch fails
            window.location.href = '/local-VitalWear/index.html';
        });
    }
}
</script>
