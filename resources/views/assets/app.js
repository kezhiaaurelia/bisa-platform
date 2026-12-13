import Alpine from 'alpinejs';

// Apply the saved theme immediately so every admin page starts in the same mode.
const savedTheme = localStorage.getItem('bisa_theme');
const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
    document.documentElement.classList.add('dark');
} else {
    document.documentElement.classList.remove('dark');
}

Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),

    init() {
        this.sync();
    },

    sync() {
        document.documentElement.classList.toggle('dark', this.dark);
    },

    toggle() {
        document.documentElement.classList.add('theme-transitioning');

        this.dark = !this.dark;
        localStorage.setItem('bisa_theme', this.dark ? 'dark' : 'light');
        this.sync();

        window.setTimeout(() => {
            document.documentElement.classList.remove('theme-transitioning');
        }, 220);
    }
});

window.Alpine = Alpine;
Alpine.start();
