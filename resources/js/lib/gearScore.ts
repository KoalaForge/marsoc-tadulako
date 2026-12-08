/**
 * Pure scoring for the Join page gear-readiness meter. No I/O, no DOM: the
 * configuration (weights, thresholds, plain factor) is injected so the unit
 * lead can change the rule in the admin panel without a deploy.
 */

export type GearState = 'empty' | 'plain' | 'match'

export interface ReadinessComponent {
  key: string
  weight: number
  /** Core slots gate Accepted and above. */
  core: boolean
}

export interface ReadinessTier {
  key: string
  /** Lowest exact score that reaches this tier. */
  min: number
  /** Membership rights this tier carries (opaque to the scorer). */
  rights: string
  /** Every core slot must be at least Plain. */
  requiresCore?: boolean
  /** This component must be set to Matches reference. */
  requiresMatch?: string
}

export interface ReadinessConfig {
  plainFactor: number
  components: ReadinessComponent[]
  tiers: ReadinessTier[]
}

export interface Blocked {
  /** The tier the score would have reached without the gate. */
  tier: string
  reason: 'core' | 'match'
  keys: string[]
}

export interface ScoreResult {
  /** Exact score, used for every comparison. */
  score: number
  /** Whole number shown to people, always rounded down. */
  displayScore: number
  tier: string
  rights: string
  missingCore: string[]
  blocked: Blocked | null
}

// Scores are sums of weight * factor; round off float noise before comparing
// so 70 is never "69.99999999999999".
const clean = (n: number): number => Math.round(n * 1e6) / 1e6

export function scoreReadiness(config: ReadinessConfig, states: Record<string, GearState>): ScoreResult {
  const stateOf = (key: string): GearState => states[key] ?? 'empty'

  const raw = config.components.reduce((sum, c) => {
    const s = stateOf(c.key)
    return sum + (s === 'match' ? c.weight : s === 'plain' ? c.weight * config.plainFactor : 0)
  }, 0)
  const score = clean(raw)

  const missingCore = config.components.filter((c) => c.core && stateOf(c.key) === 'empty').map((c) => c.key)

  const byMinDesc = [...config.tiers].sort((a, b) => b.min - a.min)
  let blocked: Blocked | null = null

  for (const tier of byMinDesc) {
    if (score < tier.min) continue

    if (tier.requiresCore && missingCore.length > 0) {
      blocked ??= { tier: tier.key, reason: 'core', keys: missingCore }
      continue
    }
    if (tier.requiresMatch && stateOf(tier.requiresMatch) !== 'match') {
      blocked ??= { tier: tier.key, reason: 'match', keys: [tier.requiresMatch] }
      continue
    }

    return {
      score,
      displayScore: Math.floor(score),
      tier: tier.key,
      rights: tier.rights,
      missingCore,
      blocked,
    }
  }

  // Config without a catch-all tier: report the lowest one.
  const floor = byMinDesc[byMinDesc.length - 1]
  return { score, displayScore: Math.floor(score), tier: floor?.key ?? '', rights: floor?.rights ?? '', missingCore, blocked }
}
