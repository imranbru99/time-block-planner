# Blockday

Blockday paints a block on a date with a start, an end, and the one job inside it.

![List of Time Block Planner records in Blockday](docs/screenshots/list.svg)

![New Blocks form in Blockday](docs/screenshots/form.svg)

![Pocket view of Blockday](docs/screenshots/pocket.svg)

Blockday is the Time Block Planner for a person in Osaka. The only working list in the admin is **Blocks**. Records live in `time_blocks`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Blockday when they need date written down before the day moves on. Blockday paints a block on a date with a start, an end, and the one job inside it. The city on the home page is Osaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Blocks, and add a row. Each row is one time block planner entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Blockday screens, not a shared mock. The list shows saved rows. The form shows a new blocks entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Start, End, Job.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Start | `start_hm` | string | free value |
| End | `end_hm` | string | free value |
| Job | `job` | string | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Blockday. On the Blocks screen it is not optional decoration. Example: 2026-12-02.
- **Start** (`start_hm`) is the string a person fills when they are working in Blockday. On the Blocks screen it is not optional decoration. Example: Start 1.
- **End** (`end_hm`) is the string a person fills when they are working in Blockday. On the Blocks screen it is not optional decoration. Example: End 1.
- **Job** (`job`) is the string a person fills when they are working in Blockday. On the Blocks screen it is not optional decoration. Example: Job 1.

## Sample entries

| Date | Start | End | Job |
| --- | --- | --- | --- |
| 2026-12-02 | Start 1 | End 1 | Job 1 |
| 2026-12-03 | Start 2 | End 2 | Job 2 |
| 2026-12-04 | Start 3 | End 3 | Job 3 |

Read the first row as a real entry a person in Osaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many blocks rows exist.
3. Open **Blocks**.
4. Create a row. Start with **Date**.
5. Fill Start, End, Job.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Blockday does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on time block planner.

## Later

- Export the `time_blocks` table when a person asks for their own copy.
- Remind Osaka users the day before a dated **Start** falls due.
- Let two people share one Blockday login without overwriting each other's last edit.
- Add a quiet weekly email that lists open blocks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

