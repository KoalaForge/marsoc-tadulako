<script setup>
import { computed, ref } from 'vue'
import { useI18n } from 'vue-i18n'
import WaypointDiamond from './WaypointDiamond.vue'
import LoadoutViewer from './LoadoutViewer.vue'
import { localized } from '../lib/localized'

const props = defineProps({
  loadout: { type: Object, required: true },
})

const activeKey = ref(null)
const open = (key) => {
  activeKey.value = key
}

// The viewer walks the kit the way the board reads it: each gear, then its
// accessories, zone after zone (weapon first, then head to feet), then unit kit.
const sequence = computed(() => {
  const out = []
  for (const z of props.loadout.zones) {
    for (const gear of z.gear) {
      out.push({ ...gear, zone: z.zone, parent: null, unit: false })
      for (const acc of gear.accessories) out.push({ ...acc, zone: z.zone, parent: gear, unit: false })
    }
  }
  for (const item of props.loadout.unitKit) out.push({ ...item, zone: null, parent: null, unit: true })
  return out
})

const { t, locale } = useI18n()

const title = (item) => localized(item.title, locale.value)

const designation = (item) =>
  item.weapon ? `${item.weapon.name} · ${t(`loadout.weaponCategories.${item.weapon.category}`)}` : ''

const caption = (item) => localized(item.caption, locale.value) || ''

const photoCount = (item) => item.photos?.length ?? 0

const plateLabel = (item) =>
  [title(item), designation(item), photoCount(item) > 1 ? t('loadout.photosCount', { n: photoCount(item) }) : '']
    .filter(Boolean)
    .join(', ')

const zoneIndex = (i) => String(i + 1).padStart(2, '0')
</script>

<template>
  <section class="loadout" aria-labelledby="loadout-title">
    <header class="loadout__head">
      <h2 id="loadout-title" class="section-title">{{ t('loadout.title') }}</h2>
      <p class="loadout__lede">{{ t('loadout.lede') }}</p>
      <p v-if="loadout.counts.accessories > 0" class="loadout__note">{{ t('loadout.accessoriesNote') }}</p>
      <p class="loadout__summary mono-data">{{ t('loadout.summary', loadout.counts) }}</p>
    </header>

    <ol class="board">
      <li v-for="(zone, zi) in loadout.zones" :key="zone.zone" class="zone" :style="{ '--i': zi }">
        <div class="zone__marker">
          <WaypointDiamond :size="9" tone="gold" />
          <span class="zone__index mono-data">{{ zoneIndex(zi) }}</span>
          <h3 class="zone__name">{{ t(`loadout.zones.${zone.zone}`) }}</h3>
        </div>

        <ul class="plates">
          <li v-for="gear in zone.gear" :key="gear.key" class="gear" :class="{ 'gear--wide': gear.weapon }">
            <button type="button" class="plate" :aria-label="plateLabel(gear)" @click="open(gear.key)">
              <span class="plate__media" :class="{ 'plate__media--empty': !gear.thumb }">
                <img v-if="gear.thumb" :src="gear.thumb" alt="" loading="lazy" decoding="async" />
                <span v-else class="plate__pending mono-data">{{ t('loadout.placeholder') }}</span>
                <span v-if="photoCount(gear) > 1" class="plate__count mono-data" aria-hidden="true">{{ t('loadout.photosCount', { n: photoCount(gear) }) }}</span>
              </span>
              <span class="plate__body">
                <span class="plate__title">{{ title(gear) }}</span>
                <span v-if="designation(gear)" class="plate__meta mono-data">{{ designation(gear) }}</span>
                <span v-else-if="gear.year" class="plate__meta mono-data">{{ gear.year }}</span>
                <span v-if="caption(gear)" class="plate__caption">{{ caption(gear) }}</span>
              </span>
            </button>

            <ul v-if="gear.accessories.length" class="accessories" :aria-label="t('loadout.accessoriesOn', { gear: title(gear) })">
              <li class="accessories__label mono-data">{{ t('loadout.accessoriesOn', { gear: title(gear) }) }}</li>
              <li v-for="acc in gear.accessories" :key="acc.key">
                <button type="button" class="accessory" :aria-label="`${t('loadout.accessories')}: ${title(acc)}`" @click="open(acc.key)">
                  <span class="accessory__thumb" :class="{ 'accessory__thumb--empty': !acc.thumb }">
                    <img v-if="acc.thumb" :src="acc.thumb" alt="" loading="lazy" decoding="async" />
                  </span>
                  <span class="accessory__name">{{ title(acc) }}</span>
                </button>
              </li>
            </ul>
          </li>
        </ul>
      </li>
    </ol>

    <div v-if="loadout.unitKit.length" class="unit">
      <div class="zone__marker unit__marker">
        <WaypointDiamond :size="9" tone="gold" :filled="false" />
        <h3 class="zone__name">{{ t('loadout.unitKit') }}</h3>
        <p class="unit__note">{{ t('loadout.unitKitNote') }}</p>
      </div>

      <ul class="plates">
        <li v-for="item in loadout.unitKit" :key="item.key" class="gear">
          <button type="button" class="plate" :aria-label="plateLabel(item)" @click="open(item.key)">
            <span class="plate__media" :class="{ 'plate__media--empty': !item.thumb }">
              <img v-if="item.thumb" :src="item.thumb" alt="" loading="lazy" decoding="async" />
              <span v-else class="plate__pending mono-data">{{ t('loadout.placeholder') }}</span>
              <span v-if="photoCount(item) > 1" class="plate__count mono-data" aria-hidden="true">{{ t('loadout.photosCount', { n: photoCount(item) }) }}</span>
            </span>
            <span class="plate__body">
              <span class="plate__title">{{ title(item) }}</span>
              <span v-if="item.year" class="plate__meta mono-data">{{ item.year }}</span>
              <span v-if="caption(item)" class="plate__caption">{{ caption(item) }}</span>
            </span>
          </button>
        </li>
      </ul>
    </div>

    <LoadoutViewer v-model:activeKey="activeKey" :items="sequence" />
  </section>
