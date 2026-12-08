import { describe, expect, it } from 'vitest'
import { scoreReadiness, type ReadinessConfig, type GearState } from '../gearScore'

const config: ReadinessConfig = {
  plainFactor: 0.7,
  components: [
    { key: 'weapon', weight: 25, core: true },
    { key: 'uniform', weight: 20, core: true },
    { key: 'plate', weight: 20, core: true },
    { key: 'headgear', weight: 15, core: true },
    { key: 'pouches', weight: 10, core: false },
    { key: 'accessories', weight: 5, core: false },
    { key: 'footwear', weight: 3, core: false },
    { key: 'belt', weight: 2, core: false },
  ],
  tiers: [
    { key: 'fully_qualified', min: 85, rights: 'member', requiresCore: true, requiresMatch: 'weapon' },
    { key: 'accepted', min: 70, rights: 'member', requiresCore: true },
    { key: 'provisional', min: 50, rights: 'trial' },
    { key: 'not_eligible', min: 0, rights: 'none' },
  ],
}

const KEYS = config.components.map((c) => c.key)
const STATES: GearState[] = ['empty', 'plain', 'match']
const states = (over: Record<string, GearState>): Record<string, GearState> =>
  Object.fromEntries(KEYS.map((k) => [k, over[k] ?? 'empty']))

function* allCombinations(): Generator<Record<string, GearState>> {
  const total = STATES.length ** KEYS.length
  for (let n = 0; n < total; n++) {
    let rest = n
    const combo: Record<string, GearState> = {}
    for (const key of KEYS) {
      combo[key] = STATES[rest % STATES.length]
      rest = Math.floor(rest / STATES.length)
    }
    yield combo
  }
}

describe('worked examples from the spec', () => {
  it('four core Plain scores 56 and is Provisional', () => {
    const r = scoreReadiness(config, states({ weapon: 'plain', uniform: 'plain', plate: 'plain', headgear: 'plain' }))
    expect(r.score).toBe(56)
    expect(r.tier).toBe('provisional')
    expect(r.rights).toBe('trial')
  })

  it('four core Matches scores 80 and is Accepted', () => {
    const r = scoreReadiness(config, states({ weapon: 'match', uniform: 'match', plate: 'match', headgear: 'match' }))
    expect(r.score).toBe(80)
    expect(r.tier).toBe('accepted')
    expect(r.rights).toBe('member')
  })

  it('three Matches plus Plain headgear scores 75.5 and is Accepted', () => {
    const r = scoreReadiness(config, states({ weapon: 'match', uniform: 'match', plate: 'match', headgear: 'plain' }))
    expect(r.score).toBe(75.5)
    expect(r.tier).toBe('accepted')
  })

  it('three Matches plus Empty headgear scores 65 and is Provisional', () => {
    const r = scoreReadiness(config, states({ weapon: 'match', uniform: 'match', plate: 'match' }))
    expect(r.score).toBe(65)
    expect(r.tier).toBe('provisional')
    expect(r.missingCore).toEqual(['headgear'])
  })

  it('four core Matches plus Accessories scores 85 and is Fully Qualified', () => {
    const r = scoreReadiness(config, states({ weapon: 'match', uniform: 'match', plate: 'match', headgear: 'match', accessories: 'match' }))
    expect(r.score).toBe(85)
    expect(r.tier).toBe('fully_qualified')
  })

  it('shows 69 for an exact 69.5', () => {
    const r = scoreReadiness(config, states({ weapon: 'match', uniform: 'match', plate: 'plain', headgear: 'plain' }))
    expect(r.score).toBe(69.5)
    expect(r.displayScore).toBe(69)
    expect(r.tier).toBe('provisional')
  })

  it('caps at Provisional with no weapon even when everything else matches', () => {
    const r = scoreReadiness(config, states({ uniform: 'match', plate: 'match', headgear: 'match', pouches: 'match', accessories: 'match', footwear: 'match', belt: 'match' }))
    expect(r.score).toBe(75)
    expect(r.tier).toBe('provisional')
    expect(r.missingCore).toEqual(['weapon'])
    expect(r.blocked).toEqual({ tier: 'accepted', reason: 'core', keys: ['weapon'] })
  })

  it('stops Fully Qualified at Accepted when the weapon is only Plain', () => {
    const r = scoreReadiness(config, states({ weapon: 'plain', uniform: 'match', plate: 'match', headgear: 'match', pouches: 'match', accessories: 'match', footwear: 'match', belt: 'match' }))
    expect(r.score).toBe(92.5)
    expect(r.tier).toBe('accepted')
  })

  it('reports why Fully Qualified is blocked by a Plain weapon', () => {
    const r = scoreReadiness(config, states({ weapon: 'plain', uniform: 'match', plate: 'match', headgear: 'match', pouches: 'match', accessories: 'match', footwear: 'match', belt: 'match' }))
    expect(r.blocked).toEqual({ tier: 'fully_qualified', reason: 'match', keys: ['weapon'] })
  })

  it('is not eligible with nothing', () => {
    const r = scoreReadiness(config, states({}))
    expect(r.score).toBe(0)
    expect(r.tier).toBe('not_eligible')
    expect(r.rights).toBe('none')
    expect(r.missingCore).toEqual(['weapon', 'uniform', 'plate', 'headgear'])
  })
})

