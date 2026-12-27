# Synerixis Storefront Chat for Bagisto

Bagisto package `synerixis/bagisto-storefront-chat` (namespace `Synerixis\StorefrontChat`).
Local project only. Not submitted to the Bagisto extension marketplace, not pushed to any repository.

## What the package does

- Adds a settings page in the Bagisto admin: **Configuration > Synerixis Storefront Chat > Settings**
  (`/admin/configuration/synerixis_storefront_chat/settings`).
- The settings page stores, per channel, whether to show the chat button, the widget key, and an optional shop address.
- The widget key field accepts the widget key, or the whole chat script copied from the Synerixis workbench.
  When a script is pasted and the shop address is empty, the shop address written in that script (`data-shop`) is used.
- When the chat button is turned on and a widget key is saved, storefront pages get the Synerixis storefront chat widget,
  added at `bagisto.shop.layout.body.after`. The page loads the chat stylesheet and script from
  `https://api.synerixis.com/static/shoplazza/`, the same files the WooCommerce plugin uses.
- The widget uses the same markup and attributes as the existing storefront chat snippet:
  `data-shop`, `data-api-base`, `data-chat-path`, `data-widget-key`, `data-direct-path`.
- `data-shop` is the shop address from settings, otherwise the shop address in the pasted script,
  otherwise the request host. It is normalized to `host[:port][/path]`, lowercase, without scheme.
- If the page already has a Synerixis chat widget that the package did not add, a small script removes the
  package's widget so the page keeps one chat button. It checks again when the document is ready, because a
  script pasted into Configuration > custom JavaScript is printed after the package widget.
- Admin pages do not get the widget.
- The package stores no Synerixis password or service secret. The widget key is the public key that appears
  in the page HTML of any storefront widget.
- No database migration. Settings are stored in Bagisto's `core_config` table.

## Product name shown to the merchant

- Package description (`composer.json`): names Synerixis Customer Support (Synerixis 智能客服) and says buyer
  messages from several stores arrive in one inbox, and AI can reply to buyers automatically. It says the
  extension is free and that full use requires a Synerixis account.
- Configuration index: the "Synerixis Storefront Chat" entry describes Synerixis Customer Support the same way.
- Settings page: the top of the page repeats that description and has two links, "Register a Synerixis account"
  (https://app.synerixis.com/login?mode=register) and "Sign in to Synerixis" (https://app.synerixis.com/login).
  The connection fields come after it.
- The storefront chat button shown to buyers has no product notice, registration link or ad.

## Inbox delivery

The local Synerixis service (branch `feat/storefront-site-inbound`, commit `c975b38a`, not merged and not deployed)
accepts buyer messages from a connected Bagisto store.

The local connection flow:

1. In the Synerixis workbench, open Shops, add Bagisto, enter the homepage address, and save.
   Synerixis returns a widget key for that site.
2. Paste the widget key, or the whole chat script, into this package's widget key setting.
3. The storefront widget posts to the path `/api/webhook/bagisto/chat`.
   The chat script signs the message with the widget key and sends `X-Synerixis-Signature`.
4. The local service accepts the message when the shop is bound on that platform, the signature matches the widget key
   issued for that binding, and, outside Development, the browser origin matches the bound site.
   An unbound shop or a wrong signature is rejected.

The live service `https://api.synerixis.com/api/webhook/bagisto/chat` still returns 404,
because the local inbound change is not deployed. A merchant using the live service cannot receive these messages yet.

This package does not send Bagisto traffic to the WooCommerce route.

## How Bagisto extensions are installed

- A Bagisto extension is a Laravel package placed under `packages/<Vendor>/<Name>`.
  Bagisto's root `composer.json` has a path repository for `packages/*/*`.
- Composer install: copy this folder to `packages/Synerixis/StorefrontChat`, then run
  `composer require synerixis/bagisto-storefront-chat:@dev`. Laravel package discovery registers
  `Synerixis\StorefrontChat\Providers\StorefrontChatServiceProvider` from `extra.laravel.providers`,
  so no manual provider entry is needed.
- Manual install, without Composer require: add `"Synerixis\\StorefrontChat\\": "packages/Synerixis/StorefrontChat/src/"`
  to `autoload.psr-4` in the root `composer.json`, run `composer dump-autoload`, and add
  `Synerixis\StorefrontChat\Providers\StorefrontChatServiceProvider::class` to `bootstrap/providers.php`.
- Then run `php artisan optimize:clear`. If full page cache is on, clear it too
  (`php artisan responsecache:clear`), otherwise cached pages keep the old output.
- Paid extensions from the Bagisto marketplace are usually delivered as a zip whose `packages` folder is merged
  into the store, followed by the same autoload or provider registration.

## Marketplace

Bagisto has an extension marketplace run by Webkul at https://bagisto.com/en/extensions/, with a submission form
at https://bagisto.com/en/extension-form/. Nothing was submitted there and nothing was bought.

## Local test

Tested on a fresh local Bagisto 2.5.3 (Laravel 13) with MariaDB, at `http://127.0.0.1:8071`:

- `composer require synerixis/bagisto-storefront-chat:@dev` installed the package and discovery loaded the provider.
- The configuration index lists "Synerixis Storefront Chat". The settings page shows the product description and
  the register and sign-in links above the connection fields.
- Saving the settings through the admin form works. With the chat button on and a pasted chat script saved,
  the storefront home page, customer login page and search page contain one widget with the extracted key and shop.
- Shop address from settings is used when filled; otherwise the request host.
- With the chat button off, or with an invalid widget key, no widget is rendered.
- In headless Chrome, the widget stays when it is the only chat widget. When custom JavaScript adds another
  Synerixis chat widget, the package widget and its stylesheet and script tag are removed.
- Admin pages do not contain the widget.

Target: Bagisto 2.5.x.
