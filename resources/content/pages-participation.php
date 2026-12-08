<?php

/*
 | Join as Attendee / Co-Host / Sponsor / Partner pages, plus Host and Co-Host.
 */
$feeNote = 'Illustrative planning rates in US dollars. They are not confirmed prices, an invitation to pay or a booking facility.';

$paymentBlocks = [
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
    ['type' => 'links', 'items' => [['label' => 'Questions about payment', 'href' => '/contact']]],
];

return [

    // ---------------------------------------------------------------- Attendee
    'join/attendee/attendee-fee' => [
        'title' => 'Attendee Fee',
        'eyebrow' => 'Join as Attendee',
        'lead' => 'Take part as a listener, educator, postgraduate researcher or practitioner, in person in Bali or online.',
        'cta' => ['label' => 'Attendee registration', 'href' => '/join/attendee/attendee-registration'],
        'blocks' => [
            ['type' => 'table', 'heading' => 'Attendee registration fee', 'head' => ['Category', 'Early rate (until 15 June 2027)', 'Standard rate'], 'rows' => [
                ['In-person attendee', 'US$ 190', 'US$ 240'],
                ['Virtual attendee', 'US$ 95', 'US$ 120'],
            ], 'note' => $feeNote],
            ['type' => 'checklist', 'heading' => 'Good to know', 'items' => [
                'You can attend without submitting a paper.',
                'The fee depends on your participation mode and the date on which payment is received.',
                'Group registrations from one institution may be arranged by contacting the secretariat.',
                'Bank and card service charges are the responsibility of the payer.',
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Attendee benefits', 'href' => '/join/attendee/attendee-benefits'],
                ['label' => 'Payment information', 'href' => '/join/attendee/payment-info'],
            ]],
        ],
    ],

    'join/attendee/attendee-registration' => [
        'title' => 'Attendee Registration',
        'eyebrow' => 'Join as Attendee',
        'lead' => 'A simple online process: create your profile, choose how you will take part and confirm your registration.',
        'cta' => ['label' => 'View participation options', 'href' => '/registration'],
        'blocks' => [
            ['type' => 'steps', 'heading' => 'How to register', 'items' => [
                ['title' => 'Open the registration page', 'text' => 'Registration will open on this website. Use the registration button when it becomes available.'],
                ['title' => 'Enter your email', 'text' => 'New participants create a profile. Returning participants can review and update their existing details.'],
                ['title' => 'Complete your profile', 'text' => 'Provide your name exactly as you want it on your certificate, plus your institution and country.'],
                ['title' => 'Choose how you will take part', 'text' => 'Select in-person or virtual attendance, and add any special requirements such as dietary or accessibility needs.'],
                ['title' => 'Review and submit', 'text' => 'Check every detail, then submit your registration.'],
                ['title' => 'Pay and confirm', 'text' => 'Follow the payment instructions on your invoice. You receive a confirmation email once payment is verified.'],
            ]],
            ['type' => 'checklist', 'heading' => 'Have this ready', 'items' => [
                'Your personal and institutional details.',
                'Your preferred participation mode.',
                'Any promo, group or reference code, if you have one.',
                'Special requirements or requests, if any.',
            ]],
            ['type' => 'faq', 'heading' => 'Registration questions', 'items' => [
                ['q' => 'Can I register on this website now?', 'a' => 'No. This website is a frontend preview. Registration opens when the organising committee confirms the registration platform.'],
                ['q' => 'Can I change my details after registering?', 'a' => 'Yes. Contact the secretariat with your registration details and the change you need. Changes follow the terms and conditions.'],
                ['q' => 'Will I receive a certificate?', 'a' => 'A participation certificate is planned for registered participants who meet the attendance requirements.'],
            ]],
            ['type' => 'links', 'items' => [['label' => 'Need help? Contact the secretariat', 'href' => '/contact']]],
        ],
    ],

    'join/attendee/attendee-benefits' => [
        'title' => 'Attendee Benefits',
        'eyebrow' => 'Join as Attendee',
        'lead' => 'What a registered attendee can expect, in person or online.',
        'blocks' => [
            ['type' => 'checklist', 'heading' => 'In-person attendees', 'items' => [
                'Access to all plenary, parallel and workshop sessions.',
                'Refreshments and lunches during the conference days.',
                'Conference pack, programme book and a digital abstract book.',
                'Participation certificate, subject to attendance terms.',
                'Welcome reception and networking opportunities.',
                'The chance to arrange meetings with researchers, partners and sponsors.',
            ]],
            ['type' => 'checklist', 'heading' => 'Virtual attendees', 'items' => [
                'Live access to keynotes, plenaries and selected sessions through the conference video platform.',
                'Digital programme book and abstract book.',
                'Digital participation certificate, subject to attendance terms.',
                'Chat and Q&A with presenters and the audience.',
            ]],
            ['type' => 'notice', 'text' => 'Benefits are proposed and will be confirmed with the final registration package.'],
            ['type' => 'links', 'items' => [['label' => 'Attendee fee', 'href' => '/join/attendee/attendee-fee']]],
        ],
    ],

    'join/attendee/payment-info' => [
        'title' => 'Payment Info',
        'eyebrow' => 'Join as Attendee',
        'lead' => 'How registration fees are paid once registration opens.',
        'blocks' => $paymentBlocks,
    ],

    // ---------------------------------------------------------------- Co-host
    'join/co-host/co-host-fee' => [
        'title' => 'Co-Host Fee',
        'eyebrow' => 'Join as Co-Host',
        'lead' => 'Co-hosting is an institutional partnership. Its terms are agreed in writing with the organising committee.',
        'cta' => ['label' => 'Express interest', 'href' => '/join/co-host/co-host-registration'],
        'blocks' => [
            ['type' => 'prose', 'heading' => 'Fees and contributions', 'paragraphs' => [
                'Roles, responsibilities, any financial or in-kind contribution and the recognition offered to a co-host are agreed before confirmation. No fixed co-host fee has been set for this proposed edition.',
                'Delegates from a co-host institution take part by registering in the standard presenter or attendee categories. Any delegate allowance would be stated in the co-hosting agreement.',
            ]],
            ['type' => 'table', 'heading' => 'Delegate rates for co-host institutions', 'head' => ['Category', 'Early rate (until 15 June 2027)', 'Standard rate'], 'rows' => [
                ['In-person presenter', 'US$ 320', 'US$ 390'],
                ['In-person attendee', 'US$ 190', 'US$ 240'],
                ['Virtual presenter', 'US$ 160', 'US$ 200'],
                ['Virtual attendee', 'US$ 95', 'US$ 120'],
            ], 'note' => $feeNote],
            ['type' => 'links', 'items' => [
                ['label' => 'Co-host benefits', 'href' => '/join/co-host/co-host-benefits'],
                ['label' => 'Discuss co-hosting', 'href' => '/join/co-host/co-host-registration'],
            ]],
        ],
    ],

    'join/co-host/co-host-registration' => [
        'title' => 'Co-Host Registration',
        'eyebrow' => 'Join as Co-Host',
        'lead' => 'Tell us about your institution and how you would like to contribute to the scientific programme.',
        'blocks' => [
            ['type' => 'steps', 'heading' => 'How co-hosting is arranged', 'items' => [
                ['title' => 'Send an expression of interest', 'text' => 'Use the form below to describe your institution and your interest in the conference.'],
                ['title' => 'Discuss roles', 'text' => 'The organising committee contacts you to discuss possible roles, such as scientific committee nominations, a thematic session or student participation.'],
                ['title' => 'Agree terms', 'text' => 'Responsibilities, recognition and any contribution are agreed in a short written agreement.'],
                ['title' => 'Announce the partnership', 'text' => 'Your institution is acknowledged on the website and in conference materials once the agreement is confirmed.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'co-host', 'heading' => 'Express your interest', 'intro' => 'Describe your institution and how you would like to contribute.'],
        ],
    ],

    'join/co-host/co-host-benefits' => [
        'title' => 'Co-Host Benefits',
        'eyebrow' => 'Join as Co-Host',
        'lead' => 'Proposed benefits for universities, research centres and professional institutions that co-host ICSoLT.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Scientific influence', 'text' => 'Nominate members for the scientific committee and help shape the academic programme and session themes.'],
                ['title' => 'Institutional visibility', 'text' => 'Logo and acknowledgement on the website, programme book and conference materials as a co-host institution.'],
                ['title' => 'Faculty and student participation', 'text' => 'A route for staff and students to take part, present and network with an international audience.'],
                ['title' => 'Dedicated session', 'text' => 'The opportunity to propose and chair a thematic session or panel linked to your research strengths.'],
                ['title' => 'Research collaboration', 'text' => 'Connections with researchers and institutions across the three conference fields.'],
                ['title' => 'Recognition', 'text' => 'A certificate of appreciation recognising the institution’s contribution as co-host.'],
            ]],
            ['type' => 'notice', 'text' => 'Benefits are proposed and will be confirmed in the co-hosting agreement.'],
            ['type' => 'links', 'items' => [['label' => 'Express interest as a co-host', 'href' => '/join/co-host/co-host-registration']]],
        ],
    ],

    'join/co-host/payment-info' => [
        'title' => 'Payment Info',
        'eyebrow' => 'Join as Co-Host',
        'lead' => 'How any agreed co-host contribution and delegate fees are paid.',
        'blocks' => [
            ['type' => 'notice', 'tone' => 'important', 'text' => 'Registration is not open and this preview website cannot take payments. Never send card or bank details through this website or by email.'],
            ['type' => 'steps', 'heading' => 'Payment process', 'items' => [
                ['title' => 'Agree the terms', 'text' => 'Any co-host contribution is stated in the written co-hosting agreement.'],
                ['title' => 'Receive an invoice', 'text' => 'The secretariat issues an official invoice with the amount, currency and deadline.'],
                ['title' => 'Pay by bank transfer', 'text' => 'Institutional payments are normally made by international bank transfer using the details on the invoice.'],
                ['title' => 'Share proof of payment', 'text' => 'Email the receipt to the secretariat with your invoice number to receive confirmation.'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'General payment information', 'href' => '/join/attendee/payment-info'],
                ['label' => 'Contact the secretariat', 'href' => '/contact'],
            ]],
        ],
    ],

    // ---------------------------------------------------------------- Sponsor
    'join/sponsor/sponsor-registration' => [
        'title' => 'Sponsor Registration',
        'eyebrow' => 'Join as Sponsor',
        'lead' => 'Organisations that support education, research, responsible travel or cross-cultural exchange can enquire about sponsorship.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Proposed sponsorship levels', 'cols' => 4, 'items' => [
                ['title' => 'Platinum', 'text' => 'Highest level of recognition and programme presence.'],
                ['title' => 'Gold', 'text' => 'Prominent recognition and an agreed programme contribution.'],
                ['title' => 'Silver', 'text' => 'Recognition across the website and printed materials.'],
                ['title' => 'Exhibitor', 'text' => 'A small exhibition space for organisations that wish to meet participants.'],
            ]],
            ['type' => 'steps', 'heading' => 'How to become a sponsor', 'items' => [
                ['title' => 'Send your enquiry', 'text' => 'Complete the form below and tell us about your organisation and your interest.'],
                ['title' => 'Receive the prospectus', 'text' => 'The secretariat sends the sponsorship prospectus with the levels, benefits and amounts once they are confirmed.'],
                ['title' => 'Choose a package', 'text' => 'Agree the level and any tailored contribution with the organising committee.'],
                ['title' => 'Confirm in writing', 'text' => 'A sponsorship agreement and an invoice are issued for payment.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'sponsor', 'heading' => 'Request the sponsorship prospectus', 'intro' => 'Tell us about your organisation and the kind of support you have in mind.'],
        ],
    ],

    'join/sponsor/sponsor-benefits' => [
        'title' => 'Sponsor Benefits',
        'eyebrow' => 'Join as Sponsor',
        'lead' => 'Proposed benefits for organisations that support ICSoLT.',
        'blocks' => [
            ['type' => 'table', 'heading' => 'Benefits by level', 'head' => ['Benefit', 'Platinum', 'Gold', 'Silver', 'Exhibitor'], 'rows' => [
                ['Logo on website and programme book', 'Featured', 'Prominent', 'Listed', 'Listed'],
                ['Acknowledgement in opening and closing sessions', 'Yes', 'Yes', 'Yes', '—'],
                ['Exhibition space', 'Premium', 'Standard', 'Shared', 'Standard'],
                ['Complimentary registrations', 'To be agreed', 'To be agreed', 'To be agreed', 'To be agreed'],
                ['Sponsored session or award', 'Yes', 'Optional', '—', '—'],
                ['Digital promotion to subscribers', 'Yes', 'Yes', 'Yes', '—'],
            ], 'note' => 'Proposed benefits only. All benefits, amounts and audience estimates require confirmation; no sponsorship commitment is implied.'],
            ['type' => 'links', 'items' => [['label' => 'Request the sponsorship prospectus', 'href' => '/join/sponsor/sponsor-registration']]],
        ],
    ],

    'join/sponsor/payment-info' => [
        'title' => 'Payment Info',
        'eyebrow' => 'Join as Sponsor',
        'lead' => 'How sponsorship contributions are invoiced and paid.',
        'blocks' => [
            ['type' => 'notice', 'tone' => 'important', 'text' => 'This preview website cannot take payments. Sponsorship amounts and bank details are provided only in an official invoice from the secretariat.'],
            ['type' => 'steps', 'heading' => 'Payment process', 'items' => [
                ['title' => 'Sign the sponsorship agreement', 'text' => 'The level, amount and benefits are set out in a written agreement.'],
                ['title' => 'Receive an invoice', 'text' => 'The secretariat issues an invoice in the agreed currency with the payment deadline.'],
                ['title' => 'Pay by bank transfer', 'text' => 'Payment is made by international bank transfer to the account shown on the invoice.'],
                ['title' => 'Send proof of payment', 'text' => 'Email the transfer receipt and invoice number to the secretariat for confirmation and a receipt.'],
            ]],
            ['type' => 'links', 'items' => [['label' => 'Contact the secretariat', 'href' => '/contact']]],
        ],
    ],

    // ---------------------------------------------------------------- Partner
    'join/partner' => [
        'title' => 'Join as Partner',
        'eyebrow' => 'Join Conference',
        'lead' => 'Academic networks, media organisations and community groups can help connect ICSoLT with relevant audiences and local perspectives.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Types of partnership', 'cols' => 3, 'items' => [
                ['title' => 'Academic partners', 'text' => 'Share the call for papers with scholarly networks, co-organise sessions and encourage member participation.'],
                ['title' => 'Media partners', 'text' => 'Provide coverage, interviews and promotion before, during and after the conference.'],
                ['title' => 'Community partners', 'text' => 'Contribute locally grounded knowledge, cultural programmes and community perspectives.'],
            ]],
            ['type' => 'checklist', 'heading' => 'What partners receive', 'items' => [
                'Acknowledgement on the website and in conference materials.',
                'A named contact at the organising committee.',
                'Opportunities to propose sessions, speakers or joint activities.',
                'Activities tailored collaboratively, with clear acknowledgement and realistic commitments.',
            ]],
            ['type' => 'form', 'enquiry_type' => 'partner', 'heading' => 'Discuss a partnership', 'intro' => 'Tell us about your organisation and how you would like to collaborate.'],
        ],
    ],

    // ---------------------------------------------------------------- Committee
    'join/committee' => [
        'title' => 'Join as Committee',
        'eyebrow' => 'Join Conference',
        'lead' => 'Contribute to the governance, operations, and hospitality of ICSoLT 2027 as an Organising Committee member or Steering Contributor.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Committee divisions open for applications', 'cols' => 2, 'items' => [
                ['title' => 'Organising Committee (Operations & Hospitality)', 'tag' => 'Operations', 'text' => 'Support conference operations, venue readiness, delegate hospitality, registration desk, communications, and cultural excursions in Bali.'],
                ['title' => 'Advisory / Steering Contributor', 'tag' => 'Governance', 'text' => 'Contribute strategic direction, institutional outreach, co-host coordination, and academic governance guidance for ICSoLT 2027.'],
            ]],
            ['type' => 'checklist', 'heading' => 'Benefits for committee members', 'items' => [
                'Official certificate of appointment and appreciation as an ICSoLT 2027 Committee Member.',
                'Acknowledgement by name and affiliation on the Conference Committee page and programme book.',
                'Collaboration with international scholars and host/co-host institutions across Bali and online.',
            ]],
            ['type' => 'steps', 'heading' => 'How to join as committee', 'items' => [
                ['title' => 'Submit your application', 'text' => 'Complete the form below with your affiliation, preferred committee division (Organising Committee or Steering Contributor), and relevant background.'],
                ['title' => 'Super Admin review', 'text' => 'The organising secretariat reviews your profile for alignment with operational and steering needs.'],
                ['title' => 'Confirmed committee listing', 'text' => 'Approved committee members are recorded in the official roster and published on the Conference Committee page.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'committee', 'id' => 'committee-form', 'heading' => 'Apply to Join the Committee', 'intro' => 'Tell us about your organisational background and whether you would like to join the Organising Committee or Steering Contributor division.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Looking to review papers? Join as Reviewer', 'href' => '/join/reviewer'],
                ['label' => 'View Conference Committee', 'href' => '/conference/committee'],
                ['label' => 'Contact the secretariat', 'href' => '/contact'],
            ]],
        ],
    ],

    // ---------------------------------------------------------------- Reviewer
    'join/reviewer' => [
        'title' => 'Join as Reviewer',
        'eyebrow' => 'Join Conference',
        'lead' => 'Join the ICSoLT 2027 academic review panel as a Scientific Peer Reviewer or Session Chair / Moderator across our research tracks.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Reviewer & session roles open', 'cols' => 2, 'items' => [
                ['title' => 'Scientific Committee / Peer Reviewer', 'tag' => 'Peer Review', 'text' => 'Evaluate abstract and manuscript submissions through structured double-blind rubrics via the ICSoLT Reviewer Portal.'],
                ['title' => 'Session Chair / Moderator', 'tag' => 'Programme', 'text' => 'Facilitate parallel research sessions in Session 1 and Session 2, guide scholarly Q&A discussions, and review track submissions.'],
            ]],
            ['type' => 'checklist', 'heading' => 'Benefits for reviewers & session chairs', 'items' => [
                'Dedicated Reviewer Portal login account upon Super Admin approval to review assigned manuscripts.',
                'Official certificate of appointment as an ICSoLT 2027 Scientific Reviewer / Session Chair.',
                'Recognition by name, affiliation, and research track on the Conference Committee page and programme book.',
            ]],
            ['type' => 'steps', 'heading' => 'How to join as reviewer', 'items' => [
                ['title' => 'Submit your reviewer profile', 'text' => 'Choose Scientific Committee / Peer Reviewer or Session Chair / Moderator, select your primary research track, and describe your expertise.'],
                ['title' => 'Approval & portal activation', 'text' => 'Once approved by the Super Admin, your dedicated Reviewer Portal account is automatically activated.'],
                ['title' => 'Review assigned abstracts', 'text' => 'Sign in to the Reviewer Portal to score manuscripts and submit editorial recommendations.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'reviewer', 'id' => 'reviewer-form', 'heading' => 'Apply to Join as Reviewer', 'intro' => 'Select your reviewer role and primary research track to join the ICSoLT 2027 scientific review panel.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Looking for operations or steering? Join as Committee', 'href' => '/join/committee'],
                ['label' => 'View Conference Committee', 'href' => '/conference/committee'],
                ['label' => 'Call for Papers', 'href' => '/join/presenter/call-for-papers'],
            ]],
        ],
    ],

    // ---------------------------------------------------------------- Host & Co-Host
    'host-and-co-host' => [
        'title' => 'Host and Co-Host',
        'eyebrow' => 'Host and Co-Host',
        'lead' => 'Help shape ICSoLT by hosting the conference, or by joining as a co-host institution that contributes to the scientific programme.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Two ways to lead', 'cols' => 2, 'items' => [
                ['title' => 'Host institution', 'text' => 'The host provides the venue and local organisation for an edition of ICSoLT, working with the steering committee on programme, logistics and welcome of participants.', 'tag' => 'Hosting', 'read_more' => 'Host institutions anchor local logistics, plenary auditoriums, hospitality teams, and regional academic outreach in partnership with the ICSoLT Steering Committee.'],
                ['title' => 'Co-host institution', 'text' => 'Co-hosts collaborate with the organising committee by nominating scientific committee members, developing sessions and encouraging faculty and student participation.', 'tag' => 'Co-hosting', 'read_more' => 'Co-host universities and research centres gain formal branding recognition, dedicated thematic session slots, and priority institutional collaboration agreements.'],
            ]],
            ['type' => 'prose', 'heading' => 'Co-hosting & sponsorship pathways', 'paragraphs' => [
                'Universities, faculties, and research centres interested in co-hosting or sponsoring ICSoLT 2027 can combine academic leadership with institutional visibility.',
            ], 'read_more' => [
                'Depending on the written partnership agreement, co-host and sponsor partners may nominate scientific committee reviewers, lead a special panel in Session 1 or Session 2, and support delegate bursaries for early-career scholars.',
            ]],
            ['type' => 'checklist', 'heading' => 'Typical responsibilities', 'items' => [
                'Nominating members of the scientific and organising committees.',
                'Helping promote the call for papers within your institution and network.',
                'Developing or chairing a thematic session or panel.',
                'Supporting participants, including students and early-career researchers.',
                'Providing facilities or services agreed with the organising committee.',
            ]],
            ['type' => 'checklist', 'heading' => 'What hosts and co-hosts gain', 'items' => [
                'Institutional visibility before an international academic audience.',
                'A role in shaping the academic agenda of the conference.',
                'New research collaborations and visiting-scholar contacts.',
                'Recognition in conference materials and at the opening and closing sessions.',
            ]],
            ['type' => 'steps', 'heading' => 'How to get started', 'items' => [
                ['title' => 'Contact us', 'text' => 'Send an enquiry describing your institution and the role you have in mind.'],
                ['title' => 'Discuss', 'text' => 'The organising committee explains the options and expectations for the edition.'],
                ['title' => 'Agree', 'text' => 'Roles, responsibilities and recognition are agreed in writing.'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Join as co-host', 'href' => '/join/co-host/co-host-registration'],
                ['label' => 'Co-host benefits', 'href' => '/join/co-host/co-host-benefits'],
                ['label' => 'Sponsor registration', 'href' => '/join/sponsor/sponsor-registration'],
                ['label' => 'Contact the secretariat', 'href' => '/contact'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'host', 'heading' => 'Start a conversation', 'intro' => 'Describe your institution and whether you are interested in hosting or co-hosting.'],
        ],
    ],
];
