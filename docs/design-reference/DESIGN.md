---
name: Arcane Academy Portal
colors:
  surface: '#f9f9ff'
  surface-dim: '#c6dbff'
  surface-bright: '#f9f9ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f0f3ff'
  surface-container: '#e6eeff'
  surface-container-high: '#dde9ff'
  surface-container-highest: '#d4e3ff'
  on-surface: '#001c3a'
  on-surface-variant: '#43474f'
  inverse-surface: '#183151'
  inverse-on-surface: '#ebf1ff'
  outline: '#737780'
  outline-variant: '#c3c6d0'
  surface-tint: '#3b608e'
  primary: '#033460'
  on-primary: '#ffffff'
  primary-container: '#244b78'
  on-primary-container: '#97bbef'
  inverse-primary: '#a5c9fd'
  secondary: '#23638e'
  on-secondary: '#ffffff'
  secondary-container: '#97cfff'
  on-secondary-container: '#125983'
  tertiary: '#472e00'
  on-tertiary: '#ffffff'
  tertiary-container: '#644300'
  on-tertiary-container: '#e0b167'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#d3e3ff'
  primary-fixed-dim: '#a5c9fd'
  on-primary-fixed: '#001c39'
  on-primary-fixed-variant: '#204875'
  secondary-fixed: '#cbe6ff'
  secondary-fixed-dim: '#93ccfc'
  on-secondary-fixed: '#001e31'
  on-secondary-fixed-variant: '#004b72'
  tertiary-fixed: '#ffddae'
  tertiary-fixed-dim: '#efbf73'
  on-tertiary-fixed: '#281800'
  on-tertiary-fixed-variant: '#604100'
  background: '#f9f9ff'
  on-background: '#001c3a'
  surface-variant: '#d4e3ff'
typography:
  headline-xl:
    fontFamily: Playfair Display
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.015em
  headline-xl-mobile:
    fontFamily: Playfair Display
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg:
    fontFamily: Playfair Display
    fontSize: 36px
    fontWeight: '600'
    lineHeight: 44px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Playfair Display
    fontSize: 26px
    fontWeight: '600'
    lineHeight: 34px
    letterSpacing: 0em
  headline-md:
    fontFamily: Playfair Display
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
    letterSpacing: 0em
  headline-sm:
    fontFamily: Playfair Display
    fontSize: 20px
    fontWeight: '500'
    lineHeight: 28px
    letterSpacing: 0.01em
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Inter
    fontSize: 15px
    fontWeight: '400'
    lineHeight: 24px
  body-sm:
    fontFamily: Inter
    fontSize: 13px
    fontWeight: '400'
    lineHeight: 20px
  label-lg:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.04em
  label-md:
    fontFamily: Inter
    fontSize: 12px
    fontWeight: '600'
    lineHeight: 16px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Inter
    fontSize: 10px
    fontWeight: '700'
    lineHeight: 14px
    letterSpacing: 0.08em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  gutter: 1.5rem
  gutter-mobile: 0.75rem
  margin: 2rem
  margin-mobile: 1rem
  space-xs: 0.25rem
  space-sm: 0.5rem
  space-md: 1rem
  space-lg: 1.5rem
  space-xl: 2.5rem
---

## Brand & Style

This design system channels the refined, grand aesthetic of an elite continental magic academy. Drawing inspiration from modern high-production Asian RPG interfaces and tactical fantasy epics, the interface evokes scholarship, aristocratic elegance, and tactical discipline. The atmosphere balances the archival prestige of an ancient collegiate library with the vibrant, luminous clarity of contemporary fantasy game HUDs.

The target audience comprises dedicated theorycrafters, narrative enthusiasts, and casual adventurers seeking progression pathways, equipment archives, character progression formulas, and semester curricula. The visual tone is scholarly, luminous, polished, and structured. 

The aesthetic is **Neo-Classical High Fantasy Glass & Parchment**: soft, pristine warm surfaces layered over astronomical navy backdrops, framed by hairline metallic filigree, crystalline astral highlights, and heraldic seals. It avoids muddy medieval grit in favor of high-contrast readability, polished gold trims, and refined prismatic accents that reflect elemental mastery and tier progression.

## Colors

