<script setup lang="ts">
import { Thermometer } from '@lucide/vue'
import { useDevice, useDeviceState } from '@larahome/sdk'
const item = useDevice()
const state = useDeviceState<{ humidity?: number | null }>()
</script>
<template>
  <div class="my-auto py-3">
      <Thermometer class="mb-2" aria-hidden="true"/>
      <strong class="text-2xl">{{ item.value == null ? 'Inconnue' : item.value.toLocaleString('fr-FR') + ' °C' }}</strong>
      <p v-if="state.humidity != null" class="text-sm">Humidité {{ state.humidity.toLocaleString('fr-FR') }} %</p>
    <p class="text-sm">{{ item.description }}</p>
  </div>
</template>