</template>

<style scoped>
.loadout {
  margin-top: var(--space-7);
}

.loadout__head {
  margin-bottom: var(--space-5);
}

.loadout__lede {
  max-width: var(--measure);
  margin-top: var(--space-1);
  color: var(--ink-on-dark-muted);
}

.loadout__note {
  max-width: var(--measure);
  margin-top: var(--space-1);
  font-size: 0.85rem;
  color: var(--ink-on-dark-muted);
}

.loadout__summary {
  margin-top: var(--space-2);
  font-size: 0.74rem;
  color: var(--ink-gold-tint);
}

/* ---- Board: zone rail + plates ---- */

.board {
  list-style: none;
  margin: 0;
  padding: 0;
}

.zone {
  position: relative;
  display: grid;
  grid-template-columns: 9.5rem minmax(0, 1fr);
  column-gap: var(--space-4);
  padding-bottom: var(--space-5);
  animation: zone-in 0.7s var(--ease-out-expo) both;
  animation-delay: calc(var(--i) * 90ms);
}

/* The rail: a hairline that runs through every zone, head to feet. */
.zone::before {
  content: '';
  position: absolute;
  left: 4px;
  top: 0.55rem;
  bottom: -0.55rem;
  width: 1px;
  background: var(--grid-line-strong);
  transform-origin: top;
  animation: rail-draw 0.9s var(--ease-out-expo) both;
  animation-delay: calc(var(--i) * 90ms);
}

.zone:last-child::before {
  bottom: 0.55rem;
}

.zone__marker {
  display: grid;
  grid-template-columns: auto 1fr;
  grid-template-areas:
    'dot index'
    '. name';
  column-gap: var(--space-2);
  align-content: start;
  align-items: center;
}

.zone__marker :deep(.waypoint) {
  grid-area: dot;
}

.zone__index {
  grid-area: index;
  font-size: 0.7rem;
  color: var(--ink-gold-tint);
}

.zone__name {
  grid-area: name;
  font-size: 1.35rem;
  line-height: 1.15;
}

/* ---- Plates ---- */

.plates {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(22rem, 1fr));
  gap: var(--space-3);
  align-items: start;
}

.gear {
  display: flex;
  flex-direction: column;
  background: var(--ground-900);
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-md);
  overflow: hidden;
  transition: border-color 0.25s var(--ease-out-quint);
}

.gear:hover,
.gear:focus-within {
  border-color: var(--gold);
}

/* The unit (weapon) is the member's primary system: a larger photo and a gold edge set it apart. */
.gear--wide {
  border-color: var(--grid-line-strong);
}

.plate {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  width: 100%;
  padding: 0;
  border: 0;
  background: none;
  color: inherit;
  text-align: left;
  cursor: pointer;
}

.plate:focus-visible {
  outline-offset: -3px;
}

.plate__media {
  position: relative;
  display: block;
  flex: none;
  width: 9rem;
  aspect-ratio: 4 / 3;
  background: var(--ground-800);
  overflow: hidden;
}

.gear--wide .plate__media {
  width: 15rem;
}

