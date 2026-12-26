# MAISYS frontend — prototype

> **Prototype.** This is a clickable prototype of the new system's screens, built from the Figma
> mockup. It uses **sample data only** (no backend, no real sign-in). Building it in React + Vite
> does **not** settle the frontend decision (D4 in `planning/plans/architecture-plan.md`); that is only
> settled once it is written in `planning/decisions/` and agreed by Fabio and Lawrence.

## What's in it

The 9 screens from the mockup (`documents/mockup/*.png`, CSS reference in `documents/text.txt`):

| Route | Screen |
|---|---|
| `/login` | Login (any input signs in) |
| `/dashboard` | Dashboard |
| `/catalog` | Music Catalog (Section → Genre → Box → Song) |
| `/members` | Member List (semester copy numbers) |
| `/print` | Print & Release (approval, tag preview, tag position) |
| `/lost` | Lost & Damaged Copies (₱20 per page, receipt) |
| `/reports` | Reports & Summaries |
| `/logs` | Logs |
| `/accounts` | Accounts |

It is a **PWA**: `vite-plugin-pwa` generates the web app manifest and a service worker, so the app
can be installed from the browser (the install icon in the address bar) and opened like an app.

## Layout

```
frontend/
  index.html            page shell, fonts (DM Serif Display, Manrope)
  vite.config.js        Vite + React + PWA (manifest, service worker)
  public/               favicon and PWA icons
  src/
    main.jsx, App.jsx   entry point and routes
    styles/tokens.css   colours, shadows, fonts (from the Figma variables)
    styles/app.css      component classes, named like the legacy CSS (.sidebar, .card-panel, .stat-card, .btn-gold …)
    components/         Icon, Sidebar, AppLayout, ui.jsx (Button, Badge, Card, Tabs, DataTable …)
    data/sample.js      sample data from the mockup
    pages/              one file per screen
```

## Run it

Needs Node.js 20.19 or newer. From this folder:

```bash
npm install
npm run dev
```

Then open the address Vite prints (usually http://localhost:5173).

To try the production build and the installable PWA:

```bash
npm run build
npm run preview
```
