# Pulau Angka

A family learning app for grade-school learners. Parents can create an account and child profiles, then follow progress across small challenge islands for Math, Abacus, and English.

## Features

- Parent registration and sign-in
- Multiple child profiles with nickname, avatar, grade, and a hashed four-digit PIN
- A Learning Center with grade-filtered topics, short lessons, and practice/map entry points
- Six starter subject worlds: Math, Abacus, English, Literacy, IPAS, and Civic & Creative
- 35 learning topics and 294 island challenges, with 20 questions per challenge
- Twenty randomized multiple-choice questions per challenge, with server-checked answers
- Parent-authored questions assigned to a specific subject, region, and island
- Saved attempts, scores, stars, badges, per-island progress, and elapsed time for every completed challenge session
- Parent dashboard with session durations, weekly activity, topic review suggestions, and a next-learning recommendation
- Separate responsive Learning Center, island adventure map, and parent achievement dashboard
- Separate sound effects and a calm synthesized background-music toggle across the app
- Parent-selectable Ceria, Lembut, and Retro game-audio themes, saved in the current browser
- Persisted Qur’an source-reference submissions and decisions limited to configured reviewer emails; verse text and recitation audio remain unpublished
- Optional metadata catalogs from QuranEnc (Indonesian translations) and AlQuran Cloud (Arabic reciter names); the app does not fetch ayat or play audio from these catalogs
- A dedicated Quran menu with an original, text-only reading path for hijaiyah, short harakat, sound combinations, and basic sukun/tanwin/mad drills; early progress is stored per child in the current browser

The live quiz timer starts when a challenge opens. Challenge duration is measured by the server until all answers are submitted; time spent idle in an open quiz is included. Parents can preview and switch sound themes with Atur suara in the header; the selection is saved per browser and device. Historical attempts created before duration tracking have no recorded duration.

Curriculum mappings and starter lessons are draft learning guidance aligned to class ranges, not an official validation of current Kurikulum Merdeka learning outcomes. Please have an educator review them before presenting them as authoritative curriculum content. Qur’an review decisions apply only to source metadata; they do not approve or publish verse text or audio.

To enable the Qur’an source-review queue, set `QURAN_REVIEWER_EMAILS` in `.env` to a comma-separated list of designated reviewer account emails, then run `php artisan config:clear` after changing the value. Reviewers cannot approve their own submissions.

The public API catalogs are cached for one day. Their availability does not guarantee reuse rights for recitation audio; verify and document the license before publishing any audio.

The initial Quran reading drills are original practice examples rather than reproduced Iqro book pages. They contain no ayat, recitation audio, or automated tajwid scoring; learners should practice with a parent or qualified teacher.

## Local setup (Laragon)

1. Create a MySQL database named `pulau_angka` (UTF-8).
2. Copy `.env.example` to `.env` if needed and set the MySQL credentials.
3. Install dependencies and initialize the application:

   ```sh
   composer install
   npm install
   php artisan key:generate
   php artisan migrate
   ```

4. Start Laravel and Vite in separate terminals:

   ```sh
   php artisan serve
   npm run dev
   ```

Open the URL shown by `php artisan serve`. On Laragon's default local MySQL setup, the example environment uses `root` with an empty password.

## Tests and production assets

```sh
php artisan test
npm run build
```
