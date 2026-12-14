# Administrator guide

For staff who update the Alpha Financial Solutions website. No coding is needed for anything in this guide.

Log in at `https://alphasolutions.com.np/wp-admin/`. After logging in, the **Dashboard** has a panel called **Manage the Alpha website** with shortcuts to everything below.

## Who can do what

| Role | Can do |
|---|---|
| **Administrator** | Everything, including company details, homepage text, menus, users and plugins. Keep to one or two people. |
| **Editor** | Articles, notices, services, projects, team, client quotes, FAQs, downloads, images, and reading inquiries. Cannot change settings or plugins. Give this role to staff who update content. |
| **Author** | Write and publish their own articles only. |

Add users in **Users > Add New**. Use a strong password for each person and never share logins.

## 1. Company details and homepage text

**Appearance > Customize > Alpha website settings** (Administrators only).

- **Company details**: name, Nepali name, PAN, phone, **WhatsApp and Viber numbers**, the **floating chat button** on/off switch, email, address, office hours, onsite consultation note, logo address (used until a logo is uploaded under Site Identity), Google Maps embed link, Facebook and LinkedIn links, Google Maps link. These appear in the header, footer, contact page and in search-engine data.
- **Homepage: Hero**: headline, supporting text, the two buttons and the main photo.
- **Homepage: About**: introduction, vision, mission, commitments and the About page photo.
- **Homepage: Section headings**: the heading and intro of each homepage section, the photo beside "Who we work with", and the heading of the client quotes section.
- **Prices**: the "VAT filing from just Rs 1,000*" line, its one-line description and the footnote. Untick **Show the price note** to hide it everywhere. Keep the asterisk in the line whenever there is a footnote.
- **Homepage: Consultation banner**: the navy banner that closes most pages.

Changes show in the preview on the right. Click **Publish** to make them live.

Logo: **Appearance > Customize > Site Identity > Logo** (SVG or PNG, at least 320 px wide). Until a logo is uploaded, the site shows the text "Alpha".

## 1a. Photos (replacing the stock photos)

Until real photos are uploaded, three places show royalty-free stock photos from Unsplash (free for commercial use, no credit needed): the homepage opening photo, the photo beside "Who we work with", and the About page photo. The travel agency project also uses a stock photo.

**Yes, you can change all of them from the admin, without code:**

| Photo | Where to change it |
|---|---|
| Homepage opening photo | Appearance > Customize > Alpha website settings > **Homepage: Hero > Main photo**. Click *Select image*, upload, then **Publish**. |
| "Who we work with" photo (portrait) | Customize > Alpha website settings > **Homepage: Section headings > Photo beside "Who we work with"** |
| About page photo | Customize > Alpha website settings > **Homepage: About > Photo on the About page**, or set a **Featured image** on the About Us page |
| Project pictures | **Projects** > open the project > **Featured image** (right-hand column) > Update |
| Team photos | **Team** > open the person > **Featured image** |

An uploaded photo always replaces the stock photo. The caption "Our office in Anamnagar, Kathmandu" appears only under a photo you upload, never under the stock photo. To use a different stock photo instead, paste its address into the **Stock photo address** field under each photo.

## 1b. WhatsApp and Viber

The green **Chat with us** button at the bottom right of every page opens WhatsApp or Viber with the company number. The same links appear in the footer, on the Contact page and in the "Visit or call us" block. Change the numbers in **Customize > Company details** (digits only with the country code, e.g. `9779861331823`). Viber links open the Viber app, so they work on phones and computers where Viber is installed.

## 1c. Popup notice (notices, offers, ads)

A box that appears as soon as someone opens the website. Visitors close it with the X, the Skip link, the Esc key or by clicking outside it.

Edit it in **Appearance > Customize > Alpha website settings > Popup notice**:

- **Show the popup**: tick to turn it on, untick to turn it off.
- **Show it on every page load**: leave this unticked so a visitor sees it once per visit, not on every page they open. When you change the wording, everyone sees the new version once.
- **Small label**, **Heading** and **Text**: the message. Leave a blank line between paragraphs.
- **Image or poster** (optional): upload a banner or a designed poster. A tall poster is shown in full and the box scrolls on small phones. A poster with all the text built into it can go up with the heading and text left empty.
- **Button text** and **Button link** (optional): for example "Read the notice" and `/notices/tax-amnesty-poush-2083/`, or a WhatsApp link.
- **Start showing on** and **Stop showing after** (optional): the popup switches itself on and off on those dates, by Nepal time.

