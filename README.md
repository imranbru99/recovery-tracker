# Recoverlog

Recoverlog marks soreness, sleep, and whether you should train or rest.

![List of Recovery Tracker records in Recoverlog](docs/screenshots/list.svg)

![New Recovery form in Recoverlog](docs/screenshots/form.svg)

![Pocket view of Recoverlog](docs/screenshots/pocket.svg)

Recoverlog is the Recovery Tracker for a person in Montreal. The only working list in the admin is **Recovery**. Records live in `recovery_days`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Recoverlog when they need date written down before the day moves on. Recoverlog marks soreness, sleep, and whether you should train or rest. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Recovery, and add a row. Each row is one recovery tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Recoverlog screens, not a shared mock. The list shows saved rows. The form shows a new recovery entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Soreness, Slept, Train today.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Soreness | `soreness` | select | low, mid, high |
| Slept | `slept` | bool | free value |
| Train today | `train` | bool | free value |
| Note | `note` | text | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Recoverlog. On the Recovery screen it is not optional decoration. Example: 2026-12-02.
- **Soreness** (`soreness`) is the select a person fills when they are working in Recoverlog. On the Recovery screen it is not optional decoration. Example: low.
- **Slept** (`slept`) is the bool a person fills when they are working in Recoverlog. On the Recovery screen it is not optional decoration. Example: yes.
- **Train today** (`train`) is the bool a person fills when they are working in Recoverlog. On the Recovery screen it is not optional decoration. Example: yes.
- **Note** (`note`) is the text a person fills when they are working in Recoverlog. On the Recovery screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Date | Soreness | Slept | Train today | Note |
| --- | --- | --- | --- | --- |
| 2026-12-02 | low | yes | yes | Notes for note on record 1. |
| 2026-12-03 | mid | no | no | Notes for note on record 2. |
| 2026-12-04 | high | yes | yes | Notes for note on record 3. |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many recovery rows exist.
3. Open **Recovery**.
4. Create a row. Start with **Date**.
5. Fill Soreness, Slept, Train today, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Recoverlog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on recovery tracker.

## Road ahead

- Export the `recovery_days` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **Soreness** falls due.
- Let two people share one Recoverlog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open recovery rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

