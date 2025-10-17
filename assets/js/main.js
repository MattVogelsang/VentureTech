// Mobile menu toggle and cookie notice
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Cookie notice functionality
    const cookieNotice = document.querySelector('.cookie-notice');
    const acceptEssentialBtn = document.querySelector('.accept-essential');
    const acceptAllBtn = document.querySelector('.accept-all');
    
    // Check if cookies were already accepted
    if (localStorage.getItem('cookiesAccepted')) {
        if (cookieNotice) {
            cookieNotice.style.display = 'none';
        }
    }
    
    // Handle accept essential cookies
    if (acceptEssentialBtn) {
        acceptEssentialBtn.addEventListener('click', function() {
            localStorage.setItem('cookiesAccepted', 'essential');
            if (cookieNotice) {
                cookieNotice.style.display = 'none';
            }
        });
    }
    
    // Handle accept all cookies
    if (acceptAllBtn) {
        acceptAllBtn.addEventListener('click', function() {
            localStorage.setItem('cookiesAccepted', 'all');
            if (cookieNotice) {
                cookieNotice.style.display = 'none';
            }
        });
    }
});