The palette establishes an intellectual, luminous academic register:
- **Primary (`#244B78` - Archival Navy):** The structural anchor, representing academy authority, evening skies, and formal uniform cloth. Applied to primary CTAs, master navigation ribbons, active indicators, and high-hierarchy iconography.
- **Secondary (`#80B9E8` - Celestial Azure):** Represents mana resonance and tactical insight. Applied to secondary controls, subtle glow tints, link accents, and mana cost indicators.
- **Tertiary (`#E8B86D` - Gilding Gold):** Embodies honor, stellar prestige, and valedictorian rank. Applied to golden borders, SSR rarity markers, mastery stars, and high-value milestones.
- **Neutral (`#233B5B` - Ink Slate):** Provides deep, high-legibility contrast for long-form reading, documentation tables, and fine stat details without the visual harshness of pure black.

### Canvas & Surface Tokens
- **Canvas / Background:** `#F8F3EA` (Aged Vellum / Warm Cream)
- **Panel / Surface Raised:** `#FFFDF8` (Ivory White parchment)
- **Panel Inset / Sub-surface:** `#F0E8D8` (Desk Oak tint)
- **Overlay Frosting:** `rgba(255, 253, 248, 0.78)` with `backdrop-filter: blur(12px)`

### System & Gamified Semantic Tokens
- **Rarity SSR (5★):** `#F3A93B` to `#FFD276` (Auric Radiant) with rim light `rgba(243, 169, 59, 0.4)`
- **Rarity SR (4★):** `#9D68E2` (Mystic Amethyst) with rim light `rgba(157, 104, 226, 0.35)`
- **Rarity R (3★):** `#4292DE` (Lapis Sapphire) with rim light `rgba(66, 146, 222, 0.3)`
- **Ignis / Pyro:** `#D9483B`
- **Aqua / Hydro:** `#2B8ED2`
- **Aero / Anemo:** `#32A888`
- **Fulgar / Electro:** `#8552D8`
- **Terra / Geo:** `#BFA054`
- **Solar / Lumina:** `#DF9D1C`
- **Lunar / Umbra:** `#4A3F6D`

## Typography

The typographical pairing strikes an equilibrium between high-society scholastic prestige and utilitarian game data readability:
- **Playfair Display (Display/Headlines):** Imparts the gravitas of monumental inscriptions, diplomas, and archaic grimoires. Its sharp bracketed serifs and high stroke contrast invoke an academy crest or chapter title.
- **Inter (Body/Data/Labels):** Provides neutral, hyper-legible rendering for dense stat tables, scaling multipliers, bilingual glossaries, skill cooldowns, and tutorial prose.

### Bilingual Handling (Indonesian / English)
When displaying dual-language nomenclature (e.g., character epithets, element ranks, or syllabus chapters), primary terms are set in `headline-md` or `label-lg`, with the secondary translated subtitle set directly beneath in `label-sm` using `tertiary_color_hex` or a 70% opacity `neutral_color_hex` in uppercase tracking (`letter-spacing: 0.08em`).

## Layout & Spacing

The layout philosophy uses a structured 12-column responsive fluid grid bounded by a max-width container of `1440px` on desktop, keeping dense database tables comfortably framed against the warm canvas.

- **Desktop (≥ 1024px):** 12-column grid, `gutter: 1.5rem`, `margin: 2rem`. Sidebar curricula and filter drawers sit in a 3-column span; content databases and skill grids occupy the remaining 9 columns.
- **Tablet (768px – 1023px):** 8-column grid, `gutter: 1rem`, `margin: 1.5rem`. Filters collapse into a slide-over canvas drawer; grids flow to 2-3 items per row.
- **Mobile (< 768px):** 4-column fluid layout, `gutter-mobile: 0.75rem`, `margin-mobile: 1rem`. Hero elements, stat banners, and skill trees stack into single vertical paths with horizontal swipe carousels for artifact/gear listings.

Padding rhythm strictly respects the 4px/8px modular base scale to ensure pixel-perfect stat badges and icon containment.

## Elevation & Depth

Visual hierarchy uses **Luminous Tonal Layering** combined with soft parchment ambient shadows and gilded filigree borders rather than heavy drop shadows:

