<?php
require_once 'config/db.php';
$page_title = 'About Us';
include 'common/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="page-title text-center">About Pet Adoption Care Guide</div>
        
        <div class="card mb-6">
            <div class="card-body" style="text-align: center; padding: 3rem;">
                <h2 style="font-size: 2rem; color: #1f2937; margin-bottom: 2rem;">Our Mission</h2>
                <p style="font-size: 1.2rem; color: #4b5563; line-height: 1.8; max-width: 800px; margin: 0 auto;">
                    We believe every pet deserves a loving home and every family deserves the joy of a furry companion. 
                    Our platform connects verified shelters with potential adopters, providing comprehensive tools for 
                    successful pet adoptions and ongoing care support.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 mb-6">
            <div class="card">
                <div class="card-body">
                    <h3 style="font-size: 1.5rem; color: #059669; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                        🏠 For Shelters
                    </h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #059669;">✓</span>
                            Easy pet management system
                        </li>
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #059669;">✓</span>
                            Adoption application tracking
                        </li>
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #059669;">✓</span>
                            Vaccination and health records
                        </li>
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #059669;">✓</span>
                            Streamlined approval process
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 style="font-size: 1.5rem; color: #f59e0b; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                        ❤️ For Adopters
                    </h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #f59e0b;">✓</span>
                            Browse pets from verified shelters
                        </li>
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #f59e0b;">✓</span>
                            Detailed pet profiles and histories
                        </li>
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #f59e0b;">✓</span>
                            Simple adoption application process
                        </li>
                        <li style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                            <span style="color: #f59e0b;">✓</span>
                            Access to pet care guides and resources
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-3 mb-6">
            <div class="card text-center">
                <div class="card-body">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
                    <h3 style="font-size: 1.25rem; color: #1f2937; margin-bottom: 1rem;">Comprehensive Search</h3>
                    <p style="color: #6b7280;">
                        Find your perfect pet with advanced search filters including species, age, size, and special needs.
                    </p>
                </div>
            </div>

            <div class="card text-center">
                <div class="card-body">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">📱</div>
                    <h3 style="font-size: 1.25rem; color: #1f2937; margin-bottom: 1rem;">User-Friendly Platform</h3>
                    <p style="color: #6b7280;">
                        Our intuitive interface makes it easy for shelters to manage pets and adopters to find their companions.
                    </p>
                </div>
            </div>

            <div class="card text-center">
                <div class="card-body">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">🤝</div>
                    <h3 style="font-size: 1.25rem; color: #1f2937; margin-bottom: 1rem;">Ongoing Support</h3>
                    <p style="color: #6b7280;">
                        We provide continued support with care guides, health tracking, and community resources.
                    </p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header text-center">
                <h2 style="font-size: 1.5rem; color: #1f2937;">Join Our Community</h2>
            </div>
            <div class="card-body text-center">
                <p style="margin-bottom: 2rem; color: #4b5563; font-size: 1.1rem;">
                    Whether you're a shelter looking to find homes for your animals or someone ready to welcome a 
                    new family member, we invite you to join our growing community of animal lovers.
                </p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="/auth/register.php" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem;">
                        Get Started Today
                    </a>
                    <a href="/contact.php" class="btn btn-secondary" style="font-size: 1.1rem; padding: 1rem 2rem;">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'common/footer.php'; ?>