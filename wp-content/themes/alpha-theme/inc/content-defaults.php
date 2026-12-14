<?php
/**
 * Default homepage content.
 *
 * These texts show until an administrator edits them in
 * Appearance > Customize > Homepage, or adds Services / Projects / Posts.
 * Anything marked [PLACEHOLDER] must be confirmed by the company before launch.
 * Company facts here come from the existing website (see docs/phase-1-content-audit.md).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

/**
 * Company details. Editable in Customizer > Company details.
 */
function alpha_company_defaults() {
	return array(
		'company_name'    => 'Alpha Financial Solutions & IT Services Pvt. Ltd.',
		'company_short'   => 'Alpha Financial Solutions',
		'company_tagline' => 'Accounting · Tax · Advisory · Technology',
		'company_name_np' => 'अल्फा फाइनान्सियल सोलुसन्स एण्ड आइटी सर्भिसेज प्रा. लि.', // Confirmed by RK, 13 Dec 2026.
		'pan'             => '', // Optional. PAN / VAT number, shown in the footer only if entered.
		'map_embed'       => 'https://maps.google.com/maps?q=27.692728,85.3281579&z=17&hl=en&output=embed', // Pin from the company's Google Maps link. Can be replaced with Google's own "Embed a map" src URL.
		'phone'           => '+977 986-1331823',
		'whatsapp'        => '9779861331823', // Country code + number, digits only. Same number as the phone (RK, 13 Dec 2026).
		'viber'           => '9779861331823',
		'chat_float'      => '1', // Show the floating WhatsApp / Viber button on every page.
		'email'           => 'info.alpha76@gmail.com', // Confirmed by the company, 8 Dec 2026.
		'address'         => 'Ward No. 10, Anamnagar, Kathmandu, Nepal',
		'hours'           => 'Sunday to Friday, 9:00 AM to 6:00 PM', // Confirmed by the company, 9 Dec 2026 (replaces Mon-Fri 10-5).
		'hours_schema'    => 'Su-Fr 09:00-18:00', // Same hours in search-engine format.
		'onsite'          => 'Consultations can be arranged any day, at any time, at our office or yours.',
		'logo_url'        => 'https://alphasolutions.com.np/wp-content/uploads/2025/11/123e.png', // Logo from the old website. Replace by uploading a logo in Site Identity.
		'established'     => '2078 B.S.', // Live site: established 2078.08.01 B.S.
		'facebook'        => 'https://www.facebook.com/AlphaFinancialandI.T.Solutions/', // Supplied by RK, 13 Dec 2026.
		'linkedin'        => '', // Optional.
		'map_url'         => 'https://maps.app.goo.gl/BJAY1r6j9HNesxio7', // Office location, supplied by the company 9 Dec 2026.
	);
}

/**
 * Homepage copy. Editable in Customizer > Homepage.
 */
