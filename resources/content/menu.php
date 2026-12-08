<?php

/*
 | Main navigation tree.
 | - 'path' => URL path of a content page (see resources/content/pages-*.php); '/' is the home page.
 | - 'children' => dropdown items (can be nested to any depth).
 */
return [
    ['label' => 'Home', 'path' => '/'],

    ['label' => 'Conference Info', 'children' => [
        ['label' => 'About Bali', 'path' => 'conference/about-bali'],
        ['label' => 'Conference Committee', 'path' => 'conference/committee'],
        ['label' => 'Speakers', 'path' => 'conference/speakers'],
        ['label' => 'Dates of Importance', 'path' => 'conference/dates-of-importance'],
        ['label' => 'Venue', 'path' => 'conference/venue'],
        ['label' => 'Visa Information', 'path' => 'conference/visa-information'],
        ['label' => 'Program', 'children' => [
            ['label' => 'Tentative Program', 'path' => 'conference/tentative-program'],
            ['label' => 'Additional Program', 'path' => 'additional-program'],
        ]],
        ['label' => 'Payment Info', 'path' => 'conference/payment-info'],
        ['label' => 'Expanded Opportunities', 'path' => 'conference/expanded-opportunities'],
        ['label' => 'Code of Conduct', 'path' => 'conference/code-of-conduct'],
        ['label' => 'Terms & Conditions', 'path' => 'conference/terms-and-conditions'],
        ['label' => 'News & Gallery', 'path' => 'news'],
        ['label' => 'History', 'children' => [
            ['label' => 'ICSoLT 2025', 'path' => 'history/icsolt-2025'],
            ['label' => 'ICSoLT 2026', 'path' => 'history/icsolt-2026'],
            ['label' => 'ICSoLT 2027', 'path' => 'history/icsolt-2027'],
        ]],
    ]],

    ['label' => 'Join Conference', 'children' => [
        ['label' => 'Join as Presenter', 'children' => [
            ['label' => 'Call for Papers', 'path' => 'join/presenter/call-for-papers'],
            ['label' => 'Presenter Fee', 'path' => 'join/presenter/presenter-fee'],
            ['label' => 'Presenter Benefits', 'path' => 'join/presenter/presenter-benefits'],
            ['label' => 'Modes of Presentation', 'path' => 'join/presenter/modes-of-presentation'],
            ['label' => 'Presentation Guidelines', 'path' => 'join/presenter/presentation-guidelines'],
            ['label' => 'Presentation Awards', 'path' => 'join/presenter/presentation-awards'],
            ['label' => 'Publication Support', 'path' => 'join/presenter/publication-support'],
        ]],
        ['label' => 'Join as Attendee', 'children' => [
            ['label' => 'Attendee Fee', 'path' => 'join/attendee/attendee-fee'],
            ['label' => 'Attendee Registration', 'path' => 'join/attendee/attendee-registration'],
            ['label' => 'Attendee Benefits', 'path' => 'join/attendee/attendee-benefits'],
            ['label' => 'Payment Info', 'path' => 'join/attendee/payment-info'],
        ]],
        ['label' => 'Join as Sponsor', 'children' => [
            ['label' => 'Sponsor Registration', 'path' => 'join/sponsor/sponsor-registration'],
            ['label' => 'Sponsor Benefits', 'path' => 'join/sponsor/sponsor-benefits'],
            ['label' => 'Payment Info', 'path' => 'join/sponsor/payment-info'],
        ]],
        ['label' => 'Join as Partner', 'children' => [
            ['label' => 'Host', 'path' => 'join/partner/host'],
            ['label' => 'Co-Host', 'path' => 'join/partner/co-host'],
            ['label' => 'Academic Partner', 'path' => 'join/partner/academic-partner'],
        ]],
        ['label' => 'Join as Committee', 'path' => 'join/committee'],
        ['label' => 'Join as Reviewer', 'path' => 'join/reviewer'],
    ]],

    ['label' => 'Host and Co-Host', 'path' => 'host-and-co-host'],
    ['label' => 'Journals', 'path' => 'journal'],
    ['label' => 'Proceeding', 'path' => 'proceedings'],
    ['label' => 'Contact', 'path' => 'contact'],
];
