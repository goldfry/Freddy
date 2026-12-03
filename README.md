# Godfred Bendicio – PHP Portfolio

Single-file PHP portfolio. Edit the content arrays at the top of `index.php`.

## Run locally
    php -S localhost:8000 index.php

## Deploy to Vercel
1. Push this folder to a GitHub repo.
2. Go to vercel.com > Add New > Project, import the repo, click Deploy.
   (No build settings needed; `vercel.json` uses the community `vercel-php` runtime.)

Or with the CLI:

    npm i -g vercel
    vercel --prod

## Security included
- Strict Content-Security-Policy with a per-request nonce (set in `index.php`)
- HSTS, X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, COOP/CORP
- All output HTML-escaped; project links restricted to http(s)
- Only GET/HEAD allowed; errors never displayed; dotfiles and source-like files return 404
- Contact form: honeypot, length limits, input cleaning, 5s cooldown, no server endpoint to attack

## Adding your photo
Create an `assets` folder next to `index.php` and put your picture in it as `profile.jpg`
(or `.png` / `.webp`, under 1.5 MB). It replaces the illustration in the hero automatically.
A square or portrait photo with your face centered works best.

## Make the contact form send real emails (Formspree)
1. Create a free account at https://formspree.io and click New Form (use your email).
2. Copy the form URL, e.g. https://formspree.io/f/abcdwxyz
3. Paste it into `$formspree = "";` near the top of `index.php`, commit and push.
Messages then arrive in your inbox. Until then, the form opens the visitor's email app instead.