describe('properties over all 6,561 combinations', () => {
  it('holds on every combination', () => {
    let seen = 0
    for (const combo of allCombinations()) {
      seen++
      const r = scoreReadiness(config, combo)
      const emptyCore = ['weapon', 'uniform', 'plate', 'headgear'].some((k) => combo[k] === 'empty')

      // never claims more than the exact score
      expect(r.displayScore).toBeLessThanOrEqual(r.score)
      expect(r.score - r.displayScore).toBeLessThan(1)
      expect(Number.isInteger(r.displayScore)).toBe(true)

      // thresholds on the exact score
      if (r.tier === 'fully_qualified') expect(r.score).toBeGreaterThanOrEqual(85)
      if (r.tier === 'accepted') expect(r.score).toBeGreaterThanOrEqual(70)
      if (r.tier === 'provisional') expect(r.score).toBeGreaterThanOrEqual(50)
      if (r.tier === 'not_eligible') expect(r.score).toBeLessThan(50)

      // gates
      if (r.tier === 'accepted' || r.tier === 'fully_qualified') expect(emptyCore).toBe(false)
      if (r.tier === 'fully_qualified') expect(combo.weapon).toBe('match')

      // without a gate the tier is the highest one the score allows
      if (!emptyCore && r.score >= 70 && combo.weapon !== 'match') expect(r.tier).toBe('accepted')
      if (!emptyCore && r.score >= 85 && combo.weapon === 'match') expect(r.tier).toBe('fully_qualified')

      // member rights only at Accepted and above
      expect(r.rights === 'member').toBe(r.tier === 'accepted' || r.tier === 'fully_qualified')
    }
    expect(seen).toBe(6561)
  })
})

describe('configuration drives the result', () => {
  it('uses the injected plain factor', () => {
    const all = states({ weapon: 'plain', uniform: 'plain', plate: 'plain', headgear: 'plain' })
    expect(scoreReadiness({ ...config, plainFactor: 0.5 }, all).score).toBe(40)
    expect(scoreReadiness({ ...config, plainFactor: 0.9 }, all).score).toBe(72)
  })

  it('uses injected thresholds', () => {
    const tiers = config.tiers.map((t) => (t.key === 'accepted' ? { ...t, min: 90 } : t))
    const r = scoreReadiness({ ...config, tiers }, states({ weapon: 'match', uniform: 'match', plate: 'match', headgear: 'match' }))
    expect(r.tier).toBe('provisional')
  })

  it('uses injected weights', () => {
    const components = config.components.map((c) => (c.key === 'weapon' ? { ...c, weight: 30 } : c.key === 'headgear' ? { ...c, weight: 10 } : c))
    const r = scoreReadiness({ ...config, components }, states({ weapon: 'match' }))
    expect(r.score).toBe(30)
  })

  it('treats an unknown state key as empty', () => {
    const r = scoreReadiness(config, {})
    expect(r.score).toBe(0)
  })
})
