# HeadlessNext Product Line

The **HeadlessNext** family consists of three distinct WordPress software products designed for headless Next.js sites (independent from HeadlessCore):

---

## 📊 Overview & Repository Access

| Product Name | License / Pricing | Repository Visibility | Local Directory | Description |
| :--- | :--- | :--- | :--- | :--- |
| **HeadlessNext Theme** | Free (GPL v2+) | 🌐 **Public** | `headlessnext-theme/` | Classic WordPress theme for frontend rendering |
| **HeadlessNext Connector** | Free (GPL v2+) | 🌐 **Public** | `headlessnext-connector/` | Free plugin handling Next.js connection & revalidation |
| **HeadlessNext Connector Pro** | Paid (Commercial) | 🔒 **Private Git** | `headlessnext-connector-pro/` | Premium plugin for HMAC webhooks, logs & multi-site |

**Pro download / purchase:** https://aarudhra.online/headlessnext-connector-pro/  
**Free products:** https://aaru.live/free  
**Docs:** https://aaru.live/documentation/headlessnext-connector-pro

> [!NOTE]
> **Why Public vs. Private?**
> - **Public (Free)** products are published on GitHub & WordPress.org for community open-source use.
> - **Private (Paid)** products contain proprietary commercial licensing logic (`hnp1.`) and must remain in private repositories to prevent unauthorized distribution.
> - Obtain Connector Pro via https://aarudhra.online/headlessnext-connector-pro/, then clone the private repo into `headlessnext-connector-pro/` (or set `HEADLESSNEXT_PRO_PLUGIN_PATH`).

---

## 💻 Local Development Setup

To test the suite locally, copy or link the packages into your WordPress `wp-content/` directory:

```text
wp-content/
├── themes/
│   └── headlessnext-theme/           ← from headlessnext-theme/
└── plugins/
    ├── headlessnext-connector/        ← from headlessnext-connector/ (free)
    └── headlessnext-connector-pro/    ← private repo clone (paid)
```

---

## 🧩 Feature Breakdown

- 🎨 **HeadlessNext Theme (Free)**: Classic WordPress presentation layer (block templates, standard WP loops, zero headless overhead).
- 🔌 **HeadlessNext Connector (Free)**: Configures Next.js frontend URL, auto-revalidates cache on post update, shared secret authentication.
- 💎 **HeadlessNext Connector Pro (Paid)**: RSA/HMAC-signed webhooks, license verification (`hnp1.` keys), delivery log audit trail, multi-site license manager.

> [!IMPORTANT]
> **Dependency Requirement:**
> **Connector Pro** requires the **Free Connector** plugin to be active. Licenses are minted via Stripe webhooks (`hnp1.` format). See [docs/stripe-licensing.md](../docs/stripe-licensing.md).

---

## 🚀 Release Synchronization

To check or publish a synchronized product release across the monorepo:

```bash
# Check status across all products
npm run products:status

# Cut a new release (e.g. version 1.0.4)
npm run products:release -- 1.0.4 "Add webhook retry policy"
```

*Note: If your private Pro clone lives outside `headlessnext/headlessnext-connector-pro/`, set the `HEADLESSNEXT_PRO_PLUGIN_PATH` environment variable.*

---

## 🔑 License Keys & Security

Signing keypairs for Pro license minting are stored in `keys/` (gitignored).
> [!CAUTION]
> **Never commit `*-private.pem` files to version control.**

