<p align="center">
    <picture><source media="(prefers-color-scheme: dark)" srcset=".github/media/upgates-logo-dark.png"><img src=".github/media/upgates-logo.png" height="74"></picture>
</p>

# Upgates PHP SDK

Elegant SDK written in PHP to work with the Upgates API, built with Saloon v4.

```php
use Codetiv\Upgates\Sdk\Upgates;

$upgates = new Upgates(
    storeName: 'dev-shop-1',
    serverMark: 't1',
    apiLogin: '11111111',
    apiKey: 'rdK2STJcJVWqq2G1'
);

// Uses product resource to get complete product's list
$products = $upgates->products()->listComplete();

foreach ($products as $item) {
    echo 'Product: ' . $item['code'] . PHP_EOL;
}
```

> **Maintained by [Codetiv](https://codetiv.cz/sluzby)**, an official Upgates partner.
> We build, migrate and extend e-shops on Upgates, including custom modules and integrations.
> [Upgates e-shop development →](https://codetiv.cz/sluzby)

## Installation

```bash
composer require codetiv/upgates-php-sdk
```

## Upgates API documentation

To get started, we highly recommend reading
the [API documentation](https://docs.upgates.com/api/intro).

## Usage & Authentication

To communicate with the API, you'll need to create an [integration access](https://doplnky.upgates.cz/detail/api). You can do this in the e-shop admin panel under the “Add-ons / API” section.

After you create new integration, you will need `apiLogin` and `apiKey` values - found in the **LOGIN** and **KLÍČ API** (API KEY) columns of the API integrations table. Note: the API key is hidden by default - click to reveal it before copying.

You'll also need your `storeName` and `serverMark` values, which you can find in your API access URL.  After creating an API integration in your admin panel, you'll see a URL below the API integrations table in the following format:

https://PROJECT.admin.SERVER.upgates.com/api/v2

- `storeName` = the `PROJECT` part (e.g. if the URL is `https://mystore.admin.s10.upgates.com/api/v2`, `storeName` is `mystore`)
- `serverMark` = the `SERVER` part (e.g. `s10`)

After you have all of that you can instantiate the SDK:

```php
use Codetiv\Upgates\Sdk\Upgates;

$upgates = new Upgates(
    storeName: 'mystore',
    serverMark: 's10',
    apiLogin: '11111111',
    apiKey: 'rdK2STJcJVWqq2G1'
);
```

## API coverage

Resource checklist based on the official [API reference](https://docs.upgates.com/api-reference).

- [x] Articles (Články)
- [x] Availabilities (Dostupnosti)
- [x] Shipments (Dopravy)
- [x] Invoices (Faktury)
- [x] Languages (Jazyky)
- [x] News (Aktuality)
- [x] Price lists (Ceníky)
- [x] E-shop settings (Nastavení eshopu)
- [x] Shop operator (Provozovatel eshopu)
- [x] API status (Status)
- [x] Conversion codes (Konverzní kódy)
- [x] Shopping carts (Košíky)
- [x] Products (Produkty)
- [x] Product lists (Produkty - seznamy)
- [x] Product reviews & ratings (Produkty - recenze a hodnocení)
- [x] Manufacturers (Výrobci)
- [x] Parameters (Parametry)
- [x] Custom fields (Vlastní pole)
- [x] Tags (Štítky)
- [x] Warehouses (Sklady)
- [x] Orders (Objednávky)
- [x] Order history (Objednávky - historie)
- [x] Order attachments (Objednávky - přílohy)
- [x] Order statuses (Stavy objednávek)
- [x] Customers (Zákazníci)
- [x] Customer groups (Skupiny zákazníků)
- [x] Users (Uživatelé)
- [x] Payments (Platby)
- [x] Discount coupons (Slevové kupóny)
- [x] Discount coupon templates (Slevové kupóny - šablony)
- [x] Advisors (Rádce)
- [x] Redirects (Přesměrování)
- [x] Webhooks (Webhooky)
- [x] Files (Soubory)
- [x] Graphics — code editor (Grafika - editor kódu)
- [x] Graphics — backups (Grafika - zálohy)
- [x] Benefits (Benefity)
- [x] Pricing formulas (Cenové vzorce)
- [x] Suppliers (Dodavatelé)
- [x] Translations (Překlady)
- [x] Recycling fees (Recyklační poplatky)
- [x] System email templates (Systémové emaily)
- [x] Forms (Formuláře)
- [x] Form items (Formuláře - položky)
- [x] Agreements (Souhlasy)
- [x] Surveys (Ankety)
- [x] Survey answers (Ankety - odpovědi)
- [x] VAT rates (DPH)
- [x] Units (Jednotky)
- [x] Document templates (Dokumenty)

## Commercial support

Need more than the SDK? At [Codetiv](https://codetiv.cz) we work only with Upgates. We can help with:

- **Custom connectors**: ERP, accounting (Pohoda, Money S3), warehouses, marketplaces
- **Custom modules** that extend Upgates beyond the built-in add-ons
- **Migrations to Upgates** from Shoptet, WooCommerce, PrestaShop or custom platforms
- **New e-shops on Upgates**, from design to launch

📩 [info@codetiv.cz](mailto:info@codetiv.cz) · [codetiv.cz/sluzby](https://codetiv.cz/sluzby)