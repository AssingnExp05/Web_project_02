<nav style="background: #059669; border-bottom: 1px solid #047857;">
    <div class="container">
        <ul style="display: flex; list-style: none; margin: 0; padding: 1rem 0;">
            <li style="margin-right: 2rem;">
                <a href="/shelter/dashboard.php" style="color: #ecfdf5; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    🏠 Dashboard
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/shelter/addPet.php" style="color: #ecfdf5; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    ➕ Add Pet
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/shelter/viewPets.php" style="color: #ecfdf5; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    🐾 View Pets
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/shelter/adoptionRequests.php" style="color: #ecfdf5; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    📝 Adoption Requests
                </a>
            </li>
            <li style="margin-right: 2rem;">
                <a href="/shelter/vaccinationTracker.php" style="color: #ecfdf5; text-decoration: none; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;">
                    💉 Vaccination Tracker
                </a>
            </li>
        </ul>
    </div>
</nav>

<style>
nav a:hover {
    background: #047857 !important;
    color: white !important;
}
nav a.active {
    background: #f59e0b !important;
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