<?php

/*
 | Conference Info pages.
 | Block types: prose, checklist, cards, table, steps, timeline, people, facts, notice, faq, form, links.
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
            ]],
            ['type' => 'people', 'heading' => 'Leadership', 'items' => [
                ['role' => 'Conference Chair', 'name' => 'To be announced', 'affiliation' => 'Institution and country to be confirmed'],
                ['role' => 'Conference Co-Chair', 'name' => 'To be announced', 'affiliation' => 'Institution and country to be confirmed'],
                ['role' => 'Scientific Programme Chair', 'name' => 'To be announced', 'affiliation' => 'Institution and country to be confirmed'],
                ['role' => 'Organising Committee Chair', 'name' => 'To be announced', 'affiliation' => 'Host institution to be confirmed'],
            ]],
            ['type' => 'cards', 'heading' => 'Committee structure', 'cols' => 3, 'items' => [
                ['title' => 'Steering Committee', 'text' => 'Senior academics who safeguard the conference vision, the quality criteria and the long-term development of the series.'],
                ['title' => 'Scientific Committee', 'text' => 'Reviewers and track chairs for Social Sciences, Language & Linguistics, and Tourism & Hospitality who evaluate abstracts and full papers.'],
                ['title' => 'Organising Committee', 'text' => 'The team responsible for the programme, registration, venue, communications, sponsorship and participant support.'],
            ]],
            ['type' => 'notice', 'text' => 'Committee members will be listed here once their participation has been confirmed. Membership is provisional until then.'],
            ['type' => 'links', 'heading' => 'Get involved', 'items' => [
                ['label' => 'Join the reviewer panel — contact the secretariat', 'href' => '/contact'],
                ['label' => 'Become a co-host institution', 'href' => '/host-and-co-host'],
            ]],
        ],
    ],

    'conference/speakers' => [
        'title' => 'Speakers',
        'eyebrow' => 'Conference Info',
        'lead' => 'Keynote and plenary voices who will frame the conversation across the three research tracks.',
        'blocks' => [
            ['type' => 'notice', 'text' => 'Invitations are in development. The profiles below describe the intended breadth of the programme; no individual or affiliation is confirmed.'],
            ['type' => 'people', 'heading' => 'Keynote speakers', 'intro' => 'One plenary keynote is planned for each research track.', 'items' => [
                ['role' => 'Keynote · Social Sciences', 'name' => 'Professor of Social Inquiry', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“Belonging, mobility and the changing social contract”'],
                ['role' => 'Keynote · Language & Linguistics', 'name' => 'Professor of Applied Linguistics', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“Language, memory and the work of cultural transmission”'],
                ['role' => 'Keynote · Tourism & Hospitality', 'name' => 'Professor of Tourism Studies', 'affiliation' => 'Affiliation and country to be confirmed', 'talk' => '“From visitor economy to shared stewardship”'],
            ]],
            ['type' => 'people', 'heading' => 'Invited and featured speakers', 'intro' => 'Panel contributors and featured speakers will be announced as they are confirmed.', 'items' => [
                ['role' => 'Featured speaker', 'name' => 'To be announced', 'affiliation' => 'Institution and country to be confirmed'],
                ['role' => 'Featured speaker', 'name' => 'To be announced', 'affiliation' => 'Institution and country to be confirmed'],
                ['role' => 'Industry and community voice', 'name' => 'To be announced', 'affiliation' => 'Organisation to be confirmed'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'View the tentative programme', 'href' => '/conference/tentative-program'],
                ['label' => 'Propose a panel or special session', 'href' => '/contact'],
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
                ['date' => '19–21 August 2027', 'title' => 'Conference days', 'text' => 'Three days of plenaries, parallel sessions and networking in Bali, with virtual participation.', 'highlight' => true],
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
            ]],
            ['type' => 'prose', 'heading' => 'Why Bali', 'paragraphs' => [
                'Bali is a living laboratory for the themes at the heart of ICSoLT: cultural heritage and living traditions, multilingual communities, and a visitor economy that shapes local livelihoods every day.',
                'Nusa Dua is a planned resort area on the southern peninsula with established conference facilities, and is a short road transfer from Ngurah Rai International Airport (DPS).',
            ]],
            ['type' => 'cards', 'heading' => 'Getting there', 'cols' => 3, 'items' => [
                ['title' => 'By air', 'text' => 'Ngurah Rai International Airport (DPS) is the main gateway to Bali, with connections to regional hubs across Asia, Australia and the Middle East.'],
                ['title' => 'Local transport', 'text' => 'Airport transfers are available by licensed taxi and pre-booked car. Detailed transfer and shuttle arrangements will be published after venue confirmation.'],
                ['title' => 'Accommodation', 'text' => 'A list of recommended hotels near the venue, with indicative rates, will be shared once the venue is confirmed.'],
            ]],
            ['type' => 'notice', 'text' => 'The venue, accommodation partners and accessibility arrangements have not been confirmed. Please do not book non-refundable travel until the final announcement.'],
            ['type' => 'links', 'items' => [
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
            ['type' => 'prose', 'heading' => 'Invitation letters', 'paragraphs' => [
                'Registered participants whose fees have been received may request an official invitation letter from the conference secretariat. The letter confirms your registration and the conference dates; it does not guarantee that a visa will be granted.',
                'Please include your full name as shown in your passport, passport number, nationality, institution and the date you plan to arrive when you write to the secretariat.',
            ]],
            ['type' => 'links', 'heading' => 'Official sources', 'items' => [
                ['label' => 'Directorate General of Immigration, Indonesia', 'href' => 'https://www.imigrasi.go.id'],
                ['label' => 'Request an invitation letter', 'href' => '/contact'],
            ]],
        ],
    ],

    'conference/tentative-program' => [
        'title' => 'Tentative Program',
        'eyebrow' => 'Conference Info',
        'lead' => 'A proposed three-day structure to help you plan. Session times, speakers and delivery arrangements will be confirmed in the final programme.',
        'blocks' => [
            ['type' => 'table', 'heading' => 'Day 1 · 19 August 2027', 'sub' => 'Welcome and shared foundations', 'head' => ['Time', 'Session'], 'rows' => [
                ['08:00 – 09:00', 'Registration and welcome coffee'],
                ['09:00 – 10:00', 'Opening ceremony and welcome addresses'],
                ['10:00 – 11:00', 'Opening plenary keynote'],
                ['11:00 – 11:30', 'Networking break'],
                ['11:30 – 13:00', 'Parallel research sessions I'],
                ['13:00 – 14:00', 'Lunch'],
                ['14:00 – 16:00', 'Parallel research sessions II and poster session'],
                ['18:00 – 20:00', 'Welcome reception'],
            ]],
            ['type' => 'table', 'heading' => 'Day 2 · 20 August 2027', 'sub' => 'Methods, language and place', 'head' => ['Time', 'Session'], 'rows' => [
                ['09:00 – 10:00', 'Keynote conversation'],
                ['10:00 – 10:30', 'Networking break'],
                ['10:30 – 12:30', 'Parallel research sessions III'],
                ['12:30 – 13:30', 'Lunch'],
                ['13:30 – 15:30', 'Parallel research sessions IV and virtual sessions'],
                ['15:30 – 17:00', 'Research exchange and bilateral meetings'],
                ['18:30 – 21:00', 'Cultural evening (proposed)'],
            ]],
            ['type' => 'table', 'heading' => 'Day 3 · 21 August 2027', 'sub' => 'Practice and responsible futures', 'head' => ['Time', 'Session'], 'rows' => [
                ['09:00 – 10:30', 'Applied panels: language, community and tourism practice'],
                ['10:30 – 11:00', 'Networking break'],
                ['11:00 – 12:30', 'Parallel research sessions V'],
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

    'conference/expanded-opportunities' => [
        'title' => 'Expanded Opportunities',
        'eyebrow' => 'Conference Info',
        'lead' => 'Ways to take part beyond presenting or attending: lead, review, collaborate and represent ICSoLT in your country.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Become a country coordinator', 'text' => 'Represent ICSoLT in your country, share the call for papers with local universities and networks, and help build an international academic community around the conference.', 'tag' => 'Community'],
                ['title' => 'Join the reviewer panel', 'text' => 'Contribute your subject expertise to the abstract and paper review process, support peer review and receive recognition for your academic service.', 'tag' => 'Academic service'],
                ['title' => 'Chair a session', 'text' => 'Experienced researchers may be invited to chair a parallel session, moderate discussion and support early-career presenters.', 'tag' => 'Leadership'],
                ['title' => 'Propose a special session or panel', 'text' => 'Research groups and institutions may propose a thematic session, roundtable or workshop that fits one or more of the three tracks.', 'tag' => 'Programme'],
                ['title' => 'Co-host or sponsor', 'text' => 'Universities, research centres and organisations can take a substantive role in shaping the conference or support scholarly exchange.', 'tag' => 'Institutions'],
                ['title' => 'Bilateral and research meetings', 'text' => 'Use the networking programme to arrange meetings with potential collaborators, supervisors and partner institutions.', 'tag' => 'Networking'],
            ]],
            ['type' => 'links', 'heading' => 'Next steps', 'items' => [
                ['label' => 'Contact the secretariat about these opportunities', 'href' => '/contact'],
                ['label' => 'Host and Co-Host information', 'href' => '/host-and-co-host'],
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
                'This page will summarise the 2025 edition: its theme, programme highlights, keynote speakers, participating institutions and publications.',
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
                'This page will summarise the 2026 edition: its theme, programme highlights, keynote speakers, participating institutions and publications.',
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
                ['Research tracks', 'Social Sciences · Language & Linguistics · Tourism & Hospitality'],
            ]],
            ['type' => 'prose', 'heading' => 'About this edition', 'paragraphs' => [
                'ICSoLT 2027 invites researchers, educators and practitioners to examine how communities, communication and travel shape one another, and to share rigorous empirical, critical and practice-based work.',
                'Participants can present orally or by poster, join virtually or in person, and take part in a networking programme designed to build lasting collaborations.',
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Call for papers', 'href' => '/join/presenter/call-for-papers'],
                ['label' => 'Dates of importance', 'href' => '/conference/dates-of-importance'],
                ['label' => 'Venue', 'href' => '/conference/venue'],
            ]],
        ],
    ],
];
