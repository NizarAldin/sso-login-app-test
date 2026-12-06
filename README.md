# BAB XIII practicum pack: Google SSO, Email, Notification & Queue

This pack contains the full code from the module plus the 5 tasks from section 13.7.
It targets Laravel 11, 12, and 13. It does not target Laravel 10.

## What is inside

```
sso-pack/
  README.md            this file
  setup.ps1            one-command setup for Windows / Laragon
  env-settings.txt     the .env values, if you prefer to edit by hand
  files/               code that mirrors the Laravel project folders
    app/ config/ database/ resources/ routes/ tests/
```

## Quick start (Laragon, Windows)

1. Unzip this pack into `C:\laragon\www\sso-pack`.
2. Open the Laragon Terminal. Run:
   ```
   cd C:\laragon\www
   powershell -ExecutionPolicy Bypass -File .\sso-pack\setup.ps1
   ```
   The script creates the project `sso-login-app`, installs Socialite, copies the files, edits `.env`, then runs migrate and seed.
3. Open `C:\laragon\www\sso-login-app\.env`. Paste your `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET`.
4. Create the Google OAuth client. Follow Langkah 1 in the module. Two details matter:
   - Redirect URI: `http://localhost:8000/auth/google/callback`
   - Add your UGM email (and one Gmail address, to test the rejection in Task 2) under Audience, then Test users.
5. Download Mailpit from github.com/axllent/mailpit/releases. Unzip it somewhere and keep `mailpit.exe` handy.
6. Open three terminals in `C:\laragon\www\sso-login-app`:
   ```
   php artisan serve --host=localhost --port=8000
   php artisan queue:work
   mailpit
   ```
7. Visit `http://localhost:8000/login`. Do not use `127.0.0.1`. Mailpit inbox: `http://localhost:8025`.

Do not use the Laragon `.test` virtual host. Your redirect URI uses `localhost:8000`.

### Manual install (if you skip the script)

```
composer create-project laravel/laravel sso-login-app
cd sso-login-app
composer require laravel/socialite
```
Copy everything inside `files/` into the project and accept the overwrite prompts.
Delete `tests/Feature/ExampleTest.php`. Copy the values from `env-settings.txt` into `.env`. Then run:
```
php artisan config:clear
php artisan migrate
php artisan db:seed
```
The notifications table is already included as a migration. Do not run `make:notifications-table`.

## How each task is covered

| Task | What changed | Files |
|---|---|---|
| 1. Full practicum | Everything in Langkah 1 to 13 | all of `files/` |
| 2. Campus email only | `->with(['hd' => ...])` on redirect, `str_ends_with()` check in callback | `GoogleController.php`, `config/services.php` |
| 3. `LoginBaruMail` | Queued email on every login with time and IP | `LoginBaruMail.php`, `emails/login-baru.blade.php`, `GoogleController.php` |
| 4. Navbar button and badge | Admin-only "Tandai semua dibaca" with unread count | `layouts/app.blade.php` |
| 5. Markdown mailable | `SelamatDatangMail` now uses Markdown, old HTML view kept | `SelamatDatangMail.php`, `emails/selamat-datang.blade.php` |

### Task 1: screenshots you must take yourself

Take three: the dashboard after login, the terminal running `queue:work`, and the emails in Mailpit.
For a clean Task 1 run, set `GOOGLE_ALLOWED_DOMAIN=` (empty) in `.env` and run `php artisan config:clear`. Then any test-user Gmail works. Switch it back to `mail.ugm.ac.id` for Task 2.

### Task 2: test it

1. With the domain set to `mail.ugm.ac.id`, log in with your UGM email. It works.
2. Log out. Log in with a Gmail test user. You return to the login page with the error "Hanya email @mail.ugm.ac.id yang boleh login."

The `hd` parameter only changes what Google shows in the account chooser. A user can edit the URL. The callback check is the real protection.
The domain lives in `config/services.php` and `.env`, so you can change it without touching the controller.

### Task 3: test it

Log in, log out, log in again. Each login queues one email with the title "Login baru ke SSO Login App". It shows the login time (Asia/Jakarta) and the IP.
On your own machine the IP shows as `127.0.0.1` or `::1`. That is correct for localhost.
A brand new user now gets two emails: the welcome email and the login email.

### Task 4: test it

The badge only shows for admins. Make your account an admin, then create a notification:
```
php artisan tinker
>>> App\Models\User::where('email', 'YOU@mail.ugm.ac.id')->update(['role' => 'admin']);
>>> $me = App\Models\User::where('email', 'YOU@mail.ugm.ac.id')->first();
>>> $me->notify(new App\Notifications\UserBaruNotification(App\Models\User::first()));
```
Keep `queue:work` running. Refresh the dashboard. The navbar shows the yellow button with a red badge. Click it. The badge drops to 0 and the button turns off.

### Task 5: compare the two formats

Open both previews in the browser (only works when `APP_ENV=local`):
- `http://localhost:8000/preview/selamat-datang/html`
- `http://localhost:8000/preview/selamat-datang/markdown`

To see both in Mailpit, run in tinker with the worker off or on:
```
>>> $u = App\Models\User::first();
>>> Mail::to('tes@example.com')->send(new App\Mail\SelamatDatangMail($u, 'html'));
>>> Mail::to('tes@example.com')->send(new App\Mail\SelamatDatangMail($u, 'markdown'));
```

Points to write in your comparison:

| Aspect | HTML (`selamat_datang.blade.php`) | Markdown (`selamat-datang.blade.php`) |
|---|---|---|
| Code length | Long. Inline CSS on each element | Short. Plain Markdown plus `<x-mail::...>` components |
| Styling | You write every style yourself | Laravel's default theme: centered card, header, footer, button |
| Responsive | Only if you code it | Built in |
| Plain-text version | You must write it | Generated automatically |
| Consistency | Each email can look different | All Markdown emails share one look |
| Design control | Full | Limited to the theme, unless you publish it with `php artisan vendor:publish --tag=laravel-mail` |
| Pitfall | None special | Indented lines (4 spaces) turn into code blocks |

## Changes from the module text

- The new-user notification goes to every admin, not only the first one. This helps when you promote your own account.
- `config/services.php` is replaced as a whole file. It has the module's `google` block plus `allowed_domain`.
- The `User` model uses `$fillable`, which works on Laravel 11 to 13.
- `tests/Feature/GoogleLoginTest.php` is updated for the domain rule and the login email. Run it with `php artisan test`.

## Common problems

| Symptom | Fix |
|---|---|
| `redirect_uri_mismatch` | The URI in Google Cloud must match `http://localhost:8000/auth/google/callback` exactly |
| `access_denied` (403) | Add the account under Audience, then Test users |
| `InvalidStateException` | Open the app at `localhost:8000`, not `127.0.0.1:8000` |
| No email in Mailpit | Start `queue:work` and Mailpit. Check `php artisan queue:failed` |
| `.env` change ignored | Run `php artisan config:clear`. Restart `queue:work` after any code change |
| Gmail rejected at login | Check `GOOGLE_ALLOWED_DOMAIN` in `.env` |
