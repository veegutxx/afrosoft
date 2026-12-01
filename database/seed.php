<?php
/**
 * Afrosoft Holdings — Idempotent Database Schema & Authentic Content Seeder
 * Run via CLI: php database/seed.php
 */

require_once dirname(__DIR__) . '/config/database.php';

$pdo = Database::getConnection();

// 1. Execute schema SQL
$schemaSql = file_get_contents(__DIR__ . '/schema.sql');
$pdo->exec($schemaSql);

// 2. Default Admin User (idempotent)
$stmt = $pdo->prepare('SELECT COUNT(*) FROM admin_users WHERE email = ?');
$stmt->execute(['admin@afrosoft.co.zw']);
if ((int)$stmt->fetchColumn() === 0) {
    $insert = $pdo->prepare(
        'INSERT INTO admin_users (full_name, email, password_hash, role, avatar_initials) VALUES (?, ?, ?, ?, ?)'
    );
    $insert->execute([
        'Afrosoft Administrator',
        'admin@afrosoft.co.zw',
        password_hash('Afrosoft@2026', PASSWORD_DEFAULT),
        'Super Admin',
        'AF',
    ]);
}

// 3. Site Settings
$settings = [
    ['site_name', 'Afrosoft Holdings', 'general'],
    ['site_tagline', 'The Home of Software Solutions — Software for Africa', 'general'],
    ['site_description', 'Afrosoft Holdings is an ISO 9001 certified software engineering and enterprise technology provider established in 1999, delivering mission-critical banking, e-government, payment, and messaging platforms across Sub-Saharan Africa.', 'general'],
    ['contact_email', 'info@afrosoft.co.zw', 'contact'],
    ['hr_email', 'hr@afrosoft.co.zw', 'contact'],
    ['contact_phone', '+263 242 796 941', 'contact'],
    ['contact_address', '3rd Floor, Beverly Court, Corner Nelson Mandela Ave. & Simon Muzenda St, Harare, Zimbabwe', 'contact'],
    ['office_hours', 'Mon – Fri: 08:00 – 17:00 CAT', 'contact'],
    ['regional_offices', 'Harare (Zimbabwe HQ) · Lusaka (Zambia) · Dar es Salaam (Breakthrough Technologies Africa, Tanzania)', 'contact'],
    ['social_facebook', 'https://facebook.com/afrosoftzimbabwe/', 'social'],
    ['social_twitter', 'https://twitter.com/afrosoftH', 'social'],
    ['social_instagram', 'https://www.instagram.com/afrosoftholdings/', 'social'],
    ['social_linkedin', 'https://www.linkedin.com/company/1379582/', 'social'],
    ['social_youtube', 'https://youtube.com/channel/UCjDMqDPyzFkk6Nb03eSebIw', 'social'],
    ['ems_url', 'https://www.enterprisemessaging.co.zw/', 'links'],
    ['instapay_url', 'https://instapayweb.vas.co.zw', 'links'],
    ['instapay_biller_url', 'https://instapayweb.vas.co.zw/Account/Register.aspx', 'links'],
    ['instapay_play_url', 'https://play.google.com/store/apps/details?id=zw.co.afrosoft.instapayapp', 'links'],
    ['agromall_url', 'https://agromall.vas.co.zw/', 'links'],
    ['founded_year', '1999', 'metrics'],
    ['years_experience', '25+', 'metrics'],
    ['enterprise_systems', '12+', 'metrics'],
    ['regional_countries', '3', 'metrics'],
    ['iso_standard', 'ISO 9001', 'metrics'],
    ['content_version', (string)time(), 'system'],
];

$setStmt = $pdo->prepare(
    'INSERT IGNORE INTO site_settings (setting_key, setting_value, setting_group) VALUES (?, ?, ?)'
);
foreach ($settings as $row) {
    $setStmt->execute($row);
}

