# AcquiMerge — Responsive Design Audit

Measured live via Playwright across **3 viewports** (`1440×900` Desktop, `768×1024` Tablet, `390×844` Mobile) on 6 core pages (**18 viewport checks**).

---

## 1. Responsive Matrix (Actual Measurements)

| Page | Viewport | Document `overflowX` | `scrollW / innerW` | Nav Height | Overflowing Tables | Elements Extending Beyond Viewport (`right > innerW`) | Screenshot |
|---|---|---:|---:|---:|---:|---|---|
| Homepage (`/`) | `1440×900` | No | `1425 / 1440` | 69px | 0 | `ul.dropdown-menu` (`1462px`, +22px right edge) | `02_homepage_desktop.png` |
| Homepage (`/`) | `768×1024` | No | `753 / 768` | 69px | 0 | None | `resp_home_tablet.png` |
| Homepage (`/`) | `390×844` | No | `375 / 390` | 69px | 0 | **`a.amf-v2-vertical` (`406px`, +16px)**; low-contrast hamburger icon | `resp_home_mobile.png` |
| Listing (`/Welcome/pagelisting/1`) | `1440×900` | No | `1425 / 1440` | 69px | 0 | `ul.dropdown-menu` (`1462px`, +22px) | `03_listing_acquisition.png` |
| Listing (`/Welcome/pagelisting/1`) | `768×1024` | No | `753 / 768` | 69px | 0 | None | `resp_listing_tablet.png` |
| Listing (`/Welcome/pagelisting/1`) | `390×844` | No | `375 / 390` | 69px | 0 | `a.amf-type-tab` (`518px–679px`, scrollable tabs) | `resp_listing_mobile.png` |
| Login (`/login`) | `1440×900` | No | `1440 / 1440` | 0px | 0 | None | `01_login_desktop.png` |
| Login (`/login`) | `768×1024` | No | `768 / 768` | 0px | 0 | None | `resp_login_tablet.png` |
| Login (`/login`) | `390×844` | No | `390 / 390` | 0px | 0 | None | `resp_login_mobile.png` |
| Buyer Panel (`/buyerpanel`) | `1440×900` | No | `1425 / 1440` | 69px | 0 | `ul.dropdown-menu` (`1462px`, +22px) | `22_buyer_panel_default.png` |
| Buyer Panel (`/buyerpanel`) | `768×1024` | No | `753 / 768` | 69px | 0 | `button.buyer-tab-btn` (`792px–1070px`, horizontal tab scroll) | `resp_buyerpanel_tablet.png` |
| Buyer Panel (`/buyerpanel`) | `390×844` | No | `375 / 390` | 69px | 0 | `button.buyer-tab-btn` (`400px–664px`, horizontal tab scroll) | `resp_buyerpanel_mobile.png` |
| Seller Panel (`/sellerpanel`) | `1440×900` | No | `1425 / 1440` | 69px | 0 | `ul.dropdown-menu` (`1462px`, +22px) + **tab bar scrollbar visible!** | `26_buyer_accessing_sellerpanel.png` |
| Seller Panel (`/sellerpanel`) | `768×1024` | No | `753 / 768` | 69px | 0 | `button.buyer-tab-btn` (`892px–1201px`, horizontal tab scroll) | `resp_sellerpanel_tablet.png` |
| Seller Panel (`/sellerpanel`) | `390×844` | No | `375 / 390` | 69px | 0 | `button.buyer-tab-btn` (`449px–714px`, horizontal tab scroll) | `resp_sellerpanel_mobile.png` |
| Admin Opps (`/acquimer_admin/allopportunities`) | `1440×900` | No | `1425 / 1440` | 64px | 0 | None | `12_admin_allopportunities.png` |
| Admin Opps (`/acquimer_admin/allopportunities`) | `768×1024` | No | `753 / 768` | 64px | **1** | `table.am-table` (`962px`, scrollable table) | `resp_admin_opps_tablet.png` |
| Admin Opps (`/acquimer_admin/allopportunities`) | `390×844` | No | `375 / 390` | 64px | **1** | `table.am-table` (`954px`, scrollable table) | `resp_admin_opps_mobile.png` |

---

## 2. Key Responsive & UI Defects Found

1. **Mobile Hamburger Icon Contrast (`/` at `390×844`):** The navbar toggle button renders dark blue strokes on the `#071B30` navy background, making it hard to see (`resp_home_mobile.png`).
2. **Seller Panel Tab Bar Clipping (All Viewports including `1440×900`):** 11 Seller tabs cause a visible horizontal scrollbar even on `1440px` desktop, clipping `Asset Closure` and hiding `Notifications` off-screen (`26_buyer_accessing_sellerpanel.png`).
3. **Desktop Header Dropdown Alignment (`1440×900`):** Right-most `ul.dropdown-menu` computes to `right: 1462px` (+22px outside `1440px` viewport). Should apply `dropdown-menu-end` / `right: 0`.
4. **Mobile Vertical Cards (`/` at `390×844`):** `.amf-v2-vertical` extends to `406px` (+16px beyond `390px` viewport).
5. **Admin Tables on Tablet & Mobile:** `table.am-table` reaches `954–962px` (usable only via horizontal scroll wrapper).
6. **Login Page (`/login`):** Zero overflow or clipping at Desktop, Tablet, and Mobile (**cleanest responsive page tested**).
