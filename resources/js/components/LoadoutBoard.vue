<script setup>
import { useI18n } from 'vue-i18n'
import { localized } from '../lib/localized'

defineProps({
  loadout: { type: Object, required: true },
})

const { t, locale } = useI18n()
</script>

<template>
  <section class="loadout">
    <h2 class="section-title">{{ t('loadout.title') }}</h2>
    <p class="loadout__summary mono-data">{{ t('loadout.summary', loadout.counts) }}</p>

    <div v-for="zone in loadout.zones" :key="zone.zone" class="loadout__zone">
      <h3 class="loadout__zone-name mono-data">{{ t(`loadout.zones.${zone.zone}`) }}</h3>
      <ul class="loadout__list">
        <li v-for="gear in zone.gear" :key="gear.key" class="loadout__item">
          <img v-if="gear.thumb" :src="gear.thumb" :alt="localized(gear.title, locale)" loading="lazy" />
          <div>
            <p class="loadout__title">{{ localized(gear.title, locale) }}</p>
            <p v-if="gear.weapon" class="mono-data loadout__meta">
              {{ gear.weapon.name }} · {{ t(`loadout.weaponCategories.${gear.weapon.category}`) }}
            </p>
            <ul v-if="gear.accessories.length" class="loadout__accessories">
              <li v-for="acc in gear.accessories" :key="acc.key">{{ localized(acc.title, locale) }}</li>
            </ul>
          </div>
        </li>
      </ul>
    </div>

    <div v-if="loadout.unitKit.length" class="loadout__zone">
      <h3 class="loadout__zone-name mono-data">{{ t('loadout.unitKit') }}</h3>
      <ul class="loadout__list">
        <li v-for="item in loadout.unitKit" :key="item.key" class="loadout__item">
          <img v-if="item.thumb" :src="item.thumb" :alt="localized(item.title, locale)" loading="lazy" />
          <p class="loadout__title">{{ localized(item.title, locale) }}</p>
        </li>
      </ul>
    </div>
  </section>
</template>

<style scoped>
.loadout {
  margin-top: var(--space-6);
}

.loadout__summary {
  margin-top: var(--space-1);
  font-size: 0.75rem;
  color: var(--ink-gold-tint);
}

.loadout__zone {
  margin-top: var(--space-4);
}

.loadout__zone-name {
  font-size: 0.7rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-gold-tint);
}

.loadout__list,
.loadout__accessories {
  list-style: none;
  padding: 0;
  margin: var(--space-2) 0 0;
}

.loadout__item {
  display: flex;
  gap: var(--space-3);
  padding: var(--space-2) 0;
  border-bottom: 1px solid var(--ground-line);
}

.loadout__item img {
  width: 5rem;
  height: 5rem;
  object-fit: cover;
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-sm);
}

.loadout__title {
  margin: 0;
}

.loadout__meta,
.loadout__accessories {
  font-size: 0.75rem;
  color: var(--ink-on-dark-muted);
}
</style>
