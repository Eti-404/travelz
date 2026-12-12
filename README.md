# TravelZ (`travelz.com.bd`)

Comprehensive WordPress site repository, custom plugin snapshots, live WPCode customizations, and technical audit for **https://travelz.com.bd** (tagline: *"Unlock the world"*).

> Note: `tech.travelzbd.com` is intentionally excluded from this repository scope.

## Current Status (2026-12-13)
- **Live URL:** https://travelz.com.bd (`HTTP 200`, ~353 KB homepage HTML)
- **CMS / Runtime:** WordPress `7.2`, PHP `8.3.37` (Hostinger)
- **Active Theme:** Astra `4.14.4` + Astra Pro `4.13.14` (with Elementor `4.4.3`)
- **Commerce & Payments:** WooCommerce `11.3.2` (`BDT`), SSLCommerz Payment Gateway `6.3.1`
- **Custom Plugins (3 active):**
  - `plugins/TravelZ--Maldives` (`v1.2.5`, Maldives Packages Booking — synced from `kamrulhasan2/TravelZ--Maldives`)
  - `plugins/travelz-holidays` (`v0.1.7`, TravelZ Holidays — synced from `kamrulhasan2/travelz-holidays` tag `v0.1.7`)
  - `plugins/travel-z-visa` (`v1.0.10` snapshot from `kamrulhasan2/travel-z-visa`; live site runs `v1.0.11`)
- **Custom Code:** 8 published WPCode snippets (`snippets/wpcode/`)
- **Management:** WPVibe plugin `1.25.2` connected (verified read access)

## Repository Contents
- `ANALYSIS.md` — Architecture, travel booking flows, plugin integration, and SEO/UX audit
- `STATUS.md` — Current production snapshot (2026-12-13)
- `docs/platform-and-plugins.md` — Environment, theme, and full 27-plugin inventory
- `docs/content-and-menus.md` — Custom post types, pages, menus, and WooCommerce data summary
- `docs/known-issues.md` — Draft pages, frontend typos, plugin overlap, and version drift notes
- `snippets/wpcode/` — All 8 live published WPCode customizations
- `plugins/` — Clean snapshots of the 3 bespoke TravelZ plugins (`TravelZ--Maldives`, `travelz-holidays`, `travel-z-visa`)
