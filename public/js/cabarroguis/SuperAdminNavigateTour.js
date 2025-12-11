/**
 * SuperAdmin NavigateTour - Sidebar Toggle Integration
 * Uses the centralized toggle system from DashboardManager
 */

// Initialize sidebar toggle for NavigateTour page
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger-toggle');
    const floatingToggle = document.getElementById('sidebarToggleFloating');
    const sidebar = document.querySelector('.sidebar');
    const mobileHamburger = document.getElementById('mobileHamburgerToggle');
    
    // Helper function to hide sidebar
    function hideSidebar() {
        if (sidebar) sidebar.classList.add('hidden');
        if (floatingToggle) floatingToggle.classList.add('visible');
        if (mobileHamburger) mobileHamburger.classList.add('active');
        document.body.classList.add('sidebar-hidden');
    }
    
    // Helper function to show sidebar
    function showSidebar() {
        if (sidebar) sidebar.classList.remove('hidden');
        if (floatingToggle) floatingToggle.classList.remove('visible');
        if (mobileHamburger) mobileHamburger.classList.remove('active');
        document.body.classList.remove('sidebar-hidden');
    }
    
    // Built-in hamburger toggle
    if (hamburger) {
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            hideSidebar();
        });
    }
    
    // Floating toggle button
    if (floatingToggle) {
        floatingToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            showSidebar();
        });
    }
    
    // Mobile hamburger toggle
    if (mobileHamburger) {
        mobileHamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            if (sidebar && sidebar.classList.contains('hidden')) {
                showSidebar();
            } else {
                hideSidebar();
            }
        });
    }
    
    // Close sidebar on menu item click (mobile only)
    const menuItems = document.querySelectorAll('.sidebar-menu .menu-item a');
    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth < 768 && sidebar && !sidebar.classList.contains('hidden')) {
                hideSidebar();
            }
        });
    });
    
    // Handle window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768 && sidebar) {
            showSidebar();
        }
    });
});
