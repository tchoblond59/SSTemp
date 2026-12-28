<script setup lang="ts">
import { Form, router } from '@inertiajs/vue3'
import { SettingsLayout, type Named } from '@larahome/sdk'
defineProps<{
  widget: Named & { dashboard_id: number; sensor_id: number }
  preview: boolean
  config?: Record<string, string | number> | null
  history?: Record<string, number | string>[]
  mails?: { id: number; email: string }[]
}>()
const labels: Record<string, string> = { day: 'Jour', hour: 'Heure', temp_avg: 'Moyenne (°C)', value: 'Valeur', created_at: 'Date', total: 'Détections', month: 'Mois', kwh: 'kWh', prix: 'Coût' }
</script>
<template>
  <SettingsLayout :widget="widget" :preview="preview">
      <Form class="panel" method="post" :action="'/update/sstemp/' + widget.sensor_id">
        <label>Seuil (°C)<input type="number" step="any" name="temp_lim" :value="config?.limit"></label>
        <label>Ajouter un destinataire<input type="email" name="mail"></label><button>Enregistrer</button>
      </Form>
      <div v-for="m in mails" :key="m.id" class="entry"><span>{{ m.email }}</span><button class="danger" @click="router.post('/delete/sstemp/mail/' + m.id)">Retirer</button></div>
    <section v-if="history" class="panel overflow-auto">
      <h2>Historique</h2><p v-if="!history.length">Aucune mesure.</p>
      <table v-else><thead><tr><th v-for="key in Object.keys(history[0])" :key="key">{{ labels[key] ?? key }}</th></tr></thead>
        <tbody><tr v-for="(row,i) in history" :key="i"><td v-for="(value,key) in row" :key="key">{{ key === 'created_at' ? new Date(value).toLocaleString('fr-FR') : value }}</td></tr></tbody>
      </table>
    </section>
  </SettingsLayout>
</template>
