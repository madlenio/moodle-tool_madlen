# Madlen for Moodle (tool_madlen)

Connect your Moodle site to [Madlen](https://madlen.io) in one screen.

Madlen is an AI-powered teaching platform. Through LTI 1.3, teachers add Madlen content to a
course with the content picker (Deep Linking), students open it from Moodle, and results come back
to the Moodle gradebook (Assignment and Grade Services).

This plugin does not implement LTI itself. It gives site administrators a "Connect Madlen" page
that starts Moodle core's **LTI Advantage dynamic registration** (the same flow as
*Manage tools > Tool URL > Add LTI Advantage*) for the registration link Madlen gives you, and then
activates the new tool and shows it in the activity chooser with one button.

## Requirements

- Moodle 4.5 LTS to 5.3 (tested on 4.5, 5.1 and 5.3).
- The core External tool activity (mod_lti) enabled.
- A Madlen registration link (or invite code). Ask Madlen for one at support@madlen.io.
- The Moodle server must be able to reach `https://api.madlen.io` over HTTPS.

## Installation

1. Install the plugin from the Moodle Marketplace, or unzip it into `admin/tool/madlen`
   (Moodle 5.1 and later: `public/admin/tool/madlen`).
2. Visit *Site administration > Notifications* to finish the installation.

No other steps are needed. The plugin has no settings.

## Connecting Madlen

1. Go to *Site administration > Plugins > Activity modules > External tool > Connect Madlen*.
2. Paste the registration link from Madlen (`https://api.madlen.io/api/lti/register?invite=…`)
   or only the invite code, and select **Connect Madlen**.
3. Moodle opens Madlen's registration page. If a Madlen tool already exists on the site, Moodle
   first asks whether to update it or register a new one. When registration finishes the window
   closes and you return to the plugin page.
4. Madlen now appears as **Waiting for activation**. Select **Activate and show in activity
   chooser**. Teachers can now add Madlen from the activity chooser.

The status list also shows Madlen tools that were set up by hand earlier. A tool that is active
but not in the activity chooser can be shown there with **Show in activity chooser**. Everything
else (privacy settings, course categories, deleting the tool) stays in core *Manage tools*.

If Madlen did not send an icon during registration, the plugin uses its own Madlen icon
(`admin/tool/madlen/pix/icon.png`) for the tool.

## Uninstalling

Uninstalling the plugin leaves the Madlen External tools and every Madlen activity in place; they
keep working and stay manageable in *Manage tools*. The only change is that tools using the
plugin's icon go back to the default External tool icon. The plugin has no tables or settings.

## Privacy

The plugin stores no personal data and implements the Privacy API as a null provider.

When a teacher or student opens Madlen from a course, Moodle's External tool (mod_lti) sends an
LTI launch to Madlen. Whether that launch includes the user's name and email is decided by the
tool's privacy settings in *Manage tools* ("Share launcher's name with tool", "Share launcher's
email with tool"), which is covered by mod_lti's own privacy provider. Madlen uses the name and
email to create the student's or teacher's Madlen account. Madlen's privacy notice:
https://madlen.io/privacy-policy/

## Security notes for site administrators

- **One Moodle, several schools.** Dynamic registration links every deployment of your Moodle site to
  the one Madlen school that issued the invite. If one Moodle hosts several schools (Moodle Workplace
  tenants, a shared hosted Moodle), do not use dynamic registration. Ask Madlen (support@madlen.io)
  for a manual registration so that each tenant's deployment is linked to the right school.
- **"Log in as".** Madlen trusts your Moodle to say who the user is. An administrator who uses
  "Log in as" on a linked teacher or student and then opens a Madlen activity is signed in to Madlen
  as that person. Give the "Log in as" capability only to administrators you would trust with your
  teachers' Madlen accounts.

To report a security problem, see `SECURITY.md`.

## Development

- Coding style: [moodle-cs](https://github.com/moodlehq/moodle-cs).
- `.github/workflows/moodle-ci.yml` runs [moodle-plugin-ci](https://moodlehq.github.io/moodle-plugin-ci/)
  (PHP lint, phpcs, phpdoc, validate, savepoints, mustache, grunt, PHPUnit and Behat) on every push
  and pull request, on Moodle 4.5 to 5.3 with PostgreSQL and MariaDB.
- Tests: PHPUnit in `tests/registration_test.php`, Behat in `tests/behat/`. The data generator
  (`tests/generator/`) creates a Madlen External tool in the state core dynamic registration leaves
  it in, so the tests never call Madlen.
- `amd/build` is generated with `grunt amd`; do not edit it by hand.

### Releasing

1. Update `version.php` (`$plugin->version` and `$plugin->release`) and add the release to
   `CHANGES.md`. Commit, wait for CI to pass.
2. Tag the release and build the ZIP from the tag. `git archive` leaves out the files marked
   `export-ignore` in `.gitattributes`, and `--prefix=madlen/` gives the ZIP the top-level `madlen/`
   folder that Moodle's plugin installer expects:

   ```bash
   git tag -a v0.1.2 -m "tool_madlen 0.1.2"
   git push origin v0.1.2
   git archive --format=zip --prefix=madlen/ -o tool_madlen-0.1.2.zip v0.1.2
   unzip -l tool_madlen-0.1.2.zip | head   # every path starts with madlen/
   ```

3. Upload the ZIP as a new version in the Moodle Plugins Directory. Do not build the ZIP with
   Finder or macOS `zip`/`tar`: they add `__MACOSX/` and `._*` files that break the plugin.

## Support

- Bug tracker: https://github.com/madlenio/moodle-tool_madlen/issues
- Source: https://github.com/madlenio/moodle-tool_madlen
- Help: support@madlen.io

## License

2026 Madlen Technology Ltd. GNU GPL v3 or later; see `LICENSE`.
