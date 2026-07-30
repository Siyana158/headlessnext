# HeadlessNext product line

Three separate WordPress products (not HeadlessCore):

| Product | Price | Repo | Folder |
|---------|-------|------|--------|
| **HeadlessNext Theme** | Free (GPL) | Public | `headlessnext-theme/` |
| **HeadlessNext Connector** | Free (GPL) | Public | `headlessnext-connector/` |
| **HeadlessNext Connector Pro** | Paid | **Private git** | Clone locally — not in public monorepo |

## Local dev layout (XAMPP)

```
C:\xampp\htdocs\headlessnext-test\wp-content\
  themes\headlessnext-theme\          ← from headlessnext-theme/
  plugins\headlessnext-connector\     ← from headlessnext-connector/ (free)
  plugins\headlessnext-connector-pro\ ← private repo clone (paid)
```

## What each does

- **Theme** — classic WordPress presentation (templates, blocks, no headless logic).
- **Connector (free)** — frontend URL, optional auto-revalidate on save, shared secret.
- **Connector Pro (paid)** — `hnp1.` license, HMAC-signed webhooks, delivery log, multi-site seats.

Pro requires the **free Connector** plugin active. Pro is sold via Stripe; keys are minted by HeadlessCore/aaru.live webhook (`hnp1.` format). See `docs/stripe-licensing.md`.

## Release sync

From repo root:

```bash
npm run products:status
npm run products:release -- 1.0.4 "Release note"
```

Set `HEADLESSNEXT_PRO_PLUGIN_PATH` if your private Pro clone is outside `headlessnext/headlessnext-connector-pro/`.

## Keys

Signing keypair for Pro licenses lives in `keys/` (gitignored). Never commit `*-private.pem`.
