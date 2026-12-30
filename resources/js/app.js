import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, createSSRApp, h } from 'vue';

const isServer = typeof window === 'undefined';

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob('./pages/**/*.vue', {
            eager: true,
        });

        return pages[`./pages/${name}.vue`];
    },

    setup({ el, App, props, plugin }) {
        const vueApp = (isServer ? createSSRApp : createApp)({
            render: () => h(App, props),
        }).use(plugin);

        // Only mount Vue inside the browser.
        if (!isServer && el) {
            vueApp.mount(el);
        }

        return vueApp;
    },

    progress: {
        color: '#2563eb',
    },
});
