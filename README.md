# Flowbook

Flowbook is a line that is either income or an expense, with a source and a date.

![List of Income Expense Log records in Flowbook](docs/screenshots/list.svg)

![New Flow form in Flowbook](docs/screenshots/form.svg)

![Pocket view of Flowbook](docs/screenshots/pocket.svg)

Flowbook is the Income Expense Log for a person in Edinburgh. The only working list in the admin is **Flow**. Records live in `cash_flow_rows`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Flowbook when they need kind written down before the day moves on. Flowbook is a line that is either income or an expense, with a source and a date. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Flow, and add a row. Each row is one income expense log entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Flowbook screens, not a shared mock. The list shows saved rows. The form shows a new flow entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Kind, Label, Amount, Date.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Kind | `kind` | select | income, expense |
| Label | `label` | string | free value |
| Amount | `amount` | decimal | free value |
| Date | `on_date` | date | free value |
| Source | `source` | string | free value |

- **Kind** (`kind`) is the select a person fills when they are working in Flowbook. On the Flow screen it is not optional decoration. Example: income.
- **Label** (`label`) is the string a person fills when they are working in Flowbook. On the Flow screen it is not optional decoration. Example: Label 1.
- **Amount** (`amount`) is the decimal a person fills when they are working in Flowbook. On the Flow screen it is not optional decoration. Example: 18.50.
- **Date** (`on_date`) is the date a person fills when they are working in Flowbook. On the Flow screen it is not optional decoration. Example: 2026-12-02.
- **Source** (`source`) is the string a person fills when they are working in Flowbook. On the Flow screen it is not optional decoration. Example: Source 1.

## A worked week

| Kind | Label | Amount | Date | Source |
| --- | --- | --- | --- | --- |
| income | Label 1 | 18.50 | 2026-12-02 | Source 1 |
| expense | Label 2 | 36.50 | 2026-12-03 | Source 2 |
| income | Label 3 | 54.50 | 2026-12-04 | Source 3 |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many flow rows exist.
3. Open **Flow**.
4. Create a row. Start with **Kind**.
5. Fill Label, Amount, Date, Source.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Flowbook does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on income expense log.

## Road ahead

- Export the `cash_flow_rows` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Label** falls due.
- Let two people share one Flowbook login without overwriting each other's last edit.
- Add a quiet weekly email that lists open flow rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