The site ships with a sample popup for the tax amnesty that runs until 14 January 2027 (end of Poush 2083). After that date it stops showing on its own.

## 2. Services

**Services** in the left menu. There are six; each has its own page.

- **Title** and main text box: the page heading and the overview paragraphs.
- **Excerpt** (in the right-hand panel): the one-line summary shown under the heading and on lists.
- **Order** (Page Attributes): lower numbers appear first.
- **Service settings** box: show on homepage (up to 4), feature as a large card (use for Audit and Consultancy), homepage title, key points.
- **Service page sections** box, one item per line:
  - *What we offer*: `Title | Description`
  - *Benefits*: one benefit per line
  - *Who it helps*: `Title | Description`
  - *Frequently asked questions*: `Question | Answer`

  Leave a box empty to hide that section. FAQs are also sent to Google as structured data automatically.

## 3. Projects

**Projects > Add new**. Add a title, a description in the main box, a short summary in **Excerpt**, a **Featured image** (screenshot, ideally 1600 x 1000 px) and the **Project details** (client type, technology, year, live link). Untick "Details still to be supplied" once the project is complete.

The starter projects show their pictures from the old website through **Image address from the old website**. When the site moves to the live domain those files stay where they are. To replace one, set a **Featured image**; it always wins over the address.

## 4. Articles (Insights and Resources)

**Posts > Add New**. Write the article, choose a **Category** (for example Taxation, Audit, Accounting, Regulatory, Technology), add a featured image if you have one, and publish. The homepage shows the three latest articles automatically. Each article ends with a short "general information, not advice" note.

## 5. Notices

**Notices > Add new**. Give the notice a clear title (for example "Office closed for Dashain"), write the details, choose a **Notice type**, tick **Mark as important** if needed, and publish. To attach a PDF, upload it in **Media > Add New**, copy its URL, and paste it into **Attachment link**.

## 6. Team members

**Team > Add new**. The name is the title. Add **Position**, **Qualifications** (only as approved by the person), an optional LinkedIn link and a **Featured image** (portrait photo, 720 x 900 px works best). Use **Order** to control the sequence. Team members appear on the homepage and the About Us page.

The four starter team members show their photos from the old website through **Photo address from the old website**. Set a **Featured image** to replace a photo.

## 7. Client names and quotes

**Client quotes > Add new**.

1. Title: the client's name (a person, or a business name if they prefer).
2. Main box: what they said, in their words.
3. **About the client** box (optional): position or type of business, for example "Owner, trading firm, Kathmandu". Do not add registration, PAN or VAT numbers or other company details.
4. Tick **Show on the homepage** for the quotes you want on the homepage (the first three are shown; use **Order** to choose which comes first). All published quotes appear on the About Us page.
5. **Publish**.

The "What clients say" section stays hidden from visitors until the first quote is published. Only publish quotes the client has agreed to share.

## 7a. FAQs

**FAQs > Add new**. The question is the title and the answer goes in the main box (links and lists are fine). Choose a **FAQ topic** (Working with us, Fees, Tax and VAT, Company registration and OCR, or a new one) and use **Order** to sort questions within a topic. The FAQ page is at `/faq/` and is sent to Google as structured data automatically.

## 7b. Downloads

**Downloads > Add new**.

1. Upload the PDF in **Media > Add New**, open it and copy its **File URL**.
2. In the download, give it a title, paste the URL into **File address**, add details such as "PDF, 2 pages, FY 2083/84", and write one sentence in **Excerpt**.
3. Publish. It appears on `/downloads/`.

