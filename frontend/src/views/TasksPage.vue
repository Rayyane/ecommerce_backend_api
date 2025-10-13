<script setup>
import { onMounted } from 'vue';
import api from '@/http/api';

onMounted(async () => {
    const { data } = await api.get('/tasks');
    console.log(data);
});
</script>

<template>
    <h1>Hello World!</h1>
</template>