<template>
    <div class="centered-spinner"></div>
</template>

<style scoped>
.centered-spinner {
    /* Visual width/diameter */
    width: 20px;
    height: 20px;

    /* Thick white line, no background */
    border: 3px solid transparent;
    border-top: 3px solid currentColor;
    border-right: 3px solid currentColor;
    border-bottom: 3px solid currentColor;

    color: #ffffff;
    /* Default color */

    border-radius: 50%;

    /* Negative margin prevents the spinner's box from stretching the header height */
    margin: -4px 0;

    animation: spin 0.9s linear infinite;
    flex-shrink: 0;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>
