<?php

/*
 | Join as Attendee / Co-Host / Sponsor / Partner pages, plus Host and Co-Host.
 */
$feeNote = 'Illustrative planning rates in US dollars. They are not confirmed prices, an invitation to pay or a booking facility.';

$paymentBlocks = [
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
            ['type' => 'notice', 'text' => 'Benefits are included with the confirmed registration package.'],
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
                'Roles, responsibilities, any financial or in-kind contribution and the recognition offered to a co-host are agreed in writing before confirmation.',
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
        'lead' => 'Benefits for universities, research centres and professional institutions that co-host ICSoLT.',
        'blocks' => [
            ['type' => 'cards', 'cols' => 2, 'items' => [
                ['title' => 'Scientific influence', 'text' => 'Nominate members for the scientific committee and help shape the academic programme and session themes.'],
                ['title' => 'Institutional visibility', 'text' => 'Logo and acknowledgement on the website, programme book and conference materials as a co-host institution.'],
                ['title' => 'Faculty and student participation', 'text' => 'A route for staff and students to take part, present and network with an international audience.'],
                ['title' => 'Dedicated session', 'text' => 'The opportunity to propose and chair a thematic session or panel linked to your research strengths.'],
                ['title' => 'Research collaboration', 'text' => 'Connections with researchers and institutions across the three conference fields.'],
                ['title' => 'Recognition', 'text' => 'A certificate of appreciation recognising the institution’s contribution as co-host.'],
            ]],
            ['type' => 'notice', 'text' => 'Benefits are confirmed in the written co-hosting agreement.'],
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
            ['type' => 'cards', 'heading' => 'Sponsorship levels', 'cols' => 4, 'items' => [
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
        'lead' => 'Benefits for organisations that support ICSoLT.',
        'blocks' => [
            ['type' => 'table', 'heading' => 'Benefits by level', 'head' => ['Benefit', 'Platinum', 'Gold', 'Silver', 'Exhibitor'], 'rows' => [
                ['Logo on website and programme book', 'Featured', 'Prominent', 'Listed', 'Listed'],
                ['Acknowledgement in opening and closing sessions', 'Yes', 'Yes', 'Yes', '—'],
                ['Exhibition space', 'Premium', 'Standard', 'Shared', 'Standard'],
                ['Complimentary registrations', 'To be agreed', 'To be agreed', 'To be agreed', 'To be agreed'],
                ['Sponsored session or award', 'Yes', 'Optional', '—', '—'],
                ['Digital promotion to subscribers', 'Yes', 'Yes', 'Yes', '—'],
            ]],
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

    // ---------------------------------------------------------------- Partner (Host, Co-Host & Academic Partner)
    'join/partner/host' => [
        'title' => 'Host',
        'eyebrow' => 'Join as Partner',
        'lead' => 'Lead local conference coordination, hospitality stewardship, and international academic outreach as an official ICSoLT Host institution.',
        'blocks' => [
            ['type' => 'partners', 'heading' => 'Conference Host', 'intro' => 'Host institution anchoring ICSoLT 2027 in Bali and connecting delegates across the globe.', 'groups' => [
                [
                    'kicker' => 'Host Institution',
                    'title' => 'Conference Host',
                    'description' => 'Anchors local conference coordination, hospitality operations, and academic stewardship in Bali.',
                    'items' => [
                        ['name' => 'ICSoLT Indonesia Secretariat', 'role' => 'Official Conference Host', 'location' => 'Bali, Indonesia', 'logo' => 'images/icsolt-emblem.png', 'summary' => 'Leads overall event governance, Nusa Dua venue coordination, and international delegate relations.'],
                    ],
                ],
            ]],
            ['type' => 'cards', 'heading' => 'Host responsibilities & benefits', 'cols' => 2, 'items' => [
                ['title' => 'Venue & local stewardship', 'text' => 'Coordinate conference halls, local hospitality, cultural programming, and welcoming support for international delegates in Bali.'],
                ['title' => 'Academic leadership', 'text' => 'Work directly with the Steering Committee and Conference Chair on keynote curation and strategic conference direction.'],
                ['title' => 'Global institutional recognition', 'text' => 'Primary institutional logo placement across the ICSoLT website, proceedings cover, backdrop, and official publications.'],
                ['title' => 'Long-term academic network', 'text' => 'Establish lasting international collaborations with partner universities, journals, and research centres across the globe.'],
            ]],
            ['type' => 'steps', 'heading' => 'How host collaboration works', 'items' => [
                ['title' => 'Submit your host registration', 'text' => 'Complete the partner form below with Host selected and upload your institutional logo or photo.'],
                ['title' => 'Review by admin', 'text' => 'Our admin and Steering Committee review your institutional profile and arrange a planning discussion.'],
                ['title' => 'Confirm & publish', 'text' => 'Upon formal agreement, your institution name and logo are published on the Host and Co-Host page.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'host', 'default_partner_role' => 'Host', 'heading' => 'Registration for Partner', 'intro' => 'Register your institution as Host, Co-Host, or Academic Partner and upload your institutional logo or photo.'],
        ],
    ],

    'join/partner/co-host' => [
        'title' => 'Co-Host',
        'eyebrow' => 'Join as Partner',
        'lead' => 'Collaborate with ICSoLT as a Co-Host university or research institution to co-shape the scientific programme, nominate committee members, and engage faculty and students.',
        'blocks' => [
            ['type' => 'partners', 'heading' => 'Conference Co-Host Institutions', 'intro' => 'Universities and faculties partnering with ICSoLT to advance interdisciplinary scholarship.', 'groups' => [
                [
                    'kicker' => 'Co-Host Institutions',
                    'title' => 'Conference Co-Host',
                    'description' => 'Universities and faculties contributing to scientific programme development, thematic sessions, and delegate participation.',
                    'items' => [
                        ['name' => 'Co-Host Universities & Faculties', 'role' => 'Institutional Co-Host Partner', 'location' => 'Indonesia & International', 'logo' => 'images/partners/cohost-institution.svg', 'summary' => 'Co-organises thematic panels, nominates scientific committee members, and supports faculty and student participation.'],
                    ],
                ],
            ]],
            ['type' => 'cards', 'heading' => 'Co-Host benefits', 'cols' => 2, 'items' => [
                ['title' => 'Scientific influence', 'text' => 'Nominate members for the scientific committee and help shape the academic programme and session themes.'],
                ['title' => 'Institutional visibility', 'text' => 'Logo and acknowledgement on the website, programme book and conference materials as a co-host institution.'],
                ['title' => 'Faculty and student participation', 'text' => 'A structured route for staff and students to present, attend, and network with an international audience.'],
                ['title' => 'Dedicated thematic session', 'text' => 'Propose and chair a thematic session or panel aligned with your institution’s research strengths.'],
                ['title' => 'Research collaboration', 'text' => 'Build cross-border connections with researchers and institutions across the four conference tracks.'],
                ['title' => 'Official recognition', 'text' => 'Certificate of appreciation recognising your institution’s contribution as an ICSoLT Co-Host.'],
            ]],
            ['type' => 'prose', 'heading' => 'Fees and institutional contributions', 'paragraphs' => [
                'Roles, responsibilities, any financial or in-kind contribution, and institutional recognition for a Co-Host are agreed in writing with our team prior to confirmation.',
                'Delegates from a Co-Host institution register under the presenter or attendee categories below, with any delegate allocation noted in the written agreement.',
            ]],
            ['type' => 'table', 'heading' => 'Delegate rates for co-host institutions', 'head' => ['Category', 'Early rate until 15 June 2027', 'Standard rate'], 'rows' => [
                ['In-person presenter', 'US$ 320', 'US$ 390'],
                ['In-person attendee', 'US$ 190', 'US$ 240'],
                ['Virtual presenter', 'US$ 160', 'US$ 200'],
                ['Virtual attendee', 'US$ 95', 'US$ 120'],
            ]],
            ['type' => 'steps', 'heading' => 'How co-hosting is arranged', 'items' => [
                ['title' => 'Submit your co-host registration', 'text' => 'Use the form below to describe your institution, choose Co-Host, and upload your institutional logo or photo.'],
                ['title' => 'Review by admin', 'text' => 'Our admin and organising team contact you to align roles such as scientific committee nominations or thematic sessions.'],
                ['title' => 'Agree terms & confirm', 'text' => 'Responsibilities, recognition, and any contribution are documented in a clear written agreement.'],
                ['title' => 'Publish partnership', 'text' => 'Your institution name and logo are featured across the ICSoLT website and conference materials.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'co-host', 'default_partner_role' => 'Co-Host', 'heading' => 'Registration for Partner', 'intro' => 'Register your institution as a Co-Host, Host, or Academic Partner and upload your institutional logo or photo.'],
            ['type' => 'links', 'items' => [
                ['label' => 'View Host and Co-Host overview', 'href' => '/host-and-co-host'],
                ['label' => 'Payment information', 'href' => '/conference/payment-info'],
            ]],
        ],
    ],

    'join/partner/academic-partner' => [
        'title' => 'Academic Partner',
        'eyebrow' => 'Join as Partner',
        'lead' => 'Connect your research centre, scholarly association, university department, or publication community with ICSoLT 2027.',
        'blocks' => [
            ['type' => 'partners', 'heading' => 'Academic & Research Partners', 'intro' => 'Scholarly networks, departments, and journal communities expanding interdisciplinary outreach across the globe.', 'groups' => [
                [
                    'kicker' => 'Academic Partners',
                    'title' => 'Academic & Research Partners',
                    'description' => 'Research centres, scholarly networks, and journal communities expanding interdisciplinary outreach.',
                    'items' => [
                        ['name' => 'International Academic Partner Network', 'role' => 'Academic Partner', 'location' => 'Across the Globe', 'logo' => 'images/partners/academic-partner.svg', 'summary' => 'Promotes the call for papers, supports publication clinics, and connects scholars across the four tracks.'],
                    ],
                ],
            ]],
            ['type' => 'cards', 'heading' => 'Academic Partner collaboration areas', 'cols' => 2, 'items' => [
                ['title' => 'Call for Papers outreach', 'text' => 'Share the ICSoLT Call for Papers with faculty members, postgraduate cohorts, and affiliated scholarly networks.'],
                ['title' => 'Publication & journal synergy', 'text' => 'Collaborate on special issues, peer-reviewed proceedings clinics, and research writing workshops.'],
                ['title' => 'Reviewer & speaker nominations', 'text' => 'Recommend qualified peer reviewers, session chairs, and thematic panel contributors across the four tracks.'],
                ['title' => 'Institutional logo recognition', 'text' => 'Feature your institutional logo on the ICSoLT website, digital abstract book, and official programme.'],
            ]],
            ['type' => 'steps', 'heading' => 'How to become an academic partner', 'items' => [
                ['title' => 'Submit your partner registration', 'text' => 'Select Academic Partner in the form below and upload your institution logo or photo.'],
                ['title' => 'Review by admin', 'text' => 'Our admin reviews your submission and aligns outreach, reviewer nominations, or publication activities.'],
                ['title' => 'Publish partner listing', 'text' => 'Once confirmed, your institution name and logo appear on our Partner and Host & Co-Host pages.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'partner', 'default_partner_role' => 'Academic Partner', 'heading' => 'Registration for Partner', 'intro' => 'Register your institution as an Academic Partner, Co-Host, or Host and upload your institutional logo or photo.'],
        ],
    ],

    'join/partner' => [
        'title' => 'Registration for Partner',
        'eyebrow' => 'Join Conference',
        'lead' => 'Collaborate with ICSoLT as a Host, Co-Host, or Academic Partner institution connecting scholars and communities across the globe.',
        'blocks' => [
            ['type' => 'partners', 'heading' => 'Host, Co-Host & Academic Partners', 'intro' => 'Institutions collaborating to deliver ICSoLT 2027 in Bali and online.', 'groups' => [
                [
                    'kicker' => 'Host Institution',
                    'title' => 'Conference Host',
                    'description' => 'Anchors local conference coordination, hospitality operations, and academic stewardship in Bali.',
                    'items' => [
                        ['name' => 'ICSoLT Indonesia Secretariat', 'role' => 'Official Conference Host', 'location' => 'Bali, Indonesia', 'logo' => 'images/icsolt-emblem.png', 'summary' => 'Leads overall event governance, Nusa Dua venue coordination, and international delegate relations.'],
                    ],
                ],
                [
                    'kicker' => 'Co-Host Institutions',
                    'title' => 'Conference Co-Host',
                    'description' => 'Universities and faculties contributing to scientific programme development, thematic sessions, and delegate participation.',
                    'items' => [
                        ['name' => 'Co-Host Universities & Faculties', 'role' => 'Institutional Co-Host Partner', 'location' => 'Indonesia & International', 'logo' => 'images/partners/cohost-institution.svg', 'summary' => 'Co-organises thematic panels, nominates scientific committee members, and supports faculty and student participation.'],
                    ],
                ],
                [
                    'kicker' => 'Academic Partners',
                    'title' => 'Academic & Research Partners',
                    'description' => 'Research centres, scholarly networks, and journal communities expanding interdisciplinary outreach.',
                    'items' => [
                        ['name' => 'International Academic Partner Network', 'role' => 'Academic Partner', 'location' => 'Across the Globe', 'logo' => 'images/partners/academic-partner.svg', 'summary' => 'Promotes the call for papers, supports publication clinics, and connects scholars across the four tracks.'],
                    ],
                ],
            ]],
            ['type' => 'cards', 'heading' => 'Partnership & Co-Host benefits', 'cols' => 2, 'items' => [
                ['title' => 'Host leadership', 'text' => 'Anchor local organisation, plenary halls, and regional academic outreach together with the Steering Committee.'],
                ['title' => 'Co-Host scientific influence', 'text' => 'Nominate scientific committee members, chair a dedicated thematic session, and feature your institutional logo across conference materials.'],
                ['title' => 'Academic Partner outreach', 'text' => 'Connect scholarly networks, research centres, and postgraduate communities with ICSoLT publication routes.'],
                ['title' => 'Formal recognition', 'text' => 'Institutional logo display on the ICSoLT website, programme book, and official certificate of appreciation.'],
            ]],
            ['type' => 'steps', 'heading' => 'How institutional partnership works', 'items' => [
                ['title' => 'Submit your partnership form', 'text' => 'Select Host, Co-Host, or Academic Partner below, upload your institution logo, and describe your collaboration interest.'],
                ['title' => 'Review by admin', 'text' => 'Our admin and organising team review your submission and coordinate partnership roles with your institution.'],
                ['title' => 'Confirm & publish', 'text' => 'Once agreed, your institution name and logo are published on the ICSoLT Host & Co-Host and Partner pages.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'partner', 'heading' => 'Registration for Partner', 'intro' => 'Select Host, Co-Host, or Academic Partner and upload your institutional logo or photo.'],
        ],
    ],

    // ---------------------------------------------------------------- Committee
    'join/committee' => [
        'title' => 'Registration for Committee',
        'eyebrow' => 'Join Conference',
        'lead' => 'Contribute to the leadership, operations, and scientific stewardship of ICSoLT 2027 as a Committee member.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Committee roles open for registration', 'cols' => 3, 'items' => [
                ['title' => 'Steering Committee', 'tag' => 'Governance', 'text' => 'Conference Chair, Co-Chair, Advisory, and Steering leaders guiding academic vision and international partnerships.'],
                ['title' => 'Organising Committee', 'tag' => 'Operations', 'text' => 'Support conference logistics, venue readiness, delegate hospitality, registration desk, and Bali cultural programmes.'],
                ['title' => 'Scientific Committee', 'tag' => 'Academic Standards', 'text' => 'Advise on track scope, academic standards, keynote curation, and interdisciplinary publication routes.'],
            ]],
            ['type' => 'steps', 'heading' => 'How to join as committee', 'items' => [
                ['title' => 'Submit your committee profile', 'text' => 'Complete the registration form below with your academic title, name, role, profile summary, and profile link such as ORCID.'],
                ['title' => 'Review by admin', 'text' => 'Our admin reviews your committee profile for alignment with ICSoLT operational and governance roles.'],
                ['title' => 'Public committee listing', 'text' => 'Approved committee members are recorded in the official roster and published on the Conference Committee page.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'committee', 'id' => 'committee-form', 'heading' => 'Registration for Committee', 'intro' => 'Complete your profile details below to apply as an ICSoLT Committee member.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Looking to review papers? Join as Reviewer', 'href' => '/join/reviewer'],
                ['label' => 'View Conference Committee', 'href' => '/conference/committee'],
                ['label' => 'Contact the secretariat', 'href' => '/contact'],
            ]],
        ],
    ],

    // ---------------------------------------------------------------- Reviewer
    'join/reviewer' => [
        'title' => 'Registration for Reviewer',
        'eyebrow' => 'Join Conference',
        'lead' => 'Join the ICSoLT 2027 review panel as a Reviewer or Session Chair across our four research tracks.',
        'blocks' => [
            ['type' => 'cards', 'heading' => 'Reviewer roles open', 'cols' => 2, 'items' => [
                ['title' => 'Reviewer', 'tag' => 'Peer Review', 'text' => 'Evaluate abstract and manuscript submissions through structured double-blind rubrics inside the ICSoLT Reviewer Portal.'],
                ['title' => 'Session Chair', 'tag' => 'Programme', 'text' => 'Chair parallel research sessions, guide scholarly Q&A discussions, and review track submissions.'],
            ]],
            ['type' => 'steps', 'heading' => 'How to join as reviewer', 'items' => [
                ['title' => 'Submit your reviewer profile', 'text' => 'Choose Reviewer or Session Chair, select your primary research track, and share your academic profile.'],
                ['title' => 'Approval by admin', 'text' => 'Once approved by admin, your dedicated Reviewer Portal login account is activated automatically.'],
                ['title' => 'Review assigned abstracts', 'text' => 'Sign in to the Reviewer Portal to score manuscripts and submit editorial recommendations.'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'reviewer', 'id' => 'reviewer-form', 'heading' => 'Registration for Reviewer', 'intro' => 'Select Reviewer or Session Chair and choose your primary research track below.'],
            ['type' => 'links', 'items' => [
                ['label' => 'Looking for committee roles? Join as Committee', 'href' => '/join/committee'],
                ['label' => 'View Conference Committee', 'href' => '/conference/committee'],
                ['label' => 'Call for Papers', 'href' => '/join/presenter/call-for-papers'],
            ]],
        ],
    ],

    // ---------------------------------------------------------------- Host & Co-Host
    'host-and-co-host' => [
        'title' => 'Host and Co-Host',
        'eyebrow' => 'Host and Co-Host',
        'lead' => 'Meet the institutions collaborating as Host, Co-Host, and Academic Partners for ICSoLT 2027, or register your institution to partner with us.',
        'blocks' => [
            ['type' => 'partners', 'heading' => 'Host, Co-Host & Academic Partners', 'intro' => 'Institutions working together to host and support ICSoLT 2027.', 'groups' => [
                [
                    'kicker' => 'Host Institution',
                    'title' => 'Conference Host',
                    'description' => 'Anchors local conference coordination, hospitality operations, and academic stewardship in Bali.',
                    'items' => [
                        ['name' => 'ICSoLT Indonesia Secretariat', 'role' => 'Official Conference Host', 'location' => 'Bali, Indonesia', 'logo' => 'images/icsolt-emblem.png', 'summary' => 'Leads overall event governance, Nusa Dua venue coordination, and international delegate relations.'],
                    ],
                ],
                [
                    'kicker' => 'Co-Host Institutions',
                    'title' => 'Conference Co-Host',
                    'description' => 'Universities and faculties contributing to scientific programme development, thematic sessions, and delegate participation.',
                    'items' => [
                        ['name' => 'Co-Host Universities & Faculties', 'role' => 'Institutional Co-Host Partner', 'location' => 'Indonesia & International', 'logo' => 'images/partners/cohost-institution.svg', 'summary' => 'Co-organises thematic panels, nominates scientific committee members, and supports faculty and student participation.'],
                    ],
                ],
                [
                    'kicker' => 'Academic Partners',
                    'title' => 'Academic & Research Partners',
                    'description' => 'Research centres, scholarly networks, and journal communities expanding interdisciplinary outreach.',
                    'items' => [
                        ['name' => 'International Academic Partner Network', 'role' => 'Academic Partner', 'location' => 'Across the Globe', 'logo' => 'images/partners/academic-partner.svg', 'summary' => 'Promotes the call for papers, supports publication clinics, and connects scholars across the four tracks.'],
                    ],
                ],
            ]],
            ['type' => 'cards', 'heading' => 'Two ways to lead', 'cols' => 2, 'items' => [
                ['title' => 'Host institution', 'text' => 'The host provides the venue and local organisation for an edition of ICSoLT, working with the steering committee on programme, logistics and welcome of participants.', 'tag' => 'Hosting'],
                ['title' => 'Co-host & Academic Partner', 'text' => 'Co-hosts and academic partners collaborate by nominating scientific committee members, developing sessions, and encouraging faculty and student participation.', 'tag' => 'Co-hosting'],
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
                ['title' => 'Submit your partnership form', 'text' => 'Select Host, Co-Host, or Academic Partner below and upload your institutional logo or photo.'],
                ['title' => 'Review by admin', 'text' => 'Our admin and organising committee discuss roles and expectations with your institution.'],
                ['title' => 'Confirm & publish', 'text' => 'Roles, responsibilities, and logo recognition are confirmed and published by our team.'],
            ]],
            ['type' => 'links', 'items' => [
                ['label' => 'Registration for Partner', 'href' => '/join/partner'],
                ['label' => 'Sponsor registration', 'href' => '/join/sponsor/sponsor-registration'],
                ['label' => 'Contact the secretariat', 'href' => '/contact'],
            ]],
            ['type' => 'form', 'enquiry_type' => 'host', 'heading' => 'Registration for Host, Co-Host & Academic Partner', 'intro' => 'Select Host, Co-Host, or Academic Partner, upload your institution logo or photo, and tell our team how you would like to collaborate.'],
        ],
    ],
];
