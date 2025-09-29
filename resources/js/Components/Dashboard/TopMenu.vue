<template>
    <div class="sticky top-[20px] z-50 bg-[rgba(65,65,65,0.75)] backdrop-blur-[4px] rounded-[20px] ">
        <div class="text-white font-bold text-xl">
            <ul class="flex ">
                <li
                    class="flex-auto rounded-tl-[20px] rounded-bl-[20px] "
                    :class="{'bg-[#e3694a]': active === 'Feed' }"
                    @click="selectTab('Feed')"
                >
                    <a href="#"  class="text-center block p-3 font-thin">Feed</a>
                </li>
                <li
                    class="flex-auto "
                    :class="{'bg-[#e3694a]': active === 'People' }"
                    @click="selectTab('People')"
                >
                    <a href="#" class="text-center block p-3 font-thin">People</a>
                </li>
                <li
                    class="flex-auto rounded-tr-[20px] rounded-br-[20px] "
                    :class="{'bg-[#e3694a]': active === 'Trending' }"
                    @click="selectTab('Trending')"
                >
                    <a href="#" class="text-center block p-3 font-thin">Trending</a>
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup>
    defineProps({
        active: {
            type: String,
            default: 'Feed'
        }
    })
    let emit = defineEmits(['select_active_tab']);

    const selectTab = (tab) => {
        emit('select_active_tab', tab);
    };
</script>
