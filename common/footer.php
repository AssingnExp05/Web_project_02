<footer style="background: #1f2937; color: white; padding: 2rem 0; margin-top: 2rem;">
        <div class="container">
            <div class="grid grid-cols-4">
                <div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">About Us</h3>
                    <p style="font-size: 0.875rem; color: #9ca3af;">
                        Connecting loving pets with caring families through our comprehensive adoption platform.
                    </p>
                </div>
                <div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">Quick Links</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="/index.php" style="color: #9ca3af; text-decoration: none;">Home</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/about.php" style="color: #9ca3af; text-decoration: none;">About</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/contact.php" style="color: #9ca3af; text-decoration: none;">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">For Shelters</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="/auth/register.php" style="color: #9ca3af; text-decoration: none;">Register Shelter</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/shelter/dashboard.php" style="color: #9ca3af; text-decoration: none;">Shelter Dashboard</a></li>
                    </ul>
                </div>
                <div>
                    <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">For Adopters</h3>
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 0.5rem;"><a href="/adopter/browsePets.php" style="color: #9ca3af; text-decoration: none;">Browse Pets</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="/adopter/careGuides.php" style="color: #9ca3af; text-decoration: none;">Care Guides</a></li>
                    </ul>
                </div>
            </div>
            <div style="border-top: 1px solid #374151; margin-top: 2rem; padding-top: 2rem; text-align: center; color: #9ca3af; font-size: 0.875rem;">
                <p>&copy; 2024 Pet Adoption Care Guide. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Common JavaScript utilities
        function showAlert(message, type = 'info') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.textContent = message;
            
            const container = document.querySelector('.main-content .container');
            if (container) {
                container.insertBefore(alertDiv, container.firstChild);
                
                setTimeout(() => {
                    alertDiv.remove();
                }, 5000);
            }
        }

        function confirmDelete(message = 'Are you sure you want to delete this item?') {
            return confirm(message);
        }

        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return false;

            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#ef4444';
                    isValid = false;
                } else {
                    field.style.borderColor = '#d1d5db';
                }
            });

            return isValid;
        }

        // Show loading state
        function showLoading(button) {
            if (button) {
                button.innerHTML = '<span class="spinner"></span> Loading...';
                button.disabled = true;
            }
        }

        function hideLoading(button, originalText) {
            if (button) {
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }

        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
    </script>
</body>
</html>