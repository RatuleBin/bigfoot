# Bigfootbds content audit

**Rechecked:** 8 December 2026  
**Scope:** six canonical public pages in the current Bigfootbds page sitemap, shared site header/footer, and the Bigfootbds YouTube material retained in the redesign.

## Canonical public pages

The live page sitemap lists six canonical pages. Their substantive copy is represented in `index.html`; repeated header/footer details are consolidated once in the single-page layout.

| Current page | Content represented |
| --- | --- |
| [Home](https://bigfootbds.com/) | The full business-development headline; Hope, British Columbia and Western Canada positioning; the regional-experience/relationships paragraph; “right buyers, right projects, right time”; the operations/market-work paragraph; all six “What we do” bullets; booking CTA and phone number; YouTube subscription invitation. |
| [Business Services](https://bigfootbds.com/business-services/) | The complete services introduction; all seven services and their descriptions; all four published FAQ questions and answers; introductory-call CTA; YouTube invitation. |
| [Our Experience](https://bigfootbds.com/our-experience/) | Bigfootbds introduction; move to Hope in 2026 after a decade in Prince Rupert and Kitimat; the complete “credibility over size” statement; booking CTA and regional-experience visual. |
| [Indigenous Partnerships](https://bigfootbds.com/indigenous-partnerships/) | Partnership introduction; Hope, Prince Rupert, Kitimat and Western Canada context; all four areas of support; booking CTA; “A partnership in action” and the AF Echo Bay video. |
| [Partner With Bigfoot](https://bigfootbds.com/partner-with-bigfoot/) | Full introduction; partner audiences and three partnership models; booking CTA, phone, email, and LinkedIn links. No partner intake form is shown. |
| [Contact](https://bigfootbds.com/contact/) | Hope/Western Canada location; phone; both published email addresses; introductory-call link; general message form with Name, Company, Email, Phone (optional), and What are you working on? The location links to a map. |

The homepage and Indigenous/Partner pages repeat the YouTube subscription invitation; it is presented once in the dedicated YouTube section rather than repeated verbatim in each section. Shared contact details are likewise kept together in the utility bar, contact panel, and footer.

## Shared site details

- Current Bigfoot logo, “Contact for support” phone line, and `(587) 988-4638` are in the compact header/utility row.
- Footer includes About Company, Hope, the phone number, both published email addresses, YouTube, all six useful links, current-year copyright and the RansTech Digital credit.

## Legacy Elementor routes

The sitemap also listed 19 `/elementskit-content/` component routes. They were reviewed in the earlier audit: these are reusable legacy widget/menu fragments containing generic theme-demo navigation, placeholder business copy, sample pricing, blank menu fragments, or Lorem Ipsum/edit-me text, not additional canonical Bigfoot service/team/contact pages. They are not added to the public-facing redesign.

## YouTube extension

The redesign includes 12 researched full-video links and 14 recent Shorts, with matching local thumbnails except the AF Echo Bay partnership video, which uses its current official YouTube thumbnail. Relevant videos are surfaced with the service, Bigfoot overview, Indigenous partnership, and Partner With Bigfoot sections; the archive remains available for the broader channel. All embeds load only after an explicit click, and each poster links to its matching original video.

## Content and behavior checks

- Seven service rows, six homepage capability bullets, four FAQ items, 12 unique full-video IDs and 14 Shorts are in the page.
- Partner inquiries use direct contact links, not an intake form. The general contact form keeps its required and optional fields and uses server-side validation in the WordPress theme.
- The hero uses licensed, clearly illustrative forest footage. The services explainer, “A note from Bigfoot,” the AF Echo Bay “A partnership in action,” and the Partner With Bigfoot overview use matching public YouTube videos, embedded only after a visitor activates each poster.
- The static prototype's contact form opens an email draft and does not store visitor data. The WordPress contact form submits through `wp_mail()` after server-side validation.
- The palette follows the supplied Bigfootbds logo: forest greens `#204C39` and `#295F48`, leaf green `#859F3D`, and gold `#F6DA76`. The exact gold is used for key accents. No pictographic emoji or decorative Unicode arrows are used.
