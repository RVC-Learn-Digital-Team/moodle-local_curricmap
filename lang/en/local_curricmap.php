<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * English language strings for local_curricmap.
 *
 * @package   local_curricmap
 * @copyright 2026 The Royal Veterinary College
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['cachedef_queries'] = 'Curriculum query results';
$string['cachedef_token'] = 'Sofia API OAuth2 bearer token';
$string['contentmapping'] = 'Moodle Course Mapping';
$string['contentmapping_back'] = 'Back to sections';
$string['contentmapping_bodyhint'] = 'text';
$string['contentmapping_browse'] = 'More curriculum';
$string['contentmapping_browseempty'] = 'Nothing below this node.';
$string['contentmapping_chaptercounts'] = '{$a->chapters} chapters, {$a->chaptersmapped} mapped';
$string['contentmapping_counts'] = '{$a->activities} activities, {$a->mapped} mapped';
$string['contentmapping_coursesearch'] = 'Find a course by name or ID number';
$string['contentmapping_currentcourse'] = 'Course: {$a} — switch:';
$string['contentmapping_filternodetypes'] = 'Sofia Curriculum Types';
$string['contentmapping_filtersections'] = 'Sections';
$string['contentmapping_filtertypes'] = 'Moodle Activity Types';
$string['contentmapping_help'] = 'Open sections to review their text, nested content and suggested curriculum matches. Select matches and apply them. Show all reveals the hierarchy; Expand all also opens the text. Section mappings provide context for suggestions, while explicit content mappings remain distinct.';
$string['contentmapping_housekeeping'] = 'Housekeeping';
$string['contentmapping_intro'] = 'Map one course\'s sections and activities to curriculum nodes. Pick a course to begin — it needs a central match first.';
$string['contentmapping_item'] = 'Section / activity';
$string['contentmapping_link'] = 'Moodle Course Mapping';
$string['contentmapping_mapactivities'] = 'Map activities';
$string['contentmapping_mapchapters'] = 'Map chapters ({$a} mapped)';
$string['contentmapping_matchchapters'] = 'Match selected chapters';
$string['contentmapping_modtype'] = 'Module type';
$string['contentmapping_narrowfirst'] = 'Match the section to a strand to unlock the full target list.';
$string['contentmapping_nopool'] = 'No targets available.';
$string['contentmapping_norows'] = 'Nothing to show for the current filters.';
$string['contentmapping_notmatched'] = 'This course has no central match yet, so there is no curriculum to map its content against. <a href="{$a}">Match the course first</a>.';
$string['contentmapping_pick'] = 'Pick';
$string['contentmapping_section'] = 'Section';
$string['contentmapping_toolarge'] = 'Too many targets to list — showing name hints only.';
$string['coursemapping'] = 'Central Admin Mapping';
$string['coursemapping_alreadymatched'] = 'Already matched';
$string['coursemapping_applied'] = '{$a} central match(es) created.';
$string['coursemapping_apply'] = 'Create matches for selected';
$string['coursemapping_apply_sofia'] = 'Match selected courses to this programme year';
$string['coursemapping_browseallyears'] = 'All years';
$string['coursemapping_browseprogrammes'] = 'Programmes';
$string['coursemapping_course'] = 'Course';
$string['coursemapping_currentmatches'] = 'Current matches';
$string['coursemapping_fit'] = 'Fit';
$string['coursemapping_includestrands'] = 'include strands';
$string['coursemapping_intro'] = 'Courses are matched against the synced programme years by ID number, name and category — one central decision per course, never changed here once made. A strand-matched course IS a strand course; a year-matched course maps its strands on the Moodle Course Mapping page; extra mappings are added on each course\'s Add Additional Mappings page. Tick the rows to apply, then confirm.';
$string['coursemapping_mode'] = 'Matching direction';
$string['coursemapping_mode_course'] = 'Match by Moodle course';
$string['coursemapping_mode_sofia'] = 'Match by Sofia curriculum';
$string['coursemapping_noaction'] = 'No action';
$string['coursemapping_nocourses'] = 'No courses found for the current filters.';
$string['coursemapping_nonodes'] = 'No programme years are synced yet — configure and sync programmes first.';
$string['coursemapping_onlyidnumber'] = 'idnumber only';
$string['coursemapping_pre2024'] = 'pre 2024 courses';
$string['coursemapping_proposal'] = 'Proposed match';
$string['coursemapping_confirmremove'] = 'Remove the central match to "{$a}"? Course staff pickers and proposals will no longer be locked to it.';
$string['coursemapping_removed'] = 'Match removed.';
$string['coursemapping_removematch'] = 'Remove match';
$string['coursemapping_search'] = 'Search name, ID number or year';
$string['coursemapping_selectall'] = 'Select all on page';
$string['coursemapping_selectcourse'] = 'Select {$a}';
$string['coursemapping_show'] = 'Show';
$string['coursemapping_show_all'] = 'Show: all courses ({$a})';
$string['coursemapping_show_matched'] = 'Show: matched ({$a})';
$string['coursemapping_show_skipped'] = 'Show: skipped ({$a})';
$string['coursemapping_show_suggested'] = 'Show: suggested ({$a})';
$string['coursemapping_show_unmatched'] = 'Show: unmatched ({$a})';
$string['coursemapping_slugyear'] = 'Programme and year';
$string['coursemapping_slugyear_all'] = 'All programmes and years';
$string['coursemapping_sofianode'] = 'Sofia programme year';
$string['coursemapping_status_match'] = 'Matched';
$string['coursemapping_status_nocoverage'] = 'No synced coverage';
$string['coursemapping_status_nomatch'] = 'No match';
$string['coursemapping_status_noyear'] = 'No year detected';
$string['coursemapping_status_searchresult'] = 'Search result';
$string['coursemapping_status_skipped'] = 'Skipped';
$string['coursemapping_status_suggest'] = 'Suggestions';
$string['coursemapping_typetosearch'] = 'Type to search';
$string['coursemapping_year'] = 'Academic year';
$string['courseresources'] = 'Course study resources';
$string['courseresources_added'] = 'Course resource added.';
$string['courseresources_confirmdelete'] = 'This removes the link everywhere its curriculum node appears in this course. Delete "{$a}"?';
$string['courseresources_deleted'] = 'Course resource deleted.';
$string['courseresources_hiddenbadge'] = 'Hidden';
$string['courseresources_intro'] = 'Links added here belong to the curriculum node and appear everywhere that node is displayed in this course. Centrally provided resources always display and are managed by the central team.';
$string['courseresources_name'] = 'Name';
$string['courseresources_namerequired'] = 'A name and a URL are both required — the name is the link text students see.';
$string['courseresources_none'] = 'No course resources yet.';
$string['courseresources_nonodes'] = 'This course has no curriculum mappings yet — resources attach to the nodes a course is mapped to.';
$string['courseresources_visibilitychanged'] = 'Course resource visibility changed.';
$string['coverage'] = 'Curriculum coverage';
$string['coverage_activitiesbound'] = 'Activities bound';
$string['coverage_chaptersbound'] = 'Chapters bound';
$string['coverage_contentbindings'] = 'Content bindings';
$string['coverage_courseheading'] = 'Matched courses and mapping depth';
$string['coverage_estate'] = 'Courses: {$a->total} total — {$a->matched} matched centrally, {$a->unmatched} in scope but unmatched, {$a->skipped} skipped by the matching rules.';
$string['coverage_exportcourses'] = 'Download matched courses (CSV)';
$string['coverage_exportstrands'] = 'Download strand coverage (CSV)';
$string['coverage_exportsummary'] = 'Download summary (CSV)';
$string['coverage_intro'] = 'How much of the curriculum is taught somewhere in Learn. A node counts as covered only when a section, activity or book chapter is mapped to it — a course-level match is an affiliation, not coverage. Pick a programme year for the strand and course breakdowns.';
$string['coverage_matchedcourses'] = 'Matched courses';
$string['coverage_nocourses'] = 'No courses are centrally matched into this programme year yet.';
$string['coverage_nostrands'] = 'No strands under this programme year.';
$string['coverage_orphaned'] = 'Orphaned mappings: {$a}';
$string['coverage_outcomes'] = 'Outcomes covered';
$string['coverage_programmeyear'] = 'Programme year';
$string['coverage_resources'] = 'Learning resources: {$a->resources} ({$a->hiddenresources} hidden)';
$string['coverage_sectionsbound'] = 'Sections bound';
$string['coverage_sessions'] = 'Sessions covered';
$string['coverage_staleanchors'] = 'Courses anchored to a previous year: {$a}';
$string['coverage_strand'] = 'Strand';
$string['coverage_strandbound'] = 'Strand bound directly';
$string['coverage_strandheading'] = 'Strand coverage';
$string['coverage_strands'] = 'Strands';
$string['curricmap:editmanual'] = 'Create and edit manual curriculum entries';
$string['curricmap:importcsv'] = 'Import curriculum data from CSV';
$string['curricmap:managebindings'] = 'Manage bindings between Moodle locations and curriculum nodes';
$string['curricmap:managecourseresources'] = 'Manage a course\'s own course-scoped node resources';
$string['curricmap:managesync'] = 'Configure, trigger and inspect curriculum syncs';
$string['curricmap:viewstaffmeta'] = 'View staff-only curriculum metadata (Sofia links, source, codes)';
$string['errorbindaddress'] = 'Invalid mapping address: a category or course is required, section/module addresses need a course, and sub-activity ids need a component.';
$string['errorbindnode'] = 'The curriculum node {$a} does not exist or is deleted.';
$string['errorhttp'] = 'Sofia API request failed (HTTP {$a->code}) for {$a->url}';
$string['errorinvalidjson'] = 'Sofia API returned a response that is not valid JSON for {$a->url}';
$string['errornotconfigured'] = 'The Sofia API connection is not configured (base URL, client ID and client secret are required)';
$string['errorratefloor'] = 'Sofia API request refused: remaining rate budget ({$a->remaining}) is at or below the configured floor ({$a->floor})';
$string['errorresourcescope'] = 'Course resources can only be attached to curriculum nodes within the course\'s centrally mapped scope.';
$string['errorresourcesdisabled'] = 'Resource linking is disabled on this site.';
$string['errorsyncnohash'] = 'Could not resolve the current revision hash from the Compare API response';
$string['errortoken'] = 'Could not obtain a Sofia API access token';
$string['mappings'] = 'Map course content';
$string['mappings_added'] = 'Mapping added.';
$string['mappings_addmapping'] = 'Add mapping';
$string['mappings_anchors'] = 'Course curriculum scope (anchors)';
$string['mappings_centrallocked'] = 'Centrally managed - changed by administrators only';
$string['mappings_confirmunbind'] = 'Remove the mapping to "{$a}"?';
$string['mappings_deleted'] = 'Mapping deleted.';
$string['mappings_inherited'] = 'Inherited';
$string['mappings_inheritedfrom'] = 'Inherited from category: {$a}';
$string['mappings_intro'] = 'Manual extra mappings for this course, its sections and activities — course scope, or central scope for central staff. The course\'s central match itself is decided on the Central Admin Mapping page and is not changed here.';
$string['mappings_location'] = 'Location';
$string['mappings_location_activity'] = 'Activity: {$a}';
$string['mappings_location_course'] = 'Whole course';
$string['mappings_location_section'] = 'Section: {$a}';
$string['mappings_mapactivity'] = 'Map to Sofia curriculum';
$string['mappings_matchedscope'] = 'Matched curriculum';
$string['mappings_node'] = 'Curriculum node';
$string['mappings_node_help'] = 'Pick the programme year first, then search by title or code. Any node can be mapped, including individual outcomes.';
$string['mappings_node_locked_help'] = 'Offers this course\'s matched curriculum only: additional strands are listed to start with (already-mapped ones excluded), and typing searches every session and outcome within the matched programme year. Other programmes and years are not offered — the course\'s year match already decides those.';
$string['mappings_node_locked_placeholder'] = 'Select additional strands below, or type to search';
$string['mappings_node_placeholder'] = 'Search by title or code';
$string['mappings_none'] = 'No curriculum mappings yet.';
$string['mappings_orphaned'] = 'Orphaned mappings';
$string['mappings_orphaned_desc'] = 'The Moodle location or curriculum node these mappings pointed at no longer exists. They are kept for review - delete them when no longer needed.';
$string['mappings_programme'] = 'Programme year';
$string['mappings_relation'] = 'Relation';
$string['mappings_relation_help'] = 'Anchor marks the course\'s default curriculum scope, consumed by curriculum map activities and integrations. Related is a general link.';
$string['mappings_scope'] = 'Scope';
$string['mappings_scope_help'] = 'Central: created by the central team; course staff see it but cannot change or remove it. Course: owned by this course\'s editing staff.';
$string['pluginname'] = 'Curriculum map';
$string['privacy:metadata'] = 'The Curriculum map plugin does not currently store any personal data. This will be revised when audit logging of manual edits is implemented.';
$string['relation_anchor'] = 'Anchor (course default scope)';
$string['relation_related'] = 'Related';
$string['resetrules:confirm'] = 'Replace the saved mapping rules with the shipped defaults?';
$string['resetrules:done'] = 'Mapping rules reset to the shipped defaults.';
$string['resourcesdisabled'] = 'Resource linking is disabled in the Curriculum map general settings.';
$string['scope_central'] = 'Central';
$string['scope_course'] = 'Course';
$string['settings:apilogretention'] = 'API log retention (days)';
$string['settings:apilogretention_desc'] = 'API log entries older than this are purged by the daily cleanup task.';
$string['settings:baseurl'] = 'Sofia base URL';
$string['settings:baseurl_desc'] = 'For example https://rvc-vetmed-test.sofiasrv.net — no trailing slash required.';
$string['settings:clientid'] = 'Sofia client ID';
$string['settings:clientid_desc'] = 'OAuth2 client ID issued by the Sofia team (40 characters).';
$string['settings:clientsecret'] = 'Sofia client secret';
$string['settings:clientsecret_desc'] = 'OAuth2 client secret issued by the Sofia team (128 characters). Stored in Moodle configuration; never logged.';
$string['settings:debuglog'] = 'Enable API debug logging';
$string['settings:debuglog_desc'] = 'When enabled, every Sofia API request is recorded in the database log with a truncated response preview. Errors are always recorded regardless of this setting. Credentials and tokens are never logged.';
$string['settings:diagnostics_heading'] = 'Diagnostics';
$string['settings:diagnostics_heading_desc'] = 'API request logging is database-backed so it works on load-balanced installations and is visible to administrators.';
$string['settings:discoveryfloor'] = 'Discovery floor year';
$string['settings:discoveryfloor_desc'] = 'The earliest academic-year version probed during discovery. Set before curriculum mapping existed; there is no cost to a low value beyond a few one-off probes.';
$string['settings:generalpage'] = 'General settings';
$string['settings:mappablemodtypes'] = 'Course activities to map';
$string['settings:mappablemodtypes_desc'] = 'Only these activity module types are offered on the Moodle Course Mapping page. Types not selected still display normally in courses — they just cannot be mapped.';
$string['settings:matchingpage'] = 'Mapping settings';
$string['settings:matchingrules'] = 'Mapping rules';
$string['settings:matchingrules_desc'] = 'JSON rules for the Central Admin Mapping page (and the Moodle Course Mapping hints): "skip" (idnumber regexes to exclude), "minscore" (minimum shared words for a suggestion) and ordered "aliases" ("pattern" over idnumber/names/category, "slug" the Sofia programme, "node" narrowing year-node titles, {n} filled from a named capture). Invalid JSON falls back to the shipped defaults.';
$string['settings:matchingrulesreset'] = 'Reset mapping rules to the shipped defaults';
$string['settings:programmeslugs'] = 'Programme slugs';
$string['settings:programmeslugs_desc'] = 'Comma-separated Sofia programme slugs, e.g. "vet-med, vet-nur, bio-sc". Academic-year versions are discovered automatically (daily, or via Discover years on the status page) — no annual settings changes needed. Removing a slug disables its sync but keeps its data.';
$string['settings:ratelimitfloor'] = 'Rate-limit floor';
$string['settings:ratelimitfloor_desc'] = 'Sofia allows 60 API requests per hour. Requests are refused once the remaining budget reaches this floor, keeping headroom for manual operations.';
$string['settings:resourcelinking'] = 'Support resource linking';
$string['settings:resourcelinking_desc'] = 'Off hides every resource surface at once; existing resources are kept, not shown.';
$string['settings:resourcetypes'] = 'Resource type vocabulary';
$string['settings:resourcetypes_desc'] = 'Comma-separated suggested types for node resources (free text elsewhere is always allowed) — e.g. panopto, pebblepad, ebook, images, link.';
$string['settings:sofia_heading'] = 'Sofia API connection';
$string['settings:sofia_heading_desc'] = 'OAuth2 client-credentials connection to the Sofia curriculum management system.';
$string['status_configured'] = 'Configured';
$string['status_connection'] = 'Sofia connection';
$string['status_disabled'] = 'disabled';
$string['status_discover'] = 'Discover years';
$string['status_discoverresult'] = 'Discovery complete: {$a->probed} year(s) probed, {$a->created} new programme year(s) found.';
$string['status_downloadcsv'] = 'Download sync log (CSV)';
$string['status_forcesync'] = 'Force full sync';
$string['status_lastrate'] = 'Last seen rate budget: {$a->count}/{$a->limit}, {$a->when} ago.';
$string['status_lastsynced'] = 'Last synced';
$string['status_nodes'] = 'Active nodes';
$string['status_noprogrammes'] = 'No programmes configured — set programme slugs in the plugin settings.';
$string['status_programme'] = 'Programme';
$string['status_programmegone'] = 'That programme row no longer exists — the page below has been refreshed with the current programmes.';
$string['status_programmes'] = 'Programmes';
$string['status_purge'] = 'Purge';
$string['status_purgeconfirm'] = 'Delete the {$a->name} mirror ({$a->nodes} nodes) and its sync history? Bindings orphan; years still in Sofia reappear on rediscovery.';
$string['status_purged'] = '{$a->name} purged — {$a->nodes} node(s) removed.';
$string['status_rateforecast'] = '{$a->spent} request(s) sent in the last hour — next slot frees ~{$a->next}, full budget back ~{$a->full} (rolling-window estimate from this plugin\'s own log).';
$string['status_ratelimited'] = 'Sofia is rate limiting us — budget expected back at {$a}.';
$string['status_recentapierrors'] = 'Recent API errors';
$string['status_recentsyncs'] = 'Recent sync runs';
$string['status_remaining'] = 'Remaining';
$string['status_report'] = 'Report';
$string['status_requests'] = 'Requests';
$string['status_revision'] = 'Revision';
$string['status_syncnow'] = 'Sync now';
$string['status_syncresult'] = '{$a->slug}: {$a->status} (+{$a->inserted} ~{$a->updated} -{$a->deleted})';
$string['status_testconnection'] = 'Test connection';
$string['status_testfail'] = 'Connection test failed: {$a}';
$string['status_testok'] = 'Connection OK: {$a->slug} LATEST is revision {$a->hash} ({$a->ms} ms, {$a->remaining} requests remaining this hour).';
$string['statuspage'] = 'Curriculum map status';
$string['statuspage_link'] = 'Test the connection and view sync status on the curriculum map status page.';
$string['studyresources'] = 'Learning Resource Mapping';
$string['studyresources_add'] = 'Add a resource';
$string['studyresources_addbutton'] = 'Add resource';
$string['studyresources_added'] = 'Resource added.';
$string['studyresources_bycourse'] = 'or find a course by name';
$string['studyresources_bynode'] = 'Browse by curriculum node';
$string['studyresources_count'] = 'resources ({$a})';
$string['studyresources_courseintro'] = 'Every central mapping in this course, with the node\'s resources and an inline add form. Resources belong to the node, so they follow it into every course and year that maps it.';
$string['studyresources_deleted'] = 'Resource deleted.';
$string['studyresources_forcourse'] = 'Learning Resource Mapping for this course';
$string['studyresources_intro'] = 'Attach learning material to curriculum nodes. A resource belongs to the node itself, so it appears wherever the node is displayed, in any course and any year the node is mapped — and rollover never touches it.';
$string['studyresources_label_short'] = 'Label (optional)';
$string['studyresources_node'] = 'Curriculum node';
$string['studyresources_none'] = 'No resources on this node or below it yet.';
$string['studyresources_nourl'] = 'A URL is required.';
$string['studyresources_onnode'] = 'On node';
$string['studyresources_pick'] = 'Pick a programme year and a curriculum node to see and manage its resources.';
$string['studyresources_type'] = 'Type';
$string['studyresources_typeother'] = 'or custom type';
$string['studyresources_url'] = 'URL';
$string['task_cleanup'] = 'Purge expired curriculum map API logs';
$string['task_sync'] = 'Sync curriculum data from Sofia';

