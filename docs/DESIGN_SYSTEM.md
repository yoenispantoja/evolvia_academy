# Evolvia Academy design system

The corporate source supplies the logo, purple, Poppins and Plus Jakarta Sans. Angular and Filament use Tailwind 4. Bootstrap is absent from the portal.

## Shared foundations

`design/tokens.css` is authoritative, imported by the portal stylesheet and the Filament theme. Change shared values there.

| Purpose | Value |
| --- | --- |
| Primary / hover | #5b2f91 / #4a2076 |
| Text / secondary text | #2b2234 / #615968 |
| Canvas / surface / divider | #faf9fb / #ffffff / #e4e0e8 |
| Sidebar | #30203f |
| Success text / background | #007b70 / #edf7f4 |
| Warning text / background | #7b4b09 / #fff7e8 |
| Error text / background | #a02b42 / #fff1f3 |
| Control / panel radius | 6px / 12px |
| Body / interface / metadata | 16px / 14px / 13px |
| Spacing | 4, 8, 12, 16, 20, 24, 32, 40, 48px |

Headings use Plus Jakarta Sans; body uses Poppins, both self-hosted. Reading line height is at least 1.5. Semantic accents include text or an icon; color alone never communicates completion or failure.

## Composition

The dashboard opens with actual assigned learning and a direct Continue Learning action. Other programs appear as rows. Progress comes from the server. Avoid decorative analytics and duplication of the current program.

Program pages use numbered modules and flat lesson lists. The workspace expands to 1600px with a grouped, collapsible plum outline. Desktop Focus mode removes the outline; mobile Contents reveals it. Previous/next links follow published lesson order. Activity details remain available without competing with learning content.

Authentication has labeled fields, inline validation and a restrained desktop introduction. Mobile prioritizes the form. Reuse shared button, field and feedback classes. Primary portal controls have 44px minimum targets and visible keyboard focus. Loading, disabled, empty, saved and failed states use understandable text.

Administration retains native Filament components. Navigation groups related work, tables remain dense and readable, forms use labeled sections, and metrics use real permission-scoped records. Reserve badges for meaningful states. Avoid promotional banners, oversized welcome panels, decorative card grids, accent strips and repeated uppercase labels.

## Responsive and accessibility review

Review at 1920x1080, 1440x900, 1366x768, 1024x768, 768x1024 and 390x844. Below desktop, the learning outline becomes optional. Table overflow stays within its scroll container. Reader content keeps a readable line length and a focusable named region.

Preserve semantic headings, native links/buttons, skip navigation, aria-current, aria-expanded, form error associations and reduced-motion behavior. Focus the new lesson heading after navigation. Never disable browser zoom or keyboard controls. Animation is limited to brief feedback and respects reduced motion.

WCAG 2.2 AA is the review target. Automated results are evidence, not certification. Real instructional videos require appropriate captions and any required audio description. See design-review/REVIEW.md for checked states and review limits.

## Portal refresh variation

User-approved direction on 2026-12-04 adds alternating mint, plum and white portal sections. The warm #e8bc78 continuation button is scoped to the dark current-program panel; primary purple remains the default elsewhere. Dark sections use pale #e1d7ec metadata and mint progress fills with measured contrast. The local learning-together.svg illustration depicts colleagues learning and is decorative (empty alt); headings and course information remain text. Header navigation pairs SVG icons with labels. Password visibility buttons use type=button, aria-controls, descriptive show/hide names and independent pressed states for password/confirmation. They preserve form values and do not submit the form. Keep this visual variation out of native administration and lesson media surfaces unless explicitly requested.

## Shared page grid

All portal routes now use the same 80rem outer container and responsive --ev-page-gutter (20px to 32px), including header, footer, authentication and lesson workspace. --ev-page-space sets the page's vertical padding (32px desktop, 24px mobile). The previous 100rem workspace exception is removed. Internal reading/form widths remain purpose-specific. Alternating module sections use equal padding so their headings align regardless of background color.

Administration shell follow-up: the authenticated topbar shares the plum sidebar background, with white/pale branding and a white logo backing. Keep the public admin login brand unchanged. Set padding on .fi-page-header-main-ctn only (20px desktop / 16px mobile); .fi-page adds no second vertical padding. Breadcrumb bottom spacing is 6px and content row gap 20px desktop / 16px mobile.
