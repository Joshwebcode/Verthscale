# Crypto Blue Glass — Design System

A fintech-grade design system for the digital-asset era. It pairs **Coinbase-inspired blue** with **Glassmorphism 2.0** — layered transparency, subtle blur, inner highlights, and refined shadows — to make complex financial information feel secure, premium, and effortlessly readable.

> **Sources.** This system was authored from a written brand brief (no codebase or Figma was attached). If you have the source product or Figma, share it and the components/UI kit can be reconciled against the real implementation.

---

## Content fundamentals

How BlueGlass writes:

- **Voice:** confident, plain, trustworthy. Short declaratives — "Buy & sell crypto", "Your portfolio", "Track every asset in one secure place." No hype, no exclamation points.
- **Person:** address the user as **you** ("You receive", "You bought"). Refer to the product by name, never "we" in UI copy.
- **Casing:** sentence case for headings, buttons, and labels ("Preview buy", "Confirm purchase"). UPPERCASE only for eyebrow/column labels at caption size with 0.06em tracking ("24H CHANGE", "TOTAL BALANCE").
- **Numbers & data:** always exact and mono. Prices carry currency symbols and thousands separators ($64,210.50); percentages carry a sign and two decimals (+2.41%, −1.08%). Use a true minus (−) for negatives in display copy.
- **Tone of motion:** calm and informative. Status copy is factual ("Pending", "Purchase complete"), never cute.
- **Emoji:** none. The brand uses currency glyphs (₿ Ξ ◎) inside coin icons and ▲/▼ arrows in change chips, but no emoji.
- **Vibe:** a modern digital bank — secure, fast, legible. Clarity beats decoration every time.

---

## Visual foundations

- **Color.** Coinbase Blue `#0052FF` is the single interactive accent — buttons, active nav, focus rings, links. **Never** use it for data visualization. Green `#05B169` = up/positive, red `#DF2935` = down/negative, amber `#F0AD4E` = pending — applied consistently across PnL. Text is near-black `#050F1A` on frosted surfaces.
- **Type.** DM Sans for everything structural (400 body, 500 labels/data, 700 headings; −0.02em display tracking). **JetBrains Mono with tabular numerals** for every price, amount, and figure so columns align. Never mix the two within one text block.
- **Backgrounds.** Soft frosted `#F4F7FB` with two faint radial gradients (a blue wash top-left, a whisper of green top-right), fixed attachment. No photography, no heavy texture.
- **Glass & blur.** Surfaces are translucent white (`rgba(255,255,255,0.72)`) with `backdrop-filter: blur(18px)`, a 1px `rgba(209,213,219,0.65)` border, and an inset top highlight (`inset 0 1px 0 rgba(255,255,255,0.55)`). Blur is used sparingly and consistently — 12px inputs, 18px cards, 24px nav. Never so much blur that text suffers.
- **Elevation.** Three soft levels (cards → popovers → modals), each adding an inset highlight. Prefer subtle depth over dramatic shadows; shadows never overpower content.
- **Corners.** 6px small controls · 10px buttons/inputs/search · 16px cards/panels/dropdowns · 20px modals/hero · 9999px avatars, dots, pills.
- **Borders.** Hairline glass borders (`rgba(209,213,219,0.65)`); interactive surfaces shift the border to blue `rgba(0,82,255,0.55)` on hover.
- **Hover.** Cards/asset rows lighten (`rgba(255,255,255,0.86)`), gain a blue border and Level 2 shadow. Buttons darken to `#003ECB` (primary) or brighten the glass (secondary). Ghost buttons get a faint blue wash.
- **Press.** Buttons scale to 0.97 — a quick tactile dip, ~90ms.
- **Motion.** Short and eased (120–160ms ease) for color/shadow/border; no bounces, no infinite decorative loops. Use skeleton shimmer for live-updating price data.
- **Layout.** 1200px max container, 24px side padding, 16px card-grid gap; 48px between sections, 24px between related groups. The top nav is sticky/fixed glass. Touch targets ≥44px.

---

## Iconography

- **Approach:** minimal, functional line icons drawn inline as SVG (search magnifier, checkmarks, chart arrows) at ~1.6px stroke. They are small and quiet — never the focus.
- **Asset tokens:** crypto assets render as circular `CoinIcon` badges — a brand-colored disc with the currency glyph (₿, Ξ, ◎, $, …) and an inset highlight. Known tickers carry their canonical color; unknown ones fall back to the first letter on Coinbase Blue.
- **No icon font** is bundled. For richer product UIs needing a broad icon set, substitute **Lucide** (CDN, 1.5–2px stroke — matches the brand weight) and flag the substitution. ▲/▼ arrows and currency glyphs are Unicode, not images.
- **Logo:** `assets/logo-wordmark.svg` (mark + "BlueGlass") and `assets/logo-mark.svg` (mark only) — a blue rounded square holding a white ring + bar, echoing the Coinbase coin mark.
- **No emoji**, ever.

---

## Index / manifest

**Root**
- `styles.css` — global entry (imports only). Consumers link this one file.
- `tokens/` — `colors.css`, `typography.css`, `spacing.css` (spacing + radius + elevation + blur), `fonts.css` (Google Fonts), `base.css` (element resets + `.cbg-glass` utility).
- `assets/` — `logo-wordmark.svg`, `logo-mark.svg`.
- `guidelines/` — foundation specimen cards (Colors, Type, Spacing groups).
- `SKILL.md` — Agent-Skill front matter for use in Claude Code.

**Components** (`window.CryptoBlueGlassDesignSystem_02fe9d`)
- `core/` — **Button** (primary/secondary/ghost), **Card** (glass, interactive), **Chip** (change/status pill)
- `forms/` — **Input** (glass, mono amount, error), **Checkbox**
- `data/` — **CoinIcon** (asset token), **AssetRow** (64px market row)
- `feedback/` — **Tooltip** (dark glass)
- `navigation/` — **SearchField**, **TopNav** (glass top bar)

**UI kits**
- `ui_kits/exchange/` — BlueGlass exchange: portfolio, asset detail + trade panel, confirm modal. Open `index.html`.

---

## Caveats

- **Fonts** load from Google Fonts (DM Sans, JetBrains Mono) via `@import`, not self-hosted `@font-face`. If you need offline/self-hosted webfont files, ask and they can be vendored in.
- **No source of truth** beyond the brief — visuals are an interpretation of the spec, not a recreation of an existing product.
