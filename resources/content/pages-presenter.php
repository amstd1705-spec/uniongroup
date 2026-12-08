<?php

/*
 | Join as Presenter pages.
 | Fee figures are illustrative planning rates in US dollars (see PRODUCT.md) and match the home page table.
 */
$feeNote = 'Illustrative planning rates in US dollars. They are not confirmed prices, an invitation to pay or a booking facility.';

$tracks = [
    ['title' => 'Track 1 · Social Sciences & Cultural Studies', 'text' => 'This track focuses on cultural heritage, collective identity, and social transformation across diverse local and global communities. It examines public governance, inclusive institutions, and policy approaches that advance the Sustainable Development Goals (SDGs). Contributions may also explore how digital society, media ecosystems, and civic participation reshape everyday life and social equity.'],
    ['title' => 'Track 2 · Language, Linguistics & Communication', 'text' => 'This track explores applied linguistics, English language teaching (ELT), and innovative approaches for multilingual and intercultural classrooms. It investigates linguistic landscapes, tourism discourse, and how language shapes cultural representation in public spaces. Submissions may also examine AI in education, digital communication, and efforts to document and sustain heritage languages.'],
    ['title' => 'Track 3 · Tourism, Hospitality & Destination Management', 'text' => 'This track addresses sustainable and regenerative tourism models that protect local culture and deliver equitable benefits to host communities. It analyses evolving travel patterns, including digital nomads, smart destinations, and technology-enabled visitor experiences. Contributions may also examine hospitality operations, service cultures, workforce wellbeing, and resilient destination governance.'],
    ['title' => 'Track 4 · Interdisciplinary & Emerging Perspectives', 'text' => 'This track brings together cross-disciplinary studies on AI in the humanities, ethical technology adoption, and emerging cultural practices. It highlights the creative economy, micro, small, and medium enterprises (UMKM), and community-led models of inclusive local development. Submissions may also explore spatial planning, eco-literacy, and collaborative approaches linking social inquiry, language, and place.'],
];

