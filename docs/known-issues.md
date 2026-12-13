# Known Issues and Cleanup - TravelZ

1. **Small frontend typos and test pages**
   - Homepage H2 says "Our Partners & Affliation" (missing `i` in `Affiliation`).
   - Ethiopia visa page slug is `/ethopia-visa/`.
   - Admin menu names have typos (`Primary Manu`, `Countries For Visa Proccessing`).
   - `/footer-redesign-preview/` (ID 215225) is still published publicly.
   - Homepage links to both `/holiday-package/` and `/holiday-packages/`.

2. **Plugin version sync**
   - Production runs `travel-z-visa` v1.0.11 while the tracked snapshot in `plugins/travel-z-visa/` is v1.0.10.

3. **Legacy Tourfic data**
   - Tourfic CPTs (`tf_tours`, `tf_hotel`, `tf_room`, `tf_email_templates`, `tf_template_builder`, and `tf-*` utility pages) are still in the database alongside the custom TravelZ plugins and WPCode text tweaks (`4403`, `4509`).

4. **Drafts and inactive plugins**
   - 5 draft pages (`Test Destinations Draft`, two `Our Services` drafts, `A Visa page sample design`), 3 draft WPCode snippets, and inactive `MetaSlider`.
