# Design tooling

All tool use stays local to the project. No source, credentials or screenshots were submitted to a design service. No global npm packages or paid services were installed.

| Tool | Installed / reused | Availability |
| --- | --- | --- |
| Impeccable | npm 4.13.2; engine 0.1.36 Windows x64; .agents/skills/impeccable/SKILL.md | Installed for Codex at project scope, read directly during this session; CLI is working. Automatic skill discovery applies on the next turn. |
| Frontend Design | Existing C:/Users/Yoenis/.agents/skills/frontend-design/SKILL.md | Already present in the session skill catalog and read; no duplicate installation. |
| UI/UX Pro Max | Existing C:/Users/Yoenis/.codex/skills/ui-ux-pro-max/SKILL.md and Python search data | Already present and read; local design-system search executed. No unnecessary global uipro-cli installation. |
| Unslop | Not installed | Optional and redundant with the requested Impeccable review passes. |
| Playwright | Existing skill and @playwright/cli via npm cache | Real local Chromium screenshots and functional checks. |

Official sources reviewed before installer execution: https://github.com/pbakaus/impeccable, https://github.com/anthropics/skills/tree/main/skills/frontend-design and https://github.com/nextlevelbuilder/ui-ux-pro-max-skill. Read the Impeccable npm launcher/checksum-download logic and installer/telemetry documentation, and UI Pro Max CLI init/dependency metadata. Impeccable has a native Windows binary. UI Pro Max works through Python already available here; its generated color/font suggestions do not override the supplied brand. The generic enterprise-sales recommendation was rejected as unsuitable for an authenticated LMS; its accessibility guidance was retained.

Reference source snapshots under ignored output/design-tooling: Impeccable commit afcd57fb43cde2a38fcb648271fbe354155c3447 (source package identifies 4.13.1), UI Pro Max commit eceaaca451febd5d6928f7edde90809ad20d7831. The installed released Impeccable skill identifies 4.13.2; source and release versions are recorded separately.

Commands executed:

```powershell
$env:DO_NOT_TRACK='1'
$env:IMPECCABLE_NO_TELEMETRY='1'
$env:IMPECCABLE_HOME=Join-Path $PWD 'output/design-tooling/impeccable-cache'
npx impeccable@4.13.2 install --providers=codex -y
npx impeccable@4.13.2 telemetry off
.agents/skills/impeccable/scripts/impeccable.cmd context --target frontend/src/app
npx impeccable@4.13.2 detect frontend/src/ --json
python C:/Users/Yoenis/.codex/skills/ui-ux-pro-max/scripts/search.py "professional internal learning academy dashboard accessible editorial precise corporate healthcare" --design-system -p "Evolvia Academy"
```

Persistent project opt-out: .impeccable/config.json contains telemetry:false. Codex project hooks are in .codex/hooks.json. No other project's configuration was modified. Generated tool binaries/cache and upstream inspection clones are not Angular dependencies. Follow-up invocations must preserve the project telemetry opt-out.

The explicit brief supplies the audience, visual direction, constraints and permission to proceed autonomously. PRODUCT.md and DESIGN.md record that context; no speculative brand interview or paid image-generation round is needed. Impeccable audit/craft/Operate references, Frontend Design composition guidance and UI Pro Max accessibility guidance are applied with the user's stated precedence.

Validation tooling: local axe-core 4.14.1 is installed under ignored output/design-tooling/a11y, with install scripts disabled. It is not a production dependency. Playwright CLI captured local demo accounts only. No screenshots or private code were sent to design services. Impeccable static before/after results were empty arrays; rendered results and manual limitations are recorded in design-review/REVIEW.md. Unslop was not added because its role overlaps the installed design review tools.
