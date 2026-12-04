# Security policy

## Reporting a vulnerability

Please report security problems privately by email to **support@madlen.io** with "Security" in the
subject. Do not open a public GitHub issue for a vulnerability.

Include the affected plugin version (`version.php`), your Moodle version, the steps to reproduce
and what an attacker could do. We will confirm that we received the report and keep you updated
until it is fixed. Once a fix is released we credit the reporter in `CHANGES.md` unless you ask us
not to.

## Scope

- This plugin (`tool_madlen`): the code in this repository.
- The Madlen LTI endpoints the plugin and Moodle talk to: the dynamic registration endpoint
  (`https://api.madlen.io/api/lti/register`) and Madlen's LTI 1.3 launch, Deep Linking and grade
  services.

Problems in Moodle core itself, including the External tool (mod_lti) activity, should be reported
to Moodle: https://moodledev.io/general/development/process/security

## Supported versions

Security fixes are made for the latest release only.

There is no bug bounty programme; we cannot offer payment for reports.
