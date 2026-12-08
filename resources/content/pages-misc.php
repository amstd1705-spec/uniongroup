<?php

/*
 | News & Gallery, Journal, Proceedings, Additional Program, and Contact pages.
 */
return [

    'news' => [
        'title' => 'News & Gallery',
        'eyebrow' => 'Conference Info',
        'lead' => 'Latest announcements, photo highlights, and visual documentation from ICSoLT.',
        'blocks' => [
            ['type' => 'gallery', 'heading' => 'Conference Gallery', 'intro' => 'Visual highlights of the Bali conference setting, research sessions, and cultural exchange.', 'items' => [
                [
                    'image' => 'images/gallery/plenary-hall.svg',
                    'title' => 'Opening Plenary & Keynote Hall',
                    'caption' => 'International scholars convening in Nusa Dua, Bali for keynote conversations across four interdisciplinary tracks.',
                    'date' => 'ICSoLT Bali',
                ],
                [
                    'image' => 'images/gallery/parallel-sessions.svg',
                    'title' => 'Parallel Research Sessions',
                    'caption' => 'Dedicated Track 1–4 presentation rooms bringing together researchers from across the globe in hybrid format.',
                    'date' => 'Tracks 1–4',
                ],
                [
                    'image' => 'images/gallery/cultural-evening.svg',
                    'title' => 'Balinese Cultural Evening',
                    'caption' => 'Delegate networking reception celebrating living Balinese heritage, performing arts, and academic fellowship.',
                    'date' => 'Cultural Exchange',
                ],
            ]],
            ['type' => 'news', 'items' => [
                [
                    'date' => '2026-11-25',
                    'tag' => 'Call for Papers',
                    'title' => 'Call for papers announced for ICSoLT 2027',
                    'summary' => 'Researchers from across the globe are invited to submit abstracts across four tracks: Social Sciences, Language & Linguistics, Tourism & Hospitality, and Interdisciplinary Perspectives.',
                    'body' => 'The abstract submission deadline is 30 April 2027. Abstracts should be 150–250 words and state the research question, approach and contribution. Presentation is available in person in Bali or live online.',
                    'href' => '/join/presenter/call-for-papers',
                    'cta' => 'Read the call for papers',
                ],
                [
                    'date' => '2026-11-20',
                    'tag' => 'Dates',
                    'title' => 'Conference dates and Bali venue updates shared',
                    'summary' => 'ICSoLT 2027 takes place on 19–21 August 2027 in Bali, Indonesia, with hybrid participation for international scholars.',
                    'body' => 'Delegates may review important milestones, accommodation recommendations in Nusa Dua, and visa information on the Conference Info pages.',
                    'href' => '/conference/dates-of-importance',
                    'cta' => 'View important dates',
                ],
                [
                    'date' => '2026-11-15',
                    'tag' => 'Partnerships',
                    'title' => 'Host, Co-Host, and Academic Partner collaborations are open',
                    'summary' => 'Universities, research centres, and academic organisations can apply to collaborate as Host, Co-Host, or Academic Partner.',
                    'body' => 'Partner institutions help shape thematic panels, nominate scientific committee contributors, and expand scholarly participation across regions.',
                    'href' => '/join/partner',
                    'cta' => 'Explore partnership options',
                ],
            ]],
            ['type' => 'notice', 'text' => 'Subscribe to conference updates from the footer of any page to receive official ICSoLT 2027 announcements from our team.'],
        ],
    ],

    'journal' => [
        'title' => 'Journal',
        'eyebrow' => 'Publication',
        'lead' => 'Pathways for selected ICSoLT authors to submit extended manuscripts to participating peer-reviewed academic journals.',
        'cta' => ['label' => 'Submit an abstract', 'href' => '/abstract-submission'],
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Journal publication pathway', 'paragraphs' => [
                'Authors whose abstracts are accepted and presented at ICSoLT may be invited to develop an extended full manuscript for submission to participating national and international academic journals aligned with Social Sciences, Language & Linguistics, Tourism & Hospitality, and Interdisciplinary Studies.',
                'Each partner journal applies its own independent double-blind peer-review standards, formatting guidelines, and publication schedule. Acceptance to present at the conference does not automatically guarantee journal publication.',
            ]],
            ['type' => 'cards', 'heading' => 'Journal focus areas', 'cols' => 2, 'items' => [
                ['title' => 'Social Sciences & Cultural Policy Journals', 'tag' => 'Track 1', 'text' => 'Covering heritage governance, community resilience, public policy, digital society, and social inclusion.'],
                ['title' => 'Applied Linguistics & Communication Journals', 'tag' => 'Track 2', 'text' => 'Covering ELT, sociolinguistics, tourism discourse, intercultural mediation, and heritage language documentation.'],
                ['title' => 'Tourism & Hospitality Management Journals', 'tag' => 'Track 3', 'text' => 'Covering regenerative tourism, destination stewardship, service cultures, and sustainable local livelihoods.'],
                ['title' => 'Interdisciplinary Humanities & Digital Innovation', 'tag' => 'Track 4', 'text' => 'Covering AI in humanities, creative economy, UMKM development, and cross-disciplinary sustainability studies.'],
            ]],
            ['type' => 'checklist', 'heading' => 'Editorial & ethical standards', 'items' => [
                'Extended manuscripts must represent original, unpublished work with substantial expansion beyond the conference abstract.',
                'All submissions undergo similarity screening and independent double-blind peer review by the target journal.',
                'Any applicable journal article processing charge is communicated transparently prior to submission.',
                'Authors retain clear guidance during the ICSoLT Publication Clinic on journal selection and reviewer response letters.',
            ]],
            ['type' => 'links', 'heading' => 'Related publication pages', 'items' => [
                ['label' => 'ICSoLT Proceedings', 'href' => '/proceedings'],
                ['label' => 'Publication Support', 'href' => '/join/presenter/publication-support'],
                ['label' => 'Call for Papers', 'href' => '/join/presenter/call-for-papers'],
            ]],
        ],
    ],

    'proceedings' => [
        'title' => 'Proceedings',
        'eyebrow' => 'Publication',
        'lead' => 'Peer-reviewed ICSoLT conference proceedings and digital Book of Abstracts documenting presented research across all four tracks.',
        'cta' => ['label' => 'Submit an abstract', 'href' => '/abstract-submission'],
        'blocks' => [
            ['type' => 'prose', 'heading' => 'ICSoLT Conference Proceedings', 'paragraphs' => [
                'All accepted and presented abstracts are compiled into the official ICSoLT Book of Abstracts. Presenters may also submit camera-ready full papers for consideration in the peer-reviewed ICSoLT Conference Proceedings.',
                'Submissions are evaluated for originality, methodological clarity, alignment with one of the four ICSoLT tracks, and adherence to academic formatting standards.',
            ]],
            ['type' => 'steps', 'heading' => 'Proceedings submission workflow', 'items' => [
                ['title' => 'Abstract acceptance', 'text' => 'Submit your abstract via the ICSoLT portal and receive formal acceptance following peer review.'],
                ['title' => 'Full paper preparation', 'text' => 'Prepare your camera-ready manuscript in academic English following the ICSoLT proceedings template and citation style.'],
                ['title' => 'Editorial & similarity check', 'text' => 'Full papers undergo plagiarism screening and scientific review before final inclusion.'],
                ['title' => 'Presentation & publication', 'text' => 'At least one author registers and presents the paper at ICSoLT for inclusion in the published proceedings.'],
            ]],
            ['type' => 'facts', 'heading' => 'Key proceedings milestones', 'items' => [
                ['Abstract submission deadline', '30 April 2027'],
                ['Notification of acceptance', '21 May 2027'],
                ['Camera-ready paper deadline', '10 July 2027'],
                ['Conference presentation dates', '19–21 August 2027'],
            ]],
            ['type' => 'links', 'heading' => 'Explore more', 'items' => [
                ['label' => 'Academic Journal Pathways', 'href' => '/journal'],
                ['label' => 'Presentation Guidelines', 'href' => '/join/presenter/presentation-guidelines'],
                ['label' => 'Call for Papers', 'href' => '/join/presenter/call-for-papers'],
            ]],
        ],
    ],

    'additional-program' => [
        'title' => 'Additional Program',
        'eyebrow' => 'Program',
        'lead' => 'Multi-day activities and cultural excursions alongside the 19–21 August 2027 conference sessions, with a flexible visit planner for your stay in Bali.',
        'blocks' => [
            ['type' => 'table', 'heading' => 'Multi-day additional programme schedule (4 days)', 'intro' => 'Activities run alongside the three conference days plus an optional post-conference excursion day.', 'head' => ['Day', 'Activity Focus', 'Schedule Window'], 'rows' => [
                ['Day 1 · 19 Aug 2027', 'Pre-conference research clinics & welcome reception', 'Afternoon & evening'],
                ['Day 2 · 20 Aug 2027', 'Early-career researchers’ forum, bilateral meetings & Balinese cultural evening', 'Afternoon & evening'],
                ['Day 3 · 21 Aug 2027', 'Publication clinic & Nusa Dua coastal networking walk', 'Afternoon'],
                ['Day 4 · 22 Aug 2027', 'Full-day & half-day heritage, linguistic & responsible tourism excursions', '08:30 – 17:00 WITA'],
            ]],
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Pre-conference workshops', 'text' => 'Short workshops on research methods, academic writing and publishing, open to registered participants.', 'tag' => 'Day 1'],
                ['title' => 'Early-career researchers’ forum', 'text' => 'A mentoring session where students and early-career researchers meet senior scholars and journal editors.', 'tag' => 'Day 2'],
                ['title' => 'Publication clinic', 'text' => 'One-to-one feedback on manuscripts and advice on choosing a journal.', 'tag' => 'Day 3'],
                ['title' => 'Bilateral meetings and research exchange', 'text' => 'Structured time to meet potential collaborators, partners and supervisors.', 'tag' => 'Day 2'],
                ['title' => 'Cultural evening', 'text' => 'An evening introducing Balinese arts and hospitality, in line with the conference theme of living heritage.', 'tag' => 'Day 2'],
                ['title' => 'Heritage and responsible tourism visit', 'text' => 'A guided visit to a community-based or heritage site to see responsible tourism practice first-hand.', 'tag' => 'Day 4'],
            ]],
            ['type' => 'excursion_planner', 'heading' => 'Customise Your Visit: Where Would You Like to Go?', 'intro' => 'Select the destinations and cultural sites you wish to visit during your conference stay so the organising committee can plan group transport and excursion slots.', 'items' => [
                ['title' => 'Uluwatu Temple & Kecak Sunset Performance', 'day' => 'Day 2 / Day 4', 'duration' => 'Half-day evening', 'text' => 'Cliffside heritage temple experience combined with traditional Kecak oral storytelling overlooking the Indian Ocean.'],
                ['title' => 'Ubud Cultural & Linguistic Heritage Walk', 'day' => 'Day 4', 'duration' => 'Full day', 'text' => 'Guided exploration of Balinese palm-leaf manuscript preservation (Lontar), artisan communities, and cultural museums.'],
                ['title' => 'Penglipuran Traditional Village & Community Tourism', 'day' => 'Day 4', 'duration' => 'Full day', 'text' => 'Field study in a community-managed heritage village illustrating sustainable livelihoods and spatial architecture.'],
                ['title' => 'Jatiluwih Subak UNESCO Rice Terraces', 'day' => 'Day 4', 'duration' => 'Full day', 'text' => 'Eco-literacy and water-governance field visit to Bali’s traditional cooperative Subak irrigation landscape.'],
                ['title' => 'Nusa Dua Water Blow & Museum Pasifika', 'day' => 'Day 1 / Day 3', 'duration' => '2–3 hours', 'text' => 'Short walk near the conference area exploring Asia-Pacific visual heritage and coastal geography.'],
                ['title' => 'Jimbaran Coastal Community & Seafood Dinner', 'day' => 'Day 3', 'duration' => 'Evening', 'text' => 'Informal delegate networking dinner hosted along Jimbaran Bay supporting local fishing families.'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Tentative programme', 'href' => '/conference/tentative-program'],
                ['label' => 'About Bali', 'href' => '/conference/about-bali'],
                ['label' => 'Venue & Nusa Dua accommodation', 'href' => '/conference/venue'],
            ]],
        ],
    ],

    'contact' => [
        'title' => 'Contact',
        'eyebrow' => 'Get in touch',
        'lead' => 'Questions about submissions, registration, partnerships or travel? Our team is happy to help.',
        'blocks' => [
            ['type' => 'facts', 'heading' => 'Conference secretariat', 'items' => [
                ['Email', 'secretariat@icsolt-conference.org'],
                ['Location', 'Bali, Indonesia'],
                ['Response time', 'We aim to reply within a few working days'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'contact', 'heading' => 'Send a message', 'intro' => 'Choose a topic and tell us how our team can help.'],
            ['type' => 'faq', 'heading' => 'Frequently asked questions', 'items' => [
                ['q' => 'Is the conference held in a hybrid format?', 'a' => 'Yes. Participants from across the globe can join in person in Bali or take part live online.'],
                ['q' => 'Can I join without submitting a paper?', 'a' => 'Yes. You can register as an attendee or viewer and take part in sessions and networking.'],
                ['q' => 'Can I submit more than one abstract?', 'a' => 'Yes, provided each abstract fits one of the four conference tracks and each paper has a registered presenter.'],
                ['q' => 'Will my paper be published?', 'a' => 'Accepted abstracts appear in the Book of Abstracts, and eligible full papers may be submitted to ICSoLT Proceedings or participating Journals subject to peer review.'],
            ]],
        ],
    ],
];
