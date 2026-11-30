<script setup>
import { computed, ref, watch, nextTick } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import { useI18n } from 'vue-i18n'
import { withLocale } from '../lib/routes'
import { localized } from '../lib/localized'

/**
 * Detail viewer for one loadout item. Built on a native <dialog> so the
 * browser owns the focus trap, Esc, inert background and focus return to
 * the control that opened it. `items` is the flat head-to-feet sequence
 * (gear, then its accessories, ..., then unit kit); prev/next walk it.
 */
const props = defineProps({
  items: { type: Array, required: true },
  activeKey: { type: String, default: null },
})

const emit = defineEmits(['update:activeKey'])

const page = usePage()
const { t, locale } = useI18n()
const localePrefix = computed(() => page.props.locale)

const dialog = ref(null)
const closeButton = ref(null)

const index = computed(() => props.items.findIndex((i) => i.key === props.activeKey))

// An item can carry several uploaded photos; the viewer shows one at a time with a strip to pick.
const photoIndex = ref(0)
const item = computed(() => (index.value >= 0 ? props.items[index.value] : null))
const hasPrev = computed(() => index.value > 0)
const hasNext = computed(() => index.value >= 0 && index.value < props.items.length - 1)

const photos = computed(() => item.value?.photos ?? [])
const currentPhoto = computed(() => photos.value[photoIndex.value] ?? { image: item.value?.image, thumb: item.value?.thumb })

watch(() => props.activeKey, () => {
  photoIndex.value = 0
})

function goPhoto(step) {
  const next = photoIndex.value + step
  if (next >= 0 && next < photos.value.length) photoIndex.value = next
}

const title = computed(() => (item.value ? localized(item.value.title, locale.value) : ''))
const caption = computed(() => (item.value ? localized(item.value.caption, locale.value) : ''))

const designation = computed(() =>
  item.value?.weapon ? `${item.value.weapon.name} · ${t(`loadout.weaponCategories.${item.value.weapon.category}`)}` : '',
)

const context = computed(() => {
  if (!item.value) return ''
  if (item.value.parent) return t('loadout.viewer.accessoryOf', { gear: localized(item.value.parent.title, locale.value) })
  if (item.value.unit) return t('loadout.viewer.unitKit')
  return item.value.zone ? t(`loadout.zones.${item.value.zone}`) : ''
})

watch(
  () => props.activeKey,
  async (key) => {
    await nextTick()
    const el = dialog.value
    if (!el) return
    if (key && !el.open) {
      el.showModal()
      closeButton.value?.focus()
    } else if (!key && el.open) {
      el.close()
    }
  },
)

function go(step) {
  const next = props.items[index.value + step]
  if (next) emit('update:activeKey', next.key)
}

function close() {
  emit('update:activeKey', null)
}

// A native close (Esc) must clear the key too, or reopening the same item would not fire the watcher.
function onNativeClose() {
  if (props.activeKey) close()
}

function onKeydown(e) {
  if (e.key === 'ArrowLeft') {
    e.preventDefault()
    go(-1)
  } else if (e.key === 'ArrowRight') {
    e.preventDefault()
    go(1)
  } else if (e.key === 'ArrowUp' && photos.value.length > 1) {
    e.preventDefault()
    goPhoto(-1)
  } else if (e.key === 'ArrowDown' && photos.value.length > 1) {
    e.preventDefault()
    goPhoto(1)
  }
}

function onBackdrop(e) {
  if (e.target === dialog.value) close()
}

let touchX = null
function onTouchStart(e) {
  touchX = e.changedTouches[0].clientX
}
function onTouchEnd(e) {
  if (touchX === null) return
  const dx = e.changedTouches[0].clientX - touchX
  touchX = null
  if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1)
}
</script>

