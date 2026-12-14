# Design system (v3, 9 December 2026)

The first two designs were rejected because they looked machine-made. v3 aims to look like the website of a real Kathmandu firm, built by a person who knows the business.

## Principles
- One typeface, **Mukta**, for English and Devanagari. No serif display font, no letter-spaced labels above headings.
- Plain, specific copy in place of slogans: say what the firm does, for whom, and where.
- Layouts change from section to section (split hero, wide table, list, steps, people, two columns). No rows of identical icon cards.
- Real photos first. At RK's request (13 Dec 2026) quiet, faceless royalty-free stock photos (Unsplash) fill the opening, "Who we work with" and About slots until real photos are uploaded in the Customizer. No stock photos of people posing as the team.
- Local context: the Nepali company name under the English one, Nepali-calendar tax dates, office address and hours up front.

## Colour
| Token | Value | Use |
|---|---|---|
| navy | #142B49 | Text headings, buttons, the compliance-dates band, footer |
| blue | #2476B9 | Links |
| gold | #C8A45D | One button per band at most, date labels, hairline accents |
| grey | #f4f5f7 | Alternate section background |
| rule | #dde1e6 | Hairlines and table rules |

## Components
- Buttons: 2 px radius, navy filled, navy outline, gold for the calendar band only.
- Header: grey top bar (phone, email, address, hours), logo (from the old website until a new one is uploaded), menu, "Book a meeting".
- Homepage order: opening (headline, photo, office hours bar), about the firm, what we do, tax and compliance dates, who we work with, working with us and steps, people, software and articles, visit or call us.
- Inner pages: grey page header with breadcrumbs, a sticky "On this page" list on service pages, FAQ accordions, the same visit block before the footer.

## Breakpoints
1180 px (menu collapses), 960 px (columns stack), 640 px (phone).

## Added in v1.2 (13 Dec 2026)
- Price note: one line with a gold top rule and a small-print footnote, not a pricing table.
- Client quotes: one lead quote across the column, others in two columns below, hairline rules; no cards, no star ratings, no photos.
- WhatsApp/Viber: a single green "Chat with us" pill at bottom right that opens a two-item menu; plain outlined links elsewhere.
- FAQ and Downloads pages reuse the service-page layout (sticky topic list, accordions, ruled rows).
