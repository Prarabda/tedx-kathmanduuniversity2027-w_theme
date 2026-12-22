# TEDxKathmandu University 2027 — WordPress Theme Guide

Theme package: **`tedx-kathmandu-university.zip`**  
Version: **`1.0.8`** | Requires WordPress **6.0+** | PHP **7.4+**

---

## 1. Upload & Activate the Theme

1. Log in to your **WordPress Admin Dashboard** (`/wp-admin`).
2. Go to **Appearance → Themes → Add New → Upload Theme**.
3. Click **Choose File**, select **`tedx-kathmandu-university.zip`**, and click **Install Now**.
4. Click **Activate**.
5. **Important:** Go to **Settings → Permalinks** and click **Save Changes** (no changes needed). This enables the URLs for Speakers, Team, Sponsors, and Event Editions.

### Set Up the Landing Page (Recommended for SEO)

The theme uses a selectable **Landing Page** template (`template-landing.php`) instead of a hardcoded `front-page.php` so you can attach a real WordPress Page to your root URL (`/`) and manage its SEO metadata:

1. Go to **Pages → Add New** and give it a title (e.g., `Home` or `TEDxKathmandu University 2027`).
2. In the right sidebar under **Template** (or **Page Attributes → Template**), select **Landing Page**, then click **Publish**.
3. Go to **Settings → Reading**, select **A static page**, set **Homepage** to your new page, and click **Save Changes**.
4. Make sure **"Discourage search engines from indexing this site"** is **unchecked**.
5. Use an SEO plugin (such as **Rank Math** or **Yoast SEO**) on that page to set your **SEO Title**, **Meta Description**, **Open Graph** image, and **XML Sitemap**.

---

## 2. Edit Hero, Event Details & Theme Text

All main text and settings are managed in **Appearance → Customize → TEDx Event & Hero Settings**:

| Setting | What it controls |
|---|---|
| **Hero Eyebrow** | Small label above the title (e.g., `Kathmandu University Presents`) |
| **Hero Title Line 1** | First line of the hero & theme title (`Perceiving`) |
| **Hero Title Line 2** | Red italic second line (`Perspectives.`) |
| **Hero Description** | Short intro paragraph in the hero |
| **Event Date** | Displayed in hero & event strip (`04 February 2027`) |
| **Short Location (Hero)** | Short city/venue label next to the hero date (`Dhulikhel`) |
| **Full Venue** | Displayed in the event details strip (`CV Raman Auditorium, Dhulikhel`) |
| **TEDx Official Event Page URL** | Link for the **TEDx Event Page** button |
| **Theme Tagline** | Short tagline under the Theme heading |
| **Theme Description Paragraphs 1–3** | Body copy in the Theme section |

### Site Logo
- Go to **Appearance → Customize → Site Identity → Logo** to replace the default navbar logo (`assets/images/nav-logo.png`).

Click **Publish** at the top when done.

---

## 3. Enabling Registration (When Registration Opens)

When you are ready to open ticket/attendee registrations:

1. Go to **Appearance → Customize → TEDx Event & Hero Settings**.
2. **Navbar Register Button:** Check **`Show Register Button in Navbar (turn on when registration starts)`**.
3. **Hero CTA Button Text:** Change `Registration Opening Soon` to **`Register Now`** (or your preferred text).
4. **Registration Button URL:** Set it to either:
   - Your WordPress registration page URL (e.g., `https://tedxkathmanduuniversity.ku.edu.np/register/`), **or**
   - Your direct external registration link (e.g., Tally, Google Forms, etc.).
5. **Tally Form URL (optional):** If using the built-in `/register/` page template, paste your Tally embed/share URL into **Tally Form URL**.
6. Click **Publish** at the top.

To close registration later, uncheck the navbar checkbox, update the hero button text (e.g., `Registration Closed`), and click **Publish**.

---

## 4. Navigation Bar

- The default menu automatically includes: **Home**, **Theme**, **Speakers**, **Sponsors**, **Team**, **FAQ**, and **Previous Events** (nested dropdown).
- Hovering or clicking **Previous Events** reveals the list of past editions. Hovering or clicking a specific edition reveals two new-tab links:
  - **Event Page** — Official TEDx event page URL.
  - **Watch Videos** — YouTube playlist or talk video URL.
- Each section link only appears if content is published for that section.
- To customize the menu manually: go to **Appearance → Menus**, create a menu, assign it to **Primary Menu**, and click **Save Menu**.

---

## 5. Manage Speakers (Quick Add & Animated Zoom Carousel)

1. Go to **Speakers → Quick Add Speaker**.
2. Fill in **Speaker Name**, upload **Speaker Photo**, and enter **Designation / Role**, **Organization**, **Talk Title**, **Short Talk Summary**, **Bio**, and optional **YouTube / Social URLs**.
3. Click **Publish Speaker**.
4. Editing an existing speaker uses a simplified **Edit Speaker** screen with only those same fields (no paragraph/code editor or extra boxes).

The homepage displays speakers in an **auto-scrolling carousel (5.5s speed)** with a **zoom-in focus** on the center speaker, showing **Speaker Name → Designation / Role → Organization**.

---

## 6. Manage Sponsors & Partners (Tier Hierarchy)

Default tiers (**Platinum Sponsor**, **Gold Sponsor**, **Silver Sponsor**, **General Sponsor**, **In-Kind Partner**) are created automatically.

1. Go to **Sponsors → Add New Sponsor**.
2. Enter the sponsor's name as the title and upload their logo via **Featured Image** (use a transparent PNG/WebP for best results on the dark background).
3. In **Sponsor Details**, choose the **Sponsor Tier** from the dropdown and add their **Website URL** (optional).
4. Click **Publish**.

Sponsors display in **Platinum → Gold → Silver → General → In-Kind Partner** order with box-free transparent logos and tier-scaled logo and text sizes.

---

## 7. Manage Organizing Committee (Team)

1. Go to **Team → Add New**, add the member's name, upload a square photo via **Featured Image**.
2. Choose their **Hierarchy Group**:
   - `Organizer / Licensee (Leadership)` — top leadership row
   - `Co-Organizer (Leadership)` — top leadership row
   - `Curator` — centered separate row below leadership (same card size as OC)
   - `Operation and Management` / `Finance and Partnership` / `Design and Creative` / `Marketing` / `Other / Supporting Team` — unified 6-per-row OC grid
3. Add **Role / Position** and optional social links, then click **Publish**.

---

## 8. Manage FAQs (Quick Add & Simple Edit)

1. Go to **FAQs → Quick Add FAQ**.
2. Enter the **Question**, **Answer**, and optional **Display Order**, then click **Publish FAQ**.
3. Editing an existing FAQ uses the same simple **FAQ Answer & Order** box without the block/code editor.

---

## 9. Manage Previous Events

1. Go to **Previous Events → Quick Add Previous Event**.
2. Enter **Event Title**, **Year**, **TEDx Event Page URL**, **YouTube Playlist / Video URL**, and optional **Theme Title**, **Event Date**, and **Venue**.
3. Click **Publish Event** to add it to the **Previous Events** navbar dropdown and `/editions/` archive.

---

## 10. Updating the Theme Later

1. Go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload the new `tedx-kathmandu-university.zip` and click **Replace current with uploaded**.
3. All content and Customizer settings stay intact in the WordPress database.
