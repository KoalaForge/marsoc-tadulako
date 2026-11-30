# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Prospective members and fellow milsim/reenactment community members. They arrive to judge the credibility of a member's impression and to use the kit as a reference, and some are weighing whether to join the unit.

## Product Purpose

Public site of MARSOC Tadulako (Laravel + Inertia/Vue, MongoDB, Filament admin). It presents the unit's roster, field activities, publications, a media archive and a historical-impression reference. Success: a visitor trusts the unit's documentation and can see exactly what each member fields.

## Positioning

A reference-based impression archive: each piece of gear is documented as a reference (photo, caption, year, linked activity), not just posted in a gallery.

## Operating Context

Content is entered by admins in Filament. Personnel are keyed by `callsign`; activities link to members via `related_member_callsigns`; media items live in the Media Archive (`MediaItem`, category `equipment-photography`, optional `weapon_id` to `WeaponVariant`). Everything is bilingual (id/en).

## Capabilities and Constraints

- Loadout feature on `Personnel/Show`: gear, accessories, unit kit, shown head-to-toe by body zone; accessories attach to one parent gear (one level).
- Schema additions agreed: `MediaItem.related_member_callsigns`, `loadout_group` (gear/accessories/unit-kit), `body_zone` (head, face-eyes, torso, carry-rig, hands, legs, feet, weapon), `parent_key`.
- Admin needs helper text defining Gear, Accessories and Unit kit, in id/en.
- Only published items appear; empty sections hidden; synthetic/placeholder items render like the archive and are purgeable.
- Overview shows all references first; a viewer opens only on click.

## Brand Commitments

Existing identity is binding: navy/gold/red brand hues, night-field ground scale, Staatliches display, Archivo body, Martian Mono for data, WaypointDiamond motif, dossier/inspection register.

## Evidence on Hand

Real gear photos already exist in the media archive; other items are placeholder/synthetic. Do not invent specifications, brands or models beyond what admins enter.

## Product Principles

- Reference over decoration: every item reads as documentation.
- Show everything first, detail on demand.
- Only admin-entered facts; no fabricated specs.
- Bilingual by default.

## Accessibility & Inclusion

Keyboard operable viewer (Esc, arrows, focus trap), `prefers-reduced-motion` respected, mobile-first layout.
