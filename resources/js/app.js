/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';
import { createApp } from 'vue';

/**
 * Next, we will create a fresh Vue application instance. You may then begin
 * registering components with the application instance so they are ready
 * to use in your application's views. An example is included for you.
 */

const app = createApp({});

import ExampleComponent from './components/ExampleComponent.vue';
app.component('example-component', ExampleComponent);

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// Object.entries(import.meta.glob('./**/*.vue', { eager: true })).forEach(([path, definition]) => {
//     app.component(path.split('/').pop().replace(/\.\w+$/, ''), definition.default);
// });

/**
 * Finally, we will attach the application instance to a HTML element with
 * an "id" attribute of "app". This element is included with the "auth"
 * scaffolding. Otherwise, you will need to add an element yourself.
 */

app.mount('#app');


// Main sidebar: desktop collapse and mobile drawer.
document.addEventListener('DOMContentLoaded', () => {
    const shell = document.querySelector('.app-shell');
    const toggle = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const sidebar = document.getElementById('appSidebar');

    if (!shell || !toggle || !sidebar) return;

    const isMobile = () => window.matchMedia('(max-width: 991.98px)').matches;

    const closeMobile = () => {
        shell.classList.remove('sidebar-mobile-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu');
    };

    toggle.addEventListener('click', () => {
        if (isMobile()) {
            const opened = shell.classList.toggle('sidebar-mobile-open');
            toggle.setAttribute('aria-expanded', String(opened));
            toggle.setAttribute('aria-label', opened ? 'Tutup menu' : 'Buka menu');
            return;
        }

        const collapsed = shell.classList.toggle('sidebar-collapsed');
        toggle.setAttribute('aria-expanded', String(!collapsed));
        toggle.setAttribute('aria-label', collapsed ? 'Lebarkan sidebar' : 'Kecilkan sidebar');
    });

    backdrop?.addEventListener('click', closeMobile);
    sidebar.querySelectorAll('.sidebar-group > summary').forEach((summary) => {
        summary.addEventListener('click', (event) => {
            if (shell.classList.contains('sidebar-collapsed') && !isMobile()) {
                event.preventDefault();
                const group = summary.parentElement;
                const shouldOpen = !group.open;
                sidebar.querySelectorAll('.sidebar-group[open]').forEach((openGroup) => {
                    if (openGroup !== group) openGroup.open = false;
                });
                group.open = shouldOpen;
            }
        });
    });

    window.addEventListener('resize', () => {
        if (!isMobile()) closeMobile();
    });
});
