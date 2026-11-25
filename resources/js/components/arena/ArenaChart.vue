<script setup lang="ts">
import Chart from 'chart.js/auto';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        type: 'bar' | 'line' | 'doughnut';
        labels: string[];
        data: number[];
        height?: number;
    }>(),
    { height: 220 },
);

const canvas = ref<HTMLCanvasElement | null>(null);
let chart: Chart | null = null;

const accent = '#2EE59B';
const palette = ['#2EE59B', '#8B7BFF', '#F5B83D', '#6EA8FF', '#FF4D6D'];

function render(): void {
    if (!canvas.value) {
        return;
    }

    chart?.destroy();

    chart = new Chart(canvas.value, {
        type: props.type,
        data: {
            labels: props.labels,
            datasets: [
                {
                    data: props.data,
                    backgroundColor:
                        props.type === 'doughnut' ? palette : `${accent}33`,
                    borderColor: props.type === 'doughnut' ? '#0B111B' : accent,
                    borderWidth: props.type === 'doughnut' ? 2 : 1.5,
                    fill: props.type === 'line',
                    tension: 0.35,
                    pointBackgroundColor: accent,
                    pointRadius: 3,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales:
                props.type === 'doughnut'
                    ? undefined
                    : {
                          x: {
                              ticks: { color: '#9AA7B8', font: { size: 11 } },
                              grid: { color: '#1E2A3A' },
                              border: { color: '#1E2A3A' },
                          },
                          y: {
                              beginAtZero: true,
                              ticks: {
                                  color: '#9AA7B8',
                                  font: { size: 11 },
                                  precision: 0,
                              },
                              grid: { color: '#1E2A3A' },
                              border: { color: '#1E2A3A' },
                          },
                      },
        },
    });
}

onMounted(render);

watch(
    () => [props.labels, props.data],
    () => render(),
    { deep: true },
);

onBeforeUnmount(() => chart?.destroy());
</script>

<template>
    <div :style="{ height: `${height}px` }">
        <canvas ref="canvas" :aria-label="`Grafik ${type}`" role="img" />
    </div>
</template>
