<script setup lang="ts">
import { ref, watch } from "vue";
import { Cog, X } from "@lucide/vue";
import {
    Listbox,
    ListboxButton,
    ListboxLabel,
    ListboxOption,
    ListboxOptions,
    SwitchGroup,
    SwitchLabel
} from '@headlessui/vue'
import { Switch } from "@headlessui/vue";
import { ChevronsUpDown, Check, Trash } from '@lucide/vue';
import { useHttp, usePage } from "@inertiajs/vue3";
import api from "@/routes/settings/index";
import SearchProvider from "@/types/SearchProvider";
import Theme from "@/types/Theme";
import Link from "@/types/Link";
import { toast } from "vue3-toastify";
import emitter from "@/lib/mitt";

const props = defineProps<{
    search: SearchProvider
    theme: Theme,
    dev: boolean,
    mail: boolean,
    searchProviders: SearchProvider[],
    excluded: Link[] | null | undefined
}>();

const themes: Theme[] = [
    { option: 'spring', value: 'Spring' },
    { option: 'summer', value: 'Summer' },
    { option: 'autumn', value: 'Autumn' },
    { option: 'winter', value: 'Winter' },
    { option: 'auto', value: 'Automatic'}
];

// @ts-ignore
const theme: Theme = props.theme;

const showMenu = ref<boolean>(false);
const user = usePage().props.auth.user;

const themeSelect = ref(theme)
const searchSelect = ref(props.search)

const devBool = ref(props.dev)
const mailBool = ref(props.mail)
const removeExcluded = ref();

const toggleMenu = () => {
    showMenu.value = !showMenu.value;
}

watch(themeSelect, (value: Theme) => {
    const req = useHttp({ theme: value.option, user_id: user.id });
    req.put(api.theme().url, {
        onSuccess: () => {
            emitter.emit('refresh')
            toast(`Theme set to ${value.value}`, { type: 'success' })
        }
    });
})

watch(searchSelect, (value: SearchProvider) => {
    const req = useHttp({ search: value.option, user_id: user.id });
    req.put(api.search().url, {
        onSuccess: () => {
            emitter.emit('refresh')
            toast(`Search provider set to ${value.value}`, { type: 'success' })
        }
    });
})

watch(mailBool, (value: boolean) => {
    const req = useHttp({ mail: value, user_id: user.id });
    req.put(api.mail().url, {
        onSuccess: () => {
            emitter.emit('refresh')

            if (value) {
                toast('Mail Links have been unhidden', { type: 'success' })
                return;
            }

            toast('Mail Links have been hidden', { type: 'success' })
        }
    })
});

watch(devBool, (value: boolean) => {
    const req = useHttp({ dev: value, user_id: user.id });
    req.put(api.dev().url, {
        onSuccess: () => {
            emitter.emit('refresh')
            if (value) {
                toast('Dev Links have been unhidden', { type: 'success' })
                return;
            }

            toast('Dev Links have been hidden', { type: 'success' })
        }
    })
});

watch(removeExcluded, (value: Link) => {
    const req = useHttp({ user_id: user.id });
    req.delete(api.link.remove(value.id).url, {
        onSuccess: () => {
            emitter.emit('refresh')
            toast('Link removed from excluded', { type: 'success'})
        }
    })
});

const removeLink = (idx: number) => {
    if (props.excluded?.length) {
        removeExcluded.value = props.excluded[idx];
    }
}
</script>

