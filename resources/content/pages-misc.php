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
            ['type' => 'notice', 'text' => 'Subscribe to conference updates from the footer of any page to receive official ICSoLT 2027 announcements from the secretariat.'],
        ],
    ],

    'additional-program' => [
        'title' => 'Additional Program',
        'eyebrow' => 'Beyond the Sessions',
        'lead' => 'Multi-day activities and cultural excursions proposed alongside the 19–21 August 2027 conference sessions, with a flexible visit planner for your stay in Bali.',
        'blocks' => [
            ['type' => 'table', 'heading' => 'Multi-day additional programme schedule (4 days)', 'intro' => 'Activities run alongside the three conference days plus an optional post-conference excursion day.', 'head' => ['Day', 'Activity Focus', 'Schedule Window'], 'rows' => [
                ['Day 1 · 19 Aug 2027', 'Pre-conference research clinics & welcome reception', 'Afternoon & evening'],
                ['Day 2 · 20 Aug 2027', 'Early-career researchers’ forum, bilateral meetings & Balinese cultural evening', 'Afternoon & evening'],
                ['Day 3 · 21 Aug 2027', 'Publication clinic & Nusa Dua coastal networking walk', 'Afternoon'],
                ['Day 4 · 22 Aug 2027', 'Full-day & half-day heritage, linguistic & responsible tourism excursions', '08:30 – 17:00 WITA'],
            ]],
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Pre-conference workshops', 'text' => 'Short workshops on research methods, academic writing and publishing, open to registered participants.', 'tag' => 'Day 1 · Proposed'],
                ['title' => 'Early-career researchers’ forum', 'text' => 'A mentoring session where students and early-career researchers meet senior scholars and journal editors.', 'tag' => 'Day 2 · Proposed'],
                ['title' => 'Publication clinic', 'text' => 'One-to-one feedback on manuscripts and advice on choosing a journal.', 'tag' => 'Day 3 · Proposed'],
                ['title' => 'Bilateral meetings and research exchange', 'text' => 'Structured time to meet potential collaborators, partners and supervisors.', 'tag' => 'Day 2 · Proposed'],
                ['title' => 'Cultural evening', 'text' => 'An evening introducing Balinese arts and hospitality, in line with the conference theme of living heritage.', 'tag' => 'Day 2 · Proposed'],
                ['title' => 'Heritage and responsible tourism visit', 'text' => 'A guided visit to a community-based or heritage site to see responsible tourism practice first-hand.', 'tag' => 'Day 4 · Proposed'],
            ]],
            ['type' => 'excursion_planner', 'heading' => 'Customise Your Visit: Where Would You Like to Go?', 'intro' => 'Select the destinations and cultural sites you wish to visit during your conference stay so the organising committee can plan group transport and excursion slots.', 'items' => [
                ['title' => 'Uluwatu Temple & Kecak Sunset Performance', 'day' => 'Day 2 / Day 4', 'duration' => 'Half-day evening', 'text' => 'Cliffside heritage temple experience combined with traditional Kecak oral storytelling overlooking the Indian Ocean.'],
                ['title' => 'Ubud Cultural & Linguistic Heritage Walk', 'day' => 'Day 4', 'duration' => 'Full day', 'text' => 'Guided exploration of Balinese palm-leaf manuscript preservation (Lontar), artisan communities, and cultural museums.'],
                ['title' => 'Penglipuran Traditional Village & Community Tourism', 'day' => 'Day 4', 'duration' => 'Full day', 'text' => 'Field study in a community-managed heritage village illustrating sustainable livelihoods and spatial architecture.'],
                ['title' => 'Jatiluwih Subak UNESCO Rice Terraces', 'day' => 'Day 4', 'duration' => 'Full day', 'text' => 'Eco-literacy and water-governance field visit to Bali’s traditional cooperative Subak irrigation landscape.'],
                ['title' => 'Nusa Dua Water Blow & Museum Pasifika', 'day' => 'Day 1 / Day 3', 'duration' => '2–3 hours', 'text' => 'Short walk near the proposed conference area exploring Asia-Pacific visual heritage and coastal geography.'],
                ['title' => 'Jimbaran Coastal Community & Seafood Dinner', 'day' => 'Day 3', 'duration' => 'Evening', 'text' => 'Informal delegate networking dinner hosted along Jimbaran Bay supporting local fishing families.'],
            ]],
            ['type' => 'notice', 'text' => 'Additional activities and excursion routes are proposed and subject to confirmation. Some visits may require a separate fee or advance booking, which will be announced with the final programme.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Tentative programme', 'href' => '/conference/tentative-program'],
                ['label' => 'Venue & Nusa Dua accommodation', 'href' => '/conference/venue'],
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
