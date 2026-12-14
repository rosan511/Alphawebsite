<?php
/**
 * Starter content.
 *
 * Creates the pages, six services, projects and team entries the first time
 * the plugin is activated (or from Tools > Alpha starter content). It never
 * overwrites anything: items whose slug already exists are skipped.
 *
 * Articles, the amnesty notice, FAQs, downloads and the privacy policy text
 * live in starter-library.php.
 *
 * Field formats used by service pages (editable in the admin, one item per line):
 *   Services offered / Business uses / FAQs:  "Title | Description"
 *   Benefits:                                 one benefit per line
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * The six services.
 */
function alpha_core_starter_services() {
	return array(
		array(
			'slug'       => 'internal-audit',
			'title'      => 'Internal Audit & Audit Support',
			'order'      => 1,
			'icon'       => 'audit',
			'home'       => true,
			'featured'   => true,
			'home_title' => 'Internal Audit & Audit Support',
			'excerpt'    => 'Internal audit, control reviews and audit preparation, so your records stand up when a bank, donor, regulator or statutory auditor looks at them.',
			'highlights' => "Internal audit and control reviews\nYear-end accounts and audit preparation\nFinancial due diligence",
			'content'    => "<p>Reliable financial statements are the starting point for every serious decision: a bank loan, a donor report, a tax assessment or a conversation with a new investor. Our internal audit and audit support work checks how your numbers are produced and gets your records ready for the people who rely on them.</p>\n<p>Alpha is a business consultancy. We do not sign statutory audit reports as a firm. Our team includes chartered accountants and auditors who hold ICAN certificates of practice, so the people preparing you for an audit know what a statutory auditor will ask for.</p>\n<p>We plan each assignment around your organization's size, sector and risks, explain what we find in plain language, and leave you with practical recommendations to strengthen your records and controls.</p>",
			'offerings'  => "Internal audit | Periodic review of your processes, approvals and records, with a written report on weaknesses and how to fix them.\nControl and process reviews | Focused reviews of cash, purchases, payroll, inventory or revenue cycles where losses or errors are most likely.\nYear-end accounts review | A check of your draft accounts for accuracy, completeness and presentation before they go to your auditor, bank or donor.\nAudit preparation support | Getting your books, schedules and reconciliations ready so your statutory audit runs smoothly and on time.\nFinancial due diligence | Examination of a business's financial position and records before an investment, merger, acquisition or partnership.\nFollow-up on audit findings | Help putting right the points raised in an auditor's management letter.",
			'benefits'   => "Fewer surprises when your statutory auditor arrives\nEarly detection of errors, leakages and control gaps\nClear, prioritized recommendations rather than generic findings\nBetter-organized records that save time in future audits and tax assessments\nWork handled with strict confidentiality",
			'uses'       => "Companies seeking bank finance | Lenders often need clean financial statements and supporting schedules before approving or renewing facilities.\nNGOs and INGOs | Donors expect transparent, well-documented use of funds and timely, audit-ready reports.\nCooperatives | Members and regulators rely on accurate accounts and sound internal controls.\nGrowing private companies | Owners need to know their finance team's figures are complete and reliable as the business expands.\nInvestors and buyers | Due diligence clarifies the real financial position before money changes hands.",
			'faqs'       => "Do you carry out statutory audits? | No. Alpha is a business consultancy and does not sign statutory audit reports as a firm. We provide internal audit, reviews and audit preparation support, and our team includes chartered accountants and auditors who hold ICAN certificates of practice.\nWhat is the difference between an internal audit and a statutory audit? | A statutory audit is required by law and ends in an auditor's report on your annual financial statements. An internal audit is commissioned by management to review processes and controls during the year.\nHow long does an internal audit take? | It depends on the size of the organization and the quality of records. After an initial meeting we agree a scope and timeline in writing before work starts.\nWhat documents will you need? | Typically your trial balance, ledgers, bank statements, invoices, contracts and fixed asset records. We send a specific checklist at the start of each assignment.\nCan you come to our office? | Yes. We can meet and work at your office as well as ours.\nCan you help us fix the issues you find? | Yes. Our accounting and IT teams can help implement the recommendations, from cleaning up records to setting up better systems.",
		),
		array(
			'slug'       => 'business-consultancy',
			'title'      => 'Business Consultancy',
			'order'      => 2,
			'icon'       => 'consult',
			'home'       => true,
			'featured'   => true,
			'home_title' => 'Business Consultancy',
			'excerpt'    => 'Advice that turns financial information into decisions, from financing and projections to valuation and growth planning.',
			'highlights' => "Bank loan advisory and documentation\nFinancial projections and feasibility reports\nBusiness valuation",
			'content'    => "<p>Good decisions need more than a set of accounts. They need someone who can read the numbers, understand the business behind them and say clearly what the options are. Our consultancy work helps owners and managers plan, raise finance and grow with confidence.</p>\n<p>We combine financial analysis with practical knowledge of how businesses in Nepal operate, including what banks, investors and regulators expect to see.</p>",
			'offerings'  => "Bank loan advisory | Guidance on the right type of facility, preparation of the loan file and support through the bank's appraisal process.\nFinancial projections and cash flow forecasts | Realistic projections built from your actual operations, with clear assumptions you can defend.\nFeasibility studies and bank reports | Project feasibility reports for new ventures, expansions and bank financing.\nBusiness valuation | Independent valuation for share transfers, partnership changes, investment and planning.\nBusiness planning | Structured plans that set out goals, resources, financial targets and milestones.\nManagement reporting | Monthly or quarterly reports that show owners how the business is really performing.",
			'benefits'   => "Stronger, better-documented loan applications\nDecisions based on realistic numbers, not guesswork\nA clear view of cash needs before they become problems\nIndependent support in negotiations with banks and investors\nOne team for advice, accounting and systems",
			'uses'       => "New ventures | Feasibility reports and projections to test an idea and present it to lenders or partners.\nExpanding businesses | Funding plans and cash forecasts for new branches, equipment or product lines.\nShareholder changes | Valuation and financial analysis when shares change hands or partners join or leave.\nOwner-managed businesses | Regular management reporting so owners can see margins, costs and cash clearly.",
			'faqs'       => "Can you guarantee a bank will approve our loan? | No adviser can guarantee approval. We help you present a complete, realistic and well-documented application, which improves your position in the bank's appraisal.\nWhat information do you need for projections? | Past financial statements if available, sales and cost details, planned investments and your assumptions about growth. We work through these with you.\nHow is a business valued? | We select a method suited to the purpose and the business, such as earnings, cash flow, net assets or a combination, and explain the basis in our report.\nDo you work with startups? | Yes. We help startups with business plans, projections and investor-ready financial information.",
		),
		array(
			'slug'       => 'accounting-bookkeeping',
			'title'      => 'Accounting & Bookkeeping',
			'order'      => 3,
			'icon'       => 'ledger',
			'home'       => true,
			'featured'   => false,
			'home_title' => 'Accounting & Taxation',
			'excerpt'    => 'Bookkeeping, income tax, VAT and withholding tax compliance, tax clearance and representation before tax authorities.',
			'highlights' => '',
			'content'    => "<p>Accurate, up-to-date books are the foundation of compliance, good decisions and smooth audits. We keep your accounts in order so you always know where your business stands and are ready for tax filings, bank requests and year-end.</p>\n<p>We can take over your bookkeeping completely, or work alongside your in-house accountant with reviews, reconciliations and month-end support.</p>",
			'offerings'  => "Bookkeeping | Day-to-day recording of sales, purchases, expenses, receipts and payments.\nBank and ledger reconciliations | Regular reconciliation of bank, receivable, payable and inventory balances.\nPayroll accounting | Salary computation, payroll records and related deductions.\nMonth-end closing | Accruals, adjustments and a clean trial balance every month.\nPreparation of financial statements | Year-end financial statements with notes, prepared in line with applicable reporting standards.\nAccounting system setup | Chart of accounts, processes and software setup for new or growing businesses.",
			'benefits'   => "Books that are always up to date and audit-ready\nFewer errors, penalties and last-minute rushes\nReliable monthly figures for decisions\nLower cost than a full in-house finance team\nEasy hand-over to our tax and audit support teams",
			'uses'       => "Small and medium businesses | Complete outsourced bookkeeping without the cost of a full-time accountant.\nCompanies with in-house staff | Reviews and month-end support to keep the internal team accurate.\nNGOs and projects | Fund-wise and project-wise accounting for donor reporting.\nStartups | Proper books from day one, ready for investors and tax filings.",
			'faqs'       => "Which accounting software do you use? | We work with the software you already use, or recommend and set up a suitable system. Our IT team can also build custom solutions.\nHow often will we receive reports? | Usually monthly, with a trial balance and key reports. The frequency is agreed at the start.\nCan you clean up books that are behind? | Yes. We regularly bring overdue or incomplete records up to date before taking over ongoing bookkeeping.\nWill you also handle our tax filings? | Yes. Bookkeeping clients can combine the service with our taxation and compliance work.",
		),
		array(
			'slug'       => 'taxation-compliance',
			'title'      => 'Taxation & Compliance',
			'order'      => 4,
			'icon'       => 'tax',
			'home'       => false,
			'featured'   => false,
			'home_title' => '',
			'excerpt'    => 'Income tax, VAT and withholding tax compliance, tax clearance and representation before the tax authorities.',
			'highlights' => '',
			'content'    => "<p>Tax rules affect almost every transaction a business makes. Missing a filing or applying a rule incorrectly can lead to interest, penalties and long correspondence with the tax office. We help you meet your obligations correctly and on time, and plan ahead so tax is never a surprise.</p>\n<p>We work with the Inland Revenue Department's requirements every day and explain them in plain language.</p>",
			'offerings'  => "Income tax compliance | Computation and filing of income tax returns and estimated tax returns for businesses and individuals.\nVAT compliance | VAT registration, periodic returns, records and reconciliations.\nWithholding tax (TDS) | Correct deduction, deposit and return filing for withholding taxes.\nTax clearance certificates | Preparation of documents and follow-up for tax clearance.\nRepresentation before tax authorities | Support with assessments, queries, reviews and correspondence with the tax office.\nTax planning and advisory | Advice on structuring transactions and claims within the law.",
			'benefits'   => "Filings made correctly and on time\nLower risk of interest, fines and penalties\nClear answers on how rules apply to your business\nProfessional support during assessments and queries\nTax considered before decisions, not after",
			'uses'       => "VAT-registered businesses | Regular VAT returns and reconciliations that match your books.\nCompanies and firms | Annual income tax returns, advance tax and withholding compliance.\nIndividuals with business income | Personal income tax returns and planning.\nOrganizations facing assessment | Representation and document support when the tax office raises questions.",
			'faqs'       => "Do we need to register for VAT? | It depends on your turnover and the type of goods or services you provide. We review your situation and advise whether registration is required or beneficial.\nWhat happens if we have missed filings? | We review what is outstanding, prepare the missing returns and help you regularize your position with the tax office.\nCan you deal with the tax office for us? | Yes. With your authorization we can prepare responses and attend to assessments and queries on your behalf.\nHow do you keep up with changes in tax law? | We follow changes announced in the annual budget, finance acts and IRD notices, and inform clients when they are affected.",
		),
		array(
			'slug'       => 'corporate-regulatory-services',
			'title'      => 'Corporate & Regulatory Services',
			'order'      => 5,
			'icon'       => 'corporate',
			'home'       => false,
			'featured'   => false,
			'home_title' => '',
			'excerpt'    => 'Company registration, licensing, annual filings and corporate records handled correctly from incorporation onwards.',
			'highlights' => '',
			'content'    => "<p>Starting and running a company comes with a steady flow of registrations, renewals and filings. We take care of the paperwork with the Office of the Company Registrar and other authorities, so your business stays in good standing and you can focus on operations.</p>\n<p>From the first incorporation documents to annual returns, minutes and changes in shareholding, we keep your corporate records complete and up to date.</p>",
			'offerings'  => "Company registration | Name approval, memorandum and articles of association and incorporation with the Office of the Company Registrar.\nBusiness registration and licensing | PAN and VAT registration and other licences and registrations your business needs.\nAnnual filings and returns | Preparation and filing of annual returns and related documents with the Company Registrar.\nCorporate secretarial support | Board and general meeting minutes, resolutions, share registers and statutory records.\nChanges to company details | Share transfers, capital changes, address changes and amendments to company documents.\nRegulatory compliance support | Help with renewals and filings required by other regulators relevant to your sector.",
			'benefits'   => "Correct registration from the start\nNo missed renewals or annual filings\nComplete, well-kept statutory records\nFaster handling of changes and transfers\nOne point of contact for corporate paperwork",
			'uses'       => "New businesses | Choosing the right structure and completing registration and licensing.\nPrivate limited companies | Annual returns, minutes and statutory registers maintained year after year.\nCompanies changing ownership | Share transfers and related filings handled correctly.",
			'faqs'       => "How long does company registration take? | Timelines depend on the authority and how quickly documents are ready. We give an estimate once we know your requirements.\nWhat documents are needed to register a company? | Usually identity documents of promoters, proposed names, capital details and the company's objectives. We provide a complete checklist.\nWe have not filed annual returns for some years. Can you help? | Yes. We review the position, prepare the outstanding filings and help bring the company up to date.\nDo you prepare board minutes? | Yes. We draft minutes and resolutions for board and general meetings and keep your statutory registers updated.",
		),
		array(
			'slug'       => 'it-software-development',
			'title'      => 'IT & Software Development',
			'order'      => 6,
			'icon'       => 'code',
			'home'       => true,
			'featured'   => false,
			'home_title' => 'IT & Digital Solutions',
			'excerpt'    => 'Custom business software, accounting and inventory systems, and websites that fit the way your organization works.',
			'highlights' => '',
			'content'    => "<p>Most finance problems are also systems problems: data typed twice, stock that never matches, reports built by hand every month. Because our team understands accounting and operations, we build software that fixes the process, not just the screen.</p>\n<p>We design, develop and support practical systems for restaurants, travel agencies, traders and service businesses, and we can connect them to the way you keep your books.</p>",
			'offerings'  => "Custom business software | Systems built around your workflow, from orders and billing to approvals and reporting.\nAccounting software | Accounting tools tailored to industry-specific transactions and reports.\nInventory management systems | Stock, purchase and sales tracking with real-time balances and alerts.\nPoint of sale and billing | Billing systems for retail and hospitality businesses.\nWebsites and web applications | Professional websites and web portals that are fast, secure and easy to update.\nSupport and maintenance | Ongoing updates, fixes, backups and user support after go-live.",
			'benefits'   => "Software designed by people who understand accounting\nLess manual work and fewer data entry errors\nReports you can trust, available when you need them\nSystems that grow with your business\nLocal support from the team that built it",
			'uses'       => "Restaurants and hospitality | Order, table, billing and kitchen management.\nTravel agencies | Booking-linked accounting and reporting.\nTrading and distribution | Inventory, purchase and sales control across locations.\nService organizations | Client, job and billing management with management reports.",
			'faqs'       => "How long does it take to build a custom system? | Small systems can take a few weeks; larger systems are delivered in stages. We agree scope, milestones and cost before development starts.\nWho owns the software? | Ownership and licensing terms are agreed in writing, in the contract, before work begins.\nDo you provide training? | Yes. We train your staff at go-live and provide user guides.\nWhat happens if something stops working? | We offer support and maintenance plans with agreed response times.",
		),
	);
}

