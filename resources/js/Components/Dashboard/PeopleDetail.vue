<template>
    <div class="flex justify-between bg-[rgba(65,65,65,0.75)] backdrop-blur-[4px] px-3 items-center rounded-[10px]">
        <div>
            <div v-if="person.avatar"></div>
            <div v-else class="flex items-center gap-3 justify-center p-2">
                <h5 class="modal-title text-primary flex items-center justify-center" id="staticBackdropLabel">
                    <span class="material-icons w-full h-full">account_circle</span>
                </h5>
                <h5 class="modal-title text-primary  flex items-center justify-center" id="staticBackdropLabel">
                    <span
                        class="w-full h-full"
                        :class="{'text-[#e3694a]': is_follower(person?.id)}"
                    >{{ person.first_name ?? '' }} {{ person.last_name ?? '' }}</span>
                </h5>
            </div>
        </div>

        <div>
            <button
                class="px-5 py-1 rounded-[5px] border border-white hover:text-[#e3694a] hover:border-[#e3694a] transition-all duration-300"
                :class="{'text-[#e3694a] border-[#e3694a]': is_follower(person?.id)}"
                @click="follow(person?.id)"
                :disabled="is_follower(person?.id)"
            >
               {{ is_follower(person?.id) ? 'Following' : 'Follow' }}
            </button>
        </div>
    </div>
</template>
<script setup>
import axios from 'axios';
import { ref } from 'vue';
import { toast } from 'vue3-toastify';

const props = defineProps({
    person: {
        type: Object,
        required: true
    },
    auth: {
        type: Object,
        default: null
    }
});

let auth = ref(props.auth);

let is_follower = (id) => {
    let follow = auth.value.followers.find(follower => follower.id === id);
    return !!follow;
}
const follow = (id) => {
    axios.post('/follow', { 'user_id': id })
        .then(response => {
            toast(response.data.message, {
                type: 'success',
                autoClose: 3000,
                position: 'top-right'
            });
            auth.value?.followers?.push(props.person)
        })
        .catch(error => {
            console.error('Error following:', error);
        });
}
</script>

<style scoped>

</style>
