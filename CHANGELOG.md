# Changelog

## Unreleased

## 1.4.0 (2026-12-17)

- Refactor: `QuickOrderController` is split into focused classes. The routes (names, paths, methods) are unchanged, but
  the controller services behind them changed. `QuickOrderController` (`tmonier_quick_order.controller.shop`) keeps the
  index, preview, add and result actions and no longer has `templateAction`, `reportAction`, `reorderAction` and
  `matrixAddAction`, which moved to `QuickOrderCsvController` (`tmonier_quick_order.controller.shop.csv`, template and
  report), `ReorderAction` (`tmonier_quick_order.controller.shop.reorder`) and `MatrixAddAction`
  (`tmonier_quick_order.controller.shop.matrix_add`). The session handling moved to `QuickOrderSessionStorage`
  (`tmonier_quick_order.session_storage`). An app that overrides a route or decorates `tmonier_quick_order.controller.shop`
  to reach one of these actions must point to the new service.
- Internal modernisation with Rector, no behaviour change.

## 1.3.0 (2026-10-21)

- Fix: the rate limiter is typed `RateLimiterFactoryInterface` instead of the concrete `RateLimiterFactory`, which Symfony 8
  no longer autowires.
- **Symfony 6.4 is no longer supported**: the plugin now requires Symfony 7.4 or 8 (`RateLimiterFactoryInterface`
  only exists since Symfony 7.3). PHP 8.2 stays supported with Symfony 7.4.

## 1.2.0 (2026-10-18)

- `example_lines` option: the example shown as the placeholder of the paste box is configurable; the default is now a
  translated, neutral example (`tmonier_quick_order.ui.lines_placeholder`) instead of a hard-coded one.

## 1.1.0 (2026-10-12)

- Order matrix on product pages: live component `tmonier_quick_order:product:matrix` in
  `sylius_shop.product.show.content.info.summary`, replacing the core add to cart form on
  products with 1 or 2 options (grid for 2 options, list for 1, beyond 2 options or beyond
  `matrix.max_grid_cells` cells). Activation without a field on Product: configuration lists,
  optional checkbox attribute, automatic rule (`matrix.auto`, `matrix.max_variants`).
- Catalog prices (`CatalogPricesCalculatorInterface` on Sylius 2.3, variant price calculator
  on 2.2), Omnibus struck price, estimate of units and amount.
- Adding uses the bulk cart adder (one order processing, line statuses, all-or-nothing option)
  and emits `sylius:shop:cart_changed`; quantities are re-checked on the server (variants of the
  product only, bounded array). No-JavaScript fallback: `POST /{locale}/quick-order/products/{productId}/matrix`.
- Hook `tmonier_quick_order.shop.product.matrix` under the matrix for other plugins.
- New configuration node `matrix`. No change to the 1.0 public API.
- Hook `tmonier_quick_order.shop.product.add_to_cart` (context `product`, `form`) for matrix
  products; when tmonier/sylius-tier-pricing-plugin is installed, its tier price table is shown
  there if every variant has the same tiers, otherwise a note.
- The quick order result and report pages honour `allow_guests`.

## 1.0.0

- Quick order page (paste, CSV), preview, error report, reorder, shop API bulk add.