/**
 * Projects from the existing website. Details are placeholders until supplied.
 */
function alpha_core_starter_projects() {
	return array(
		array( 'slug' => 'restaurant-management-system', 'title' => 'Restaurant Management System', 'image' => 'https://alphasolutions.com.np/wp-content/uploads/2026/03/restaurant-mgmt-system-1.jpg', 'excerpt' => 'Order, billing and table management for restaurant operations.', 'content' => '<p>A system for the daily running of a restaurant: taking orders by table, managing tables during service, printing bills, and closing each day with a sales report the owner can check against cash and card receipts.</p><p>Because our IT team works alongside our accountants, the billing and reports are set up so that sales and VAT figures flow cleanly into the books.</p>' ),
		array( 'slug' => 'travel-agency-accounting-software', 'title' => 'Accounting Software for Travel Agency', 'image' => 'https://images.unsplash.com/photo-1586441133374-ed1cb4007a47?auto=format&fit=crop&w=1200&q=75', 'excerpt' => 'Bookkeeping and reporting system built around travel agency transactions.', 'content' => '<p>Accounting software built around the way a travel agency earns and spends money: ticket sales, tour packages, payments to airlines, hotels and other suppliers, and the commissions earned on each booking.</p><p>Each booking can be followed from sale to supplier payment, so the agency can see what it is owed, what it owes and what it has actually earned.</p>' ),
		array( 'slug' => 'inventory-management-system', 'title' => 'Inventory Management System', 'image' => 'https://alphasolutions.com.np/wp-content/uploads/2026/03/inventory-mgmt-system.jpg', 'excerpt' => 'Stock tracking, purchase and sales records with real-time inventory levels.', 'content' => '<p>A stock control system that records purchases and sales as they happen, so the business always knows how much of each item it holds and what it is worth.</p><p>Stock reports support the year-end stock count, costing and VAT records, and help owners spot slow-moving or missing items early.</p>' ),
	);
}

