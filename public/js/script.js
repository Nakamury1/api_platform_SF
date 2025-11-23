document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
});

function checkAuth() {
    const token = localStorage.getItem('jwt_token'); // ton JWT
    if (token) {
        // utilisateur connecté
        document.getElementById('profile-link').style.display = 'inline';
        document.getElementById('logout-link').style.display = 'inline';
        document.getElementById('login-link').style.display = 'none';
    } else {
        // utilisateur non connecté
        document.getElementById('profile-link').style.display = 'none';
        document.getElementById('logout-link').style.display = 'none';
        document.getElementById('login-link').style.display = 'inline';
    }
}

function logout() {
    localStorage.removeItem('jwt_token'); // supprime le token JWT
    window.location.href = '/'; // redirection après logout
}
