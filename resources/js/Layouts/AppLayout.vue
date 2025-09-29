<template>
    <div>
        <div class="p-2 bg-yellow-500">
            <div class="w-[1200px] mx-auto flex justify-between items-center" >
                <a href="/">
                    <img src="/images/logo.png" width="32" alt="">
                </a>

                <ul class="flex gap-4 text-white">
                    <li>
                        <a href="/login">Login</a>
                    </li>
                    <li>
                        <a href="/register">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="w-[1200px] mx-auto py-8">
        <slot />
    </div>
</template>

<script setup>

</script>