/**
 * Team as listed on the existing website. Each person should approve their line before launch.
 */
function alpha_core_starter_team() {
	return array(
		array( 'title' => 'Kajiram Khadka', 'image' => 'https://alphasolutions.com.np/wp-content/uploads/2026/03/kajiram-khadka.jpg', 'role' => 'Director & Senior Consultant', 'qual' => 'Audit, Taxation & Corporate Advisory', 'order' => 1 ),
		array( 'title' => 'Roshan Khadka', 'image' => 'assets/team/roshan-khadka.jpg', 'role' => 'Director, Technology & Business Advisory', 'qual' => 'BSc CSIT, MBA IT', 'order' => 2 ),
		array( 'title' => 'Rojan Khadka', 'image' => 'https://alphasolutions.com.np/wp-content/uploads/2026/03/rojan-khadka.jpg', 'role' => 'Business Consultant', 'qual' => 'Semi-Qualified Chartered Accountant', 'order' => 3 ),
		array( 'title' => 'Manish Khatri', 'image' => 'https://alphasolutions.com.np/wp-content/uploads/2026/03/manish-khatri.jpg', 'role' => 'Administrative Manager', 'qual' => 'Operations & Client Coordination', 'order' => 4 ),
	);
}

/**
 * Point a post at its image on the old website, unless it already has a
 * Featured image or an image address. Staff replace it by setting a Featured image.
 */
