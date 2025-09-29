<template>
    <div class="w-[1500px] mx-auto">
        <div class="flex">
            <div class="border-r border-r-[#443131] flex-1 px-[15px]">
                <LeftMenu />
            </div>
            <div class="w-[640px] px-[15px]">
                <slot />
            </div>
            <div class="border-l border-l-[#443131] flex-1 px-[15px]">

            </div>
        </div>
    </div>
</template>

<script setup>
import LeftMenu from '@/Components/Layout/LeftMenu.vue';
</script>
