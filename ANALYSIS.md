# Site Analysis - TravelZ (`travelz.com.bd`)

Checked `https://travelz.com.bd` on Dec 13, 2026.

## Stack and custom features

TravelZ runs on WordPress 7.2 (PHP 8.3.37), Astra Pro 4.13.14, Elementor 4.4.3, WooCommerce 11.3.2 (`BDT`), and SSLCommerz 6.3.1.

Most of the travel business logic lives in three custom plugins (`plugins/`):
1. `TravelZ--Maldives` (v1.2.5): multi-step Maldives resort booking wizard (`mpk_hotel`, 6 properties), dynamic pricing, WooCommerce order sync, and email alerts.
2. `travelz-holidays` (v0.1.7): holiday package catalog (`tzh_package`, 15 packages), itineraries, pricing variants, WhatsApp booking, and WooCommerce integration.
3. `travel-z-visa` (v1.0.11 live / v1.0.10 snapshot): visa guides (`travelz_visa`, 14 countries), 3D PDF flipbook viewer, document checklists by profession, fee tiers, and JSON-LD schema.

Eight WPCode snippets (`snippets/wpcode/`) handle smaller tweaks: mobile GTranslate switcher (`215564`), empty-cart home redirect (`215414`), page transition preloader (`215104`), floating social icons (`4418`), zoom disable (`4426`), and Tourfic label/link overrides (`4361`, `4403`, `4509`).

## Follow-up items

- Pull the live `travel-z-visa` v1.0.11 files into Git so the snapshot matches production.
- Fix the "Our Partners & Affliation" heading typo and `/ethopia-visa/` slug, and unpublish `/footer-redesign-preview/`.
- Clean up unused Tourfic (`tf_*`) pages and draft posts if they are no longer needed.
