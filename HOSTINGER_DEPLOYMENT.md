# ArcusCAD Hostinger Deployment & Setup Guide

This document records the complete setup, configuration, and deployment workflow used to connect **Google Antigravity** with **Hostinger** and deploy the **ArcusCAD** PHP + MySQL website (`survey/`) to **`arcuscad.com`**.

---

## 1. Environment & Account Summary

| Component | Value |
| --- | --- |
| **Target Domain** | `arcuscad.com` (and `www.arcuscad.com`) |
| **Hosting Order ID** | `1010368272` |
| **Hosting Plan** | `hostinger_unlimited_v6` (active) |
| **Hostinger Account Username** | `u797902635` |
| **Document Root (`public_html`)** | `/home/u797902635/domains/arcuscad.com/public_html` |
| **Nameservers** | `horizon.dns-parking.com`, `orbit.dns-parking.com` |
| **MySQL Database Name** | `u797902635_arcuscad` |
| **MySQL Database User** | `u797902635_arcususr` |
| **App DB Host / Port** | `127.0.0.1` / `3306` |
| **Remote DB Host (external only)** | `srv1533.hstgr.io` |
| **Local Workspace Source** | `c:\Users\shubh\Downloads\survey\survey` |

> **Note on existing subdomain site:** The hosting plan also contains `arcuscaddraftingservicesarcuscad.com` (created earlier under `u797902635`). Production deployment was targeted to `arcuscad.com` because all canonical URLs, Open Graph tags, `robots.txt`, and `sitemap.xml` in the codebase reference `https://arcuscad.com/`.

---

## 2. Connecting Hostinger to Antigravity

Installing the **Hostinger Connector** extension in Antigravity IDE adds the extension UI, but requires signing in to register the Hostinger MCP servers:

1. **Install Extension:** Install **Hostinger Connector** from the Antigravity Extensions/Marketplace view (or via Hostinger's *Connect your coding agent → Antigravity → Install* prompt).
2. **Verify Node.js Prerequisite:** Open the **Hostinger** icon in the Antigravity left Activity Bar; the extension checks for **Node.js 18+**.
3. **Authenticate via OAuth:** Click **1-Click Connect** in the Hostinger sidebar, sign in to Hostinger in the browser, and approve authorization until the sidebar status shows **Connected**.
4. **Registered MCP Servers & Skills:** Connecting creates `~/.gemini/antigravity/mcp_config.json` and populates `~/.gemini/antigravity/mcp/` and `~/.gemini/antigravity/skills/` with Hostinger MCP servers, including:
   - `hostinger-hosting`
   - `hostinger-domains`
   - `hostinger-dns`
   - `hostinger-billing`
   - `hostinger-wordpress`, `hostinger-wordpress-sites`, `hostinger-agency-hosting`, `hostinger-reach`

---

## 3. Website Provisioning, DNS, and SSL Setup

### 3.1 Create the Website on Hostinger
- Checked existing orders (`hosting_orders_list`) and domain portfolio (`domains_portfolio_list` / `domains_portfolio_get`).
- Provisioned `arcuscad.com` as an empty PHP/static website on order `1010368272` via `hosting_websites_create`.
- Polled `hosting_websites_list-setups` (`domain: "arcuscad.com"`) until `status` became `completed`.

### 3.2 DNS Records
Because `arcuscad.com` already used Hostinger nameservers (`horizon.dns-parking.com` and `orbit.dns-parking.com`), provisioning the website automatically updated the DNS zone (`dns_records_list`):

| Name | Type | Content | TTL |
| --- | --- | --- | --- |
| `@` | `ALIAS` | `arcuscad.com.cdn.hstgr.net.` | `300` |
| `www` | `CNAME` | `www.arcuscad.com.cdn.hstgr.net.` | `300` |
| `ftp` | `A` | `157.173.209.72` | `1800` |

Global propagation was verified using `dns_propagation_check-record` (`type: "A"`).

### 3.3 SSL, CDN, and HTTPS Redirect
Checked `hosting_websites_get-settings` for `arcuscad.com` and confirmed:
- **SSL:** `status: "active"`, `provider: "hssl"`, `is_lifetime: true`
- **HTTPS Redirect:** `is_https_redirect_enabled: true`
- **Hostinger CDN:** `is_enabled: true`

---

## 4. MySQL Database & Schema Setup

### 4.1 Create Database & User
Created the database and user on `u797902635` assigned to `arcuscad.com` via `hosting_databases_create` and verified via `hosting_databases_list`:
- Database: `u797902635_arcuscad`
- User: `u797902635_arcususr`
- Password: Stored only on the server inside `includes/db_config.php` (never committed to local source files).

### 4.2 Externalized Database Configuration (`includes/db.php`)
Updated `survey/includes/db.php` so it checks for an optional `includes/db_config.php` file before falling back to local development defaults (`localhost`, `root`, empty password, `arcuscad_db`):

```php
$dbConfigFile = __DIR__ . '/db_config.php';
if (file_exists($dbConfigFile)) {
    require_once $dbConfigFile;
}

if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'arcuscad_db');
```

On the server, `includes/db_config.php` defines `DB_HOST` (`127.0.0.1`), `DB_USER`, `DB_PASS`, and `DB_NAME`.
- If the database is unreachable, `saveLead()` in `includes/db.php` gracefully falls back to writing entries to `logs/leads.log`.
- Only `contact-submit.php` requires `includes/db.php`.

### 4.3 Importing the `leads` Table (`database.sql`)
Because `survey/database.sql` contains `CREATE DATABASE` / `USE arcuscad_db` (which shared hosting DB users do not have permission to run) and `u797902635_arcuscad` already existed:
1. A temporary, token-protected PHP script (`init_leads_table.php`) was included in the deployment package to connect via `includes/db.php`, execute the `CREATE TABLE IF NOT EXISTS leads (...)` statement from `database.sql`, inspect `SHOW COLUMNS FROM leads`, and immediately delete itself with `@unlink(__FILE__)`.
2. Calling `https://arcuscad.com/init_leads_table.php?token=...` returned:
   ```text
   TABLE_READY:id,name,email,phone,company_name,service_required,message,lead_type,calculator_json,created_at
   ```
3. A follow-up request to `https://arcuscad.com/init_leads_table.php` returned `404`, confirming the script deleted itself.

---

## 5. Clean Packaging & Deployment

### 5.1 Production Files Deployed (80 items total)
A clean staging directory was prepared containing only runtime website files:
- All root `*.php` pages (`index.php`, `about.php`, `services.php`, `service-*.php`, `team.php`, `projects.php`, `blog.php`, `blog-detail.php`, `contact.php`, `contact-submit.php`, `privacy.php`, `terms.php`)
- `robots.txt` and `sitemap.xml`
- `assets/` (`css/style.css`, `js/main.js`, `img/*`)
- `includes/` (`header.php`, `footer.php`, `db.php`, and server-only `db_config.php`)

### 5.2 Local-Only Files Excluded from `public_html`
The following workspace files were intentionally excluded from deployment:
- `ArcusCAD-Website Final.docx`
- `Draftwave_Guide.txt`
- `build_static.py`
- `dist/` (static HTML build output)
- `database.sql`
- `error_log`
- `logo_test.html`
- `boundary.jpeg` (unreferenced in PHP templates)
- `logs/` (local `leads.log`)

### 5.3 Deployment Execution & Target Tracking
- Note: `hosting_deploy` rejects staging paths inside `~/.gemini/` (a protected home/credentials directory), so staging was placed temporarily inside the workspace, deployed using `hosting_deploy` (`domain: "arcuscad.com"`, `type: "static"`, which handles both static and PHP sites), and the temporary staging directory was removed immediately after upload.
- Saved the deployment target metadata in `survey/.hostinger/site.json`:
  ```json
  {
    "domain": "arcuscad.com",
    "username": "u797902635",
    "type": "php"
  }
  ```

---

## 6. Live Verification Results

All checks were run against the live site after deployment:

| Check | Result |
| --- | --- |
| `https://arcuscad.com/` | `HTTP/1.1 200 OK`, `platform: hostinger`, ArcusCAD HTML rendered |
| `https://www.arcuscad.com/` | `200` |
| `http://arcuscad.com/` | `HTTP/1.1 301 Moved Permanently` → `https://arcuscad.com/` |
| `https://arcuscad.com/contact.php` | `200` |
| `https://arcuscad.com/services.php` | `200` |
| `https://arcuscad.com/assets/css/style.css` | `200` |
| `https://arcuscad.com/init_leads_table.php` | `404` (self-deleted after schema init) |

---

## 7. Maintenance & Redeployment Notes

1. **Do Not Overwrite `includes/db_config.php` Blindly:**
   - `hosting_deploy` replaces the contents of `public_html`.
   - Because `includes/db_config.php` is intentionally kept out of `c:\Users\shubh\Downloads\survey\survey\includes\`, redeploying the raw `survey/` folder directly will remove `db_config.php` on the server and cause `contact-submit.php` to fall back to `logs/leads.log`.
   - When redeploying, stage a clean directory that includes `includes/db_config.php` (or update it on the server via hPanel File Manager) and exclude local-only files (`dist/`, `build_static.py`, `.docx`, `.txt`, `database.sql`, `error_log`).
2. **Rotating the Database Password:**
   - If you ever need to rotate the MySQL password, update it in Hostinger hPanel (or via `hosting_databases_change-password`) and update `DB_PASS` in `/home/u797902635/domains/arcuscad.com/public_html/includes/db_config.php`.
3. **Follow-Up Items Observed in the Codebase:**
   - **Footer Links (`includes/footer.php`):** Links to `service-site.php`, `service-piping.php`, `service-architectural.php`, and `service-mechanical.php` currently do not have matching PHP files in `survey/` (only the specific sub-service pages exist).
   - **Email / Zoho Mail (`zoho.in`) DNS & SMTP:**
     - Configured Zoho India `MX` (`10 mx.zoho.in.`, `20 mx2.zoho.in.`, `50 mx3.zoho.in.`), `SPF` (`"v=spf1 include:zohomail.in ~all"`), `DKIM` (`zoho._domainkey`), and `DMARC` (`_dmarc` → `"v=DMARC1; p=none; rua=mailto:info@arcuscad.com; sp=none; adkim=r; aspf=r"`) on `arcuscad.com` via `dns_records_update` (`overwrite: false`).
     - Added [mailer.php](file:///c:/Users/shubh/Downloads/survey/survey/includes/mailer.php) and updated [contact-submit.php](file:///c:/Users/shubh/Downloads/survey/survey/contact-submit.php) to send contact form inquiries over authenticated Zoho SSL SMTP (`smtp.zoho.in:465`) using server-only `includes/mail_config.php` (never stored in local source files).
     - Remember on future manual redeploys to preserve both `includes/db_config.php` and `includes/mail_config.php` on the server.
