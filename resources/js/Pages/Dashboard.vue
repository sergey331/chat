

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <TopMenu :active="activeTab" @select_active_tab='select_active_tab' />
       <div class="mt-[30px]">
           <component :is="tabs.find(tab => tab.name === activeTab)?.component" :auth="auth?.user" />
       </div>
    </AuthenticatedLayout>
</template>

<script setup>

 defineProps({
    auth: Object,
    errors: Object,
});
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import TopMenu from '@/Components/Dashboard/TopMenu.vue';
import { ref } from 'vue';
import Feed from '@/Components/Dashboard/Feed.vue';
import People from '@/Components/Dashboard/People.vue';
import Trending from '@/Components/Dashboard/Trending.vue';

let activeTab = ref('Feed');

let tabs = ref([
    {
        name: 'Feed',
        component: Feed
    },
    {
        name: 'People',
        component: People
    },
    {
        name: 'Trending',
        component: Trending
    }
])

const select_active_tab = (tab) => {
    activeTab.value = tab;
};
</script>

