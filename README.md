# Integrations

Integrations lists a connected service, the status, and the last sync.

![List of Integration Hub records in Integrations](docs/screenshots/list.svg)

![New Integrations form in Integrations](docs/screenshots/form.svg)

![Pocket view of Integrations](docs/screenshots/pocket.svg)

Integrations is the Integration Hub for a person in Lisbon. The only working list in the admin is **Integrations**. Records live in `integrations`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Integrations when they need service written down before the day moves on. Integrations lists a connected service, the status, and the last sync. The city on the home page is Lisbon because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Integrations, and add a row. Each row is one integration hub entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Integrations screens, not a shared mock. The list shows saved rows. The form shows a new integrations entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Service, Status, Last sync, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Service | `service` | string | free value |
| Status | `status` | select | connected, broken, paused |
| Last sync | `last_sync` | datetime | free value |
| Note | `note` | text | free value |

- **Service** (`service`) is the string a person fills when they are working in Integrations. On the Integrations screen it is not optional decoration. Example: Service 1.
- **Status** (`status`) is the select a person fills when they are working in Integrations. On the Integrations screen it is not optional decoration. Example: connected.
- **Last sync** (`last_sync`) is the datetime a person fills when they are working in Integrations. On the Integrations screen it is not optional decoration. Example: 2026-12-02 07:30.
- **Note** (`note`) is the text a person fills when they are working in Integrations. On the Integrations screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Service | Status | Last sync | Note |
| --- | --- | --- | --- |
| Service 1 | connected | 2026-12-02 07:30 | Notes for note on record 1. |
| Service 2 | broken | 2026-12-03 08:30 | Notes for note on record 2. |
| Service 3 | paused | 2026-12-04 09:30 | Notes for note on record 3. |

Read the first row as a real entry a person in Lisbon would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many integrations rows exist.
3. Open **Integrations**.
4. Create a row. Start with **Service**.
5. Fill Status, Last sync, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Integrations does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on integration hub.

## Road ahead

- Export the `integrations` table when a person asks for their own copy.
- Remind Lisbon users the day before a dated **Status** falls due.
- Let two people share one Integrations login without overwriting each other's last edit.
- Add a quiet weekly email that lists open integrations rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

