# Erdekatala — Design System (MASTER)

> Source of truth for the Erdekatala UI. Generated with the *ui-ux-pro-max* skill, then **curated to the project's flat direction**: **no gradients, no glassmorphism**, professional, data-rich, calm government admin.
> Applies to CodeIgniter 4 + AdminLTE 3 / Bootstrap 4 + Font Awesome + ZingChart.
> Page overrides live in `design-system/erdekatala/pages/<page>.md` and win over this file.

## 1. Principles
- **Flat & solid.** No gradients, no frosted glass, no decorative blur. Depth = 1px border + very soft shadow only.
- **Calm, dense, scannable.** Data-rich but not noisy; strong hierarchy: page head → KPIs → detail (tables/charts).
- **Semantic color only for meaning.** Status always carries an icon + text, never color alone.
- **Consistent components.** Reuse the tokens/components below; don't invent per-page one-offs.
- **Icons = Font Awesome (`fas`/`far`).** Never emoji as UI icons.

## 2. Color tokens (scoped on a page wrapper, e.g. `.ds-page`, `.pf-page`)
| Token | Light | Dark | Use |
|---|---|---|---|
| `--ux-ink`        | `#1e293b` | `#e8eef6` | Primary text |
| `--ux-muted`      | `#64748b` | `#94a3b8` | Secondary text / labels |
| `--ux-card`       | `#ffffff` | `#1f2a3a` | Card surface |
| `--ux-border`     | `#e2e8f0` | `#334155` | Borders / dividers |
| `--ux-soft`       | `#f1f5f9` | `#243040` | Track / subtle fill |
| `--ux-soft2`      | `#f8fafc` | `#1b2433` | Card header bg |
| `--ux-brand`      | `#1e293b` | `#0f1c30` | Hero / brand surface |

**Accent palette (solid, used for icons, series, left-borders):**
`blue #2563eb`, `green #16a34a`, `amber #f59e0b`, `teal #0d9488`, `violet #7c3aed`, `red #dc2626`, `cyan #0891b2`, `indigo #4f46e5`, `pink #db2777`, `lime #65a30d`.

**Status semantics:** success = `#16a34a` + `fa-check-circle`; warning = `#f59e0b` + `fa-exclamation-triangle`; danger = `#dc2626` + `fa-exclamation-circle`; info = `#2563eb` + `fa-info-circle`.

## 3. Typography
- Font: inherit AdminLTE (Source Sans Pro). Do not load new UI fonts.
- UI base 13–14px; line-height 1.45–1.5.
- Scale (px): 11 (micro label), 12, 13 (body-sm), 14 (body), 16 (subhead), 20 (card title), 24–28 (page/hero title).
- Section/meta labels: UPPERCASE, 11–12px, `letter-spacing:.03–.04em`, `--ux-muted`, weight 600.
- Hero/page title: weight 700, `--ux-ink` (or `#fff` on hero).

## 4. Spacing & radius
- 4/8 scale. Card padding 14–20px; grid gap 12–16px; section gap 16–20px.
- Radius: cards/panels 10–14px; chips/buttons/inputs 8px; progress track 6–10px; avatar block 12–14px.
- Borders 1px `--ux-border`. Shadow max: `0 2px 10px rgba(0,0,0,.05)`.

## 5. Components (CSS class conventions)
- **Hero** (`.pf-hero`): flat solid `--ux-brand`, white text, avatar = initials tile (square, `#334155`), meta chips with icons. No gradient.
- **KPI card** (`.pf-kpi`/`.ds-kpi`): card + 4px left accent border + colored icon tile (42px) + uppercase label + big value (1.4rem) + muted sub-line. Grid of 4 (2 on tablet/mobile).
- **Panel + tabs** (`.pf-panel`, `.pf-tabs`, `.pf-tab`): card container; tabs with active tab = accent text + card-bg + bottom border merge. Tabs are real `<button>` with click handlers.
- **Card** (`.pf-card`/`.ds-card`): head = `--ux-soft2` bg + 30–32px icon tile + bold title; body padded; foot right-aligned actions.
- **Progress / bullet**: track `--ux-soft` (8–10px) + fill accent (green normal, amber if not complete). Always show % + numbers + icon text.
- **Fact list**: rows with dashed separators, label (muted, icon) … value (bold).
- **Alert**: flat tinted background, 1px border, leading status icon + title + text + inline action button. No gradient.
- **Chart card** (`.ds-chartcard`): head bar (title + icon) + body; chart div with explicit pixel height; chart background **transparent** (theme-aware).

## 6. Charts (ZingChart)
- Palette (in order): `#2563eb, #16a34a, #f59e0b, #0d9488, #7c3aed, #dc2626, #0891b2, #4f46e5`.
- **Type by data:** ranking → `hbar`; part-of-whole (≤7 slices) → `pie`/`ring`; grouped compare → `bar`; distribution by age → `hbar` (pyramid, male negative/female positive); KPI-vs-target → progress/bullet (DOM, not a chart).
- **Theme-aware (required):** compute at render — `TEXT = dark ? '#e2e8f0' : '#334155'`, `GRID = dark ? 'rgba(148,163,184,.22)' : 'rgba(100,116,139,.16)'`, `BG = 'transparent'`. **Never** hardcode a dark chart background.
- Re-render on theme toggle (observe `body` class `dark-mode`).
- Legends + tooltips + value labels on; don't rely on color alone (label values).

## 7. Accessibility
- Text contrast ≥ 4.5:1 in both themes.
- Visible focus (AdminLTE default `:focus-visible`); keyboard-operable tabs/controls.
- Icons get `title`/`aria` when icon-only.
- Respect `prefers-reduced-motion` for any animation (chart animations are short/600ms).
- Responsive: 375 / 768 / 1024 / 1440. Grids collapse to single column.

## 8. Anti-patterns (do NOT)
- Gradients (`bg-gradient-*`, linear-gradient) on surfaces/icons.
- Glassmorphism / backdrop-blur cards.
- Emoji as icons.
- Color-only status.
- Fixed dark chart background (breaks light mode).
- Arbitrary font sizes; text < 12px for body content.

## 9. Pre-delivery checklist
- [ ] No gradients anywhere; flat/solid surfaces.
- [ ] Tokens from §2 used (no raw hex in components except accent palette).
- [ ] KPI/panel/card/progress/chart-card reused, not reinvented.
- [ ] Charts theme-aware; transparent bg; labelled values.
- [ ] Light + dark both checked; contrast ok.
- [ ] Responsive at 375/768/1024/1440; no horizontal scroll (tables in `.table-responsive`).
- [ ] Icons are Font Awesome; icon-only buttons labelled.
- [ ] Existing forms/actions/CSRF preserved when restyling.
