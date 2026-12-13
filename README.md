# TravelZ

Codebase backup, custom plugin snapshots, WPCode snippets, and site notes for [travelz.com.bd](https://travelz.com.bd). (`tech.travelzbd.com` is a separate subdomain and not part of this repo.)

The site runs on WordPress 7.2 (PHP 8.3.37) with Astra Pro, Elementor, WooCommerce (`BDT`), and SSLCommerz. Alongside WooCommerce, three custom plugins handle the main travel workflows:

- `plugins/TravelZ--Maldives/` (v1.2.5) - Maldives resort booking wizard (`mpk_hotel`), pricing, WooCommerce order sync, and concierge email alerts
- `plugins/travelz-holidays/` (v0.1.7) - Holiday packages (`tzh_package`), itineraries, variant pricing, and WhatsApp/WooCommerce booking
- `plugins/travel-z-visa/` (v1.0.10 snapshot; production runs v1.0.11) - Country visa requirements (`travelz_visa`), PDF flipbook viewer, fee tiers, and JSON-LD schema

## Other files here

- `snippets/wpcode/` - 8 published WPCode snippets (mobile language switcher, empty cart redirect, preloader, floating social icons, Tourfic text tweaks)
- `docs/platform-and-plugins.md` - active theme and all 27 installed plugins
- `docs/content-and-menus.md` - CPT counts, key pages, and menu structure
- `docs/known-issues.md` - typos, draft cleanup, and version notes
- `ANALYSIS.md` and `STATUS.md` - overview of the live setup

## Current state

The site is live (`HTTP 200`). All three custom travel plugins and SSLCommerz checkout are active. A few small things need cleanup: a typo on the homepage ("Our Partners & Affliation"), the `/ethopia-visa/` slug, a published `/footer-redesign-preview/` page, and bringing `travel-z-visa` v1.0.11 changes into Git.
