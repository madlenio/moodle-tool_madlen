# CLAUDE.md

## Companion docs PR and decisions (2026-12-28)

- **Every job gets a companion PR in [`madlen-documents`](https://github.com/madlenio/madlen-documents).** Open one per
  Linear issue, even when the job spans several repos. Update the existing doc for the topic; add a new file only when
  none covers it. Follow that repo's `CLAUDE.md` and link the two PRs to each other. The job is not ready to merge
  without it.
- **Read the decisions first.** Before changing product behaviour or UI, search
  [`madlen-kurallar`](https://github.com/madlenio/madlen-kurallar) with the `kural` skill (`madlen-skills/tools/kural`)
  and cite the rule you relied on in the PR. If the work contradicts a rule, stop and ask.
- **Record new decisions there.** Product and design decisions (what, why, who decided) go to `madlen-kurallar` through
  `kural`, once a person confirms them. An agent never approves its own decision. `madlen-documents` explains how things
  work and links to the rule; it does not keep a second copy of the decision.