function alpha_core_backfill_image( $post_id, $url ) {
	if ( $url && 0 !== strpos( $url, 'http' ) ) {
		$url = plugins_url( $url, ALPHA_CORE_DIR . 'alpha-core.php' ); // Photo shipped with the plugin.
	}
	if ( $url && ! has_post_thumbnail( $post_id ) && ! get_post_meta( $post_id, '_alpha_image_url', true ) ) {
		update_post_meta( $post_id, '_alpha_image_url', esc_url_raw( $url ) );
	}
}

/**
 * Create anything that is missing. Safe to run more than once.
 *
 * @return int Number of items created.
 */
function alpha_core_create_starter_content() {
	$created = 0;

	// Pages.
	$pages = array(
		'home'     => array( 'Home', '' ),
		'about-us' => array( 'About Us', '' ),
		'contact'  => array( 'Contact Us', '' ),
		'insights' => array( 'Insights and Resources', '' ),
		'salary-tax-calculator' => array( 'Salary Tax Calculator', '' ),
		'payroll-tax-calculator' => array( 'Payroll Tax Calculator', '' ),
		'faq'      => array( 'Frequently Asked Questions', '' ),
		'downloads' => array( 'Downloads', '' ),
		'privacy-policy' => array( 'Privacy Policy', alpha_core_privacy_html() ),
	);
	$ids = array();
	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			// WordPress creates an unpublished "Privacy Policy" draft on install: fill it in and publish it.
			if ( 'privacy-policy' === $slug && 'publish' !== $existing->post_status ) {
				wp_update_post( array( 'ID' => $existing->ID, 'post_status' => 'publish', 'post_content' => $page[1], 'post_title' => $page[0] ) );
				$created++;
			}
			continue;
		}
		$ids[ $slug ] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $page[0], 'post_content' => $page[1] ) );
		$created++;
	}
	// Nepal time, so dates such as the popup's end date switch at local midnight.
	if ( ! get_option( 'timezone_string' ) && ! (float) get_option( 'gmt_offset' ) ) {
		update_option( 'timezone_string', 'Asia/Kathmandu' );
	}
	if ( ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
		update_option( 'page_for_posts', $ids['insights'] );
	}
	$privacy = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( ! $privacy || 'publish' !== get_post_status( $privacy ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
	}
	if ( ! get_post_meta( $ids['home'], '_alpha_seo_title', true ) ) {
		update_post_meta( $ids['home'], '_alpha_seo_title', 'Alpha Financial Solutions | Accounting, Tax, Internal Audit & IT Services in Kathmandu' );
	}

	// Services.
	foreach ( alpha_core_starter_services() as $s ) {
		if ( get_page_by_path( $s['slug'], OBJECT, 'alpha_service' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'alpha_service',
			'post_status'  => 'publish',
			'post_name'    => $s['slug'],
			'post_title'   => $s['title'],
			'post_excerpt' => $s['excerpt'],
			'post_content' => $s['content'],
			'menu_order'   => $s['order'],
		) );
		$meta = array(
			'_alpha_icon'         => $s['icon'],
			'_alpha_show_home'    => $s['home'] ? '1' : '',
			'_alpha_featured'     => $s['featured'] ? '1' : '',
			'_alpha_home_title'   => $s['home_title'],
			'_alpha_highlights'   => $s['highlights'],
			'_alpha_offerings'    => $s['offerings'],
			'_alpha_benefits'     => $s['benefits'],
			'_alpha_applications' => $s['uses'],
			'_alpha_faqs'         => $s['faqs'],
		);
		foreach ( $meta as $k => $v ) {
			if ( '' !== $v ) {
				update_post_meta( $id, $k, $v );
			}
		}
		$created++;
	}

	// Projects.
	$term = term_exists( 'Software development', 'alpha_project_type' );
	if ( ! $term ) {
		$term = wp_insert_term( 'Software development', 'alpha_project_type' );
	}
	$term_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
	foreach ( alpha_core_starter_projects() as $i => $p ) {
		$existing = get_page_by_path( $p['slug'], OBJECT, 'alpha_project' );
		if ( $existing ) {
			alpha_core_backfill_image( $existing->ID, $p['image'] );
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'alpha_project', 'post_status' => 'publish', 'post_name' => $p['slug'], 'post_title' => $p['title'], 'post_excerpt' => $p['excerpt'], 'post_content' => $p['content'], 'menu_order' => $i + 1 ) );
		if ( $term_id ) {
			wp_set_object_terms( $id, $term_id, 'alpha_project_type' );
		}
		alpha_core_backfill_image( $id, $p['image'] );
		$created++;
	}

	// Team.
	foreach ( alpha_core_starter_team() as $t ) {
		$exists = get_posts( array( 'post_type' => 'alpha_team', 'title' => $t['title'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $exists ) {
			alpha_core_backfill_image( $exists[0], $t['image'] );
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'alpha_team', 'post_status' => 'publish', 'post_title' => $t['title'], 'menu_order' => $t['order'] ) );
		update_post_meta( $id, '_alpha_role', $t['role'] );
		update_post_meta( $id, '_alpha_qualification', $t['qual'] );
		alpha_core_backfill_image( $id, $t['image'] );
		$created++;
	}

	// Notice categories.
	foreach ( array( 'General', 'Tax and compliance', 'Office' ) as $name ) {
		if ( ! term_exists( $name, 'alpha_notice_type' ) ) {
			wp_insert_term( $name, 'alpha_notice_type' );
		}
	}

	$created += alpha_core_create_library_content();

	// Move WordPress's untouched sample post and page to the trash.
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $sample ) {
		$p = get_page_by_path( $sample[0], OBJECT, $sample[1] );
		if ( $p && 'publish' === $p->post_status && $p->post_modified === $p->post_date ) {
			wp_trash_post( $p->ID );
		}
	}

	return $created;
}

