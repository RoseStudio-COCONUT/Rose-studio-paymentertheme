# Rose-studio-paymentertheme

## Petal Cloud Paymenter theme

A drop-in customer-facing theme for Paymenter. It uses Paymenter's existing Blade, Livewire, route, cart, invoice, account, and support components; it does not change Paymenter core or any server provisioning/payment code.

## Compatibility

The theme was built against the current Paymenter `master` architecture: Laravel 13, Livewire 4, Tailwind CSS 4, and the standalone `themes/<name>` system. The source repository provided for this task was empty, so this theme follows the upstream default theme as its compatibility baseline. Confirm the same view/component contracts against your deployed Paymenter release before installing on production.

## Install

1. Copy the theme files (`css/`, `js/`, `views/`, `theme.php`, and `vite.config.js`) into `themes/petal-cloud/` in the Paymenter application. Do not copy this repository's `.git` metadata. Keep the directory name `petal-cloud`; the Vite config and built asset path use it.
2. From the Paymenter application root, build the theme with the project's installed dependencies:

   ```sh
   npm run build petal-cloud
   ```

3. In Paymenter's admin settings, select **Petal Cloud** as the customer theme.
4. In the theme settings, customize the **Brand Name**, homepage headline and buttons, hero illustration text, section headings and descriptions, benefit cards, announcement, optional FAQ, and light/dark brand colors. You can also hide the hero illustration, featured products, or benefits section. Configure your light and dark logos in Paymenter's existing logo settings; otherwise the theme uses its built-in petal mark. Set the correct `APP_URL` in the application environment.
5. Review your product categories, product descriptions, plans, tax, terms, support settings, and payment gateways in Paymenter. The storefront only renders catalog data provided by the application.

For development, run `npm run dev petal-cloud` from the application root. Rebuild after changing theme CSS or JavaScript.

## Included customer-facing pages

This package includes themed views for the homepage, categories and products, product configuration/checkout, cart, dashboard, services, invoices and invoice transactions, account settings, authentication, and support tickets. The storefront highlights only visible, currently available catalog products, and category pages support instant client-side search and sorting. Homepage copy and section visibility can be customized in Paymenter's theme settings, without editing templates. Optional admin-configured announcements and homepage FAQs are also supported. Dashboard counters and shortcuts use the signed-in customer's actual services, invoices, and tickets. It retains upstream Livewire actions and backend-calculated prices, totals, payment status, and permissions.

The inspected upstream route set does not include standalone order-history or transaction-history pages, and its theme has no separate knowledge-base route. Transactions are displayed on invoice details; no unsupported pages or fabricated customer data were added. Extension-provided service views continue to render through Paymenter's existing extension integration.

## Rollback

Select another installed theme in Paymenter admin settings. If a rollback is needed before the theme can be selected, change the existing `settings.theme` value back to the previously active theme in the normal Paymenter settings interface or database backup; do not remove Paymenter core files. Paymenter's Vite config writes this theme's assets to `public/petal-cloud/`.
