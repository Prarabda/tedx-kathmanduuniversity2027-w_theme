# TEDx Theme for WordPress

Custom WordPress theme for **TEDxKathmandu University 2027 — *Perceiving Perspectives***.  
Built for managing speakers, organizing committee members, sponsors, FAQs, previous editions, hero content, and buttons directly from the WordPress dashboard without touching code.

**Author:** [Prarabda Singh Mahat](https://github.com/Prarabda)

---

## About the Theme

This is a purpose-built, lightweight WordPress theme (requires **WordPress 6.0+** and **PHP 7.4+**) designed for TEDx events. Instead of hardcoding event details into templates, organizers can run and update the entire event website from the WordPress admin dashboard—from swapping the hero logo and announcing speakers to opening/closing registrations and archiving past editions.

### What It Does

- **Full Event Showcase:** Presents the hero section, event date/venue strip, theme description, speakers, sponsors, organizing committee, FAQs, and past event editions on a cohesive landing page with dedicated archive and single-item views.
- **No-Code Content Management:** Every major section is backed by WordPress Custom Post Types or the Customizer, so non-technical team members can add, reorder, edit, or hide content safely.
- **Registration Toggle Workflow:** Lets organizers switch between "Opening Soon", active registration (linking to an internal `/register/` page with optional Tally embed or an external form), and "Closed" from the Customizer.
- **Smart Dynamic Navigation:** Automatically shows or hides menu items (**Speakers**, **Sponsors**, **Team**, **FAQ**, **Previous Events** dropdown) based on whether published content exists.
- **Previous Events Nested Dropdown:** Hovering or clicking **Previous Events** in the navbar lists past editions; hovering or clicking an edition reveals **Event Page** (official TEDx event URL, opens in a new tab) and **Watch Videos** (YouTube playlist/video URL, opens in a new tab).

### Key Features

- **Speakers Carousel & Profiles:** Auto-scrolling speaker carousel (configurable speed in Customizer, default 5.5s; set `0` to disable) with a zoom-in focus on the center slide, navigation arrows, dot indicators, **Quick Add Speaker** admin form, simplified Edit Speaker screen, and landing-page cards showing **Speaker Name → Designation / Role → Organization**.
- **Tiered Sponsors & Partners:** Organizes sponsors automatically in a **Platinum → Gold → Silver → General → In-Kind Partner** hierarchy (auto-seeded tiers + Sponsor Tier dropdown in the editor) with box-free transparent logos and tier-scaled logo & text sizing.
- **Organizing Committee (Team) Hierarchy:** Displays leadership (**Organizer / Licensee**, **Co-Organizer**), a centered **Curator** row, and a 6-per-row Organizing Committee grid grouped by department (Operation & Management, Finance & Partnership, Design & Creative, Marketing, Supporting Team).
- **Previous Years' Editions:** Archive and single-edition templates (`/editions/`), a **Quick Add Previous Event** admin form, and an automatic **Previous Events** nested dropdown in the navbar sorted by edition year.
- **FAQs Section:** **Quick Add FAQ** admin form and simplified Edit FAQ screen (`FAQ Answer & Order` box) for adding and managing frequently asked questions on the homepage.
- **Customizer Controls:** Live-editable hero eyebrow, title lines, description, event date, short/full venue, theme tagline and paragraphs, official TEDx event URL, registration CTA text/URL, navbar Register button toggle, Tally form URL, speakers carousel speed, and custom navbar logo.
- **Built-in Page Templates:** Dedicated templates for **Landing Page** (`template-landing.php`, selectable on any WordPress page for static homepage & SEO control), About, Register, Speakers, Team, Sponsors, Event Editions, and 404.
- **Typography & Responsive Media:** Loads Google Fonts (`DM Sans` & `Playfair Display`), registers custom cropped image sizes (`portrait`, `square`, `banner`), and supports HTML5 and custom logos.

---

## Repository Structure

- `tedx-kathmandu-university/` — the WordPress theme folder (all `.php`, `style.css`, `assets/`, `inc/` files)
- `Readme.md` — repository overview & GitHub-to-WordPress installation guide
- `WORDPRESS_GUIDE.md` — full WordPress admin & customization guide

---

## How to Download from GitHub & Install in WordPress

> **Important:** GitHub's **Code → Download ZIP** wraps everything inside a `repo-name-main/` folder. WordPress requires `tedx-kathmandu-university/style.css` at the **top level** of the zip, so re-zip just the theme folder before uploading.

1. Click **Code → Download ZIP** on GitHub and extract it.
2. Zip **only** the `tedx-kathmandu-university` folder using forward-slash paths:
   - **macOS / Linux:**
     ```bash
     zip -r tedx-kathmandu-university.zip tedx-kathmandu-university
     ```
   - **Windows (PowerShell — WordPress-compatible forward slashes):**
     ```powershell
     Add-Type -AssemblyName System.IO.Compression
     Add-Type -AssemblyName System.IO.Compression.FileSystem
     $zipPath = Join-Path (Get-Location) 'tedx-kathmandu-university.zip'
     if (Test-Path $zipPath) { Remove-Item $zipPath -Force }
     $srcDir = Join-Path (Get-Location) 'tedx-kathmandu-university'
     $fs = [System.IO.File]::Open($zipPath, [System.IO.FileMode]::Create)
     $zip = New-Object System.IO.Compression.ZipArchive($fs, [System.IO.Compression.ZipArchiveMode]::Create)
     Get-ChildItem -Path $srcDir -Recurse -File | ForEach-Object {
         $rel = $_.FullName.Substring((Get-Location).Path.Length + 1).Replace('\','/')
         [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $rel, [System.IO.Compression.CompressionLevel]::Optimal) | Out-Null
     }
     $zip.Dispose(); $fs.Dispose()
     ```
3. In your WordPress Admin Dashboard, go to **Appearance → Themes → Add New → Upload Theme**.
4. Select `tedx-kathmandu-university.zip`, click **Install Now**, and then **Activate** (or **Replace current with uploaded** if updating).
5. Go to **Settings → Permalinks** and click **Save Changes** once so custom post type URLs (`/speakers/`, `/editions/`, etc.) work immediately.
6. Create your landing page for SEO: go to **Pages → Add New**, select the **Landing Page** template in the page settings, publish it, and set it as your **Homepage** under **Settings → Reading → A static page**.

---

## WordPress Setup & Content Guide

For Customizer settings, editable buttons, hero logo replacement, and managing Speakers, Sponsors, Organizing Committee, FAQs, and Previous Events, see the **[WordPress Setup & Content Guide](WORDPRESS_GUIDE.md)**.

---

## License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