<template>
    <div class="flex justify-end">
        <Transition name="slide-left">
            <button type="button" class="_button primary right-0" v-if="!showMenu" @click.prevent="toggleMenu">
                <component :is="Cog" class="size-6" />
                <span>Settings</span>
            </button>
        </Transition>
    </div>
    <div>
        <Transition name="slide-right">
            <div v-if="showMenu" class="glass panel rounded-none! border-y-0! bg-black/60!">
                <div class="panel-header">
                    <h1>Settings</h1>
                    <button type="button" class="button px-2! right-0" @click.prevent="toggleMenu">
                        <component :is="X" class="size-4" />
                    </button>
                </div>
                <div class="panel-body gap-y-3 pt-3">
                    <div class="px-4">
                        <Listbox as="div" v-model="themeSelect">
                            <ListboxLabel class="block text-sm/6 font-medium text-white">Theme</ListboxLabel>
                            <div class="relative mt-1">
                                <ListboxButton
                                    class="grid w-full cursor-default grid-cols-1 rounded-md bg-white/5 py-1.5 pl-3 pr-2 text-left text-white outline outline-1 -outline-offset-1 outline-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-500 sm:text-sm/6">
                                    <span class="col-start-1 row-start-1 truncate pr-6">{{ themeSelect.value }}</span>
                                    <ChevronsUpDown
                                        class="col-start-1 row-start-1 size-5 self-center justify-self-end text-gray-400 sm:size-4"
                                        aria-hidden="true" />
                                </ListboxButton>

                                <transition leave-active-class="transition ease-in duration-100" leave-from-class=""
                                            leave-to-class="opacity-0">
                                    <ListboxOptions
                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-gray-800 py-1 text-base outline outline-1 -outline-offset-1 outline-white/10 sm:text-sm">
                                        <ListboxOption as="template" v-for="(theme, i) in themes" :key="i"
                                                       :value="theme" v-slot="{ active, selected }">
                                            <li :class="[active ? 'bg-blue-500 text-white outline-none' : 'text-white', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                <span
                                                    :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                        theme.value
                                                    }}</span>

                                                <span v-if="selected"
                                                      :class="[active ? 'text-white' : 'text-blue-400', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                    <Check class="size-5" aria-hidden="true" />
                                                </span>
                                            </li>
                                        </ListboxOption>
                                    </ListboxOptions>
                                </transition>
                            </div>
                        </Listbox>
                    </div>
                    <div class="px-4">
                        <Listbox as="div" v-model="searchSelect">
                            <ListboxLabel class="block text-sm/6 font-medium text-white">Search Provider</ListboxLabel>
                            <div class="relative mt-1">
                                <ListboxButton
                                    class="grid w-full cursor-default grid-cols-1 rounded-md bg-white/5 py-1.5 pl-3 pr-2 text-left text-white outline outline-1 -outline-offset-1 outline-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-500 sm:text-sm/6">
                                    <span class="col-start-1 row-start-1 truncate pr-6">{{ searchSelect.value }}</span>
                                    <ChevronsUpDown
                                        class="col-start-1 row-start-1 size-5 self-center justify-self-end text-gray-400 sm:size-4"
                                        aria-hidden="true" />
                                </ListboxButton>

                                <transition leave-active-class="transition ease-in duration-100" leave-from-class=""
                                            leave-to-class="opacity-0">
                                    <ListboxOptions
                                        class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-gray-800 py-1 text-base outline outline-1 -outline-offset-1 outline-white/10 sm:text-sm">
                                        <ListboxOption as="template" v-for="(search, i) in searchProviders" :key="i"
                                                       :value="search" v-slot="{ active, selected }">
                                            <li :class="[active ? 'bg-blue-500 text-white outline-none' : 'text-white', 'relative cursor-default select-none py-2 pl-3 pr-9']">
                                                <span
                                                    :class="[selected ? 'font-semibold' : 'font-normal', 'block truncate']">{{
                                                        search.value
                                                    }}</span>

                                                <span v-if="selected"
                                                      :class="[active ? 'text-white' : 'text-blue-400', 'absolute inset-y-0 right-0 flex items-center pr-4']">
                                                    <Check class="size-5" aria-hidden="true" />
                                                </span>
                                            </li>
                                        </ListboxOption>
                                    </ListboxOptions>
                                </transition>
                            </div>
                        </Listbox>
                    </div>

                    <div class="my-2 h-px bg-seasonal w-full" />

                    <div class="px-4">
                        <SwitchGroup>
                            <SwitchLabel class="mr-4">Show Dev Links</SwitchLabel>
                            <Switch
                                v-model="devBool"
                                :class="devBool ? 'bg-blue-600' : 'bg-gray-200'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full"
                            >
                                <span class="sr-only">Dev Links</span>
                                <span
                                    :class="devBool ? 'translate-x-6' : 'translate-x-1'"
                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition"
                                />
                            </Switch>
                        </SwitchGroup>
                    </div>
                    <div class="px-4">
                        <SwitchGroup>
                            <SwitchLabel class="mr-4">Show Mail Links</SwitchLabel>
                            <Switch
                                v-model="mailBool"
                                :class="mailBool ? 'bg-blue-600' : 'bg-gray-200'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full"
                            >
                                <span class="sr-only">Mail Links</span>
                                <span
                                    :class="mailBool ? 'translate-x-6' : 'translate-x-1'"
                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition"
                                />
                            </Switch>
                        </SwitchGroup>
                    </div>

                    <div class="my-2 h-px bg-seasonal w-full" />

                    <div class="px-4">
                        <h3 class="mb-2 block text-sm/6 font-medium text-white">Excluded Links</h3>
                        <div v-if="excluded?.length">
                            <ul class="pl-4 space-y-4">
                                <li v-for="(link, i) in excluded" :key="link.id" class="flex items-center justify-between">
                                    <span class="text-gray-400">
                                        {{ link.name }}
                                    </span>
                                    <button class="_button primary sm" @click="removeLink(i)">
                                        <component :is="Trash" class="size-4" />
                                        <span>Remove</span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div v-else class="italic text-sm text-gray-300 pl-4">
                            No excluded links.
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>
