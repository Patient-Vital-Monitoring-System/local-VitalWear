<script>
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        // Clear sessionStorage
        sessionStorage.clear();
        
        // Call PHP logout
        fetch('../logout.php', {
            method: 'POST'
        }).then(() => {
            // Redirect to login
            window.location.href = '../index.php';
        }).catch(error => {
            console.error('Logout error:', error);
            // Still redirect even if fetch fails
            window.location.href = '../index.php';
        });
    }
}
</script>
