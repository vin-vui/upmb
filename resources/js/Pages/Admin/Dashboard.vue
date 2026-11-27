<template>
    <AppLayout title="Dashboard">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Statistiques de visites maison (vin-vui/laravel-stats), rendues côté serveur -->
            <iframe :src="route('stats.frame')" title="Statistiques de visites" scrolling="no" frameborder="0"
                :style="{ width: '100%', height: height + 'px', border: 0 }"></iframe>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { onMounted, onBeforeUnmount, ref } from 'vue';

const height = ref(900);

// La page des statistiques envoie sa hauteur pour que le cadre s'y ajuste
const onMessage = (event) => {
    if (event.origin === window.location.origin && event.data && event.data.lstatsHeight) {
        height.value = event.data.lstatsHeight;
    }
};

onMounted(() => window.addEventListener('message', onMessage));
onBeforeUnmount(() => window.removeEventListener('message', onMessage));
</script>
