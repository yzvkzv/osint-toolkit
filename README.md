<div align="center">

# ⚡ YUSUP INDUSTRIES
### OSINT TOOLKIT

**A practical workspace for responsible digital reconnaissance.**

<p>
  <a href="https://yusupindustries.page.gd/"><strong>🌐 Open Live Platform</strong></a>
  &nbsp;·&nbsp;
  <a href="https://github.com/yzvkzv/osint-toolkit"><strong>💻 Source Code</strong></a>
</p>

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=222)
![Supabase](https://img.shields.io/badge/Database-Supabase-3FCF8E?style=for-the-badge&logo=supabase&logoColor=white)
![Hosting](https://img.shields.io/badge/Hosting-InfinityFree-246BCE?style=for-the-badge)

</div>

---

## 🛰️ Overview

**OSINT Toolkit** is a lightweight, browser-based collection of utilities for public-information research, supported by a PHP backend and a Supabase-powered data module.

Built to run on conventional PHP hosting — **no Node.js build process required**.

> Explore. Verify. Research responsibly.

## ✨ What's inside

| Module | Capabilities |
|---|---|
| 🌐 **IP Intelligence** | IP information and approximate geolocation |
| 🔎 **Domain & DNS** | DNS records and domain registration data (RDAP) |
| ✉️ **Email Checks** | Syntax, domain and MX-record checks |
| 📱 **Phone Utility** | Basic phone-number normalization |
| 🔐 **Hash Utility** | SHA-256 hashing |
| 🛡️ **URL Reputation** | URLhaus reputation lookup |
| 🕘 **Search History** | Local search history |
| 🗂️ **Resident Database** | Search resident records and authorized CSV import via Supabase |

## 🧰 Technology

- **Backend:** PHP 8+
- **Frontend:** HTML5, CSS3, Bootstrap 5, Vanilla JavaScript
- **Database:** Supabase / PostgreSQL
- **Web server:** Apache-compatible hosting
- **Deployment:** GitHub Actions → FTP → InfinityFree

## 🗺️ Repository map

```text
osint-toolkit/
├── .github/workflows/   # Automated deployment
├── api/                 # Server-side endpoints
├── assets/              # Portal assets
├── config/              # Configuration examples
├── database/            # SQL schema and migrations
├── includes/            # Shared PHP components
├── public/              # Public toolkit application
│   ├── api/             # Toolkit API endpoints
│   └── assets/          # CSS, JavaScript and images
├── ecosystem.php        # Ecosystem page
├── portal.php           # YUSUP INDUSTRIES portal
├── index.php            # Main entry point
└── README.md
```

## 🚀 Run & deploy

1. Clone or download this repository.
2. Configure the application and Supabase settings using the provided configuration examples.
3. Set the required FTP deployment secrets in GitHub Actions.
4. Push to `main` or run the deployment workflow manually.
5. Confirm the workflow succeeds, then open the live platform.

**Live:** https://yusupindustries.page.gd/

<sub>Never commit hosting passwords, Supabase service-role keys, or other private credentials.</sub>

## 🗃️ Resident database

The resident module uses the Supabase table:

`public.penduduk_desa_konoha`

| Column | Purpose |
|---|---|
| `id` | Generated primary key |
| `nama` | Resident name |
| `nik` | Identity number |
| `alamat` | Address |

The CSV import process expects the headers `nama,nik,alamat` and supports batch insertion. Import access and resident records must remain restricted to authorized administrators.

## 🔒 Responsible use

This toolkit is intended for lawful, authorized and responsible research. IP geolocation is approximate — it does **not** identify an exact street address. Respect privacy, applicable laws, third-party service terms and rate limits. Handle personal data and credentials securely.

## 🤝 People behind the project

<table>
  <tr>
    <td align="center" width="50%">
      <strong>👨‍💻 Yusup Supyana</strong><br/>
      Creator · Project Owner · Product Direction<br/>
      <a href="https://yusupindustries.page.gd/">YUSUP INDUSTRIES</a> · <a href="https://github.com/yzvkzv">@yzvkzv</a>
    </td>
    <td align="center" width="50%">
      <strong>🤖 ChatGPT (OpenAI)</strong><br/>
      AI Collaborator<br/>
      Development · Debugging · Documentation
    </td>
  </tr>
</table>

---

<div align="center">

**Built with curiosity, persistence, and a little help from AI.** ❤️

<sub>YUSUP INDUSTRIES · OSINT TOOLKIT</sub>

</div>
