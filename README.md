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

## License

Proprietary, see [LICENSE](LICENSE).