<template>
  <dialog
    ref="dialog"
    class="viewer"
    :aria-label="t('loadout.viewer.label')"
    @close="onNativeClose"
    @keydown="onKeydown"
    @click="onBackdrop"
  >
    <article v-if="item" class="viewer__panel">
      <header class="viewer__bar">
        <span class="viewer__counter mono-data">{{ t('loadout.viewer.counter', { n: index + 1, total: items.length }) }}</span>
        <span class="viewer__context mono-data">{{ context }}</span>
        <button ref="closeButton" type="button" class="viewer__close" @click="close">
          <span class="visually-hidden">{{ t('loadout.viewer.close') }}</span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path d="M5 5l14 14M19 5L5 19" />
          </svg>
        </button>
      </header>

      <div class="viewer__stage" @touchstart.passive="onTouchStart" @touchend.passive="onTouchEnd">
        <button type="button" class="viewer__nav viewer__nav--prev" :aria-disabled="!hasPrev" @click="go(-1)">
          <span class="visually-hidden">{{ t('loadout.viewer.prev') }}</span>
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path d="M15 5l-7 7 7 7" />
          </svg>
        </button>

        <figure class="viewer__figure">
          <img v-if="currentPhoto.image || currentPhoto.thumb" :key="`${item.key}-${photoIndex}`" :src="currentPhoto.image || currentPhoto.thumb" :alt="title" class="viewer__image" />
          <div v-else class="viewer__pending mono-data">{{ t('loadout.placeholder') }}</div>
        </figure>

        <button type="button" class="viewer__nav viewer__nav--next" :aria-disabled="!hasNext" @click="go(1)">
          <span class="visually-hidden">{{ t('loadout.viewer.next') }}</span>
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      <ul v-if="photos.length > 1" class="viewer__strip" :aria-label="t('loadout.viewer.photos')">
        <li v-for="(photo, i) in photos" :key="i">
          <button
            type="button"
            class="viewer__thumb"
            :class="{ 'viewer__thumb--active': i === photoIndex }"
            :aria-label="t('loadout.viewer.photo', { n: i + 1, total: photos.length })"
            :aria-current="i === photoIndex ? 'true' : undefined"
            @click="photoIndex = i"
          >
            <img :src="photo.thumb || photo.image" alt="" loading="lazy" decoding="async" />
          </button>
        </li>
        <li class="viewer__strip-count mono-data" aria-hidden="true">{{ photoIndex + 1 }} / {{ photos.length }}</li>
      </ul>

      <div class="viewer__info" aria-live="polite">
        <h2 class="viewer__title">{{ title }}</h2>
        <p v-if="designation" class="viewer__meta mono-data">{{ designation }}</p>
        <p v-if="item.year" class="viewer__meta mono-data">{{ item.year }}</p>
        <p v-if="caption" class="viewer__caption">{{ caption }}</p>
        <Link v-if="item.activity" :href="withLocale(localePrefix, `/activities/${item.activity.slug}`)" class="viewer__activity mono-data">
          {{ t('loadout.viewer.activity') }}: {{ localized(item.activity.title, locale) }} →
        </Link>
      </div>
    </article>
  </dialog>
</template>

<style scoped>
.viewer {
  width: min(64rem, calc(100vw - 2rem));
  max-height: calc(100dvh - 2rem);
  padding: 0;
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-md);
  background: var(--ground-900);
  color: var(--ink-on-dark);
  overflow: hidden;
}

.viewer::backdrop {
  background: rgb(4 13 26 / 0.86);
}

.viewer[open] {
  animation: viewer-in 0.35s var(--ease-out-expo);
}

.viewer__panel {
  display: flex;
  flex-direction: column;
  max-height: calc(100dvh - 2rem);
}

.viewer__bar {
  display: flex;
  align-items: center;
  gap: var(--space-3);
  padding: var(--space-2) var(--space-3);
  border-bottom: 1px solid var(--ground-line);
  font-size: 0.72rem;
}

.viewer__counter {
  color: var(--ink-gold-tint);
}

.viewer__context {
  color: var(--ink-on-dark-muted);
  text-transform: uppercase;
  letter-spacing: 0.06em;
  min-width: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.viewer__close {
  margin-left: auto;
  display: grid;
  place-items: center;
  width: 2.25rem;
  height: 2.25rem;
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-sm);
  background: none;
  color: inherit;
  cursor: pointer;
  transition: border-color 0.2s ease, color 0.2s ease;
}

.viewer__close:hover {
  border-color: var(--gold);
  color: var(--gold);
}

