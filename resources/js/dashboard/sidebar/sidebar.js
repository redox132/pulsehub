document.addEventListener('DOMContentLoaded', () => {
    const sidebarBtn = document.getElementById('show_sidebar_btn');
    const sidebarStateKey = 'desktopSidebarOpen';

    // Load saved sidebar state from localStorage
    const savedState = localStorage.getItem(sidebarStateKey);
    if (savedState !== null) {
        window.Alpine.store('sidebar', {
            desktopSidebarOpen: JSON.parse(savedState)
        });
    } else {
        window.Alpine.store('sidebar', {
            desktopSidebarOpen: true // Default state
        });
    }

    // Update localStorage when sidebar state changes
    sidebarBtn.addEventListener('click', () => {
        const currentState = window.Alpine.store('sidebar').desktopSidebarOpen;
        window.Alpine.store('sidebar').desktopSidebarOpen = !currentState;
        localStorage.setItem(sidebarStateKey, JSON.stringify(!currentState));
    });
});