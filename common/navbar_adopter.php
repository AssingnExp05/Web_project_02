<nav style="background: #f59e0b; border-bottom: 1px solid #d97706;">
    <div class="container">
        <ul style="display: flex; list-style: none; margin: 0; padding: 1rem 0;">
            <li style="margin-right: 2rem;">
                <a href="/adopter/dashboard.php" style="color: #fffbeb; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    🏡 Dashboard
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/adopter/browsePets.php" style="color: #fffbeb; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    🔍 Browse Pets
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/adopter/myAdoptions.php" style="color: #fffbeb; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    ❤️ My Adoptions
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/adopter/careGuides.php" style="color: #fffbeb; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    📚 Care Guides
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
nav a:hover {
    background: #d97706 !important;
    color: white !important;
}
nav a.active {
    background: #2563eb !important;
    color: white !important;
}
</style>

<script>
// Highlight active nav item
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname;
    const navLinks = document.querySelectorAll('nav a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
});
</script>