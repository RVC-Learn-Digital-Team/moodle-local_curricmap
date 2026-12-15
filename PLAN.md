# PLAN — local_curricmap

Build tracker for the plugin. The full design is maintained in the RVC
`sofia_api_explorer` umbrella project (`LOCAL_CURRICMAP_DESIGN.md`,
`IMPLEMENTING_SOFIA_GRAPH_IN_MOODLE.md`, `SOFIA_GRAPH_DOCUMENTATION.md`); this file tracks
*progress against it* and records the constraints a contributor needs without opening the
umbrella repo.

## Operating constraints (decided)

- Sofia API sync: **at least daily, at most hourly**; Sofia rate limit is **60
  requests/hour per site** — the sync design budgets ≈ 9/hour worst case.
- **Sofia rows are immutable in Moodle** (`source='sofia'`, written only by sync, enforced
  in the storage layer). CSV (`source='csv'`) and manual (`source='manual'`) rows are the
  mutable path. CSV import ships **disabled by default**.
- **No student access to Sofia** — Sofia deep links render only to holders of
  `local/curricmap:viewstaffmeta`.
- Sync strategy: **Compare API as change detector (1 request), full snapshot as the
  transactional apply mechanism** — validated against real captured revision pairs
  (July 2026; the fixtures live in the umbrella repo under `sofia_probe/change_control*/`).
- Binding capability is **Phase 1, API-first**: generic store (course/section/activity/
  sub-activity ↔ any node, soft-typed relations), no mapping UIs.
- Moodle 4.5 LTS baseline; no runtime dependencies beyond core (`\core\http_client` for
  HTTP so the Sofia client is mockable in PHPUnit).
- Databases: **MySQL 8.4 (RVC production)**, MariaDB 10.6.7+, PostgreSQL 13+ (dev/CI).
  CI matrix runs Postgres 14 and MySQL 8.4; anything DB-specific is a bug.

## Shared content mapper — agreed 2026-11-12/13, implementation in progress

Canonical decision: umbrella `MATCHING.md` §4.4. This supersedes the separate
site-admin/course content-editor approach and central content mappings being
read-only to course staff. Course affiliation remains site-admin-only.

- [ ] One hierarchy/content mapper reached from both entry points; display
      section summaries, label text, activity descriptions and book/chapter text.
- [ ] Permit authorised course administrators to overwrite existing central
      section/subsection/activity/chapter mappings; reconcile page, fragment and
      API checks without permitting course-affiliation changes.
- [ ] Allow a session/outcome at multiple locations; remove course-wide node
      exclusion and prevent duplicates only at the same address/node/relation.
- [ ] Individual expand/collapse, Expand all changing to Collapse all, and
      Show only top sections / Show all. Top-section view is presentation only;
      individual branches remain expandable and pending selections survive.
      Brian confirmed 2026-11-13: Show all reveals the hierarchy with text
      closed; Expand all opens the text too, becoming Collapse all. Collapse all
      closes text previews; Show only top sections closes hierarchy branches.
- [ ] Verify the Nursing APD1 2025/26 Week 6 example: two subsections, one label
      with visible text and four resources; verify book/chapter text separately.
- [ ] Verify both roles and both entry points, including initially unloaded
      content, then the TinyMCE/filter/presenter consumers. Companion plans carry
      the decision; implementation and restored-course validation remain pending.

Local implementation is on `next_steps`: the site/course routes share one editor,
content and chapter text have previews, both binding scopes display, content edit
permissions are shared, affiliation remains site-managed, and subsection ancestors
participate in resolution. Seven synthetic hierarchy/content regression tests pass.

2026-11-19, v0.37.0 (`2026111900`): selectable session/outcome suggestions now
include source evidence and related child outcomes. The shared content mapper uses
per-item atomic Save/Cancel with retained drafts on failure and no page navigation.
More curriculum searches the whole permitted course curriculum and displays results
beneath the content. It does not use the TinyMCE plugin. Academic years are parsed
from four-/six-digit tokens anywhere in idnumber, including `VN1201_A_Y_202627_1`;
standalone year searches accept the same spellings without consuming full code keywords.
Course affiliation permissions and the binding/resolution contract are unchanged.

- [x] Seven PHP regressions cover saved session/outcome sets, repeated locations,
      replacement of central content, atomic rejection, chapters, permissions,
      scoped search and selectable manual-text evidence.
- [x] Browser checks use PHP-rendered synthetic controls and the generated AMD,
      covering independent drafts, cancellation, failed-save retry, empty saves,
      search selection, stale responses and narrow-screen overflow.
Release validation: Moodle 4.5/PostgreSQL isolated suite — 127 tests, 2224
assertions, 122 passing; the same five pre-existing failures/errors remain in
content hints, derivation and sync. All eight added regressions pass. Five lazy-load
JavaScript tests and fifteen browser checks pass. Grunt ESLint/Rollup passes with
only the three existing `nodeselector.js` warnings; generated source maps match.
PHPCS reports the existing 115 errors / 2 warnings; new PHP files have no findings.
Desktop/narrow-screen screenshots are in the ignored local
`test_results/content_picker_preview/` directory. Live restored-course and MySQL
validation remain outstanding. Test containers were removed; reusable test/build
volumes remain. Moodle core and managed plugin checkouts were not modified.

- [ ] Brian: deploy through the managed plugin workflow, complete the Moodle upgrade,
      and verify both entry points on the restored nursing course. Inline TinyMCE
      editing is explicitly excluded; existing consumer behavior needs live validation.

2026-11-18, v0.36.1 (`2026111800`): fixed both content fragment callbacks to reuse
Moodle's already-validated context instead of calling `require_login()` after the
theme is initialised. The requested course must match that context, and mapping
capabilities remain required. Ten endpoint regressions now pass through
`core_external::get_fragment`, covering nested section text, both administrator
roles, mismatched contexts, student denial and site-only course affiliations.

All four AMD modules were rebuilt with Moodle's official Grunt ESLint/Rollup tasks
in the existing standalone Docker build service, with core mounted read-only.
Five JavaScript regressions pass against that build; source maps and syntax match.
The build has three existing callback warnings in `nodeselector.js`. The approved
isolated Moodle 4.5.16+/PostgreSQL PHPUnit run has 119 tests: 114 pass, with five
pre-existing failures/errors in content hints, derivation and sync (also present
in the before-fix baseline). PHPCS reports 118 existing errors and two warnings;
there are no new findings in the fragment fix or new endpoint tests.

The build and test containers were removed; cached build/test volumes remain.
Logs are ignored under `test_results/fragment_lifecycle_20261118/`. No playground
core, installed plugin checkout or live database was changed. Browser checks and
restored-course testing remain pending; the unchecked items above await that
validation. The build procedure and mandatory version bumps are in README.md and
AGENTS.md.

## Milestones

### M1 — Scaffold (this release, v0.1.0)

- [x] Installable skeleton: version.php, language strings, settings page stub
- [x] Capability definitions (managesync, importcsv, editmanual, viewstaffmeta,
      managebindings)
- [x] Privacy null provider
- [x] CI: moodle-plugin-ci (lint + PHPCS) green
- [ ] Repo pushed; umbrella repo submodule pinned

### M2 — Schema + derivation

Decisions (July 2026): trust the API — `?coalesce` output stored as-is, `sortorder` =
index in the parent's `children` array (no re-implementation of Sofia ordering); the
grouping-label column is named `grouplabel` (`grouping` is reserved in PostgreSQL); all
nine tables ship in `install.xml` up front (forward-only migrations); node ids are stable
across syncs (upsert by UUID), edges/nodetags rebuilt wholesale.

- [x] `db/install.xml`: all nine tables — programme, node, edge, tagfield, tagoption,
      nodetag, synclog, audit, binding (design doc §1); `db/upgrade.php` creates them on
      scaffold-era installs via `install_one_table_from_xmldb_file`
- [x] `\local_curricmap\local\derive`: role derivation, `grouplabel` extraction,
      path/depth/sortorder assembly — pure functions, table-driven; natural sort for
      csv/manual rows only. Verified against the full revision-A fixture (1,496 rows,
      role counts exact) on PHP 8.2
- [x] Golden fixture corpus copied into `tests/fixtures/` with provenance notes (repo is
      private — approved for inclusion), plus the natural-sort test vectors; PHPUnit
      suite in `tests/local/derive_test.php`; PHPUnit step added to CI
- [x] Install/uninstall clean on Moodle 4.5.3/Postgres 14 — verified 8 July 2026 on the
      docker playground: upgrade path created all nine tables (incl. `grouplabel` and
      the unique uuid / dual-direction edge indexes); CLI uninstall removed all tables,
      capabilities and config; reinstall from install.xml restored version 2026070710,
      9 tables, 5 capabilities, 9 role grants — both creation paths proven
- [ ] CI green on GitHub (PHPCS zero errors + PHPUnit) — confirm on the Actions run for
      the M2 push

### M3 — Sofia client

Decision (July 2026): API debug logging is **database-backed** (`..._apilog` table) —
production is load-balanced so local files are per-node/ephemeral, and FR-SOF-7 needs
the error log admin-visible. Errors always logged; success + response preview only when
`enabledebuglog` is on; tokens/credentials never logged; daily cleanup task with
configurable retention (default 30 days).

- [x] OAuth2 client-credentials on `\core\http_client`, token cache (MUC), single 401 retry
- [x] `metadata() / nodes() / tree() / compare()` with key-only query options
- [x] Rate-limit header tracking (persisted to config for admin visibility) +
      configurable refusal floor (`ratelimitfloor`, default 10)
