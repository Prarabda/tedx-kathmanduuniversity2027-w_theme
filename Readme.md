# TEDxKathmandu University 2027 — WordPress Theme Guide

Theme package: **`tedx-kathmandu-university.zip`**  
Version: **`1.0.0`** | Requires WordPress **6.0+** | PHP **7.4+**

---

## 1. Upload & Activate the Theme

1. Log in to your **WordPress Admin Dashboard** (`/wp-admin`).
2. Go to **Appearance → Themes → Add New → Upload Theme**.
3. Click **Choose File**, select **`tedx-kathmandu-university.zip`**, and click **Install Now**.
4. Click **Activate**.
5. **Important:** Go to **Settings → Permalinks** and click **Save Changes** (no changes needed). This enables the URLs for Speakers, Team, Sponsors, and Event Editions.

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

- The default menu automatically includes: **Home**, **Theme**, **Speakers**, **Sponsors**, **Team**, **FAQ**, and **Prev Year** (dropdown).
- Each section link only appears if content is published for that section.
- To customize the menu manually: go to **Appearance → Menus**, create a menu, assign it to **Primary Menu**, and click **Save Menu**.

---

## 5. Manage Speakers (Animated Zoom Carousel)

1. Go to **Speakers → Add New**.
2. Enter the speaker's **Name** as the title and upload their photo via **Featured Image**.
3. Fill in **Designation / Role**, **Talk Title**, and optional social links.
4. Use **Page Attributes → Order** to control slide order, then click **Publish**.

The homepage displays speakers in an **auto-scrolling carousel (5.5s speed)** with a **zoom-in focus** on the center speaker, arrow buttons, and dot indicators.

---

## 6. Manage Sponsors & Partners (Tier Hierarchy)

1. Create tiers under **Sponsors → Sponsor Tiers**:
   - `Platinum`
   - `Gold`
   - `Silver`
   - `General`
   - `In-Kind Partner`
2. Go to **Sponsors → Add New**, add the sponsor name, upload their logo via **Featured Image**, add their **Website URL**, assign a **Sponsor Tier**, and click **Publish**.

Sponsors automatically display in **Platinum → Gold → Silver → General → In-Kind Partner** order with progressive logo sizing.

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

## 8. Manage FAQs

Go to **FAQ → Add New**, enter the question as the title, the answer in the editor, and click **Publish**.

---

## 9. Updating the Theme Later

1. Go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload the new `tedx-kathmandu-university.zip` and click **Replace current with uploaded**.
3. All content and Customizer settings stay intact in the WordPress database.