// 4. Hero Carousel Slides (100vh)
if ((int)$pdo->query('SELECT COUNT(*) FROM hero_slides')->fetchColumn() === 0) {
    $slides = [
        [
            '01 // SOFTWARE FOR AFRICA · EST. 1999',
            'The Home of Enterprise Software Solutions',
            'Since 1999, Afrosoft Holdings has architected mission-critical software, core financial platforms, e-government systems, and high-throughput messaging infrastructure powering institutions across Sub-Saharan Africa.',
            'Discover Tomorrow',
            '#flagship-solutions',
            'Explore Our Work',
            '/our-work/',
            'CERTIFICATION',
            'ISO 9001 QMS',
            1,
        ],
        [
            '02 // FINTECH & PAYMENT SWITCHING',
            'Instapay: Unified Payment Infrastructure',
            'Built for billers, banks, and everyday consumers — settle invoices, utilities, and merchant transactions seamlessly across local and global payment rails with real-time reconciliation.',
            'Launch Instapay',
            'https://instapayweb.vas.co.zw',
            'Apply as a Biller',
            'https://instapayweb.vas.co.zw/Account/Register.aspx',
            'TRANSACTION LAYER',
            'Multi-Channel Rails',
            2,
        ],
        [
            '03 // CARRIER-GRADE TELECOM VAS',
            'Enterprise Messaging & Bulk SMS at Scale',
            'Direct MNO connectivity with a secure, multi-access online portal. Deliver transactional OTPs, banking alerts, and enterprise broadcasts reliably to millions across Africa.',
            'Visit Messaging Portal',
            'https://www.enterprisemessaging.co.zw/',
            'Request Integration',
            '/contact/',
            'DELIVERY ENGINE',
            '99.9% Carrier SLA',
            3,
        ],
        [
            '04 // E-GOVERNMENT & DIGITAL TRANSFORMATION',
            'Systems Engineered for National Scale',
            'From the Zimbabwe Online Integrated Immigration System and Parks & Wildlife Revenue Collection to Core Banking and Business Intelligence — resilient engineering tailored for Africa.',
            'View Case Systems',
            '/our-work/',
            'Meet Our Engineers',
            '/our-team/',
            'REGIONAL FOOTPRINT',
            'ZW · ZM · TZ',
            4,
        ],
    ];
    $st = $pdo->prepare(
        'INSERT INTO hero_slides (kicker, title, subtitle, primary_cta_label, primary_cta_url, secondary_cta_label, secondary_cta_url, telemetry_label, telemetry_value, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "published")'
    );
    foreach ($slides as $s) {
        $st->execute($s);
    }
}

// 5. Core Services & Flagship Products
if ((int)$pdo->query('SELECT COUNT(*) FROM services')->fetchColumn() === 0) {
    $services = [
        // 5 Core Pillars
        [
            '01',
            'Software Development',
            'Custom Enterprise & E-Government Engineering',
            'Full-lifecycle architecture, custom web, mobile, and backend engineering built for statutory bodies, financial institutions, and high-growth enterprises across Africa.',
            'code-2',
            'pillar',
            'See Our Work',
            '/our-work/',
            null,
            null,
            json_encode(['Java / Spring Boot', '.NET & PHP', 'Microservices & APIs', 'ISO 9001 SDLC']),
            1,
        ],
        [
            '02',
            'Payment Solutions',
            'Bill Settlement, Switching & Core Fintech',
            'End-to-end payment gateways, Instapay billing ecosystems, ISO 8583 switching, and multi-channel settlement platforms connecting local and international payment instruments.',
            'credit-card',
            'pillar',
            'Explore Instapay',
            'https://instapayweb.vas.co.zw',
            'Apply to be a Biller',
            'https://instapayweb.vas.co.zw/Account/Register.aspx',
            json_encode(['Multi-Channel Billing', 'Real-Time Settlement', 'Biller Portal API', 'Android & Web']),
            2,
        ],
        [
            '03',
            'Enterprise Messaging',
            'Carrier-Grade Bulk SMS & Mobile VAS',
            'High-throughput enterprise messaging infrastructure built for Mobile Network Operators, banks, and corporates with secure multi-access management portals.',
            'radio',
            'pillar',
            'Visit EMS Portal',
            'https://www.enterprisemessaging.co.zw/',
            null,
            null,
            json_encode(['SMPP / REST APIs', 'Multi-User Portal', 'MNO Direct Routes', 'Delivery Analytics']),
            3,
        ],
        [
            '04',
            'Business Intelligence',
            'Actionable Data Warehousing & Analytics',
            'Transform operational records into executive dashboards, automated regulatory reporting, and predictive decision support for strategic and tactical leadership.',
            'bar-chart-3',
            'pillar',
            'Discuss BI Architecture',
            '/contact/',
            null,
            null,
            json_encode(['ETL Pipelines', 'Executive Dashboards', 'Regulatory Reporting', 'Real-Time KPIs']),
            4,
        ],
        [
            '05',
            'Resource Outsourcing',
            'Dedicated Senior Engineering Squads',
            'Augment your delivery capacity with vetted Afrosoft software engineers, QA automation specialists, systems architects, infrastructure leads, and project managers.',
            'users',
            'pillar',
            'Request Talent',
            '/contact/',
            null,
            null,
            json_encode(['Dedicated Engineers', 'QA & Testing', 'Cloud & Infrastructure', 'Agile PM Delivery']),
            5,
        ],
        // 3 Flagship Product Highlights
        [
            'FL-01',
            'Bulk SMS Services',
            'We get your message out to everyone!',
            'Our cost-effective Enterprise Messaging System is remarkably secure and features a multi-access online portal to manage campaigns, transactional alerts, and API-driven messaging across Africa.',
            'message-square-code',
            'flagship',
            'Visit Site',
            'https://www.enterprisemessaging.co.zw/',
            'Request Rate Card',
            '/contact/',
            json_encode(['Multi-Access Online Portal', 'High-Throughput MNO Routing', 'Encrypted API & Webhooks', 'Scheduled & Transactional SMS']),
            6,
        ],
        [
            'FL-02',
            'Instapay',
            'Unified Billing & Payment Settlement',
            'Instapay is a payment solution for businesses that want to bill clients and for individuals that seek to settle payments via all payment channels — local and global.',
            'wallet',
            'flagship',
            'Google Play',
            'https://play.google.com/store/apps/details?id=zw.co.afrosoft.instapayapp',
            'Apply to be a Biller',
            'https://instapayweb.vas.co.zw/Account/Register.aspx',
            json_encode(['Local & Global Payment Channels', 'Automated Biller Reconciliation', 'Mobile & Web Checkout', 'Instant Receipting']),
            7,
        ],
        [
            'FL-03',
            'Enterprise Systems',
            'Software solutions just for you!',
            'Afrosoft has developed and implemented mission-critical software solutions for banks, pension funds, medical aid societies, governments, and statutory organizations across Africa.',
            'layers',
            'flagship',
            'See Our Work',
            '/our-work/',
            'Book Architecture Review',
            '/contact/',
            json_encode(['E-Government & Border Systems', 'Core Banking & Microfinance', 'Pensions & Health Insurance', 'Custom Enterprise Integrations']),
            8,
        ],
    ];
    $st = $pdo->prepare(
        'INSERT INTO services (code, title, tagline, description, icon, category, cta_label, cta_url, secondary_cta_label, secondary_cta_url, specs_json, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "published")'
    );
    foreach ($services as $srv) {
        $st->execute($srv);
    }
}

