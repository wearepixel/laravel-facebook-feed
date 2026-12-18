[![Laravel Facebook Feed](.github/banner.png)](https://wearepixel.com.au/docs/laravel-facebook-feed)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/wearepixel/laravel-facebook-feed.svg)](https://packagist.org/packages/wearepixel/laravel-facebook-feed)
[![Tests](https://img.shields.io/github/actions/workflow/status/wearepixel/laravel-facebook-feed/tests.yml?label=tests)](https://github.com/wearepixel/laravel-facebook-feed/actions/workflows/tests.yml)
[![PHP Version](https://img.shields.io/packagist/php-v/wearepixel/laravel-facebook-feed.svg)](https://packagist.org/packages/wearepixel/laravel-facebook-feed)
[![Total Downloads](https://img.shields.io/packagist/dt/wearepixel/laravel-facebook-feed.svg)](https://packagist.org/packages/wearepixel/laravel-facebook-feed)
[![License](https://img.shields.io/packagist/l/wearepixel/laravel-facebook-feed.svg)](https://packagist.org/packages/wearepixel/laravel-facebook-feed)

Generate an XML product feed for a Facebook catalog from your Laravel app. Full documentation is at [wearepixel.com.au/docs/laravel-facebook-feed](https://wearepixel.com.au/docs/laravel-facebook-feed).

Return the feed from a controller so it is generated on each request and always matches your products.

## Requirements

- PHP 8.4+
- Laravel 10, 11, 12 or 13

## Installation

```bash
composer require wearepixel/laravel-facebook-feed
```

## Usage

```php
use Wearepixel\LaravelFacebookFeed\LaravelFacebookFeed;

$feed = LaravelFacebookFeed::init(
    title: 'My Store',
    description: 'My store product feed',
    link: 'https://mystore.com',
);

$feed->addItem([
    'id'         => 'item_001',
    'title'      => 'Blue Nikes',
    'link'       => 'https://mystore.com/products/blue-nikes',
    'price'      => '29.99 AUD',
    'image_link' => 'https://mystore.com/images/blue-nikes-001.jpg',
]);

return $feed->generate();
```

### Required item fields

| Field        | Description                                      |
| ------------ | ------------------------------------------------ |
| `id`         | Unique product identifier                        |
| `title`      | Product name                                     |
| `link`       | URL to the product page                          |
| `price`      | Price including currency code (e.g. `29.99 AUD`) |
| `image_link` | URL to the main product image                    |

Any additional fields supported by the [Facebook Product Feed Specification](https://www.facebook.com/business/help/120325381656392) can be passed alongside the required fields.

## Upgrading from 2.x

See the [upgrade guide](https://wearepixel.com.au/docs/laravel-facebook-feed/v3/upgrade-guide).

## Testing

```bash
composer test
```

## License

MIT
