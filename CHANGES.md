# Changes

## 0.1.1 (2026-12-03)

- Uninstalling clears the plugin's icon from Madlen External tools, so they do not show a broken image.
- "Madlen could not be reached" names the host that was tried instead of always api.madlen.io.
- The page shows a "Connect Madlen" heading.
- CI runs moodle-plugin-ci on Moodle 4.5 to 5.3, on PostgreSQL and MariaDB.

## 0.1.0 (2026-12-03)

- First version: "Connect Madlen" admin page. Paste a Madlen registration link or invite code,
  Moodle core's LTI Advantage dynamic registration registers Madlen as an External tool, and one
  button activates it and shows it in the activity chooser.
