import { definePlugin } from '@larahome/sdk'

export default definePlugin({
  id: 'tchoblond59/sstemp',
  widgets: { thermometer: () => import('./Widgets/SSTemp.vue') },
  pages: { Settings: () => import('./Pages/Settings.vue') },
})
