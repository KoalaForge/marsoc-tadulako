<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue'
import gsap from 'gsap'
import { useI18n } from 'vue-i18n'
import WaypointDiamond from './WaypointDiamond.vue'
import { localized } from '../lib/localized'
import { withLocale } from '../lib/routes'
import { scoreReadiness } from '../lib/gearScore'

// Gear-readiness meter. The rule (weights, tiers, plain factor) comes from the
// `join.readiness` and `join.readiness_tiers` page blocks; the maths lives in
// lib/gearScore. Nothing the visitor picks is stored or sent anywhere.
const props = defineProps({
  readiness: { type: Object, default: null },
  tiers: { type: Object, default: null },
})

const emit = defineEmits(['apply'])
const { t, locale } = useI18n()
const L = (field) => localized(field, locale.value) || ''

const components = computed(() => props.readiness?.items ?? [])
const tierItems = computed(() => props.tiers?.items ?? [])
const months = computed(() => props.readiness?.settings?.provisional_months ?? 6)

const config = computed(() => ({
  plainFactor: props.readiness?.settings?.plain_factor ?? 0.7,
  components: components.value.map((c) => ({ key: c.key, weight: Number(c.weight), core: !!c.core })),
  tiers: tierItems.value.map((x) => ({
    key: x.key,
    min: Number(x.min),
    rights: x.rights,
    requiresCore: !!x.requires_core,
    requiresMatch: x.requires_match || undefined,
  })),
}))

const core = computed(() => components.value.filter((c) => c.core))
const minor = computed(() => components.value.filter((c) => !c.core))
const bonusTotal = computed(() => minor.value.reduce((sum, c) => sum + Number(c.weight), 0))

const ORDER = ['empty', 'plain', 'match']
const states = reactive({})
const stateOf = (key) => states[key] ?? 'empty'
const cycle = (key) => {
  states[key] = ORDER[(ORDER.indexOf(stateOf(key)) + 1) % ORDER.length]
  announcement.value = t('join.readiness.announce', {
    name: nameOf(key),
    state: stateLabel(key),
    score: result.value.displayScore,
    tier: tierTitle(result.value.tier),
  })
}

const result = computed(() => scoreReadiness(config.value, states))

// Motion: the fill is a transform driven by GSAP; marks ignite when the score crosses them.
// Reduced motion gets the same state instantly, with no tween.
const fillEl = ref(null)
const markEls = ref({})
const announcement = ref('')
let reduced = false
let tween = null
const shown = { v: 0 }
const paint = () => {
  if (fillEl.value) fillEl.value.style.transform = `scaleY(${shown.v / 100})`
}

watch(
  () => result.value.displayScore,
  (to, from) => {
    tween?.kill()
    if (reduced) {
      shown.v = to
      paint()
    } else {
      tween = gsap.to(shown, { v: to, duration: 0.7, ease: 'expo.out', onUpdate: paint })
      for (const x of tierItems.value) {
        const m = Number(x.min)
        const el = markEls.value[x.key]
        if (m > 0 && el && from < m && to >= m) {
          gsap.fromTo(el, { scale: 1.9 }, { scale: 1, duration: 0.6, ease: 'expo.out', overwrite: true })
        }
      }
    }
  },
)

onMounted(() => {
  reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  paint()
})
onBeforeUnmount(() => tween?.kill())

const nameOf = (key) => components.value.find((c) => c.key === key)?.name ?? key
const tierOf = (key) => tierItems.value.find((x) => x.key === key)
const tierTitle = (key) => L(tierOf(key)?.title)
const tierBody = (key) => L(tierOf(key)?.body).replace('{months}', String(months.value))
const explanation = (c) => L(c[stateOf(c.key)])
const fmt = (n) => new Intl.NumberFormat(locale.value, { maximumFractionDigits: 1 }).format(n)
const pointsOf = (c) =>
  t('join.readiness.points', { plain: fmt(Number(c.weight) * config.value.plainFactor), match: fmt(Number(c.weight)) })
