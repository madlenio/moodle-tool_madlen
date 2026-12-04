# Changes

## 1.0.0 (2026-12-05)

- First stable release for Moodle Marketplace. No code changes since 0.1.2.
- Verified end to end against Madlen production (`api.madlen.io`): a registration link created
  by Madlen registered a new site-level LTI 1.3 tool in Moodle 5.3, the Connect Madlen page
  activated it, and Madlen appeared in the teachers' activity chooser.

## 0.1.2 (2026-12-04)

- Behat tests for the Connect Madlen page: the page opens, a link that is not a Madlen
  registration link is refused, and a registered Madlen tool is activated. A test data generator
  creates the tool, so tests do not contact Madlen.
- CI runs the Behat tests, pins every GitHub Action to a commit and verifies the Composer download.
- `SECURITY.md` explains how to report a vulnerability. README has security notes for site
  administrators: sites that host several schools, and "Log in as".

## 0.1.1 (2026-12-03)

- Uninstalling clears the plugin's icon from Madlen External tools, so they do not show a broken image.
- "Madlen could not be reached" names the host that was tried instead of always api.madlen.io.
- The page shows a "Connect Madlen" heading.
- CI runs moodle-plugin-ci on Moodle 4.5 to 5.3, on PostgreSQL and MariaDB.

## 0.1.0 (2026-12-03)

- First version: "Connect Madlen" admin page. Paste a Madlen registration link or invite code,
  Moodle core's LTI Advantage dynamic registration registers Madlen as an External tool, and one
  button activates it and shows it in the activity chooser.