// 6. All 12 Authentic Afrosoft Portfolio Projects
if ((int)$pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn() === 0) {
    $projects = [
        [
            'Online Integrated Immigration System',
            'online-integrated-immigration-system',
            'E-Government',
            'This product offers e-government and enterprise solutions. We are the provider of The Zimbabwe Immigration System and The Parks & Wildlife Revenue Collection system.',
            'High-availability national border control and revenue collection architecture featuring biometric verification workflows, multi-port synchronization, and auditable treasury reporting.',
            'Java, Spring Boot, Oracle/MySQL, REST APIs, Biometric SDK',
            'Public Sector & National Infrastructure',
            '/assets/images/portfolio/project-1.jpg',
            null,
            null,
            1,
            1,
        ],
        [
            'Enterprise Messaging & MNO VAS',
            'enterprise-messaging-mno-vas',
            'Telecom & Messaging',
            'Afrosoft is a mobile solutions provider for Mobile Network Operators across the African continent, delivering resilient bulk SMS, USSD, and value-added messaging platforms.',
            'Carrier-grade SMPP gateway with intelligent failover routing, multi-tenant enterprise portals, delivery receipts, and real-time throughput telemetry.',
            'Java, SMPP, RabbitMQ, Redis, REST APIs',
            'Telecommunications & Enterprise',
            '/assets/images/portfolio/project-2.jpg',
            'Visit Messaging Portal',
            'https://www.enterprisemessaging.co.zw/',
            1,
            2,
        ],
        [
            'IT Resource Outsourcing',
            'resource-outsource',
            'Enterprise Services',
            'Afrosoft provides dedicated engineering resources to clients that require specialized expertise in software development, automated testing, infrastructure engineering, and project management.',
            'Embedded cross-functional delivery teams operating under ISO 9001 quality governance, agile sprint cadences, and strict SLA adherence.',
            'Java, .NET, PHP, React, Angular, DevOps, QA Automation',
            'Cross-Industry Enterprise',
            '/assets/images/portfolio/project-3.jpg',
            null,
            null,
            0,
            3,
        ],
        [
            'Core Banking System',
            'core-banking-system',
            'Financial Services',
            'Our software provides product definition, transaction processing, general ledger automation, and complete banking operations for commercial, retail, and microfinance banks.',
            'ACID-compliant double-entry ledger engine with configurable financial products, multi-currency support, ISO 8583 channel connectors, and RBZ regulatory reporting.',
            'Java EE, PostgreSQL, ISO 8583, Kafka, Angular',
            'Banking & Financial Services',
            '/assets/images/portfolio/project-4.jpg',
            null,
            null,
            1,
            4,
        ],
        [
            'Investments Management System',
            'investments-system',
            'Financial Services',
            'Our investments system is engineered for asset managers and financial institutions that intend to administer, value, and grow their clients’ investment portfolios with precision.',
            'Automated portfolio valuation, corporate actions processing, client statement engines, and real-time asset allocation analytics.',
            'Java, SQL Server, REST APIs, React, BI Reporting',
            'Asset Management & Wealth',
            '/assets/images/portfolio/project-5.jpg',
            null,
            null,
            0,
            5,
        ],
        [
            'Loans Manager',
            'loans-manager',
            'Financial Services',
            'Our Loans Manager is a world-class software application automating origination, credit scoring, disbursement, and collections within microfinance institutions to boost productivity and client service.',
            'Configurable amortization schedules, arrears tracking, mobile money disbursement hooks, and automated SMS repayment reminders.',
            'PHP, MySQL, Java Microservices, REST APIs',
            'Microfinance & Lending',
            '/assets/images/portfolio/project-6.jpg',
            null,
            null,
            0,
            6,
        ],
        [
            'Agromall',
            'agromall',
            'AgriTech',
            'An integrated digital commerce and supply-chain platform connecting farmers and agricultural input suppliers, backed by appropriate governance policies and legislative frameworks.',
            'Digital marketplace with verified input supplier directories, farmer onboarding, order fulfillment tracking, and integrated mobile settlement.',
            'PHP, MySQL, React, Instapay API, Mobile Web',
            'Agriculture & Commodities',
            '/assets/images/portfolio/project-7.jpg',
            'Go To Website',
            'https://agromall.vas.co.zw/',
            1,
            7,
        ],
        [
            'Instapay',
            'instapay',
            'Financial Services',
            'Afrosoft’s flagship payments solution catering for businesses billing clients alongside individual consumers settling obligations across local and global payment channels.',
            'Omni-channel payment switch and biller aggregator supporting mobile wallets, cards, bank transfers, instant notifications, and merchant settlement dashboards.',
            'Java, .NET, Android, REST APIs, PCI-aligned Security',
            'FinTech & Payments',
            '/assets/images/portfolio/project-8.jpg',
            'Go To Website',
            'https://instapayweb.vas.co.zw',
            1,
            8,
        ],
        [
            'Pensions Administration System',
            'pensions-administration-system',
            'Financial Services',
            'Our software automates end-to-end pensions administration processes within pension fund institutions, dramatically improving member service, compliance, and operational productivity.',
            'Contribution reconciliation, actuarial data exports, benefit calculation engines, pensioner payroll, and self-service member portals.',
            'Java, Spring Boot, Relational SQL, Angular, JasperReports',
            'Pensions & Insurance',
            '/assets/images/portfolio/project-9.jpg',
            null,
            null,
            0,
            9,
        ],
        [
            'Business Intelligence & Analytics',
            'business-intelligence-analytics',
            'Data & BI',
            'A technology-driven analytics platform leveraging automated reports, executive visuals, interactive dashboards, and deep data analysis to turn raw records into actionable strategic intelligence.',
            'Automated ETL ingestion pipelines, multi-dimensional OLAP modeling, drill-down visual analytics, and scheduled board-pack generation.',
            'Python, SQL Data Warehouse, PowerBI/Custom Web BI, ETL',
            'Enterprise Analytics',
            '/assets/images/portfolio/project-10.jpg',
            null,
            null,
            1,
            10,
        ],
        [
            'Health Insurance Manager',
            'health-insurance-manager',
            'HealthTech',
            'An end-to-end medical aid management software suite seamlessly integrated with claims adjudication, provider networks, member onboarding, and core financial functions.',
            'Real-time biometric/card benefit validation, electronic claims switching, tariff rule engines, and automated provider remittance.',
            'Java, MySQL, HL7/Claims APIs, React, Mobile Portal',
            'Healthcare & Medical Aid',
            '/assets/images/portfolio/project-11.jpg',
            null,
            null,
            0,
            11,
        ],
        [
            'Complaints Management System',
            'complaints-management-system',
            'Enterprise Systems',
            'Our enterprise case management system helps organizations capture customer inquiries, enforce SLA escalations, deliver consistent support, and resolve complaints on time.',
            'Omnichannel ticket intake, automated SLA timers, escalation workflows, audit trails, and CSAT resolution analytics.',
            'PHP, MySQL, AJAX, Tailwind CSS, Webhook Integrations',
            'Customer Experience & Governance',
            '/assets/images/portfolio/project-12.jpg',
            null,
            null,
            0,
            12,
        ],
    ];
    $st = $pdo->prepare(
        'INSERT INTO projects (title, slug, category, summary, architecture_notes, tech_stack, sector, image_url, cta_label, cta_url, featured, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "published")'
    );
    foreach ($projects as $pr) {
        $st->execute($pr);
    }
}