return [

    'join/presenter/call-for-papers' => [
        'title' => 'Call for Papers',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'ICSoLT invites original research, conceptual contributions, case studies, reviews and practice-based work across social sciences, language and tourism.',
        'cta' => ['label' => 'Submit an abstract', 'href' => '/abstract-submission'],
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Conference theme', 'paragraphs' => [
                '“Living Heritage, Inclusive Societies and Responsible Futures”',
                'Contributions that connect two or more disciplines are especially welcome, as long as they stay attentive to local histories, communities and lived experience.',
            ]],
            ['type' => 'cards', 'heading' => 'Conference tracks', 'intro' => 'ICSoLT 2027 serves as a premier international forum for interdisciplinary dialogue, bringing together academics, practitioners, and academic organizations to share original research, emerging methodologies, and practical innovations across four core tracks:', 'cols' => 1, 'items' => $tracks],
            ['type' => 'checklist', 'heading' => 'What we welcome', 'items' => [
                'Original empirical studies using qualitative, quantitative or mixed methods.',
                'Theoretical and conceptual papers that advance debate in a field.',
                'Case studies and practice-based work from education, communities, government and industry.',
                'Systematic, scoping and critical literature reviews.',
                'Early-career and student research, including work in progress.',
            ]],
            ['type' => 'steps', 'heading' => 'How to submit', 'items' => [
                ['title' => 'Choose a track', 'text' => 'Select one primary track and a concise, informative title. Interdisciplinary work can explain its links to other tracks in the abstract.'],
                ['title' => 'Write your abstract', 'text' => 'Prepare an original abstract of 150–250 words in academic English, stating the research question, approach, main findings or expected contribution, and relevance to the track.'],
                ['title' => 'Submit before the deadline', 'text' => 'Use the abstract submission form on this website before 30 April 2027.'],
                ['title' => 'Receive the review outcome', 'text' => 'Abstracts are peer reviewed by our scientific reviewers and approved by admin. Notices of acceptance are issued by 21 May 2027.'],
                ['title' => 'Register and present', 'text' => 'Complete registration for presenter by 15 June 2027 to secure the early rate, then prepare your presentation.'],
            ]],
            ['type' => 'cta_banner', 'kicker' => 'Registration for Presenter', 'heading' => 'Ready to submit your abstract?', 'text' => 'Complete the online abstract submission form to receive your submission code and Participant Portal access immediately.', 'primary' => ['label' => 'Go to Abstract Submission Form', 'href' => '/abstract-submission'], 'secondary' => ['label' => 'View Presenter Fee', 'href' => '/join/presenter/presenter-fee']],
        ],
    ],

    'join/presenter/presenter-fee' => [
        'title' => 'Presenter Fee',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'Indicative planning rates for presenters, in United States dollars.',
        'cta' => ['label' => 'Submit an abstract', 'href' => '/abstract-submission'],
        'blocks' => [
            ['type' => 'table', 'heading' => 'Presenter registration fee', 'intro' => 'One fee covers one accepted paper with one presenting author.', 'head' => ['Category', 'Early rate (until 15 June 2027)', 'Standard rate'], 'rows' => [
                ['In-person presenter', 'US$ 320', 'US$ 390'],
                ['Student presenter (in person)', 'US$ 220', 'US$ 270'],
                ['Virtual presenter', 'US$ 160', 'US$ 200'],
            ], 'note' => $feeNote],
            ['type' => 'checklist', 'heading' => 'Fee terms', 'items' => [
                'Fees are based on your registration category and the date on which payment is received.',
                'Student rates require proof of current student status when you register.',
                'Co-authors who wish to attend register separately in the appropriate category.',
                'Presenters pay after receiving an acceptance letter and invoice from the secretariat.',
                'Bank and card service charges are the responsibility of the payer.',
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Presenter benefits', 'href' => '/join/presenter/presenter-benefits'],
                ['label' => 'Payment information', 'href' => '/join/attendee/payment-info'],
            ]],
        ],
    ],

    'join/presenter/presenter-benefits' => [
        'title' => 'Presenter Benefits',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'What is planned for registered presenters, in person and online.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'In-person presenters', 'cols' => 2, 'items' => [
                ['title' => 'Presentation slot', 'text' => 'A scheduled oral or poster slot in a thematic session with a session chair and time for questions.'],
                ['title' => 'Full conference access', 'text' => 'Plenaries, parallel sessions, workshops and the networking programme throughout the conference days.'],
                ['title' => 'Participant materials', 'text' => 'Conference pack, programme book and a digital copy of the abstract book.'],
                ['title' => 'Certificates', 'text' => 'Certificate of presentation and certificate of participation, subject to attendance terms.'],
                ['title' => 'Publication route', 'text' => 'Eligibility to submit a full paper for the conference proceedings and for journal consideration after review.'],
                ['title' => 'Networking', 'text' => 'Opportunities to arrange bilateral meetings with researchers, partners and sponsors.'],
            ]],
            ['type' => 'checklist', 'heading' => 'Virtual presenters', 'items' => [
                'A scheduled live presentation slot in a virtual or hybrid session.',
                'Access to all virtual keynote and plenary sessions.',
                'Digital certificate of presentation and a digital copy of the abstract book.',
                'Eligibility for the same publication routes as in-person presenters.',
            ]],
            ['type' => 'notice', 'text' => 'Benefits are confirmed with the final registration package.'],
        ],
    ],

    'join/presenter/modes-of-presentation' => [
        'title' => 'Modes of Presentation',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'Three presentation formats allow researchers to take part from across the globe.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 3, 'items' => [
                ['title' => 'In-person oral presentation', 'text' => 'Present in a parallel session in Bali. A typical slot is about 15 minutes for the presentation and 5 minutes for questions.', 'tag' => 'In person'],
                ['title' => 'In-person poster presentation', 'text' => 'Display a printed poster during dedicated poster sessions and discuss your work one to one with delegates and reviewers.', 'tag' => 'In person'],
                ['title' => 'Live virtual presentation', 'text' => 'Present live through the conference video platform in a scheduled virtual session, with chat and Q&A with the audience.', 'tag' => 'Online'],
            ]],
            ['type' => 'prose', 'heading' => 'Choosing a format', 'paragraphs' => [
                'State your preferred format when you submit your abstract. The scientific committee allocates the final format and session after review, taking track, topic and scheduling into account.',
                'Authors who cannot travel can present virtually. Virtual sessions will be scheduled to suit as many time zones as possible.',
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Presentation guidelines', 'href' => '/join/presenter/presentation-guidelines'],
                ['label' => 'Submit an abstract', 'href' => '/abstract-submission'],
            ]],
        ],
    ],

    'join/presenter/presentation-guidelines' => [
        'title' => 'Presentation Guidelines',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'Practical advice for preparing a clear and engaging presentation.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Oral presentations', 'cols' => 2, 'items' => [
                ['title' => 'Timing', 'text' => 'Plan for about 15 minutes of presentation followed by about 5 minutes of discussion. Chairs will keep strict time so every presenter has a fair slot.'],
                ['title' => 'Slides', 'text' => 'Use a 16:9 slide format, a readable font size and no more than one main idea per slide. Bring a PDF copy as a backup.'],
                ['title' => 'Structure', 'text' => 'State the research question, approach, key findings and contribution, and end with a clear take-away.'],
                ['title' => 'Language', 'text' => 'The conference language is English. Speak clearly and avoid unexplained abbreviations.'],
            ]],
            ['type' => 'cards', 'heading' => 'Poster presentations', 'cols' => 2, 'items' => [
                ['title' => 'Size and orientation', 'text' => 'A1 portrait format. Final dimensions will be confirmed with the poster instructions.'],
                ['title' => 'Content', 'text' => 'Title, authors and affiliations, research question, method, main results and conclusion, using figures rather than long text.'],
                ['title' => 'Presence', 'text' => 'Presenters should stand by their poster during the scheduled poster session.'],
            ]],
            ['type' => 'checklist', 'heading' => 'Virtual presentation tips', 'items' => [
                'Test your internet connection, camera and microphone before your session.',
                'Use a quiet space, a neutral background and good lighting.',
                'Join the session room at least 10 minutes early and keep your files open and ready.',
                'Have a backup plan, such as a mobile hotspot, in case your connection fails.',
            ]],
            ['type' => 'checklist', 'heading' => 'Research integrity', 'items' => [
                'Present only original work that you have the right to share.',
                'Cite sources and acknowledge funding and collaborators.',
                'Do not include confidential or personally identifiable participant data.',
            ]],
            ['type' => 'notice', 'text' => 'A detailed presentation guide will be issued to accepted authors.'],
        ],
    ],

    'join/presenter/presentation-awards' => [
        'title' => 'Presentation Awards',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'Recognition for outstanding research and presentation quality.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Best Paper by Track', 'text' => 'One award for each of the three tracks, recognising originality, rigour and contribution to the field.'],
                ['title' => 'Best Presenter', 'text' => 'For the presentation judged clearest, most engaging and best delivered.'],
                ['title' => 'Best Student Paper', 'text' => 'For outstanding work by a student author, selected by the scientific committee.'],
                ['title' => 'Best Poster', 'text' => 'For the most effective communication of research through a poster.'],
            ]],
            ['type' => 'checklist', 'heading' => 'How awards are decided', 'items' => [
                'Session chairs and reviewers score presentations against published criteria.',
                'The scientific committee reviews the nominations and confirms the winners.',
                'Winners are announced at the closing plenary and receive a certificate.',
                'Only presenters who deliver their presentation at the conference are eligible.',
            ]],
            ['type' => 'notice', 'text' => 'Award categories, criteria and prizes will be confirmed by the committee before the conference.'],
        ],
    ],

    'join/presenter/publication-support' => [
        'title' => 'Publication Support',
        'eyebrow' => 'Join as Presenter',
        'lead' => 'Publication opportunities are planned as separate editorial routes. Acceptance to present does not guarantee publication.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Publication routes', 'cols' => 3, 'items' => [
                ['title' => 'Conference proceedings', 'text' => 'Eligible full papers may be considered for peer-reviewed proceedings following independent editorial review and the author guidelines.', 'tag' => 'Proceedings'],
                ['title' => 'Journal consideration', 'text' => 'Selected authors may be invited to submit an extended manuscript to a participating journal. Each manuscript follows that journal’s own peer-review process.', 'tag' => 'Journal'],
                ['title' => 'Abstract book', 'text' => 'Accepted abstracts are planned for inclusion in a digital abstract book with an ISBN, subject to confirmation.', 'tag' => 'Abstract Book'],
            ]],
            ['type' => 'checklist', 'heading' => 'Author support planned', 'items' => [
                'Manuscript preparation guidance and a paper template for accepted authors.',
                'Similarity (plagiarism) screening before editorial review.',
                'Feedback from reviewers and session chairs to help strengthen papers.',
                'Optional language editing and manuscript clinics, at the author’s own cost where applicable.',
            ]],
            ['type' => 'notice', 'tone' => 'important', 'text' => 'No journal partnership, indexing status or publication outcome is currently guaranteed or implied. Publication partners and fees will be stated only after they are formally confirmed.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Call for papers', 'href' => '/join/presenter/call-for-papers'],
                ['label' => 'Ask the secretariat about publication', 'href' => '/contact'],
            ]],
        ],
    ],
];