function alpha_home_defaults() {
	return array(
		// Hero.
		'hero_label'     => 'Accounting, tax, audit support and software from Anamnagar, Kathmandu',
		'hero_title'     => 'Building Stronger Businesses Through Financial Expertise & Technology.',
		'hero_text'      => 'Accounting, taxation, internal audit, company registration and business software, so organizations in Nepal can make informed decisions and stay compliant as they grow.',
		'hero_btn1_text' => 'Explore Our Services',
		'hero_btn1_url'  => '#services',
		'hero_btn2_text' => 'Talk to an Expert',
		'hero_btn2_url'  => '/contact/',

		// About.
		'about_label'    => 'About Alpha Financial Solutions',
		'about_title'    => 'A business consultancy for accounting, tax and software in Kathmandu.',
		'about_text'     => "Alpha Financial Solutions & IT Services Pvt. Ltd. is a business consultancy offering accounting, tax, internal audit, company services and software development, based in Kathmandu. We work with businesses, organizations and entrepreneurs who want dependable financial information, compliant operations and practical systems that support growth.\n\nOur approach is simple: understand the business first, give clear and honest advice, and stay with clients from incorporation and compliance through to financing, valuation and digital transformation.",
		'about_vision'   => 'To be a trusted professional services firm in Nepal offering integrated accounting, tax, internal audit, corporate and software solutions.',
		'about_mission'  => 'To provide ethical accounting, tax and internal audit services, simplify compliance, offer loan advisory, develop business software and build long-term client relationships.',
		'about_points'   => "Ethical, independent and confidential work\nClear reporting in plain language\nOne team for finance, compliance and technology",
		'about_image'    => 0, // Optional office or team photograph (uploaded in the Customizer).
		'hero_image'     => 0, // Office or team photograph, landscape. Until one is uploaded, hero_image_url is shown.
		'hero_caption'   => 'Our office in Anamnagar, Kathmandu', // Shown only under an uploaded photo, never under the stock photo.
		'team_image'     => 0, // Photo of the team at work. Until one is uploaded, team_image_url is shown.
		// Royalty-free stock photos (Unsplash licence, free for commercial use) shown until real photos are uploaded.
		'hero_image_url' => 'https://images.unsplash.com/photo-1565688534245-05d6b5be184a?auto=format&fit=crop&w=1400&q=75',
		'team_image_url' => 'https://images.unsplash.com/photo-1626266061368-46a8f578ddd6?auto=format&fit=crop&w=900&h=1125&q=75',
		'about_image_url' => 'https://images.unsplash.com/photo-1772588627373-729b0f47e5bb?auto=format&fit=crop&w=1000&q=75',

		// Price note (Customizer > Prices).
		// Popup notice (Customize > Popup notice). Sample: tax amnesty, ends with Poush 2083 (14 Jan 2027).
		'popup_show'     => '1',
		'popup_every'    => '0',
		'popup_label'    => 'Notice',
		'popup_title'    => 'Tax amnesty ends with Poush 2083',
		'popup_text'     => "The Finance Act 2083 waives fees, interest and penalties for many taxpayers who file their overdue returns and pay the tax by the end of Poush 2083.\n\nWe can check whether you qualify and prepare the filings for you.",
		'popup_image'    => '',
		'popup_btn_text' => 'Read the notice',
		'popup_btn_url'  => '/notices/tax-amnesty-poush-2083/',
		'popup_start'    => '',
		'popup_end'      => '2027-01-14',
		'price_show'     => '1',
		'price_title'    => 'VAT filing from just Rs 1,000*',
		'price_text'     => 'Monthly VAT return preparation and online filing for small businesses, with a reminder before every deadline.',
		'price_note'     => '*Per month, for small businesses with a limited number of bills each month. The final fee depends on the volume of transactions and the work involved, and we confirm it in writing before we start.',

		// Client quotes (homepage).
		'quotes_title'   => 'What clients say',
		'quotes_text'    => 'A few words from the businesses and organizations we work with.',
		'calendar_title' => 'Tax and compliance dates to keep in mind',
		'calendar_text'  => 'The main recurring deadlines for businesses in Nepal, by the Nepali calendar. Rules change with each budget, so check with us for your own case.',
		'calendar'       => "Within 25 days after each month | VAT return and payment for the month | VAT-registered businesses (some may file every four months)\nWithin 25 days after each month | Deposit tax deducted at source (TDS) and file the e-TDS return | Anyone who withholds tax\nEnd of Poush | First instalment of advance tax: 40% of the year's estimated tax | Businesses and others with taxable income\nEnd of Chaitra | Second instalment of advance tax: 70% in total | Businesses and others with taxable income\nEnd of Ashadh | Third instalment of advance tax: 100% in total | Businesses and others with taxable income\nEnd of Ashoj | Annual income tax return for the year that ended in Ashadh (a 3-month extension can be requested online) | Everyone who must file a return\nEnd of Poush | Private companies: auditor-certified financial statements to the Office of the Company Registrar | Private limited companies\nWithin 30 days of the AGM | Public companies: AGM return and documents to the Office of the Company Registrar (AGM within 6 months of year end) | Public limited companies", // Checked against the Income Tax Act 2058, VAT Act 2052 and Companies Act 2063 (s. 76, 80) for FY 2083/84. Review after each budget.

		// Section headings.
		'services_title' => 'What we do',
		'services_text'  => 'We handle six kinds of work. Many organizations need more than one of them, and it helps when one office knows the whole picture.',
		'why_title'      => 'Working with us',
		'why_text'       => 'What you can expect from us, and how a piece of work runs from the first call to the finished report.',
		'industries_title' => 'Who we work with',
		'industries_text'  => 'Each of these keeps different records and reports to different people, so we start by understanding how your organization is run.',
		'approach_title' => 'How we take on a piece of work',
		'approach_text'  => '',
		'projects_title' => 'Software we have built',
		'projects_text'  => 'Our IT team builds systems for day-to-day operations, accounting and stock control.',
		'insights_title' => 'Articles and notices',
		'insights_text'  => 'Updates on accounting, tax, audit, company law and technology, plus notices from our office.',

		// CTA.
		'cta_title'      => 'Visit or call us',
		'cta_text'       => 'Our office is in Ward No. 10, Anamnagar, Kathmandu. Call ahead and we will arrange a consultation on any day, at a time that suits you, here or at your office.',
		'cta_btn_text'   => 'Book a meeting',
		'cta_btn_url'    => '/contact/',
	);
}