- **Flat / Ground Level (Parchment Base):** The natural `#F8F3EA` background. Un-elevated, grounding the reading surface.
- **Elevation 1 (Card & Module Shells):** `#FFFDF8` with an inset micro-highlight (`inset 0 1px 0 rgba(255, 255, 255, 0.9)`), an outer hairline border of `1px solid rgba(232, 184, 109, 0.35)` (Soft Gold rim), and an ambient drop shadow: `0 4px 20px -2px rgba(35, 59, 91, 0.06)`.
- **Elevation 2 (Floating Inspect Panels, Dropdowns & Modals):** Translucent frosted glass effect using `rgba(255, 253, 248, 0.88)` and `backdrop-filter: blur(16px)`, bound by a dual rim (`1px solid #E8B86D` outside, `inset 0 0 12px rgba(128, 185, 232, 0.15)` inside). Cast shadow: `0 12px 36px -4px rgba(36, 75, 120, 0.16)`.
- **Elevation 3 (SSR Rarity & Magical Active Glow):** Enhanced glowing aura for top-tier relics and active selection states: `box-shadow: 0 0 20px 2px rgba(232, 184, 109, 0.4), 0 8px 24px rgba(36, 75, 120, 0.12)`.

## Shapes

The design system adopts a **Rounded (`2`)** organic geometry, utilizing `0.5rem` (`8px`) as the base standard radius, with large panel cards scaling up to `rounded-lg` (`1rem` / `16px`) and major module banners reaching `rounded-xl` (`1.5rem` / `24px`).

To balance modern app ergonomics with an academic fantasy motif:
- Standard interactive elements (inputs, standard buttons, tabs) use `8px` (`0.5rem`).
- Character cards, guide book panels, and modal containers use `16px` (`1rem`).
- Avatars, crest badges, and element affinity icons use smooth circular geometries (`rounded-full`) or diamond-cornered clipping for special mastery marks.
- Outer gold rims hug the organic curvature smoothly without sharp corners or harsh brutalist terminations.

## Components

### Buttons & Interactive CTAs
- **Primary Action (Matriculation / Cast):** Deep Navy background (`#244B78`), text Ivory White (`#FFFDF8`), styled with a subtle `1px` inner border of `#80B9E8` at 40% opacity. On hover, background shifts towards `#1C3B5E` with an outer soft gold pulse (`box-shadow: 0 0 14px rgba(232, 184, 109, 0.5)`).
- **Secondary Action (Archive / View Stats):** Ivory White parchment background (`#FFFDF8`), `1px` border of `#E8B86D`, text `#244B78`. On hover, fills with a tint of secondary azure (`rgba(128, 185, 232, 0.15)`).
- **Ghost / Tertiary:** Pure transparent background with `label-md` text in `#244B78`, accompanied by an ornamental arrow glyph (`→` or academic diamond `◈`).

### Badges & Elemental Chips
- **Rarity Badges:** Capsule pill containers (`rounded-full`) with a metallic gradient border matching the tier (Gold for 5★, Amethyst for 4★, Sapphire for 3★). Inner content displays star count alongside tier letters in uppercase `label-sm`.
- **Elemental Affinities:** Compact rounded tags (`padding: 4px 10px`) utilizing the element's dedicated accent color background at 12% opacity, a matching solid `1px` border, and text in the deep element shade. Accompany with an elemental icon left-aligned.

### Cards & Character Dossiers
- Formed with Ivory White (`#FFFDF8`), framed by an outer hairline border in gold (`rgba(232, 184, 109, 0.4)`).
- **Header:** Features a bilingual title lockup (`Playfair Display` for Indonesian/English primary title; small `Inter` tracking subtitle).
- **Corner Embellishment:** Subtle corner bracket flourishes in soft gold denote SSR cards, echoing a magical spellbook or academy transcript.

### Input Fields & Search Bars
- Background set to Canvas-raised tint (`rgba(240, 232, 216, 0.5)`), bordered with `1px solid rgba(35, 59, 91, 0.2)`.
- Active focus state: Surface transitions to `#FFFDF8`, with border color transitioning to `#80B9E8` and an ambient glow of `0 0 0 3px rgba(128, 185, 232, 0.25)`.
- Placeholder text in `#233B5B` at 50% opacity.

### Selection Controls (Checkboxes & Radios)
- Custom square (`rounded: 4px`) or circular controls with an antique brass/gold border (`#E8B86D`). When checked, fills with `#244B78` housing an ivory runic checkmark or astral dot.

### Specialized Academic Modules
- **Curriculum / Semester Progress Bar:** A slender gauge track in `#F0E8D8` with a glowing `#244B78` to `#80B9E8` gradient fill, tipped with a rotating golden diamond node representing current milestone progress.
- **Artifact & Stat Grids:** Two-column key-value pairs separated by hairline dotted guides (`rgba(35, 59, 91, 0.15)`), values emphasized in bold sans-serif with gold crit-rate/stat highlights.