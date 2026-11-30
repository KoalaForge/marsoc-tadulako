---
version: 1
slug: "resources-js-pages-personnel-show-vue"
primary_target: "resources/js/pages/Personnel/Show.vue"
related_targets: ["resources/js/components/LoadoutBoard.vue"]
---

# Surface brief: Personnel profile, Loadout

Mode: Read, with Experience traits. Extension of the personnel profile page inside the established MARSOC Tadulako world (navy/gold night field, Staatliches / Archivo / Martian Mono, waypoint diamond). No concept roll was run: this is a local extension, the world is inherited.

Audience: prospective members and milsim community judging how thorough a member's impression is and using the kit as a reference. Task: read the whole kit head to feet at a glance; open detail only on demand. Build path: code-led (no image generation available).

Unresolved: whether to reuse MediaSlider as the viewer. Decided: it cannot (single-item zoom slider), so a small LoadoutViewer is built in the viewer ticket.

## Direction contract

THESIS: The loadout reads as an equipment inspection laid out top to bottom along the body, not a photo gallery. Refuses the same-size card grid with a filter bar.

OWN-WORLD: Existing tokens only. Ground --ground-900/800 with --ground-line hairlines, gold (--gold, --ink-gold-tint) for markers and data, Staatliches for zone and item names, Martian Mono for zone index, counts and designations, Archivo for captions. A vertical hairline rail with gold waypoint diamonds at each zone; 2px radius plates; no glow, no gradients, no new colour.

STORY: The visitor sees how complete the impression is (counts, zones filled), spots the weapon and the helmet system immediately, sees accessories hang off the gear they belong to, and trusts it because each item is documented (photo, title, designation).

FIRST VIEWPORT: Section heading "Loadout" with a one-line mono summary of counts. Below it a left rail (narrow) carrying numbered zone markers head to feet joined by a hairline; to the right of each marker, that zone's gear plates (large thumbnail on top, title and designation under it). A weapon plate spans two columns. Under each gear plate a flush strip of small accessory thumbnails with a +N count. Unit kit is a separate block below the rail, no body numbering.

FORM: Vertical zone rail plus plate grid (inspection board). Order: the weapon (primary system, in airsoft the "unit") leads, then body zones head to feet, then unit kit. Interactive viewer arrives in the next ticket; plates are buttons from the start. Seed key: none (extension, no roll).

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
