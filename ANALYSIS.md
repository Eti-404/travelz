# Comprehensive Site Analysis — TravelZ (`travelz.com.bd`)

**Target:** https://travelz.com.bd  
**Analyzed:** 2026-12-13

## 1. Architecture Overview
TravelZ is a full-service Bangladeshi travel agency platform built on **WordPress `7.2`**, **Astra Pro `4.13.14`**, **Elementor `4.4.3`**, **WooCommerce `11.3.2` (`BDT`)**, and **SSLCommerz `6.3.1`**.

Core travel vertical functionality is powered by **three bespoke plugins** co-developed for TravelZ and vendored in `plugins/`:
1. **`TravelZ--Maldives` (`v1.2.5`):** Multi-step Maldives resort booking wizard (`mpk_hotel` CPT, `6` hotels), dynamic pricing, WooCommerce order creation & status sync, and concierge email alerts.
2. **`travelz-holidays` (`v0.1.7`):** Holiday package & destination catalog (`tzh_package` CPT, `15` packages), itineraries, variant pricing, WhatsApp booking integration, and WooCommerce integration.
3. **`travel-z-visa` (`v1.0.11` live / `v1.0.10` repo):** Country visa assistance catalog (`travelz_visa` CPT, `14` visa guides), interactive 3D PDF flipbook viewer, profession-based document checklists, multi-tier fee repeater, and JSON-LD SEO schema.

## 2. Live Frontend Structure (`/` Homepage)
- **Title:** `Home - TravelZ`
- **Meta Description:** `Flights • Hotels • Holiday Packages • Visa Assistance`
- **H1:** `Travel Z – Unlock the World with Us 🌍`
- **Sections (H2s):** `Travel Specials`, `Maldives Packages`, `Women’s Journey by Travel Z`, `Discover the Beauty of Bangladesh`, `Empowering Journeys, Creating Unforgettable Experiences`, `Why Choose Travelz`, `Special Ongoing Offers`, `What Our Clients Say`, `Fly with the World’s Leading Airlines`, `EMI Partners`, `We Accept`, `Our Partners & Affliation`.

## 3. WPCode Customizations (`snippets/wpcode/`)
8 published snippets customize mobile language switching (`215564`), empty cart return-to-home (`215414`), global page transition preloader (`215104`), Tourfic link text/code tweaks (`4403`, `4509`, `4361`), floating social icons (`4418`), and zoom disable (`4426`).

## 4. Recommended Next Steps
1. Sync the `v1.0.11` production diff of `travel-z-visa` back into Git and align `Eti-404/TravelZ--Maldives` with `v1.2.5`.
2. Fix minor frontend typos (`Our Partners & Affliation`, `/ethopia-visa/`) and unpublish `/footer-redesign-preview/`.
3. Audit legacy Tourfic pages/CPTs (`tf-*`) and remove any unused pages.
