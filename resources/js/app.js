import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Theme store: dark by default, persisted in localStorage.
// The initial class is applied by an inline script in the layout <head> to avoid a flash.
Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = ! this.dark;
        document.documentElement.classList.toggle('dark', this.dark);

        try {
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        } catch (e) {
            // Storage unavailable (e.g. private mode); theme still applies for this page.
        }
    },
});

Alpine.start();