To replace a file (for example next year's TDS chart), upload the new PDF and paste its URL into the existing download. The four starter files (TDS rate chart, deadline checklist, company registration checklist, OCR filing steps) were checked on 13 December 2026 and must be reviewed after each budget.

## 7c. Starter articles and the amnesty notice

Five Insights articles (Finance Act 2083 changes, salary tax 2083/84, VAT, TDS rates, OCR annual filings) and one notice (the Finance Act 2083 amnesty, deadline end of Poush 2083) were written and checked against the Finance Act 2083, IRD notices and the Companies Act 2063 on 13 December 2026. Edit them like any post. After Poush 2083, move the amnesty notice to the trash or mark it as expired.

## 8. Website inquiries

Every message sent from the Contact page is saved under **Inquiries** and emailed to the company email address. A red number on the menu shows how many are new.

Open an inquiry to read it, then set its **Status** to *In progress* or *Closed* and click **Update**. Inquiries are private and never shown on the website.

The form blocks most spam automatically (hidden trap field, timing check, limit of 5 messages per hour per connection, security token). No extra plugin or captcha is needed.

If emails do not arrive, ask the web host to configure email sending (an SMTP plugin such as "WP Mail SMTP" connected to the company mailbox is the usual fix). Inquiries are still saved in the admin even when email fails.

## 9. Images

- Upload in **Media > Add New** or directly while editing.
- Use JPEG for photos and PNG or SVG for logos. Keep files under 1 MB where possible; WordPress makes smaller copies automatically.
- Always fill in **Alternative text** with a short description of the image (for example "Our team at the Kathmandu office"). This helps visually impaired visitors and search engines.
- Allowed file types are images, PDF, Word and Excel. Other types are blocked for security.

## 10. SEO (search engines)

Every page, article, service, project and notice has an **SEO** box:

- **SEO title**: about 60 characters. Leave blank to use the page title.
- **Meta description**: about 155 characters summarising the page. This is often what Google shows under the link.
- **Hide this page from search engines**: for thank-you or internal pages only.

The sitemap is generated automatically at `/wp-sitemap.xml`. Submit it once in Google Search Console after launch.

## 11. Menus

The main menu already matches the agreed navigation. To change it, go to **Appearance > Menus**, create a menu, tick **Primary menu**, and save. Once a menu is assigned, it replaces the built-in one.

## 12. Backups and updates

- Install one backup plugin (UpdraftPlus is recommended) and schedule a **daily database** and **weekly files** backup to remote storage (Google Drive or Dropbox). Keep at least 14 copies.
- Before updating WordPress or plugins, make a fresh backup.
- Update WordPress, plugins and the PHP version regularly (or ask the host to).
- Keep the **Alpha Core** plugin active at all times. Deactivating it hides services, projects, notices and the contact form (nothing is deleted).

## 13. Starter content

**Tools > Alpha starter content** re-creates any missing starter pages (including FAQ, Downloads and Privacy Policy), services, projects, team entries, articles, FAQs and downloads. It never changes or deletes existing content.

## 14. Items to replace before launch

When logged in, dashed gold tags show on the website wherever content still needs to be supplied. Visitors who are not logged in never see these tags. As of 13 December 2026 none are left. Still to supply: real office and team photos, project screenshots, and a LinkedIn link if wanted. (Client quotes, the Nepali name and the Facebook link were supplied on 13 December 2026.)

## 15. Privacy policy

The Privacy Policy page (`/privacy-policy/`, linked in the footer) was written for this site: the contact form, WhatsApp/Viber, Google Maps and Fonts, and Unsplash photos. Edit it under **Pages** if anything changes, for example if you add analytics.

## Salary tax calculator (yearly update)

The page lives at `/salary-tax-calculator/` and is linked from the main menu, the footer and the homepage tax-dates band. Its rates are in one file, `wp-content/themes/alpha-theme/inc/tax-rates.php`. After each budget (usually Jestha, in force from 1 Shrawan), a developer updates the fiscal year label, the tax bands, the deduction limits and the source note in that file. Nothing else needs to change. Check the figures against the Finance Act or the Inland Revenue Department before publishing.

**Payroll Tax Calculator (for employers).** The page `/payroll-tax-calculator/` uses the same rates file, so it updates with the salary calculator. On a site set up before v1.4.0, create it once: Pages > Add New, title "Payroll Tax Calculator", slug `payroll-tax-calculator`, no content. Its Excel and CSV templates are in `alpha-theme/assets/files/` and are named after the fiscal year; after a budget, rebuild them with `docs/tools/make_payroll_template.py <theme>/assets/files/payroll-template-YYYY-YY` and update the year in the file names. Uploaded files are read in the visitor's browser only.

Current figures (FY 2083/84, Finance Act 2083): 1% on the first Rs 10 lakh (0% for SSF or pension-fund contributors), 10% to Rs 15 lakh, 20% to Rs 25 lakh, 27% to Rs 40 lakh, 29% above. Same bands for single and married. Retirement fund deduction: the lowest of actual contribution, one third of income, or Rs 5 lakh. Life insurance up to Rs 40,000, health insurance Rs 20,000, house insurance Rs 10,000, children's tuition fees 25% up to Rs 25,000 (new in 2083/84), remote area Rs 10,000 to Rs 50,000, women with salary-only income get 10% off the tax. Checked against the IRD notice "Tax rates for natural persons, FY 2083/84" (22 Shrawan 2083) on 13 December 2026.