/**
 * The six practice areas, listed in the hero index and the menu fallback.
 */
function alpha_practice_areas() {
	return array(
		array( 'title' => 'Internal Audit & Audit Support', 'note' => 'Internal audit, reviews, audit preparation', 'url' => '/services/internal-audit/' ),
		array( 'title' => 'Business Consultancy', 'note' => 'Financing, projections, valuation', 'url' => '/services/business-consultancy/' ),
		array( 'title' => 'Accounting & Bookkeeping', 'note' => 'Books, reconciliations, statements', 'url' => '/services/accounting-bookkeeping/' ),
		array( 'title' => 'Taxation & Compliance', 'note' => 'Income tax, VAT, TDS, clearance', 'url' => '/services/taxation-compliance/' ),
		array( 'title' => 'Corporate & Regulatory', 'note' => 'Registration, licensing, filings', 'url' => '/services/corporate-regulatory-services/' ),
		array( 'title' => 'IT & Software', 'note' => 'Business software and websites', 'url' => '/services/it-software-development/' ),
	);
}

/**
 * Four homepage service categories (used until Services are added in the admin).
 * The first two are featured, as the brief asks.
 */
function alpha_default_services() {
	return array(
		array(
			'title'    => 'Internal Audit & Audit Support',
			'icon'     => 'audit',
			'url'      => '/services/internal-audit/',
			'featured' => true,
			'excerpt'  => 'Internal audit, control reviews and audit preparation, so your records stand up when a bank, donor, regulator or statutory auditor looks at them.',
			'points'   => array( 'Internal audit and control reviews', 'Year-end accounts and audit preparation', 'Financial due diligence' ), // The firm does not hold an ICAN certificate of practice (confirmed 9 Dec 2026), so statutory audit is not listed as a firm service.
		),
		array(
			'title'    => 'Business Consultancy',
			'icon'     => 'consult',
			'url'      => '/services/business-consultancy/',
			'featured' => true,
			'excerpt'  => 'Advice that turns financial information into decisions, from financing and projections to valuation and growth planning.',
			'points'   => array( 'Bank loan advisory and documentation', 'Financial projections and feasibility reports', 'Business valuation' ),
		),
		array(
			'title'    => 'Accounting & Taxation',
			'icon'     => 'ledger',
			'url'      => '/services/accounting-bookkeeping/',
			'featured' => false,
			'excerpt'  => 'Bookkeeping, income tax, VAT and withholding tax compliance, tax clearance and representation before tax authorities.',
			'points'   => array(),
		),
		array(
			'title'    => 'IT & Digital Solutions',
			'icon'     => 'code',
			'url'      => '/services/it-software-development/',
			'featured' => false,
			'excerpt'  => 'Custom business software, accounting and inventory systems, and websites that fit the way your organization works.',
			'points'   => array(),
		),
	);
}

