export default function appLayout() {
    return {
        sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false',

        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
            localStorage.setItem('sidebarOpen', this.sidebarOpen);
            document.documentElement.classList.toggle('sidebar-collapsed', !this.sidebarOpen);
        },

        toggleTheme() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        },
    };
}
