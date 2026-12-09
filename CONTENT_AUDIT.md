# Bigfoot BDS content audit

**Rechecked:** 8 December 2026  
**Scope:** six canonical public pages in the current Bigfoot BDS page sitemap, shared site header/footer, and the Bigfoot BDS YouTube material retained in the redesign.

## Canonical public pages

The live page sitemap lists six canonical pages. Their substantive copy is represented in `index.html`; repeated header/footer details are consolidated once in the single-page layout.

| Current page | Content represented |
| --- | --- |
| [Home](https://bigfootbds.com/) | The full business-development headline; Hope, British Columbia and Western Canada positioning; the regional-experience/relationships paragraph; “right buyers, right projects, right time”; the operations/market-work paragraph; all six “What we do” bullets; booking CTA and phone number; YouTube subscription invitation. |
| [Business Services](https://bigfootbds.com/business-services/) | The complete services introduction; all seven services and their descriptions; all four published FAQ questions and answers; introductory-call CTA; YouTube invitation. |
| [Our Experience](https://bigfootbds.com/our-experience/) | Bigfoot BDS introduction; move to Hope in 2026 after a decade in Prince Rupert and Kitimat; Steven Williams and Leanne Enns’ published roles and locations; the complete “credibility over size” statement; booking CTA. |
| [Indigenous Partnerships](https://bigfootbds.com/indigenous-partnerships/) | Partnership introduction; Leanne’s Prince Rupert/Northwest presence and Hope headquarters; all four areas of support; booking CTA; “A partnership in action” and the AF Echo Bay video. |
| [Partner With Bigfoot](https://bigfootbds.com/partner-with-bigfoot/) | Full introduction; all partner audiences; the three partnership models; booking CTA, phone and Steven’s LinkedIn; Organization, Contact name, Email, What you offer, What you are seeking, Your website (optional), and Send Message; separate-review note. |
| [Contact](https://bigfootbds.com/contact/) | Hope/Western Canada location; phone; Steven’s email; introductory-call link; free, no-strings website-review offer; Name, Company, Email, Phone (optional), Your website (optional), What are you working on?, and Send Message. The location links to a map. |

The homepage and Indigenous/Partner pages repeat the YouTube subscription invitation; it is presented once in the dedicated YouTube section rather than repeated verbatim in each section. Shared contact details are likewise kept together in the utility bar, contact panel, and footer.

## Shared site details

- Current Bigfoot logo, “Contact for support” phone line, and `(587) 988-4638` are in the compact header/utility row.
- Footer includes About Company, Hope, the phone number, both published email addresses, YouTube, all six useful links, current-year copyright and the RansTech Digital credit.

## Legacy Elementor routes

The sitemap also listed 19 `/elementskit-content/` component routes. They were reviewed in the earlier audit: these are reusable legacy widget/menu fragments containing generic theme-demo navigation, placeholder business copy, sample pricing, blank menu fragments, or Lorem Ipsum/edit-me text, not additional canonical Bigfoot service/team/contact pages. They are not added to the public-facing redesign.

## YouTube extension

The redesign includes 12 researched full-video links and 14 recent Shorts, with local thumbnails. Bigfoot video embeds load only after an explicit click; the thumbnails link to the matching original videos. The archive is additional channel material, not a replacement for any of the six site pages.

## Content and behavior checks

- Seven service rows, six homepage capability bullets, four FAQ items, 12 unique full-video IDs and 14 Shorts are in the page.
- All intake fields and required/optional states have been retained from the current pages.
- The hero retains a licensed, clearly illustrative forest aerial. The worksite stock clips have been removed; an original 12-second motion graphic now tells the Bigfoot BDS process without pretending to show clients or team members.
- The static prototype forms open an email draft and do not store visitor data. The WordPress theme forms submit through `wp_mail()` after server-side validation.
- The palette follows the supplied Bigfoot BDS logo: forest greens `#204C39` and `#295F48`, leaf green `#859F3D`, and gold `#F6DA76`. The exact gold is used for key accents. No pictographic emoji or decorative Unicode arrows are used.