// Shared course-content mapper.
$string['contentmapping_topsections'] = 'Show only top sections';
$string['contentmapping_showall'] = 'Show all';
$string['contentmapping_expandall'] = 'Expand all';
$string['contentmapping_collapseall'] = 'Collapse all';
$string['contentmapping_content'] = 'Text and description';
$string['contentmapping_current'] = 'Current mappings';
$string['contentmapping_evidence'] = 'Suggested matches and source text';
$string['contentmapping_chapters'] = 'Chapters';
$string['contentmapping_notext'] = 'No text or description is available for this item.';
$string['contentmapping_typedisabled'] = 'Mapping this activity type is disabled in the plugin settings.';
$string['contentmapping_treecounts'] = '{$a->subsections} subsections · {$a->activities} activities · {$a->mapped} activities mapped';
$string['contentmapping_loading'] = 'Loading course content…';
$string['contentmapping_loadfailed'] = 'Content could not be loaded. Close and reopen this section to retry.';
$string['contentmapping_waitforaffiliation'] = 'A site administrator must map this course to its Sofia curriculum before its content can be mapped.';

// Per-location mapping review and save controls.
$string['contentmapping_choices'] = 'Mappings for this item';
$string['contentmapping_source'] = 'Matched source text';
$string['contentmapping_subtypeoption'] = '{$a} (Sofia subtype)';
$string['contentmapping_notextmatch'] = 'No text match';
$string['contentmapping_textmatch'] = 'Text match';
$string['contentmapping_nosuggestions'] = 'No suggestions from this text. Search More curriculum to choose matches.';
$string['contentmapping_search'] = 'Search this course’s curriculum by title or code';
$string['contentmapping_searchresults'] = 'Search results across all mapped curriculum for this course';
$string['contentmapping_searchlimit'] = 'Showing the first 50 results. Refine your search to see more specific matches.';
$string['contentmapping_browseroot'] = 'Back to course curriculum';
$string['contentmapping_browsechildren'] = 'Show children';
$string['contentmapping_noresults'] = 'No matching curriculum items.';
$string['contentmapping_saved'] = 'Saved';
$string['contentmapping_unsaved'] = 'Unsaved';
$string['contentmapping_pending'] = 'Unsaved changes — save this item or cancel.';
$string['contentmapping_remove'] = 'Remove';
$string['contentmapping_empty'] = 'No explicit mappings selected for this item.';
$string['contentmapping_selected'] = 'Selected';
$string['contentmapping_saving'] = 'Saving…';
$string['contentmapping_savefailed'] = 'Could not save. Your choices are still here; please retry.';
$string['contentmapping_cancelled'] = 'Changes cancelled. Saved mappings restored.';

// Display names for the curriculum roles derived in derive.php (the stored
// values stay the lower-case slugs; these are for display only).
$string['role_assessment'] = 'Assessment';
$string['role_group'] = 'Group';
$string['role_other'] = 'Other';
$string['role_programmeoutcome'] = 'Programme Outcome';
$string['role_session'] = 'Session';
$string['role_sessionoutcome'] = 'Session Outcome';
$string['role_strand'] = 'Strand';
$string['role_strandoutcome'] = 'Strand Outcome';
$string['role_unit'] = 'Unit';
$string['role_year'] = 'Year';