- [x] API debug log: `apilog` table + `enabledebuglog`/`apilogretention` settings +
      daily `cleanup_task`
- [x] Real settings page: base URL, client id, client secret (passwordunmask), rate
      floor, debug log, retention
- [x] PHPUnit via Guzzle MockHandler: token flow + caching, 401 single-retry, second-401
      failure, 5xx (always logged), invalid JSON, rate-floor refusal, header
      persistence, debug on/off logging, token-body never stored, unconfigured refusal,
      compare path, log cleanup
- [x] Secrets in Moodle secret config; TLS verification always on (core default, never
      touched)
- [x] Verified on playground 9 July 2026: upgrade to 2026070800 created `apilog`,
      cleanup task registered, settings stored. **Live smoke test against
      `rvc-vetmed-test` passed**: OAuth token obtained, 17 metadata fields,
      `compare LATEST/LATEST` resolved hash `12ac3c30…` (= change-control revision C),
      rate headers captured (49/60 remaining) and persisted; debug log recorded
      token + 2 GETs correctly (no token body stored). First real-world error was
      also captured correctly by apilog (401 on a corrupted 146-char secret —
      re-pasting at the spec's 128 chars fixed it)
- [ ] CI green on both DBs for the M3 push — confirm on the Actions run

### M4 — Sync engine (full sync)

Note: the engine already uses `compare(label, label)` as its first request, so hash
discovery **and** no-op change detection ship with M4 (1 request when nothing changed);
M5 upgrades this to a full change report + admin UI.

- [x] Snapshot apply: upsert nodes by UUID (ids stable — verified across a captured
      move), rebuild edges/tags wholesale (two-pass), recompute
      path/sortorder/role/grouplabel, soft-delete missing (content kept), tag schema
      synced with pruning, transactional per programme
- [x] Synclog with per-run statistics, request count and rate headroom
- [x] Golden-master tests (PHPUnit + verified pre-push via a rollback harness on real
      Postgres): sync A → exact corpus counts (1,496 stored, 3,786 implements, 14
      strands, 79 strand outcomes, 10 tag fields / 259 options); resync → noop with 1
      request; forced reapply → zero row changes; **B-over-A and C-over-B reproduce the
      captured change-control deltas exactly** (incl. role re-derivation on a move, new
      uuid for the recreated folder, schema field add/remove, and the sibling
      sort-shift nuance); failure before write and mid-apply DB failure both roll back
      with the previous revision intact
- [x] Scheduled task (default hourly, 55-min self-guard per programme) + adhoc task +
      `cli/sync.php` (--programme, --force); `programmeslugs` setting +
      `ensure_programmes` (removing a slug disables, never deletes)
- [x] Verified live on playground 9 July 2026: upgrade to 2026070900, tasks
      registered; **first live sync mirrored vet-med in 4 seconds** (1,495 nodes,
      3,791 edges, 1,186 tags, 3 requests, 57/60 remaining) at revision `12ac3c30…`
      (= change-control revision C — role counts match it exactly, including the
      moved outcome as a sessionoutcome); live noop rerun = 1 request, zero rows
- [ ] CI green on both DBs for the M4 push — confirm on the Actions run

### M5 — Change detection + admin UI

- [x] Compare-API change check before apply — shipped with M4; M5 upgrades it to
      compare **from the stored hash**, so each changed sync also records a
      human-readable delta report (counts + first 15 change summaries) in the synclog
      ("Initial full sync." on first run)
- [x] Golden-master: B-over-A applies the captured delta (M4) — now also asserts the
      change report is stored
- [x] Admin **status page** (`status.php`, registered as an external admin page and
      linked from settings): connection **Test button** (1 compare request → revision
      hash, latency, remaining budget, or the error), per-programme Sync now / Force
      full sync (inline, FR-SOF-5), programme table (revision, status, active nodes),
      recent sync runs with reports, recent API errors, sync-log **CSV export**
      (FR-SOF-3/7)
- [x] Robustness fix found by the pre-push harness running against a live-synced site:
      node upsert now keys on uuid **globally**, so a programme slug rename adopts
      existing rows instead of colliding on the unique uuid index; soft-delete strictly
      scoped to the synced programme (csv/manual rows with null programmeid are
      untouchable by sync)
- [ ] Behat admin flows — deferred to M10 hardening (CI has no Behat lane yet; the
      status page logic is exercised manually and via the underlying engine's PHPUnit)
- [ ] Verify on playground after push: upgrade to 2026071000, status page renders,
      Test connection button green, Sync now buttons work, CSV downloads; CI green

### M6 — Service API + caching

- [x] Query surface (`\local_curricmap\api\curriculum`): programmes / years / strands /
      strand_outcomes / units (grouplabel roll-up with counts, first-appearance order) /
      sessions (grouplabel+subtype filters) / session_outcomes / node (resolves
      soft-deleted, flagged) / children / subtree (path-based, depth-limited) /
      implements_targets / implemented_by (reverse edge index) / tags / tag_schema /
      search (title+code, case-insensitive). Note: `implements()` from the design doc
      is named `implements_targets()` — reserved word
- [x] MUC `queries` cache keyed on a stamp of all programme revision hashes — sync
      invalidates by key change, no purging
- [x] Read-only external functions (`get_programmes`, `get_children`, `search`) for the
      picker/AJAX, capability-gated (`viewstaffmeta`) in the calling course context
- [x] PHPUnit: full query surface against revision A (incl. Locomotor no-labels
      fallback, AH unit ordering, traceability in connection order, 102-node subtree),
      soft-delete + cache invalidation across an A→B resync, external function shapes +
      student-refusal
- [ ] Query-count ceilings (perfdebug) — deferred until the presenter's render path
      exists to measure against (M10 with NFR-2)
- [x] Live-verified on playground 10 July 2026 against the real mirror: strands in
      order, AH's 14 unit labels (Unit 1 first, 7 sessions), Locomotor no-label
      fallback, implemented_by(LO58) = 14 session outcomes, accreditation tags with
      display keys, 102-node subtree at 1.2ms cold / 0.2ms warm (≫ inside NFR-2)
- [ ] CI green on both DBs for the M6 push (multi-line call style fixes included) —
      confirm on the Actions run

### M7 — Mutable sources

- [ ] Manual CRUD (course-scoped, `editmanual`), audit log; replace privacy null provider
      with full metadata provider
- [ ] CSV import/export port from `mod_curriculummapexp`: dry-run → transactional commit,
      `enablecsvimport` setting (default off) + `importcsv` capability
- [ ] Immutability tests: no write path can touch `source='sofia'` rows; CSV rows with a
      Sofia UUID rejected per-line; export carries `source`, importer refuses it back

### M8 — Binding API

Decisions (July 2026): five address levels — `categoryid` (nullable, nested categories
resolved via ancestor walk) → course → section → cm → sub-activity; `courseid` nullable
only for category bindings; `scope` column `central|course` — central = admin/API
authored (locked for course staff), course = shared-editable by managebindings holders
(editing teachers and up) with usermodified audit. Runs **after mod_curricmap's renderer
(its M2)**, before the presenter's mapping-aware defaults.

Further decisions (July 2026, pre-build discussion): no users in mappings; relations v1
= `anchor` (default course scope, multiple allowed/ordered) + `related`; binding rows
carry `sortorder`; bindings are year-pinned (rollover = bulk-create new mappings for new
courses; old courses/bindings stay intact); **node resources** in the same milestone
(`_resource`: node + optional course scope + free-string type from a seeded vocabulary +
label/url) so mapped locations inherit "related learning content"; **named node groups**
as optional phase 2; external access via declared ws + manual service account, contract-
tested from the `moodle_mapping_api_test` Python repo; bulk relationship import is
separate follow-on work; the presenter's programme/scope picker consumes `resolve()` for
defaults once this lands.

- [x] Binding table (+categoryid, +scope, +sortorder) + resource/group/groupitem tables;
      service API: bind/unbind (idempotent), for_course/for_node, orphaned,
      resolve(location) — deepest-match incl. ancestor categories — anchors(courseid);
      resources API (add/delete/for_node/for_nodes/query with case-insensitive type
      filter, suggested_types from the resourcetypes setting) (v0.8.0)
- [x] Event observers: course_module_deleted / course_section_deleted / course_deleted /
      course_category_deleted → bindings marked orphaned, never silently deleted (v0.8.0)
- [x] Tests: all five address depths, ancestor-category resolution, permission denial,
      central-scope lock, orphaning on module deletion and on Sofia soft-delete (v0.8.0)
- [x] External functions (bind, unbind, resolve, list_bindings, add_resource,
      delete_resource, list_resources — by node and/or type with optional course scope —
      list_resource_types) + declared service `curricmap_mapping` (enabled, authorised
      users) bundling the curriculum read functions and core_course_get_categories/
      _get_courses/_get_contents so one manual token drives address building; ws
      round-trip + permission tests (v0.9.0)
- [x] Per-course "Curriculum mappings" page (mappings.php via course navigation):
      grouped by location (inherited categories read-only, whole course, sections,
      activities), anchors summary, scope badges with central rows locked for course
      staff, orphaned section, add-mapping form (location + programme year + all-roles
      node autocomplete incl. outcomes + relation, central scope admins only) (v0.10.0)
- [x] Contract tests from the `moodle_mapping_api_test` Python repo against the ws API
      (13 tests green against the live playground; contracttest-tagged rows self-clean)
- [ ] Named node groups (phase 2, optional)
- [ ] Investigate binding survival across course backup/restore/duplication

### M9 — Central course matching (site admin)

Signals evidence base and rule derivation live in the `moodle_mapping_api_test`
repo (`MATCHING_SIGNALS.md`, the Python matcher prototype and the production
extract fixtures) — the prototype stays the offline rules lab. Agreed scope
(July 2026): course matches target programme-year nodes ONLY (the anchor = the
affiliation); no-idnumber courses are matchable (support courses need mappings
too) but hidden by default behind the "Only courses with idnumber" toggle;
years below the discovery floor are out of scope; fuzzy = lowercase whole-word
overlap, suggestion-only; harmonised academic year = first four digits of the
year token; rules are data (the `matchingrules` setting), so conventions
evolve without releases; UI language says "match" — "anchor" stays internal.

- [x] Matching engine (`local\matcher`): idnumber year parsing (both estate
      dialects + the range-spelling exception), name/category year fallback with
      unicode-dash normalisation, alias rule table -> slug + year-node narrowing,
      whole-word overlap fallback, statuses match/suggest/nocoverage/noyear/
      nomatch/skipped; `matchingrules` admin setting (JSON, shipped defaults);
      PHPUnit over the production conventions (v0.11.0)
- [x] `course_mapping.php` admin page (managebindings at system context), UI
      designed with Brian via mockups, two directions: match by Moodle course
      (per-row proposal dropdown: proposals + all programme years) and match by
      Sofia curriculum (pick a programme year, courses ranked by fit — already
      matched / matched / suggestions / search results); toolbar = keyword+year
      search, idnumber toggle (default off in Sofia mode), show filter
      (matched / unmatched / already matched / all incl. skipped); explicit
      per-row tick + select-all, nothing preselected for apply; confirm creates
      central-scope anchor bindings (idempotent) (v0.11.0)
- [x] Admin settings restructured into a plugin category (General settings /
      Course matching settings / status page / matching page) per the Quiz
      pattern (v0.11.0)
- [x] Click-test round 1 fixes (v0.11.1): toolbar unified into one auto-
      submitting GET form (search text + every filter travel together — the
      old split forms lost checkbox state on select change); picking a
      proposed match ticks the row's apply checkbox (AMD
      `local_curricmap/course_mapping`, hand-built artifact); Show options
      carry live row counts so empty views explain themselves; checkbox
      renamed "idnumber only"; new "include strands" toggle adds strand nodes
      as match targets (strand-shaped courses like PVP match their strand,
      word overlap ranks it above the year node — amends the year-level-only
      rule); delete icon per entry in Current matches (central course-level
      rows only) so the page covers create/read/delete — "update" = remove +
      re-match
- [x] Round-3 simplification (v0.11.3) after widget regressions: rich search
      lives in exactly ONE place — the Sofia node select (core autocomplete,
      substring anywhere; resubmits only on a real selection, never on clear).
      Course-mode row dropdowns are short native selects holding only the
      engine's proposals (form-autocomplete cannot see optgroup children, which
      had blanked them); manual map-course-to-anything is Sofia mode's job.
      Auto-submit only on controls whose change requires new data