// Every zone points at the same reference page today; show each distinct link once.
const refLinks = computed(() => [...new Set(core.value.map((c) => c.link).filter(Boolean))])
const stateLabel = (key) => t(`join.readiness.state.${stateOf(key)}`)

// Once the visitor has touched anything, say which core slots still hold them back.
const missingText = computed(() =>
  result.value.score > 0 && result.value.missingCore.length > 0
    ? t('join.readiness.missingCore', { slots: result.value.missingCore.map(nameOf).join(', ') })
    : '',
)
const blockedMatchText = computed(() =>
  result.value.blocked?.reason === 'match'
    ? t('join.readiness.blockedMatch', { tier: tierTitle(result.value.blocked.tier), slot: nameOf(result.value.blocked.keys[0]) })
    : '',
)

const touched = computed(() => result.value.score > 0)

const ladder = computed(() => [...tierItems.value].sort((a, b) => Number(b.min) - Number(a.min)))
const valid = computed(() => core.value.length > 0 && tierItems.value.length > 0)
</script>

<template>
  <div v-if="valid" class="readiness">
    <p v-if="L(readiness.body)" class="readiness__lede">{{ L(readiness.body) }}</p>
    <p v-if="L(readiness.subheading)" class="readiness__hint mono-data">{{ L(readiness.subheading) }}</p>

    <p class="sr-only" role="status" aria-live="polite">{{ announcement }}</p>
    <div class="readiness__layout">
      <div class="readiness__zones">
        <h3 class="readiness__sub">{{ t('join.readiness.coreTitle') }}</h3>
        <ul class="zones">
          <li v-for="c in core" :key="c.key" class="zone" :data-state="stateOf(c.key)">
            <button
              type="button"
              class="zone__btn"
              :aria-label="t('join.readiness.zoneAria', { name: c.name, weight: c.weight, points: pointsOf(c), state: stateLabel(c.key) })"
              @click="cycle(c.key)"
            >
              <span class="zone__head">
                <span class="zone__name">{{ c.name }}</span>
                <span class="zone__weight mono-data">{{ t('join.readiness.weight', { weight: c.weight }) }}</span>
              </span>
              <span class="zone__points mono-data">{{ pointsOf(c) }}</span>
              <span class="zone__state mono-data">
                <span class="pips" aria-hidden="true">
                  <i v-for="n in 2" :key="n" class="pip" :class="{ 'pip--on': ORDER.indexOf(stateOf(c.key)) >= n }" />
                </span>
                {{ stateLabel(c.key) }}
              </span>
              <span class="zone__explain">{{ explanation(c) }}</span>
            </button>
          </li>
        </ul>
        <a v-for="link in refLinks" :key="link" class="zone__ref mono-data" :href="withLocale(locale, link)">
          {{ t('join.readiness.reference') }} →
        </a>
      </div>

      <div class="readiness__panel">
        <div class="meter">
          <div
            class="meter__track"
            role="meter"
            :aria-label="t('join.readiness.meterAria')"
            aria-valuemin="0"
            aria-valuemax="100"
            :aria-valuenow="result.displayScore"
            :aria-valuetext="`${result.displayScore}%, ${tierTitle(result.tier)}`"
          >
            <span ref="fillEl" class="meter__fill" />
            <span
              v-for="x in ladder.filter((x) => Number(x.min) > 0)"
              :key="x.key"
              class="meter__mark"
              :class="{ 'meter__mark--hit': result.score >= Number(x.min) }"
              :style="{ bottom: `${x.min}%` }"
            >
              <span :ref="(el) => (markEls[x.key] = el)" class="meter__diamond" />
              <span class="meter__mark-label mono-data">{{ x.min }}</span>
            </span>
          </div>
          <p class="meter__score">
            <span class="meter__label mono-data">{{ t('join.readiness.scoreLabel') }}</span>
            <span class="meter__value">{{ result.displayScore }}%</span>
          </p>
        </div>

        <div class="tier">
          <p class="tier__label mono-data">{{ t('join.readiness.tierNow') }}</p>
          <p class="tier__title">{{ tierTitle(result.tier) }}</p>
          <p class="tier__body">{{ tierBody(result.tier) }}</p>
          <p v-if="missingText" class="tier__note">{{ missingText }}</p>
          <p v-if="blockedMatchText" class="tier__note">{{ blockedMatchText }}</p>

          <template v-if="touched">
            <a v-if="result.rights === 'none'" class="btn btn--ghost tier__cta" :href="withLocale(locale, '/impression')">
              {{ t('join.form.tierReferences') }}
            </a>
            <button v-else type="button" class="btn btn--primary tier__cta" @click="emit('apply', result.tier)">
              {{ t('join.form.tierApply') }}
            </button>
          </template>
        </div>
      </div>
    </div>

    <h3 class="readiness__sub">{{ t('join.readiness.ladderTitle') }}</h3>
    <ol class="ladder">
      <li v-for="x in ladder" :key="x.key" class="ladder__item" :class="{ 'ladder__item--now': x.key === result.tier }">
        <WaypointDiamond :size="8" :tone="x.key === result.tier ? 'gold' : 'white'" />
        <span class="ladder__title">{{ L(x.title) }}</span>
        <span class="ladder__min mono-data">{{ t('join.readiness.fromScore', { min: x.min }) }}</span>
      </li>
    </ol>

    <template v-if="minor.length">
      <h3 class="readiness__sub">{{ t('join.readiness.bonusTitle') }}</h3>
      <p class="readiness__note">{{ t('join.readiness.bonusNote', { total: bonusTotal }) }}</p>
      <ul class="bonus">
        <li v-for="c in minor" :key="c.key" class="bonus__item">
          <span>{{ c.name }}</span>
          <span class="mono-data">+{{ c.weight }}%</span>
        </li>
      </ul>
    </template>
  </div>
