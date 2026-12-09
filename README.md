# ImiDiQuote

Shopware 6 plugin that turns the cart into a quote request cart: when enabled, payment,
shipping, promotions and the related checkout blocks are hidden, so an order becomes a request.

## Installation

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/iMi-digital/shopware-quote.git" }
]
```

```bash
composer require imi/imidi-quote
bin/console plugin:refresh
bin/console plugin:install --activate ImiDiQuote
```

Enable it per sales channel in the plugin configuration (`ImiDiQuote.config.enabled`).

## Configuration

All options are set per sales channel. *Override snippets* and *Hide prices* only take effect where *Enable plugin* is on.

| Option | Effect |
|---|---|
| Enable plugin | Hides payment, shipping, promotions and related checkout blocks, plus payment, shipping and tracking details in the order history |
| Override snippets | Replaces cart/order wording with request wording (de-DE, en-GB). Snippets edited in the administration still take precedence. Clear the cache after changing. |
| Hide prices | Hides prices on product pages, listings, search suggestions, cart, checkout and order history |

Mail templates and documents (except the delivery note headline) are not covered and have to be adjusted in the administration.

## License

Proprietary, see [LICENSE](LICENSE).
