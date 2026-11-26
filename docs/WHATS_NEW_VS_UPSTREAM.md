# What's new in Ashbi Subscriptions compared with WPSubscription

Ashbi Subscriptions started from the free, GPL-2.0-or-later WPSubscription 2.0.0 package published on WordPress.org by Convers Lab. The exact package and its checksum are recorded in [LEGAL_PROVENANCE.md](LEGAL_PROVENANCE.md). We keep their copyright notices and give them credit. Their name appears only to say where the code came from.

This page lists what Ashbi added or changed, so reviewers and store owners can see what's different. Where a feature still needs a real-world check (payment sandboxes, a client-site copy), this page says so. The detailed status lives in [FEATURE_MATRIX.md](FEATURE_MATRIX.md).

## In numbers

Measured from the unmodified import commit (`cd78f58`) to the current branch:

- **Plugin code:** 161 files changed, 18,552 lines added and 7,804 removed. Of the 190 original code files, only 57 are unchanged. 34 code files are new.
- **Tests and tooling:** 127 new files and 16,908 lines (PHPUnit, WordPress/WooCommerce runtime checks, package and rollback checks). The original package shipped no tests.
- **History:** 144 commits since the import.

## Features that are paid-only in WPSubscription, free here

All of these are free, with no upsell, license key or account.

| Feature | Status |
| --- | --- |
| Variable product subscriptions | Built and tested |
| Sign-up fees | Built and tested |
| Split / instalment payments | Built and tested |
| Pause and resume | Built and tested |
| Scheduled cancellation (end of period) | Built and tested |
| Early and manual renewal | Built and tested |
| Custom renewal pricing | Built and tested |
| Customers change their saved card (Stripe) | Built and tested. PayPal replacement is deliberately off until a provider-approved flow is tested. |
| Smart retries and grace periods | Built and tested |
| Recurring coupons with limits | Built and tested |
| Upgrade / downgrade (plan switching) | Built and tested |
| MRR, churn and revenue-at-risk reports | Built and tested |
| Failed-payment recovery emails | Built and tested |
| Cancellation reasons and analytics | Built and tested |
| Privacy-safe report export with retention controls | Built and tested |
| REST API and activity log | Built. A client-site check is still pending. |
| Support diagnostics (aggregate, no customer data) | Built. A client-site check is still pending. |
| Multilingual and block checkout support | Built. Passes the packaged HPOS/checkout test matrix. A client-site check is still pending. |
| Automated Stripe renewals | Built. Payment sandbox verification is still pending. |

## Safety and reliability work

These are new or substantially extended compared with the original package:

- **No double charges:** each renewal takes a durable claim before it charges, and it's safe to retry after a crash.
- **Gateway reconciliation:** Stripe and PayPal results are checked against the store, so a lost webhook doesn't leave a subscription in the wrong state.
- **Clear cancellation:** a merchant can end a subscription now or at the end of the period. Customers get a saved receipt with a reference number. A contact form or email never silently cancels billing; a person reviews it.
- **Consent records:** renewal consent and billing terms are recorded with the order.
- **Safer migrations:** a dry run, a quarantine for records that don't match, and a tested database-and-package rollback.
- **Security fixes:** tighter capability and nonce checks on admin actions, stronger webhook replay handling, and customer data, tokens and webhook bodies kept out of logs.
- **HPOS:** the original declared support. Ashbi tests it with WooCommerce's order storage both on and off.

## Design and ease of use

- Onboarding now reviews instalment commitments and can resume where the merchant left off.
- **Shared Ashbi looks** on every customer screen (plan selector, My Account, cancellation): Minimal, Editorial, Bold or Glass, plus one accent colour. They use the store theme's fonts, and text on the accent picks black or white for contrast. These are the same looks used by Ashbi Mega Menu, Ashbi Testimonials and Ashbi Portfolio Grid.
- Original Ashbi branding: name, icon, banner and copy. No WPSubscription logos, screenshots or marketing text are used, and the original logo file is left out of the release ZIP.

## Kept on purpose

So stores can switch without losing data, Ashbi keeps the original database keys, post types, `subscrpt_*` hooks and the `subscription` text domain in the GitHub build. The WordPress.org build renames only what WordPress.org needs (name, slug, text domain) and never changes stored data. See [COMMUNITY_PACKAGE.md](COMMUNITY_PACKAGE.md).

Don't run Ashbi Subscriptions and WPSubscription on the same site at the same time.

## Still to verify before a general release

- Stripe and PayPal sandbox runs, including crash-window tests
- Install on a copy of a real client store and reconcile its subscriptions and orders

Until these pass, we don't claim production payment certification.