</template>

<style scoped>
.readiness {
  display: flex;
  flex-direction: column;
  gap: var(--space-3);
}

.readiness__lede {
  color: var(--ink-on-dark-muted);
  max-width: var(--measure);
}

.readiness__hint {
  color: var(--ink-gold-tint);
  font-size: 0.78rem;
}

.readiness__sub {
  font-family: var(--font-display);
  font-size: 1.05rem;
  margin-top: var(--space-3);
}

.readiness__note {
  color: var(--ink-on-dark-muted);
  font-size: 0.88rem;
  max-width: var(--measure);
}

.readiness__layout {
  display: grid;
  grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
  gap: var(--space-4);
  align-items: start;
}

.zones {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: var(--space-2);
}

.zone__btn {
  width: 100%;
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
  text-align: left;
  font: inherit;
  color: var(--ink-on-dark);
  background: var(--ground-900);
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-sm);
  padding: 0.85rem 1rem;
  cursor: pointer;
  min-height: 56px;
  transition: border-color 0.2s var(--ease-out-quint), background-color 0.2s var(--ease-out-quint);
}

.zone__btn:hover {
  border-color: var(--ink-gold-tint);
}

.zone__btn:active {
  background: var(--ground-line);
}

.zone__btn:focus-visible {
  outline: 2px solid var(--gold);
  outline-offset: 2px;
}

.zone[data-state='plain'] .zone__btn {
  border-color: var(--ink-gold-tint);
}

.zone[data-state='match'] .zone__btn {
  border-color: var(--gold);
}

.zone__head {
  display: flex;
  justify-content: space-between;
  gap: var(--space-2);
}

.zone__name {
  font-family: var(--font-display);
  font-size: 1.05rem;
}

.zone__points {
  font-size: 0.72rem;
  color: var(--ink-on-dark-muted);
}

.zone__weight,
.zone__state {
  font-size: 0.75rem;
  color: var(--ink-gold-tint);
}

.zone__explain {
  font-size: 0.85rem;
  color: var(--ink-on-dark-muted);
}

.zone__ref {
  display: inline-block;
  margin-top: var(--space-2);
  font-size: 0.72rem;
  color: var(--ink-gold-tint);
}

