<template>
        <aside class="h-screen p-6 flex flex-col justify-between">
            <!-- Logo -->
            <div>
                <img src="/images/logo.png" alt="logo" class="w-20 mb-6" />
                <nav class="space-y-2">
                    <a href="#" class="flex items-center px-3 py-2 rounded-lg bg-[#3a282f] text-white">
                        <span class="material-icons mr-3">home</span> FEED
                    </a>
                    <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-[#3a282f]">
                        <span class="material-icons mr-3">account_circle</span> PROFILE
                    </a>


                    <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-[#3a282f]">
                        <span class="material-icons mr-3">local_fire_department</span> TRENDING
                    </a>

                    <a href="#" class="flex items-center px-3 py-2 rounded-lg hover:bg-[#3a282f]">
                        <span class="material-icons mr-3">logout</span> LOGOUT
                    </a>
                </nav>
            </div>

        </aside>
</template>

<script setup>
import { ref } from "vue";

const dropdownOpen = ref(false);

function openLanguageModal() {
    // trigger your modal logic here
    console.log("Open language modal");
}
</script>
