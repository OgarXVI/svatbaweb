# svatbaweb

Wedding website for JD & JC — a static multi-page HTML/CSS site.

## Pages

- `index.html` — landing page
- `obrad.html` — ceremony (place & time, directions, parking)
- `hostina.html` — reception (place & time, accommodation, parking)
- `harmonogram.html` — schedule
- `ostatni.html` — other information
- `formular.html` — RSVP form
- `hra.html` — "Hraní s kočičkami" mini game (`src/scripts/hra.js` + `hra-draw.js`, canvas that adapts to screen size and orientation)

## Development

Styles live in `src/styles/style.css`. TypeScript sources (if any) are compiled with:

```bash
npm run build
```

No dev server is required — open any `.html` file directly in a browser.

## RSVP form (PHP + MySQL)

The "Formulář" page (`formular.html`) posts to `api/prihlaska.php`, which inserts into the `prihlasky` table. Production needs PHP with PDO MySQL.

1. In phpMyAdmin, create a database and run `api/schema.sql` in it.
2. On the server, copy `api/config.sample.php` to `api/config.php` and fill in the DB credentials (`config.php` is git-ignored).
3. Submit the form; rows appear in the `prihlasky` table.

## Hidden questionnaire

`dotaznik.html` is not linked from any menu (reachable only by URL, `noindex`). It posts to `api/dotaznik.php`, which stores the answers (name, surname, allergens, interest in accommodation, Friday arrival) in the `dotazniky` table, using the same `api/config.php` as the RSVP form. The table is created automatically on the first submission if it does not exist (its definition is also in `api/schema.sql`). The "Odmítnout" button dodges the cursor (`src/scripts/dotaznik.js`) and does nothing.

## Game leaderboard

`hra.html` saves scores through `api/skore.php` (`POST` stores a name and score, `GET` returns the top 10) into the `skore` table. Run the updated `api/schema.sql` to create it; it uses the same `api/config.php` as the RSVP form.
