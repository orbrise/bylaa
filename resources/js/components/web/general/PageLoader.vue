<template>
    <div class="spinner">
        <span v-for="n in dots" :key="n" class="dot" :style="getStyle(n)"></span>
    </div>
</template>

<script setup lang="ts">
const dots = 8

function getStyle(n: number) {
    const angle = (360 / dots) * (n - 1)

    // Sizing: Largest is 5.5px, tapering down more gradually
    const size = 5.5 - (n - 1) * 0.5
    const opacity = 1 - (n - 1) * 0.12

    return {
        width: `${size}px`,
        height: `${size}px`,
        opacity: opacity,
        // Radius set to 9.5px to keep it snug within the 28px box
        transform: `translate(-50%, -50%) rotate(${angle}deg) translateY(-9.5px)`,
    }
}
</script>

<style scoped>
.spinner {
    position: relative;
    width: 28px;
    height: 28px;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: spin-around 1.1s linear infinite;
}

.dot {
    position: absolute;
    top: 50%;
    left: 50%;
    background-color: #323232;
    border-radius: 50%;
}

@keyframes spin-around {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>
