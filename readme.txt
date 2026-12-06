=== FestivaAT – Festive & Weather Effects ===
Contributors: antrandigital
Donate link: https://buymeacoffee.com/antrandigital
Tags: snow, christmas, falling snow, lunar new year, seasonal effects
Requires at least: 5.3
Tested up to: 7.1
Requires PHP: 7.0
Stable tag: 1.5.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Falling snow, blossoms, autumn leaves and coins plus Christmas and Lunar New Year decorations. Lightweight, no jQuery, never blocks page loading.

== Description ==

**FestivaAT** adds festive effects to any WordPress site in a few clicks: falling snow for Christmas, apricot and peach blossoms and lucky envelopes for Lunar New Year (Tết), autumn leaves, golden coins for a grand opening, and decorative images in the corners and footer of the page.

Every effect and every decoration position can be switched on or off independently, and everything is built to stay out of the way of your visitors and your Core Web Vitals.

= Falling effects =

* **Snow** – classic (character based: `*`, `❄`, `❅`, `•`) or realistic (soft flakes + crystals), any color.
* **Apricot & peach blossoms** – whole flowers and veined petals that spin and flip as they fall.
* **Autumn leaves** – maple and oval leaves in five red–orange–yellow shades.
* **Money** – flipping gold coins, banknotes and red lucky envelopes (lì xì).
* Use one effect at a time or combine several (e.g. blossoms + lucky envelopes); the total amount is shared between them.
* Adjustable amount (desktop / mobile), speed, wind, mouse interaction, falling duration and z-index.
* Optional **dark mode while snowing**: a night overlay or a full dark (inverted) look so white snow stands out on light websites. Removed automatically when the snow stops.

= Decorations =

* 5 independent positions: top left, top right, bottom left, bottom right and a full-width footer banner.
* Built-in library of hand-drawn SVG images: string lights, pine wreath, golden bells, apricot and peach branches, red lanterns, snowman, Christmas tree, gift boxes, lucky envelopes, snow layer, light strip, pine garland, blossom strip – plus a classic image set.
* Use your own images from the Media Library or by URL.
* Size, offset, horizontal flip and "desktop only / all devices" for every position.
* Bottom decorations can fade out when visitors reach the end of the page, so your footer is never covered.

= Quick theme presets =

One click pre-fills everything for: Classic Christmas, Sparkling Christmas, Cozy Christmas, Lunar New Year, Autumn, Fortune / Grand opening – then fine-tune as you like.

= Built for performance =

* Vanilla JavaScript, no jQuery. About 10 KB gzipped, loaded with `defer` in the footer and started only after the page has loaded, when the browser is idle → no impact on LCP, FCP or INP.
* A single canvas with pre-rendered sprites; FPS cap and fewer items on low-end devices; pauses automatically when the tab is hidden.
* The overlay uses `pointer-events: none`, so links, buttons and forms keep working.
* Decoration images load only when their position is enabled and the screen size matches.

= Visitor friendly =

* Optional ❄ button so visitors can turn effects off (remembered in their browser).
* Respects the "Reduce motion" accessibility setting and data-saver mode.
* Seasonal schedule (e.g. 1 Dec → 15 Jan, repeats every year, works across New Year), home page only, or exclude specific pages by ID.
* Automatically disabled inside page builders (Elementor, Flatsome UX Builder, Divi, Beaver Builder, Bricks, Oxygen, WPBakery…), on AMP pages, feeds and embeds.

= Works with caching =

The effect settings are embedded in the page, so saving the settings automatically clears the page cache of WP Rocket, LiteSpeed Cache, W3 Total Cache, WP Super Cache, WP Fastest Cache, SiteGround Optimizer, Autoptimize, WP-Optimize, Breeze, Hummingbird, Nginx Helper, FlyingPress and Cache Enabler.

Add `#snow-debug` to the end of any page URL to open a small check panel that shows which settings the page contains, when they were saved (to spot stale cached pages) and whether another plugin or snippet is drawing effects on the page.

= For developers =

* Filter `atdse_should_load( bool $load, array $options )` – decide whether the effects load on the current page.
* Filter `atdse_config( array $config, array $options )` – change the configuration passed to JavaScript.
* Filter `atdse_presets( array $presets )` – add images to the library (groups `corner`, `bottom`, `footer`).
* Filter `atdse_dupe_selectors( array $selectors )` – CSS selectors of duplicate effects to hide.
* JavaScript API: `atdse.start()`, `atdse.stop()`, `atdse.toggle()`, `atdse.fall.start()` / `atdse.fall.stop()`, `atdse.decor.show()` / `atdse.decor.hide()`.
* Set `SCRIPT_DEBUG` to `true` to load the unminified script.

= Translations =

The plugin is fully translatable and ships with a Vietnamese translation (Tiếng Việt).

= Privacy =

FestivaAT does not collect any personal data and does not set cookies. Nothing is loaded from external services: all scripts, styles and images (including the donation QR code on the settings page) are bundled with the plugin. When a visitor uses the on/off button, the choice is stored only in that visitor's browser (localStorage).