function alpha_default_why() {
	return array(
		array( 'title' => 'Professional expertise', 'text' => 'Our team includes chartered accountants and auditors who hold ICAN certificates of practice, and our software team understands accounting.' ),
		array( 'title' => 'Advice that fits you', 'text' => 'A cooperative, an INGO and a trading company need different things. We do not use one template for everyone.' ),
		array( 'title' => 'Confidentiality and integrity', 'text' => 'Your records stay with us and are used only for the work you asked for.' ),
		array( 'title' => 'Plain, practical answers', 'text' => 'We tell you what the rule says, what it means for you and what to do next, in plain language.' ),
		array( 'title' => 'Systems, not just reports', 'text' => 'When the problem is the way records are kept, our IT team can fix the system behind the numbers.' ),
	);
}

function alpha_default_industries() {
	return array(
		array( 'icon' => 'building', 'title' => 'SMEs and corporate businesses', 'text' => 'Internal audit, tax and advisory support for private and public companies.' ),
		array( 'icon' => 'heart',    'title' => 'NGOs and INGOs', 'text' => 'Donor-ready financial reporting, audit preparation and compliance support.' ),
		array( 'icon' => 'coop',     'title' => 'Cooperatives', 'text' => 'Accounting, internal audit and governance support for member-owned organizations.' ),
		array( 'icon' => 'rocket',   'title' => 'Startups', 'text' => 'Company registration, early bookkeeping, tax setup and investor-ready numbers.' ),
		array( 'icon' => 'factory',  'title' => 'Trading and manufacturing', 'text' => 'Inventory, costing, VAT and systems for goods-based businesses.' ),
		array( 'icon' => 'briefcase','title' => 'Service organizations', 'text' => 'Practical accounting, compliance and software for service providers.' ),
	);
}

function alpha_default_approach() {
	return array(
		array( 'title' => 'Consultation', 'text' => 'We talk, by phone, at our office or at yours, about what you need and by when.' ),
		array( 'title' => 'Assessment', 'text' => 'We look at your records and current position before quoting.' ),
		array( 'title' => 'Planning', 'text' => 'You get a written scope, timeline and fee.' ),
		array( 'title' => 'Execution', 'text' => 'We do the work and keep you informed as it progresses.' ),
		array( 'title' => 'Support', 'text' => 'We stay available for questions, renewals and next year\'s work.' ),
	);
}

/**
 * Projects from the live site (used only if the Projects list in the admin is empty).
 */
function alpha_default_projects() {
	return array(
		array( 'title' => 'Restaurant Management System', 'cat' => 'Software development', 'art' => 'restaurant', 'excerpt' => 'Order, billing and table management for restaurant operations.', 'placeholder' => false ),
		array( 'title' => 'Accounting Software for Travel Agency', 'cat' => 'Software development', 'art' => 'accounting', 'excerpt' => 'Bookkeeping and reporting system built around travel agency transactions.', 'placeholder' => false ),
		array( 'title' => 'Inventory Management System', 'cat' => 'Software development', 'art' => 'inventory', 'excerpt' => 'Stock tracking, purchase and sales records with real-time inventory levels.', 'placeholder' => false ),
	);
}

/**
 * Sample insight topics shown only until real posts are published.
 */
function alpha_default_insights() {
	return array(
		array( 'cat' => 'Taxation', 'title' => 'A practical checklist for year-end tax compliance', 'excerpt' => 'Key records and reconciliations to prepare before filing your annual income tax return.' ),
		array( 'cat' => 'Audit', 'title' => 'Getting your records ready for the auditor', 'excerpt' => 'What auditors usually ask for, and how organized records save time and cost.' ),
		array( 'cat' => 'Technology', 'title' => 'When should a growing business move to accounting software?', 'excerpt' => 'Signs that spreadsheets are holding you back, and what to look for in a system.' ),
	);
}