.readiness__panel {
  display: flex;
  gap: var(--space-3);
  /* Follows the scroll through the zones and stops where the grid ends, at the tier ladder. */
  position: sticky;
  top: 88px;
}

.meter {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--space-2);
}

.meter__track {
  position: relative;
  width: 14px;
  height: 220px;
  background: var(--ground-900);
  border: 1px solid var(--ground-line);
}

.meter__fill {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 100%;
  background: var(--gold);
  transform: scaleY(0);
  transform-origin: bottom;
}

.meter__mark {
  position: absolute;
  left: -6px;
  right: -6px;
  height: 0;
  border-top: 1px solid var(--ground-line);
  transition: border-color 0.3s var(--ease-out-quint);
}

.meter__mark--hit {
  border-top-color: var(--gold);
}

.meter__diamond {
  position: absolute;
  left: 50%;
  top: -5px;
  width: 10px;
  height: 10px;
  margin-left: -5px;
  background: var(--ground-900);
  border: 1px solid var(--ink-gold-tint);
  transform: rotate(45deg);
  transition: background-color 0.3s var(--ease-out-quint), border-color 0.3s var(--ease-out-quint);
}

.meter__mark--hit .meter__diamond {
  background: var(--gold);
  border-color: var(--gold);
}

.meter__mark-label {
  position: absolute;
  left: calc(100% + 0.5rem);
  top: -0.6em;
  font-size: 0.68rem;
  color: var(--ink-gold-tint);
}

.meter__track {
  margin-inline: 1.5rem 2rem;
}

.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  margin: -1px;
  padding: 0;
  overflow: hidden;
  clip: rect(0 0 0 0);
  white-space: nowrap;
  border: 0;
}

.pips {
  display: inline-flex;
  gap: 4px;
  margin-right: 0.4rem;
  vertical-align: middle;
}

.pip {
  width: 7px;
  height: 7px;
  border: 1px solid var(--ink-gold-tint);
  transform: rotate(45deg);
  transition: background-color 0.2s var(--ease-out-quint);
}

.pip--on {
  background: var(--gold);
  border-color: var(--gold);
}

.meter__score {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.meter__label {
  font-size: 0.68rem;
  color: var(--ink-gold-tint);
}

.meter__value {
  font-family: var(--font-display);
  font-size: 1.6rem;
}

.tier__label {
  font-size: 0.72rem;
  color: var(--ink-gold-tint);
}

.tier__title {
  font-family: var(--font-display);
  font-size: 1.4rem;
}

.tier__body {
  font-size: 0.88rem;
  color: var(--ink-on-dark-muted);
}

.tier__cta {
  margin-top: var(--space-3);
}

.tier__note {
  margin-top: 0.5rem;
  font-size: 0.82rem;
  color: var(--gold);
}

.ladder,
.bonus {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
  max-width: var(--measure);
}

.ladder__item {
  display: flex;
  align-items: center;
  gap: var(--space-2);
  color: var(--ink-on-dark-muted);
}

.ladder__item--now {
  color: var(--ink-on-dark);
}

.ladder__title {
  flex: 1;
}

.ladder__min {
  font-size: 0.75rem;
}

.bonus__item {
  display: flex;
  justify-content: space-between;
  color: var(--ink-on-dark-muted);
  font-size: 0.88rem;
}

@media (max-width: 720px) {
  .readiness__layout {
    grid-template-columns: 1fr;
  }

  /* Meter stays in view while the zones scroll underneath. */
  .readiness__panel {
    order: -1;
    position: sticky;
    top: 64px;
    z-index: 2;
    padding: var(--space-2);
    background: var(--ground-900);
    border-bottom: 1px solid var(--ground-line);
  }

  .meter__track {
    height: 110px;
  }

  .meter__value {
    font-size: 1.3rem;
  }

  .tier__title {
    font-size: 1.15rem;
  }

  .tier__body {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .tier__cta {
    margin-top: var(--space-2);
    min-height: 48px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .zone__btn,
  .meter__mark,
  .meter__diamond,
  .pip {
    transition: none;
  }
}
</style>
