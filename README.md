# OSINT Toolkit Free Edition

A free-first, privacy-conscious OSINT utility dashboard built with PHP 8+, MySQL, Bootstrap 5 and vanilla JavaScript. No Node.js required.

## Modules
- IP lookup via ipwho.is (approximate location only)
- DNS lookup via PHP DNS functions
- Domain RDAP lookup via rdap.org
- Email syntax, domain and MX checks
- Phone number normalization (basic; full validation can be added with Google's libphonenumber)
- SHA-256 hashing (performed locally in PHP)
- URLhaus URL reputation lookup
- Local search history in MySQL

## Requirements
- PHP 8.1+ with cURL, JSON, OpenSSL and PDO MySQL extensions
- MySQL 5.7+ or MariaDB
- Apache or another PHP-capable web server

## Setup
1. Copy `config/config.example.php` to `config/config.php` and enter database credentials.
2. Import `database/schema.sql`.
3. Configure the web server document root to the `public/` directory.
4. Ensure PHP can write logs if you enable server-side logging.
5. Open the site over HTTPS.

## Security and responsible use
Use only public information and systems you own or are authorized to assess. This toolkit does not identify private individuals, reveal private account data, or locate people in real time. IP geolocation is approximate and is not a street address. External services have their own rate limits and terms. Never commit real credentials or API keys.

## License
MIT
