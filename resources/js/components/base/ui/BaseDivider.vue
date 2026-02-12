<script setup lang="ts">
interface Props {
    horizontal?: boolean
    color?: string
    thickness?: string | number
}

const props = withDefaults(defineProps<Props>(), {
    horizontal: false,
    color: '#e5e7eb',
    thickness: 1
})

const thicknessValue = typeof props.thickness === 'number'
    ? `${props.thickness}px`
    : props.thickness

const dividerStyle = props.horizontal
    ? {
        width: '100%',
        height: thicknessValue,
        backgroundColor: props.color
    }
    : {
        width: thicknessValue,
        height: '100%',
        backgroundColor: props.color
    }
</script>

<template>
    <div :style="dividerStyle" />
</template>
