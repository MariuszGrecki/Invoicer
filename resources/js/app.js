import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import { NConfigProvider, NNotificationProvider, NMessageProvider, NGlobalStyle, darkTheme } from 'naive-ui'

const appName = import.meta.env.VITE_APP_NAME || 'Invoicer'

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({
            render: () => h(NConfigProvider, { theme: darkTheme }, {
                default: () => [
                    h(NGlobalStyle),
                    h(NMessageProvider, null, {
                        default: () => h(NNotificationProvider, null, {
                            default: () => h(App, props)
                        })
                    })
                ]
            })
        })
            .use(plugin)
            .mount(el)
    },
    progress: {
        color: '#18a058',
    },
})
