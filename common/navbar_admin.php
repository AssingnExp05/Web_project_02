<nav style="background: #374151; border-bottom: 1px solid #4b5563;">
  <div class="container">
    <ul style="display: flex; list-style: none; margin: 0; padding: 1rem 0;">
      <li style="margin-right: 2rem;">
        <a href="/admin/dashboard.php">📊 Dashboard</a>
      </li>
      <li style="margin-right: 2rem;">
        <a href="/admin/manageUsers.php">👥 Users</a>
      </li>
      <li style="margin-right: 2rem;">
        <a href="/admin/managePets.php">🐕 Pets</a>
      </li>
      <li style="margin-right: 2rem;">
        <a href="/admin/manageAdoptions.php">📋 Adoptions</a>
      </li>
      <li style="margin-right: 2rem;">
        <a href="/admin/manageVaccinations.php">💉 Vaccinations</a>
      </li>
      <li style="margin-right: 2rem;">
        <a href="/admin/reports.php">📈 Reports</a>
      </li>
    </ul>
  </div>
</nav>

<style>
nav a {
  color: #e5e7eb;
  text-decoration: none;
  padding: 0.5rem;
  border-radius: 0.25rem;
  transition: all 0.2s;
}
nav a:hover {
  background: #4b5563 !important;
  color: white !important;
}
nav a.active {
  background: #3b82f6 !important;
  color: white !important;
}
</style>

<script>
// Highlight active nav item
document.addEventListener('DOMContentLoaded', function() {
  let currentPage = window.location.pathname.split('/').pop();

  // Handle case when path is just /admin/ (index)
  if (currentPage === "" || currentPage === "index.php") {
    currentPage = "dashboard.php";
  }

  const navLinks = document.querySelectorAll('nav a');

  navLinks.forEach(link => {
    const linkPage = link.getAttribute('href').split('/').pop();
    if (linkPage === currentPage) {
      link.classList.add('active');
    }
  });
});
</script>
