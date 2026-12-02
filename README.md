# Rulelife

Rulelife names one rule of life, the day you kept it, and the slip you want to name plainly rather than hide.

![List in Rulelife](docs/screenshots/list.svg)

![Form in Rulelife](docs/screenshots/form.svg)

![Pocket view of Rulelife](docs/screenshots/pocket.svg)

Rulelife is a Christianity desk for **Christian Habit Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Rule** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Rulelife, that week is not a banner. You open **Rule** and write **Rule** while the date is still true. Rulelife names one rule of life, the day you kept it, and the slip you want to name plainly rather than hide.

## Visuals

The three pictures are this product. The list shows saved rule rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Rule | `rule_name` | string | written by the steward |
| Day | `checked_on` | date | written by the steward |
| Kept | `kept` | bool | written by the steward |
| Slip | `slip` | string | written by the steward |
| Streak | `streak` | int | written by the steward |
| Sphere | `sphere` | select | prayer, scripture, fasting, alms, speech |
| Examen | `examen` | text | written by the steward |

**Rule.** On the Rule form this is the string a steward fills for Rulelife. A saved example from the seeder looks like: Rule 1.

**Day.** On the Rule form this is the date a steward fills for Rulelife. A saved example from the seeder looks like: 2026-12-02.

**Kept.** On the Rule form this is the bool a steward fills for Rulelife. A saved example from the seeder looks like: yes.

**Slip.** On the Rule form this is the string a steward fills for Rulelife. A saved example from the seeder looks like: Slip 1.

**Streak.** On the Rule form this is the int a steward fills for Rulelife. A saved example from the seeder looks like: 3.

**Sphere.** On the Rule form this is the select a steward fills for Rulelife. A saved example from the seeder looks like: prayer.

**Examen.** On the Rule form this is the text a steward fills for Rulelife. A saved example from the seeder looks like: Notes for examen on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Rule | Day | Kept | Slip | Streak | Sphere | Examen |
| --- | --- | --- | --- | --- | --- | --- |
| Rule 1 | 2026-12-02 | yes | Slip 1 | 3 | prayer | Notes for examen on record 1. |
| Rule 2 | 2026-12-03 | no | Slip 2 | 7 | scripture | Notes for examen on record 2. |
| Rule 3 | 2026-12-04 | yes | Slip 3 | 11 | fasting | Notes for examen on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Rule can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts rule rows and households.
3. Open **Rule**. Edit a seeded row or create one.
4. Fill Rule, Day, Kept, Slip, Streak, Sphere, Examen.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Rulelife does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `rule_checks` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Rulelife row without overwriting each other’s last note.
- Keep a weekly digest that lists open rule rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

