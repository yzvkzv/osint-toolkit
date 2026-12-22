# YUSUP INDUSTRIES — OSINT Toolkit

A lightweight, web-based OSINT utility dashboard built for responsible digital research. The project is designed to run on PHP hosting without Node.js and includes a public-facing YUSUP INDUSTRIES portal.

**Live website:** https://yusupindustries.page.gd/

## Features

### OSINT Toolkit
- IP address information lookup (approximate geolocation only)
- DNS record lookup
- Domain registration data via RDAP
- Email syntax, domain, and MX checks
- Basic phone-number normalization
- SHA-256 hashing
- URL reputation lookup via URLhaus
- Local search history
- Responsive interface for desktop and mobile

### Resident database module
- Search and display resident records from Supabase
- CSV import endpoint for authorized administrators
- Batch insertion and import error diagnostics
- Database table: `public.penduduk_desa_konoha`

## Technology

- PHP 8+
- HTML, CSS, Bootstrap 5, and vanilla JavaScript
- Supabase (PostgreSQL and REST API)
- Apache-compatible hosting
- GitHub Actions for FTP deployment to InfinityFree

No Node.js build step is required.

## Project structure

```text
.
├── .github/workflows/       # Automated deployment workflows
├── api/                     # Server-side API endpoints
├── assets/                  # Portal styles and static assets
├── config/                  # Configuration examples
├── database/                # SQL schema and migrations
├── includes/                # Shared PHP functions
├── public/                  # Public OSINT Toolkit web root
│   ├── api/                 # Public API endpoints
│   └── assets/              # Toolkit CSS, JS, and images
├── portal.php               # YUSUP INDUSTRIES landing page
└── index.php                # Main entry point
```

## Deployment

The repository is configured to deploy to InfinityFree through GitHub Actions.

1. Configure the required repository secrets for the FTP deployment workflow.
2. Push changes to the `main` branch or run the deployment workflow manually.
3. Confirm the deployment workflow completes successfully.
4. Open the website using HTTPS.

Do not commit hosting passwords, Supabase secret/service-role keys, or other private credentials to the repository.

## Supabase setup

The resident database uses the Supabase project configured for this deployment. The table expected by the application is:

`public.penduduk_desa_konoha`

Expected columns:
- `id` — generated primary key
- `nama` — resident name
- `nik` — identity number
- `alamat` — address

The CSV importer expects a header containing `nama,nik,alamat`. It supports additional columns and imports records in batches. Keep the Supabase secret/service-role key private and use it only through the protected server-side import process.

## Responsible use and privacy

Use OSINT tools only for lawful, authorized, and responsible research. IP geolocation is approximate and must not be treated as a precise address. Respect applicable privacy laws, service terms, and rate limits. Protect resident records and never expose private credentials in client-side code or public repositories.

## Contributors

- **Yusup Supyana** — Project owner, creator, and product direction.
- **ChatGPT (OpenAI)** — AI-assisted development, debugging, documentation, and implementation support.

## License

MIT
