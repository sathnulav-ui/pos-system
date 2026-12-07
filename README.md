# VIHAN POS

Online Windows POS desktop app built with Electron and Supabase.

## First-time setup
1. Create a Supabase project.
2. Open SQL Editor and run `supabase/schema.sql`.
3. In Supabase Authentication, enable Email/Password and create staff users.
4. Run the desktop app and enter the Project URL and publishable (anon) key.
5. Never put a Supabase service_role/secret key in the desktop app.

## Build locally
```bash
npm install
npm start
npm run dist:win
```

GitHub Actions builds a Windows installer on pushes affecting the Electron app. Download the EXE from Actions > Build VIHAN POS Windows EXE > Artifacts.

## Hosting note
GitHub Pages cannot run PHP or host a MySQL database. This desktop app connects directly to Supabase. The legacy PHP pages in the repository are not used by the Electron build.
