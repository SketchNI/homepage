declare module '*.vue' {
    import type { DefineComponent } from 'vue';
    const component: DefineComponent;
    export default component;

    interface ComponentCustomProperties {
        $emitter: Emitter
    }
}

declare module 'vue3-shortkey'
