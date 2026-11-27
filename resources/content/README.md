# Editing ICSoLT content

- `menu.php` – the navigation tree (labels, URL paths, dropdown nesting).
- `pages-conference.php` – Conference Info pages and History (ICSoLT 2025 / 2026 / 2027).
- `pages-presenter.php` – Join as Presenter pages.
- `pages-participation.php` – Attendee, Co-Host, Sponsor, Partner and Host and Co-Host pages.
- `pages-misc.php` – News, Additional Program and Contact.

Each page is an array with `title`, `eyebrow`, `lead`, optional `cta`, and `blocks`.
Block types: `prose`, `checklist`, `cards`, `table`, `steps`, `timeline`, `people`, `facts`, `notice`, `faq`, `links`, `news`, `form`.
To add a page: add it to a `pages-*.php` file, then add its path to `menu.php`. Routes are created automatically.

Items that still need confirmed facts are written as "To be announced" / "To be confirmed" (committee, speakers,
bank details, History 2025–2026, secretariat email). Replace them when the organising committee confirms them.