- [x] Slug-year selector (v0.11.4, Brian's design): one programme×year filter
      in the toolbar, both modes, blank = everything. Narrows what nodes are
      OFFERED (never what the engine proposes): Sofia node select options, and
      course-mode row dropdowns — blank keeps rows proposals-only (native),
      a selected slug-year adds that year's nodes (+strands when toggled) as a
      flat searchable list (autocomplete works on flat lists). Also: unmatched
      band redefined = no proposal AND no current match (already-matched
      courses stop counting as unmatched)
Click-test findings 2026-07-11 (course mode; auto-match itself confirmed "right
first choice every time"):

- [ ] Show filter: "matched proposals" mixes already-applied and pending rows —
      add a band for pending-only (proposal exists AND no current match, the
      "unmapped matched"), so the working view empties as matches are applied
- [ ] Slug-year filter leaks: with vet-nur 2023-24 selected, vet-med 2026
      proposals (courses and strands) still appear in row dropdowns — decide:
      when a slug-year is chosen, hide off-filter proposals from the dropdown
      too (proposals were deliberately unfiltered in v0.11.4; Brian finds the
      leak confusing, so filter them — the proposal still shows via the badge/
      status, just not as a pickable option outside the filter)
- [ ] Plugin admin pages need cross-navigation: each page in the Curriculum map
      category (General settings / Course matching settings / Status / Central
      course matching) gets links or a dropdown near the top pointing to the
      others

Deeper-mapping decisions (Brian, 2026-07-11 — full write-up in the umbrella
overview §5): binding grains restricted to course / section / activity module /
**book chapters only** (no other sub-module types); sections are usually weeks
(week N = lectures + support material), so section bindings mostly mean "week N
teaches these units/outcomes"; **mapping precedes material** (week bindings
exist before the lecture is recorded — the platform's engine appends recordings
as node resources later via the ws API, a separate external build); rollover is
its own automation, not part of the matching pages.

- [x] `section_module_mapping.php` (v0.12.0) — design agreed via corpus + live
      mirror evidence (no `unit` nodes exist: units are session grouplabels,
      so targets are strand/session/outcomes/assessment): entry from
      course_mapping rows ("Map course content") or on-page course finder;
      requires a central match (pool = subtree of the matched nodes); toolbar
      = section filter + module-type filter + course switch; sections propose
      strands via synonym-aware title containment (`matcher::match_title`,
      `synonyms`/`mincontainment`/`skipsections` in the rules JSON — CVRS→
      Cardiovascular & Respiratory etc., 100% hint rate on the GAB corpus
      names vs live mirror); modules propose sessions AND outcomes with
      cascading pools (section→strand narrows its modules; module→session
      adds that session's outcomes; unnarrowed pools >300 offer hints only);
      housekeeping badge; same tick/apply/remove grammar; all bindings
      central-scope anchors. Weeks never name-match (no week concept in
      Sofia — weeks move; recordings arrive via the platform engine).
      Grouplabel/unit filtering deferred (agreed)
- [x] `study_resources.php` (v0.13.0) — the resources half of the two-edge
      model gets its UI: node-first (slug-year → searchable node picker),
      subtree roll-up table (a strand shows its sessions'/outcomes' material
      with the owning node named), add form (vocabulary dropdown + custom-type
      override + label + URL; unscoped only — course scoping stays API-only
      per agreement), delete, idempotent on node+url. Cross-links from content
      mapping: every bound node in Current matches shows "resources (N)"
      linking into the page pre-filtered (slug-year derived from the composed
      key). Bulk population remains the platform engine's job via ws
- [x] Study resources course-first rework (v0.13.1, Brian's workflow ruling:
      "select a course, find all mappings, then for each add one or more
      resource links"): courseid mode lists EVERY central mapping of the
      course (whole course / sections / activities, in binding order) with
      each node's resources inline and a per-row add form — the whole
      attach-resources pass is one page, no node hunting. Node-first view
      kept for curriculum-wide curation (subtree roll-up); course finder in
      both views; content mapping header links to the course view
- [ ] Grouplabel ("unit") filtering on the content mapping page — narrow a
      matched strand's session/outcome pool by unit label (deferred from
      v0.12.0 by agreement)
- [x] Book chapter mapping (v0.14.0) — integrated as a chapter VIEW of
      section_module_mapping.php (?bookcm=), not a separate file (Brian's
      revision of the 2026-07-14 plan): book rows in the lazy activity lists
      link "Map chapters (N mapped)" → book-name heading, chapter rows with
      hints + multi-select pickers, "Match selected chapters" + Back button.
      Address = cmid + mod_book + chapter subitemid. Books remain the ONLY
      sub-module grain in v1
- [x] Content mapper redesign (v0.14.0, click-test driven): ALL sections
      always listed (no expand to see counts) with per-section
      activities/mapped and chapters/mapped counts computed server-side;
      strand proposal shown ONLY when the pool is ambiguous (>1); activity
      mapping rows lazy-load per section via the fragment API
      (lib.php fragment callback + contentmap helper class, rows join the
      page's form); section + module-type filters are MULTI-select chips
      applied by Go (multi never auto-submits); apply button repeats every 4
      sections; no forced mapping anywhere (collapse = cancel)
- [ ] API character split (agreed 2026-07-14): course/content mapping ws is
      read-oriented — its role is letting the curriculum_mapping platform
      extract Sofia graphs + Moodle mappings WITHOUT the Sofia API; consider
      withdrawing/locking external bind/unbind for v1 (writes stay in the
      admin UI). The resource ws becomes the CRUD surface for external
      inserts (Panopto engine, library) — may slip past v1
- [x] Teacher-resources groundwork (v0.15.0/2026071400 — design in umbrella
      TINY_FILTER_CURRICMAP_DESIGN.md §7): new course-context capability
      `local/curricmap:managecourseresources` (default editingteacher);
      `visible` flag on the resource table + upgrade step (hide/show via
      resources::set_visible; viewer reads exclude hidden by default, admin
      surfaces pass includehidden — global resources always display and
      cannot be hidden); resources::can_manage() splits course-scoped CRUD
      (managecourseresources OR managebindings in course) from institutional
      (managebindings at system) and gates add/delete/set-visibility ws; NEW
      ws local_curricmap_set_resource_visibility (service updated);
      curriculum::parent() for the filter's up-one-level link; course study
      resources section on mappings.php (list + hide/show + confirmed delete
      + add form offering the course's bound nodes; name AND url required).
      All ws were already ajax=>true. Verified: phpcs clean + rolled-back
      /tmp harness against the live mirror; new PHPUnit tests
      (test_resource_visibility, test_resources_can_manage) run in CI after
      push. NOTE: list_resources ws now returns hidden rows too, with a new
      `visible` field — check the pytest contract suite for strict asserts
- [x] mappings.php picker fixes (v0.15.3/2026071403, Brian 2026-07-16):
      programme-year select sorted alphabetically (curriculum::programmes now
      orders slug ASC, versionlabel ASC — benefits every caller incl. the
      status page); node autocomplete's empty-query starting points now list
      each year FOLLOWED BY ITS STRANDS (new optional withstrands param on
      the get_children ws; strand-shaped courses like Alimentary map to a
      strand directly — typing always searched all roles, but nobody could
      see that). nodeselector.min.js regenerated via the babel transform
      (replacing the hand-built artifact); uuid-dedup between starting
      points and search results. Tests: programmes ordering + interleave
      assertions; harness-verified against the live mirror
- [x] Strict-lock hardening (v0.15.2/2026071402, Brian's click-test rulings
      2026-07-16): (1) mappings.php honours role switching — a role-switched
      admin sees exactly what a real teacher could (central rows undeletable);
      real teachers were always blocked (system-capability check). (2) NEW
      resources::within_course_scope(node, course) — anchor-or-below check —
      enforced in the add_resource ws for course-scoped adds by non-central
      users: teachers can only attach resources within the course's centrally
      mapped scope (unmatched course = nothing qualifies); central users and
      the platform engine unrestricted. New lang string errorresourcescope;
      two new ws tests (scope lock + edges); harness-verified on live mirror
- [x] Subtree-limited search (v0.15.1/2026071401, for tiny's strict-lock
      picker): curriculum::search gains an optional $ancestoruuid (path-LIKE
      restriction, ancestor included; unknown/deleted ancestor returns []);
      ws local_curricmap_search gains the matching optional ancestoruuid
      param (programmeid stays 0-for-all — the ancestor determines the
      subtree). PHPUnit assertions added to test_query_surface; verified via
      read-only harness against the live mirror
- [x] Graph-export ws (v0.16.0/2026071410, Brian go 2026-07-16 — the bulk
      extraction surface for the platform's sofia loader and the external
      mapping engine, closing the "picker-shaped exports only" gap):
      curriculum::nodes() (per programme, optional subtree, includedeleted,
      paged, uncached) + curriculum::edges() (both ends as composed keys);
      NEW ws local_curricmap_get_nodes (payload rebuilds the tree offline:
      parentuuid — with out-of-page parents resolved in one extra query —
      role/subtype/code/title/description/grouplabel/sortorder/depth/
      sofiaurl/pebblepad/source/sourceversion/deleted/timemodified, plus
      programme block with revisionhash and a paging-safe total) and
      local_curricmap_get_edges (sourceuuid/targetuuid/connectiontype/
      sortorder); both require viewstaffmeta at SYSTEM context (staff/
      integration surface — course-level teachers refused); service updated.
      Consumers: learning_tools_content_api CSVs (course_id/cmid/section_id/
      chapter_id = ready-made binding addresses + clean_text matching
      corpus) on one side, bind/unbind on the other — the extraction→match→
      bind loop is now fully closed over the ws. Tests: test_graph_export
      (tree reconstruction, paging, subtree, deleted flags, implements edge
      pair, type filter) + permission test. Contract-suite additions pending
- [x] LO-code display fix (v0.16.1/2026071411, Brian 2026-07-17): both
      course_mapping.php's proposal label and contentmap::label() (content
      mapper's dropdowns) now show the node's code — data was always 100%
      populated on outcomes (UG1-AH-LO8 format), only these two label
      builders never included it; mappings.php and tiny already did
- [x] Strand-code legend synonyms (v0.16.2/2026071412): the 21-code master
      legend from Brian's strand-map tooling folded into the shipped default
      synonyms (ah/alim/cs/devb/dops/loc/loco/lym/pmvph/pos/repr/rs/sebm/
      skn/urn/vph added; 'end' EXCLUDED — proven false-positive on "END OF
      ..." titles; 'nma' excluded — no Sofia strand). Evidence: legend codes
      appear as real tokens in 57.8k scanned titles (IAA 66, POS 31, PVP 23,
      CS 20 ...). NOTE: sites with a SAVED matchingrules setting do not
      inherit (top-level merge) — paste the new synonyms block into live
      settings by hand; fresh installs get them automatically. Full analysis
      in Documentation/SEARCH_AND_STRUCTURE_MATCHING.md
- [x] Generator listing updates (v0.19.4/2026071434, Brian's spec):
      --list_courses now leads with the course id column; NEW
      --list_programmes emits every slug/year/programme-year combination as
      CSV with strand counts — the lookup companion for --slug/--year/
      --programme_year/--strand_course. Verified live
- [x] `cli/empty_test_course.php` (v0.19.3/2026071433, Brian's ask after a
      spreadsheet error put generated content into the wrong strand
      courses): empty a course WITHOUT deleting it — all activities, then
      all sections above 0; course, settings and enrolments survive.
      --idnumber accepts CSV for several courses; DRY RUN by default, only
      --confirm deletes. Deleted modules route through the course recycle
      bin (recoverable for the retention window); binding observers mark
      module bindings orphaned; course-level central matches untouched
      (remove those on course_mapping.php if also wrong). Verified live:
      generate → dry-run → confirm → course intact with 0 activities
- [x] Cache-stamp fix (v0.19.2/2026071432, found live by Brian on vle-test —
      "vet-nur 2026 has 0 strands but 2025 works" after force-syncing the
      derive change): the MUC query stamp keyed on programme revision hashes
      ONLY, and a force full sync re-derives rows WITHOUT moving the Sofia
      revision — so cached years()/strands()/children() kept serving
      pre-rederivation results; which programmes "worked" depended on cache
      population order. The uncached ws get_nodes proved the mirror itself
      was correct throughout. Stamp now includes each programme's
      timelastchanged (bumped by every apply incl. forced; untouched by
      noop syncs, so normal caching behaviour is preserved). New test pins
      it. Interim remedy on any already-affected site: purge caches once
- [x] Sync log shows the year (v0.19.1/2026071431, Brian mid-force-sync):
      Recent sync runs table + the CSV export showed only the programme slug
      — with 12 slug×year rows you cannot see which years are done. Both now
      render slug:versionlabel (matching the notification format)
- [x] Modules derive as strands (v0.19.0/2026071430, Brian's Option A after
      the production-Sofia structure audit via the graph ws): production
      facts — bio-sc is ENTIRELY modular (51 Module nodes, 0 strands),
      vet-nur years are modular (11), and vet-med uses Modules for
      Veterinary Gateway (10) + Graduate accelerated (6); module outcome
      children were role 'other' (invisible to every role-filtered surface —
      why vet-nur/bio-sc always showed "0 strands"). Changes: (1)
      UNIT_SUBTYPE_ROLES gains 'Module' => strand — outcome children become
      strandoutcome automatically via the parent-aware rule; (2)
      STRANDOUTCOME_PARENTS gains 'year' — year-level outcomes (bio-sc MSci
      years etc.) bucket as strand outcomes; (3) get_nodes ws now exports
      the raw Sofia `type` letter (classification + platform use). Fixture
      counts unchanged (test corpus has neither shape). DEPLOY NOTE: role is
      computed at sync time and the change detector skips unchanged
      revisions — run **Force full sync** once per programme after this
      version lands, on every environment. REMAINING WAVE 2: vet-med has 42
      untyped containers under clinical years ("Anaesthesia" etc., ~574
      outcome children) — classify via the new `type` export after the next
      vle-test deploy, then decide their rule; also flag missing typeName to
      the Sofia/curriculum team as a data-quality issue. O-under-assessment
      (4 nodes estate-wide) left as 'other' deliberately
- [x] Generator --programme_year selector (v0.18.5/2026071426, from Brian's
      first rvc-vle-test run against PRODUCTION Sofia: "No strands under
      Veterinary Gateway"): programmes carry MULTIPLE year-role nodes (Year
      1..5, Gateway, GAB — even the playground has Year 1 + a strand-less
      Year 2); the script blindly took the first. Now: exactly one year node
      = auto; more than one = require --programme_year=<title|code|uuid> and
      list them WITH strand counts; strand-less pick = guidance + the same
      list. Also v0.18.4: --list_courses output switched from tabs to
      quoted CSV (terminals render tabs as spaces; fullnames contain commas)
- [x] Generator --list_courses[=N] (v0.18.3/2026071424, Brian's spec):
      tab-separated idnumber/fullname/shortname/categoryid listing; bare =
      whole site, =N restricts to category N INCLUDING subcategories (path
      prefix); unknown N refuses + prints the category list; runs before any
      sync requirement. Verified live incl. subcategory traversal
- [x] Generator --categoryid mandatory (v0.18.2/2026071423, Brian's ruling):
      creating a course without --categoryid (or with a nonexistent id)
      refuses and prints the available category list; --match_existing does
      not need it. All three paths verified live
- [x] `cli/generate_test_course.php` (v0.18.1/2026071422, Brian's spec
      2026-07-17) — test content from the mirror itself, because both
      playground AND rvc-vle-test are empty and learn-uat needs a partner
      ticket per deploy. Options: --strand_course=<title|code|uuid> (prints
      the strand list when not found), --idnumber=, --match_existing (append
      to the course with that idnumber), --strand_sections (loose pages/
      urls/labels instead of the default book-per-strand), plus --slug/
      --year/--maxsessions/--category. Generates: section per strand named
      from the strand, book with a chapter per session (chapter body =
      session description + its outcomes = real body-matching corpus),
      "General" + "Support Blocks" DECOY sections (skip rules), a
      red-herring page from a DIFFERENT strand (false-positive check), and
      a page of pre-authored inline+card filter placeholders. Idnumber
      defaults to the old-tool dialect so central matching proposes
      immediately. Sets the admin user (create_module checks capabilities).
      Verified on the playground: Locomotor course, 8 chapters with real
      body text, decoys and placeholders present; test course removed after.
      Port to other sites via standard course backup/restore (.mbz) — no
      CLI needed there
- [x] Skip-list additions + body-text matching (v0.18.0/2026071421, Brian
      go 2026-07-17): (1) skipsections gains anchored patterns ^general$,
      ^support blocks?$, ^welcome (&|and) overview$, ^learn guidance —
      ANCHORED so "General" is skipped but "General Pathology"/"General
      Anaesthesia" are kept (verified against the real corpus); is_housekeeping
      now html_entity_decodes the name (get_section_name returns &amp;-escaped
      text, so patterns stay human-readable). Reading List + Strand Overview/
      Learning Resources deliberately NOT added (Brian: keep reading list;
      strand-template sections hold real material — evidence below).
      (2) Body-text matching: matcher::match_body() (secondary signal, own
      stricter bodymincontainment 0.75 + bodyminwords 2 so long prose and
      single-word titles don't over-match); contentmap::body_text() pulls
      intro/content per type via content_to_text() (Moodle's own stripper —
      no PHP HTML-cleaning needed), capped 8000 chars; merged_hints() appends
      body hints for nodes the title missed, tagged " text" in the picker.
      Wired into activity rows AND the chapter view (chapters already had
      content in memory). Same "Course activities to map" gate — body reading
      only applies to already-mappable types, adds a signal, never a type.
      11/11 matcher+curriculum PHPUnit green; live body harness deferred
      (playground reinstalled without book content — logic covered by tests)
- [x] Search RANKING (v0.17.0/2026071420, Brian go 2026-07-17) — full design
      + findings in Documentation/SEARCH_AND_STRUCTURE_MATCHING.md.
      curriculum::search() rewritten from plain-LIKE-tree-order to OR-pool +
      coverage ranking: query tokens synonym-expanded (matcher::expand_tokens,
      extracted + shared so match_title and search agree), candidates matching
      ANY token pooled (cap SEARCH_POOL=400), ranked codematch > coverage
      (3-of-3 tokens beat 2-of-3) > title tightness > tree order; token
      matching is exact for <3-char tokens, prefix for 3+ ("cs" never matches
      inside "physics"; "locomot" finds "locomotor"). Code queries: whole code
      exact-first, single-token = code final segment (LO32 finds
      UG1-LOCO-LO32). Signature UNCHANGED so every consumer (mappings.php
      autocomplete, tiny dialog, ws, external) inherits it; ws contract shape
      unchanged (only ordering). Verified live: pos→Principles of Science
      strand 1st, cs cough→CVR strand 1st, locomotion(synonym)→Locomotor 1st,
      alim(legend)→Alimentary 1st, full+partial codes exact-first, 1-45ms.
      Legend synonyms now reach TYPED search, not just proposals — the "codes
      into search" outcome Brian wanted
- [ ] Course-structure positional matching (section number ↔ session
      sortorder, "Week N") — HYPOTHESIS, DOWNGRADED after the day-of-week
      finding (needs 3 structural dialects or VN-family-only scope); revisit
      only if body-text matching leaves gaps. See design doc §3
- [x] mappings.php UX round (v0.21.0/2026071450, Brian's click-test
      2026-07-18): (1) course-resources add form gets wrap spacing (gap +
      label margins in styles.css). (2) STRICT LOCK lands on the add-mapping
      form: anchored courses lose the free programme-year select (replaced
      by a static "Matched curriculum" line); the node picker gains
      data-ancestors (anchor years — a strand/module anchor widens to its
      parent year so sibling strands stay offerable) + data-exclude (nodes
      already mapped in the course); nodeselector.js locked mode: empty
      query lists the matched years' strands (minus mapped), typing searches
      ONLY within the matched subtrees via ancestoruuid — no other
      programmes or years, ever; unmatched courses keep the old free picker.
      New placeholder "Select additional strands below, or type to search" +
      locked help text. (3) Scope select (Course/Central) gets a help
      tooltip. (4) DELETE CONFIRMATIONS everywhere they were missing:
      mappings.php unbind, course_mapping.php remove-match,
      section_module_mapping.php unbind, study_resources.php delete — all
      now show an are-you-sure page naming the node/resource before acting
      (course-resources delete already had one)
- [x] Alias courses get strand suggestions (v0.20.1/2026071441, Brian's
      vle-test report: "include strands shows no strands for bio-sc/vet-nur").
      DIAGNOSIS BY ELIMINATION, all fact-checked: mirror data correct (ws
      probe: bio-sc 43-51, vet-nur 9-11 strands/year), cached strands path
      correct (get_children withstrands via ws), candidates()/content pools
      correct (playground harness with module-shaped rows), page wiring
      correct (authenticated fetch of course_mapping.php?strands=1 — sofia
      select DID contain the strands). ACTUAL BUG: matcher::match()'s alias
      branch — the alias node regex (year\s*{n}) names the YEAR, and when
      exactly one candidate survives it returned immediately with zero
      suggestions, so alias-matched courses (ALL VN*/BIO_SCI_HUB idnumbers)
      could never be offered their module-strand, however the course was
      named. Fix: the single-survivor branch now also scores the programme's
      strand candidates by word overlap and attaches them as suggestions
      beside the deterministic year best; strands-off behaviour unchanged.
      New matcher test (VN1202 → best Year 1 + AAHW1 module suggestion
      first) + harness green. NOTE: sofia mode + slugyear-filtered rows
      always offered strands correctly — course-mode PROPOSALS were the gap
- [x] Coverage / reporting page (v0.20.0/2026071440, Brian go 2026-07-18):
      `coverage.php` admin page (viewstaffmeta at system — read-only central
      staff) + testable `classes/local/coverage.php` calculator. Definitions
      locked: a node is COVERED only via content-grain bindings (section/
      activity/chapter — anchors are affiliation, not coverage); matched =
      active central course-level anchor; in-scope denominator reuses the
      matching rules' skip patterns. Page: estate summary line + hygiene
      strip (orphaned, rollover stragglers, resources/hidden), programme-year
      summary table (strands, sessions x/y, outcomes x/y, matched courses,
      content bindings) with drill-down per year → strand-by-strand coverage
      + matched-course depth table (sections/activities/chapters bound,
      mappings-page links). CSV exports for all three tables. Staleness
      definition fixed after live check: "live" years = the TWO most recent
      versionlabels per slug (same current+upcoming pair as sync tiering) —
      latest-only wrongly flagged every 2026 anchor because 2027 is synced
      ahead. PHPUnit coverage_test (anchor≠coverage, grain depth, skip
      rules, orphan counter); harness-verified against live playground data
      (13 matched courses, 2/330 sessions, real numbers). Later: feed the
      engine's worklist via ws when the engine wants it
- [ ] Rollover — RESHAPED by restore findings (verified against 4.5 core,
      2026-07-16). Facts: (1) restore rewrites in-content links to course
      assets via encode/decode rules (mod/xxx/view.php?id=N → token → new
      id), so copied content points at the new course's copies
      automatically; (2) LOCAL plugins CAN participate in course backup —
      add_plugin_structure('local', ...) exists at course, section AND
      module level on both backup and restore sides, and restore plugins
      get get_mappingid() (old→new section/cm ids) plus after_restore_*
      hooks. Therefore, two-part plan:
      (a) backup/restore support in local_curricmap: bindings (and
          course-scoped resources) travel INSIDE the course backup at their
          owning level and are recreated against the NEW sectionids/cmids
          via the restore mappings — the old→new location matching problem
          disappears; bind() idempotency guards repeat restores. Restored
          keys still carry the OLD year segment.
      (b) rollover_mapping.php shrinks to a post-restore pass: year-swap
          the composed keys on the new course (uuids stable), verify
          against the new year's mirror, dry-run + needs-attention report.
      RULED (Brian, 2026-07-20): the course IDNUMBER is the single source
      of truth for academic year — no per-course year setting. Rollover to
      a new year = restored course gets the new-year idnumber; the pass
      detects "bound keys say year X, idnumber says year Y" and proposes
      the swap. Archive-and-replace (same year) = new course keeps the
      idnumber, the OLD course's idnumber is suffixed `_archived`; add
      `_archived$` to the default skip patterns so archived courses drop
      out of matching, proposals and coverage. Consequence: the coverage
      calculator must also ignore BINDINGS belonging to skip-pattern
      courses (today skips shape the denominator only), or archived
      courses keep nodes looking covered. Convention must be documented in
      SITE_ADMIN_GUIDE (it is load-bearing).
      Node resources RULED: rows stay year-pinned, NO cross-year uuid
      fallback; the rollover report lists per mapped node "old-year node
      had N resources, new-year node has 0" with an opt-in copy-forward —
      nothing carries silently (stale recordings don't leak). The
      studyresources_intro string currently overpromises ("rollover never
      touches it") and must match this. In-content chips need NO
      rewriting — the filter's anchor-aware year fallback resolves them
      once the course is re-anchored; truly-dead keys surface in the
      report. Once (a) ships, the documented backup/restore limitation in
      both READMEs and TEST_PLAN §9 is lifted
- [ ] Picker locking: course staff node pickers offer only the anchored
      programme-year(s) once anchors exist (strict-lock decision)
- [ ] Verify on playground after push: upgrade to 2026071360, matching page
      proposes correct anchors for the seeded test estate, confirm round-trip,
      CI green on both DBs

### v0.22.0 (2026072304, 2026-07-23, unpushed)

- [x] Settings follow the new vocabulary (Brian, 2026-07-23): "Course
      matching settings" → "Mapping settings", "Course matching rules" →
      "Mapping rules" ("Mapping", not a page name, because the one JSON
      rule set drives BOTH Central Admin Mapping proposals and Moodle
      Course Mapping hints — the descs name the pages), reset link/confirm
      strings and mappablemodtypes_desc updated, MATCHING_RULES.md title
      and nav path likewise. resetrules.php follows via the strings.

- [x] Page renames (Brian, 2026-07-23; filenames unchanged, all via the
      title lang strings so Settings nav, headings, course nav and links
      follow): "Course content matching" → "Moodle Course Mapping" (incl.
      the contentmapping_link row link), "Study resources" → "Learning
      Resource Mapping" (incl. studyresources_forcourse and the coverage
      resources label), "Curriculum mappings" → "Add Additional Mappings".
      On Central Admin Mapping course rows the two links now read Moodle
      Course Mapping first, Add Additional Mappings second (swap). Note:
      course_mapping's delete-match crud confirmed untouched — the
      delete-and-redo correction path stands.

- [x] MAPPING MODEL RULING (Brian, 2026-07-23): ONE central decision per
      course on Central Admin Mapping — strand match = strand course, year
      match = year course — and NOTHING on that page changes it once made
      (delete-and-redo is its only correction path). A year course's
      strands are mapped per-section on section_module_mapping.php. Manual
      extra mappings (additional strands/nodes) are made on mappings.php,
      course scope or optionally central. Recorded in the README "mapping
      model" section, the three page docblocks and the page intro strings.
- [x] Proposals go away once the course is matched within the proposed
      programme year (Brian: a course matched to the right strand still
      showed the year "Matched" — "very likely the whole strand gets
      mapped by mistake"). Course mode: a row whose central match shares
      the proposal's slug_year_yy_ composed-key prefix (the year node or
      any of its strands) bands as existing-only (out of the default
      Matched view) and renders "Already matched" with NO tick and NO
      dropdown (per the model ruling above — first cut kept the dropdown
      "for manual work", withdrawn same day). Sofia mode: EVERY target
      (year or strand) counts a course already matched anywhere within
      the target's programme year as "Already matched", no tick — extra
      strands for multi-strand courses go via mappings.php. Different
      programme years are untouched by the prefix rule, so rollover
      re-matching still works.
- [x] "Central course matching" renamed to "Central Admin Mapping"
      (Settings nav + page title/heading via the coursemapping string;
      course_mapping.php filename unchanged).

- [x] Strand IS the proposal when stronger (Brian: "if include strands is
      on, match to the strand — currently it says matched onto the course
      when the strand is a much stronger match"). The alias single-survivor
      branch now scores the matched YEAR's strands by title containment
      (course tokens synonym-expanded, threshold = mincontainment): the
      strongest strand at/above threshold becomes result->best, with the
      year kept first in the suggestions (one click away); weaker overlaps
      stay suggestions beside the year exactly as v0.20.1 built. Strands
      from OTHER years of the same slug can never become best. The
      suggestion overlap scoring now also synonym-expands course tokens
      (LOC/CVRS-style course names reach their strand). Sofia mode: a
      course proposed for a strand still ranks as proposed under its YEAR
      target (fit check extended). Matcher tests updated + new
      LOC→Locomotor / CVRS→Cardiovascular & Respiratory / other-year-guard
      coverage; 11-check harness green.
- [x] "Include strands" now defaults ON on course_mapping.php (Brian,
      2026-07-23). NOTE for the two-way-confirmation backlog item below:
      its "forward pass proposes the year with module-strand as top
      suggestion — that IS agreement" evidence predates this change; the
      forward pass now proposes the module-strand itself for module-shaped
      courses.

### v0.21.1 (2026072210, 2026-07-22, unpushed)

- [x] `^AVN` added to the shipped default skip patterns (postgraduate
      veterinary nursing — Sofia holds no postgraduate programmes;
      Brian's ruling via the external mapper findings).
- [x] "Reset matching rules to the shipped defaults" — resetrules.php
      (site-admin only, sesskey + confirm page, redirects back to the
      matching settings) linked beneath the matchingrules textarea. This
      is the recovery path for the standing gotcha that a saved setting
      never inherits new shipped defaults on upgrade.
- Ruling recorded: MANUAL matching in the plugin stays — the
  no-idnumber/meta constraints below apply to the AUTOMATIC proposal
  path only.

### Matcher lessons from the external mapper (sofia_api_mapping_python_experimental, 2026-07-22)

The python experiment ran this plugin's matcher semantics against the full
learn-uat estate (2,318 courses) with live Sofia and surfaced defects and
techniques the plugin should absorb. Fold into a matcher-focused release
(v0.21.x+); each is proven in the experimental repo (its PLAN.md has the
evidence):

- [ ] **Module/strand-shaped courses should rank their STRAND above the year**
      (evidence 2026-07-29, curriculum_staging matcher run vs 28 real central
      anchors). Today the alias resolves deterministically to the programme-year
      node and strands arrive as suggestions. Measured against Brian's own
      anchors: 15 agreed at rank 1 (all year-hub courses — BVetMed 1-4, Gateway,
      GA, bio-sc hubs, UBVETNR_1-4) and **12 sat at rank 2, every one a vet-nur
      module course** (VN1201/1202/1203, VN2201/2205/2206/2207/2210/2211, both
      years) where the human had chosen the module-strand. Zero counter-examples.
      NOT YET ACTIONED, deliberately: (a) evidence is vet-nur-only — vet-med's
      `1VETS*` strand courses have no confirmed anchors yet, so extending the
      rule to them would be inference (see the units lesson); (b) in the plugin
      the strand is already one dropdown click away, so the cost is a click, not
      a wrong result; (c) it cannot be done in the rules JSON (the strand name is
      not derivable from `VN2210` — it needs scoring to prefer the best strand
      over the year node), so it is a real matcher.php change: batch it with the
      derive.php untyped-container fix, which already needs a force full sync.
      Proven strand-course idnumber patterns if/when it is built:
      `^[1-5]VETS\d+_`, `UBVETMD_\d{6}$`, `VN[1-4]\d{3}`.
      Same run also caught a genuine DATA error the matcher was right about:
      `1VETS09_A_Y_202627` ("Principles Of Science", a Year 1 module) was
      centrally anchored to the **Year 4 & Year 5 Rotations** year node; correct
      target is the Principles of Science strand under Year 1.
- [ ] **Year-of-study must constrain STRAND suggestions, not just year nodes.**
      Worked example from the same run — 1VETS09 (yos=1 via the `^([1-5])VET`
      alias) was offered 5 strand suggestions: Principles of Science under
      **Year 1** (score 4, correct), PVP under Year 1 (3), Principles of Science
      under **Year 2** (3), the same under **Year 3** (3), and PVP under
      **Graduate accelerated** (2). Three of the five are impossible for a Year 1
      course. The alias has already established the year of study, so strands
      whose parent year contradicts it should not compete at all — that alone
      cuts this list from 5 to 2, with score then picking correctly. Note
      Principles of Science is a MULTI-YEAR strand (exists in Years 1-3 with
      distinct uuids), so same-title collisions are normal, not a data fault.
- [ ] **Node pickers must disambiguate same-titled nodes by parent.** Fallout of
      the above: on course_mapping.php with "include strands" on, the flat
      autocomplete shows three entries all reading "Principles of Science"
      (Years 1/2/3) with nothing to distinguish them — a site admin cannot pick
      correctly without checking the resulting composed key afterwards. Current
      matches already render "Title - YYYY"; the PICKER needs the same treatment
      (parent year, or the node code such as GAB-PAFF-CVR where present).
- [ ] **tokens() must html_entity_decode** — get_section_name() returns
      &amp;-escaped names, so 'amp' scores as a real token today
      (is_housekeeping already decodes; tokens does not). Convention agreed
      with Brian: '&' AND the word 'and' are both eliminated from
      tokenisation; never compare titles by raw string equality (production
      Sofia itself mixes "X & Y" and "X and Y" across year nodes).
- [ ] **Q&A collapses to a single token** (Q&A / Q &amp; A / Q and A /
      Q&As) before the &/and elimination — otherwise the lone letters q/a
      score as words ("Information and Q&As Term 1" matched "Development
      Q&A 1" on 'q' + '1').
- [ ] **genericwords guard in match_title()** (+ key in default_rules):
      generic teaching vocabulary (assessment, feedback, questions,
      overview, information, week, term...) counts toward containment but
      can never carry a hint alone — kills plausible-but-empty 0.6s like
      "Formative assessment: Exemplar questions / feedback".
- [ ] **Report name-coverage beside containment** in hints (0.67/0.5): full
      containment of a short title inside a long name is not the same
      confidence as a two-way match; reviewers need both numbers.
- [ ] **skipnames rule** (fullname regexes: do not use / deleted content /
      \bbackup\b): backup copies carry NO idnumber (cleaned in live), so
      idnumber skip patterns never see them — 22+ such courses live on
      learn-uat and were winning matches.
- [ ] **Category scope**: Sofia is undergraduate-only — courses under
      out-of-scope TOP-LEVEL categories (Postgraduate Study, CoSector,
      Discontinued, staff areas) should never be offered as match
      candidates; resolve top category by path, keyword-matched, never
      hardcoded ids (curriculum_mapping platform convention). AVN-* is
      postgraduate but sits in a VN category — needs the idnumber skip
      `^AVN\b|^AVN-` (Brian's ruling).
- [ ] **Two-way (adversarial) confirmation** for the matching page /
      coverage reporting: run node-first (each Sofia node ranks courses on
      containment + idnumber-year + alias-slug + forward agreement) with
      ONE-course-one-node assignment; forward+reverse mutual agreement
      with clear margin = high-confidence tier. Agreement must be
      suggestion-aware: for module-course estates (vet-nur) the forward
      pass correctly proposes the year with the module-strand as top
      suggestion — that IS agreement. Evidence: 8 vet-med + 9 vet-nur
      confirmed matches at margins 1.6-5.2 with zero false positives after
      the guards above.
- [ ] **Meta constraints the matcher should enforce before scoring**
      (Brian's rulings 2026-07-22 — the plugin's alias engine is stronger
      than the experiment's scoring, but it does not yet gate on these):
      (a) **courses with no idnumber cannot be central-matched** — the
      enrolment system only enrols into idnumber courses, so a
      no-idnumber course is never a real target (this reverses the
      v0.11.1 "no-idnumber courses now MATCH from name signals" change
      for the AUTOMATIC proposal path; the "idnumber only" toggle should
      default ON and manual matching stays available). On learn-uat this
      removes 1,539 of 2,318 courses and RAISES the match count.
      (b) **year of study is a hard constraint, not a signal**: Sofia's
      year nodes are the year-of-study structure, and a course whose
      idnumber declares year N must not be offered nodes from year M.
      Ruling: "Year 4 & Year 5 Rotations" IS year 5; nursing and bio-sc
      have no rotations. Suggest an explicit `yos` key on alias rules
      (BVETMED45 → 5, GATEWAY → gateway, GAB → gab) since the captured
      digit is not always the year.
      (c) missing alias: `^([1-5])VET` → vet-med year n covers the SRS
      strand-course estate (1VETS04 → Year 1) that currently only matches
      by word overlap.
- [ ] **Body matching against FULL prose needs three extra guards**
      (measured 2026-07-22 against 32.6M chars of live-Learn chapter text;
      the plugin's current thresholds were tuned on short intros and
      produce false positives on chapter bodies): (a) **suppress body
      hints entirely when a body matches more than ~3 candidates** — 85 of
      400 Y1-hub bodies matched 10-33 candidates because "Week N
      (commencing…)" guidance pages list a whole week's teaching, so every
      session scores and none is identified; (b) raise `bodyminwords` to
      3 (2 lets "Online activities" match a guidance page at 1.0);
      (c) require **two** non-generic matched words for a body hint (title
      hints need one). Note the plugin already reads chapter `content` in
      full, so it is exposed to this today.
- [ ] **Modality priors per Sofia role** (Brian's ordered-pipeline design
      2026-07-22, spec in umbrella MATCHING_KNOWLEDGEBASE §6.0b): strand
      hints should prefer book titles > sections > pages > labels and
      NEVER land on quiz/lesson/url/forum; strand-outcome hints should
      search the located strand's book chapters first; assessment hints
      should prefer quizzes then lessons. Rules-as-data
      (strandmodalities/assessmentmodalities keys) so the vocabulary can
      evolve without releases.
- [ ] **Activity/chapter pools must include the STRAND itself** (found
      2026-07-22 tracing why a book named "Locomotor" inside the section
      "Locomotor" got no hint): contentmap's module pool =
      content_candidates(roots, TARGET_ROLES) where TARGET_ROLES excludes
      'strand' — so the strand-spine book (present in 85% of strand
      sections) can never be hinted at its own strand. Offer the section's
      matched strand (or the strand pool) alongside the subtree.
- [ ] **Synonyms must fire in both directions** in match_title: the name
      side expands today, but a candidate word ('locomotion' in a session
      title) never meets a name ('Locomotor') whose expansion it is.
- [ ] **Type markers belong in a FIELD, not the title** (Brian's ruling
      2026-07-22): strip `DLI:`/`DL:`/`Practical:`/`[QUIZ]` etc. from
      scoring text but keep the marker as a filter dimension — 39% of
      Sofia session titles carry one, and staff will want to filter by it.
- [ ] **Outcome mapping needs body text, not titles**: outcomes are
      sentences, locations are short titles — title containment is
      hint-grade only (high containment, name-coverage 0.15-0.3). Outcome
      CODES (100% populated) appear ZERO times in Learn content names —
      dead as a matching signal, keep as the review/reporting key. Outcome
      opening verbs (describe/explain/discuss/understand) belong in a
      stoplist. Sofia unit grouplabels (15k+ nodes) are the ordering
      signal; week-named sections are a VN-family habit only.

### Content-mapping follow-ups from the vet-nur weekly estate (learn-uat, 2026-08-25)

v0.32.3 made delegated subsection rows carry their parent section's name
("Week 1 - 6th Oct › Weekly Activities") on display, in the section filter and
into match_title — Moodle 4.5 subsection courses previously rendered context-free
"Monday" rows. Remaining, not yet built:

- [ ] Day subsections' only module is usually a LABEL whose text lists that
      day's teaching — section-grain BODY-TEXT matching (labels' text feeding
      match_body for the section row) would turn those rows matchable. Activity
      grain already reads bodies; section grain matches names only.
- [ ] Consider grouping/indenting delegated sections under their parent row
      instead of the flat get_section_info_all() order (parents first, then all
      delegated) — display-order change, Brian's call on layout.
- [ ] "N activities" counts are gated by the "Course activities to map"
      setting (saved settings never inherit new defaults): learn-uat showed
      "1 activities" for a subsection holding quiz×3 + resource×2 + url×3.
      Review the live/learn-uat mappablemodtypes value; consider whether label
      belongs in the default list once label body matching exists.

### Next development cycle — agreed 2026-09-24 (SHIPPED in v0.35.0 except where noted)

Scope (Brian): the `show=skipped` bug, vet-nur subsection labels, a UX pass on
course_mapping.php, and a matching-quality batch. OUT of scope: changing any
external matching system (the python experiment stays as it is) and rollover.
This section SUPERSEDES the overlapping entries in "Matcher lessons from the
external mapper" and "Content-mapping follow-ups" below; those stay as the
evidence trail.

**Bug**

- [x] `show=skipped` is unreachable: course_mapping.php validates `show`
      against matched/unmatched/existing/all, but the dropdown offers
      "Show: skipped (N)" and the band logic counts it, so choosing it
      silently falls back to "matched". One-line fix.

**Matching quality.** New rule keys are inherited automatically by sites with
saved settings (matcher::rules() unions the saved JSON with default_rules()),
but CHANGED values of keys already saved need resetrules.php or a hand-edit.

- [x] Body-match guards — prerequisite for the subsection work below:
      `bodymaxmatches` (3), `bodyminwords` 2 -> 3, and require 2 non-generic
      matched words. The plugin reads FULL chapter content, so it is exposed
      today; "Week N (commencing ...)" pages matched 10-33 candidates in the
      external mapper.
- [x] `genericwords` rule key: generic words count toward containment but
      cannot carry a hint on their own.
- [x] `skipnames` (fullname regexes: do not use / deleted content / backup):
      backup courses carry no idnumber, so the idnumber `skip` list never
      sees them — 19 such courses on learn-uat.
- [x] `excludecategories` against the TOP-LEVEL category name: Sofia is
      undergraduate-only.
- [x] `qanda`: Q&A / Q and A / Q &amp; A collapse to one token.
- [x] Bidirectional synonym firing in match_title (CVRS -> Cardiovascular &
      Respiratory fires one way only today).
- [x] Activity/chapter pools must include the STRAND itself:
      contentmap::TARGET_ROLES excludes 'strand', so a strand-spine book can
      never match its own strand on section_module_mapping.php. Already fixed
      in the content_hints ws for the tiny editor; the admin page still has
      the gap.
- [x] `typetokens`: split DL:/DLI:/Practical:/[QUIZ] prefixes into a separate
      field rather than scoring or discarding them — 39% of Sofia session
      titles carry a type prefix.
- [x] Report name-coverage beside containment in hints (0.67/0.5).
- [x] NEW (found 2026-09-24): the `1VETS*` strand-course estate has NO alias
      rule — there is no VETS pattern in matcher.php — so the whole BVetMed
      Year 1 2026-27 strand set gets no deterministic programme resolution and
      falls through to plain token overlap. The external mapper uses
      `^([1-5])VET` -> vet-med year n. This is also the root cause of the
      bio-sc filter leak recorded below.

**Subsection labels (vet-nur weekly estate)**

- [x] Section-grain BODY-TEXT matching: a day subsection's only module is
      usually a LABEL whose text lists that day's teaching, but section rows
      score on names only (section_module_mapping.php calls match_title, while
      activities and chapters call merged_hints). Feed the section's label
      text into match_body so those rows become matchable. Ship WITH the body
      guards above — this is exactly the case that over-matched in the
      external mapper.

**course_mapping.php UX**

- [x] Current matches column is uninformative (Brian, 2026-09-24): for
      RVC_FD_BSC_VN2_2024_5 it shows "Year 2 - 2024", tooltip
      "Year 2 (y2) [year] - 2024". Neither carries the programme, so nothing
      says vet-nur / nursing, and the academic year reads "2024" while the
      Year column on the same row says "2024-25". Add the programme and use
      the full academic year. NOTE: reverses the v0.11.5 choice to leave the
      slug off.
- [x] Slug-year filter leaks across programmes (Brian, 2026-09-24): selecting
      bio-sc 2026-27 correctly lists the three BioScience hubs but ALSO lists
      1VETS* courses (matched to vet-med 2026-27) under "already matched".
      Cause: the filter tests only the PROPOSAL's slug, and skips that test
      entirely when there is no proposal; it never looks at what the course is
      already MATCHED to. Fix: for rows carrying a current match, filter on
      the match's slug.
- [x] General pass over search and the filter set: confirm every filter and
      the search box do what they claim, alone and in combination, in both
      modes.
- [ ] Pending-only band ("unmapped matched": a proposal exists AND there is no
      current match) so the working view empties as matches are applied.
- [ ] Cross-navigation between the plugin's admin pages — status.php and
      coverage.php have no sibling links at all.


**Built and verified 2026-09-24 (v0.35.0).** Rulings taken during the build:

- BANDS: "matched" means a match the USER selected (Brian) - it now wins over
  every other band, including a skip rule, and a disagreeing proposal never
  drags a course back into the working queue. Engine proposals are their own
  band, "suggested", which is the page's new default view. The `existing`
  band and its string are gone.
- A course carrying any current match is read-only on this page (no tick, no
  dropdown): delete-and-redo, as the page header has always said. Previously
  a course matched OUTSIDE its proposed programme year still offered a
  dropdown.
- `*_DELETED_MATERIAL` is NOT skipped (Brian): the shipped default no longer
  carries that pattern, so code and the live setting agree again.
- `excludecategories` ships EMPTY. The mechanism matches the TOP-LEVEL
  category name (course_mapping.php resolves it from the category path); the
  site's own list still has to be supplied - guessing category names would be
  a silent filter.
- `typetokens` was rebuilt from evidence, not memory: 6,761 of 16,169 live
  session titles (42%) open with a marker. Top markers dl 1192, practical
  815, sdl 761, dli 691, seminar 488. Deliberately EXCLUDED: `cs`, `rs`,
  `cvs` (they double as strand synonym keys) and site-specific abbreviations
  (`ppa`, `vcc`, `cal`) whose meaning is unconfirmed.
- `bodyminwords` 3 means a node whose title has only TWO significant words
  can no longer be proposed from prose alone. Title matching for those nodes
  is unaffected. This is the intended guard, not a regression.
- `skipnames` uses an unanchored `\bbackup\b`, so a course legitimately
  named "Backup ..." is skipped. Proven pattern from the external mapper;
  revisit if a real course is ever caught.

Regression sweep over all 76 playground courses (old matcher vs new): 26
changed, every one a `1VETS*`/`1VET1E` course moving from `suggest` with no
proposal to `match` on the right strand. match 43 -> 69, suggest 30 -> 4,
nothing newly skipped and nothing lost.

Still open from this cycle:

- [ ] Cross-navigation between the plugin's five admin pages - status.php and
      coverage.php still have no sibling links. Awaiting Brian's yes/no; the
      rest of the cycle shipped without it.
- [ ] The pending-only band is NOT needed: the banding ruling above achieves
      what the 2026-07-11 note asked for. Revisit only if conflicts (a course
      matched one place while the engine proposes another) turn out to need
      their own view.

**Deferred from this cycle by agreement**: year-of-study as a hard constraint,
modality priors, outcome-to-body matching at scale, course-structure positional
matching, two-way adversarial confirmation, grouping delegated sections under
their parent row, grouplabel/unit filtering.

### Content mapper readability — agreed and SHIPPED in v0.38.0 (2026-12-11)

Brian's review of the v0.37.x content mapper on rvc-vle-test. All items agreed
in discussion before building.

- [x] Border weights inverted: the section/chapter container now carries the
      heavy line (2px #a5adb5) and the match editor inside it recedes to
      1px #dee2e6. Previously the container was lighter than its own contents.
- [x] Suggestion labels split. Visible: title, Sofia code and readable role.
      Tooltip: year, curriculum ancestry, and the matched source text, which
      used to occupy a line of its own under every candidate.
- [x] Match state reduced to "Text match" / "No text match", right-aligned
      between the candidate text and the Pick button. Replaces the sentence
      "Related outcome of the suggested session (no direct text match)", which
      repeated under every child outcome.
- [x] Activity rows show Moodle's own activity icon before the type name, and
      the caption is legible rather than `small text-muted`.
- [x] Selecting sections and pressing Go renders those sections already open,
      with children inline. The lazy fetch is driven by the details toggle
      event, which never fires for a branch that loads open, so the children
      are rendered server-side and the branch marked loaded.
- [x] Filters renamed to say which side they act on: "Moodle Activity Types"
      (Moodle content) and "Sofia Curriculum Types" (what may be suggested).
      Both now list readable names instead of internal slugs, and are enhanced
      with core/form-autocomplete so entries can be deselected.
- [x] Role display names added for the derive.php vocabulary, Title Case, two
      words where the role is two words (Session Outcome, Strand Outcome,
      Programme Outcome). Stored values remain the lower-case slugs.

Open, raised but not agreed:

- [ ] Collapse a matched session's child outcomes behind a count. Raised when
      one session produced five full-height rows; left expanded for now.
- [ ] Near-duplicate strand suggestions (e.g. AAHW 1 and AAHW 2 with identical
      evidence) double the height without adding information. Decide whether to
      group or cap them.
- [ ] A title tooltip is invisible on touch and unreachable by keyboard. Now
      that it carries information rather than decoration, decide whether an
      accessible disclosure is needed.
- [ ] Sofia subtypes appear in the curriculum filter qualified as
      "{subtype} (Sofia subtype)", because a subtype and the role derived from
      it would otherwise render as the same word. Confirm the wording.

### Coverage reporting and access — raised 2026-12-11

- [ ] `coverage.php` needs much better reporting. Today it is a thin summary;
      it should answer what is and is not mapped at a grain people can act on
      (programme year, strand/module, course, section, activity), and show the
      gaps rather than only the totals.
- [ ] `coverage.php` must be usable by **editing teacher and above**, not site
      administrators only. It is currently reached through
      `admin_externalpage_setup`, so it is admin-only by construction: it needs
      the same course-context entry the content mapper gained (course id in the
      URL, `require_login($course)`, a capability check in course context)
      alongside the site-wide view. Decide which capability gates it —
      `local/curricmap:viewstaffmeta` is the natural candidate, since it already
      means "may see curriculum metadata" and teachers hold it.
- [ ] Denominator check while reworking it: `coverage::TEACHABLE_ROLES` has
      previously excluded roles that the derive fallback now classifies, which
      makes coverage over-report. Verify the denominator against a live
      programme before trusting any percentage the page prints.

### Content picker follow-ups — raised 2026-12-11

- [ ] Tooltip on each selectable suggestion showing that node's Sofia code
      (outcome, strand, session). NOTE before building: `contentmap::label()`
      already emits `title (CODE) [role] — ancestor › path`, so in v0.37.0 the
      code may already be on screen and a tooltip would be redundant. Confirm
      against the v0.37.0 UI first; if the label is too long in practice, the
      better fix may be shortening the visible label and moving the detail into
      the tooltip, rather than adding one.

### M10 — Hardening (pre-pilot)

- [ ] Webhook receiver (HMAC-signed, event_at dedupe) queuing adhoc sync
- [ ] Error-path testing: Sofia 5xx, partial payloads, expired credentials
- [ ] Performance: full-programme sync < 60 s on the 1,497-node corpus
- [ ] Security review: secret handling, capability enforcement on every entry point,
      Sofia text treated as untrusted on every render path

## Open questions (tracked in the umbrella repo, mirrored here)

1. Binding authority — resolved 2026-11-12: course affiliation is site-admin-only;
   authorised course administrators and site administrators manage content,
   including existing central content mappings. Implementation tracked above.
2. Binding survival across backup/restore (cmids renumber) — local-plugin backup hooks vs
   idnumber-assisted rebinding + orphan report.
3. TimeEdit fusion key for future week/section bindings — shared identifier written into
   Sofia metadata vs fuzzy title match.
4. Tag schema versioning — keep historical tag options for soft-deleted nodes, or prune.
5. Webhook endpoint exposure — acceptable to VLE admin, or scheduled sync only?

## Definition of done (v1)

Installs and uninstalls cleanly on Moodle 4.5; nightly/hourly sync mirrors `vet-med` with
counts verified against fixtures; the service API serves the presenter within its render
budget; Sofia-row immutability holds under test; CSV import (when enabled) round-trips;
binding API passes all address-depth and permission tests; PHPCS/PHPUnit/Behat green in CI.
