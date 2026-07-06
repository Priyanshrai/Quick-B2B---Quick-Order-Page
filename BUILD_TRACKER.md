# QuickB2B — SHOPLINE Build Tracker

> Started: 2026-07-06 | Last Updated: 2026-07-06 Phase 1-3 Done | Next: Phase 4

---

## 🔵 Phase 1: Foundation — DB & Token Setup ✅

| #   | Task                                                     | Status | File                                      |
| --- | -------------------------------------------------------- | ------ | ----------------------------------------- |
| 1.1 | Add `storefront_access_token` column to shops migration  | ✅     | `database/migrations/`                    |
| 1.2 | Add `write_bulkoperation`, `write_page` scopes to `.env` | ✅     | `.env`                                    |
| 1.3 | Add `storefront_access_token` to Shop model `$fillable`  | ✅     | `app/Models/Shop.php`                     |
| 1.4 | Create storefront token on OAuth callback                | ✅     | `app/Http/Controllers/AuthController.php` |
| 1.5 | Add `createStorefrontToken()` to ShoplineApiService      | ✅     | `app/Services/ShoplineApiService.php`     |
| 1.6 | Run migration + test OAuth flow                          | ✅     | Terminal                                  |

---

## 🟢 Phase 2: Product Catalog ✅

| #   | Task                                                  | Status |
| --- | ----------------------------------------------------- | ------ |
| 2.1 | Add `createBulkProductQuery()` to ShoplineApiService  | ✅     |
| 2.2 | Add `getCurrentBulkOperation()` to ShoplineApiService | ✅     |
| 2.3 | Create `RefreshProductCacheJob`                       | ✅     |
| 2.4 | Map SHOPLINE product JSON → cache format              | ✅     |
| 2.5 | Add catalog status endpoint                           | ✅     |

---

## 🟡 Phase 3: Quick Order Storefront Page ✅

| #   | Task                                             | Status |
| --- | ------------------------------------------------ | ------ |
| 3.1 | Route: `GET /quick-order/{handle}`               | ✅     |
| 3.2 | `proxy.blade.php` (port from Shopify)            | ✅     |
| 3.3 | `scripts.blade.php` (search, filter, pagination) | ✅     |
| 3.4 | `styles.blade.php` (self-contained CSS)          | ✅     |
| 3.5 | `inactive.blade.php`                             | ✅     |
| 3.6 | Products API endpoint                            | ✅     |

---

## 🔴 Phase 4: Cart & Draft Orders

| #   | Task                                | Status |
| --- | ----------------------------------- | ------ |
| 4.1 | Pass storefront token to view       | ⬜     |
| 4.2 | `cartCreate` mutation in browser JS | ⬜     |
| 4.3 | `cartLinesAdd` for bulk add         | ⬜     |
| 4.4 | "Bulk to Cart" button               | ⬜     |
| 4.5 | Draft Order API endpoint (proxy)    | ⬜     |
| 4.6 | `CreateDraftOrderJob`               | ⬜     |
| 4.7 | Redirect to store checkout          | ⬜     |

---

## 🟣 Phase 5: Page Management

| #   | Task                            | Status |
| --- | ------------------------------- | ------ |
| 5.1 | Page CRUD in ShoplineApiService | ⬜     |
| 5.2 | `PageController`                | ⬜     |
| 5.3 | Auto-create page on install     | ⬜     |
| 5.4 | Dashboard: page status          | ⬜     |
| 5.5 | Dashboard: delete page button   | ⬜     |
| 5.6 | Uninstall: auto-delete page     | ⬜     |

---

## 🟠 Phase 6: Settings Page

| #   | Task                               | Status |
| --- | ---------------------------------- | ------ |
| 6.1 | `quick_order_settings` migration   | ⬜     |
| 6.2 | `QuickOrderSetting` model          | ⬜     |
| 6.3 | Settings routes + controller       | ⬜     |
| 6.4 | Settings Blade view                | ⬜     |
| 6.5 | Apply settings in products API     | ⬜     |
| 6.6 | Apply settings in quick order view | ⬜     |

---

## ⚪ Phase 7: Polish

| #   | Task                           | Status |
| --- | ------------------------------ | ------ |
| 7.1 | CSV upload handler             | ⬜     |
| 7.2 | Sample CSV download            | ⬜     |
| 7.3 | Clear All / Select All buttons | ⬜     |
| 7.4 | Help page                      | ⬜     |
| 7.5 | Billing guard integration      | ⬜     |
| 7.6 | GDPR webhook verify            | ⬜     |
| 7.7 | E2E test on dev store          | ⬜     |

---

## Legend

- ✅ Done
- ⏳ In Progress
- ❌ Blocked
- ⬜ Not Started