// 7. All 20 Authentic Afrosoft Team Members
if ((int)$pdo->query('SELECT COUNT(*) FROM team_members')->fetchColumn() === 0) {
    $team = [
        ['Sandra Usiku', 'Head of Business Operations', 'Leadership', 'Harare, Zimbabwe', '/assets/images/team/member-1.jpg', 'Leadership'],
        ['Nyasha Chimowa', 'Senior Software Engineer', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-2.jpg', 'Full Time'],
        ['Tafadzwa Baloyi', 'Systems Architect', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-3.jpg', 'Full Time'],
        ['Ralph Nyoni', 'Lead Backend Engineer', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-4.jpg', 'Full Time'],
        ['Mitchel Severa', 'Quality Assurance Lead', 'Quality & Delivery', 'Harare, Zimbabwe', '/assets/images/team/member-5.jpg', 'Full Time'],
        ['Fungai Murerekwa', 'Enterprise Solutions Manager', 'Leadership', 'Harare, Zimbabwe', '/assets/images/team/member-6.jpg', 'Leadership'],
        ['Sean Gondo', 'Full-Stack Developer', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-7.jpg', 'Full Time'],
        ['Allan Chimangah', 'Fintech Integration Specialist', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-8.jpg', 'Full Time'],
        ['Stanley Tadzingwa', 'Infrastructure & DevOps Engineer', 'Infrastructure', 'Harare, Zimbabwe', '/assets/images/team/member-9.jpg', 'Full Time'],
        ['Pamela Mudambo', 'Product & Delivery Manager', 'Product & Strategy', 'Harare, Zimbabwe', '/assets/images/team/member-10.jpg', 'Full Time'],
        ['Webster Nhidza', 'Senior Systems Analyst', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-11.jpg', 'Full Time'],
        ['Ruth Moyo', 'Client Success & Accounts Lead', 'Business & Growth', 'Harare, Zimbabwe', '/assets/images/team/member-12.jpg', 'Full Time'],
        ['Mazvita Mahari', 'UI/UX & Frontend Engineer', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-13.jpg', 'Full Time'],
        ['Poetia Mushoriwa', 'Business Intelligence Analyst', 'Data & BI', 'Harare, Zimbabwe', '/assets/images/team/member-14.jpg', 'Full Time'],
        ['Hopewell Chaza', 'Database & Security Engineer', 'Infrastructure', 'Harare, Zimbabwe', '/assets/images/team/member-15.jpg', 'Full Time'],
        ['Khulani Marava', 'Mobile Applications Engineer', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-16.jpg', 'Full Time'],
        ['Shahnaaz Ismail', 'Head of Partnerships & Growth', 'Leadership', 'Harare, Zimbabwe', '/assets/images/team/member-17.jpg', 'Leadership'],
        ['Tendai Mushonga', 'Technical Director', 'Leadership', 'Harare, Zimbabwe', '/assets/images/team/member-18.jpg', 'Leadership'],
        ['Amos Manyanye', 'Enterprise Support Lead', 'Quality & Delivery', 'Harare, Zimbabwe', '/assets/images/team/member-19.jpg', 'Full Time'],
        ['Calvin Mapfumo', 'Senior Platform Engineer', 'Engineering', 'Harare, Zimbabwe', '/assets/images/team/member-20.jpg', 'Full Time'],
    ];
    $st = $pdo->prepare(
        'INSERT INTO team_members (full_name, role, department, location, photo_url, work_type, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, "active")'
    );
    foreach ($team as $idx => $m) {
        $st->execute([$m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $idx + 1]);
    }
}

// 8. All 7 Authentic Afrosoft Accolades
if ((int)$pdo->query('SELECT COUNT(*) FROM accolades')->fetchColumn() === 0) {
    $accolades = [
        ['Most Trusted Brand ICT', 'Chartered Institute of Customer Relationship Management', 2018, 'Brand Trust', 1],
        ['Top Local Brands in ICT', 'Chartered Institute of Customer Relationship Management', 2018, 'National Recognition', 2],
        ['Recognition of Continental Excellence', 'Chartered Institute of Customer Relationship Management', 2017, 'Continental Impact', 3],
        ['Top ICT Innovative Company in Africa', 'Chartered Institute of Customer Relationship Management', 2015, 'Innovation', 4],
        ['Most Focused Organisation', 'Contact Centre Association in Zimbabwe', 2014, 'Operational Focus', 5],
        ["Consumer's Choice Awards", 'National ICT Achievements — Ministry of ICT Zimbabwe', 2012, 'Customer Choice', 6],
        ['KMFS CEO Achievers Award Zimbabwe', 'National ICT Achievements — Ministry of ICT Zimbabwe', 2010, 'Executive Leadership', 7],
    ];
    $st = $pdo->prepare(
        'INSERT INTO accolades (title, awarding_body, year, category, sort_order, status) VALUES (?, ?, ?, ?, ?, "published")'
    );
    foreach ($accolades as $a) {
        $st->execute($a);
    }
}

// 9. Authentic Careers (based on afrosoftjobs.json + active engineering openings)
if ((int)$pdo->query('SELECT COUNT(*) FROM careers')->fetchColumn() === 0) {
    $jobs = [
        [
            'Android Developer',
            'Mobile Engineering',
            'Harare, Zimbabwe',
            'Full Time',
            'Mobile',
            'We are looking for a skilled Android developer responsible for the architecture, development, and continuous maintenance of Afrosoft’s mobile fintech and enterprise applications, including Instapay.',
            "• 3+ years building production Android applications (Kotlin / Java).\n• Strong command of RESTful APIs, offline sync, and secure mobile payment flows.\n• Experience with Google Play release pipelines, automated testing, and performance profiling.\n• Passion for clean architecture (MVVM / Clean Architecture) and resilient African mobile UX.",
            'Apply directly through our online careers portal below or send your CV to hr@afrosoft.co.zw quoting "Android Developer" in the subject line.',
            '2026-12-31',
        ],
        [
            'Java Back-End Developer',
            'Core Systems Engineering',
            'Harare, Zimbabwe',
            'Contract',
            'Back-end',
            'We are seeking an experienced Java Back-End Developer to design and scale high-throughput banking, e-government, and event-driven payment switching services.',
            "• Strong proficiency in Java 17+, Spring Boot, JPA/Hibernate, and microservices.\n• Hands-on experience with message brokers such as Apache Kafka or RabbitMQ.\n• Deep relational database optimization skills (MySQL, PostgreSQL, Oracle).\n• Familiarity with ISO 8583 financial messaging, OAuth2/JWT security, and CI/CD pipelines.",
            'Apply directly through our online careers portal below or email your CV and portfolio to hr@afrosoft.co.zw.',
            '2026-12-31',
        ],
        [
            'Angular Front-End Developer',
            'Digital Experience Engineering',
            'Harare, Zimbabwe',
            'Contract',
            'Front-end',
            'Join our frontend engineering team building responsive, high-precision enterprise portals, financial dashboards, and self-service web applications.',
            "• 3+ years production experience with Angular, TypeScript, RxJS, and Tailwind CSS.\n• Proven eye for crisp enterprise UI architecture, accessibility, and state management.\n• Experience integrating real-time REST/WebSocket APIs and complex data visualizations.\n• Strong Git workflow discipline and automated unit/E2E testing skills.",
            'Submit your application directly via our online form below or email hr@afrosoft.co.zw with links to live work.',
            '2026-12-31',
        ],
        [
            'Senior Full-Stack Engineer (PHP / MySQL)',
            'Enterprise Platforms',
            'Harare, Zimbabwe',
            'Full Time',
            'Full-stack',
            'Architect and maintain custom enterprise web platforms, bespoke CMS portals, and public-sector digital workflows with strict ISO 9001 engineering quality.',
            "• 4+ years with modern PHP 8.x, PDO/MySQL schema design, and secure API engineering.\n• Proficiency with JavaScript, AJAX live-reload architectures, and Tailwind CSS.\n• Strong security mindset (OWASP Top 10, CSRF/XSS mitigation, prepared statements).\n• Experience mentoring junior engineers and conducting thorough code reviews.",
            'Apply online using the interactive application modal or reach our talent desk at hr@afrosoft.co.zw.',
            '2027-01-15',
        ],
        [
            'Business Development Consultant (Fintech & GovTech)',
            'Business & Growth',
            'Harare, Zimbabwe',
            'Full Time',
            'Business & Sales',
            'Together with our international technology partners, Afrosoft is expanding our digital banking, GovTech, and fintech offerings across Zimbabwe and Southern Africa.',
            "• Demonstrated track record closing B2B enterprise software, banking, or public-sector deals.\n• Curious about technology with ability to translate banking, GovTech, and fintech architecture into business ROI.\n• Strong executive presentation, proposal structuring, and relationship management skills.",
            'Submit your application online or send your CV and deal highlight summary to hr@afrosoft.co.zw.',
            '2027-01-31',
        ],
    ];
    $st = $pdo->prepare(
        'INSERT INTO careers (title, department, location, employment_type, discipline, summary, requirements, how_to_apply, closing_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, "open")'
    );
    foreach ($jobs as $j) {
        $st->execute($j);
    }
}

// 10. Page Sections (About Us & ISO 9001 Quality Policy — Editable in CMS)
$pageSections = [
    [
        'about_story',
        'about',
        'Our Story',
        "Afrosoft Holdings was established in April 1999 by a consortium of business people from the banking and allied industries as a research project specializing in software development, engineering, and distribution of software-related solutions.\n\nIn 2014 we re-branded ourselves to match our newfound purpose. This re-branding exercise involved redefining our core product lines and introducing a new corporate identity. With all these tools in our artillery, we stay on the pursuit of being a brand that impacts lives such as yours.\n\nAfrosoft Holdings has grown to serve the rest of Africa by opening offices in Zambia trading under the same name and in Tanzania trading under the name Breakthrough Technologies Africa.\n\nWe can't wait for you to be a part of our story!",
        json_encode(['founded' => 1999, 'rebranded' => 2014, 'offices' => ['Zimbabwe (HQ)', 'Zambia', 'Tanzania (Breakthrough Technologies Africa)']]),
    ],
    [
        'about_experience',
        'about',
        'Our Experience',
        "Over the past two decades, we have developed numerous software applications and systems for various enterprises and statutory bodies as well as fellow solution providers who required tailored systems for their own customers.\n\nOur software solutions are robust, secure, scalable, and customisable to enable all types and sizes of institutions across both the public and private sectors in Zimbabwe and across African borders. We take pride in delivering customer-centric solutions because our clients always come first in our line of work.",
        json_encode(['sectors' => ['Banking & Microfinance', 'E-Government & Statutory Bodies', 'Telecoms & MNOs', 'Pensions & Health Insurance', 'Agriculture']]),
    ],
    [
        'about_vision',
        'about',
        'Vision',
        'The leading enterprise business solutions provider for Africa.',
        null,
    ],
    [
        'about_mission',
        'about',
        'Mission',
        'We transform Africa through enterprise business solutions.',
        null,
    ],
    [
        'quality_policy_intro',
        'quality-policy',
        'Afrosoft Holdings Quality Policy',
        "Afrosoft Holdings is an empowerment vehicle developing and providing integrated, high-quality, world-class information technology solutions distributed globally through approved and certified agents. The company is dedicated to the quality policy that will ensure that its products and services fully meet the requirements of the customers at all times.\n\nThe scope of our solution packages covers the Commercial and Public sectors.",
        json_encode(['standard' => 'ISO 9001', 'signed_by' => 'Afrosoft GCEO', 'signed_date' => '21.06.2024']),
    ],
    [
        'quality_policy_compliance',
        'quality-policy',
        'Compliance & QMS Commitment',
        "To achieve the above we comply with all statutory and regulatory requirements in order to offer outstanding services to our customers and other stakeholders.\n\nTo achieve the above we have put in place a Quality Management System based on the ISO 9001 standards as a basis for continuously monitoring and improving our performance.\n\nI therefore call for total commitment to Quality in all we touch as Team AFROSOFT. Our chosen \"differential focus strategy\" implies high value and quality service delivery to our clients. Total Quality Management System implementation is therefore not an option but our survival.",
        null,
    ],
    [
        'quality_policy_objectives',
        'quality-policy',
        'Quality Objectives',
        json_encode([
            'To provide high quality, integrated, mission critical, information technology solutions that meet the client\'s specific requirements.',
            'To provide cost effective, quality products and timely service.',
            'To maintain 100% retention of performing customers and suppliers.',
            'To establish excellent communication with both internal and external customers.',
            'To realize high return on investment through secure and assured growth.',
            'To maintain competent staff through periodic training and development programs.',
            'To recruit and retain only the best members of staff, offering market related remuneration to good performers.',
        ]),
        null,
    ],
];

$psStmt = $pdo->prepare(
    'INSERT IGNORE INTO page_sections (section_key, page_slug, title, content, meta_json) VALUES (?, ?, ?, ?, ?)'
);
foreach ($pageSections as $ps) {
    $psStmt->execute($ps);
}

// 11. Sample Realistic Inquiries & Activity Logs (so CMS Dashboard & Inbox shine immediately)
if ((int)$pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn() === 0) {
    $inquiries = [
        ['AF-2401', 'Tariro', 'Moyo', 't.moyo@zimbank.co.zw', 'Commercial Bank ZW', 'Core Banking & ISO 8583 Integration Inquiry', 'We are evaluating an upgrade to our core transaction switching and mobile banking biller layer. Could your architecture team schedule a technical walkthrough?', 'High', 'In Review', 'Tendai Mushonga', 'contact'],
        ['AF-2402', 'Farai', 'Ncube', 'farai@agrigrow.co.zw', 'AgriGrow Inputs Ltd', 'Agromall Supplier Onboarding', 'Interested in integrating our regional agricultural input distribution depots onto the Agromall platform with Instapay settlement.', 'Medium', 'In Progress', 'Fungai Murerekwa', 'home'],
        ['AF-2403', 'Chipo', 'Dube', 'cdube@hararemed.co.zw', 'Harare Medical Society', 'Health Insurance Manager Demo Request', 'We would like a product demonstration of your end-to-end Health Insurance Manager and electronic claims switching modules.', 'Medium', 'New', 'Engineering Desk', 'contact'],
        ['AF-2404', 'Kudakwashe', 'ZHOU', 'kzhou@finmicro.co.zm', 'Lusaka Microfinance', 'Loans Manager & Bulk SMS Bundle', 'Operating out of Lusaka and looking to deploy Afrosoft Loans Manager paired with automated Bulk SMS repayment alerts.', 'Low', 'Resolved', 'Shahnaaz Ismail', 'home'],
    ];
    $inStmt = $pdo->prepare(
        'INSERT INTO inquiries (ticket_code, first_name, last_name, email, organization, subject, message, priority, status, assigned_to, source_page) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    foreach ($inquiries as $inq) {
        $inStmt->execute($inq);
    }

    $noteStmt = $pdo->prepare(
        'INSERT INTO inquiry_notes (inquiry_id, author_name, note_type, body) VALUES (?, ?, ?, ?)'
    );
    $noteStmt->execute([1, 'Tendai Mushonga', 'note', 'Reviewed architecture brief — prepared Core Banking + Instapay switching blueprint for Thursday discovery call.']);
    $noteStmt->execute([1, 'Afrosoft Administrator', 'status_change', 'Updated ticket status from New to In Review and assigned to Technical Director.']);
    $noteStmt->execute([2, 'Fungai Murerekwa', 'reply', 'Thank you Farai — our Agromall onboarding dossier and API specification have been sent to your team.']);
}

if ((int)$pdo->query('SELECT COUNT(*) FROM activity_logs')->fetchColumn() === 0) {
    $logs = [
        ['Afrosoft Administrator', 'CMS Initialized', 'Database schema seeded with Afrosoft Holdings content, 12 systems, and 20 team profiles.', 'system'],
        ['Tendai Mushonga', 'Inquiry Assigned', 'Ticket #AF-2401 (Core Banking Integration) assigned to Engineering Architecture.', 'inquiry'],
        ['Afrosoft Administrator', 'Hero Carousel Published', '4 interactive 100vh hero slides published for Afrosoft Software for Africa.', 'content'],
        ['Shahnaaz Ismail', 'Careers Portal Updated', '5 open engineering and business development roles active on /careers/.', 'career'],
        ['Afrosoft Administrator', 'Quality Policy Verified', 'ISO 9001 Quality Management System statement synced (21.06.2024).', 'content'],
    ];
    $logStmt = $pdo->prepare(
        'INSERT INTO activity_logs (actor, action_title, description, category) VALUES (?, ?, ?, ?)'
    );
    foreach ($logs as $l) {
        $logStmt->execute($l);
    }
}

echo "Afrosoft CMS database migrated and seeded successfully.\n";
