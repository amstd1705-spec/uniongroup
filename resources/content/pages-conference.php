<?php

/*
 | Conference Info pages.
 | Block types: prose, checklist, cards, table, steps, timeline, people, facts, notice, faq, form, links, excursion_planner.
 | All dates, venue details, committee members, speakers and fees are provisional and are
 | labelled as such on the page until the organising committee confirms them.
 */
return [

    'conference/committee' => [
        'title' => 'Conference Committee',
        'eyebrow' => 'Conference Info',
        'lead' => 'The people who steer the scientific direction, academic quality and organisation of ICSoLT.',
        'blocks' => [
            ['type' => 'prose', 'heading' => 'How the committee works', 'paragraphs' => [
                'ICSoLT is guided by an international committee of researchers, educators and practitioners from the three fields the conference brings together: social sciences, language and linguistics, and tourism and hospitality.',
                'The Steering Committee sets the vision and the academic standards of the conference. The Scientific Committee reviews submissions, and the Organising Committee manages the programme, venue, communications and participant services.',
            ], 'read_more' => [
                'Committee divisions collaborate across time zones to ensure transparent double-blind abstract screening, balanced track representation across Session 1 and Session 2, and responsive support for both in-person delegates in Bali and virtual participants worldwide.',
                'Proposed committee names and division assignments below represent the planning structure for ICSoLT 2027 and remain subject to formal institutional confirmation.',
            ]],
            ['type' => 'people', 'heading' => 'Leadership', 'items' => [
                ['role' => 'Conference Chair', 'name' => 'Prof. Dr. I Made Santika (Proposed)', 'affiliation' => 'Bali & Indonesia · Institution to be confirmed', 'photo' => 'images/portraits/member-1.svg', 'read_more' => 'Leads overall conference direction, host-institution coordination, and international academic partnerships.'],
                ['role' => 'Conference Co-Chair', 'name' => 'Assoc. Prof. Dr. Siti Rahmawati (Proposed)', 'affiliation' => 'Social Sciences · Institution to be confirmed', 'photo' => 'images/portraits/member-2.svg', 'read_more' => 'Coordinates interdisciplinary collaboration, keynote invitations, and co-hosting agreements.'],
                ['role' => 'Scientific Programme Chair', 'name' => 'Dr. Kenji Takahashi (Proposed)', 'affiliation' => 'Language & Linguistics · Institution to be confirmed', 'photo' => 'images/portraits/member-3.svg', 'read_more' => 'Oversees the peer-review rubric, track chairs, and publication quality standards.'],
                ['role' => 'Organising Committee Chair', 'name' => 'Ni Luh Putu Ayu Lestari, M.Par. (Proposed)', 'affiliation' => 'Tourism & Hospitality · Host institution to be confirmed', 'photo' => 'images/portraits/member-4.svg', 'read_more' => 'Directs Bali venue logistics, delegate hospitality, registration operations, and cultural excursions.'],
            ]],
            ['type' => 'cards', 'heading' => 'Committee structure', 'cols' => 1, 'items' => [
                [
                    'title' => 'Steering Committee',
                    'tag' => 'Governance & Vision',
                    'text' => 'Senior academics who safeguard the conference vision, the quality criteria and the long-term development of the series.',
                    'members' => [
                        ['name' => 'Prof. Dr. I Made Santika', 'role' => 'Chair · Strategic Direction', 'affiliation' => 'Social Policy & Heritage', 'photo' => 'images/portraits/member-1.svg'],
                        ['name' => 'Prof. Eleanor Vance', 'role' => 'Member · International Advisory', 'affiliation' => 'Applied Linguistics', 'photo' => 'images/portraits/member-5.svg'],
                        ['name' => 'Prof. Dr. Hendra Wijaya', 'role' => 'Member · Institutional Partnerships', 'affiliation' => 'Sustainable Tourism', 'photo' => 'images/portraits/member-6.svg'],
                    ],
                    'read_more' => [
                        'Approves the annual conference theme, plenary keynote slate, and host/co-host charters.',
                        'Safeguards academic independence, inclusivity, and alignment with the ICSoLT Code of Conduct.',
                    ],
                ],
                [
                    'title' => 'Scientific Committee',
                    'tag' => 'Peer Review & Tracks',
                    'text' => 'Reviewers and track chairs for Social Sciences, Language & Linguistics, and Tourism & Hospitality who evaluate abstracts and full papers.',
                    'members' => [
                        ['name' => 'Dr. Kenji Takahashi', 'role' => 'Track 1 & 4 Chair', 'affiliation' => 'Digital Society & Humanities', 'photo' => 'images/portraits/member-3.svg'],
                        ['name' => 'Dr. Nadia Al-Mansoor', 'role' => 'Track 2 Chair', 'affiliation' => 'Sociolinguistics & ELT', 'photo' => 'images/portraits/member-7.svg'],
                        ['name' => 'Dr. Lukas Weber', 'role' => 'Track 3 Chair', 'affiliation' => 'Destination Stewardship', 'photo' => 'images/portraits/member-8.svg'],
                    ],
                    'read_more' => [
                        'Coordinates double-blind abstract evaluation, Session 1 and Session 2 panel allocation, and Best Paper awards.',
                        'Advises authors on conference proceedings and partner journal manuscript standards.',
                    ],
                ],
                [
                    'title' => 'Organising Committee',
                    'tag' => 'Operations & Hospitality',
                    'text' => 'The team responsible for the programme, registration, venue, communications, sponsorship and participant support.',
                    'members' => [
                        ['name' => 'Ni Luh Putu Ayu Lestari', 'role' => 'Operations & Venue Lead', 'affiliation' => 'Nusa Dua Coordination', 'photo' => 'images/portraits/member-4.svg'],
                        ['name' => 'Rizky Pratama, M.Hum.', 'role' => 'Secretariat & Communications', 'affiliation' => 'Delegate Services & WhatsApp Desk', 'photo' => 'images/portraits/member-2.svg'],
                        ['name' => 'Meilin Tan, M.Sc.', 'role' => 'Finance & Sponsorship Lead', 'affiliation' => 'Registration & Partner Support', 'photo' => 'images/portraits/member-6.svg'],
                    ],
                    'read_more' => [
                        'Manages registration, invoicing, invitation letters, accommodation guidance, and hybrid technical delivery.',
                        'Coordinates the cultural evening and multi-day additional programme excursions in Bali.',
                    ],
                ],
            ]],
            ['type' => 'notice', 'text' => 'Committee members and division rosters shown above are proposed profiles for planning purposes. Final membership will be confirmed prior to the conference.'],
            ['type' => 'links', 'heading' => 'Get involved', 'items' => [
                ['label' => 'Become a committee member', 'href' => '#reviewer-form'],
                ['label' => 'Join the reviewer panel', 'href' => '#reviewer-form'],
                ['label' => 'Become a co-host institution', 'href' => '/host-and-co-host'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'reviewer', 'id' => 'reviewer-form', 'heading' => 'Register as a Reviewer or Committee Contributor', 'intro' => 'Complete this short form to express interest in joining the ICSoLT 2027 reviewer panel or committee divisions.'],
        ],
    ],

    'conference/speakers' => [
        'title' => 'Speakers',
        'eyebrow' => 'Conference Info',
        'lead' => 'Keynote and plenary voices who will frame the conversation across the three research tracks.',
        'blocks' => [
            ['type' => 'notice', 'text' => 'Invitations are in development. The profiles below describe the intended breadth of the programme; no individual or affiliation is confirmed.'],
            ['type' => 'people', 'heading' => 'Keynote speakers', 'intro' => 'Swipe or use the controls to explore the proposed plenary keynote speakers across our tracks.', 'slider' => true, 'items' => [
                ['role' => 'Keynote · Social Sciences', 'name' => 'Professor of Social Inquiry', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“Belonging, mobility and the changing social contract”', 'photo' => 'images/portraits/member-1.svg', 'read_more' => 'Examining how urban and rural communities navigate social transformation, governance, and inclusive civic participation.'],
                ['role' => 'Keynote · Language & Linguistics', 'name' => 'Professor of Applied Linguistics', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“Language, memory and the work of cultural transmission”', 'photo' => 'images/portraits/member-2.svg', 'read_more' => 'Focusing on multilingual pedagogy, linguistic landscapes, and the revitalisation of living heritage languages.'],
                ['role' => 'Keynote · Tourism & Hospitality', 'name' => 'Professor of Tourism Studies', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“From visitor economy to shared stewardship”', 'photo' => 'images/portraits/member-3.svg', 'read_more' => 'Addressing regenerative tourism models, host-community equity, and climate-resilient destination planning.'],
                ['role' => 'Keynote · Interdisciplinary & AI', 'name' => 'Professor of Digital Humanities', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“Human-centred AI across culture, language and place”', 'photo' => 'images/portraits/member-5.svg', 'read_more' => 'Exploring ethical AI adoption in humanities research, creative economies, and cross-cultural education.'],
            ]],
            ['type' => 'people', 'heading' => 'Invited and featured speakers', 'intro' => 'Panel contributors and featured speakers will be announced as they are confirmed.', 'slider' => true, 'items' => [
                ['role' => 'Featured speaker', 'name' => 'Invited Scholar · Cultural Heritage', 'affiliation' => 'Institution and country to be confirmed', 'photo' => 'images/portraits/member-4.svg'],
                ['role' => 'Featured speaker', 'name' => 'Invited Scholar · ELT & Discourse', 'affiliation' => 'Institution and country to be confirmed', 'photo' => 'images/portraits/member-6.svg'],
                ['role' => 'Industry and community voice', 'name' => 'Community Tourism Practitioner', 'affiliation' => 'Organisation to be confirmed', 'photo' => 'images/portraits/member-7.svg'],
                ['role' => 'Special session speaker', 'name' => 'Journal Editor · Publication Clinic', 'affiliation' => 'Editorial Board to be confirmed', 'photo' => 'images/portraits/member-8.svg'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'speaker', 'id' => 'speaker-form', 'heading' => 'Speaker Registration & Talk Proposal', 'intro' => 'Interested in joining ICSoLT 2027 as an invited speaker, panel contributor, or workshop facilitator? Submit your speaker details below.'],
            ['type' => 'links', 'items' => [
                ['label' => 'View the tentative programme', 'href' => '/conference/tentative-program'],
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
        'lead' => 'Bali, Indonesia is the proposed host destination, with Nusa Dua under consideration as the conference area.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'At a glance', 'items' => [
                ['Destination', 'Bali, Indonesia'],
                ['Conference area', 'Nusa Dua (under consideration)'],
                ['Proposed dates', '19–21 August 2027'],
                ['Format', 'Hybrid: in-person in Bali and live virtual participation'],
                ['Specific venue', 'To be confirmed by the organising committee'],
                ['Secretariat WhatsApp', '+62 811-380-2027 (proposed delegate & travel desk)'],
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
                    'text' => 'Modern resort offering quiet workspaces, lagoon pool, and easy walking or shuttle access to the proposed Nusa Dua conference precinct.',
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
        'lead' => 'A proposed three-day structure to help you plan. Session times, speakers and delivery arrangements will be confirmed in the final programme.',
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
                ['18:30 – 21:00', 'Cultural evening (proposed)'],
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
                ['title' => 'Online card payment', 'text' => 'After you register, the secretariat sends an invoice with a secure payment link. Card payments may carry a bank service charge that is added to the invoiced amount.', 'tag' => 'Proposed'],
                ['title' => 'Bank transfer (TT)', 'text' => 'Pay by international bank transfer using the account details shown on your invoice. Please add any intermediary bank charges so that the full invoiced amount is received.', 'tag' => 'Proposed'],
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
        'lead' => 'The proposed conditions that apply to registration, payment, presentation and participation.',
        'blocks' => [
            ['type' => 'notice', 'tone' => 'important', 'text' => 'These terms are a draft for the proposed edition and must be reviewed and approved by the organising committee before registration opens.'],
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
                ['Edition', 'ICSoLT 2027 (proposed)'],
                ['Dates', '19–21 August 2027 (provisional)'],
                ['Destination', 'Bali, Indonesia · Nusa Dua under consideration'],
                ['Format', 'Hybrid: in-person and live virtual participation'],
                ['Proposed theme', '“Living Heritage, Inclusive Societies and Responsible Futures”'],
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
