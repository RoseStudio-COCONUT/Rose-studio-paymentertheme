# Rose-studio-paymentertheme

## Petal Cloud Paymenter theme

A drop-in customer-facing theme for Paymenter. It uses Paymenter's existing Blade, Livewire, route, cart, invoice, account, and support components; it does not change Paymenter core or any server provisioning/payment code.

## Compatibility

The theme was built against the current Paymenter `master` architecture: Laravel 13, Livewire 4, Tailwind CSS 4, and the standalone `themes/<name>` system. The source repository provided for this task was empty, so this theme follows the upstream default theme as its compatibility baseline. Confirm the same view/component contracts against your deployed Paymenter release before installing on production.

## Install

From the Paymenter application root (the directory containing `artisan` and `package.json`), you can run the installer directly from GitHub:

```sh
curl -fsSL https://raw.githubusercontent.com/RoseStudio-COCONUT/Rose-studio-paymentertheme/main/install.sh | sudo bash
```

The script backs up any existing `themes/petal-cloud`, downloads the latest theme, and runs the Paymenter theme build. It requires `curl`, `unzip`, `npm`, and the app's installed dependencies. The backup is kept in place for rollback.

To review the script before running it, download it first with `curl -fsSLo install-petal-cloud.sh https://raw.githubusercontent.com/RoseStudio-COCONUT/Rose-studio-paymentertheme/main/install.sh`, inspect it, then run `sudo bash install-petal-cloud.sh`.

1. Copy the theme files (`css/`, `js/`, `views/`, `theme.php`, and `vite.config.js`) into `themes/petal-cloud/` in the Paymenter application. Do not copy this repository's `.git` metadata. Keep the directory name `petal-cloud`; the Vite config and built asset path use it.
2. From the Paymenter application root, build the theme with the project's installed dependencies:

   ```sh
   npm run build petal-cloud
   ```

3. In Paymenter's admin settings, select **Petal Cloud** as the customer theme.
4. In the theme settings, customize the **Brand Name**, shop heading, shop description, search placeholder, announcement, and brand colors. The default palette is Petal pink with a deep plum dark mode. Existing saved color overrides stay in place after updating; reset the **Primary** and **Primary (Dark)** settings if you want the new pink defaults. Configure your light and dark logos in Paymenter's existing logo settings; otherwise the theme uses its built-in petal mark. Set the correct `APP_URL` in the application environment.
5. Review your product categories, product descriptions, plans, tax, terms, support settings, and payment gateways in Paymenter. The storefront only renders catalog data provided by the application.

For development, run `npm run dev petal-cloud` from the application root. Rebuild after changing theme CSS or JavaScript.

## Included customer-facing pages

This package includes a shop homepage populated from Paymenter's visible catalog products, plus themed category and product pages, product configuration/checkout, cart, dashboard, services, invoices and invoice transactions, account settings, authentication, and support tickets. The shop supports client-side product search, category filtering, and sorting. Its heading and description can be customized in Paymenter's theme settings. The customer area has responsive dashboard navigation, a collapsible desktop sidebar, account summaries, recent service and invoice tables, and redesigned service and billing views. These use the signed-in customer's actual records and preserve upstream Livewire actions, extension-provided service controls, backend-calculated prices, totals, payment status, and permissions.

This repository contains the theme only; it does not add products or categories to Paymenter's database and does not provide a `petal:catalog-install` Artisan command. Add catalog records through Paymenter's admin panel.

The inspected upstream route set does not include standalone order-history or transaction-history pages, and its theme has no separate knowledge-base route. Transactions are displayed on invoice details; no unsupported pages or fabricated customer data were added. Extension-provided service views continue to render through Paymenter's existing extension integration.

## Rollback

Select another installed theme in Paymenter admin settings. If a rollback is needed before the theme can be selected, change the existing `settings.theme` value back to the previously active theme in the normal Paymenter settings interface or database backup; do not remove Paymenter core files. Paymenter's Vite config writes this theme's assets to `public/petal-cloud/`.
