# Article Stats Badge for OJS

A small generic plugin for [Open Journal Systems](https://pkp.sfu.ca/software/ojs/) (OJS) 3.5 that shows how many times an article has been viewed and downloaded, right on the article page:

> 👁 1,234 views · ⬇ 567 downloads

Readers get a quick sense of how much attention an article has had, and authors can see their work being read, without anyone opening the statistics reports.

## Requirements

- OJS 3.5
- Usage statistics enabled and processed (the badge reads the totals that OJS's own statistics job already calculates)
- Works on both **MySQL/MariaDB** and **PostgreSQL**

## Installation

1. Download or clone this repository.
2. Copy it into your OJS installation as `plugins/generic/articleStatsBadge`. The folder name must be exactly `articleStatsBadge`, because OJS finds the plugin through it.
3. Log in as an administrator or journal manager and go to **Settings → Website → Plugins**.
4. Find **Article Stats Badge** under *Generic Plugins* and enable it.
5. Open any published article: the badge appears in the article details section.

To install it through the OJS plugin uploader instead, package the folder as `articleStatsBadge.tar.gz` (the archive must contain the `articleStatsBadge` folder) and use **Upload A New Plugin**.

## How it works

| Piece | What it does |
|---|---|
| `version.xml` | Tells OJS the plugin's name, type (`plugins.generic`) and main class. |
| `ArticleStatsBadgePlugin.php` | Registers a hook on `Templates::Article::Details`, the spot in the default theme's article page where plugins can add content. |
| `getCounts()` | Sums the article's rows in OJS's `metrics_submission` table: article page views (`ASSOC_TYPE_SUBMISSION`) and file downloads (`ASSOC_TYPE_SUBMISSION_FILE`). |
| `locale/en/locale.po` | All visible text, so the plugin can be translated. |

The query uses Laravel's query builder (which OJS 3.5 is built on), so the same code runs on MySQL and PostgreSQL, and values are passed as bound parameters rather than glued into SQL strings.

If the page has no article (for example, a theme that reuses the hook elsewhere), the plugin adds nothing.

## Styling

The badge is a `<div class="article-stats-badge">`, so a theme or the journal's custom stylesheet can style it, for example:

```css
.article-stats-badge {
  margin: 1rem 0;
  font-size: 0.9rem;
  color: #555;
}
```

## Translating

Copy `locale/en/locale.po` to a new folder for your language (for example `locale/ur/locale.po` for Urdu) and translate the `msgstr` lines. Keep the `{$views}` and `{$downloads}` placeholders: OJS replaces them with the numbers, so the word order can change freely between languages.

## Notes

- The numbers come from OJS's processed usage statistics, so a new view shows up after the statistics job runs (usually daily), not instantly.
- Downloads count the article's main files (galleys such as the PDF). Supplementary files are not included.

## Ideas for later

- A settings form to choose whether to show views, downloads or both
- Showing the badge on issue table-of-contents pages
- Caching the counts to avoid two queries on every article page view

## License

Distributed under the GNU General Public License v3, the same license as OJS. See [LICENSE](LICENSE).

## Author

Syed Ahmed Ali Shah — [ahmedalishah.vercel.app](https://ahmedalishah.vercel.app) · [GitHub](https://github.com/Ahmeds168)