.viewer__stage {
  position: relative;
  flex: 1 1 auto;
  min-height: 0;
  display: grid;
  grid-template-columns: auto minmax(0, 1fr) auto;
  align-items: center;
  background: var(--ground-950);
}

.viewer__figure {
  margin: 0;
  display: grid;
  place-items: center;
  min-height: 12rem;
  max-height: 58dvh;
  padding: var(--space-2) 0;
}

.viewer__image {
  max-width: 100%;
  max-height: calc(58dvh - 2 * var(--space-2));
  object-fit: contain;
  animation: image-in 0.4s var(--ease-out-quint);
}

.viewer__pending {
  padding: var(--space-6);
  font-size: 0.74rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--ink-gold-tint);
}

.viewer__nav {
  display: grid;
  place-items: center;
  width: 3rem;
  height: 100%;
  min-height: 3rem;
  border: 0;
  background: none;
  color: var(--ink-on-dark);
  cursor: pointer;
  transition: color 0.2s ease, background-color 0.2s ease;
}

.viewer__nav:hover:not([aria-disabled='true']) {
  color: var(--gold);
  background: var(--ground-900);
}

.viewer__nav[aria-disabled='true'] {
  opacity: 0.25;
  cursor: default;
}

.viewer__strip {
  list-style: none;
  margin: 0;
  padding: var(--space-1) var(--space-3);
  display: flex;
  align-items: center;
  gap: 0.4rem;
  overflow-x: auto;
  border-top: 1px solid var(--ground-line);
  background: var(--ground-950);
}

.viewer__thumb {
  display: block;
  width: 3.5rem;
  height: 2.6rem;
  padding: 0;
  border: 1px solid var(--ground-line);
  border-radius: var(--radius-sm);
  background: var(--ground-800);
  overflow: hidden;
  cursor: pointer;
  opacity: 0.6;
  transition: opacity 0.2s ease, border-color 0.2s ease;
}

.viewer__thumb:hover {
  opacity: 1;
}

.viewer__thumb--active {
  opacity: 1;
  border-color: var(--gold);
}

.viewer__thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.viewer__strip-count {
  margin-left: auto;
  padding-left: var(--space-2);
  flex: none;
  font-size: 0.7rem;
  color: var(--ink-gold-tint);
}

.viewer__info {
  padding: var(--space-3) var(--space-4) var(--space-4);
  border-top: 1px solid var(--ground-line);
  overflow-y: auto;
}

.viewer__title {
  font-size: 1.6rem;
}

.viewer__meta {
  margin-top: 0.25rem;
  font-size: 0.74rem;
  color: var(--ink-gold-tint);
}

.viewer__caption {
  margin-top: var(--space-2);
  max-width: var(--measure);
  color: var(--ink-on-dark-muted);
}

.viewer__activity {
  display: inline-block;
  margin-top: var(--space-3);
  font-size: 0.78rem;
  color: var(--gold);
  text-decoration: none;
  border-bottom: 1px solid var(--ground-line);
}

.viewer__activity:hover {
  border-bottom-color: var(--gold);
}

@keyframes viewer-in {
  from {
    opacity: 0;
    transform: translateY(8px);
  }
}

@keyframes image-in {
  from {
    opacity: 0;
  }
}

@media (max-width: 720px) {
  .viewer {
    width: 100vw;
    max-width: 100vw;
    height: 100dvh;
    max-height: 100dvh;
    border: 0;
    border-radius: 0;
  }

  .viewer__panel {
    height: 100dvh;
    max-height: 100dvh;
  }

  .viewer__stage {
    grid-template-columns: minmax(0, 1fr);
  }

  /* Swipe is the mobile gesture; the arrow buttons stay reachable as overlays. */
  .viewer__nav {
    position: absolute;
    z-index: 1;
    top: 50%;
    height: 3rem;
    width: 2.75rem;
    transform: translateY(-50%);
    background: rgb(7 26 48 / 0.7);
  }

  .viewer__nav--prev {
    left: 0;
  }

  .viewer__nav--next {
    right: 0;
  }
}
</style>

<style>
/* Page behind an open modal viewer must not scroll. */
html:has(dialog.viewer[open]) {
  overflow: hidden;
}
</style>
