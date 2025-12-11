class CabMapTourManager {
    constructor() {
        this.init();
    }

    init() {
        this.initializeApp();
    }

    initializeApp() {
        // Initialize components after load
        window.addEventListener('load', () => {
            console.log('CabMapTourManager initialized successfully');
        });
    }
}

// Initialize the application
document.addEventListener('DOMContentLoaded', () => {
    window.cabMapTourManager = new CabMapTourManager();
});

// Export for global access if needed
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CabMapTourManager;
}
