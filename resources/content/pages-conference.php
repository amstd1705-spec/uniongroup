<?php

/*
 | Conference Info pages.
 | Block types: prose, checklist, cards, table, steps, timeline, people, facts, notice, faq, form, links, excursion_planner.
 | All dates, venue details, committee members, speakers and fees are provisional and are
 | labelled as such on the page until the organising committee confirms them.
 */
return [

    'conference/about-bali' => [
        'title' => 'About Bali',
        'eyebrow' => 'Conference Info',
        'lead' => 'Discover Bali, Indonesia — a living cultural landscape connecting scholarship, heritage, hospitality, and international dialogue across the globe.',
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Why Bali hosts ICSoLT', 'paragraphs' => [
                'Bali offers a rare meeting point where living heritage, multilingual exchange, and globally connected hospitality coexist in everyday community life. From customary village governance and Subak cooperative landscapes to contemporary tourism scholarship, the island mirrors the core themes of ICSoLT.',
                'Delegates arriving from across the globe can reach the Nusa Dua conference precinct within 20–30 minutes from I Gusti Ngurah Rai International Airport (DPS) via the Bali Mandara Toll Road.',
            ]],
            ['type' => 'cards', 'heading' => 'Highlights for conference delegates', 'cols' => 2, 'items' => [
                ['title' => 'Nusa Dua Conference Precinct', 'tag' => 'Venue Area', 'text' => 'Walkable resort enclave with international convention halls, quiet coastal paths, and dedicated delegate accommodation options.'],
                ['title' => 'Living Cultural Heritage', 'tag' => 'Culture', 'text' => 'Home to centuries-old temples, Lontar manuscript preservation, traditional arts, and UNESCO-recognised Subak agricultural systems.'],
                ['title' => 'Global Connectivity', 'tag' => 'Access', 'text' => 'Direct international flights connect Bali with major academic hubs across Asia-Pacific, Europe, the Middle East, and the Americas.'],
                ['title' => 'Warm Balinese Hospitality', 'tag' => 'Hospitality', 'text' => 'Renowned service culture, diverse culinary traditions including halal and vegetarian options, and curated cultural excursions.'],
            ]],
            ['type' => 'facts', 'heading' => 'Essential travel facts', 'items' => [
                ['Island & Country', 'Bali, Indonesia'],
                ['Nearest Airport', 'I Gusti Ngurah Rai International Airport (DPS)'],
                ['Local Time Zone', 'Central Indonesia Time · WITA (UTC+8)'],
                ['August Climate', 'Dry season · 24°C–30°C with coastal breeze'],
                ['Local Currency', 'Indonesian Rupiah (IDR)'],
            ]],
            ['type' => 'links', 'heading' => 'Plan your visit', 'items' => [
                ['label' => 'Venue & accommodation', 'href' => '/conference/venue'],
                ['label' => 'Visa information', 'href' => '/conference/visa-information'],
                ['label' => 'Additional program & excursions', 'href' => '/additional-program'],
            ]],
        ],
    ],

    'conference/committee' => [
        'title' => 'Conference Committee',
        'eyebrow' => 'Conference Info',
        'lead' => 'The leadership, organising team, scientific committee, and peer reviewers guiding the academic quality of ICSoLT.',
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Conference Committee at ICSoLT 2027', 'paragraphs' => [
                'The International Conference on Social Sciences, Language, and Tourism (ICSoLT 2027) is guided by an international committee representing academic leadership, social sciences, language and linguistics, tourism and hospitality education, research, professional practice, and conference management.',
                'The committee provides academic and strategic direction, supports the peer-review process, shapes the conference programme, and strengthens collaboration between academia, industry, policy, and destination communities across the globe.',
            ]],
            ['type' => 'cards', 'cols' => 1, 'items' => [
                [
                    'title' => 'Steering Committee',
                    'tag' => 'Governance & Leadership',
                    'text' => 'Conference Chair, Co-Chair, Advisory, and Steering leaders who safeguard the conference vision, academic standards, and international partnerships.',
                ],
                [
                    'title' => 'Organising Committee',
                    'tag' => 'Operations & Hospitality',
                    'text' => 'The operational team managing conference logistics, venue readiness, registration services, communications, and cultural excursions in Bali.',
                ],
                [
                    'title' => 'Scientific Committee',
                    'tag' => 'Academic Direction & Standards',
                    'text' => 'Senior scholars shaping track standards, editorial quality, keynote curation, and publication pathways across all four tracks.',
                ],
                [
                    'title' => 'Reviewer',
                    'tag' => 'Peer Review & Session Chairs',
                    'text' => 'Scientific peer reviewers and session chairs across all four research tracks who evaluate submitted abstracts and chair parallel sessions.',
                ],
            ]],
            ['type' => 'links', 'heading' => 'Get involved', 'items' => [
                ['label' => 'Join as Committee', 'href' => '/join/committee'],
                ['label' => 'Join as Reviewer', 'href' => '/join/reviewer'],
                ['label' => 'Join as Partner', 'href' => '/join/partner/co-host'],
            ]],
        ],
    ],

    'conference/speakers' => [
        'title' => 'Speakers',
        'eyebrow' => 'Conference Info',
        'lead' => 'Confirmed presenters and keynote voices from across the globe sharing research across our four conference tracks.',
        'blocks' => [
            ['type' => 'cta_banner', 'kicker' => 'Call for Papers', 'heading' => 'Share your research at ICSoLT 2027', 'text' => 'Submit an original abstract across our four tracks to present in person in Bali or live online.', 'primary' => ['label' => 'Join as Speaker', 'href' => '/abstract-submission'], 'secondary' => ['label' => 'Read Call for Papers', 'href' => '/join/presenter/call-for-papers']],
            ['type' => 'links', 'items' => [
                ['label' => 'View the tentative programme', 'href' => '/conference/tentative-program'],
                ['label' => 'Registration for Presenter', 'href' => '/registration'],
                ['label' => 'Contact the secretariat', 'href' => '/contact'],
            ]],
        ],
    ],

    'conference/dates-of-importance' => [
        'title' => 'Dates of Importance',
        'eyebrow' => 'Conference Info',
        'lead' => 'Key milestones from the call for papers to the conference days. All dates are provisional.',
        'blocks' => [
            ['type' => 'timeline', 'heading' => 'Provisional timeline', 'items' => [
                ['date' => '30 April 2027', 'title' => 'Abstract submission deadline', 'text' => 'Final date to submit an abstract for review.'],
                ['date' => '21 May 2027', 'title' => 'Notification of acceptance', 'text' => 'Authors are informed of the review outcome and receive an acceptance letter.'],
                ['date' => '15 June 2027', 'title' => 'Early registration deadline', 'text' => 'Last date to register and pay at the early rate.'],
                ['date' => '10 July 2027', 'title' => 'Camera-ready paper deadline', 'text' => 'Submission of the final full paper for eligible publication routes.'],
                ['date' => '19–21 August 2027', 'title' => 'Conference days', 'text' => 'Three days of plenaries, Session 1 & Session 2 parallel tracks, and networking in Bali, with virtual participation.', 'highlight' => true],
            ]],
            ['type' => 'notice', 'text' => 'Dates may change once the venue and host institution are confirmed. Any update will be announced on the News page and by email to subscribers.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Submit an abstract', 'href' => '/abstract-submission'],
                ['label' => 'Registration information', 'href' => '/join/attendee/attendee-registration'],
            ]],
        ],
    ],

    'conference/venue' => [
        'title' => 'Venue',
        'eyebrow' => 'Conference Info',
        'lead' => 'Bali, Indonesia welcomes ICSoLT delegates in Nusa Dua with live virtual access across the globe.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'At a glance', 'items' => [
                ['Destination', 'Bali, Indonesia'],
                ['Conference area', 'Nusa Dua (under consideration)'],
                ['Conference dates', '19–21 August 2027'],
                ['Format', 'Hybrid: in-person in Bali and live virtual participation'],
                ['Specific venue', 'To be confirmed by the organising committee'],
                ['Secretariat WhatsApp', '+62 811-380-2027'],
            ]],
            ['type' => 'prose', 'heading' => 'Why Bali', 'paragraphs' => [
                'Bali is a living laboratory for the themes at the heart of ICSoLT: cultural heritage and living traditions, multilingual communities, and a visitor economy that shapes local livelihoods every day.',
                'Nusa Dua is a planned resort area on the southern peninsula with established conference facilities, and is a short road transfer from Ngurah Rai International Airport (DPS).',
            ], 'read_more' => [
                'Participants staying in Nusa Dua benefit from pedestrian-friendly beachfront walkways, integrated convention halls, and direct access to cultural landmarks such as Uluwatu, Jimbaran, and Museum Pasifika.',
            ]],
            ['type' => 'cards', 'heading' => 'Getting there', 'cols' => 3, 'items' => [
                ['title' => 'By air', 'text' => 'Ngurah Rai International Airport (DPS) is the main gateway to Bali, with connections to regional hubs across Asia, Australia and the Middle East.'],
                ['title' => 'Local transport', 'text' => 'Airport transfers are available by licensed taxi and pre-booked car. Detailed transfer and shuttle arrangements will be published after venue confirmation.'],
                ['title' => 'Secretariat travel help', 'text' => 'Need help with arrival transfers or hotel recommendations? Message the ICSoLT secretariat directly via WhatsApp.', 'href' => 'https://wa.me/628113802027?text=Hello%20ICSoLT%202027%20Secretariat%2C%20I%20would%20like%20to%20ask%20about%20venue%20and%20accommodation.', 'cta' => 'Chat Secretariat on WhatsApp'],
            ]],
            ['type' => 'cards', 'heading' => 'Recommended Accommodation for Conference Guests', 'intro' => 'Illustrative nearby hotel options in the Nusa Dua area for delegates attending ICSoLT 2027. Rates and partner blocks will be confirmed once the convention venue is finalised.', 'cols' => 2, 'items' => [
                [
                    'title' => 'Nusa Dua Beach Hotel & Spa',
                    'tag' => '5-Star · Convention Area (~5 min walk)',
                    'text' => 'Balinese-inspired beachfront resort located directly inside the ITDC Nusa Dua complex, ideal for keynote speakers and delegates seeking immediate venue access.',
                    'read_more' => [
                        'Indicative planning range: US$ 140 – US$ 195 / night (breakfast included, subject to seasonal confirmation).',
                        'Facilities: conference meeting suites, airport shuttle option, Wi-Fi, and coastal gardens.',
                    ],
                ],
                [
                    'title' => 'Courtyard by Marriott Bali Nusa Dua Resort',
                    'tag' => '5-Star · ITDC Nusa Dua (~7 min walk)',
                    'text' => 'Modern resort offering quiet workspaces, lagoon pool, and easy walking or shuttle access to the Nusa Dua conference precinct.',
                    'read_more' => [
                        'Indicative planning range: US$ 115 – US$ 160 / night (subject to confirmation).',
                        'Facilities: high-speed desk workspace, fitness centre, and beach club shuttle.',
                    ],
                ],
                [
                    'title' => 'Novotel Bali Nusa Dua Hotel & Residences',
                    'tag' => '4-Star · Family & Group Friendly (~8 min walk)',
                    'text' => 'Spacious rooms and multi-bedroom suites suited for university delegations, co-host teams, and faculty groups travelling together.',
                    'read_more' => [
                        'Indicative planning range: US$ 85 – US$ 125 / night (subject to confirmation).',
                        'Facilities: suite kitchens, co-working lounge, and group dining packages.',
                    ],
                ],
                [
                    'title' => 'Swiss-Belhotel Segara Nusa Dua',
                    'tag' => '4-Star · Value & Student Option (~10 min drive)',
                    'text' => 'Comfortable hillside accommodation offering accessible rates for postgraduate researchers, student presenters, and early-career delegates.',
                    'read_more' => [
                        'Indicative planning range: US$ 45 – US$ 75 / night (subject to confirmation).',
                        'Facilities: complimentary Wi-Fi, airport transfer desk, and quiet study corners.',
                    ],
                ],
            ]],
            ['type' => 'notice', 'text' => 'The venue, accommodation partners and accessibility arrangements have not been confirmed. Please do not book non-refundable travel until the final announcement.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Contact Secretariat via WhatsApp', 'href' => 'https://wa.me/628113802027?text=Hello%20ICSoLT%202027%20Secretariat'],
                ['label' => 'Visa information', 'href' => '/conference/visa-information'],
                ['label' => 'Ask the secretariat about travel', 'href' => '/contact'],
            ]],
        ],
    ],

    'conference/visa-information' => [
        'title' => 'Visa Information',
        'eyebrow' => 'Conference Info',
        'lead' => 'General guidance for international participants travelling to Indonesia. Always confirm requirements with official sources before you travel.',
        'blocks' => [
            ['type' => 'notice', 'tone' => 'important', 'text' => 'Entry rules change. This page is general guidance only and is not legal or immigration advice. Check the official Indonesian immigration website or your nearest Indonesian embassy or consulate for the current rules that apply to your nationality.'],
            ['type' => 'steps', 'heading' => 'Planning your entry', 'items' => [
                ['title' => 'Check your passport', 'text' => 'Your passport should be valid for at least six months from the date of arrival and have enough blank pages for entry stamps.'],
                ['title' => 'Identify the right visa type', 'text' => 'Many nationalities may use a Visa on Arrival or an electronic visa. Some nationalities are visa-exempt for short stays and others must apply in advance. Confirm which category is correct for attending a conference.'],
                ['title' => 'Apply early', 'text' => 'Start at least six to eight weeks before travel if you need to apply through an embassy, consulate or the official online visa service.'],
                ['title' => 'Prepare supporting documents', 'text' => 'Typically a return or onward ticket, proof of accommodation and, where requested, an invitation letter. Keep digital and printed copies.'],
                ['title' => 'Complete arrival formalities', 'text' => 'Complete any official arrival declaration or customs form that Indonesia requires at the time of your travel, and check any local tourism levy for foreign visitors to Bali.'],
            ]],
            ['type' => 'cards', 'heading' => 'Visa & Entry Links by Country / Region', 'intro' => 'Quick links to official Indonesian e-Visa portals and country-specific consular or travel advisories for international delegates.', 'cols' => 3, 'items' => [
                [
                    'title' => 'Australia',
                    'tag' => 'e-VOA / B211A',
                    'text' => 'Australian passport holders may apply online for an Indonesian e-VOA prior to departure or check Smartraveller entry guidance.',
                    'links' => [
                        ['label' => 'Australia Smartraveller · Indonesia', 'href' => 'https://www.smartraveller.gov.au/destinations/asia/indonesia'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'Singapore',
                    'tag' => 'ASEAN Short Stay',
                    'text' => 'Singapore citizens can review ASEAN short-stay visa rules and Singapore MFA travel guidance before entering Bali.',
                    'links' => [
                        ['label' => 'MFA Singapore · Indonesia', 'href' => 'https://www.mfa.gov.sg/countries-regions/i/indonesia/travel-page'],
                        ['label' => 'Indonesia Immigration', 'href' => 'https://www.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'Malaysia',
                    'tag' => 'ASEAN Short Stay',
                    'text' => 'Malaysian participants can check ASEAN entry eligibility and consular advisories from Wisma Putra.',
                    'links' => [
                        ['label' => 'MOFA Malaysia · Jakarta', 'href' => 'https://www.kln.gov.my/web/idn_jakarta/home'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'Japan',
                    'tag' => 'e-VOA Eligible',
                    'text' => 'Japanese citizens may review entry requirements via MOFA Japan and apply electronically through the Indonesian e-Visa portal.',
                    'links' => [
                        ['label' => 'MOFA Japan · Safety & Entry', 'href' => 'https://www.anzen.mofa.go.jp/info/pcinfectionspothazardinfo_002.html'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'South Korea',
                    'tag' => 'e-VOA Eligible',
                    'text' => 'Korean delegates can verify passport and arrival requirements through the Embassy of the Republic of Korea in Indonesia.',
                    'links' => [
                        ['label' => 'Embassy of Korea in Indonesia', 'href' => 'https://overseas.mofa.go.kr/id-ko/index.do'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'China',
                    'tag' => 'e-VOA / Visit Visa',
                    'text' => 'Delegates from China can review Indonesian e-VOA and conference visit visa requirements via official immigration and consular portals.',
                    'links' => [
                        ['label' => 'Chinese Embassy in Indonesia', 'href' => 'http://id.china-embassy.gov.cn/'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'United Kingdom',
                    'tag' => 'e-VOA Eligible',
                    'text' => 'UK passport holders can check FCDO Indonesia entry rules and apply online for an Indonesian e-VOA.',
                    'links' => [
                        ['label' => 'UK FCDO · Indonesia Entry', 'href' => 'https://www.gov.uk/foreign-travel-advice/indonesia/entry-requirements'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'United States',
                    'tag' => 'e-VOA Eligible',
                    'text' => 'US travellers can verify entry and customs requirements with the US Department of State and Indonesia e-Visa portal.',
                    'links' => [
                        ['label' => 'US State Dept · Indonesia', 'href' => 'https://travel.state.gov/content/travel/en/international-travel/International-Travel-Country-Information-Pages/Indonesia.html'],
                        ['label' => 'Indonesia e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                    ],
                ],
                [
                    'title' => 'All Other Countries',
                    'tag' => 'Official Portal',
                    'text' => 'Check whether your nationality qualifies for Visa Exemption, e-VOA, or an embassy-issued conference visa directly on Molina Imigrasi.',
                    'links' => [
                        ['label' => 'Indonesia e-Visa (Molina)', 'href' => 'https://evisa.imigrasi.go.id'],
                        ['label' => 'Directorate General of Immigration', 'href' => 'https://www.imigrasi.go.id'],
                    ],
                ],
            ]],
            ['type' => 'prose', 'heading' => 'Invitation letters', 'paragraphs' => [
                'Registered participants whose fees have been received may request an official invitation letter from the conference secretariat. The letter confirms your registration and the conference dates; it does not guarantee that a visa will be granted.',
                'Please include your full name as shown in your passport, passport number, nationality, institution and the date you plan to arrive when you write to the secretariat.',
            ]],
            ['type' => 'links', 'heading' => 'Official sources', 'items' => [
                ['label' => 'Directorate General of Immigration, Indonesia', 'href' => 'https://www.imigrasi.go.id'],
                ['label' => 'Indonesia Official e-Visa Portal', 'href' => 'https://evisa.imigrasi.go.id'],
                ['label' => 'Request an invitation letter', 'href' => '/contact'],
            ]],
        ],
    ],

    'conference/tentative-program' => [
        'title' => 'Tentative Program',
        'eyebrow' => 'Conference Info',
        'lead' => 'A three-day conference structure to help you plan. Session times, speakers and delivery arrangements will be confirmed in the final programme.',
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Conference structure & Session 2', 'paragraphs' => [
                'Each conference day is organised into morning plenary & Session 1 parallel tracks followed by afternoon Session 2 parallel panels, virtual presentations, and research exchange.',
                'Detailed room allocations and presenter time slots for Session 2 will be published once abstract peer reviews and hybrid time-zone groupings are finalised.',
            ]],
            ['type' => 'table', 'heading' => 'Day 1 · 19 August 2027', 'sub' => 'Welcome and shared foundations', 'head' => ['Time', 'Session'], 'rows' => [
                ['08:00 – 09:00', 'Registration and welcome coffee'],
                ['09:00 – 10:00', 'Opening ceremony and welcome addresses'],
                ['10:00 – 11:00', 'Opening plenary keynote'],
                ['11:00 – 11:30', 'Networking break'],
                ['11:30 – 13:00', 'Session 1 · Parallel research sessions I'],
                ['13:00 – 14:00', 'Lunch'],
                ['14:00 – 16:00', 'Session 2 · Parallel research sessions II and poster session'],
                ['18:00 – 20:00', 'Welcome reception'],
            ]],
            ['type' => 'table', 'heading' => 'Day 2 · 20 August 2027', 'sub' => 'Methods, language and place', 'head' => ['Time', 'Session'], 'rows' => [
                ['09:00 – 10:00', 'Keynote conversation'],
                ['10:00 – 10:30', 'Networking break'],
                ['10:30 – 12:30', 'Session 1 · Parallel research sessions III'],
                ['12:30 – 13:30', 'Lunch'],
                ['13:30 – 15:30', 'Session 2 · Parallel research sessions IV and virtual sessions'],
                ['15:30 – 17:00', 'Research exchange and bilateral meetings'],
                ['18:30 – 21:00', 'Cultural evening'],
            ]],
            ['type' => 'table', 'heading' => 'Day 3 · 21 August 2027', 'sub' => 'Practice and responsible futures', 'head' => ['Time', 'Session'], 'rows' => [
                ['09:00 – 10:30', 'Session 1 · Applied panels: language, community and tourism practice'],
                ['10:30 – 11:00', 'Networking break'],
                ['11:00 – 12:30', 'Session 2 · Parallel research sessions V'],
                ['12:30 – 13:30', 'Lunch'],
                ['13:30 – 15:00', 'Closing plenary, presentation awards and publication next steps'],
                ['15:00 – 15:30', 'Closing remarks and announcement of the next edition'],
            ]],
            ['type' => 'notice', 'text' => 'Provisional programme outline. All times are local Bali time (WITA, UTC+8) and are subject to change. Virtual sessions will be scheduled to suit multiple time zones.'],
            ['type' => 'links', 'items' => [
                ['label' => 'See additional programme activities', 'href' => '/additional-program'],
                ['label' => 'Read the presentation guidelines', 'href' => '/join/presenter/presentation-guidelines'],
            ]],
        ],
    ],

    'conference/payment-info' => [
        'title' => 'Payment Info',
        'eyebrow' => 'Conference Info',
        'lead' => 'Indicative payment methods, invoicing steps, and bank transfer workflow for presenters, attendees, co-hosts, and sponsors.',
        'blocks' => [
            ['type' => 'notice', 'tone' => 'important', 'text' => 'Registration is not open and this preview website cannot take payments. Never send card or bank details through this website or by email.'],
            ['type' => 'cards', 'heading' => 'Payment methods', 'cols' => 2, 'items' => [
                ['title' => 'Online card payment', 'text' => 'After you register, the secretariat sends an invoice with a secure payment link. Card payments may carry a bank service charge that is added to the invoiced amount.', 'tag' => 'Available'],
                ['title' => 'Bank transfer (TT)', 'text' => 'Pay by international bank transfer using the account details shown on your invoice. Please add any intermediary bank charges so that the full invoiced amount is received.', 'tag' => 'Available'],
            ]],
            ['type' => 'steps', 'heading' => 'How payment works', 'items' => [
                ['title' => 'Register or receive your acceptance letter', 'text' => 'Attendees register online. Presenters first receive an acceptance letter after abstract review.'],
                ['title' => 'Receive your invoice', 'text' => 'The secretariat issues an invoice that states the category, amount, currency and payment deadline.'],
                ['title' => 'Pay before the deadline', 'text' => 'Pay by 15 June 2027 to secure the early rate. Later payments use the standard rate.'],
                ['title' => 'Send your proof of payment', 'text' => 'Email the transfer receipt to the secretariat with your name and invoice number so that it can be matched quickly.'],
                ['title' => 'Receive confirmation', 'text' => 'You receive a confirmation email and receipt once the payment has been verified.'],
            ]],
            ['type' => 'facts', 'heading' => 'Bank account details', 'items' => [
                ['Account name', 'To be confirmed by the organising committee'],
                ['Bank name and branch', 'To be confirmed by the organising committee'],
                ['Account number / IBAN', 'Provided on the official invoice only'],
                ['SWIFT / BIC code', 'Provided on the official invoice only'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Presenter fee schedule', 'href' => '/join/presenter/presenter-fee'],
                ['label' => 'Attendee fee schedule', 'href' => '/join/attendee/attendee-fee'],
                ['label' => 'Questions about payment', 'href' => '/contact'],
            ]],
        ],
    ],

    'conference/expanded-opportunities' => [
        'title' => 'Expanded Opportunities',
        'eyebrow' => 'Conference Info',
        'lead' => 'Ways to take part beyond presenting or attending: lead, review, collaborate and represent ICSoLT in your country.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Become a country coordinator', 'text' => 'Represent ICSoLT in your country, share the call for papers with local universities and networks, and help build an international academic community around the conference.', 'tag' => 'Community', 'read_more' => 'Country coordinators help promote the call for papers across regional departments, guide prospective delegates on local participation, and receive formal recognition on the website.'],
                ['title' => 'Join the reviewer panel', 'text' => 'Contribute your subject expertise to the abstract and paper review process, support peer review and receive recognition for your academic service.', 'tag' => 'Academic service', 'href' => '/conference/committee#reviewer-form', 'cta' => 'Apply as a reviewer'],
                ['title' => 'Chair a session', 'text' => 'Experienced researchers may be invited to chair a parallel session, moderate discussion and support early-career presenters.', 'tag' => 'Leadership', 'read_more' => 'Session chairs introduce presenters, manage Q&A timing across Session 1 and Session 2, and submit short scorecards for Best Presenter recognition.'],
                ['title' => 'Propose a special session or panel', 'text' => 'Research groups and institutions may propose a thematic session, roundtable or workshop that fits one or more of the three tracks.', 'tag' => 'Programme'],
                ['title' => 'Co-host or sponsor', 'text' => 'Universities, research centres and organisations can take a substantive role in shaping the conference or support scholarly exchange.', 'tag' => 'Institutions', 'href' => '/host-and-co-host', 'cta' => 'Go to Host & Co-Host page', 'read_more' => 'Co-host institutions nominate scientific committee members, chair thematic panels, and gain visibility across all ICSoLT 2027 channels. Sponsors may also explore Platinum, Gold, Silver, or Exhibitor support packages.'],
                ['title' => 'Bilateral and research meetings', 'text' => 'Use the networking programme to arrange meetings with potential collaborators, supervisors and partner institutions.', 'tag' => 'Networking'],
            ]],
            ['type' => 'links', 'heading' => 'Next steps', 'items' => [
                ['label' => 'Host and Co-Host information', 'href' => '/host-and-co-host'],
                ['label' => 'Sponsor registration', 'href' => '/join/sponsor/sponsor-registration'],
                ['label' => 'Contact the secretariat about these opportunities', 'href' => '/contact'],
                ['label' => 'Partner with ICSoLT', 'href' => '/join/partner'],
            ]],
        ],
    ],

    'conference/code-of-conduct' => [
        'title' => 'Code of Conduct',
        'eyebrow' => 'Conference Info',
        'lead' => 'ICSoLT is committed to a respectful, inclusive and safe environment for every participant, in person and online.',
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Our commitment', 'paragraphs' => [
                'This code applies to all attendees, presenters, speakers, committee members, sponsors, volunteers and staff at every conference venue, social event and online session, as well as in conference communication channels.',
            ]],
            ['type' => 'checklist', 'heading' => 'Expected behaviour', 'items' => [
                'Treat everyone with courtesy and respect, regardless of nationality, ethnicity, religion, gender, sexual orientation, age, disability, career stage or institutional affiliation.',
                'Engage constructively and critically with ideas, and give and receive feedback professionally.',
                'Respect local customs, sacred sites and cultural practices while in Bali.',
                'Credit the work of others accurately and follow the principles of research integrity.',
                'Respect speaking times, session chairs and the privacy of participants.',
            ]],
            ['type' => 'checklist', 'heading' => 'Unacceptable behaviour', 'items' => [
                'Harassment, intimidation, discrimination or abusive language of any kind.',
                'Unwelcome physical contact or sexual attention, and offensive images or remarks in presentations or on social media.',
                'Plagiarism, data fabrication or falsification, or presenting work that is not the author’s own.',
                'Recording or sharing sessions or other people’s materials without permission.',
                'Disrupting sessions or ignoring reasonable instructions from organisers.',
            ]],
            ['type' => 'prose', 'heading' => 'Reporting a concern', 'paragraphs' => [
                'If you experience or witness behaviour that breaches this code, please tell a member of the organising team or contact the secretariat. Reports will be handled promptly, seriously and as confidentially as possible.',
                'The organisers may warn, remove from the event without refund, or report to the participant’s institution anyone who breaches this code. Where the law is broken, the matter may be referred to local authorities.',
            ]],
            ['type' => 'links', 'items' => [['label' => 'Contact the secretariat', 'href' => '/contact']]],
        ],
    ],

    'conference/terms-and-conditions' => [
        'title' => 'Terms & Conditions',
        'eyebrow' => 'Conference Info',
        'lead' => 'The terms and conditions that apply to registration, payment, presentation and participation.',
        'blocks' => [
            ['type' => 'notice', 'tone' => 'important', 'text' => 'These terms apply to ICSoLT 2027 registration, presentation, and participation and are maintained by the organising committee.'],
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => '1. Registration', 'text' => 'A registration is complete only when the registration form has been submitted and the applicable fee has been received in full. Fees are quoted in US dollars and depend on the participant category and payment date.'],
                ['title' => '2. Payment', 'text' => 'Fees can be paid by online card payment or bank transfer. Any bank or service charges are the responsibility of the payer. Presenters pay after receiving an acceptance letter and invoice.'],
                ['title' => '3. Presentation requirement', 'text' => 'At least one author of every accepted paper must register and present. Papers that are not presented may be excluded from conference publications.'],
                ['title' => '4. Cancellation and refunds', 'text' => 'Cancellation requests must be sent in writing to the secretariat. Refund eligibility and any administrative charge will depend on the date of the request and will be confirmed before registration opens.'],
                ['title' => '5. Substitution', 'text' => 'A registered participant may nominate a replacement from the same category by written notice to the secretariat before the conference.'],
                ['title' => '6. Originality and ethics', 'text' => 'Submissions must be original, not under review elsewhere, and comply with research ethics requirements. Authors are responsible for permissions and for the accuracy of their work.'],
                ['title' => '7. Publication', 'text' => 'Acceptance to present does not guarantee publication. Proceedings and journal routes follow separate editorial review. Authors keep responsibility for the content of their manuscripts.'],
                ['title' => '8. Photography and recording', 'text' => 'The organisers may photograph or record the event for reporting and promotion. Participants who do not wish to be photographed should tell the registration desk.'],
                ['title' => '9. Privacy', 'text' => 'Personal data supplied during submission and registration is used only to run the conference and to communicate with participants, and is not sold to third parties. A full privacy notice will be published before registration opens.'],
                ['title' => '10. Changes and force majeure', 'text' => 'The organisers may change the programme, speakers, venue or format, including a move to a fully virtual event, if circumstances beyond their control make this necessary. The organisers are not liable for travel or accommodation costs incurred by participants.'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Code of Conduct', 'href' => '/conference/code-of-conduct'],
                ['label' => 'Questions about these terms', 'href' => '/contact'],
            ]],
        ],
    ],

    // ---------------------------------------------------------------- History
    'history/icsolt-2025' => [
        'title' => 'ICSoLT 2025',
        'eyebrow' => 'Conference History',
        'lead' => 'An archive page for the 2025 edition of the International Conference on Social Sciences, Language, and Tourism.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'Edition details', 'items' => [
                ['Edition', 'ICSoLT 2025'],
                ['Dates', 'To be added by the organising committee'],
                ['Venue', 'To be added by the organising committee'],
                ['Theme', 'To be added by the organising committee'],
                ['Participants and countries', 'To be added by the organising committee'],
            ]],
            ['type' => 'prose', 'heading' => 'About this edition', 'paragraphs' => [
                'ICSoLT began as a shared conviction among social scientists, linguists, and tourism scholars that community wellbeing, language, and visitor economies cannot be understood in isolation.',
                'This archive page will summarise the 2025 edition: its theme, programme highlights, keynote speakers, participating institutions and publications.',
            ], 'read_more' => [
                'By creating a common forum where empirical fieldwork, discourse analysis, and destination stewardship meet, the founding series established a welcoming space for both senior academics and emerging researchers across the Asia-Pacific and beyond.',
            ]],
            ['type' => 'cards', 'heading' => 'Archive materials', 'cols' => 3, 'items' => [
                ['title' => 'Conference report', 'text' => 'Summary report of the sessions, participation and outcomes.', 'tag' => 'Coming soon'],
                ['title' => 'Programme book', 'text' => 'The programme and abstract book from the edition.', 'tag' => 'Coming soon'],
                ['title' => 'Photo gallery', 'text' => 'Selected photographs from the conference days.', 'tag' => 'Coming soon'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'ICSoLT 2026', 'href' => '/history/icsolt-2026'],
                ['label' => 'ICSoLT 2027', 'href' => '/history/icsolt-2027'],
            ]],
        ],
    ],

    'history/icsolt-2026' => [
        'title' => 'ICSoLT 2026',
        'eyebrow' => 'Conference History',
        'lead' => 'An archive page for the 2026 edition of the International Conference on Social Sciences, Language, and Tourism.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'Edition details', 'items' => [
                ['Edition', 'ICSoLT 2026'],
                ['Dates', 'To be added by the organising committee'],
                ['Venue', 'To be added by the organising committee'],
                ['Theme', 'To be added by the organising committee'],
                ['Participants and countries', 'To be added by the organising committee'],
            ]],
            ['type' => 'prose', 'heading' => 'About this edition', 'paragraphs' => [
                'Building on the inaugural dialogue, the 2026 series deepened cross-institutional collaboration and expanded hybrid access for international scholars.',
                'This page will summarise the 2026 edition: its theme, programme highlights, keynote speakers, participating institutions and publications.',
            ], 'read_more' => [
                'Key discussions centred on inclusive education, digital transformation in cultural spaces, and community-centred governance—laying the foundation for the 2027 Bali gathering.',
            ]],
            ['type' => 'cards', 'heading' => 'Archive materials', 'cols' => 3, 'items' => [
                ['title' => 'Conference report', 'text' => 'Summary report of the sessions, participation and outcomes.', 'tag' => 'Coming soon'],
                ['title' => 'Programme book', 'text' => 'The programme and abstract book from the edition.', 'tag' => 'Coming soon'],
                ['title' => 'Photo gallery', 'text' => 'Selected photographs from the conference days.', 'tag' => 'Coming soon'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'ICSoLT 2025', 'href' => '/history/icsolt-2025'],
                ['label' => 'ICSoLT 2027', 'href' => '/history/icsolt-2027'],
            ]],
        ],
    ],

    'history/icsolt-2027' => [
        'title' => 'ICSoLT 2027',
        'eyebrow' => 'Conference History',
        'lead' => 'The upcoming edition of the International Conference on Social Sciences, Language, and Tourism.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'Edition details', 'items' => [
                ['Edition', 'ICSoLT 2027'],
                ['Dates', '19–21 August 2027 (provisional)'],
                ['Destination', 'Bali, Indonesia · Nusa Dua under consideration'],
                ['Format', 'Hybrid: in-person and live virtual participation'],
                ['Conference theme', '“Living Heritage, Inclusive Societies and Responsible Futures”'],
                ['Research tracks', 'Social Sciences · Language & Linguistics · Tourism & Hospitality · Interdisciplinary'],
            ]],
            ['type' => 'prose', 'heading' => 'About this edition', 'paragraphs' => [
                'ICSoLT 2027 invites researchers, educators and practitioners to examine how communities, communication and travel shape one another, and to share rigorous empirical, critical and practice-based work.',
                'Participants can present orally or by poster, join virtually or in person, and take part in a networking programme designed to build lasting collaborations.',
            ], 'read_more' => [
                'Hosted in Bali—where living cultural heritage, multilingual tourism encounters, and sustainable community stewardship intersect daily—the 2027 edition introduces expanded Session 1 & Session 2 parallel panels, curated cultural excursions, and co-host institutional roundtables.',
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Call for papers', 'href' => '/join/presenter/call-for-papers'],
                ['label' => 'Dates of importance', 'href' => '/conference/dates-of-importance'],
                ['label' => 'Venue & accommodation', 'href' => '/conference/venue'],
            ]],
        ],
    ],
];
