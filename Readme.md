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

## 2. Edit Hero, Event Details, Theme Text & Navbar Register Button

All main text and settings are managed in the Customizer:

**Appearance → Customize → TEDx Event & Hero Settings**

| Setting | What it controls |
|---|---|
| **Hero Eyebrow** | Small label above the title (e.g., `Kathmandu University Presents`) |
| **Hero Title Line 1** | First line of the hero & theme title (`Perceiving`) |
| **Hero Title Line 2** | Red italic second line (`Perspectives.`) |
| **Hero Description** | Short intro paragraph in the hero |
| **Event Date** | Displayed in hero & event strip (`04 February 2027`) |
| **Short Location (Hero)** | Short city/venue label next to the hero date (`Dhulikhel`) |
| **Full Venue** | Displayed in the event details strip (`CV Raman Auditorium, Dhulikhel`) |
| **Registration Button Text** | Hero CTA text (e.g., `Registration Opening Soon` → `Register Now`) |
| **Registration Button URL** | Link for the hero CTA button (e.g., your `/register/` page or Tally form) |
| **Show Register Button in Navbar** | Checkbox — **leave unchecked** until registration starts, then **check it** to show the `Register` button in the top navigation bar |
| **Tally Form URL** | Embedded form URL used on the Registration page |
| **TEDx Official Event Page URL** | Link for the **TEDx Event Page** button |
| **Theme Tagline** | Short tagline under the Theme heading |
| **Theme Description Paragraphs 1–3** | Body copy in the Theme section |

Click **Publish** at the top when done.

### Site Logo
- Go to **Appearance → Customize → Site Identity → Logo** to replace the default navbar logo (`assets/images/nav-logo.png`).

---

## 3. Navigation Bar

- The default menu automatically includes: **Home**, **Theme**, **Speakers**, **Sponsors**, **Team**, **FAQ**, and **Prev Year** (dropdown).
- Each section link only appears if content is published for that section.
- To customize the menu manually: go to **Appearance → Menus**, create a menu, assign it to **Primary Menu**, and click **Save Menu**.

---

## 4. Manage Speakers (Animated Zoom Carousel)

1. Go to **Speakers → Add New**.
2. Enter the speaker's **Name** as the title.
3. Upload their photo using **Featured Image** (portrait works best).
4. Fill in the details box below the editor:
   - **Designation / Role**
   - **Talk Title**
   - **LinkedIn / Instagram / Website URL** (optional)
5. Use **Page Attributes → Order** (or menu order) to control slide order.
6. Click **Publish**.

- The homepage displays speakers in an **auto-scrolling carousel (5.5s speed)** with a **zoom-in focus** on the center speaker, arrow buttons, and dot indicators.
- If no speakers are published, the Speakers section is automatically hidden.

---

## 5. Manage Sponsors & Partners (Tier Hierarchy)

1. First, create the **Sponsor Tiers** under **Sponsors → Sponsor Tiers**:
   - `Platinum`
   - `Gold`
   - `Silver`
   - `General`
   - `In-Kind Partner`
2. Go to **Sponsors → Add New**.
3. Enter the sponsor's **Name** as the title.
4. Upload their logo using **Featured Image** (transparent PNG or white-background logo recommended).
5. Add their **Website URL** in the details box.
6. Select the correct **Sponsor Tier** on the right panel.
7. Click **Publish**.

### Automatic Display Order & Logo Sizing
Sponsors automatically display in this order with progressive logo sizing:
1. **Platinum Sponsors** (largest)
2. **Gold Sponsors**
3. **Silver Sponsors**
4. **General Sponsors**
5. **In-Kind Partners** (smallest)

Empty tiers are automatically hidden.

---

## 6. Manage Organizing Committee (Team)

1. Go to **Team → Add New**.
2. Enter the member's **Name** as the title.
3. Upload their photo using **Featured Image** (square photo recommended).
4. Fill in the details box:
   - **Hierarchy Group** — choose one of:
     - `Organizer / Licensee (Leadership)` — top leadership row
     - `Co-Organizer (Leadership)` — top leadership row
     - `Curator` — centered separate row below leadership (same card size as OC)
     - `Operation and Management` — unified 6-per-row OC grid
     - `Finance and Partnership` — unified 6-per-row OC grid
     - `Design and Creative` — unified 6-per-row OC grid
     - `Marketing` — unified 6-per-row OC grid
     - `Other / Supporting Team` — unified 6-per-row OC grid
   - **Role / Position** (e.g., `Organizer & Licensee`, `Design Lead`)
   - **LinkedIn / Instagram / Email** (optional)
5. Click **Publish**.

---

## 7. Manage FAQs

1. Go to **FAQ → Add New**.
2. Enter the **Question** as the title.
3. Enter the **Answer** in the main content editor.
4. Use **Order** to sort questions.
5. Click **Publish**.

---

## 8. Updating the Theme Later

If you upload a new version of `tedx-kathmandu-university.zip`:
1. Go to **Appearance → Themes → Add New → Upload Theme**.
2. Upload the new zip and click **Replace current with uploaded**.
3. Your Speakers, Team, Sponsors, FAQs, and Customizer settings are stored in the WordPress database and will remain intact.
