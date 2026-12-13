# Changelog

## Core plugin 0.5.1 (13 Dec 2026) - LIVE (13 Dec), not on test
- Book schema clean-up after the live check of 0.5.0: true/false values sent as "true" (Rank Math was turning `true` into "1"), `category` is the plain category name (Rank Math escaped ">" to "&gt;"), cover images use the original upload address without the i0.wp.com query string (Rank Math escaped "&" to "&amp;"). New helper `sd_core_schema_image_url()`. File: `inc/schema.php`.

## Core plugin 0.5.0 (13 Dec 2026) - LIVE (13 Dec), not on test
- Structured data rebuilt as one connected graph (`inc/schema.php`): Sylvia Suhr (Person `#sylvia`, social profiles from the footer settings), Sylvia's Dream (publisher `#organization`, founder Sylvia, areaServed Worldwide, country AU only), Heaven on Earth Ministries (`#heaven-on-earth`), and every published book as `["Book","Product"]` (`#book`): clean title, real description (long description when the short one is empty or only a subtitle), all covers full size, genre from categories, children's audience with ages only when the description states them, EBook format, Amazon listing as `sameAs`, Spotify audiobook as `workExample` Audiobook, Offer with price, AUD, availability, condition, priceValidUntil, seller and worldwide eligibility (external Amazon products point the offer at Amazon). Book pages get a BreadcrumbList (Home > Shop for Books > category > book); the shop and category pages get an ItemList of the books shown.
- Rank Math merge (filter `rank_math/json_ld`, priority 99): one graph per page. Rank Math's Product node is replaced by the Book node; the WordPress user card ("mosemqute") is removed outside author archives; article authors point to Sylvia; the home page is no longer marked as an Article; WebPage `mainEntity` points to the book or book list; HTML entities in names are decoded. Without Rank Math the same nodes print on their own (old filter `sd_core_schema_graph` kept).
- AI and search discovery (`inc/ai-crawl.php`, new): robots.txt adds a named welcome group for AI search and answer engines (GPTBot, OAI-SearchBot, ChatGPT-User, ClaudeBot, Claude-SearchBot, Claude-User, anthropic-ai, PerplexityBot, Perplexity-User, Google-Extended, GoogleOther, Applebot, Applebot-Extended, bingbot, DuckAssistBot, Amazonbot, meta-externalagent, Meta-ExternalFetcher, CCBot, cohere-ai, MistralAI-User, YouBot) with the same private areas closed as for every crawler, and points to /llms.txt. `/llms.txt` serves a plain-text guide (books with description, category, price and audiobook; menu pages; latest 15 journal entries; Sylvia's profiles), cached 12 hours and cleared on any save or menu change. Filters `sd_core_ai_agents`, `sd_core_ai_disallow`, `sd_core_ai_robots_enabled`, `sd_core_llms_enabled`, `sd_core_llms_txt`.

## Child theme 1.23.36 (16 Nov 2026) - urgent fix, built
- Regression fix for 1.23.35: the block-library trim (perf feature `block_css`) is now OFF by default. Once Home 6404 was back in Elementor mode (16 Nov ~10:00 EAT), 1.23.35 removed block-library there, and Home's kept sections need it: Meet Sylvia portrait (core/image `sd-photo-round`) disappeared and the Heaven on Earth banner (core/cover) lost its background layout, leaving light text on a light background. Other Elementor pages never loaded block-library anyway, so the trim had no real benefit. Opt-in only via `sdc_perf_feature`. File: `inc/performance.php`.

## Child theme 1.23.35 (16 Nov 2026) - built, NOT yet installed (test install waiting for the test-site password gate)
- Speed: on pages built with Elementor (not in the editor/preview, Customizer or wp-admin), the full Gutenberg block-library stylesheet (`wp-block-library`, about 140 KB unpacked) is dequeued, removed from other stylesheets' dependency lists and its tag dropped. On live it still loaded on Home and Heaven on Earth (bundled via a Jetpack slideshow/carousel dependency); Lighthouse showed about 99% of it unused. Other Elementor pages (Give, Contact, My Story, Invite, Podcasts, Author Support) already render without it. Non-Elementor pages unchanged. Perf feature `block_css`, filter `sdc_skip_block_library`. File: `inc/performance.php`.
- GoFundMe: no code change. Signed-out live Heaven on Earth HTML (16 Nov) shows no visible embed.js text link; only the theme's own `sdc-gofundme-embed` script tag and the `gfm-embed` widget. 1.23.16's fix is working on live; still to confirm on test.

## Child theme 1.23.34 (14 Nov 2026) - on test and live (live 14 Nov ~03:35)
- Speed (Moses, 14 Nov, option 2): on book pages that cannot be bought through the cart (no protected download file), the Stripe express checkout (Apple Pay / Google Pay) scripts and styles (any src under `/woocommerce-gateway-stripe/` or `js.stripe.com`) and the WooCommerce checkout helpers the Stripe plugin pulls in there (`stripe`, `wc-checkout`, `wc-country-select`, `wc-address-i18n`, `wc-custom-place-order-button`) are not loaded; matching preload hints are dropped. Books with Add to cart (today When the Word Becomes Life and Guard Your Heart Renew Your Mind), cart, checkout and all other pages are unchanged. No Stripe setting changed. Filter `sdc_product_needs_express_checkout`, perf feature `stripe_express`. File: `inc/performance.php`.

## Child theme 1.23.33 (14 Nov 2026) - on test and live (live 14 Nov ~03:05)
- Spotify button label shortened to "Listen on Spotify" (Nuracrown). File: `inc/woocommerce.php`.
- Dashicons, second attempt: 1.23.32 did not remove dashicons for visitors on live, so for signed-out visitors (no admin bar, not on My account/Checkout) the dashicons `<link>` tag itself is dropped via `style_loader_tag`. File: `inc/performance.php`.

## Child theme 1.23.32 (14 Nov 2026) - on test and live (live 14 Nov ~02:50)
- Audiobooks: new product field "Audiobook on Spotify" (`_sdc_spotify_audiobook`, Products > General tab). Accepts open.spotify.com / spotify.link only, https, and drops the `?si=` share-tracking code. When filled, the book page shows a "Listen to the audiobook on Spotify" button (Spotify icon, opens in a new tab, screen-reader note) in the Amazon button row. Files: `inc/woocommerce.php`, `style.css`.
- Speed follow-up: dashicons were still printed for visitors on live because WordPress.com's `wp-calypso-bridge-masterbar` stylesheet lists dashicons as a dependency. For signed-out visitors with no admin bar, that dependency is now removed before dequeuing (also runs on `wp_print_styles`). File: `inc/performance.php`.

## Child theme 1.23.31 (13 Nov 2026) - on test and live (live 14 Nov)
- Speed: Elementor no longer prints its own Google Fonts stylesheets (Cormorant Garamond and Source Sans 3, every weight 100-900 roman + italic; two render-blocking requests and many font files) when the theme's Google Fonts are on; the theme already loads the same families with display=swap and a preload. Filter `elementor/frontend/print_google_fonts`, perf feature `elementor_fonts`. Unticking "use Google Fonts" in the Customizer brings Elementor's fonts back.
- Theme font URL now also includes Cormorant Garamond 400 and 400 italic and Source Sans 3 italic 400, so Elementor text set to those weights keeps its look.
- Speed: dashicons.css (57 KB, render-blocking) skipped for visitors who are not signed in and have no admin bar (kept on My account and Checkout). Perf feature `dashicons`.
- Files: `inc/performance.php`, `functions.php`, `style.css`.

## Child theme 1.23.30 (13 Nov 2026) - on test and live (live 13 Nov, approved by Nuracrown)
- Home "Meet Sylvia" photo now framed like the My Story portrait: 4:5 frame (max 440px, 340px on phones), 24px rounded corners, soft shadow and a fine white inner line. The "Eighty-two and still becoming" note stays over the photo. Styling only. File: `style.css`.

## Child theme 1.23.29 (13 Nov 2026) - live 13 Nov 15:50
- Linktree (Sylvia's request, 13 Nov): new "Linktree address" field in Theme Options > Contact and social links (and the Customizer footer settings and the fallback settings screen), default https://linktr.ee/sylvia_suhr. The footer social icons show a Linktree icon, labelled "Linktree (opens in a new tab)" for screen readers, opening in a new tab. Elementor "Social icons" help text mentions Linktree. No other link changed. Files: `inc/template-tags.php`, `inc/theme-options.php`, `inc/customizer.php`, `inc/elementor/registry.php`.

## Child theme 1.23.28 (13 Nov 2026) - TEST SITE ONLY until approved
- Shop page: the book grid follows the search box and topic list directly, as on the test site; the "Explore Sylvia's Books" showcase card (text, link, QR code) moves below the books. Styling only. File: `assets/css/woocommerce.css`.

## Child theme 1.23.27 (13 Nov 2026) - TEST SITE ONLY until approved
- Shop page (/shop-for-books/): the Shop page's saved content (old copy of the header photo, title, search box and topic chips) was shown as the shop description above the books, so they appeared twice with a large photo before the grid. Those duplicates are hidden; the "Explore Sylvia's Books" showcase text, link and QR code stay as a compact card. Styling only, page content unchanged. File: `assets/css/woocommerce.css`.

## Child theme 1.23.26 (13 Nov 2026) - TEST SITE ONLY until approved
- Book pages: "About this book" card and Reviews now use the full page width on every book page; list points in two columns on desktop. File: `assets/css/woocommerce.css`.
- Phone bottom bar: white bar with a fine top line and soft shadow; the stray dark line above the current item removed; current page shown as a gold pill behind its icon; four evenly spaced items with equal icon size; Give as a raised round gold button with a white ring. File: `style.css`.
- Styling only.

## Child theme 1.23.25 (13 Nov 2026) - TEST SITE ONLY until approved
- Book (product) pages, styling only: "About this book" centred with the description in a white card, larger first paragraph, list items as tiles; the empty Jetpack "Related" heading hidden; the subscribe box tidied (gold rounded button); Reviews in a matching card; larger product title. No wording, price, link or Stripe change. File: `assets/css/woocommerce.css`.

## Child theme 1.23.24 (12 Nov 2026) - TEST SITE ONLY until approved
- Checkout: Apple Pay, Google Pay and Link now sit in one even row of three equal-width buttons, vertically centred, 12px apart (stacked full width under 480px). Replaces the 1.23.23 auto-fit grid. Styling only: the Stripe buttons, wording, links and Stripe settings are unchanged. File: `assets/css/woocommerce.css`.

## Child theme 1.23.23 (12 Nov 2026) - TEST SITE ONLY until approved
- Checkout polish, styling only (no wording, link or Stripe setting change): wider balanced two-column layout with a sticky order summary card; smaller product title in the summary; express pay buttons (Apple Pay, Google Pay, Link) in one even row; each step (Contact, Billing, Payment) as a white card with consistent headings; taller, rounded fields; full-width gold Place order button. File: `assets/css/woocommerce.css`.

## Child theme 1.23.22 (12 Nov 2026) - TEST SITE ONLY until approved
- Give page polish, styling only: "Goal" line as a gold pill label; larger headings; "Where your giving goes" items as tiles; progress card centred beside the intro with a thicker bar; the four monthly cards in an even 4-column grid (2 on tablets, 1 on phones) with equal heights. File: `assets/css/about.css`.

## Child theme 1.23.21 (12 Nov 2026) - TEST SITE ONLY until approved
- To ensure you end up going to Heaven: the prayer card paragraphs now share one width (no stepped edges) and the book cover is shown whole instead of cropped. File: `assets/css/about.css`.

## Child theme 1.23.20 (12 Nov 2026) - TEST SITE ONLY until approved
- Design pass, styling only (no wording, link, Stripe, Dream Partner or GoFundMe change), scoped to three pages by body class:
  - To ensure you end up going to Heaven: title in sentence case at a calmer size; text limited to 760px and centred; the prayer set as one white card with a gold top line in serif; "Did you pray this prayer?" as a centred heading; buttons centred; the book and portrait images side by side (stacked on phones) with the download button below.
  - Heaven on Earth: equal section spacing, slideshows capped at 1000px wide / 560px tall with rounded corners, tidy gallery tiles, wider column gaps, softer cards, FAQ narrowed.
  - Give: monthly cards as equal white cards with the button at the bottom; all Give buttons full-width gold pills; the text Stripe and Go Fund Me links shown as outline pill buttons (same addresses).
- File: `assets/css/about.css` (appended; file checked by line count before building).

## Child theme 1.23.19 (12 Nov 2026) - urgent fix
- **1.23.18 shipped an `assets/css/about.css` that contained only the new Contact rules**: a build-script error overwrote the file instead of adding to it, so every inner page that uses this stylesheet (Contact, Give, Heaven on Earth, My Story, About, book and resource pages) lost its page styling on test and live from about 22:30 to the 1.23.19 install. 1.23.19 restores the full file (1.23.17 content) plus the 1.23.18 Contact column rules. No other change.
- Lesson: file edits for a release are checked with a line-count diff before building (`git diff --stat` / wc -l).

## Child theme 1.23.18 (12 Nov 2026)
- Contact page on live: opening "I did not receive my download link" (or any question) widened the left column and squeezed the form, making the Send message button smaller. WordPress.com does not load the core Columns stylesheet for this Elementor kept section, so the columns sized to their content. The Contact columns now use equal fixed widths like core (stacked under 782px), and the form column aligns to the top. 1.23.17's form-column rule targeted `.wp-block-jetpack-contact-form`, but live renders `.jetpack-contact-form-container`; both are now covered.
- File: `assets/css/about.css`. CSS only, Contact page only; no wording or form change.

## Child theme 1.23.17 (12 Nov 2026)
- Contact page on live: the Instagram and Facebook icons showed as a small bulleted list without their round white frames. The page's saved Social Icons block renders inside an Elementor kept section, where WordPress.com does not load the core Social Icons stylesheet. The theme now styles them fully (no bullet, round white frame, gold icon, gold on hover), matching the test site.
- Contact page: opening a question (+) made the message box on the right taller, because the form column stretched to the height of the left column. The columns holding the contact form now align to the top and the message box keeps its own height.
- File: `assets/css/about.css`. CSS only; no wording, form, payment or Stripe change.

## Child theme 1.23.16 (12 Nov 2026)
- Fix: Heaven on Earth on live showed a stray text link to `https://www.gofundme.com/static/js/embed.js` under the GoFundMe widget. WordPress.com does not keep the page's `<script>` tag and showed its address instead; removing the link from saved content did not help because the section regenerates it. The rendered page now drops only that script address (as a link, a bare address or a leftover script tag) in `the_content`, `render_block`, Elementor output and "Section from your page" (`sdc_render_block_markup`). The theme still loads the GoFundMe script itself, so the widget works.
- Not touched: the GoFundMe widget (`div.gfm-embed`), donation buttons (gofund.me / gofundme.com/f/ links), Dream Partner link, Stripe links. Saved content unchanged. Filter `sdc_strip_gofundme_script_link` (return false) switches it off.
- Files: new `inc/gofundme-script-link.php`, `functions.php`, `inc/elementor/sections.php`.

## Child theme 1.23.15 (12 Nov 2026)
- Shop (decision 12 Nov, Option A): a book with a protected download file attached now shows **Add to cart** beside Sylvia's existing **Buy ebook** button. Before, any book with a Stripe buy link (`_sdc_buy_link`) was made not purchasable, so the cart could not be used on live after Sylvia connected Stripe. `sdc_buy_link_not_purchasable()` now keeps the book purchasable when `is_downloadable()` and `has_file()`. Books without a file are unchanged (Buy ebook only). The Buy ebook button and its link are unchanged.
- File: `inc/woocommerce.php`. No wording, price or Stripe change.

## Child theme 1.23.14 (12 Nov 2026)
- Fix: Heaven on Earth "From the field" videos on live showed a tall dark area above each thumbnail. WordPress.com (Jetpack) wraps YouTube iframes in `<span class="embed-youtube">`, so the click-to-play facade (`.sd-yt`) was not a direct child of `.wp-block-embed__wrapper` and sat below the wrapper's empty 16:9 spacer. The span now fills the frame (position absolute, inset 0) and the facade or iframe inside it fills the span. Same fix applies to any YouTube embed on live (Podcasts and Videos, My Story). The test site (no span) is unchanged.
- File: `assets/css/blocks.css`. CSS only; no wording, payment or Stripe change.

## Child theme 1.23.13 (12 Nov 2026)
- Home hero covers (the "sd-hero-cover" cover block with the background photo): when a book page (`from-fear-to-freedom-3`, `one-life`, `sent`) has no "sd-book-cover" image, as on the older live pages, the cover now comes from the matching published product (name starting From Fear to Freedom / One Life / SENT; filter `sdc_hero_book_products`). Before, live found no covers, so the hero showed none. Same three books, same order, as the test site.
- File: `inc/hero-books.php`. No wording, payment or Stripe change.

## Child theme 1.23.12 (12 Nov 2026)
- Footer matches the test site on WordPress.com: under the newsletter line it now shows the "Contact Sylvia" link (Customizer `contact_cta_label`, `contact_url`) instead of the Jetpack sign-up form. The form only shows when the new Customizer checkbox "Footer: show the Jetpack sign-up form..." (`footer_news_form`, default off) is ticked. Before, the form showed whenever Jetpack was present (live), and the link only where it was not (test). A widget in "Footer: Newsletter sign-up" still overrides both.
- Files: `inc/customizer.php`, `template-parts/site-footer.php`. No wording, payment or Stripe change.

## Child theme 1.23.11 (12 Nov 2026)
- Approved registration line "Heaven on Earth Ministries is registered in Kenya (Reg. No. 35364, 2011)." added to `content/blocks/heaven-on-earth.html` (after the mission paragraph) and `content/blocks/give.html` (below the Go Fund Me button), and to the matching `content/live/` files, so the repo matches the test site (Elementor text widgets added 11 Nov). Class `sd-registration`, normal paragraph styling.
- `scripts/check-theme.js` check 5: every PHP file in the base theme, child theme and core plugin must parse. Uses `php -l` when PHP is installed (GitHub Actions), otherwise the `php-parser` npm package (`npm install --no-save php-parser@3` or `NODE_PATH`); with neither the check fails, so `build-theme-zip.sh` cannot build a zip with a PHP syntax error. Tested: a deliberate syntax error fails the build.
- No PHP or CSS change in the theme itself.

## Core plugin 0.4.6 (12 Nov 2026)
- Settings > Sylvia's Dream: new "Security switches" for XML-RPC blocking (`xmlrpc_block`), two-step sign-in (`two_factor_enabled`) and the failed sign-in limit (`login_limit_enabled`). Applied through the `sd_core_security_feature` filter (priority 5); a switch can only turn a feature off, and `SD_SECURITY_DISABLE` / `SD_2FA_DISABLE` still work.
- Defaults: **off on WordPress.com** (detected by `sd_core_is_wpcom()`: `IS_ATOMIC`, `ATOMIC_CLIENT_ID`, `WPCOMSH_VERSION` or `IS_WPCOM`; filter `sd_core_is_wpcom`), on elsewhere. The test site keeps its current behaviour (all on) because its saved settings have no value for the new keys and it is not WordPress.com.
- Why: on WordPress.com Personal wp-config.php cannot be edited, and Jetpack (newsletter, subscribe forms, WordPress.com sign-in) may need XML-RPC, so 0.4.5 was not safe to activate on live.
- PHP parse-checked (php-parser, 17 core + 68 child files, no errors). Zip in the Town library `Sylvias Dream/releases`.

## Child theme 1.23.10 (11 Nov 2026)
- Fix: 1.23.9 crashed the site ("critical error") because the apostrophe in "weeks' time" ended the single-quoted PHP string in `inc/customizer.php` (About "Second paragraph" default). It now uses a typographic apostrophe (also in `patterns/about-sylvia.php`). Wording unchanged. 1.23.9 must not be installed.
- PHP files now also checked with a PHP parser (php-parser, 68 child and 17 core files, no errors) before building, because `php -l` is not available in the build sandbox.

## Child theme 1.23.9 (11 Nov 2026)
- Sylvia's answer to item 9 (WhatsApp, 11 Nov): age updated to 82 and her new sentence added. About paragraph (pattern `about-sylvia.php` and Customizer default `about_text_2`): "Today, at eighty-two, ... Sylvia will be returning to Kenya in a few weeks' time to continue the work she began and visit and encourage other ministries." Photo note "Eighty-two and still becoming"; My Story timeline "Today, age 82" and stat 82; Invite Sylvia to Speak "still becoming at eighty-two".
- Content only; no layout, payment or Stripe change. Saved Customizer and Elementor text on the test site is updated separately (PROGRESS-LOG 11 Nov).

## 2026-11-10 - Child theme 1.23.8 and core plugin 0.4.5: "Coming soon" for ebooks that are not ready
A reader could add a paid ebook to the cart and pay although it had no download file (Guard Your Heart) or no price (The Report of the Lord). Now such books cannot be bought and say "Coming soon". No Stripe, Dream Partner, thank-you or download link changed; no wording changed except the new message.
- **Core 0.4.5, new `inc/sale-guard.php`:** a simple downloadable or virtual product that is not free (`_sdc_free_download` empty) and has no price (empty or 0) or no download file is not purchasable (`woocommerce_is_purchasable`, priority 40, after the theme filters). WooCommerce therefore refuses add-to-cart and removes such items from existing carts. Helpers `sd_core_ebook_missing()` (returns `price` / `file`) and `sd_core_ebook_coming_soon()`. Warning on the product edit screen naming what is missing. Switch: Settings > Sylvia's Dream > "Coming soon guard" (on by default) or filter `sd_core_sale_guard_enabled`; filter `sd_core_ebook_missing` per product.
- **Core 0.4.5, `inc/schema.php`:** no `Offer` in the Book JSON-LD for a coming-soon ebook (unless it has a Stripe buy link).
- **Child 1.23.8, `inc/woocommerce.php`:** `sdc_book_coming_soon()` (core guard, and no Stripe buy link, and not free). Price slot on cards and the book page shows "Coming soon" (`woocommerce_get_price_html`, 30); buy box shows the Customizer message where Add to cart was (`woocommerce_single_product_summary`, 30); the currency note is hidden for these books. Card button already reads "View the book". Amazon buttons and the Stripe "Buy ebook" button are unchanged.
- **Child 1.23.8, Customizer:** Sylvia's Dream > Shop > "Book page: message for an ebook that is not ready yet" (`shop_coming_soon`, default "This ebook is coming soon.").
- **Child 1.23.8, `assets/css/woocommerce.css`:** `.sd-price-soon`, `.sd-buybox__soon`.
- Also in 1.23.8: the 1.23.7 `about.css` change already on `main` (CSS only, scoped to My Story).
- Docs: HANDOFF sections 0 and 3 rewritten (stale 26 Oct-5 Nov notes moved out), ARCHITECTURE, README, OPEN-ITEMS, PROGRESS-LOG.
- Checks: `node scripts/check-theme.js` OK (144 files, 33 block files); assets rebuilt; zips `sylviasdream-child-1.23.8.zip`, `sylviasdream-core-0.4.5.zip` (Town library Sylvias Dream/releases). `php -l` not available in the build sandbox; CI runs it on PHP 8.0-8.3.

## 2026-11-10 - Docs and page content: Elementor launch plan, GoFundMe address
No theme or plugin code changed; versions unchanged (child 1.23.6, core 0.4.4).
- `docs/MIGRATION-PLAN.md` section 4b: launch plan for Elementor-built pages (inventory, saved-template export, live-safe clean-up, import, switch-over, rollback, fallback to `content/live/`).
- GoFundMe button address `https://gofund.me/dc685ae2` -> `https://gofund.me/e6fffb40c` in `sylviasdream-child/content/blocks/give.html`, `heaven-on-earth.html`, `content/live/give.html`, `content/live/heaven-on-earth.html`, `docs/hoe-segments/part2.txt`. Embedded GoFundMe widget unchanged.
- Test site (no code): When the Word Becomes Life ebook confirmed protected; leftover `uploads/2026/07/` approved download directory removed. See PROGRESS-LOG 10 Nov.

## 2026-11-05 - Child theme 1.23.7: My Story layout polish
CSS only (`assets/css/about.css`, scoped to `body.sd-p-my-story`). The page's sections are Elementor "Section from your page" widgets whose inner columns and cards have no layout controls, so the polish is done in the theme. No wording, links, photos or payment buttons changed.
- Section spacing evened out: about 48-80px top and bottom instead of up to 112px.
- Milestones: the photo beside the timeline stretches to the timeline's height (cover crop, sticky on desktop), so no blank gap is left under it. Phones unchanged (photo stacks).
- Standalone Image widgets on the page (garden photo) get the same rounded corners and shadow as the other photos.
- "My story" cards: equal heights and even inner padding.
- "Let's Walk Together": when its video column shows nothing, the empty half is hidden and the text and button are centred.

## 2026-11-05 - Child theme 1.23.6: GoFundMe button link setting
Sylvia's current fundraiser is https://gofund.me/e6fffb40c. The "Go Fund Me" buttons on Heaven on Earth and Give pointed to the old https://gofund.me/dc685ae2, and in Elementor they sit inside "Section from your page" widgets, which keep links as they are. Child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner, thank-you or download link touched; no wording changed.
- **New `inc/gofundme-link.php`:** a `render_block_core/button` filter sends every button link to gofund.me or gofundme.com to the address in the new setting. Works in the block editor and in Elementor kept sections (both use `do_blocks()`). Blank setting = links unchanged. Filter `sdc_gofundme_url`.
- **Setting:** Appearance > Customize > Sylvia's Dream > Home: Heaven on Earth and giving > "GoFundMe button link" (`sdc_gofundme_url`, `esc_url_raw`; only gofund.me / gofundme.com addresses are used).
- Button labels, ordinary text links and the embedded GoFundMe widget (`gfm-embed`, its data-url and script) are not touched.
- `content/blocks/give.html` and `heaven-on-earth.html` keep the old address; the setting overrides it on render.

## 2026-11-05 - Child theme 1.23.5: My Story photo stacks above the text on phones
Test-site check of 1.23.4 (Customizer phone preview, about 320px): the portrait stayed small beside the text instead of above it. Cause: in the Elementor "Section from your page" widget (and the Customizer preview) the columns get WordPress's flex layout (`flex-wrap: nowrap`) without block-library's under-782px stacking rule. Fix (style.css only): under 782px every `.wp-block-columns.sd-split` (unless set "not stacked on mobile") becomes one column; the existing order rule keeps the photo first. Applies to all split sections, block or Elementor. No PHP, wording or link change.

## 2026-11-05 - Child theme 1.23.4: photo setting for the My Story "SS" placeholder
My Story on the test site is built in Elementor, where the introduction is one "Section from your page" widget (monogram, heading, intro text, One Life button together) with text-only controls, so the 1.23.3 block change could not reach it, and Elementor Safe Mode hides the theme widgets. Child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner, thank-you or download link touched; no wording changed.
- **New `inc/story-photo.php`:** a `render_block_core/group` filter prints the chosen photo instead of any group with the class `sd-monogram` (same `sd-photo-round sd-portrait` figure as 1.23.3, `wp_get_attachment_image()` large with srcset, alt from the Media Library, fallback "Sylvia Suhr"). With no photo chosen the monogram shows exactly as before. Filter `sdc_story_photo_id`.
- **Normal editor / site-wide setting:** Appearance > Customize > Home: about Sylvia > "My Story: photo shown instead of the SS placeholder" (theme setting `sdc_story_photo`, attachment id, `absint`).
- **Elementor:** "Section from your page" widget > Photos > "Photo instead of the SS placeholder" (`story_photo`). Overrides the Customizer photo for that widget; empty uses the Customizer photo. Works because kept sections render through `do_blocks()`, so the same filter runs; the override is set only while that widget renders and then restored.
- Heading, intro paragraphs and "Read the full story in One Life" button are untouched in both editors.
- After uploading: set the photo (Customizer and/or the widget), then Elementor > Tools > Regenerate CSS & Data / clear cache.
- Checks: `check-theme.js` OK; `build-assets.js` run; `php -l` left to CI.

## 2026-11-04 - Child theme 1.23.3: Sylvia's portrait on My Story
Child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner, thank-you or download link touched; no page wording changed.
- **Portrait:** the gold "SS / Sylvia Suhr" monogram placeholder beside "No life surrendered to Him is ever wasted" on My Story is replaced by Sylvia's photo (supplied 4 Nov). New `assets/images/sylvia-portrait.jpg`: 880 x 1100 (4:5, sharp at 2x for the 440px frame), centre-cropped from the 1254 x 1254 original so face, glasses and pearl necklace stay in frame; progressive JPEG, 113 KB.
- **Markup:** `content/blocks/my-story.html` (dev) and `content/live/my-story.html` (launch pack, site-relative path, no dev address) use a core Image block (`sd-photo-round sd-portrait`) with alt text "Sylvia Suhr, smiling, in a teal top and pearl necklace". Editable and replaceable in the block editor (Replace > Media Library).
- **CSS:** `style.css` `.sd-portrait` keeps the monogram's frame: 4:5, max 440px (340px on phones), centred, rounded, soft shadow, gold gradient behind while loading (no layout shift); photo shows first on phones like the monogram did. `about.css` adds the thin inset frame line used on the About pages.
- After uploading the zip: paste `content/blocks/my-story.html` into the My Story page (2665) Code editor, or in the block editor select the monogram group, delete it and insert the image. Pages built in Elementor: "Build again".
- Checks: `check-theme.js` OK; `build-assets.js` run; `php -l` left to CI.

## 2026-11-03 - Child theme 1.23.2: fixes from the 31 Oct cross-check
Moves the dashboard-only fixes made on the test site on 31 Oct into the theme (the next upload would have wiped them) and adds two display fixes. Core plugin unchanged (0.4.4). No Stripe, Dream Partner, thank-you or download link touched; no wording invented.
- **Books mega menu "Start here":** the CSS-drawn fallback cover no longer prints the book title inside the cover as well as under it, so a book without a product image (One Life) shows its name once (`inc/navigation.php`). Replaces the 31 Oct Additional CSS rule on the test site.
- **Banner photo alt text:** cover blocks using the theme photo `bible.jpg` with an empty alt get "An open Bible and journal by a sunny window" (`inc/cover-alt.php`, `sdc_cover_theme_photo_alt()`, filter `sdc_theme_photo_alts`; saved alt always wins). `content/blocks/books.html` carries the same alt. Replaces the 31 Oct dashboard edit of `inc/cover-alt.php`. The theme page banner (`sdc_page_header()` in `inc/template-tags.php`, used by the Elementor Page top banner on Books) uses the same alt via `sdc_theme_photo_alt()`.
- **Prices in Australian dollars:** WooCommerce's AUD symbol now prints as "A$" on book cards, product pages, cart, checkout and emails (`inc/woocommerce.php`, `sdc_aud_currency_symbol()`, filter `sdc_currency_symbol`). Currency stays AUD; prices unchanged.
- **One Life Kindle link:** `content/blocks/book-one-life.html` "Also available on Kindle" now goes to https://www.amazon.com.au/dp/B07MLMQ37C (decision 31 Oct: all Kindle links to amazon.com.au).
- Checks: `check-theme.js` OK; `build-assets.js` run; `php -l` left to CI (no PHP in the build sandbox).

## 2026-10-31 - Test-site content and decisions (no code change, no version bump)
- **Decisions (Agnes):** old public paid download files retired only via Option A (new sales on secure downloads, past buyers get new secure links, then removal with Sylvia's written OK); all Kindle links to amazon.com.au. Recorded in `project/DECISIONS.md`, `AGENTS.md` rule 7, `HANDOFF.md`.
- **Test site:** 14 amazon.com Kindle links switched to `amazon.com.au/dp/<same ASIN>`. 12 Stripe "Buy ebook" links copied from live pages per `docs/LIVE-LINK-INVENTORY.md` after checking each live button label (no link changed). Manifesting Miracles Now set to Draft; duplicate When Fear Has the Final Word (6390) moved to Trash; Fast Forward to Success cover added. Live site untouched; Stripe untouched.

## 2026-10-30 - Child theme 1.23.1: My account layout fixed on scroll
Agnes reported (screenshot, My ebooks, 30 Oct) that the signed-in My account page broke when scrolling: the menu filled the wide column and floated over the table, while the page content was squeezed into a narrow box and the PDF download button became a circle. Cause: the account grid placed items automatically, so anything printed before the menu (a notice) pushed the menu into the right column; the sticky menu then slid over the table. Fix (account.css only): explicit grid placement (menu left, content right, anything else full width, dense flow), empty notices wrapper hidden, sticky menu removed, tables 100% wide, download and action buttons stay pill-shaped and do not wrap on desktop. No template, PHP logic, Stripe, Dream Partner or download link changed.

## 2026-10-30 - Child theme 1.23.0: professional sign-in and My account area
Presentation only, child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner, thank-you or download link touched; no endpoint removed; no prices, facts or claims added.
- **WooCommerce template overrides** in `sylviasdream-child/woocommerce/myaccount/` (copied from current WooCommerce trunk, same `@version` headers, every hook, nonce and field name kept): `form-login.php` (9.9.0), `form-lost-password.php` (9.2.0), `lost-password-confirmation.php` (3.9.0), `form-reset-password.php` (9.2.0), `dashboard.php` (4.4.0), `navigation.php` (9.3.0), `downloads.php` (7.8.0), `orders.php` (9.5.0).
- **Signed out:** centred card under the existing page banner and breadcrumb; with registration on, Sign in and Create account side by side on desktop and as accessible tabs on phones (stacked without JS; a failed registration reopens its tab). Generic subtitle ("Sign in to find your ebook downloads and your orders."), clear labels, show/hide password button (`aria-pressed`, WooCommerce's own eye hidden inside these fields), styled Remember me checkbox, "Forgot password?" link, full-width primary button, autocomplete `username` / `current-password` / `new-password` / `email`. "Secure sign-in" line with an inline SVG lock, printed only on HTTPS.
- **Lost password, reset link sent, reset password:** same card, guidance text, "Back to sign in", show/hide on both new-password fields, styled WooCommerce strength meter and hint.
- **Signed in:** greeting ("Welcome back, first name"), quick-action cards (My ebooks, Orders, Account details, Addresses, Sign out; only sections that exist), the original WooCommerce intro and its log out link kept. Sidebar navigation with inline SVG icons and a clear active state on desktop; horizontal scrolling pill tabs on phones. Orders and My ebooks tables polished, rows become cards under 768px, status pills. Empty states for My ebooks and Orders with a Browse books button (Books page via `woocommerce_return_to_shop_redirect`). Account details and Addresses forms styled.
- **Menu labels** (`woocommerce_account_menu_items`, filter `sdc_account_menu_labels`): Downloads -> "My ebooks", Log out -> "Sign out"; the Downloads page title follows. Endpoints unchanged; sign out still uses `wc_logout_url()` with its nonce.
- **New files:** `inc/account.php` (helpers, enqueue, body classes `sd-account` / `sd-account-auth`), `assets/css/account.css`, `assets/js/account.js` (no dependencies). Loaded only when `is_account_page()` (also for an Elementor-built page or the shortcode); all CSS scoped to `body.woocommerce-account`. Switch off: `sdc_perf_feature` key `account_polish`.
- **Already covered elsewhere (not duplicated):** generic sign-in errors on wp-login.php and My account, and lost-password behaving the same for unknown accounts, are in core `auth-hardening.php` (`login_errors`); branded wp-login.php (logo to the home page, brand colours) is core `login.php` (`login_brand`). WooCommerce keeps the account page out of page caches; nothing here changes that. Login and reset redirects are WooCommerce's own: signing in from the header "My downloads" link (account downloads endpoint) returns there; after a reset WooCommerce returns to My account with its "password reset" notice.
- Accessibility: visible 3px focus rings, 48px targets, text contrast 4.5:1 or better, reduced motion and forced colours respected, one h1 (the page banner). No external fonts or requests.
- Checks: `node scripts/check-theme.js` OK; `node scripts/build-assets.js` run; `php -l` NOT run in the build sandbox (no PHP), CI runs PHP 8.0-8.3.

## 2026-10-29 - Child theme 1.22.0: YouTube videos on pages built in Elementor (click-to-play facade), Video widget
Bug seen on the test site with 1.21.2: after "Build this page in Elementor" on My Story, the "Let's Walk Together" YouTube Short became a blank dark rectangle showing the raw YouTube Shorts address as text (the block page shows a thumbnail with a play button). Child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner or thank-you link touched; no page wording changed.
- **How the old page renders the video.** The page holds a core/embed block whose saved HTML is only `<figure class="wp-block-embed is-type-video is-provider-youtube ... wp-embed-aspect-9-16 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">` + the bare address + `</div></figure>`. core/embed has no render callback: `the_content` runs `WP_Embed::run_shortcode` and `WP_Embed::autoembed` (priority 8), which turn the address on its own line into the YouTube oEmbed iframe, then `do_blocks` (priority 9), where the theme's `sdc_youtube_facade()` (`render_block_core/embed`, inc/performance.php, feature `yt_facade`) swaps the iframe for `.sd-yt` (thumbnail `i.ytimg.com/vi/ID/hqdefault.jpg`, play button "Play video: <title>", iframe kept in `<noscript>`) and enqueues `assets/js/yt-facade.js`. Aspect ratio comes from the figure classes (core block-library `::before` padding; blocks.css `.wp-block-embed__wrapper > .sd-yt`).
- **Root cause.** The "Section from your page" widget (`sdc_section_old()`, inc/elementor/sections.php) ran `wp_kses_post()` then `do_blocks()` only. Without the auto-embed step the embed block kept only its address; the facade bailed because there was no `<iframe>`, so the dark wrapper (9:16) showed the address as text. Also: the facade skipped every `is_admin()` request, including Elementor's admin-ajax widget render in the editor; the facade script was enqueued only inside the render filter, which Elementor's element cache can skip; and the Heaven on Earth GoFundMe Custom HTML block lost its `<script>` to kses, so the GoFundMe widget would not draw on a rebuilt page.
- **Fix.** New `sdc_render_block_markup()` (sections.php) renders kept sections in the same order as `the_content`: `$wp_embed->run_shortcode()` + `autoembed()` (after kses, so the trusted oEmbed iframe is kept), `do_blocks()` (facade, reusable blocks, Jetpack forms, shortcode blocks), `do_shortcode()`; it loads the GoFundMe `embed.js` (same file, deferred) when a `.gfm-embed` from gofundme.com is printed. performance.php: facade refactored into `sdc_youtube_facade_html()` / `sdc_youtube_facade_apply()` (same markup, every YouTube iframe), also runs in the Elementor editor (`sdc_yt_in_builder()`), and when oEmbed gives no iframe it builds the facade from the block's YouTube address (`sdc_youtube_parse_url()`: watch, youtu.be, shorts, live, embed), so a bare address is never shown as text. `sdc_embed_scripts_for_request()` enqueues the facade script when the page's post content or `_elementor_data` mentions YouTube, and in the Elementor preview (also `elementor/preview/enqueue_scripts`); GoFundMe script for Elementor-built pages whose data holds `gfm-embed`. elementor.css: kept sections and the Video widget keep 16:9 / 9:16 shapes even without block-library CSS. No autoplay before a click; thumbnail `loading="lazy"`; play button keeps its accessible label.
- **New widget: Video** (`video` in inc/elementor/registry.php, `SDC_EW_video` with script dependency, renderer `sdc_section_video()`): paste a YouTube address; caption, optional screen-reader name, shape (automatic: Shorts tall, others wide; or forced), width (full / narrow). Uses the same WordPress oEmbed and facade, so it looks like the block pages. The page builder maps a top-level YouTube embed block to this widget (`sdc_el_video_from_embed()`, inc/elementor/setup.php, carries address, caption and 9:16/16:9 class); embeds inside a kept section stay in place.
- **Audit of rebuilt pages** (content/blocks): My Story: 1 YouTube Short (in columns, kept section), Jetpack contact form, Stripe Dream Partner button. Speaking: no embeds or dynamic blocks. Podcasts: 7 YouTube embeds in groups (kept sections; `sd-video-card` / `sd-video-more`). Author Support: one Custom HTML placeholder for the Jetpack form (dynamic on the test site). Heaven on Earth: 3 YouTube embeds, GoFundMe Custom HTML (div + script), 3 reusable blocks (`wp:block`, core renders and auto-embeds them), details blocks, Stripe Dream Partner button. Give: `[sd_partner_progress]` shortcode block, details, 2 Stripe Dream Partner buttons. Contact: two patterns (Page header widget; contact pattern kept, with its Jetpack form and social links). No Vimeo, Jetpack slideshow, latest-posts, `[products]` or `[sd_book_filters]` on these pages. Stripe / Dream Partner buttons are static core/button markup: kses keeps href and label; unchanged unless their own words are edited (protected links are never offered for editing).
- Checks: `node scripts/check-theme.js` OK; `php -l` NOT run (no PHP runtime in the sandbox; manual review; CI runs PHP 8.0-8.3); `build-assets.js` and `build-theme-zip.sh` run; zip contains fresh .min files with the changes; no dev addresses in theme code.
- After uploading: "Build again" each page built with 1.21.x that has videos (My Story, Podcasts, Heaven on Earth), or keep them (kept sections now render correctly without rebuilding), then Elementor > Tools > Regenerate CSS & Data and clear Elementor's element cache.

## 2026-10-29 - Child theme 1.21.3: no gap above page banners
Agnes reported (screenshots, 29 Oct) an empty strip between the header and the banner on some pages (My Story), while others (Author Support) had none. Cause: `.page:not(.home) .sd-page-body { padding-block: clamp(3rem, 7vw, 4.5rem) }` (style.css). The 1.5.0 rule removed the top padding only when the content starts with `.sd-band`, not with a Cover banner (`sd-pagehead-cover`). Fix (style.css only): on pages that start with their own banner (`article.sd-has-banner`), the top padding is removed when the first block is full width (`.alignfull`, `.sd-pagehead-cover`, `.wp-block-cover`, `.sd-band`), and the bottom padding when the last block is a full-width band. Plain text pages (policies, pages with the theme's page header) keep their spacing so their text does not touch the banner or footer. No content, Stripe or link changes.

## 2026-10-29 - Child theme 1.21.2: page top banner keeps its photo and light words (Elementor)
Bug seen on the test site with 1.21.1: after "Build this page in Elementor" on Books (shop-for-books) the Page top banner lost its book-and-coffee photo (`assets/images/bible.jpg`) and the intro line was dark on the dark band. Presentation and page-building only, child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner or thank-you link touched; no page wording changed.
- **Where the photo and light words came from.** Every inner-page banner (Books, My Story, Speaking, Podcasts, Author Support, Heaven on Earth) is a Cover block with class `sd-pagehead-cover`: the photo is the Cover's `url` attribute and its `<img class="wp-block-cover__image-background">` (a theme photo in `assets/images/`, saved as a site-relative address), the shade is the theme's `.sd-pagehead-cover > .wp-block-cover__background` gradient (style.css, `!important`, whatever the Cover's dim value), the crop is `.sd-pagehead-cover .wp-block-cover__image-background { object-position: center 40% }`, and the words are light through `has-white-color` and the theme cover rules. Contact uses the Page header pattern (same Cover, bible photo). Give has no banner block (the theme band, give.jpg via `sdc_page_header_image()`). No featured image, Customizer value or page meta is involved.
- **Why it was lost.** The builder turned the Cover into the Page top banner widget, which prints the theme band `sdc_page_header()` (`.sd-pagehead`, `img.sd-pagehead__bg`, `p.sd-pagehead__intro`). On a normal page that band sits outside `.entry-content`; in the 1.21.1 Elementor full-width template it sits inside `.entry-content > .elementor`, where (1) Elementor's `.elementor img { height: auto; max-width: 100% }` beats `.sd-pagehead__bg { height: 100% }`, so the photo no longer fills the band, and (2) the reading-column rule `.page:not(.home) .entry-content p { color: var(--ink-2) }` beats `.sd-pagehead__intro { color: #f6ecd8 }`, so the intro turned dark. The conversion also copied only the Cover's `url` attribute (no Media Library ID check, no `<img>`/style fallback, no focal point), kept the old site address in Elementor data, and the Contact page's Page header pattern was converted without its photo (the widget then chose desk.jpg instead of bible.jpg).
- **Fix: conversion** (`sdc_el_banner_from_cover()`, `sdc_el_banner_photo_url()` in `inc/elementor/setup.php`): carries the Media Library ID (when it is an image) and address, else the Cover `<img>` src, else a `background-image` style; theme photos are re-addressed with `sdc_theme_image()` (works at any site address); the Cover's focal point, else the theme crop 50% 40%; shade "Normal" (none only for a Cover with no shade); text colour light; small heading, the one h1 (falls back to the first h2/h3), and the intro (`sd-lead`, else the first paragraph in the Cover). The Page header pattern (Contact) carries its photo only; its sample words are not copied, so the banner shows the page name and menu section.
- **Fix: Page top banner widget** (`inc/elementor/registry.php`, `sections.php`, `template-tags.php`): Photos panel now has the banner photo (empty = the page's usual photo), "Which part of the photo to show" (validated `NN% NN%`, `sdc_banner_position()`), "Shade over the photo" (normal, darker, lighter, none); Settings has "Text colour" (light by default, or dark on a pale band). `sdc_page_header()` takes an optional `$args` (extra `sd-` classes, focal point); the band keeps `sd-pagehead sd-pagehead--photo` and adds `sd-pagehead--el`, `sd-pagehead--light` or `sd-pagehead--dark-text`, `sd-pagehead--shade-*`. Still one h1.
- **Fix: CSS.** style.css "1.21.2 banner safety": `img.sd-pagehead__bg` always fills the band (absolute, 100% x 100%, cover, no radius) and the title, intro and breadcrumb stay light on any photo or light band, with selectors strong enough to beat Elementor and `.entry-content` rules; shade and dark-words variants. elementor.css: a banner kept as "Section from your page" keeps its Cover photo filling the band and light words. `sd-` classes only, no `!important` on bare elements (only the existing class-scoped eyebrow rule pattern). `button-safety.css` and the 1.21.1 Kit clean-up set no text colour on paragraphs (checked) and are unchanged.
- Checks: `node scripts/check-theme.js` OK; `php -l` NOT run (no PHP runtime in the sandbox; balance script + manual review; CI runs PHP 8.0-8.3); `build-assets.js` and `build-theme-zip.sh` run, zip contains fresh .min files with the new rules; no dev addresses in theme code.
- Pages already built with 1.21.1: open Appearance > Set up page editor and use "Build again" on each page (or set the banner photo in the widget's Photos panel), then Elementor > Tools > Regenerate CSS & Data.

## 2026-10-29 - Child theme 1.21.1: bug-fix release on top of 1.21.0 (Elementor)
Bugs seen on the test site with 1.21.0 (rolled back there by hand). Presentation only, child theme only; core plugin unchanged (0.4.4). No Stripe, Dream Partner or thank-you link touched.
- **Blank buttons site-wide (fixed).** `sdc_el_seed_kit()` (`inc/elementor/setup.php`) wrote `link_normal_color` (dark gold), `body_color`, `body_typography_*` (font + 19px), h1-h3 font families and `container_width` into the active Elementor Kit. Elementor prints Kit CSS on every page (body class `elementor-kit-N`), so every link turned dark gold, including the theme's dark gold anchor buttons (header Give button, call-to-action buttons): labels invisible. Seeding now writes only `system_colors`, `custom_colors` and `system_typography` (picker choices). `elementor_disable_color_schemes` / `elementor_disable_typography_schemes` unchanged.
- **One-time clean-up** `sdc_el_kit_cleanup_1211()` (admin_init, administrators only, option `sdc_el_kit_cleanup_1211`): removes those keys from the active Kit only where the stored value still equals what 1.21.0 seeded (hand-set values are kept; a `*_typography_typography` "custom" switch is removed only when nothing else in its group is left), moves pages built under 1.21.0 (template `template-full-width.php` + `_sdc_old_template` + Elementor edit mode) to the new full-width template, then clears Elementor's CSS cache. Waits while Elementor is off.
- **Narrow, squeezed Elementor pages (fixed).** The theme rule `.entry-content > * { max-width: 760px }` and the builder padding in `blocks.css` applied to Elementor's own wrapper, so every rebuilt section sat in a 760px column (cut-off hero heading, "downloa d" in the highlight cards). New page template `templates/sd-elementor-full-width.php` ("Elementor full width (Sylvia's Dream)"): theme header and footer (sticky header, phone bottom bar and cart drawer are printed by header.php/footer.php as before), no theme page header, no content column; falls back to `template-full-width.php` when Elementor is off. "Build this page in Elementor" sets it (constant `SDC_EL_FULL_TEMPLATE`) and still stores the previous `_wp_page_template` in `_sdc_old_template`, so "Use old version" restores it. `page.php` uses it for Elementor pages too. Body class `sd-template-elementor`. One h1 rule kept (the banner widget carries the h1; no theme page header is printed).
- `assets/css/elementor.css`: on `.sd-elementor-page` the content column, Elementor's wrapper and its top-level sections have no max-width, margin or padding; Sylvia's Dream widgets have no widget spacing; their bands (hero, Heaven on Earth band, Dream Partners, newsletter, strip, sections) are full bleed with inner content boxed by `.sd-wrap` at `--max`; the promo and book-showcase `.sd-home-band` get the same padding and background as the block version. Elementor style now loads after `elementor-frontend`.
- **Button safety rule** `assets/css/button-safety.css` (new; loaded last, after the shop, blocks, Elementor and Kit styles): restates the designed colours of `.sd-btn` and `--ghost` / `--light`, the header Give button, `.wp-block-button__link` / `.wp-element-button` (outline style kept), WooCommerce `.button` / add to cart / checkout / place order / block buttons, cart drawer buttons and the Sylvia's Dream widget buttons, with an `html body` + element prefix: enough to beat any Kit selector, while every contextual theme rule (one more class) still wins. Theme classes only, no bare `a` selector, no `!important`. Switch: `sdc_perf_feature` key `button_safety` (default on).
- Checks: `node scripts/check-theme.js` OK; `php -l` NOT run (no PHP runtime in the sandbox; balance script + manual review, CI runs PHP 8.0-8.3); `build-assets.js` and `build-theme-zip.sh` run, zip contains fresh .min files.

## 2026-10-29 - Child theme 1.21.0: whole site editable in Elementor (optional)
Requested by Agnes (29 Oct). Presentation only, in the child theme; the core plugin is unchanged (0.4.4). Stripe, Dream Partner and thank-you/download links are untouched: widgets only display links, never rewrite them. WooCommerce shop, product pages, cart drawer and checkout are unchanged. Everything works the same without Elementor or Redux.
- Sylvia's Dream Theme Options (`inc/theme-options.php`, Appearance menu, option `sdc_options`): uses the free Redux Framework when active, otherwise a built-in screen (Settings API). Header/footer template for the whole site, sticky header, brand colours (defaults = design tokens), content width, extra CSS, simple editor screen, dashboard guide box, and the contact email, social links, tagline and Give button, which stay the existing Customizer settings (read from and written back to `sdc_get()`), so nothing already set is lost.
- Elementor header and footer (`inc/elementor/builder.php`): site-wide choice, per-page choice (Elementor Page settings and a "Header and footer" box in the editor: website setting / built in / hide / a template), safe fallback to the built-in header and footer when nothing is chosen, Elementor is off or the template is missing, unpublished, broken or empty; Elementor Pro Theme Builder locations still win. Built-in header and footer moved unchanged to `template-parts/site-header.php` and `template-parts/site-footer.php`; the phone bottom bar, cart drawer and `wp_footer()` stay in `footer.php` in every case. Elementor header templates are sticky (wrapper on `<body>`).
- 25 widgets in a "Sylvia's Dream" panel category (`inc/elementor/registry.php`, `widgets.php`, `widget-base.php`, `sections.php`): Home welcome banner, Highlights strip, Featured books (WooCommerce, random/featured/newest/A-Z/price order), Meet Sylvia, Heaven on Earth band, Dream Partners (with `[sd_partner_progress]`), Latest devotionals, Reader reviews, Newsletter sign-up, Author Support invitation, Book showcase with QR code, Books page search/topics/grid (`[sd_book_filters]` + `[products]`), Page top banner, Keep exploring, Section from your page, Site header (full header with mega menu and mobile drawer), Site footer, Logo, Menu, Social icons, Buy ebook button (reads the product's "Buy ebook link (Stripe)" field), Amazon/Kindle button, Contact form (renders the existing Jetpack form from the Contact page), Button, Dream Partner progress bar. Every widget has Texts, Photos, Links and buttons, Settings, and Style (Colours and text, Buttons, Space and background) panels with plain-English labels and help; defaults are the current Customizer/pattern wording.
- "Section from your page" keeps an existing block section byte for byte (kses-filtered, rendered with `do_blocks()`), lists its words and pictures for editing, and never makes payment, Dream Partner or download button labels or any link editable.
- Appearance > Set up page editor (`inc/elementor/setup.php`): install/activate Elementor and Redux from wordpress.org, create the Elementor default Kit if missing (also an admin notice) and seed its colours and fonts from theme.json, create starter header/footer templates, and "Build this page in Elementor" for Home, Books, My Story, Speaking, Podcasts, Author Support, Heaven on Earth, Give and Contact (the Journal stays the posts page). Building forces a revision first, never runs without an administrator clicking, and "Use old version" switches back. admin-post handlers with nonce + capability checks only (SECURITY-AUDIT S15).
- Simplicity: Dashboard box "How to edit your website"; for non-administrators the Elementor panel hides Advanced, Pro and WordPress widget groups and adverts and uses larger text (switch: Theme Options or filter `sdc_el_simple_editor`). Whole layer switch: filter `sdc_elementor_layer`.
- Pages built with Elementor render full width without the theme page header (`page.php`, `template-full-width.php`, `front-page.php`). New `assets/css/elementor.css` (loaded only with Elementor).
- Docs: `docs/ELEMENTOR-EDITING-GUIDE.md` (plain English for Sylvia), ARCHITECTURE.md section 14, HANDOFF, OPEN-ITEMS, DECISIONS, PROGRESS-LOG, SECURITY-AUDIT S15, README badges.
- Checks: `node scripts/check-theme.js` OK; no PHP runtime could be installed in the sandbox (no root, no internet), so `php -l` was NOT run: every PHP file was checked with a bracket/string/alt-syntax balance script and reviewed by hand; CI runs `php -l` on 8.0-8.3. `build-assets.js` run before the zip.

## 2026-10-29 - Child theme 1.20.0: Journal redesign, side cart drawer, checkout polish, buy-box button fix
Presentation only. Post and product content, Stripe links, Dream Partner links and payment gateways are untouched; products stay Draft.
- Journal (posts page, category/tag/date archives, single posts): new `inc/journal.php` and `assets/css/journal.css` (loaded only on Journal views; body class `sd-journal`). Index: latest post as a hero on the first page, card grid (featured image or the brand placeholder `assets/images/journal-placeholder.svg`, never a broken image), topic pill, date, reading time (200 words/min), excerpt, topic chips (All + categories with posts, "Uncategorized" hidden) and numbered pagination. Single: light hero header (breadcrumb Home > Journal > topic, topic pill, title, author, date, reading time), featured image with caption, 68ch text column with styled headings, quotes, lists, images and captions; share links (Facebook, X, WhatsApp, email; plain share URLs, no scripts) and a Follow on Facebook link (Customizer Facebook URL, else https://www.facebook.com/sylviasdream); author box (author's WordPress Biographical Info, else the existing Customizer "Meet Sylvia" text, omitted when both are empty); previous / next with thumbnails; 3 related posts from the same topic; books + newsletter call to action reusing the Customizer Featured books / Newsletter wording and the Jetpack Subscribe block (Contact button fallback).
- Side cart drawer: new `inc/cart-drawer.php` and `assets/js/cart-drawer.js`. Opens after AJAX add to cart (WooCommerce archive buttons, other shop cards, and the single book page form) and from the header cart icon. Shows cover, title, eBook label, price, remove, subtotal, eBook "no shipping" note, View cart and Checkout, secure-payment line; empty state links to the Books page. Dialog with focus trap, Escape, backdrop close, focus return, scroll lock, live status message; works without JavaScript (plain links). Uses only WooCommerce's own wc-ajax endpoints (add_to_cart, remove_from_cart, get_refreshed_fragments) and the cart fragments filter; no custom AJAX handler. Not shown on Cart and Checkout. Respects "Redirect to the cart page after successful addition". Switches: Customizer checkbox, filters `sdc_cart_drawer_enabled`, `sdc_single_ajax_add_to_cart`.
- Cart, checkout and order received (classic shortcodes): new `inc/checkout.php`. eBook-only carts ask only for first name, last name, email (with "receipt and download link" note) and country; no order notes; heading "Your details" (switch: Customizer, filter `sdc_checkout_short_form`). Trust row (secure payment, instant download) under cart totals and the order summary. Cart page two-column with sticky totals card; checkout details card left and sticky order summary card right; clearer fields. Order received: green "Your eBook is ready" note for paid orders with downloads, downloads box highlighted; My account > Downloads table styled, phone layout stacked.
- Bug: product page buy box "Buy paperback on Amazon" rendered about 220px tall (the old `flex: 1 1 220px` basis became a height inside the 1.19.3 column layout). All buy-box buttons now the normal 48px+ height; Add to cart matches them.
- New Customizer fields (Shop and book pages): cart drawer on/off, drawer eBook note, short eBook checkout on/off, trust notes, order-received download note. Header cart link gains `aria-controls` / `aria-haspopup`.
- Checks: `node scripts/check-theme.js` OK; PHP not available in the sandbox (bracket/string balance review of every changed PHP file, manual review); `node scripts/build-assets.js` run before the zip.

## 2026-10-27 - Core plugin 0.4.1: QR code for two-factor setup
- Two-factor setup (Users > Profile) now shows a scannable QR code of the `otpauth://` address for Google Authenticator, Microsoft Authenticator, Authy or similar. The base32 key and the "open in your authenticator app" link stay as a fallback.
- The QR code is made on this server as inline SVG: new `inc/qr-svg.php` (`sd_core_qr_svg( $text, $size_px )`, `sd_core_qr_matrix()`, `sd_core_qr_kses()`), byte mode, error correction M, automatic version 1-40, all 8 masks with penalty scoring, 4-module quiet zone, dark #2B2116 on white, one `<path>`, `shape-rendering="crispEdges"`, `role="img"` with aria-label "QR code for your authenticator app". No external service, CDN or third-party request.
- Encoder: new `inc/lib/qrcode.php`, a namespaced (`SylviasDreamCore\QR`) port of the MIT-licensed qrcode-generator by Kazuhiko Arase (PHP and JS versions), licence in `inc/lib/qrcode-LICENSE.txt`. Loaded only when a QR code is drawn; any failure returns '' and the key is shown alone.
- Shown only to the profile owner while setup is pending (never after setup, never on another user's profile). Filter `sd_core_2fa_show_qr` (return false to hide it).
- Tests: PHP files parsed with glayzzle php-parser (PHP 8 mode): 0 errors. JS reference (library `js/dist/qrcode.js`) and the PHP port (executed with a small php-parser AST interpreter, since no PHP runtime was available) produced identical module matrices for 10 inputs (versions 1, 2, 8, 10, 11, 15, including a realistic otpauth URI); all 10 PHP SVGs and all 10 JS PNGs decoded with OpenCV back to the exact input. RS block and alignment tables compared programmatically with the JS source: identical. Still to do on dev: scan with a real phone and run `php -l` / CI.

## 2026-10-27 - Core plugin 0.4.0: branded sign-in, two-factor authentication, admin branding
Every new module is switchable with `SD_SECURITY_DISABLE` / the `sd_core_security_feature` filter (keys below). Payments, Stripe, Dream Partner and thank-you links are untouched; products stay Draft.
- New `inc/login.php` (key `login_brand`): split-screen sign-in page in the brand colours. Left (960px and wider): photo (`assets/login-photo.webp`, compressed copy of the theme's mission photo, 115 KB) with dark overlay, "Sylvia's Dream Ministry", "Author & ministry team" pill, "Sharing hope, one page at a time.", one sentence, three check points, "Bringing Heaven Closer to Earth". Right: custom logo (or site name in serif), "Welcome back", white card, show/hide password, Remember me, full-width "Log in", Lost your password?, Back to Sylvia's Dream, Privacy Policy (when set), and a lock note whose minutes come from the real login limit. Lost password, reset password, check email and the verification-code screen use the same design. Title "Sign in | Sylvia's Dream". All text filterable (`sd_core_login_texts`). Uses the theme's existing font stylesheet only; no new third-party requests.
- New `inc/two-factor.php` (key `two_factor`; emergency `define( 'SD_2FA_DISABLE', true );`): optional TOTP two-factor authentication (RFC 6238, pure PHP) from Users > Profile; setup key and otpauth link (no QR image), code required to switch on, 8 hashed one-time recovery codes shown once, password and code required to switch off; branded code screen after the password (no auth cookie until the code is right; 5-minute token, 5 attempts, per-IP limit; Remember me kept); administrator reminder notice; administrators can reset another user's 2FA.
- New `inc/auth-hardening.php`: one generic message for wrong username/email/password, and the normal "check your email" result for unknown accounts on lost password, on wp-login.php and WooCommerce My account (key `login_errors`); Application Passwords for administrators only (`app_passwords`); other sessions ended when a password changes (`session_cleanup`).
- New `inc/admin-brand.php` (key `admin_brand`): "Sylvia's Dream" admin colour scheme (default for new users only), footer "Sylvia's Dream Ministry website · Built and supported by Pimofy Digital" (WordPress version kept), Welcome dashboard widget with quick links, WordPress logo menu hidden for non-administrators.
- Docs: `SECURITY-AUDIT.md` (S12-S14, controls, handler review), `ARCHITECTURE.md` sections 7.1-7.4, README (2FA how-to), `docs/wp-config-sample-additions.php` (`SD_2FA_DISABLE`), plugin readme. PHP syntax checked with php-parser (PHP 8 mode): 0 errors.

## 2026-10-27 - Child theme 1.18.0: book pages matched to the approved prototype
Shop, topic (product category) and single book pages now follow the approved prototype (`prototype/index.html`, also `SylviasDream_Ready_Prototype.html` in the Town library). Everything shown comes from WooCommerce product data or Customizer fields; no book text or price is written into the theme. Payments, Stripe, Dream Partner and thank-you/download links are untouched; products stay Draft.
- Books grid (prototype `.books` / `.book`): 2 columns on phones, 3 from 720px, 4 from 1001px; cover max 290px with the lift-on-hover; title, optional subtitle (2 lines), format pills, then a topic / price row (stacks under 420px); add-to-cart button kept. Books that cannot be bought yet show "View the book".
- Search and topic chips (prototype `.searchbar` / `.filters`): book search (searches products only) and "All + topics" chips from the product categories (Uncategorized hidden; current topic marked with `aria-current`); one swipeable row on phones; 48px targets. Shown on the shop, topic and book-search pages, and on the Books page through the new `[sd_book_filters]` shortcode (added to `content/blocks/books.html` above `[products]`; paste the page again on dev to see it).
- Single book (prototype `.product` / `.buybox`): topic pill linking to the topic page, title, italic subtitle, short description, then a buy box with "eBook price" (downloadable books) or "Price", the price, a currency note (shop currency code), formats, add to cart, Amazon buttons and a download note; Editions pills; description lists shown as gold check lists; new "Book details" table (the product's visible attributes, plus weight/size for print); "You may also like" heading left-aligned. Cover 280px on tablets, 240px on phones.
- Product edit screen, General tab: new fields Subtitle, Amazon paperback, Amazon hardcover and Kindle links (only amazon.* / amzn.* addresses are saved; blank hides the button). Subtitle also read from an attribute named Subtitle; editions from an attribute named Edition(s) or Language(s).
- Customizer > Sylvia's Dream > Shop and book pages: book search placeholder, note under the grid (blank by default), price note (`%s` = currency) and download note (blank hides each).
- Not reproduced (needs Sylvia's content): reader reviews block ("What readers are saying"), the "This book is for you if" list as a separate field (it is styled when written as a list in the description), the translations note under the grid (Customizer field left blank), and the per-format radio choice (each format would need its own product or variation and price).

## 2026-10-27 - Child theme 1.17.0, core plugin 0.3.0: security, preview mode, speed, sharing image
Core plugin 0.3.0
- New `inc/security.php` (hardening, every feature switchable with `SD_SECURITY_DISABLE` or the `sd_core_security_feature` filter): security headers (nosniff, Referrer-Policy, X-Frame-Options SAMEORIGIN, Permissions-Policy, HSTS only over HTTPS), a Content-Security-Policy in Report-Only mode (blocks nothing, so YouTube, Jetpack, Stripe, PayPal and GoFundMe keep working), login limit (5 failed attempts per 15 minutes per IP), password-reset and comment rate limits, session length 8 hours (7 days with Remember me), XML-RPC and pingbacks off, `/wp/v2/users` hidden from visitors, `?author=N` and author archives redirected for visitors, no user sitemap or oEmbed author URL, WordPress version removed, REST CORS header sent for the site's own origin only, HTTP to HTTPS front-end redirect (proxy-aware, no loops), minimum password length 12 (profile, reset, WooCommerce account), upload types limited to images, PDF, EPUB, DOCX, MP3/M4A, MP4, and SVG refused.
- New `inc/preview.php`: reviewer preview mode, only when wp-config sets `define( 'SD_PREVIEW_MODE', true );` (dev only). Signed-in users with `edit_posts` or `sd_reviewer` see Draft books in the shop, categories, search, product blocks and shortcodes, home page and Books mega menu, and can open Draft product pages. Visitors never see drafts; Draft products can never be bought (purchasable off and add-to-cart refused); preview pages are noindex. Product statuses are never changed.
- Sharing: default 1200 x 630 image `assets/og-default.jpg` (wordmark and the theme's default tagline "Author · Speaker · Missionary") for every page without its own image, replaceable in Settings > Sylvia's Dream > Default sharing image; `og:image:width`, `og:image:height`, `og:image:alt`, Twitter title/description/image tags, `summary_large_image`; tagline as the last description fallback; archive, category and posts-page tags. Book pages still share their cover (filter `sd_core_og_use_content_image`).
- Fix: JSON-LD is printed with `JSON_HEX_TAG` so "</script>" written (or entity-encoded) in a title, excerpt or product description can no longer break out of the script tag.
- Redirects: request path sanitised with `esc_url_raw`; redirect targets must be site-relative paths.

Child theme 1.17.0
- New `inc/performance.php` (filter `sdc_perf_feature` switches each part): minified CSS/JS used when built and up to date (`scripts/build-assets.js`, run by `build-theme-zip.sh`; falls back to the source; `SCRIPT_DEBUG` loads the source), emoji script removed, brand font stylesheet and the LCP image (home hero cover or page header photo) preloaded with `fetchpriority="high"`, `decoding="async"` on content images, click-to-play YouTube facade (original iframe kept in `<noscript>`, `assets/js/yt-facade.js`), `comment-reply` async and WooCommerce order-attribution scripts deferred, WooCommerce and WC Blocks stylesheets skipped on pages with no shop content (cart, checkout, account, product, shop, Books page, home and search always keep them).
- Page header photo now has width, height and srcset (no layout shift, smaller file on phones).
- Home and Books mega menu product lists read their statuses from `sdc_product_statuses()` (always "publish" unless preview mode is on).
- Fixes: language boot script JSON is hex-escaped; alt text containing "$1" or a backslash is no longer read as a regex back-reference (`inc/cover-alt.php`); submenu chevron printed through `wp_kses()`.
- Clean-up: Google Fonts URL defined once (`sdc_google_fonts_url()`), formatting aligned, stale `functions.php` version constant (1.16.3 vs style.css 1.16.5) corrected to 1.17.0.

Repo
- `scripts/build-assets.js` (no dependencies), `.min.*` files git-ignored and shipped in zips only. `docs/wp-config-sample-additions.php` lists optional constants. `SECURITY-AUDIT.md` updated.

## 2026-10-26 - Child theme 1.16.3: slideshow alt text
- Jetpack slideshow and gallery images with an empty alt now show the alt text saved in the Media Library (Heaven on Earth slideshows kept `alt=""` in their saved block data).

## 2026-10-26 - Child theme 1.16.2, core plugin 0.2.1
- 23 images on Heaven on Earth, Give, Grace for the Journey and the latest posts now have saved alt text in the Media Library (factual, no names; listed in `docs/ALT-TEXT-AND-SEO-AUDIT.md`).
- Theme: an image block with an empty alt now shows the alt text saved in the Media Library (WordPress does not copy it into blocks already on a page).
- Core plugin: share image addresses are always absolute (My Story's og:image was a relative path).

## 2026-10-26 - Core plugin 0.2.0: social sharing tags and page structured data
- `inc/social.php`: Open Graph and Twitter card tags (title, description, image, URL) on the home page, pages and posts, so shared links show a picture and text. Skipped automatically when Jetpack, Yoast SEO, Rank Math or SEOPress already print them (likely on live with Jetpack).
- Structured data: BlogPosting on posts, WebPage plus BreadcrumbList on pages (added to the existing graph; Home keeps Person, WebSite, Organization).
- Descriptions are never invented: the page excerpt, else the first sentence(s) of the page's own text (160 characters). Images: featured image, else the first image on the page, else the site icon.

## 2026-10-26 - Child theme 1.16.1: automatic alt text for book covers
- `inc/cover-alt.php`: a book-cover image block (`sd-book-cover`) or a WooCommerce product image with no alt text now reads "Book cover of <title> by Sylvia Suhr", using the page or product name already on the site. Alt text set in the Media Library or the block always wins.

## 2026-10-26 - Child theme 1.16.0: redesign handoff, first pass
- Colours aligned with the visual system in `docs/REDESIGN-HANDOFF.docx`: ink #231B14, gold action #775014 (darker, better contrast for buttons and links), gold accent #C18B2D, cream #FCFAF5, cream tint #F4EDDF. Updated in `style.css`, `theme.json` (editor palette), `blocks.css`, `editor.css` and the drawer icons.
- Home hero photo now loads first (`fetchpriority="high"`, never lazy), for a faster first screen (LCP).
- Repo: `prototype/index.html` replaced with the latest prototype (honest "preview only" messages instead of fake success); handoff document saved as `docs/REDESIGN-HANDOFF.docx`; checklist as `docs/LAUNCH-QA-CHECKLIST.md`.
- Not changed on purpose: the handoff suggests a "More" item in the phone bar; it stays out because the header menu button already opens the menu (Moses, 26 Oct).

## 2026-10-26 - Child theme 1.15.0: home hero right side
- The empty right side of the home hero now shows three of Sylvia's book covers (From Fear to Freedom, One Life, SENT), fanned with soft shadows and a warm glow, each linking to its book page. Covers are read from the book pages' own cover images (`inc/hero-books.php`, filter `sdc_hero_book_pages`), so it works on live without media IDs. Wide screens (1100px and up) only; phones and tablets keep the text-only hero. No wording added (links carry the book titles as their accessible names).

## 2026-10-26 - Child theme 1.14.1: phone hero tighter
- Phones: hero spacing and type scale with screen height so the eyebrow, title, intro, quote and both buttons fit above the bottom bar, short phones included; the dev-only shop preview notice is a slim line on phones. No wording changed.

## 2026-10-26 - Child theme 1.14.0: header balanced; hero fits one screen
- Header (desktop): three equal zones (logo | menu | actions) so the menu sits on the true centre line; quieter menu items with a short gold underline for hover and the current page instead of the filled pill; search, cart and Give all 44px tall, Give as a pill with a soft shadow.
- Home hero, laptops and up (13" 1366x768 included): height = screen minus utility bar and header, so the whole hero, buttons included, fits without scrolling; spacing and type scale with screen height so short screens stay balanced.
- Home hero, phones: fills the space between the header and the bottom bar; tighter spacing, smaller title, the two buttons side by side. No wording changed.
- Fix: earlier hero type sizes were overridden by blocks.css (loaded later); the new rules carry enough weight to apply.

## 2026-10-26 - Child theme 1.13.1: hero corner
- Home hero: a rounded corner still showed at the top right. The hero photo and shade layers (and the containers around the hero on Home) now have square corners and fill the hero edge to edge.

## 2026-10-26 - Child theme 1.13.0: home hero balanced
- Home hero (the top "slider"): full bleed with square edges; height fits the first screen so the buttons are in view on laptops (560-760px); stronger left shade fading to the photo on the right; eyebrow with a gold rule; title, intro and quote on balanced line lengths; 54px pill buttons, the outline one on frosted glass; soft fade at the foot. Phones unchanged. No wording changed.

## 2026-10-26 - Child theme 1.12.0: Browse by topic as the prototype; docked phone bar
- Books > Browse by topic: product-category topics now show even while they have no published books, as in prototype v4 (Christian Living, Memoir, Healing & Faith, Missions, Fiction, Children, Devotionals, For Writers, Coming Soon, then All books). Only "Uncategorized" stays hidden. This reverses the 1.8.4 "hide empty categories" rule at Moses's request (26 Oct); "Coming soon" is back because the prototype shows it.
- Dev menu (Appearance > Menus, Primary): Browse by topic reordered to the prototype; From Fear to Freedom and SENT taken out of that group (still under All books and the Books page).
- Phone bottom bar: docked to the bottom edge instead of floating. Full width, hairline top border, light shadow, sentence-case labels, a short gold bar marks the current page, Give shown as a gold icon disc.

## 2026-10-26 - Child theme 1.11.1: button text contrast
- Bold text inside buttons (for example "Download 7 Days to Trusting God with Your Journey" on Your Free Gift) took the general dark-ink colour for bold text and was hard to read on the gold button. Bold, italic and span text inside buttons and file buttons now keeps the button's own text colour.

## 2026-10-26 - Child theme 1.11.0: polish on every page
- `about.css` now loads on every ordinary page and on the Journal (posts page), instead of a list of slugs. Left out on purpose: Home (its own design) and the WooCommerce Shop, Cart, Checkout and My account pages. Opt a page out with the `sdc_polish_page` filter. Styling only; no wording changed.
- Newly covered (published on dev, 26 Oct): Shop For Books; book pages (One Life, SENT, From Fear to Freedom x2, From Chance to Choice x2, The Hidden Key, How to Find the Real You x2, The King's Way, Guard Your Heart, Learning to Recognise God's Voice, When the Word Becomes Life, Wisdom for Soul-Winning, Fast Forward to Success, Manifesting Miracles Now, Angelique, Angelique Finds Her Light, All Shall Be Well); free and download pages (Free Downloads, Free ebook, Free Resource for Mission Training, Free Sample How to Find the Real You, Your Free Gift, When the Word Becomes Life Download); the 14 thank-you pages; Privacy Policy, Terms of Sale, Refund Policy; You are deeply loved by God; TO ENSURE YOU END UP GOING TO HEAVEN; the older Sylvia's Dream page (5022); Journal.
- New rules for older and long-text pages: 760px reading width, heading spacing, quotes and tables as cards, rounded images (book covers keep their shape), file-download blocks as a card with a pill button, calmer book-hero spacing. Journal cards share the Grace for the Journey card style.

## 2026-10-26 - Child theme 1.10.1: fixes from the 1.10.0 check
- Heaven on Earth: the third video ("Jesse's Mission") was invisible on desktop. In a three-video grid the last player kept `justify-self: center` from the odd-video rule and shrank to zero width; it now stretches to fill its column (`style.css`, affects any three-video grid).
- Give: the buttons in the four monthly amount tiles now sit at the foot of each tile, so they line up whatever the text length.

## 2026-10-26 - Child theme 1.10.0: Give, Heaven on Earth, Kenya manual, Contact, Grace for the Journey
- The About-pages stylesheet (`assets/css/about.css`) now also loads on Give, Heaven on Earth, Kenya Ministry Training Manual, Contact and Grace for the Journey, so they share the same banner, section rhythm, cards and forms. Each of these pages also gets a `sd-p-<slug>` body class for page-level styling. Styling only; no wording changed.
- Give: raised giving box, amount tiles with hover state, goal card with gold top edge, rounded impact tiles. FAQ accordions on Give, Heaven on Earth and Contact as clean white rows, highlighted when open.
- Kenya manual: book cover kept to a sensible size with a soft shadow; download card centred with a gold top edge.
- Heaven on Earth: callout with a gold left edge; monthly amount cards centred; GoFundMe widget no longer sits in a full-width white slab; rounded slideshow.
- Grace for the Journey: devotional cards with even image crops, tidier titles and excerpts trimmed to four lines; the sign-up text and image below keep a readable width.
- Contact: rounded form card. Card headings stay left-aligned except the four monthly amount cards, which stay centred.

## 2026-10-26 - Child theme 1.9.2: More videos layout
- The 1.9.1 "three, then a centred two" layout did not apply on dev, where the five players sit inside a nested `.sd-video-grid` (display: contents) and kept the older `grid-column: auto` rule, so all five fell into one row. The layout now targets those players too.

## 2026-10-26 - Child theme 1.9.1: About pages fixes from the page printouts
- Card headings on Speaking, Author Support and My Story all left-aligned (short ones had looked centred, wrapped ones left).
- Space between paragraphs inside cards (Author Support service cards ran together).
- Podcasts "About the interview": the band nested inside More videos is now a white card with normal padding, text top-aligned, no empty slab.
- More videos: on wide screens the last row of two players is centred under the three above.

## 2026-10-26 - Child theme 1.9.0: About pages polish
- New `assets/css/about.css`, loaded only on My Story, Invite Sylvia to speak, Podcasts & Videos and Author Support (body class `sd-about`, slugs filterable with `sdc_about_page_slugs`). Layout and styling only; no wording added or changed.
- Banner: deeper shade, gold rule before the eyebrow, balanced title, larger intro. Sections: steadier spacing, alternating cream / white / warm bands, larger balanced headings with a short gold rule under centred titles, 66-character reading width in split sections, 52px buttons (full width on phones).
- Cards: rounded, softer shadow, gold top accent and lift on hover (off on phones and with reduced motion); numbered story cards get ink circle badges; "Ideal for" lines become a gold-edged callout.
- My Story: framed monogram card, milestone timeline as connected cards, stats centred with a gold top border, large decorative quote marks on quote bands. `my-story.html`: monogram line "Sylvia's portrait here" (placeholder) now shows "Sylvia Suhr".
- Podcasts: video cards framed in white with rounded players; More videos grid as framed tiles; YouTube note as a quiet info line. Speaking: formats checklist as a card. Forms: larger fields, clear focus ring, pill send button; Author Support enquiry sits in a raised card.

## 2026-10-26 - Child theme 1.8.6: phone QA fix
- PHONE-QA-v4-NAV run on dev (Customizer Mobile preview, theme 1.8.5): 12 pass, 1 fail, 6 need a real phone. Fail #9: Books drawer links sat two per row. Phones (760px and below) now stack them in one full-width column with 48px tap height; tablets keep two columns.

## 2026-10-26 - Child theme 1.8.5: phone bottom bar
- Bottom bar on phones is now Home, Books, Ministry, Give. "More" removed (the header menu button already opens the menu); its script removed from `nav.js` and its button from `inc/navigation.php`.
- New look (Moses's request, reference: cisternofhopefoundation.org): floating rounded bar with even side gaps and a soft shadow, four equal columns, icon and label centred on one axis, uppercase labels, active page tinted, Give as a filled gold-dark pill. Very small phones (360px and below) get tighter spacing. Customizer label and docs updated.

## 2026-10-26 - Block validation fixes (content files only, theme stays 1.8.4)
- `content/blocks/author-support.html` and `content/blocks/heaven-on-earth.html`: the `<!-- KEEP: paste the existing Jetpack ... block here -->` placeholders sat loose inside a group or column, so the editor flagged those blocks as invalid. Each placeholder is now wrapped in its own Custom HTML block; the wording of the pages is unchanged. `docs/hoe-segments/README.md` updated to match.
- Gutenberg validator (@wordpress/blocks + block-library under jsdom): all 16 files in `content/blocks/` pass.

## 2026-10-26 - Child theme 1.8.4: Priority 1 clean-up
- Book covers: `book-one-life.html` uses dev media 6604 (`2026/10/one-life-683x1024.png`, was a guessed URL); `book-sent.html` uses media 6605 (`2026/10/sent-683x1024.png`); `book-from-fear-to-freedom.html` uses media 6603 (`2026/10/from-fear-to-freedom.png`). Each image block now carries its media ID.
- Menus: product-category links are hidden on the front end when the category is WooCommerce's default "Uncategorized" or has no published products (`sdc_hide_empty_product_cat_items` in `inc/woocommerce.php`). On dev this hides "Coming soon" (item 6492) and "Uncategorized" (item 6499) under Books > Browse by topic; "Coming soon" returns by itself once a published book is filed under it. Appearance > Menus is unchanged.
- 404 page: "Browse the books" always links to the same Books page as the menu (Customizer "Books page link", default `/shop-for-books/`), with or without WooCommerce.
- Fix (f859bfe): the cover image blocks in the three book files had `width`/`height` on the `<img>` with no matching block attributes, so the editor flagged them as invalid. Removed; all three pages re-applied on dev with no warning.
- Footer widgets: both theme widget areas were already empty on dev; the leftover default widgets (Search, Recent Posts, Recent Comments) sat in Inactive widgets.

## 2026-10-26 - One Life book layout
- `content/blocks/book-one-life.html`: One Life in the same book-page layout as SENT and From Fear to Freedom, using Sylvia's wording only. Not yet applied on dev.

## 2026-10-26 - Child theme 1.8.3: menu fixes
- Language links in menus: a custom link whose URL ends in `#lang-fr`, `#lang-es`, `#lang-id` (or `#lang-en`) switches the whole site to that language, the same as the language selector. Labels stay in their own language; the current language is marked with a tick. A shared address ending in `#lang-fr` opens the page in French.
- Dev menu: Books > Other languages now lists Français, Español and Bahasa Indonesia (language links). From Fear to Freedom and SENT, which had been sitting under Other languages, moved to their proper place with the other books. Ministry now includes Kenya Ministry Training Manual (Agnes, 26 Oct).

## 2026-10-26 - Child theme 1.7.0: About pages to the approved prototype

- Podcasts and Videos rebuilt (content/blocks/podcasts.html): banner "Listen and watch", two featured video cards with captions, note, grid of more videos, Invite Sylvia speaking promo.
- Invite Sylvia to speak (speaking.html): banner, "Messages Sylvia shares" cards with line icons, "In person or online" checklist beside a captioned photo.
- Author Support (author-support.html): banner "Helping Authors Take Their Manuscripts from Draft to Market", intro, three service cards with icons (wording unchanged), "Your Book Matters" split, enquiry form card.
- Theme: line-icon set for cards, video cards/grid, note style; My Story milestone titles gold; stat cards three across from tablets.

## 2026-10-26 - Child theme 1.6.3: My Story to the approved prototype

- content/blocks/my-story.html rebuilt to the client-approved prototype: banner, story with portrait card, Milestones timeline beside a captioned photo, stats and Invite Sylvia to speak. New timeline, photo-caption and stat styles.

## 2026-10-26 - Child theme 1.6.1-1.6.2, parent theme 1.0.1

- 1.6.1: "Explore Sylvia's Books" card on Home and Books: link to books.sylviasdream.com (new tab), wording from the showcase site, crisp SVG QR code in a frame ("Scan with your phone camera"), QR hidden on phones.
- 1.6.2: showcase button "Visit the book showcase" on one line; Books page banner restored ("The bookshop" / "Books by Sylvia Suhr").
- Both themes ship a screenshot.png, so Appearance > Themes shows the design. Parent theme 1.0.1 (screenshot only).

## 2026-10-26 - Child theme 1.6.0, core plugin 0.1.2

- Theme 1.6.0: header menu button back on phones; drawer submenus redesigned (white panel, icon tiles with title and description, Books groups as two-column chips with an "All books" button); footer centred on phones with Books and Ministry side by side.
- Core 0.1.2: version constant matches the plugin header (was 0.1.0 vs 0.1.1); published books with a price carry an Offer (price, currency, availability), plus `inLanguage` and a stable `@id` in the Book structured data.
- Docs: Kenya manual stays published (DECISIONS); host cPanel licence guide (`docs/HOST-CPANEL-LICENCE.md`).

## 2026-10-26 - Child theme 1.5.6-1.5.7 and repository standards

- 1.5.6: responsive fixes from the cross-check (Books CTA strip readable, Podcasts odd video centred with equal 16:9 frames, Author Support artwork not cropped, odd last card spans the row at tablet), phone polish (bottom bar More replaces the header menu button, compact utility bar).
- 1.5.7: tablets (601-760px) keep the header menu button.
- Repository brought to the Pimofy standard used on cisternofhopefoundation, dckabeten.org and smilecommunitycentre.org: ARCHITECTURE-ESSENTIALS, ARCHITECTURE, PRD, SECURITY, SECURITY-AUDIT, CONTRIBUTING, docs/KNOWN-LIMITATIONS, .gitignore, Dependabot, scripts/build-theme-zip.sh; README status, badges, quality gate and docs index updated.

## 2026-10-25 - Child theme 1.5.3-1.5.5: Home sections and Books "Start here"

- 1.5.3: Home gains Latest from Sylvia (3 newest devotionals), Have a book on your heart? (Author Support), Meet Sylvia photo note and "One Life: the memoir" button, "Become a Dream Partner" in the Heaven on Earth band, gold newsletter card (Contact fallback while no sign-up form renders). Dream Partners kept.
- 1.5.4: Books mega "Start here" shows the prototype's three CSS covers (The Report of the Lord, One Life, From Fear to Freedom) until featured books are published; Latest from Sylvia cards side by side with a photo fallback.
- 1.5.5: Start here covers in three equal columns.

## 2026-10-24 (evening) - Child theme 1.3.2-1.5.2: hero, inner pages, Ministry/About layouts, Contact

- 1.3.2: Home hero content on one left edge (eyebrow, heading, intro, quote, buttons) with the prototype shade and sizes.
- 1.4.0-1.4.1: inner-page header band (photo, breadcrumb, eyebrow, title); older content tidied on display (oversized and all-bold paragraphs, 22px HTML block, empty paragraphs, duplicate first H1); video grid; form cards; "Keep exploring" links; breadcrumbs on pattern banners; Podcasts layout fix.
- 1.5.0: prototype layouts built from blocks with Sylvia's current words for Heaven on Earth, Give (gift box with the test giving links), Kenya Ministry Training Manual, My Story, Author Support (content/blocks/*.html). Band, split, card, gift box, FAQ, quote band, callout, checks and monogram styles.
- 1.5.1: page bands light (older dark .sd-band rule no longer applies); Give tiles even; Contact tidy (compact info card, FAQ accordions, social icons) and Topic dropdown; short page-header intros; eyebrow for pages in no menu.
- 1.5.2: grid items no longer offset by WordPress flow-layout margins.

## 2026-10-24 - Child theme 1.3.0-1.3.1: header, mega menu and footer to prototype v4

### Changed
- Desktop header 80px; logo, menu and actions on one centre line; smaller chevrons.
- Books mega panel as the prototype: Browse by topic | Other languages + Readers | Start here; anchored under Books with its arrow, kept on screen by nav.js; "All books ->" bold. Until featured books are published, Start here shows a welcome card (Browse all books / Read Sylvia's story).
- About/Ministry dropdowns: icon tile, bold title, description.
- Footer: even columns; the newsletter widget areas show only sign-up widgets on the front end (WordPress default Archives/Categories widgets can no longer leak in).

### Fixed
- 1.3.1: menu sat 32px low when the WordPress toolbar showed (drawer admin-bar offset applied on desktop).
- 1.3.1: About and Ministry could show together under mixed keyboard and mouse use.

## 2026-10-23 - Child theme 1.2.0-1.2.2: navigation from prototype v4

### Added
- Books **mega menu** (top-level menu item with CSS class `sd-mega`): `#` children become column headings with their own links; published featured books appear as a "Start here" column.
- **Submenu descriptions**: each submenu item's menu Description shows under its title.
- **Phone bottom bar** (up to 760px): Home, Books, Ministry, Give, More (opens the menu drawer); active state, safe-area spacing, 48px+ targets. Header Give button hidden on phones. Customizer: show bar, ministry label/link, mega heading.
- `prototype/index.html` replaced with the updated standalone prototype (v4); review document `project/PROTOTYPE-REVIEW-v4.docx`.

### Fixed
- 1.2.1: links inside a closed mega panel were reachable by Tab.
- 1.2.2: nested mega links stayed hidden when the panel was open (now `visibility: inherit`).

## 2026-10-23 - Child theme 1.1.0: fully editable pages

Built from `docs/NEXT-BUILD-1.1.0.md` in four commits (A to D) so a stopped build cannot lose work.

### Added
- `scripts/check-theme.js`: JSON, block-markup nesting, no `ad-` classes and version checks (`node scripts/check-theme.js`). A GitHub Actions workflow (PHP lint 8.0-8.3 + this script) is written but not yet committed: the GitHub connection lacks the `workflow` permission.
- Prototype photos `assets/images/{hero,bible,mission,give,desk}.jpg` (extracted from prototype v3).
- `theme.json` v2: brand palette only, fonts, fluid sizes, spacing, 760/1200 layout, 48px pill buttons; editor styles so the editor looks like the site.
- 14 block patterns in `patterns/` (category "Sylvia's Dream"): hero, trust strip, featured books, book showcase, About Sylvia, Heaven on Earth, Dream Partners, testimonials, newsletter and contact, page header, FAQ, text and image, call to action strip, contact layout.
- `content/blocks/{home,books,contact}.html` ready to paste into the page Code editor.
- Block styles: Card (group), Book cover shadow (image); core Outline button styled.
- Page templates "Full width (page builder)" and "Canvas (no header or footer)"; Elementor theme-location compatibility (Elementor not required).
- `docs/EDITING-GUIDE.md` for Sylvia.

### Changed
- Footer rebuilt to match the prototype: newsletter line, credit, payment badges row (Customizer: Footer).
- `front-page.php`: shows the Home page's own blocks full width when it has them; otherwise the 1.0.0 sections.
- `page.php`: wide and full-width blocks break out of the 760px column; pages that start with a banner skip the theme page header (one h1).
- Version 1.1.0.

### Not verified
- `php -l` not run (no PHP in the build environment); visual check on dev still to do.

## 2026-10-23 - Handoff update (docs only)

### Added
- `project/PROGRESS-LOG.md`: day-by-day log of 21-23 Oct and where work stopped.
- `docs/NEXT-BUILD-1.1.0.md`: approved brief for child theme 1.1.0 (editable block patterns, theme.json, prototype images, prototype footer, 6-item menu, Elementor-ready templates). Not started.

### Changed
- `HANDOFF.md`: current status, dev site and deployment method (cPanel Git + File Manager, no shell), next steps.
- `project/OPEN-ITEMS.md`, `project/DECISIONS.md`: 23 Oct items and decisions.

## 2026-10-23 - Child theme 1.0.0: full design build

### Added
- `sylviasdream-child` 1.0.0, built from prototype v3:
  - Sticky header: optional utility bar, wordmark and tagline, primary menu with accessible desktop dropdowns (hover, keyboard, Escape), search panel, WooCommerce cart count, Give button. Shrinks and gains a shadow on scroll without layout shift.
  - Mobile and tablet drawer (below 1024px): slide-in, 48px tap targets, accordion submenus, focus trap, Escape and overlay close, scroll lock.
  - Home page: hero with featured covers, trust strip, featured books from published WooCommerce products (hidden when none), about Sylvia, Heaven on Earth band, Dream Partner band with `[sd_partner_progress]`, latest devotionals, reader reviews (only when entered), newsletter and contact band.
  - Templates: `page.php` (page header and 760px column), `single.php`, `index.php`, `archive.php`, `search.php`, `404.php`, `searchform.php`, `template-parts/content-none.php`.
  - Shop: `assets/css/woocommerce.css` and `inc/woocommerce.php` (2/3/4-column cover-first grid, 2:3 covers, single book layout with subtitle from short description, format badges, description in a reading column, four related books, cart, checkout, my account and downloads styling; 48px buttons).
  - Multi-column footer: about text, social links, Books, Ministry and Policies menus, country-only location, copyright with current year.
  - Customizer panel "Sylvia's Dream" with sections for header, every home section, devotionals, shop header and footer. Defaults come only from prototype wording; items awaiting Sylvia's approval default to blank.
  - Google Fonts (Cormorant Garamond, Source Sans 3) with preconnect and `display=swap`, switchable to system fonts. Assets versioned by file modified time.
  - Print styles and `prefers-reduced-motion` support.

### Changed
- Hero defaults now use the prototype wording; second hero button goes to About ("Meet Sylvia").
- All four existing menu locations kept (`primary`, `footer_books`, `footer_about`, `footer_legal`).

### Not verified
- `php -l` could not be run (no PHP in the build environment). Run it on every child-theme PHP file before uploading.

## 2026-10-22 - Core 0.1.1: redirect map corrected

### Fixed
- `sylviasdream-core` 0.1.1: redirects now work when WordPress is installed in a subfolder (the request path is read relative to the site home), so they can be tested on the private preview at `/sylviasdream/`.
- Redirect map: `/my-autobiography/` now goes to `/one-life/` (it is the One Life hardcover page, not a biography); `/how-to-find-the-real-you-2/` removed from redirects because it is a buyer download page; `/manifesting-miracles-now/` removed until Sylvia decides.

### Added
- `how-to-find-the-real-you-2` added to the default protected download pages.

### Changed
- `docs/REDIRECT-MAP.md` revised with the reasons for each redirect and the merges.

## 2026-10-17 - Handover pack

### Added
- `HANDOFF.md`: start-here guide for a person or AI agent taking over (status, ordered next steps, must-not-do list, where off-repo files are, repo map, known gaps).
- `project/CORRESPONDENCE.md`: message history with Sylvia, latest drafted reply, writing style.
- `project/QUOTATION.md` and `project/WEBSITE-AUDIT.md`: full text of quotation v2 and the 15 Oct website review, private details removed.

### Changed
- README, AGENTS.md and `project/README.md` point to `HANDOFF.md`.

## 2026-10-17 - Personal plan, project folder, child theme 0.1.1

### Added
- `project/`: README map, project brief, decision log (15-17 Oct), book catalogue with the 17 Oct Amazon.com.au check and questions, minimum Stripe data request, support and restoration terms with the pre-handover restoration test, 11-phase workflow, call guide, open items.

### Changed
- `docs/DEPLOYMENT.md` and `docs/BACKUP-AND-LAUNCH.md` rewritten for the WordPress.com Personal plan: manual backups (including WooCommerce orders and download access), local build instead of staging, WP Admin uploads instead of GitHub Deployments, manual rollback, no Stripe access for Pimofy, restoration test.
- `docs/CLIENT-CHECKLIST.md`: 25 titles, Stripe exports by Sylvia instead of team access, domain, covers, payment-link approval.
- `docs/QA-CHECKLIST.md`: WordPress.com fee check on a real purchase, past-buyer links, backup and restoration section.
- `scripts/backup-inventory.sh`: marked for the local copy only (no WP-CLI on Personal).
- README and AGENTS.md: Personal plan, project folder, data and free-download rules.

### Fixed
- `sylviasdream-child` 0.1.1: the default second hero button no longer says "Get a Free eBook"; it now links to Heaven on Earth (nothing is free without Sylvia's approval).
- `prototype/verify.js`: reads `index.html` next to the script (or a path argument) instead of a hard-coded sandbox path.

## 2026-10-15 - Prototype v3: Sylvia's feedback

### Changed
- `prototype/index.html` (v3), based on Sylvia's feedback of 15 October and a full read of the live site:
  - Complete catalogue of 25 titles. Titles, subtitles, descriptions, formats and prices taken from the live pages; unknown details are marked "to confirm".
  - Angelique: A Journey of Becoming and Angelique Finds Her Light listed as separate books.
  - Location shown as "Australia" only (removed Peake and South Australia).
  - Dream Partner levels $5, $15, $30 and $50 with the impact wording from the live Heaven on Earth page, plus "Or choose another amount"; 100 Dream Partners goal and the 90% to programs note.
  - No free downloads: Resources items marked "Awaiting Sylvia's approval"; free links and labels removed from the menu, footer, books and newsletter.
  - Author Support page uses Sylvia's live wording verbatim.
  - Heaven on Earth purchase wording flagged for approval; biography and ministry details marked as drafts.
  - Larger body text: 20px desktop, 19px phones.
  - New "For Sylvia's review" page (`#/for-sylvia`) listing changes, pending approvals and book questions.
- README: location, agreed feedback and prototype notes. Client and QA checklists: catalogue questions and approvals.

## 2026-10-14 - Backup and launch runbook

### Added
- `docs/BACKUP-AND-LAUNCH.md`: checklist for backup (Jetpack, XML export, subscribers, Stripe exports and payment-link map), day-1 protection, staging, live-site drafts, switch-over, rollback and post-launch Stripe checks.
- `scripts/backup-inventory.sh`: read-only WP-CLI inventory (pages, media, menus, theme settings, plugins, Author Support content) and database export.

## 2026-10-14 - Scaffold

### Added
- `sylviasdream` parent theme 1.0.0: document shell, menus (primary + three footer menus), image sizes, fallback templates.
- `sylviasdream-child` 0.1.0: warm gold design tokens, large body text, sticky header with accessible mobile menu, Customizer-driven home hero, full footer (books, about, contact, social, newsletter, policies), WooCommerce wrapper.
- `sylviasdream-core` 0.1.0: hides 18 thank-you / download pages from search, sitemap and site search (pages keep working for past buyers); draft 301 redirect map (off by default); JSON-LD for Sylvia, the website, Heaven on Earth and each book; `[sd_partner_progress]` and `[sd_charity_reg]` shortcodes; Settings > Sylvia's Dream.
- Docs: deployment, client checklist, redirect map, QA checklist.