== Installation ==

1. In your WordPress admin go to **Plugins → Add New**, search for "FestivaAT", then click **Install Now** and **Activate**.
   Or upload the `festivaat` folder to `/wp-content/plugins/` and activate it on the **Plugins** screen.
2. Go to **Settings → FestivaAT**, pick a quick theme preset or choose your own effects and decorations, then click **Save Changes**.
3. If you use a server or CDN cache (Cloudflare, hosting cache…), clear it after saving.

== Frequently Asked Questions ==

= I changed the effect but my site still shows the old one. Why? =

Open your home page in a private window and add `#snow-debug` to the end of the address. The check panel tells you whether the page is an old cached copy or whether the effect comes from another plugin or a code snippet. The plugin clears the cache of popular cache plugins automatically when you save, but server and CDN caches (Cloudflare, hosting cache…) must be cleared manually.

= The effects cover my theme's menu or popup. =

Lower the **Z-index** in the settings (e.g. 999).

= The ❄ button overlaps my chat / call button. =

Move the button to the other side or increase **Distance from bottom**.

= Does it work with WP Rocket "Delay JavaScript execution"? =

Yes, no configuration needed: the effects start after the visitor's first interaction.

= Will it slow down my website? =

No. The script is loaded with `defer`, starts only after the page has fully loaded, uses a single canvas, caps the frame rate and pauses when the tab is hidden. Images are only loaded for the positions you enable.

= Can I show the effects only during the holidays? =

Yes. Turn on **Seasonal schedule only** and choose a date range. It repeats every year and supports ranges across New Year (e.g. 1 Dec → 15 Jan).

= I used the previous "Snow Falling" plugin. Will I lose my settings? =

No. FestivaAT reuses the settings of "Snow Falling" automatically. After activating it, deactivate and delete "Snow Falling" – the settings page shows a reminder while both are active.

== Screenshots ==

1. Settings page – quick theme presets and falling effects.
2. Decorations – five independent positions with a built-in image library.
3. Falling snow and Christmas decorations on the front end.
4. Lunar New Year preset – apricot & peach blossoms, lucky envelopes and lanterns.

== Changelog ==

= 1.5.1 =
* Renamed to FestivaAT – Festive & Weather Effects. Existing settings are kept.
* The donation QR code on the settings page is now always loaded from the plugin folder; nothing is loaded from external servers.

= 1.5.0 =
* New name by An Tran Digital (previously "Snow Falling"). Settings from the previous version are reused automatically.
* English is now the source language of the plugin; Vietnamese translation included.
* The #snow-debug check panel is translatable.
* Added donate links (PayPal, Buy Me a Coffee, MoMo with QR code) on the settings page and the Plugins screen.
* Detects when the previous "Snow Falling" plugin is still active and hides its duplicate effects.
* License changed to GPLv2 or later.

= 1.4.0 =
* New "Dark mode while snowing" for light websites: a night overlay (adjustable darkness and color) or a full dark look (inverted colors, original colors kept for images, videos and background images). Only active while snow is actually falling; sites with a dark background are skipped.
* Admin menu renamed to "Seasonal Effects".

= 1.3.2 =
* New check tool: add #snow-debug to any page URL to see when the embedded settings were saved, which effect is really running, and any OTHER effect on the page.
* Duplicate effects from old snow plugins and hand-pasted "falling leaves" snippets are hidden by default.
* The settings page warns when another effects plugin is still active and shows the last save time.

= 1.3.1 =
* Fixed: snow kept falling after choosing Tết or another effect because a previously ticked "Snow" box was not removed.
* One effect at a time by default; enable "Combine several effects at once" to mix them.
* Active effects summary on the settings page and in the front-end admin bar; `data-fx` attribute on the effect container for easy inspection.

= 1.3.0 =
* New effects: falling autumn leaves and coins / banknotes / lucky envelopes.
* Several falling effects can be combined; the total amount is shared.
* Redrawn apricot and peach blossoms with veins and whole flowers.
* Page cache is cleared automatically when saving settings.
* New Autumn and Fortune / Grand opening presets.

= 1.2.0 =
* Every decoration position is now independent (4 corners + footer banner).
* 14 new SVG decorations (Christmas and Tết), custom images from the Media Library, size / offset / flip / device options per position.
* New falling apricot and peach blossoms, quick theme presets.

= 1.1.0 =
* Engine rewritten in vanilla JavaScript: no jQuery, no `document.write`, a single canvas, time-based animation (same speed on 60/120/144 Hz screens), deferred loading.
* WebP decoration images, not loaded on phones.
* New options: visitor on/off button, seasonal schedule, home page only, exclude pages, speed, wind, character, duration, mouse interaction, mobile toggle, reduced-motion support.
* Security: all settings sanitized, output escaped, configuration passed as JSON.

== Upgrade Notice ==

= 1.5.1 =
Renamed to FestivaAT – Festive & Weather Effects. Your settings are kept. If you used the previous "Snow Falling" plugin, its settings are reused automatically – deactivate and delete "Snow Falling" after activating this plugin.
