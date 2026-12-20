# TEDx Theme for WordPress

Custom WordPress theme for **TEDxKathmandu University 2027 — *Perceiving Perspectives***.  
Built for managing speakers, organizing committee members, sponsors, FAQs, previous editions, hero content, and buttons directly from the WordPress dashboard without touching code.

**Author:** [Prarabda Singh Mahat](https://github.com/Prarabda)

---

## Repository Structure (What to Keep on GitHub)

### Keep
- `tedx-kathmandu-university/` — the WordPress theme folder (all `.php`, `style.css`, `assets/`, `inc/` files)
- `Readme.md` — repository overview & GitHub-to-WordPress download instructions
- `WORDPRESS_GUIDE.md` — full WordPress admin & customization guide
- `tedx-kathmandu-university.zip` — publish in GitHub **Releases** *(recommended instead of committing repeatedly)*

### Optional / Skip
- `index.html`, `preview.html` — static HTML previews (only keep if you want a browser preview without WordPress)
- `nav Logo.png` — duplicate root asset (already inside `tedx-kathmandu-university/assets/images/nav-logo.png`)

---

## How to Download from GitHub & Install in WordPress

### Method A: Download from GitHub Releases (Recommended)
1. Open the repository's **Releases** page on GitHub and download `tedx-kathmandu-university.zip`.
2. In WordPress, go to **Appearance → Themes → Add New → Upload Theme**, select the zip, and click **Install Now**.
3. Click **Activate** (or **Replace current with uploaded** if updating).
4. Go to **Settings → Permalinks** and click **Save Changes** once so custom post type URLs work immediately.

### Method B: Download the Repository ZIP
> **Important:** GitHub's **Code → Download ZIP** wraps everything inside a `repo-name-main/` folder. WordPress requires `tedx-kathmandu-university/style.css` at the **top level** of the zip, so re-zip just the theme folder:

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
3. Upload `tedx-kathmandu-university.zip` in **Appearance → Themes → Add New → Upload Theme**, then **Activate**.

---

## Documentation

For Customizer settings, editable buttons, hero logo replacement, and managing Speakers, Sponsors, Organizing Committee, FAQs, and Previous Events, see the **[WordPress Setup & Content Guide](WORDPRESS_GUIDE.md)**.

---

## License

Licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).
