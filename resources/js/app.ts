import { createInertiaApp } from '@inertiajs/vue3';
import { configureEcho } from '@laravel/echo-vue';
import shortkey from 'vue3-shortkey';
import mitt from 'mitt';
import Vue3Toastify, { type ToastContainerOptions} from "vue3-toastify";
import 'vue3-toastify/dist/index.css';
import VueTooltip from 'vue3-tooltip';
import 'vue3-tooltip/tooltip.css';
import "./../css/glass.css";
import "./../css/transitions.css"

const emitter = mitt();

configureEcho({
    broadcaster: 'reverb',
});

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        app
            .directive('focus', {
                mounted: (el: HTMLElement, shouldFocus) => {
                    if (shouldFocus.value !== false) {
                        el.focus();
                    }
                },
            })
            .use(Vue3Toastify, { autoClose: 5000, theme: "dark", position: "top-center" } as ToastContainerOptions)
            .use(VueTooltip)
            .use(shortkey)
            .config.globalProperties.$emitter = emitter;
    },
    progress: {
        color: '#3399ff',
    },
});
