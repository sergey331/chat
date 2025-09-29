<template>
    <div>
        <div
            class="h-[calc(100vh-100px)] overflow-y-auto outline-[1px] p-2 flex flex-col gap-5"
            @scroll.passive="handleScroll"
            ref="scrollContainer"
        >
            <PeopleDetail
                v-for="person in peoples"
                :key="person.id"
                :person="person"
                :auth="auth"
            />

            <p v-if="loading" class="text-center mt-2">Loading...</p>
            <p v-if="!hasMore && peoples.length > 0" class="text-center mt-2">No more users</p>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import PeopleDetail from '@/Components/Dashboard/PeopleDetail.vue';
import { usePeoplesStore } from '@/Store/Peoples.js';

defineProps({
    auth: Object
});

const peopleStore = usePeoplesStore();
const peoples = peopleStore.getPeoples;

const loading = peopleStore.getLoading;
const hasMore = peopleStore.hasMorePeoples;
const scrollContainer = ref(null);


const handleScroll = () => {
    const container = scrollContainer.value;
    if (!container) return;

    if (container.scrollTop + container.clientHeight >= container.scrollHeight - 10) {
        peopleStore.fetchPeoples();
    }
};

onMounted(() => {
    peopleStore.fetchPeoples();
});
</script>

<style scoped>
/* Optional styling */
</style>
