<?php

/*
 | News, Additional Program and Contact pages.
 | News items are sample announcements consistent with the provisional status of the 2027 edition.
 */
return [

    'news' => [
        'title' => 'News',
        'eyebrow' => 'News & Announcements',
        'lead' => 'Updates on the call for papers, programme, registration and partnerships.',
        'blocks' => [
            ['type' => 'news', 'items' => [
                [
                    'date' => '2026-11-25',
                    'tag' => 'Call for Papers',
                    'title' => 'Call for papers announced for ICSoLT 2027',
                    'summary' => 'Researchers are invited to submit abstracts across three tracks: Social Sciences, Language & Linguistics, and Tourism & Hospitality.',
                    'body' => 'The proposed deadline for abstract submission is 30 April 2027. Abstracts should be 150–250 words and state the research question, approach and contribution. Presentation is planned in person in Bali or live online.',
                    'href' => '/join/presenter/call-for-papers',
                    'cta' => 'Read the call for papers',
                ],
                [
                    'date' => '2026-11-20',
                    'tag' => 'Dates',
                    'title' => 'Provisional dates and destination shared',
                    'summary' => 'ICSoLT 2027 is proposed for 19–21 August 2027 in Bali, Indonesia, with Nusa Dua under consideration.',
                    'body' => 'All dates and venue details remain provisional until the organising committee confirms the host venue. Participants are advised not to book non-refundable travel before the final announcement.',
                    'href' => '/conference/dates-of-importance',
                    'cta' => 'View important dates',
                ],
                [
                    'date' => '2026-11-15',
                    'tag' => 'Opportunities',
                    'title' => 'Co-host, sponsor and partner enquiries are open',
                    'summary' => 'Universities, research centres, media and community organisations can now get in touch about collaboration.',
                    'body' => 'Co-hosts can help shape the scientific programme, sponsors can support scholarly exchange, and partners can connect ICSoLT with academic, media and community networks.',
                    'href' => '/host-and-co-host',
                    'cta' => 'Explore opportunities',
                ],
            ]],
            ['type' => 'notice', 'text' => 'Subscribe to conference updates from the footer of any page. This preview does not send or store email addresses.'],
        ],
    ],

    'additional-program' => [
        'title' => 'Additional Program',
        'eyebrow' => 'Beyond the Sessions',
        'lead' => 'Activities proposed alongside the main programme to support learning, networking and cultural exchange.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Pre-conference workshops', 'text' => 'Short workshops on research methods, academic writing and publishing, open to registered participants.', 'tag' => 'Proposed'],
                ['title' => 'Early-career researchers’ forum', 'text' => 'A mentoring session where students and early-career researchers meet senior scholars and journal editors.', 'tag' => 'Proposed'],
                ['title' => 'Publication clinic', 'text' => 'One-to-one feedback on manuscripts and advice on choosing a journal.', 'tag' => 'Proposed'],
                ['title' => 'Bilateral meetings and research exchange', 'text' => 'Structured time to meet potential collaborators, partners and supervisors.', 'tag' => 'Proposed'],
                ['title' => 'Cultural evening', 'text' => 'An evening introducing Balinese arts and hospitality, in line with the conference theme of living heritage.', 'tag' => 'Proposed'],
                ['title' => 'Heritage and responsible tourism visit', 'text' => 'A guided visit to a community-based or heritage site to see responsible tourism practice first-hand.', 'tag' => 'Proposed'],
            ]],
            ['type' => 'notice', 'text' => 'Additional activities are proposed and subject to confirmation. Some may require a separate fee or advance booking, which will be announced with the final programme.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Tentative programme', 'href' => '/conference/tentative-program'],
                ['label' => 'Propose an activity', 'href' => '/contact'],
            ]],
        ],
    ],

    'contact' => [
        'title' => 'Contact',
        'eyebrow' => 'Get in touch',
        'lead' => 'Questions about submissions, registration, partnerships or travel? The secretariat is happy to help.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'Conference secretariat', 'items' => [
                ['Email', 'secretariat@icsolt-conference.org (proposed address, to be verified before launch)'],
                ['Location', 'Bali, Indonesia'],
                ['Response time', 'We aim to reply within a few working days'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'contact', 'heading' => 'Send a message', 'intro' => 'Choose a topic and tell us how we can help.'],
            ['type' => 'faq', 'heading' => 'Frequently asked questions', 'items' => [
                ['q' => 'Is the conference held in a hybrid format?', 'a' => 'Yes. Participants can join in person in Bali or take part online.'],
                ['q' => 'Can I join without submitting a paper?', 'a' => 'Yes. You can register as an attendee and take part in sessions and networking.'],
                ['q' => 'Can I submit more than one abstract?', 'a' => 'Multiple abstracts are expected to be allowed, provided each fits a conference track and each paper has a registered presenter. This is subject to confirmation.'],
                ['q' => 'Will my paper be published?', 'a' => 'Publication routes are planned but are not guaranteed. See the Publication Support page for details.'],
                ['q' => 'Are the dates and fees final?', 'a' => 'No. Dates, venue and fees are provisional until officially confirmed.'],
            ]],
        ],
    ],
];
