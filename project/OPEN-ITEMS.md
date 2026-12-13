# Open items

## Current list (updated 14 Nov 04:25; 13 Dec items first)

- [x] 13 Dec: core 0.5.0 then 0.5.1 LIVE (book schema graph, Rank Math merge, AI crawler welcome in robots.txt, /llms.txt). Checked signed out. Not on test.
- [x] 13 Dec: Grace Abounding (7091) LIVE: Devotionals, protected WooCommerce download (`woocommerce_uploads/2026/11/...-az9wxs.pdf`), both PDF links removed, short description set, Add to cart beside Buy ebook. Backup in `project/backups/`.
- [ ] Grace Abounding: find where Stripe link `...40r` sends buyers after payment; old public PDF `uploads/2026/11/Grace-Abounding-Beneath-Mountain-Falls.pdf` still opens (unlinked). Retire it only after that and with Sylvia's written OK.
- [ ] Timothy and the Little Egg (7255): short description is empty paragraphs; description repeats the cover image. Tidy with Sylvia's OK. WhatsApp reply to Sylvia drafted 13 Dec.
- [x] 13 Dec: validator.schema.org on Timothy and One Life: 0 errors, 0 warnings.
- [ ] Google Rich Results Test (failed on Google's side 13 Dec, retry); Search Console + Bing Webmaster Tools sitemap submission.
- [ ] Two plugin updates waiting in live WP Admin (13 Dec).
- [ ] Install core 0.5.1 on TEST (13 Dec: gate unlocked by Moses, but the WordPress sign-in request was cancelled; retry with Moses entering the sign-in).

- [ ] Child 1.23.35 (block-library CSS off on Elementor pages): built 16 Nov; install on TEST with before/after (Home, Heaven on Earth, Give, Contact) once the test password gate is unlocked in the hosted browser; then approval for live
- [x] Speed baseline 16 Nov via Lighthouse in sandbox (PSI API still 429): see PROGRESS-LOG 16 Nov
- [ ] Follow-ups from 16 Nov baseline: mobile LCP 4.6-8.2 s on all pages; layout shift on Journal desktop (0.345) and Shop desktop (0.163)
- [x] Heaven on Earth GoFundMe embed.js text link: gone on live (1.23.16 works), checked 16 Nov signed out; confirm on test

- [x] Page titles/descriptions (11 pages) + social share banner: TEST and LIVE 14 Nov (live banner media 7046)
- [x] Child 1.23.34 live 14 Nov ~03:35: One Life and Angelique load no Stripe/express/React scripts; When the Word Becomes Life and Guard Your Heart Renew Your Mind keep them, Add to cart and Apple Pay/Google Pay buttons (signed out)
- [ ] PageSpeed (mobile + desktop) on live Home, Shop, One Life, When the Word Becomes Life, Journal: BLOCKED - keyless Google API returned 429 (daily quota) on 13 Nov and twice on 14 Nov (14:18, 18:18 EAT); no more auto-retries. Next: run pagespeed.web.dev by hand, or add a free Google Cloud API key
- [x] Stripe Buy ebook pages (14 Nov, read-only): payment link pages show Card, Apple Pay and Link in the hosted browser; Google Pay not shown there (depends on browser/wallet)
- [x] (LIVE 14 Nov ~02:50, child 1.23.32: products 6447 and 6459, cover media 7038) Sylvia 14 Nov: Spotify audiobook links for One Life (https://open.spotify.com/show/68AvP080lXfLZtSsQ48fRH) and Angelique (https://open.spotify.com/show/244Ycpny4KDV6bvEGxxFdd) + new Angelique cover. Child 1.23.32 + content done on TEST; waiting for approval for LIVE (also carries the dashicons fix)
- [x] Child 1.23.31 live 14 Nov ~00:45: Elementor Google Fonts gone for visitors (checked signed out)
- [x] Child 1.23.33 live 14 Nov ~03:05: 'Listen on Spotify' on One Life and Angelique; dashicons-css gone for visitors on Home, both book pages and Shop (checked signed out)
- [ ] PageSpeed Insights on live (Home, Shop, One Life, Journal; mobile + desktop): see line above (API quota blocked 14 Nov); log results vs 1-3 s target once run
- [ ] Speed decision for Moses: Stripe express checkout (Apple/Google Pay) on book pages loads ~1.5 MB of JS (stripe.js, React, checkout scripts); switching it off on product pages is a Stripe plugin setting - not changed
- [x] Shop page duplicates fixed and grid first (1.23.27 + 1.23.28 live)
- [x] 13 Nov 11:05 A2/A3/A5 and 17 descriptions copied to live; Manifesting Miracles Now drafted on live. Give any amount and The King's Way went live 13 Nov 13:50. 13 Nov 14:30 Nuracrown: A4 Kenya wording and A3 reviews closed (Sylvia says what she sent is OK; home page sentence unchanged, Kerryn review not placed). Open: A1 refund confirmation. A2 dropped: Sylvia asked to remove Fast Forward (test 6397 Draft 13 Nov 15:30; live 6465 + legacy page waiting for approval). Linktree: child 1.23.29 live 13 Nov 15:50 (done)
- [x] Audit fixes (13 Nov): done on TEST and LIVE (live: 4 drafts + 4 redirects via new Rank Math Redirections module, Shop title + H2, 3 search descriptions, WWBL category, Fast Forward 6465 + page 636 drafted). Kept /all-shall-be-well-2/ and live /sent-3/ (download links)
- [ ] Kenya manual PDF 404: linked from the download button on /kenya-ministry-training-manual-free-download/ (not the menu). Needs the file from Sylvia
- [ ] Rank Math on live (installed 13 Nov; now used for redirects AND titles/descriptions/share image since 14 Nov): Moses to confirm keeping it
- [x] Child 1.23.30 live 13 Nov about 17:45 (Home Meet Sylvia photo framed like My Story; desktop checked signed out; phone-width check done 13 Nov 17:50 by Nuracrown on a real phone, looks right)
- [x] (superseded) 13 Nov 10:00 Sylvia answers: copy A2 Lulu button, A3 One Life reviews, A5 alt to live after approval; A6 Give any amount button blocked (Elementor loading); A8 remove Manifesting Miracles Now on live (6463 draft, legacy page 4118); waiting on Sylvia for A4 Kenya wording, Kerryn review book, A1 refund
- [x] Book descriptions rearranged on test (13 Nov 02:20) and all 18 copied to live 13 Nov 11:05-13:50
- [x] Sylvia asked on WhatsApp to look through the live site and send changes (13 Nov evening). [ ] Waiting for her reply (14 Nov: she sent Spotify links + Angelique cover, done live; reply drafted asking her to finish the check and send 'All OK' or changes)
- [ ] Close-out brief v2, handover guide v2 (docs/handover/handover-guide-for-sylvia-v2.docx, updated 14 Nov for Spotify, page titles/share picture, Fast Forward removal) and training agenda (docs/handover/training-session-agenda.docx) need Moses's approval before they go to Sylvia
- [ ] A1: Sylvia to confirm the test purchase refund
- [ ] Training session (~60 min, handover guide Part G); USD 168 balance invoice; test `moses` password change + 2FA; GoFundMe embed.js text link on Heaven on Earth (render-side fix, do not retry content edit)


## 13 Nov 00:55

- [x] Child 1.23.26 live (full-width book descriptions on all book pages, phone menu)
- [x] One Life and Guard Your Heart rearranged descriptions live
- [x] SENT free: paid button removed from /sent/ (backup 7008)
- [ ] Rearrange the other book descriptions on test (existing wording only), screenshots, then approval for live
 (updated 12 November 2026)

## 12 Nov 22:55

- [x] Child 1.23.19 restores about.css (1.23.18 regression); Contact form/Send button and social icons verified
- [x] Design pass for To ensure you end up going to Heaven, Heaven on Earth and Give: 1.23.21 approved and live 12 Nov 23:15
- [x] Give polish 1.23.22 live (12 Nov 23:40)
- [x] Checkout polish 1.23.23 live (12 Nov 23:50)
- [ ] Check by eye on live checkout that Apple Pay / Google Pay / Link sit in one even row (1.23.24 live 13 Nov 00:10); also note whether the "Secure, fast checkout with Link" prompt shows in the card section
- [ ] Kenya manual PDF: still waiting for the file

## 12 Nov 22:20

- [x] Image descriptions use the test site wording (Home portrait, Invite Sylvia, My Story Kenya photos)
- [x] Child 1.23.17: Contact social icons styled like test; FAQ no longer stretches the message box
- [x] Kenya Ministry Training Manual (4303) has the test layout; backup draft 6994
- [ ] Kenya manual PDF 404 on live (uploads/2026/03/Kenya_Training_Manual.pdf): approved 12 Nov; copy from test failed (download capture and Upload from URL 'Memory exceeded'). Waiting for the PDF file, then upload to live and repoint the button on 4303. Only broken free PDF on live (checked 12 Nov 22:25)
- [x] Favicon: gold dove set as live Site Icon (6999), 12 Nov 22:25

## 12 Nov 18:20: after 1.23.16 and the live vs test audit

- [x] Heaven on Earth stray GoFundMe embed.js link gone (child 1.23.16, live and test)
- [x] Live vs test audit of remaining pages and all products (read only)
- [x] Journal page 6961 published and set as Posts page; /journal/ and /sent-3/ verified (12 Nov 18:30)
- [x] WooCommerce Shop page set to 3001 /shop-for-books/; Return to shop verified (12 Nov 18:30)
- [ ] Manifesting Miracles Now (6463) cover: confirm artwork with Sylvia, then assign
- [x] Grace for the Journey (5593) test layout on live; backup draft 6964 (12 Nov 18:40)
- [x] Alt text fixed on live: Home portrait, speaking image, My Story Kenya photos (12 Nov 19:35). Optional: Sylvia may want richer wording (names, places)
- [x] Book pages One Life / From Fear to Freedom / SENT replaced on live per Moses (Kobo dropped, reviews removed, SENT option A, labels kept); backups 6969 / 6975 / 6980; Stripe buttons click-tested (12 Nov 19:30)

## 12 Nov 13:45: after 1.23.15

- [x] Child 1.23.15 on test and live; Add to cart beside Buy ebook on books with a file; checkout shows Stripe (live mode)
- [x] Heaven on Earth slider (6939) and updates form (6937) restored; Home portrait and From Chance to Choice cover verified
- [ ] Heaven on Earth: stray GoFundMe embed.js text link still renders. Theme fix (child 1.23.16): strip that script/link in the rendered kept section; GoFundMe widget and buttons stay
- [x] Book pages approved by Moses and live (see 12 Nov 19:30)
- [ ] Real cart purchase by Sylvia (Add to cart route) and refund
- [ ] Compare remaining live pages and every product page against test (not yet done)

## 12 Nov: call with Sylvia (Stripe, prices)

- [x] Stripe connected by Sylvia (enabled, test mode off); Cart 6437 and Checkout 6438 published; protected files attached to 6393 and 6451
- [ ] **Add to cart hidden on books with a Buy ebook link** (theme design). Moses to decide: child release showing Add to cart beside Buy ebook when a file is attached, or remove the buy link on those books with Sylvia's written OK. Until then the real test purchase uses Buy ebook, and the cart route is untested
- [ ] Real test purchase and refund by Sylvia: record order/payment and refund, and check no WordPress.com fee
- [x] 5.1 All Shall Be Well A$5.99 (live product 6458 updated 12 Nov)
- [ ] 5.2 SENT free: get Sylvia's written OK (WhatsApp), then set SENT free on live; her old SENT page Stripe button changes only with her written OK
- [x] 5.3 Title is From Fear to Freedom; Stripe name "Freedom From Fear" is Sylvia's to change (we never edit Stripe)
- [x] 5.4 The Report of the Lord A$8.35 confirmed
- [ ] Remaining answers: 5.5 Fast Forward (same book? ebook price), 6.1 reviews, 6.2 Kenya trip wording, 6.3 Invite picture, 6.4 give any amount link, 6.5 past buyers email
- [ ] Finish paused fixes: point Heaven on Earth 1932 at live patterns 6939 (slider) and 6937 (form), remove the stray GoFundMe embed.js link, verify Home portrait and From Chance to Choice image signed out

## 12 Nov: NEW SITE LIVE (launched 03:40-04:50 EAT) - what is left

- [x] Theme 1.23.11 active, 9 Elementor pages, products published, menus, Customizer, theme options, WooCommerce settings, policy pages, redirects, Meet Jesus button, My account (PROGRESS-LOG 12 Nov 03:40-04:50)
- [x] Footer Contact Sylvia link (1.23.12), My account published, Books mega menu Start here (sd-mega class), home hero covers From Fear to Freedom / One Life / SENT over the background photo (1.23.13) - PROGRESS-LOG 12 Nov 06:00-09:30
- [x] Header logo replaced by Lightsof (Sylvia's Dream Ministry)
- [x] Logo and site icon set on live (12 Nov 10:30; icon made from the logo dove, see PROGRESS-LOG)
- [x] Jetpack floating Subscribe button off (covered Give on phones); Heaven on Earth photo slider restored (pattern 6924)
- [ ] **Heaven on Earth video cards:** tall dark area above each "From the field" thumbnail on live (test is fine). Needs a theme CSS fix in the repo (child 1.23.14), check WordPress.com YouTube embed markup
- [ ] **Cross-check every live page against test** (Lightsof asked 12 Nov): Home, Shop For Books, each book page, My Story, Give, Heaven on Earth, Invite, Podcasts and Videos, Author Support, Contact, Going to Heaven, Meet Jesus, policies, My account. Look especially for other `wp:block` refs to test-only patterns and missing images
- [ ] (old note) Site icon originally on test: `cropped-android-chrome-512x512-1.png`; earlier note: upload `SDM_Header_Logo_960w_ForLightBG.png` and `cropped-android-chrome-512x512-1.png` (test site uploads 2026/10) to live and set them in Customize > Site Identity. Live still shows the old cropped logo
- [ ] **Sylvia on the call** (script: `project/call-scripts/2026-11-12-sylvia-launch-call-v3.md`, Moses to see it first): she connects her own Stripe (WooCommerce Stripe Payment Gateway, she signs in herself), then publish Cart 6437 and Checkout 6438, attach the 2 protected ebook files (When the Word Becomes Life, Guard Your Heart Renew Your Mind 6x9) to their products, one real purchase she refunds
- [ ] **Prices to confirm with Sylvia:** All Shall Be Well site A$7.56 vs Stripe $5.99; SENT listed Free in the catalogue but its old page has a paid A$5.99 Stripe button; From Fear to Freedom Stripe product is named "Freedom From Fear". Do not change Stripe
- [ ] Phone checks on a real phone (iPhone and Android): header, mega menu, bottom bar, Give, book page
- [ ] Manifesting Miracles Now product has no cover (placeholder), same as test
- [ ] Past buyers' new download links (item 24) after Stripe/cart is connected

## 12 Nov: child 1.23.11

- [x] Registration line copied into `content/blocks/heaven-on-earth.html`, `give.html` (and `content/live/`); `check-theme.js` now fails on PHP syntax errors. Zip in the Town library `Sylvias Dream/releases`
- [ ] Install 1.23.11 on the test site (Replace current with uploaded) and check Heaven on Earth and Give still show the line once (the pages are Elementor, so the block files do not change them)
- [ ] On live, replace the uploaded 1.23.10 with 1.23.11 before activating the theme

## 12 Nov: Phase B on live (started)

- [x] Core 0.4.6 active on live (switches off, Redirects off, Dream Partners 1); parent + child themes uploaded, not active; Elementor 4.4.0 and Redux 4.5.18 active; Jetpack, newsletter, Meet Jesus form and thank-you noindex checked (PROGRESS-LOG 12 Nov 01:45)
- [x] Test site Elementor 4.4.0 / Redux 4.5.18; 9 templates exported and made live-safe (library `Sylvias Dream/launch-templates`, 12 Nov)
- [x] Live: 9 missing media uploaded (6395-6403); empty Drafts Home 6404, Give 6406, Invite Sylvia to speak 6408, not in menus
- [x] **Slug clash resolved 12 Nov:** new Home draft 6404 slug is `welcome`; old page 2 keeps `/home/` (DECISIONS 12 Nov). At launch: front page = 6404, later redirect `/home/` and `/sylvias-dream/` to `/` with Sylvia's OK
- [ ] **Give template wording:** contains the test-only note "Private preview: Dream Partner buttons use Sylvia's live Stripe links..." Remove it at insertion unless Moses/Sylvia approve (MIGRATION-PLAN 4b step 3.4)
- [x] 9 live-safe templates imported on live (Saved Templates 6410-6432, 12 Nov). Insert them into the Drafts and existing pages in Live Preview / launch window (MIGRATION-PLAN 4b steps 4-5)
- [ ] **WooCommerce on live:** installed (11.3.0) but **inactive** since 12 Nov: activation exposed an empty `/shop/` archive. Its pages 6436-6439 are Draft. Re-checked 12 Nov after WordPress.com cache clear: signed-out `/shop/` redirects to the home page. Activate only in the launch window
- [ ] **Products on live:** CSV upload is blocked on WordPress.com. Ready 12 Nov: `Products live draft 12 Nov 2026.xml` in the Town library `Sylvias Dream/launch-templates` (24 products, all draft, trashed duplicate removed, links swapped to sylviasdream.com, images still fetched from the test site, download files removed). At launch, after activating WooCommerce: live Tools > Import > WordPress with "Download and import file attachments" ticked; then attach the two protected ebook files and check Stripe links (`_sdc_buy_link`), free-download links (now sylviasdream.com addresses) and images
- [ ] Top Menu "Home" item points to `/sylvias-dream/` and shows original title "From Fear to Freedom": check with Sylvia before rebuilding menus
- [ ] One real test subscription on the Meet Jesus form with a test address (not yet done; would add a subscriber)

## 12 Nov: Sylvia's go-ahead to launch (WhatsApp)

- [x] **8:** yes, the connected payment (Stripe) account is hers
- [x] **25:** written go-ahead: "Please move the new website to sylviasdream.com". Launch may now be prepared per `docs/MIGRATION-PLAN.md` (backups first)
- [ ] **7:** she has **1** monthly Dream Partner (12 Nov). Set Settings > Sylvia's Dream "current partners" to 1 on test now and on live at launch
- [ ] **Fast Forward:** she sent the Lulu paperback link (12 Nov): https://www.lulu.com/shop/sylvia-suhr/fast-forward-be-a-world-changer-sylvia-suhr/paperback/product-wnr5wk.html . Title on Lulu is "Fast Forward: Be a World Changer", so Fast Forward to Success and Be a World Changer may be one book (item 16): confirm with her before merging products. Add the link as the paperback button on Fast Forward (test site) once confirmed which product it belongs to; ebook price still open (17)
- [x] **Live media backup (done 12 Nov, 254 files, 306.7 MB on the topnotchmall server outside public_html):** 254 files (308 MB) downloaded from the live site's public URLs on 12 Nov and split into 13 zip parts (25 MB each, in the Town thread). Not yet on the topnotchmall server: the browser upload tool takes 10 MB per file and cPanel has no Terminal. Folder ready: `/home/topnotch/sylviasdream-live-backup-2026-11-12/media` (+ `urls.txt`). Upload the 13 zips by hand in File Manager, extract, check 254 files
- [x] **Core plugin on WordPress.com:** fixed in core **0.4.6** (12 Nov): Settings switches for XML-RPC, two-step sign-in and login limit, off by default on WordPress.com. Before activating on live: install 0.4.6 on the test site, check the three switches show ticked there and sign-in with 2FA still works; on live after activation check Jetpack connection, Newsletter page and the Meet Jesus subscribe form. Was: core 0.4.5 switches off XML-RPC by default and the only off-switch is `SD_SECURITY_DISABLE` in wp-config.php, which WordPress.com Personal does not allow. Jetpack (newsletter subscribers, Meet Jesus subscribe post) may need XML-RPC. Build core 0.4.6 with Settings > Sylvia's Dream switches for XML-RPC, two-factor and login limit (off by default on WordPress.com) before activating on live
- [ ] **26:** she offered to meet today (12 Nov). Agree a time (Kenya morning/midday = Melbourne evening), then fix the launch window
- [ ] Before the launch window: full live backup set (`docs/BACKUP-AND-LAUNCH.md`), confirm Elementor and Redux install on WordPress.com Personal, change `moses` password and turn on two-factor, final re-check of Elementor pages/header-footer settings

## 11 Nov: Elementor speed (open)

- [x] Registration line on Heaven on Earth and Give (11 Nov). Mirror it in `content/blocks/heaven-on-earth.html` and `give.html` in the next child release
- [x] All 9 Elementor pages editable, no current errors (PROGRESS-LOG 11 Nov). WP memory limit raised to 256M
- [ ] Editor takes 80-90 s to open. Ask the host (topnotchmall.co.ke) to enable OPcache for ea-php82 and check server response time; then re-time the editor
- [ ] Site Health tidy-ups: remove inactive plugins/themes (after checking which), late scheduled event. Leave "discourage search engines" ON on the test site

## 11 Nov: test site down after child 1.23.9 (resolved)

- [x] Child **1.23.10** installed through cPanel File Manager 11 Nov; site back, 82 checked on Home, My Story, Invite Sylvia to speak; Books and Contact load (PROGRESS-LOG). Never install 1.23.9
- [x] Test site back, so the 11 Nov WhatsApp to Sylvia can go once Moses approves
- [x] PHP parse check added to `scripts/check-theme.js` (child 1.23.11, 12 Nov)

## 11 Nov: Sylvia's answers (WhatsApp, 11 Nov, 04:52-08:08 Melbourne-time messages)

- [x] **Meet Jesus:** she published her own post on live, https://sylviasdream.com/2026/11/10/meet-jesus/ ; readers subscribe and are then taken to the download. So the booklet is free, delivered through her subscribe post, not as a shop product. Do not upload the PDF to the shop
- [x] **2:** use the 6x9 copy of Guard Your Heart Renew Your Mind (already attached, product 6393). Item closed for this book; other ebook files still open
- [ ] **8:** she asked where to find the payment account. Answer sent with Moses's OK (CORRESPONDENCE 11 Nov): she does not need a number; it is the Stripe account connected under WordPress.com Payments. Waiting for her "yes"
- [x] **9:** approved with changes: age now 82, plus her new sentence about returning to Kenya. Done in child 1.23.9 and on the test site. **Time-sensitive:** "in a few weeks' time" must be reworded after her trip (ask her)
- [x] **10:** yes, "Every purchase helps Heaven on Earth"
- [x] **13:** yes, Meet Jesus is the free download for "To Ensure You End Up Going to Heaven". At launch the page links to her post `/2026/11/10/meet-jesus/` (exists only on live; button label to agree with her). Not added on the test site because the post is not there
- [x] **14:** yes, Privacy Policy, Terms of Sale and Refund Policy approved
- [ ] **5: approved 11 Nov (yes relayed by Lightsof; keep Sylvia's written yes in CORRESPONDENCE).** Add exactly "Heaven on Earth Ministries is registered in Kenya (Reg. No. 35364, 2011)." to Heaven on Earth (Elementor page 1932) and Give (Elementor page 6428) in wp-admin, as page content, once the test site is back on 1.23.10. Then mirror it in `content/blocks/heaven-on-earth.html` and `give.html` in the next child release. Previous note:  Heaven on Earth Ministries, Reg. No. 35364, registered in Kenya in 2011 (via Joshua). Nothing added to site wording yet; ask her to approve exact wording and where it goes (Heaven on Earth page, Give page). Also affects the Kindle "Registered Christian Charity" question (item 2): "registered" is now supported, "charity" is not confirmed
- [ ] Still open: 3, 6, 6a, 7, 8, 11, 12, 15-26 (25 = written go-ahead, 26 = dates)

## 10 Nov: child 1.23.8 and core 0.4.5 ("Coming soon" sale guard)

- [x] Built and committed to main; zips in the Town library (Sylvias Dream/releases). Paid ebooks without a price or a download file cannot be added to the cart and show "Coming soon" (unless they have Sylvia's Stripe "Buy ebook" link). Closes the 31 Oct item "Guard Your Heart has Add to cart but no downloadable file"
- [x] Installed on the test site 10 Nov (evening) and checked (PROGRESS-LOG). Was: a book with neither file nor Stripe link shows "Coming soon" and no Add to cart; a Stripe book still shows Buy ebook; When the Word Becomes Life still adds to cart and checks out with Test payment; a free book still shows Free download; Settings > Sylvia's Dream shows "Coming soon guard" ticked; the product edit screen warning appears on a coming-soon book
- [ ] HANDOFF sections 0 and 3 rewritten 10 Nov; keep them current from now on
- [x] Records checked in wp-admin 10 Nov (read only, nothing changed):
  - Guard Your Heart Renew Your Mind = product **6393** (not 6381): A$7.10; one protected download, "Guard Your Heart Renew Your Mind 6x9 paperback.pdf" in `woocommerce_uploads/2026/10/` (the **6x9** version; page count not opened); Stripe Buy ebook link set (`...40k`). Sylvia still to confirm the 6x9 is the file buyers get (item 2)
  - Guard Your Heart: Understanding the Heart... = product **6381**, a different book: no download file, no Stripe link, so it shows "Coming soon" (core 0.4.5)
  - The Report of the Lord (6396): A$8.35 regular price (Amazon AU Kindle price set 29 Oct; Sylvia to confirm, item 19), no sale price; Stripe Buy ebook link `...40g` (matches the 31 Oct match from the live site)

## 10 Nov: follow-up email and WhatsApp reminder to Sylvia (prepared, not sent)

- [x] Email draft "Your new website: the last few things we need" and a short WhatsApp reminder prepared (details in `project/CORRESPONDENCE.md`). New items 25 (written go-ahead to move to sylviasdream.com) and 26 (dates for final tests and launch day) added; Meet Jesus free-download question added; price/cover requests for Manifesting Miracles Now and When Fear Has the Final Word removed (31 Oct records)
- [ ] Moses approves and sends the email first, then the WhatsApp reminder (AGENTS rule 19)
- [ ] Record her answers by number in `docs/CLIENT-CHECKLIST.md` and here

## 10 Nov: new booklet from Sylvia, "Meet Jesus" (WhatsApp, 9 Nov)

- [x] Received: *Meet Jesus: A simple introduction to the God who loves you* (PDF, 13 pages), with her note "Feel free to share". Saved to the Town library (Sylvias Dream/ebooks). Details in `project/CORRESPONDENCE.md`
- [ ] Ask Sylvia (with Moses's OK, by number): (a) may it be offered on the website as a free download (AGENTS rule 3 needs her written OK for anything free; "Feel free to share" is not yet that)? (b) is it the file for the "To Ensure You End Up Going to Heaven" free-download button (item 13)? (c) also a product in the shop or Free Downloads page only? (d) a cover image for the site, or use the PDF's own cover?
- [ ] Not added to the test site yet. Never invent a description: use only her own wording from the booklet or her answer

## 10 Nov: Elementor migration plan, GoFundMe address, protected ebook

- [x] Launch plan for Elementor-built pages written: `docs/MIGRATION-PLAN.md` section 4b (inventory, export as saved templates, make the JSON live-safe, import on live, publish existing pages only in the switch-over window, fallback to `content/live/`). `content/live/` is no longer the launch pack for My Story, Give, Heaven on Earth, Contact or Books
- [x] MIGRATION-PLAN 4b step 1 (10 Nov, read only): 9 pages built in Elementor, all Published with template "Elementor full width (Sylvia's Dream)": Home 6365, Shop For Books 3001, Contact 20, My Story 2665, Invite Sylvia to speak 6511, Podcasts and Videos 1366, Author Support 6235, Heaven on Earth 1932, Give 6428. Site-wide header and footer are the built-in theme ones; Elementor starter header 6701 and footer 6702 exist but are unused (20 main pages checked). Elementor 4.3.5, Redux 4.5.16. Full table in MIGRATION-PLAN 4b
- [x] (10 Nov) Header/footer setting on the other 52 pages (43 published, 9 drafts): all "Use the website setting"; none uses starter header 6701 or footer 6702. All 72 pages now checked; nothing changed
- [ ] Before launch: re-check the Elementor page list and header/footer settings in case anything changed
- [ ] Decide whether to delete the unused starter header/footer templates (6701, 6702) on the test site (Moses's OK)
- [ ] Confirm Elementor (free) and Redux install and activate on WordPress.com Personal (4b step 4.1); if not, use the fallback (copy the 5 Nov changes back into `content/blocks/`, regenerate `content/live/`)
- [x] Old GoFundMe address `https://gofund.me/dc685ae2` replaced with `https://gofund.me/e6fffb40c` in `sylviasdream-child/content/blocks/give.html`, `heaven-on-earth.html`, `content/live/give.html`, `content/live/heaven-on-earth.html` and `docs/hoe-segments/part2.txt`. The embedded GoFundMe widget (`gfm-embed`, campaign `heaven-on-earth-ministries-cares-for-orphans`) is unchanged. Still set Customizer `sdc_gofundme_url` on live after installing child 1.23.6+
- [x] When the Word Becomes Life (6380) protected ebook, checked on the test site 10 Nov: the product's download already points to `woocommerce_uploads/2026/10/When-the-Word-Becomes-Life-vczkmp.pdf` (same download entry kept); Media 5646 no longer exists; Force downloads on, redirect fallback off; the `uploads/2026/07/` approved download directory (already disabled) removed, so only the two WooCommerce upload-directory rules remain. Signed out, the old address `/wp-content/uploads/2026/07/When-the-Word-Becomes-Life.pdf` returns 404 and the protected file returns 403 Forbidden. Test order #6686 still Completed (unlimited downloads, no expiry) and its file downloaded from My account > My ebooks. Live files stay until Option A step 3

## 5 Nov (afternoon): My Story rebuilt in Elementor, Dream Partner links on Give

Test site only; repeat on live at launch.

- [x] My Story: Milestones, the four "My story" cards and "Let's Walk Together" rebuilt as native Elementor containers and widgets (the old "Section from your page" widgets had no layout controls). Wording, photos, caption and links unchanged; "Partner with us" still goes to the $5 Stripe link. Garden photo (Media 6789) now sits under the Kenya photo (Media 6779, caption "Rural Kenya, where Heaven on Earth serves") beside the timeline. Phone photo container width fixed (100px to 100%). Desktop and phone checked
- [x] My Story Milestones styled in Elementor: ivory background, gold left accent, 16px corners, 40px padding (24px phone), 17px text in the site's normal font (an Arial override was removed). Desktop and phone checked
- [x] Child theme 1.23.7 (CSS-only My Story polish) withdrawn: it did not reach the Elementor markup. PR #17 closed without merging; test site back on 1.23.6
- [x] Dream Partner links (item 6) from Sylvia, 5 Nov. Each opened without paying: monthly, AUD, merchant "Building Heaven on Earth"
  - A$5/month: https://buy.stripe.com/9B66oHawv3Hr1rK03V7g405 (existing link, unchanged)
  - A$15/month: https://buy.stripe.com/14AcN5bAz6TD5I03g77g40l
  - A$30/month: https://buy.stripe.com/9B66oH5cb91LgmEdUL7g40m
  - A$50/month: https://buy.stripe.com/5kQ00j9sr7XH5I03g77g40n
- [x] Give page: the locked giving section replaced with editable Elementor content. Four tiers with Sylvia's full descriptions (her wording, sent 5 Nov) and buttons to the links above. Partner progress bar, GoFundMe button, photo, updates and FAQs kept. Desktop and phone checked; no payment made
- [ ] Give page wording NOT from Sylvia, added 5 Nov: an updated preview notice and a note that gifts are billed monthly in Australian dollars. Needs Moses's or Sylvia's approval, or revert to the previous text
- [ ] "Give any amount" link (item 6): Sylvia to send later; the any-amount option is left as it was until then
- [ ] Item 7 (number of active monthly Dream Partners, for the counter) and item 8 (confirm the payment account starting "Bu" and ending "th" is hers): still waiting on Sylvia

## 5 Nov (later): links, reviews and ebooks from Sylvia (WhatsApp, 5 Nov)

Test site only; repeat on live at launch.

- [x] YouTube channel https://www.youtube.com/@SylviasDream added to the global footer and as a centred "Watch Sylvia's Dream on YouTube" button below the Heaven on Earth videos
- [x] "Registered" wording removed from Heaven on Earth (page title, banner/breadcrumb, mission and Dream Partner paragraphs) and from Give (mission and Dream Partner paragraphs). Sylvia has no registration details (5 Nov). The charity registration-number setting was already blank. No registration claims remain in the checked page and footer text, FAQs included
- [x] GoFundMe buttons: child theme 1.23.6 (PR #16, branch release/1.23.6) adds Customizer > Sylvia's Dream > Home: Heaven on Earth and giving > "GoFundMe button link" (`sdc_gofundme_url`). Installed on the test site 5 Nov and set to https://gofund.me/e6fffb40c; Elementor CSS & Data regenerated. Both "Go Fund Me" buttons on Heaven on Earth and Give verified going to the new address on desktop and phone previews. Old address dc685ae2 still in `content/blocks/give.html` and `heaven-on-earth.html`; the setting overrides it on render. Embedded GoFundMe widget unchanged. At launch: install 1.23.6 on live and set the same link
- [x] Visual phone check of Heaven on Earth and Give: desktop and phone preview screenshots taken 5 Nov after 1.23.6; layouts render and buttons visible. Real-phone check still suggested
- [ ] Reviews (item 3): three received as screenshots. Kerryn (Amazon AU, Kindle, 5 stars, 20 Dec 2025, book not shown, mentions "Angelique"); Lynne Duncan (Goodreads, One Life; typos "Sylivia", "haven't 't"); John Parran (Amazon US, paperback, 4 stars, 7 May 2019, book not shown). Ask Sylvia which books, OK to show names, OK to fix Lynne's typos
- [ ] Guard Your Heart Renew Your Mind (item 2): two print PDFs received, 6x9 paperback (94 pages) and A4 coil (50 pages), saved to the Town library. No EPUB. The **6x9 is attached** to product 6393 on the test site (checked 10 Nov); Sylvia to confirm it is the right download (asked in the 10 Nov email)
- [ ] When the Word Becomes Life: EPUB received (Kindle Create, about 15,000 words, 11 chapters). Not on the site yet. Back matter says "Heaven on Earth - Registered Christian Charity and Church in Kenya" and links www.sylviasdream.com/heavenonearth; registration wording conflicts with the site change above. Review sent to Moses 5 Nov
- [ ] Sylvia's Kenya video: still to go on her YouTube channel before it is shown on Heaven on Earth

## 5 Nov: photos from Sylvia (WhatsApp, 4 Nov)
- [x] Portrait on My Story in place of the "SS" placeholder (child 1.23.3-1.23.5, PR #11 merged). Test site: Media 6774 `sylvia-suhr-portrait.jpg` set in Customize > Home: about Sylvia and in the My Story Elementor widget. Media 6767 (`preview.jpg`, same photo) kept, unused on the checked pages; delete only with Moses's OK.
- [x] Kenya photo (Sylvia with schoolchildren), Media 6779 `sylvia-suhr-kenya-children.jpg`, alt "Sylvia Suhr with schoolchildren in Kenya": replaces the stock mission.jpg on My Story (caption kept: "Rural Kenya, where Heaven on Earth serves") and the ChatGPT image "Heaven on Earth, Kenya" on Heaven on Earth (no caption). Test site only; repeat on live at launch.
- [ ] **Note only (Sylvia, 4 Nov): "I am aged 82 now."** Do not add her age to any page wording unless Sylvia approves exact wording in writing.
- [x] Four ministry photos from Sylvia (4 Nov), no captions: Media 6786 `sylvia-suhr-kenya-pupils-green-uniforms.jpg`, 6787 `sylvia-suhr-kenya-class-picture-books.jpg`, 6788 `kenya-children-by-brick-wall.jpg`, 6789 `sylvia-suhr-kenya-vegetable-garden.jpg` (titles and alt text set). Heaven on Earth: Elementor Basic Gallery of all four after the main ministry section (4:3, 2 columns desktop, 1 on phone, no links). My Story: garden photo 6789 as a centred Image widget (600px) after the Kenya photo section. Test site only; repeat on live at launch.
- [ ] Sylvia's short video (4 Nov): put it on her YouTube channel, then add it with the theme Video widget.
- [x] AI-made image "Speaking to a Kenyan congregation" (ChatGPT): left out (not a real event; decision 5 Nov).

## 3 Nov: status after child 1.23.2
- [x] Child 1.23.2 uploaded to the test site and verified (banner alt, One Life once in "Start here", A$ on cards/product/cart/checkout, One Life Kindle link amazon.com.au); 31 Oct Additional CSS rule deleted
- [ ] Merge PR #9 (`release/1.23.2`, CI passed)
- [ ] Upload the original covers for Guard Your Heart (6381) and Angelique Finds Her Light (6394) as product images (Agnes has the files, 3 Nov)
- [ ] Send Sylvia the 26-item request list (WhatsApp text prepared 3 Nov; same items as `docs/CLIENT-CHECKLIST.md`) and the reply email to her 31 Oct email (drafted 31 Oct; Moses sends)
- [ ] Call with Sylvia using the spoken script (Town document "Call with Sylvia: spoken script and checklist", 3 Nov); record her answers here and in DECISIONS
- [ ] Combined document for Sylvia: biography, ministry details, book information, reader reviews, suggested devotional titles
- [ ] Shop checkout on live: follow the 3 Nov plan in DECISIONS (confirm plugins and fees on Personal, Sylvia connects Stripe herself)
- [ ] Still open from 31 Oct: `moses` password change + "Log Out Everywhere Else"; two-factor for `moses`; protected ebook file for 6380

## 31 Oct cross-check: live site vs test site (fixes shipped in child 1.23.2, 3 Nov)
Done on the test site 31 Oct (content, by hand):
- [x] Guard Your Heart Renew Your Mind: product description = Sylvia's live text; added to the Books menu; thank-you page `/thank-you-for-your-purchase-3/` restored (her text, original download link unchanged) and excluded from search/sitemap; Kindle link amazon.com.au/dp/B0HL5S3L6M
- [x] Post "Dream Again - There Is So Much More" (live, 29 Oct) added: same title, slug, date and image (alt text), credited to Sylvia Suhr, Grace For the Journey + Salvation, no subscriber email. All 16 live posts now on the test site
- [x] "To Ensure You End Up Going to Heaven": Sylvia's current live wording, image alt text
- [x] Menu: Free Downloads, Free Sample How to Find the Real You, My Autobiography, Going to Heaven added. Review: My Autobiography already redirects to One Life (remove from the menu?)
- [x] Books "Start here" title shown once and bookshop banner alt text: were dashboard-only on 31 Oct, now in child 1.23.2 (installed 3 Nov; Additional CSS rule deleted)
- [x] Prices "A$" on cards (child 1.23.2) and One Life Kindle link to amazon.com.au (`content/blocks/book-one-life.html`; One Life page 2766 on the test site fixed 3 Nov)
Still open:
- [x] (10 Nov: core 0.4.5 shows "Coming soon" until a file is attached) Guard Your Heart Renew Your Mind has Add to cart but no downloadable file: attach Sylvia's final ebook (protected) or hide Add to cart until then
- [x] (10 Nov, test site) "To Ensure You End Up Going to Heaven" (page 2458): the empty Button block (no label, no link) and its Buttons wrapper removed. All 11 paragraphs and both images unchanged; front end checked, no buttons left
- [ ] Going to Heaven: the sentence mentioning a free eBook is still on the page with no download. Waiting on Sylvia (item 13; Meet Jesus booklet suggested in the 10 Nov email). Add a download button only with her approved file, or remove the sentence only with her OK
- [ ] Redesigned pages read differently from live (My Story, One Life, Author Support, Ministry, Podcasts and Videos, Contact, devotionals page, several book pages): mostly the approved redesign; list them in the combined document for Sylvia's written approval
- [x] (10 Nov, test site) Monday Encouragement post (5688, "Grace for the Journey - Monday Encouragement"): the one test-site address in its text (bold plain text, not a link) changed to "sylviasdream.com", matching the live post. Date (22 Jul 2026), author Sylvia Suhr and Published status unchanged; front end checked. Nothing changed on live
- [ ] Draft or merged legacy pages (`new-home`, `sylvias-dream`, Hidden Key 5319, `my-autobiography`): confirm each old address redirects to the right page (`docs/REDIRECT-MAP.md`)
- [ ] Other amazon.com links in `content/blocks/` (SENT "Buy on Amazon", From Fear to Freedom paperback and French edition): decide whether paperbacks also go to amazon.com.au (31 Oct decision covers Kindle links)

## 31 Oct (evening): pre-launch checks on the test site
- [x] Contact form (Contact page, built in Elementor) sends: test message "Pre-launch Test" shows success and is in Jetpack Forms inbox (response 6739). Email notification delivery not yet confirmed: check the notification inbox
- [x] Author Support enquiry form sends: same test, success, in Jetpack Forms inbox (response 6740). Email delivery not yet confirmed
- [x] Sylvia's test-site account `sylvia` is already **Editor** (can use Elementor). Users on the test site: `sylvia` (Editor) and `moses` (Administrator) only
- [ ] Two-factor sign-in for every administrator: `moses` is the only administrator and two-factor is **OFF**. Moses switches it on himself in Users > Profile (authenticator app) and stores the 8 recovery codes offline. Not set up by an agent
- [ ] Change the `moses` password: it was sent to Sylvia in plain text in the 27 Oct email (same as the preview-gate password). Users > Profile > Set New Password, then "Log Out Everywhere Else". Then Sylvia signs in only as `sylvia` and sets her own password via "Lost your password?"
- [x] (Done, verified 10 Nov; see the 10 Nov section) Protected ebook file still pending: When the Word Becomes Life (6380) still points to the public Media item 5646 `/wp-content/uploads/2026/07/When-the-Word-Becomes-Life.pdf`, which opens without a purchase. Download method is Force downloads (redirect fallback off), but `uploads/2026/07/` is in Approved download directories. Next: upload the PDF through the product's file uploader (stored in `woocommerce_uploads`), keep the same download entry so test order #6686 still works, delete Media 5646 on the test site, remove the `2026/07` approved directory, confirm the old address no longer opens and #6686 still downloads. Live files stay until Option A step 3

## 31 Oct: after Sylvia's email (decisions in `project/DECISIONS.md` 31 Oct)
- [x] Manifesting Miracles Now Draft; duplicate When Fear Has the Final Word (6390) in Trash; Fast Forward to Success cover added
- [x] Kindle links: all to amazon.com.au on the test site (14 switched). Repeat on live at launch
- [ ] Amazon/Kindle icon on the Kindle button
- [x] 12 Stripe "Buy ebook" links copied from live pages (see PROGRESS-LOG 31 Oct); 17 books now have one
- [ ] Still no Stripe link (ask Sylvia, never invent): When the River Flows Again, Fields of Becoming, 7 Days from Fear to Freedom, Fast Forward to Success (has an AU Kindle link). Free, no link needed: How to Write and Publish, 7 Days to Trusting God. Manifesting Miracles Now is Draft
- [ ] Check with Sylvia: Trusting God Deeper link (`...403`) and The Report of the Lord link (`...40g`, confirmed on product 6396 on 10 Nov) were matched from /shop-for-books/ and the live home page by label and context; confirm on the purchase test
- [ ] Be a World Changer: separate ebook (price and file needed) or same as Fast Forward to Success?
- [ ] Prices: Fast Forward to Success (The Report of the Lord has A$8.35 on the test site since 29 Oct; Sylvia confirms with item 19)
- [ ] Old download files, Option A: (1) all paid ebooks on secure downloads with protected files attached; (2) past buyers get new secure links (Sylvia sends, or Pimofy prepares the email); (3) only then, with Sylvia's written OK, remove the old public paid files and point the old thank-you/download pages to the shop
- [ ] Purchase tests for both routes: Add to cart (test payment) and a Stripe button (real purchase, refunded by Sylvia, on the call)
- [ ] Newsletter sign-up and welcome email: final acceptance check on live, before public launch and final payment
- [ ] Send Sylvia the combined document (biography, ministry details, book information, reader reviews)
- [ ] Dream Partner Stripe links A$15/30/50 monthly + one-off any amount; active monthly partner count (Sylvia)

## Waiting on Sylvia
All requests now sit in one email draft, "Everything we need to finish your new website" (26 Oct, unsent, Moses to approve), and in the Town document "Everything we need from Sylvia (26 Oct 2026)".
- [x] (27 Oct) Logo: new Sylvia's Dream Ministry logo designed by Lightof and approved by Sylvia (logo kit in use on dev since theme 1.18.x). No original logo files needed from her
- [ ] Confirm the connected payment account ("Bu...th", WordPress.com Payments/Stripe) is hers
- [x] (27 Oct) Personal plan renewed by Sylvia (was due 29 Oct 2026, A$60)
- [ ] Her approval of the dev site = go-ahead to migrate. 27 Oct: Lightof sends her the link, the gate password and her own sign-in. Her account must be Contributor or higher (preview mode shows Draft books only to users who can edit posts or have `sd_reviewer`; a Subscriber sees no books), and `SD_PREVIEW_MODE` must be set in dev wp-config.php
- [x] (27 Oct) Plain-English review guide and request list for Sylvia written (Town document "Sylvia's Dream: your new website, how to look at it, and what we still need")
- [ ] One Life hardcover Amazon link, if a hardcover exists (dev now links to the AU paperback 1793312702)
- [ ] OK to file the devotional posts under Grace For the Journey on live (done on dev 26 Oct)
(Kept in full in Moses's Town document "Things needed from Sylvia"; send it to her when the build is done.)
- [ ] Covers: When Fear Has the Final Word (6390), Fast Forward to Success (6397), Manifesting Miracles Now (6398) have no cover (From Fear to Freedom received 26 Oct)
- [ ] Better (sharper) covers for Guard Your Heart (6381) and Angelique Finds Her Light (6394): the current files look soft (27 Oct check)
- [x] (checked 10 Nov) Price for The Report of the Lord (6396): A$8.35 on the test site (Amazon AU Kindle price, 29 Oct); Sylvia to confirm all prices (item 19)
- [ ] Confirm titles/subtitles (not on Amazon): When Fear Has the Final Word ("A Devotional on Peace"), Manifesting Miracles Now ("Everyday God Encounters of Selected Authors")
- [ ] Fast Forward to Success: add a line about her own chapter? (Amazon text describes the whole collection)
- [ ] Other Amazon editions in the shop or not: French (De la Peur à la Liberté), Spanish (UNA VIDA), Angelique Legacy Edition, The King's Way: God's Plan For Salvation paperback, large-print editions
- [ ] Approve Privacy Policy, Terms of Sale, Refund Policy
- [ ] Approve Give page amounts ($5/$15/$30/$50 + other) and the 100 Dream Partners goal
- [ ] Stripe links for the $15, $30 and $50 monthly Dream Partner levels (27 Oct: the only existing link, buy.stripe.com/9B66..., is "Dream Partner - Monthly Support", fixed A$5/month, billed monthly; dev Give now uses it for the $5 level and the main button; other levels show no button until Sylvia supplies links)
- [ ] Site-wide store notice on dev still says "test mode, no real money": remove or reword when Sylvia approves real payments on dev
- [ ] Approve home hero intro and About Sylvia paragraphs (draft biography from the prototype); "Every purchase helps Heaven on Earth" line yes/no
- [ ] Photo of Sylvia; newsletter sign-up preference
- [ ] Reader reviews for the Home page: up to 3 real quotes, verbatim, with the book, the reader's approved display name (and country if they want it) and their permission to quote on the website
- [ ] Free Downloads page (`/free-7-day-devotional/`) offers the book-writing guide as a free .docx: approve or remove
- [ ] Stripe set-up/access for real payments (Pimofy never edits Stripe)
- [ ] Old Manifesting Miracles Now page: keep or redirect
- [x] Signed acceptance and USD 112 deposit (PMF-QT-2026-0106): done at the start of the project (confirmed by Lightof 27 Oct)
- [ ] Earlier items still open: Stripe data per `STRIPE-DATA-REQUEST.md`, ebook files, social links, written approval of wording

## Pimofy (Moses / next agent)
### 30 Oct (account 1.23.0): sign-in and My account, branch feature/account-login-polish
- [ ] Review and merge the PR; CI `php -l` 8.0-8.3 must pass (not run in the build sandbox)
- [ ] Upload `sylviasdream-child-1.23.0.zip` (Replace active); WooCommerce > Status > Templates shows the 8 child overrides with no "outdated" warning
- [ ] Signed out /my-account/: centred card, banner and breadcrumb, one h1; show/hide password works by mouse and keyboard; Remember me checkbox; "Secure sign-in" shows (HTTPS)
- [ ] Wrong password and unknown email: same generic error (core `login_errors`); correct sign-in reaches the dashboard
- [ ] Forgot password: email arrives; "Check your email" card; reset link opens the new-password card, strength meter shows, save returns to My account with the success notice
- [ ] If registration is switched on (WooCommerce > Settings > Accounts): side by side on desktop, tabs on a phone; a failed registration reopens Create account
- [ ] Dashboard greeting and cards; My ebooks (test order #6686 download still works), Orders (cards on phone, View button), Account details save, Addresses if shown; Sign out goes through the nonce link
- [ ] Header "My downloads" link signed out -> sign in -> lands on My ebooks
- [ ] Account page built in Elementor (if ever): same look; real-phone check 320-430px
- [ ] Optional: decide whether "My ebooks" / "Sign out" labels are wanted (filter `sdc_account_menu_labels`)

### 29 Oct (Elementor 1.22.0): YouTube videos on Elementor pages, Video widget
- [ ] Upload child theme 1.22.0 (zip from `bash scripts/build-theme-zip.sh`), then Elementor > Tools > Regenerate CSS & Data (and clear the element cache if switched on).
- [ ] My Story (built): "Let's Walk Together" Short shows the thumbnail and play button, tall 9:16 in its column, plays only on click, keyboard Tab + Enter works, label "Play video: ...".
- [ ] Podcasts and Heaven on Earth (build or "Build again"): every video card shows a thumbnail, 16:9, captions/headings unchanged, grid layout as on the block page.
- [ ] Heaven on Earth: GoFundMe widget draws; reusable blocks show; Stripe "Become a Dream Partner" button href and label identical to the block page.
- [ ] Give: Dream Partner progress bar shows; both Stripe buttons identical. My Story and Contact: Jetpack contact forms send a test message from the Elementor-built page (form submission from a rebuilt page not yet tested).
- [ ] Elementor editor: the videos show thumbnails in the preview; add a Video widget, paste a YouTube Shorts address (tall) and a normal address (wide).
- [ ] No `#KEEP-LIVE` or dev address in any page after building.

### 29 Oct (Elementor 1.21.3)
- [x] Banner gap: no padding between header and a page's own full-width banner (1.21.3). Check My Story, Author Support, Podcasts, Speaking, Heaven on Earth, Give, Contact and a policy page on desktop and phone
- [ ] Elementor conversion must keep video/embed previews (My Story "Let's Walk Together" broke with 1.21.2)

### 29 Oct (Elementor 1.21.2): banner photo and light text, branch feature/elementor-builder
- [ ] Upload `sylviasdream-child-1.21.2.zip` (Replace active); Dashboard once as administrator; Elementor > Tools > Regenerate CSS & Data.
- [ ] Appearance > Set up page editor: "Build again" Books (and any page built with 1.21.1). Books banner: bible.jpg photo fills the band, dark shade, eyebrow "The bookshop", h1 "Books by Sylvia Suhr", intro line light (cream) and readable, breadcrumb light; one h1.
- [ ] Then build My Story (hero.jpg), Speaking (hero.jpg), Podcasts (mission.jpg), Author Support (desk.jpg), Heaven on Earth (mission.jpg): same checks, words unchanged, photo crop as before.
- [ ] Contact: built from the Page header pattern, banner shows bible.jpg with the page name (sample words of the pattern are not copied). Give: no banner block, theme band with give.jpg; preview note stays above it; click-test every Dream Partner button.
- [ ] In the Page top banner widget: change the photo, "Which part of the photo to show" (e.g. 50% 20%), Shade (darker / lighter / none) and Text colour (dark): the band updates and stays readable.
- [ ] Phone width: photo still fills the banner (no dark gap under it).

### 29 Oct (Elementor 1.21.1): bug-fix release, branch feature/elementor-builder
- [ ] Upload `sylviasdream-child-1.21.1.zip` (Replace active). Open the Dashboard once as administrator (runs the one-time Kit clean-up), then Elementor > Tools > Regenerate CSS & Data.
- [ ] Check every dark gold button shows its label, with Elementor on: header Give, Home hero and section buttons, Books grid add to cart, book page buy box, cart drawer View cart / Checkout, Cart, Checkout Place order, Give page Dream Partner buttons (click-test links unchanged).
- [ ] Elementor > Site Settings: Global colours and fonts list the Sylvia's Dream choices; Typography / Links / Buttons / Layout have no values set by the theme (any value set by hand is still there).
- [ ] Build Home and one inner page in Elementor: sections full width (hero heading whole, highlight cards not breaking words), bands edge to edge, inner content at the normal site width; sticky header, phone bottom bar and cart drawer work; one h1. Page Attributes shows "Elementor full width (Sylvia's Dream)". "Use old version" restores the previous template.
- [ ] Optional check: `add_filter( 'sdc_perf_feature', ... 'button_safety' ... )` returning false removes `button-safety.css`.

### 29 Oct (Elementor): child theme 1.21.0, branch feature/elementor-builder
- [ ] Review and merge the pull request "Whole site editable in Elementor (child 1.21.0)"; CI `php -l` must pass (not run in the build sandbox: no PHP)
- [ ] Upload `sylviasdream-child-1.21.0.zip` to the test site (core plugin unchanged, 0.4.4)
- [ ] Appearance > Set up page editor: install Elementor and Redux Framework, create/seed the default Kit, create the starter header and footer
- [ ] Test every Sylvia's Dream widget in the editor (Texts, Photos, Links and buttons, Settings, Style) and the fallback (choose a header template, then unpublish it: the built-in header must return; switch Elementor off: site unchanged)
- [ ] Build Home, Books, My Story, Speaking, Podcasts, Author Support, Heaven on Earth, Give, Contact in Elementor on the test site; compare each with the old version; Elementor > Tools > Regenerate CSS & Data
- [ ] Give page after building: click-test every Dream Partner button (link unchanged); a book page Buy ebook button; cart drawer; checkout with Test payment; Contact form sends
- [ ] Change Sylvia's test-site role from Contributor to Editor so she can use Elementor (decision 29 Oct)
- [ ] Launch: verify Elementor and Redux install on WordPress.com Personal; `content/live/` stays the block-editor launch pack (pages can be built in Elementor on live after pasting)
- [ ] Phone check of an Elementor header template with the Site header widget (drawer, sticky, bottom bar)

### 29 Oct (later): theme 1.19.5-1.20.2, posts credited to Sylvia, titles count
- [x] 1.19.5 (2b17bf0): rebuilt .min assets. Cause of "header fix not showing": WordPress resets file dates on unzip, so the stale style.min.css was served. ALWAYS run `node scripts/build-assets.js` before zipping
- [x] Header: logo no longer overlaps Home at top or scrolled (checked after 1.19.5)
- [x] 1.20.0 (9a33653): Journal index (featured post, cards, topic chips, reading time) and single post (header, readable column, share, author box, prev/next, related, CTA); side cart drawer (AJAX add to cart, remove, subtotal, View cart/Checkout, empty state, accessible); cart and classic checkout restyled, ebook-only checkout asks name, email, country; order-received downloads box; buy-box buttons same height. WooCommerce "AJAX add to cart on archives" ON, "redirect to cart" OFF. Smoke test passed, test order #6692 (no file attached to that book, so no download shown)
- [x] Test site: user `sylvia` display name "Sylvia Suhr"; all 17 posts (15 published, 2 draft) bulk-reassigned to her; byline and Meet Sylvia box show Sylvia Suhr. Live posts are still by mosemqute: fix at launch only, never re-publish posts on live
- [x] 1.20.1 (ebc5aa6): Author Support page restyled (cards, Ideal-for panels, framed enquiry form); wording unchanged; form submission not tested
- [x] 1.20.1-1.20.2 (becaefd): homepage "25 titles" now counts published books automatically ("25+ titles"; multiples of 5 with + from 10 books). Customizer strip heading = "{count} titles"
- [ ] Kindle/Amazon button: links mixed (7 Days from Fear to Freedom -> amazon.com.au; When the Word Becomes Life and Trusting God Deeper -> amazon.com). Waiting for Lightof: all to amazon.com.au, or visitor's country with AU fallback. Then add an Amazon/Kindle icon
- [ ] Author Support on phones is long (heading, three text-heavy cards, big message box); consider collapsing cards on mobile
- [ ] Ebook files for every paid product (protected copies), Stripe buy links for ~20 books, Uncategorized on When the Word Becomes Life, Rank Math focus keywords

### 29 Oct: test payments, prices, header, product page, brand, Facebook (core 0.4.4 0f9a92d; child 1.19.2 0f9a92d, 1.19.3 672625c, 1.19.4 1ec3ed1)
- [x] Core 0.4.4 on dev: "Test payment (no money)" checkout option, switched on in Settings > Sylvia's Dream > Test payments. The gateway is only registered when that box is ticked AND the site is not sylviasdream.com / www.sylviasdream.com; on live the box cannot be saved as on. Test orders get a TEST note and "[TEST, no payment]" in email subjects
- [x] Dev Checkout page switched to WooCommerce's classic checkout (the Checkout block did not list the test gateway). Recheck on live, where real gateways support the block
- [x] Full order test passed: order #6686, When the Word Becomes Life (6380, Virtual + Downloadable, file = Media 5646 When-the-Word-Becomes-Life.pdf), A$7.16, Test payment, status Completed with TEST note, download link on the order-received page and in My account > Downloads both worked, PDF opened. "New order" and "Completed order" emails logged as sent (inbox not checked). Only this one product has a downloadable file so far
- [ ] Download security: the WooCommerce link is per order, but the PDF's own uploads URL (from the old site) still opens directly. Before launch, attach protected copies of the ebook files to products rather than the public uploads files
- [x] Prices set from Amazon AU Kindle prices (Lightof's PDF of the author store, 29 Oct), except books with a Stripe link, which match their Stripe checkout: One Life 12.99, From Fear to Freedom 4.50, Hidden Key 9.99, From Chance to Choice 9.99, How to Find the Real You 9.99. Others: GYH Renew Your Mind 7.10, Learning to Recognise God's Voice 8.42, Guard Your Heart 8.42, Report of the Lord 8.35, When the Word Becomes Life 7.16, When the River Flows Again 8.42, Wisdom for Soul-Winning 8.42, Fields of Becoming 12.62, 7 Days from Fear to Freedom 1.42, Angelique Finds Her Light 8.41, The King's Way 8.41, All Shall Be Well 7.56, Angelique 8.33, Trusting God Deeper 4.15. Free: SENT, 7 Days to Trusting God, How to Write and Publish. No price (not on Amazon): Fast Forward to Success, Manifesting Miracles Now, When Fear Has the Final Word. Sylvia to confirm
- [x] Header (1.19.2-1.19.3): top-of-page logo no longer overlaps Home; checked at top and scrolled, submenus open
- [x] Product page (1.19.3-1.19.4): no quantity box for ebooks, one payment note, full-width buttons, and a short description that only repeats the end of the title (One Life: "The Narrow Path") is hidden. Checked on One Life and When the Word Becomes Life
- [ ] Product page still to tidy: in test mode books with a Stripe link show both "Buy ebook on Stripe (real payment)" and Add to cart (by design while test payments are on); When the Word Becomes Life is "Uncategorized"; its Kindle link is amazon.com, not amazon.com.au
- [x] Facebook: https://www.facebook.com/sylviasdream (Sylvia's Dream Books, from Lightof) set in Customizer footer social, Rank Math Facebook Page URL and Additional Profiles (sameAs); footer link shows
- [x] SEO brand: brand "Sylvia Suhr" (slug sylvia-suhr) on all 25 products; Rank Math > General Settings > WooCommerce > Brand = Product brands; One Life JSON-LD shows brand Sylvia Suhr
- [ ] Rank Math focus keyword per product (25): not set; no bulk field
- [ ] Repeat price, brand, Facebook and Rank Math settings on live at launch

### 28 Oct: test-site fixes after Sylvia's review email (core 0.4.3 b881379, child 1.19.0 b881379, 1.19.1 e979080)
- [x] Core 0.4.3 and child 1.19.1 active on dev. Reviewer preview switch (Settings > Sylvia's Dream, refuses to turn on at sylviasdream.com) ticked; `SD_PREVIEW_MODE` in wp-config is no longer needed
- [x] Dev user `sylvia` (sylviasuhr@gmail.com), Contributor, created without the new-user email. Lightof sets/sends her password. Not yet tested by signing in as her
- [x] DECISION (Lightof, 28 Oct): **all 25 products Published on the test site** so Sylvia can see the finished shop. Test site stays behind the password and noindex. WooCommerce site visibility changed from Coming soon to Live (Coming soon was hiding the shop from non-admins). Live rule unchanged: nothing is published on sylviasdream.com before her approval
- [x] Store notice on dev now reads: "Private preview of the new Sylvia's Dream website. Buy ebook buttons use Sylvia's real Stripe links and take real payments."
- [x] Featured Books on the homepage: random pick on every refresh (Lightof's choice instead of asking Sylvia for three). Theme 1.19.1 plus homepage shortcode `[products limit="8" columns="4" orderby="rand" cache="false"]`; checked over 3 loads. On live, WordPress.com page caching may show the same pick for a while: check at launch
- [x] Author Support added to the Primary menu as its own top-level item after About
- [x] New product field "Buy ebook link (Stripe)" (buy.stripe.com only; hides Add to cart when filled). Set from test-site page revisions (no live crawl): One Life 6376 `g2T7g401`, From Chance to Choice 6386 `17Z7g408`, From Fear to Freedom 6377 `eYP7g407`, How to Find the Real You 6385 `6sj7g400`, The Hidden Key 6378 `3g77g40j` (ebook 9.99; the $12.99 button `7wn7g40e` kept on its page). Stripe checkouts open for One Life (A$12.99), From Fear to Freedom (A$4.50), Hidden Key (A$9.99). No payment made
- [x] Page buttons restored to their Stripe links: One Life 2766 (3), From Fear to Freedom 4231 (2), The Hidden Key 6171 (3)
- [ ] Stripe links still missing on dev for: All Shall Be Well, Angelique, Angelique Finds Her Light, Guard Your Heart, Learning to Recognise God's Voice, The King's Way, When the Word Becomes Life, Wisdom for Soul-Winning (no Revisions control on these pages), SENT (earliest revision already had the Books-page link), and pages 4141, 1256. Source: `docs/LIVE-LINK-INVENTORY.md` (27 Oct) shows which live page carries which link; copy each into its product by hand after checking the button label on that live page. Also no link yet: Guard Your Heart Renew Your Mind, The Report of the Lord, Trusting God Deeper, 7 Days from Fear to Freedom, Fields of Becoming, When the River Flows Again, Fast Forward to Success, Manifesting Miracles Now, When Fear Has the Final Word (ask Sylvia where none exists)
- [ ] Prices: 16 of 25 books show no price; From Fear to Freedom shows none but its Stripe checkout is A$4.50; Hidden Key shows A$12.99 but its ebook link charges A$9.99. Ask Sylvia; never invent prices
- [ ] "Broken image" on the homepage = Fast Forward to Success (6397) has no cover, so the grid shows the placeholder; same for Manifesting Miracles Now and When Fear Has the Final Word. Needs her covers
- [ ] Test purchases on the demo: the Buy ebook buttons are her real Stripe links (real money; after payment Stripe sends buyers to the thank-you pages on sylviasdream.com). A no-money test needs either Sylvia paying and refunding herself, or a test-only payment option for the shop checkout. Decide with Lightof
- [ ] Redirects are still ON on dev (live must stay OFF until switch-over)
- [ ] Every administrator switches on two-factor sign-in (Users > Profile) and stores their recovery codes before launch (AGENTS.md rule 32; DECISIONS 27 Oct; SECURITY-AUDIT S13). Built in core 0.4.0; on dev it is still Off for every account
- [ ] Fresh sign-in test on dev (wrong password shows generic error; correct sign-in reaches Dashboard). Not done 27 Oct: the test browser could not open a private window. Lightof to test
- [ ] Confirm whether the plugin/2FA/branding can run on the live WordPress.com plan before launch (see compatibility check: `SECURITY-AUDIT.md` known limitation "WordPress.com live"; WordPress.com accounts may use their own 2FA, this plugin covers wp-login.php and WooCommerce sign-ins)
- [ ] Scan the two-factor QR code with a real phone (Google Authenticator, Microsoft Authenticator, Authy) on dev; core 0.4.1
- [ ] See the "Prove your humanity" answer box on the dev sign-in page when Jetpack shows it and confirm a typed number is readable (core 0.4.2; the question did not appear in the 27 Oct test)
- [ ] WordPress.com live plan: decide sign-in approach before launch. Admins use WordPress.com two-step sign-in (the plugin's 2FA does not cover WordPress.com sign-ins); add Settings > Sylvia's Dream switches for XML-RPC, two-factor and the login limit because wp-config cannot be edited on Personal; keep XML-RPC on for Jetpack; test sign-in right after installing on live
- [ ] Social image and Home SEO (Rank Math) to be repeated on live at launch, and Sylvia to approve the wording (dev title, description and keywords recorded in HANDOFF)
- [x] (27 Oct) Core 0.4.1 (404f4ac, QR code) and 0.4.2 (0a105be, humanity box) uploaded to dev and active
- [x] (27 Oct) Social image (media 6669) and Home Rank Math SEO on dev: title, description, Facebook/X image and text, focus keywords, global default OpenGraph image; score 85/100
- [x] (27 Oct) Core plugin 0.4.0 (65f208d) uploaded to dev and active: branded sign-in screens, generic login and lost-password errors, opt-in two-factor sign-in, admin branding. Checked visually: Welcome dashboard widget, footer text, colour scheme option, 2FA profile section (left Off), sign-in page desktop and phone, Lost password screen
- [x] (27 Oct) Child theme 1.18.1-1.18.3 on dev: real covers in Books > Start here; Free download field/button; price note shows the currency; header logo alt from the Media Library; taller full logo on desktop, compact logo on phones, narrow-phone fix; new header logo and site icon from the Sylvia's Dream Ministry logo kit. Amazon Kindle links on 22 products and paperback links on 2 (6400, 6376 One Life). All 25 products still Draft
- [x] (26 Oct, 1.8.4, f859bfe) Real covers applied on dev: One Life 2766 (media 6604), SENT 4686 (6605), From Fear to Freedom 4231 (6603). Checked signed in as admin at 1440px: each cover loads, layout and buttons render, and the block editor shows no invalid-content warning on any of the three. The earlier warning on 2766 came from the cover image block: `width`/`height` on the `<img>` without matching block attributes; removed in all three files.
- [ ] Phone-width check of pages 2766, 4686, 4231 (browser tool cannot resize; real phone needed)
- [x] Block validation (26 Oct): `author-support.html` (`sd-enquiry` group) and `heaven-on-earth.html` (first slideshow column, two `sd-band__inner` groups) were invalid because a bare `<!-- KEEP: ... -->` comment sat inside the block wrapper. Each KEEP comment is now its own Custom HTML block (`wp:html`), which renders nothing; when pasting, replace that whole block with the existing Jetpack block. Gutenberg validator: all 16 files in `content/blocks/` pass. Not re-applied to dev (Author Support 6235 and Heaven on Earth 1932 keep their current content)
- [ ] Signed-out check of the dev site behind the front-end password gate (gate has no username, so Town cannot save its password; check by hand or use an admin session)
Was: apply `content/blocks/book-one-life.html` (f04b704) to dev One Life page 2766 in the Code editor. First replace its cover src (a guess, .../uploads/2026/10/one-life.png) with the real URL of dev media 6604. Then check SENT 4686 and From Fear to Freedom 4231 show the new covers (media 6605, 6603), and check all three on desktop and mobile. Then update the cover URLs in `book-sent.html` and `book-from-fear-to-freedom.html` to media 6605/6603.
- [x] New covers (26 Oct, from Agnes): From Fear to Freedom (media 6603, product 6377, page 4231), One Life (6604, product 6376, page 2766), SENT (6605, product 6382, page 4686). 22 of 25 products have covers; still none: Fast Forward to Success 6397, When Fear Has the Final Word 6390, Manifesting Miracles Now 6398
- [x] One Life (2766) "Purchase on Amazon" buttons now go to Amazon AU paperback https://www.amazon.com.au/dp/1793312702 (Agnes). Page text says "hardcover edition": hardcover link asked of Sylvia
- [x] Live facts checked read-only 26 Oct with Agnes's admin login: two Administrators (mosemqute, Sylvia); domain registered with WordPress.com since 2019, paid to 25 Nov 2027, auto-renew, WordPress.com name servers; Personal plan renews 29 Oct 2026; Stripe connected via WordPress.com Payments ($5/month plan); WooCommerce not installed on live (11 plugins)
- [x] Kenya Ministry Training Manual page stays published (Agnes, 26 Oct)
- [x] Host fixed the cPanel licence (26 Oct); Git "Update from Remote" works again, repo at 4dccb83. Was: fix the cPanel licence on topnotchmall.co.ke (`docs/HOST-CPANEL-LICENCE.md`)
- [ ] Home page gaps against prototype v4 (26 Oct check: Latest from Sylvia, Have a book on your heart?, Meet Sylvia note and newsletter card were added in 1.5.3; still waiting: featured covers need published products, the 4th trust item needs Sylvia's approval, the newsletter form works only on live): see PROGRESS-LOG 24 Oct (Latest from Sylvia, Have a book on your heart?, newsletter form, featured covers, Meet Sylvia quote card, 4th trust item)
- [x] cPanel licence error fixed by the host (26 Oct); theme-zip upload (Replace active) still the usual deploy
- [ ] Start here welcome card wording ("New to Sylvia's books? Begin with her story, or browse every title by topic.") is ours: include in Sylvia's review; it is replaced by 3 featured covers once books are published
- [x] Launch content pack `content/live/` (26 Oct): all 16 content files with dev addresses rewritten for sylviasdream.com, plus an image list (5 October images must be uploaded to live first)
- [ ] Sylvia's verbal answers from the call (DECISIONS 26 Oct late): get them in writing, especially the three free resources and "leave it" for Manifesting Miracles Now
- [ ] Free resources now named by Sylvia (SENT for missionaries, the book-writing guide, 7 Days to Trusting God): download buttons set on dev 27 Oct (theme 1.18.1 Free download field; SENT 6382, How to Write and Publish 6400, 7 Days to Trusting God 6399, existing site files; products still Draft). Her written OK is still needed before launch
- [ ] Shop editions to add once confirmed: Angelique Legacy Edition, French, Spanish, Bahasa Indonesia and Large Print editions
- [ ] Quotation scope still open (PMF-QT-2026-0106): meta descriptions and social previews (her wording), alt text (117 of 171 images had none), schema check, Search Console and Bing, analytics, form spam protection, 2FA for admins (built in core 0.4.0; adoption tracked above), recorded training, written guide, restoration test, Heaven on Earth registration details
- [ ] Tell Sylvia, in the consolidated email, that her existing Stripe payment and Dream Partner links will all keep working (a change from the quotation's "replace" wording)
- [x] (26 Oct) Amazon descriptions for 8 books (supplied by Lightof, `project/AMAZON-DESCRIPTIONS.md`) set on dev products 6391, 6392, 6393, 6395, 6396, 6397, 6399, 6400 (still Draft)
- [x] (26 Oct night) Amazon descriptions for the remaining 13 products read from amazon.com in a browser and set on dev (Draft); editions read only. All in `project/AMAZON-DESCRIPTIONS.md` (`project/AMAZON-CATALOGUE.md`): copy from each Amazon page by ASIN
- [ ] Keep every existing Stripe payment and Dream Partner link (DECISIONS 26 Oct): at paste time fill every `#KEEP-LIVE-*` button in `content/live/` from the same live page; click-test all payment links after switch-over
- [x] (26 Oct) 23 dev products renamed to their Amazon titles (IDs 6376-6400, all still Draft); When Fear Has the Final Word (6390) and Manifesting Miracles Now (6398) unchanged; descriptions unchanged (the three books with Amazon text already had text). Was: rename the 25 dev products to the Amazon titles in `project/BOOK-CATALOGUE.md` (Amazon check 26 Oct); descriptions from each Amazon book page where Sylvia has no site text
- [ ] Migration blockers (`docs/MIGRATION-PLAN.md` section 3), remaining: list and upload missing media to live; copy final dev page content into Git; decide paste-at-launch (recommended) or staged-revision plugin; keep dev-only items (password gate, preview store notice, test links) off live
- [ ] Redesign handoff (26 Oct) gaps still open: meta descriptions and Open Graph per page (need Sylvia's wording), real form/newsletter/payment/download integrations (live only), WCAG 2.2 AA contrast check with a tool, responsive QA at 320/375/768/1024/1440 on real devices, Core Web Vitals on mobile
- [x] Browse by topic matches the prototype; phone bar docked (theme 1.12.0, 26 Oct). Topic links open empty category pages until books are published at launch
- [x] Polish on every ordinary page and the Journal (theme 1.11.0, 26 Oct); Home and WooCommerce Shop/Cart/Checkout/My account left as they are
- [x] (26 Oct) Your Free Gift: embed replaced by a plain "Free Downloads" link. Was: the "Free Downloads" card is a WordPress post embed (iframe), so the theme cannot style its dark-on-dark text. Replace it with a plain link or button to /free-7-day-devotional/ (needs an edit to the page; wording unchanged)
- [ ] TO ENSURE YOU END UP GOING TO HEAVEN (2458): text promises a free ebook below, but no download button shows. Ask Sylvia whether a download should be there (no free downloads without her written OK)
- [ ] Shop For Books: no book grid until products are published at launch (known)
- [ ] Grace for the Journey: text says "Enter your email below to subscribe" but no sign-up form shows on dev (dev is not connected to WordPress.com, by decision). Check on live at launch; if the form still does not show, ask Sylvia about the wording
- [x] 1.10.1: Heaven on Earth third video visible on desktop; Give amount buttons aligned
- [x] Page polish extended to Give, Heaven on Earth, Kenya manual, Contact, Grace for the Journey (theme 1.10.0, 26 Oct). Give amounts are still test placeholders; Heaven on Earth still waits for the hand paste of the new layout
- [x] About pages fixes, theme 1.9.1-1.9.2 (26 Oct): card heading alignment, card paragraph spacing, Podcasts interview card, More videos as three plus a centred two (1.9.2)
- [x] About pages polish, theme 1.9.0 (26 Oct): My Story, Invite Sylvia to speak, Podcasts & Videos, Author Support. A real photo of Sylvia would replace the My Story monogram card (photo still awaited from Sylvia)
- [x] Phone bottom bar redesigned (1.8.5): Home, Books, Ministry, Give; More removed; floating rounded bar
- [x] PHONE-QA-v4-NAV in the Customizer Mobile preview (26 Oct, 1.8.5): items 1, 2, 4, 7-15, 17 pass; #9 failed (Books drawer links two per row), fixed in 1.8.6
- [ ] Real-phone check of the v4 navigation (now 1.8.6): items 3, 5, 6, 16, 18, 19 cannot be tested in the preview (thumb reach, home indicator / gesture bar, address-bar scroll, keyboard, rotation, zoom / large text) (iPhone and Android, 320-430px): bottom bar clearance, drawer, no sideways scroll, wordmark
- [ ] "Invite Sylvia to speak" page (dev ID 6511) **published on dev 24 Oct at Agnes's choice** so the About menu link stops returning 404. Wording still needs Sylvia's approval before launch; change or unpublish it if she asks
- [x] Other languages: Français, Español, Bahasa Indonesia language links; Kenya Ministry Training Manual under Ministry (26 Oct, theme 1.8.3)
- [x] Books > Browse by topic "Uncategorized" and "Coming soon": hidden on the front end while empty (theme 1.8.4). Verified on dev 26 Oct: menu shows All books, From Fear to Freedom, SENT
- [x] (26 Oct) Heaven on Earth (1932) on the new layout: its two Jetpack slideshows and contact form were turned into synced patterns (6636, 6637, 6639) and the page pasted from `content/blocks/heaven-on-earth.html`; no editor warning; slideshows, form, GoFundMe, videos and the existing Dream Partner Stripe link all checked
- [ ] Visual check of SENT and From Fear to Freedom pages (automated screenshots timed out)
- [ ] Verify the language suggestion card with a French/Spanish/Indonesian browser
- [ ] Mark 3 confirmed books as Featured so the Books mega menu shows "Start here" (after products are published)
- [x] Build child theme 1.1.0 per `docs/NEXT-BUILD-1.1.0.md` (done 23 Oct)
- [x] `.github/workflows/checks.yml` added by Moses; PHP lint 8.0-8.3 and check-theme.js pass
- [ ] Trust strip item 4 and "Every purchase helps" line: add to the pattern only after Sylvia approves
- [x] Deploy 1.1.0 to dev; approved 6-item menu; Jetpack (Forms) on dev; Home "Meet Sylvia"/"Read Sylvia's story" links fixed to /my-story/
- [x] Rebuild Home, Books and Contact on dev from `content/blocks/*.html` (23 Oct; old content kept as revisions)
- [x] Author Support on dev: Jetpack enquiry form restored, two intro paragraphs, same-page `#book-enquiry` button
- [x] Dev Home blocks: change "Meet Sylvia" and "Read Sylvia's story" button links from /about/ to /my-story/ (the expanded blocks kept the old pattern link; patterns are fixed in the repo now)
- [x] (23 Oct) Books and Contact page headers still show placeholder text ("Small heading", "Page title", "A short introduction to this page."): replace with the prototype wording (Books: "The bookshop" / "Books by Sylvia Suhr" / "eBooks delivered instantly by secure download. Paperbacks and Kindle editions through Amazon."; Contact: "Contact" / "Let's talk" / "Questions about a book, a download, speaking or partnering, Sylvia would love to hear from you.")
- [x] Home testimonials placeholders removed from dev and from `content/blocks/home.html` (23 Oct)
- [x] (da977d5, deployed; Agnes chose /shop-for-books/) Shop journey: Home book buttons and the Books CTA strip go to /shop/ (WooCommerce product archive, empty while products are Draft) while the menu uses /shop-for-books/ (block-based Books page). Recommended: /shop-for-books/. Waiting on Agnes's choice; then update patterns (sdc_shop_url) and dev pages
- [x] (f0ab2bc, deployed) Mobile 320px: header wordmark clipped behind the action icons; store notice overlaps the header at the top of the page (theme CSS fix)
- [ ] Newsletter sign-up on the Home newsletter section does not render on dev (no WordPress.com connection, by decision); check on live at launch
- [x] (stale; done 1.7.0, form checked 26 Oct) Author Support on dev: restore the enquiry form (live likely uses a CoBlocks or Crowdsignal form; those plugins are on live, not dev), split the two intro lines back into two paragraphs, fix the top button to the same-page `#book-enquiry` anchor. Wording itself must stay exactly as live.
- [x] Mobile: store notice overlap fixed (f0ab2bc); pointer taps work in the 320px preview. Still confirm on a real phone
- [x] Footer widgets: theme areas empty on dev; inactive Search, Recent Posts, Recent Comments removed (26 Oct). 404 "Browse the books" verified on dev: links to /sylviasdream/shop-for-books/ (1.8.4).
- [ ] Dev clean-up from QA (remaining): My Story run-together sentence and repeated intro, Ministry repeated intro and "dav" captions (fix only with Sylvia's wording)
- [x] Dev: book buy.stripe.com links replaced with /shop-for-books/ and public .docx links removed from ordinary pages (`docs/LEGACY-LINK-MAP.md`)
- [x] SUPERSEDED 26 Oct (payments rule, DECISIONS): do not repeat the `docs/LEGACY-LINK-MAP.md` replacements on live. Was: repeat the replacements on live, with Sylvia's written OK; point each button at its product page once products are published
- [x] SUPERSEDED 26 Oct: old download pages and files stay as they are (payments rule); only noindex protection applies. Was: follow `docs/BUYER-TRANSITION-PLAN.md` (plan written 23 Oct; Phase 0 before launch)
- [ ] Email to Sylvia drafted 23 Oct (reviews, free guide, OK for old book Stripe links); send only after Moses approves
- [ ] Launch: live Jetpack Newsletter emails new posts by default; publish no posts during switch-over without checking, and confirm the email byline shows Sylvia, not "mosemqute"
- [ ] Launch: remove the street address and town/postcode from the live Contact page (Australia only), with Sylvia's OK
- [ ] Launch: decide whether MailPoet (2 unconfirmed records) stays; Jetpack Newsletter is the real list
- [ ] Do not connect the dev site to Sylvia's WordPress.com account and never import her subscriber export anywhere
- [ ] Visual QA at 390px, tablet, desktop; full `docs/QA-CHECKLIST.md`
- [ ] SEO pass (audit 26 Oct, `docs/ALT-TEXT-AND-SEO-AUDIT.md`): no meta descriptions or Open Graph tags on any page; JSON-LD only on Home. To do: meta descriptions (her wording), Open Graph and Article/Breadcrumb schema in the core plugin, shorter Heaven on Earth title, live robots/sitemap check
- [ ] Alt text (audit 26 Oct): 194 of 219 images have no saved alt text; book covers now automatic (theme 1.16.1); next, describe only the images shown on published pages (ministry photos, blog images); delete junk images on live with Sylvia's OK
- [ ] Confirm the restoration-help policy for the 3-month period (`SUPPORT-AND-RESTORATION.md`)
- [ ] Create the private Google Drive folder "Sylvia's Dream - Backups (private)"
