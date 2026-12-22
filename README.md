# Akili

Quiz games for NECTA, Cambridge and IB students in 12 subjects: play alone or live with the class with a PIN, challenge friends, weekly rankings and winners, and printable worksheets. Laravel 13, Swahili and English, works as an app on phones (PWA).

- **Students** register with a username (no phone needed), choose NECTA, Cambridge or IB and their class, and play questions from 12 subjects: Mathematics, English, Kiswahili, Biology, Chemistry, Physics, Geography, History, Civics, Computer Science, Business and General Science.
- **Ways to play**: a classic quiz (20 seconds a question, points for speed), **Beat the clock** (as many as possible in 60 seconds), a whole subject or one topic.
- **Weekly challenge**: the same 10 questions for everyone in a subject and level, once a week. Four rankings: **best score** (right answers and speed), **most correct**, **fastest** (8 or more right) and **beat the clock**. Last week's winners are announced on their own page and get a badge.
- **Play together**: a **live game** with a PIN, like Blooket: the teacher or a student shows the questions, everyone answers on their phone, with points and a podium. Anyone can join with the PIN, even without an account. And **challenge a friend** to the same questions, like chess.com.
- **Social, but safe for children**: profiles, friends, badges, levels and what friends played. There are no messages between children.
- **Worksheets**: print or save as PDF any number of questions from a subject or topic, with the answers on a separate page.
- **The admin** adds, corrects and pastes questions. The first bank has at least 500 questions in each subject; mathematics, physics, chemistry, computing and business calculations are generated with checked answers.

## Run it here

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=DemoSeeder   # optional examples; sign in with 0700000001 and demo1234
php artisan serve
```

Never run the DemoSeeder on the real website.

## Put it on cPanel

In the subdomain's folder:

```bash
git init -b main && git remote add origin https://github.com/lexxyrulez/AKILI.git
git fetch origin && git checkout -f -B main origin/main
php ~/composer.phar install --no-dev --optimize-autoloader
cp .env.example .env     # then fill in APP_ENV, APP_DEBUG, APP_URL and DB_*
php artisan key:generate --force
php artisan migrate --force
php artisan optimize
```

Copy the `.htaccess` of another app on the same server, register on the site, then:

```bash
php artisan app:admin 07XXXXXXXX
```

To update: `git pull && php ~/composer.phar install --no-dev -o && php artisan migrate --force && php artisan optimize`.

## Tests

`php vendor/bin/phpunit`
