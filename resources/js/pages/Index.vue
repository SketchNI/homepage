<script setup lang="ts">
import { Head, router, useHttp, usePage } from '@inertiajs/vue3';
import Link from "@/types/Link";
import SettingsMenu from "./SettingsMenu.vue";
import { computed, ref, watch, watchEffect } from "vue";
import SearchProvider from "@/types/SearchProvider";
import Theme from "@/types/Theme";
import Weather from "@/types/Weather";
import api from "@/routes/settings";
import { EyeOff } from "@lucide/vue";
import emitter from "@/lib/mitt";

const props = defineProps<{
    links: { default: Link[], mail: Link[] | null, dev: Link[] | null },
    search: SearchProvider,
    theme: Theme,
    weather: Weather,
    dev: boolean,
    mail: boolean
    excluded: Link[] | null,
}>()

const reloadData = () => {
    router.reload({ only: ['links', 'search', 'theme', 'weather', 'dev', 'mail', 'excluded']});
}

emitter.on('refresh', reloadData);

const user = usePage().props.auth.user;

const excludedLink = ref<Link>();

const searchProviders: SearchProvider[] = [
    { option: 'google', value: 'Google', url: 'https://www.google.com/search' },
    { option: 'bing', value: 'Bing', url: 'https://www.bing.com/search' },
    { option: 'duckduckgo', value: 'DuckDuckGo', url: 'https://duckduckgo.com/?t=h_&ia=web' },
]

const search = ref(searchProviders.find(
    (provider) => provider.option.toLowerCase() === props.search.option.toLowerCase()
) ?? searchProviders[0]);

const getTemperatureColor = (temp: number): string => {
    const stops = [
        { temp: -1, hue: 220 },
        { temp: 10, hue: 120 },
        { temp: 20, hue: 0 },
    ]

    const start = temp < 10 ? stops[0] : stops[1]
    const end = temp < 10 ? stops[1] : stops[2]

    const ratio = Math.max(0, Math.min(1,
        (temp - start.temp) / (end.temp - start.temp)
    ))

    const hue = start.hue + (end.hue - start.hue) * ratio

    return `hsl(${hue}, 85%, 45%)`
}

// @ts-ignore
watch(excludedLink, (value: Link) => {
    const req = useHttp({ excluded_link: value.id, user_id: user.id });
    req.put(api.link().url, {
        onSuccess: () => {
            reloadData();
        }
    })
});

const hideLink = (idx: number) => {
    excludedLink.value = props.links.default[idx];
}

const wallpaper = computed(() =>
    `url('${window.location.origin}/storage/assets/${props.theme.option}-wallpaper.jpg')`
);

const colours: Record<string, string> = {
    spring: '#00a63e99',
    summer: '#51a2ff99',
    autumn: '#ffae5199',
    winter: '#ffffff99',
};

const colour = computed(() => colours[props.theme.option] ?? '#ffffff99');

watchEffect(() => {
    document.documentElement.style.setProperty(
        '--background-image',
        wallpaper.value
    );

    document.documentElement.style.setProperty(
        '--hover-bg',
        colour.value
    );
});
</script>

<template>
    <Head title="Homepage" />

    <div class="absolute left-0 top-0">
        <div class="w-96 ml-4 mt-4 glass text-white p-4">
            <div class="mt-4">
                <div class="flex justify-center items-center space-x-8">
                    <div class="flex flex-col justify-center items-center space-y-2">
                        <img :src="`https://openweathermap.org/payload/api/media/file/${weather.weather[0].icon}.png`"
                             :alt="`Weather ${weather.weather[0].main}`" class="glass rounded-full!">
                        <p>{{ weather.weather[0].main }}</p>
                        <p class="capitalize text-xs">{{ weather.weather[0].description }}</p>
                    </div>

                    <div class="flex flex-col justify-center items-center">
                        <p class="w-full text-lg font-black text-center mb-4">
                            {{ weather.name }}
                        </p>

                        <p class="space-x-0.5">
                            <span class="font-bold text-3xl" :style="{ color: getTemperatureColor(weather.main.temp) }">
                                {{ Math.round(weather.main.temp) }}
                            </span>
                            <span class="text-gray-300 font-medium">°C</span>
                        </p>
                        <p class="space-x-0.5 flex items-center mt-8">
                            <span class="text-sm pr-2">Range:</span>
                            <span class="text-cyan-400 font-medium">{{ Math.round(weather.main.temp_min) }}</span>
                            <span class="text-gray-300 font-medium text-sm">°C</span>
                            <span>/</span>
                            <span class="text-orange-400 font-medium">{{ Math.round(weather.main.temp_max) }}</span>
                            <span class="text-gray-300 font-medium text-sm">°C</span>
                        </p>
                        <p class="space-x-0.5">
                            <span class="text-sm pr-2">Feels like</span>
                            <span class="text-cyan-300 font-medium">{{ Math.round(weather.main.feels_like) }}</span>
                            <span class="text-gray-300 font-medium text-sm">°C</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute right-4 top-4 w-72">
        <SettingsMenu :search :theme :searchProviders :dev :mail :excluded />
    </div>

    <div class="mx-auto max-w-4xl icons gap-4">
        <a class="select-none glass group"
           :title="item.name"
           v-for="(item, i) in links.default"
           :key="item.id"
           :href="item.url"
        >
            <img :src="`/storage/${item.icon}`" :alt="item.name" />
            <p>{{ item.name }}</p>

            <div v-tooltip:left="`Hide ${item.name}`" class="hidden group-hover:block hide" @click.prevent="hideLink(i)">
                <component :is="EyeOff" class="size-4" />
            </div>
        </a>
    </div>

    <div class="mx-auto my-8 max-w-4xl">
        <div class="mx-auto">
            <form method="GET" :action="search.url">
                <label for="search" class="sr-only">Search Query</label>
                <div class="flex mt-2 rounded-md shadow-md shadow-black">
                    <div class="flex relative grow items-stretch focus-within:z-10">
                        <input type="text"
                               id="search"
                               class="searchbox group"
                               :placeholder="`Search ${search.value} for...`"
                               name="q"
                               autofocus
                               v-shortkey.once.focus="['/']"
                        />
                    </div>

                    <button class="search-btn group" type="submit">Search</button>
                </div>
                <p class="search-help-text">
                    Press <kbd>/</kbd> to start search.
                </p>
            </form>
        </div>
    </div>

    <div class="footer-wrapper">
        <footer>
            <div class="footer-links glass" v-if="dev">
                <p>Dev Links</p>
                <div class="flex items-center space-x-4">
                    <a v-for="(d, i) in links.dev"
                       :key="i"
                       :href="d.url"
                       v-text="d.name"
                       class="cursor-pointer"
                    />
                </div>
            </div>

            <div class="space-x-4 glass px-4 py-2 text-white! font-medium!">
                <span>&copy; Denver Freeburn {{ new Date().getFullYear() }}</span>
            </div>
        </footer>
    </div>
</template>
