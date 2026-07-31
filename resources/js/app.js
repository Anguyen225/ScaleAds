import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Đăng ký store an toàn
document.addEventListener('alpine:init', () => {
    Alpine.store('app', {
        currentTab: 'home',
        mobileMenuOpen: false,
        
        switchTab(tab) {
            this.currentTab = tab;
            this.mobileMenuOpen = false;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
});

Alpine.start();