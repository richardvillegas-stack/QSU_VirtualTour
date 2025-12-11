// Maddela SuperAdmin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    initializeCharts();
    
    // Setup event listeners
    setupEventListeners();
    
    // Load initial data
    loadDashboardData();
});

function initializeCharts() {
    // Sample chart initialization
    const ctx = document.getElementById('statsChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Virtual Tours', 'Feedback', 'Users', 'Map Views'],
                datasets: [{
                    label: 'Maddela Campus Statistics',
                    data: [15, 47, 89, 123],
                    backgroundColor: [
                        '#2563eb',
                        '#f59e0b',
                        '#10b981',
                        '#8b5cf6'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Maddela Campus Overview'
                    }
                }
            }
        });
    }
}

function setupEventListeners() {
    // Profile section toggle
    const profileToggle = document.getElementById('profileToggle');
    if (profileToggle) {
        profileToggle.addEventListener('click', function() {
            // Add profile dropdown functionality here
            console.log('Profile clicked');
        });
    }

    // Navigation active state
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-links a');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
}

function loadDashboardData() {
    // Load dashboard data via AJAX
    fetch('/maddela-superadmin/dashboard-data')
        .then(response => response.json())
        .then(data => {
            updateDashboardStats(data);
        })
        .catch(error => {
            console.error('Error loading dashboard data:', error);
        });
}

function updateDashboardStats(data) {
    // Update statistics cards with real data
    const statCards = document.querySelectorAll('.stat-number');
    
    if (data.virtualTours && statCards[0]) {
        statCards[0].textContent = data.virtualTours;
    }
    
    if (data.feedback && statCards[1]) {
        statCards[1].textContent = data.feedback;
    }
    
    if (data.users && statCards[2]) {
        statCards[2].textContent = data.users;
    }
}

// Utility functions
function showNotification(message, type = 'info') {
    // Create and show notification
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Export for global access
window.MaddelaSuperAdmin = {
    initializeCharts,
    loadDashboardData,
    showNotification
};