/**
 * Articles, notice, FAQs and downloads. Items whose slug or title already
 * exists (including in the trash) are skipped, so deleted items stay deleted
 * only if they are emptied from the trash.
 *
 * @return int Number of items created.
 */
function alpha_core_create_library_content() {
	$created = 0;
	$author  = get_current_user_id() ?: 1;

	// Articles.
	foreach ( alpha_core_starter_posts() as $p ) {
		if ( get_posts( array( 'name' => $p['slug'], 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		$cat = term_exists( $p['cat'], 'category' );
		if ( ! $cat ) {
			$cat = wp_insert_term( $p['cat'], 'category' );
		}
		$cat_id = is_array( $cat ) ? (int) $cat['term_id'] : (int) $cat;
		$id     = wp_insert_post( array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_name'     => $p['slug'],
			'post_title'    => $p['title'],
			'post_excerpt'  => $p['excerpt'],
			'post_content'  => $p['content'],
			'post_date'     => $p['date'],
			'post_author'   => $author,
			'post_category' => $cat_id ? array( $cat_id ) : array(),
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			if ( ! empty( $p['seo'] ) ) {
				update_post_meta( $id, '_alpha_seo_description', $p['seo'] );
			}
			$created++;
		}
	}
	// "Uncategorized" is not useful on a firm's website.
	$uncat = get_category_by_slug( 'uncategorized' );
	if ( $uncat && ! $uncat->count ) {
		wp_update_term( $uncat->term_id, 'category', array( 'name' => 'General', 'slug' => 'general' ) );
	}

	// Notices.
	foreach ( alpha_core_starter_notices() as $n ) {
		if ( get_page_by_path( $n['slug'], OBJECT, 'alpha_notice' ) ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'alpha_notice',
			'post_status'  => 'publish',
			'post_name'    => $n['slug'],
			'post_title'   => $n['title'],
			'post_excerpt' => $n['excerpt'],
			'post_content' => $n['content'],
			'post_date'    => $n['date'],
			'post_author'  => $author,
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $n['important'] ) {
				update_post_meta( $id, '_alpha_notice_important', '1' );
			}
			wp_set_object_terms( $id, $n['type'], 'alpha_notice_type' );
			$created++;
		}
	}

	// FAQs.
	$order = 0;
	foreach ( alpha_core_starter_faqs() as $topic => $items ) {
		$term = term_exists( $topic, 'alpha_faq_group' );
		if ( ! $term ) {
			$term = wp_insert_term( $topic, 'alpha_faq_group' );
		}
		$term_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		foreach ( $items as $item ) {
			$order++;
			if ( get_posts( array( 'post_type' => 'alpha_faq', 'title' => $item[0], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'alpha_faq', 'post_status' => 'publish', 'post_title' => $item[0], 'post_content' => $item[1], 'menu_order' => $order ) );
			if ( $id && ! is_wp_error( $id ) && $term_id ) {
				wp_set_object_terms( $id, $term_id, 'alpha_faq_group' );
				$created++;
			}
		}
	}

	// Downloads.
	foreach ( alpha_core_starter_downloads() as $i => $d ) {
		if ( get_posts( array( 'post_type' => 'alpha_download', 'title' => $d['title'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'alpha_download', 'post_status' => 'publish', 'post_title' => $d['title'], 'post_excerpt' => $d['excerpt'], 'menu_order' => $i + 1 ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_alpha_file_url', plugins_url( 'assets/downloads/' . $d['file'], ALPHA_CORE_DIR . 'alpha-core.php' ) );
			update_post_meta( $id, '_alpha_file_meta', $d['meta'] );
			$created++;
		}
	}

	// Client quotes.
	foreach ( alpha_core_starter_quotes() as $i => $q ) {
		if ( get_posts( array( 'post_type' => 'alpha_testimonial', 'title' => $q[0], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'alpha_testimonial', 'post_status' => 'publish', 'post_title' => $q[0], 'post_content' => $q[2], 'menu_order' => $i + 1 ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_alpha_author_role', $q[1] );
			update_post_meta( $id, '_alpha_show_home', $q[3] ? '1' : '' );
			$created++;
		}
	}

	return $created;
}

/**
 * Tools > Alpha starter content: lets an admin re-create missing starter items.
 */
add_action( 'admin_menu', function () {
	add_management_page( __( 'Alpha starter content', 'alpha-core' ), __( 'Alpha starter content', 'alpha-core' ), 'manage_options', 'alpha-starter', 'alpha_core_starter_page' );
} );

function alpha_core_starter_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'alpha-core' ) );
	}
	$message = '';
	if ( isset( $_POST['alpha_starter'] ) && check_admin_referer( 'alpha_starter_content' ) ) {
		$n       = alpha_core_create_starter_content();
		/* translators: %d: number of items */
		$message = sprintf( _n( '%d item created.', '%d items created.', $n, 'alpha-core' ), $n );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Alpha starter content', 'alpha-core' ); ?></h1>
		<?php if ( $message ) : ?><div class="notice notice-success"><p><?php echo esc_html( $message ); ?></p></div><?php endif; ?>
		<p><?php esc_html_e( 'Creates any missing starter pages, services, projects, team members, articles, FAQs and downloads. Existing content is never changed or deleted.', 'alpha-core' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'alpha_starter_content' ); ?>
			<p><button class="button button-primary" name="alpha_starter" value="1"><?php esc_html_e( 'Create missing starter content', 'alpha-core' ); ?></button></p>
		</form>
	</div>
	<?php
}
