# Phase 1: Content audit of the existing website

Source reviewed: https://alphasolutions.com.np/ (read-only review on 6 December 2026; nothing on the live site was changed).

The current site is a WordPress install. It has a small amount of genuine company content, several template leftovers, and some placeholder links. This document lists what to keep, what to fix, what to drop, and the URL redirect map for launch.

## 1. Company facts found on the live site (retain, after confirmation)

| Item | Value on live site | Status |
|---|---|---|
| Legal name | Alpha Financial Solutions and IT Services Pvt. Ltd. | Keep |
| Location | Kageshwori Manohara-09 (old site) | Changed to Ward No. 10, Anamnagar, Kathmandu (confirmed 9 Dec 2026); Google Maps pin supplied |
| Phone | +977 986-1331823 | Keep |
| Email | info.alpha76@gmail.com | **Confirmed by the company (8 Dec 2026).** info@alphafinancial.com on the old site is not used. A domain email such as info@alphasolutions.com.np is still recommended later |
| Established | 2078.08.01 B.S. | Keep. Note: the header also says "since 2020", which does not match 2078 B.S. (around November 2021). Confirm |
| Experience | "5 years" of operation; "senior consultants with over 30 years of experience" | Confirm wording before reuse |
| Office hours | Footer says "24 hours" support | Sunday to Friday, 9 AM to 6 PM; consultations arranged any day, any time, at the office or the client's (confirmed 9 Dec 2026) |
| Company registration no. / PAN / VAT no. | Not shown | [PLACEHOLDER] Add only if the company wants to display them |
| Social media | Three icons, all linking to "#" | [PLACEHOLDER] Provide real Facebook / LinkedIn URLs or remove |
| Logo | /wp-content/uploads/2025/11/123e.png | Request the original vector (SVG/AI) logo file |

### Vision (live site, retain)
To be a trusted professional services firm in Nepal offering integrated audit, tax, corporate and software solutions.

### Mission (live site, retain)
Provide ethical audit and tax services, simplify compliance, offer loan advisory, develop business software, and build long-term client relationships.

## 2. Services found (retain and restructure)

The live site groups services in two ways. The new site will use the six-service structure from the brief.

| Live service | New home |
|---|---|
| Audit, Taxation and Financial Advisory | Split into Internal Audit & Audit Support, Taxation & Compliance, Business Consultancy. The firm holds no ICAN certificate of practice (confirmed 9 Dec 2026), so statutory audit is not offered as a firm service |
| Corporate and Regulatory Services | Corporate & Regulatory Services |
| Software Development and IT Solutions | IT & Software Development |
| Business Registration & Licensing | Corporate & Regulatory Services (sub-service) |
| Accounting & Bookkeeping | Accounting & Bookkeeping |
| Taxation & Compliance | Taxation & Compliance |

Sub-services listed on the live "Audit, Taxation and Financial Advisory" page (all retained):

1. Income tax, VAT and withholding tax compliance
2. Tax clearance certificates and representation before tax authorities
3. Preparation and review of financial statements
4. Accounting and regulatory advisory
5. Bank loan advisory and documentation support
6. Financial projections, cash flow forecasting and bank feasibility reports
7. Business valuation, net worth certification and financial due diligence

## 3. Projects (retain, details needed)

All three are listed under "IT Service" with no description and no link.

1. Restaurant Management System
2. Accounting Software for Travel Agency
3. Inventory Management System

Needed for each: one-paragraph summary, client type (can stay anonymous), key features, technology used, year, and 2-3 screenshots. [PLACEHOLDER]

## 4. Team (retain, confirm wording)

| Name | Role shown on live site |
|---|---|
| Kajiram Khadka | Director & Senior Consultant, Audit, Taxation & Corporate Advisory |
| Roshan Khadka | Director, Technology & Business Advisory (BSc CSIT, MBA IT) |
| Rojan Khadka | Business Consultant, Semi-Qualified Chartered Accountant |
| Manish Khatri | Administrative Manager, Operations & Client Coordination |

Professional photos are needed. Each person should approve their title and qualification line before launch.

## 5. Content to drop

- **Testimonials**: all three (Md Nadim Khan, Rongila Maiya, Shafiul Amin) are template filler with lorem ipsum text. Do not migrate. Collect real, permissioned client quotes instead.
- **Statistics** "95% Happy Customers" and "100% Client Satisfaction" (typo "Setisfaction"): not backed by data. Drop unless the company has a source.
- **Hero line** "Your Business Find Better Solution": replaced by the new headline.
- **Vimeo video** https://vimeo.com/280293143: appears to be a template stock video. Drop unless it is the company's own.
- **Newsletter block**: no evidence it is connected to a mailing list. Drop for now.
- **Notices page**: currently empty. The page is kept as a new Notices section.

## 6. URL inventory and 301 redirect map

| Current URL | New URL | Action |
|---|---|---|
| / | / | Same |
| /about-us/ | /about-us/ | Same (keep slug) |
| /contact/ | /contact/ | Same (menu label becomes "Contact Us") |
| /projects/ | /projects/ | Same (archive of Projects) |
| /notices/ | /notices/ | Same (archive of Notices) |
| /team/ | /about-us/#team | 301 |
| /services/finance-services/ | /services/ | 301 |
| /services/it-service/ | /services/it-software-development/ | 301 |
| /service/audit-taxation-and-financial-advisory/ | /services/internal-audit/ | 301 |
| /service/corporate-and-regulatory-services/ | /services/corporate-regulatory-services/ | 301 |
| /service/software-development-and-it-solutions/ | /services/it-software-development/ | 301 |
| /service/business-registration-licensing/ | /services/corporate-regulatory-services/ | 301 |
| /service/accounting-book-keeping/ | /services/accounting-bookkeeping/ | 301 |
| /service/taxation-compliance/ | /services/taxation-compliance/ | 301 |

The redirects are already coded in `wp-content/plugins/alpha-core/includes/redirects.php`, so they go live with the plugin and need no extra redirect plugin.

Before migration (Phase 9), run a full crawl of the live site and check Google Search Console for any other indexed URLs (blog posts, attachment pages, `/service/` children) and add them to the map.

## 7. Information requested from the company

1. ~~Correct official email address~~ Confirmed: info.alpha76@gmail.com.
2. Confirm founding date wording (2078 B.S. vs "since 2020").
3. Office hours.
4. Original logo files.
5. Real social media links.
6. Project details and screenshots.
7. Team photos and approved titles.
8. Real client testimonials with permission (optional).
9. Any membership, registration or licence the firm is allowed to display. Nothing is displayed until this is confirmed in writing.
10. Google Maps location.