.plate__media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s var(--ease-out-quint), filter 0.3s ease;
  filter: grayscale(0.15) contrast(1.04);
}

.plate:hover .plate__media img {
  transform: scale(1.04);
  filter: none;
}

.plate__media--empty {
  display: grid;
  place-items: center;
  border-right: 1px dashed var(--ground-line);
}

.plate__count {
  position: absolute;
  right: 0.4rem;
  bottom: 0.4rem;
  padding: 0.1rem 0.4rem;
  font-size: 0.64rem;
  letter-spacing: 0.04em;
  color: var(--ink-gold-tint);
  background: rgb(4 13 26 / 0.82);
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-sm);
}

.plate__pending {
  padding: 0 var(--space-1);
  text-align: center;
  font-size: 0.66rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-gold-tint);
}

.plate__body {
  display: flex;
  flex: 1;
  min-width: 0;
  flex-direction: column;
  justify-content: center;
  gap: 0.2rem;
  padding: var(--space-2) var(--space-3);
}

.plate__title {
  font-family: var(--font-display);
  font-size: 1.1rem;
  letter-spacing: 0.02em;
  line-height: 1.2;
}

.plate__meta {
  font-size: 0.68rem;
  color: var(--ink-gold-tint);
}

.plate__caption {
  margin-top: 0.15rem;
  font-size: 0.82rem;
  line-height: 1.4;
  color: var(--ink-on-dark-muted);
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ---- Accessories: a flush strip on the gear plate, not a card of its own ---- */

.accessories {
  list-style: none;
  margin: 0;
  padding: var(--space-1) var(--space-3);
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.4rem;
  border-top: 1px solid var(--ground-line);
  background: var(--ground-950);
}

.accessories__label {
  flex: 0 0 100%;
  font-size: 0.66rem;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--ink-gold-tint);
}

.accessory {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  max-width: 100%;
  padding: 0.2rem 0.6rem 0.2rem 0.2rem;
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-sm);
  background: var(--ground-900);
  color: var(--ink-on-dark-muted);
  text-align: left;
  cursor: pointer;
  transition: border-color 0.2s ease, color 0.2s ease;
}

.accessory:hover {
  border-color: var(--gold);
  color: var(--ink-on-dark);
}

.accessory__thumb {
  flex: none;
  width: 2rem;
  height: 2rem;
  border-radius: var(--radius-sm);
  background: var(--ground-800);
  overflow: hidden;
}

.accessory__thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.accessory__name {
  font-size: 0.78rem;
  line-height: 1.25;
}

/* ---- Unit kit ---- */

.unit {
  margin-top: var(--space-4);
  padding-top: var(--space-5);
  border-top: 1px dashed var(--ground-line);
  display: grid;
  grid-template-columns: 9.5rem minmax(0, 1fr);
  column-gap: var(--space-4);
}

.unit__marker {
  grid-template-areas:
    'dot name'
    '. note';
}

.unit__note {
  grid-area: note;
  margin-top: 0.3rem;
  font-size: 0.78rem;
  color: var(--ink-on-dark-muted);
}

/* ---- Motion: one authored moment, content is visible by default ---- */

@keyframes zone-in {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
}

@keyframes rail-draw {
  from {
    transform: scaleY(0);
  }
}

/* ---- Mobile ---- */

@media (max-width: 720px) {
  .zone,
  .unit {
    grid-template-columns: 1fr;
    row-gap: var(--space-2);
    padding-left: var(--space-3);
  }

  .zone::before {
    left: 4px;
  }

  .zone__marker {
    grid-template-columns: auto auto 1fr;
    grid-template-areas: 'dot index name';
    margin-left: calc(var(--space-3) * -1);
  }

  .zone__name {
    font-size: 1.2rem;
  }

  .unit__marker {
    grid-template-areas:
      'dot name'
      '. note';
    grid-template-columns: auto 1fr;
  }

  /* One gear per zone is the common case, so a single column of horizontal plates reads better than two half-empty columns. */
  .plates {
    grid-template-columns: minmax(0, 1fr);
    gap: var(--space-2);
  }

  .gear--wide {
    grid-column: auto;
  }

  .plate__media,
  .gear--wide .plate__media {
    width: 7.5rem;
  }

  .plate__title {
    font-size: 1rem;
  }

  .plate__body {
    padding: var(--space-1) var(--space-2);
  }

  .accessories {
    padding: var(--space-1) var(--space-2);
  }
}

@media (min-width: 721px) and (max-width: 980px) {
  .zone,
  .unit {
    grid-template-columns: 7.5rem minmax(0, 1fr);
  }
}
</style>
