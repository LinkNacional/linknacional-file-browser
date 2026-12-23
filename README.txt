=== Document Library – File Browser ===
Contributors: linknacional
Tags: document library, file browser, documents, pdf viewer, folders
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 2.0.0
Requires PHP: 8.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Turn WordPress into a document library with a Gutenberg block or shortcode: folders, uploads, PDF and Office viewer, share links.

== Description ==

Document Library turns any [WordPress](https://www.linknacional.com.br/wordpress/) site into a searchable document library. Organize PDF, Word, Excel, PowerPoint, OpenDocument and image files into nested folders, upload them with drag and drop, and display the whole library on the frontend with the **Document Library block** (live, interactive preview in the editor) or the `[linkn_filebrowser]` shortcode.

**Use it for:**

* Client portals and internal intranets
* Product manuals, catalogs and press kits
* Course material and downloadable resources
* Any site that publishes documents for viewing or download

**Key Features:**

* **Gutenberg Block** — Place the library on any page with the Document Library block: configure folders, layout and visibility in the block sidebar and browse the real library in the editor preview
* **Hierarchical Folder System** — Create nested folders organized like a file explorer
* **Multiple File Uploads** — Drag & drop a multi-file queue with per-file progress; PDF, Word, Excel, PowerPoint, OpenDocument and images supported
* **Search Interface** — Quick file and folder search on the frontend
* **Collections** — Favorites, Recent, and Trash to organize what matters
* **Copy & Move** — Duplicate or relocate files and whole folder trees
* **Bulk Actions** — Select several items to act on them at once
* **Shortcode Scoping** — New `root` and `exclude` attributes to start from a folder and hide the ones you don't need
* **Fullscreen Viewer** — Open PDF, Office and image files in a popup with crisp zoom (PDF.js), page navigation and pan
* **Office Previews** — Word, Excel and PowerPoint files converted to PDF server-side so they can be viewed without being downloaded
* **Temporary Share Links** — Generate a per-file share link valid for 1 hour, usable outside the session and by AI tools
* **Per-File Download Restriction** — Keep a file viewable while blocking its download
* **Copy for AI** — Export a markdown document with the share links of the selected files
* **Protected Images** — Restricted images rendered on a canvas, with right-click and drag disabled
* **Detail Drawer & Toolbar** — Inspect file details and act from a refreshed admin and frontend workspace
* **Responsive Design** — Grid or list layout, adaptable to mobile devices
* **Breadcrumb Navigation** — Intuitive folder browsing
* **Flexible Shortcode** — Multiple configuration options

**Supported File Types:**
* Documents: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ODT, ODS, ODP, RTF, TXT
* Images: JPG, JPEG, PNG, GIF, WEBP

== Installation ==

1. Upload the plugin to the `/wp-content/plugins/linknacional-file-browser/` directory
2. Activate the plugin through the 'Plugins' menu in [WordPress](https://www.linknacional.com.br/wordpress/)
3. The plugin will automatically create the required database tables
4. Go to 'Document Library' in the admin menu to start organizing your files
5. Add the Document Library block to any page, or place the `[linkn_filebrowser]` shortcode

== Frequently Asked Questions ==

= How do I display the library on my site? =

There are two ways:

* **Document Library block (recommended)** — open the page or post, add the Document Library block and adjust folders, layout and visibility in the block sidebar. The editor shows the real library, so you can open folders and preview files before publishing. Works in block themes and classic themes.
* **Shortcode** — add a shortcode block and paste `[linkn_filebrowser]` (or one of the examples below) for fine-grained control or classic themes.

Both render the same library and accept the same options.

= How do I use the shortcode? =

The plugin includes an instructions panel in the admin area with practical examples and copy buttons.

Go to 'Document Library' in the admin menu for complete usage instructions.

**Basic usage:**
`[linkn_filebrowser]`

**Specific folder:**
`[linkn_filebrowser folder_id="1"]`

**Start from a folder and hide other folders:**
`[linkn_filebrowser root="Reports" exclude="Drafts,Archive"]`

**Different layout:**
`[linkn_filebrowser layout="list"]`

**Available layouts:** grid (default) and list

= Where do I find usage instructions? =

The plugin admin panel (Document Library > Help) includes instructions for:
* Adding the block
* Shortcode examples
* Copy shortcode buttons
* Usage tips

= How do I organize files into folders? =

1. Go to 'Document Library' in the admin menu
2. Read the instructions at the top of the page
3. Click 'Create Folder' to create a new folder
4. Navigate to the desired folder and click 'Upload Files'
5. Select multiple files for simultaneous upload

= How can users access the files? =

Users can:
* Navigate through folders by clicking on them
* Use the search bar to find specific files
* Download files by clicking on them
* Switch between grid and list views

= Is the plugin responsive? =

Yes! The plugin is built with responsive design and automatically adapts to tablets and smartphones.

== External services ==

This plugin sends an optional deactivation feedback to the Link Nacional API when the user chooses to submit it from the deactivation popup on the Plugins screen.

* Service: Link Nacional Feedback API — https://api.linknacional.com/v2/feedback
* Data sent (only on submit): plugin slug, selected reason, message text, email address (if the user fills it in), plugin version and the site URL.
* When: only after the user clicks “Send feedback and deactivate” or “Deactivate without feedback”. The skip button sends only the plugin slug, the reason "deactivated_without_feedback", the plugin version and the site URL; no message or email is sent.
* Service terms: https://www.linknacional.com.br/termos-de-uso/
* Privacy policy: https://www.linknacional.com.br/politica-de-privacidade/

== Screenshots ==

1. Frontend — Document library home with folders and search
2. Frontend — Folder with document and image files
3. Frontend — File details drawer with quick actions
4. Frontend — Fullscreen PDF and Office viewer
5. Admin — File Browser manager with folder tree, upload area and file cards

== Changelog ==

= 2.0.0 - 2026-12-21 =
* New Gutenberg block "Document Library" with an interactive editor preview: browse folders, open the details drawer and view PDF/Office files.
* Refreshed Help tab with block and shortcode instructions, copyable examples, and a fixed attributes table on desktop.
* Admin page renamed to "Document Library" and `root`/`exclude` defaults corrected.
* Listing repositioned as a document library (title, tags, short description and English/pt_BR screenshots).
* Optional deactivation feedback popup (external service documented in the readme).
* Bumped `Tested up to` to 7.2 and added an integration test suite with PHPUnit.

= 1.1.1 - 2026-10-05 =
* Uploads: added support for ODT, ODS, ODP and RTF documents.
* Copy link now generates the viewer link and automatically cleans up expired tokens.
* Copy for AI button on the frontend toolbar and the admin, standardizing the action across interfaces.
* Sanitized inputs and fixed Plugin Check warnings.
* Added translator comments to strings with placeholders and refreshed the pt_BR translations.
* Cleanup of orphaned previews when deleting files and in the daily cron.
* Updated screenshots and documentation.

= 1.1.0 - 2026-09-24 =
* Redesigned admin and frontend interfaces: sidebar collections, workspace toolbar, detail drawer, toasts, and a fully refreshed look.
* Favorites: mark files and folders as favorites and browse them in a dedicated collection (admin and frontend).
* Recent: a collection listing the most recently added files (admin and frontend).
* Trash: soft-delete items with restore, permanent delete, and empty trash (admin).
* Copy: duplicate files and whole folder trees.
* Move: move files and folders via drag & drop or the "Move to…" modal, with folder-cycle protection.
* Bulk actions: select multiple items to delete them at once.
* Uploads: drag & drop with a multi-file queue and progress; added WEBP support.
* Shortcode scoping: new `root` and `exclude` attributes to start from a folder and hide folders (case-insensitive).
* Database upgrade runs automatically on update (favorites/trash columns) without reactivating the plugin.
* Fixed the collection breadcrumb — it now shows only the selected collection, with its icon.
* Fullscreen viewer: open PDF, Office and images in a popup with crisp zoom (PDF.js), page navigation and pan.
* Office preview: Word/Excel/PowerPoint files converted to PDF server-side for viewing (without becoming a download).
* Temporary per-file share links (valid for 1 hour), usable outside the session and by AI tools.
* Per-file download restriction: the file stays viewable but cannot be downloaded.
* Copy for AI: exports markdown with per-file share links.
* Restricted images rendered on canvas, with right-click/drag blocked.

= 1.0.2 - 2026-08-03 =
* Bug: LiteSpeed adaptation loading.

= 1.0.1 - 2026-08-03 =
* Bug: Font Awesome script loading.

= 1.0.0 - 2026-07-27 =
* Initial release
* Complete hierarchical folder system
* Multiple file uploads
* Search interface
* Flexible shortcode with multiple options
* Responsive design
* Support for multiple file types

== Technical Details ==

**Database Structure:**
* `{prefix}linknacional_filebrowser_folders` — Stores folder information
* `{prefix}linknacional_filebrowser_files` — Stores file information

**Upload Directory:**
Files are stored in `/wp-content/uploads/linknacional-filebrowser/`

**Available Hooks:**
* `linknacional_filebrowser_before_upload` — Fires before a file upload
* `linknacional_filebrowser_after_upload` — Fires after a file upload
* `linknacional_filebrowser_before_delete` — Fires before a file deletion

== Support ==

For technical support, contact us:
* Email: contato@linknacional.com
* Website: https://www.linknacional.com.br

== License ==

This plugin is licensed under GPL v2 or later.

== Upgrade Notice ==

= 2.0.0 - 2026-12-21 =
New Gutenberg block with interactive editor preview, refreshed admin Help tab, and an optional deactivation feedback popup.

= 1.1.1 - 2026-10-05 =
ODT/ODS/ODP/RTF uploads, viewer share links with automatic token cleanup, a Copy for AI button, and Plugin Check fixes.

= 1.0.0 - 2026-07-27 =
* Documentation update and [WordPress](https://www.linknacional.com.br/wordpress/) coding standards compliance. No breaking changes.
