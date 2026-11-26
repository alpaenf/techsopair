<script setup>
const props = defineProps({
    compact: {
        type: Boolean,
        default: false,
    },
    className: {
        type: String,
        default: 'h-10 sm:h-11 w-auto',
    },
    onDark: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div class="inline-flex items-center select-none">
        <img
            :src="onDark ? '/images/logo-on-dark.png' : '/images/logo.png'"
            alt="TechSoePair - Repair Intelligence"
            class="object-contain"
            :class="className"
        />
    </div>
</template>
