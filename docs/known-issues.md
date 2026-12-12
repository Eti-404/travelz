# Known Issues & Cleanup Backlog — TravelZ

1. **Public Preview & Typo Items**
   - Homepage H2 heading has typo `"Our Partners & Affliation"` (missing `i` in `Affiliation`).
   - Country URL slug `/ethopia-visa/` has typo (`ethopia` vs `ethiopia`).
   - Menu names carry typos (`Primary Manu`, `Countries For Visa Proccessing`).
   - `/footer-redesign-preview/` (`ID 215225`) is publicly published.
   - Duplicate/similar holiday URLs exist in homepage links (`/holiday-package/` and `/holiday-packages/`).

2. **Plugin Version Sync**
   - `travel-z-visa` runs `v1.0.11` in production while `kamrulhasan2/travel-z-visa` repo is at `v1.0.10`.
   - `Eti-404/TravelZ--Maldives` is still at `v1.0.1`, whereas live production runs `v1.2.5` (from `kamrulhasan2/TravelZ--Maldives` with WooCommerce order sync & Concierge Support Email).

3. **Legacy Tourfic Data Alongside Custom Plugins**
   - Database retains Tourfic CPTs (`tf_tours`, `tf_hotel`, `tf_room`, `tf_email_templates`, `tf_template_builder`, `tf-*` pages) alongside custom WPCode overrides (`4403`, `4509`) and the 3 custom TravelZ plugins.

4. **Draft & Unused Assets**
   - 5 draft pages (`Test Destinations Draft`, 2x `Our Services`, `A Visa page sample design`), 3 draft WPCode snippets (`Tour product single page`, `Embedpress tool hidden`, etc.), and inactive `MetaSlider`.
