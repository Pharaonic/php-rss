<p align="center"><a href="https://pharaonic.dev/packages/php/rss" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/php-rss/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.6&color=blue&style=flat-square" alt="PHP Version : 8.6"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/php-rss/actions/workflows/build.yml/badge.svg?branch=develop" alt="Build">
  <br>
  <a href="https://packagist.org/packages/pharaonic/php-rss" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/php-rss&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/php-rss" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-rss/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/php-rss" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-rss/downloads" alt="Packagist Downloads"></a>
</p>

<h3 align="center">Lightweight, dependency-free RSS 2.0 feed generator with Atom, Content, Dublin Core and Media RSS support.</h3>
<br>

## Installation

```bash
composer require pharaonic/php-rss
```

## Usage

```php
use Pharaonic\RSS\Feed;
use Pharaonic\RSS\Item;

$feed = Feed::make()
    ->title('Pharaonic Blog')
    ->link('https://pharaonic.dev/blog')
    ->description('News & releases from the Pharaonic team.')
    ->addItem(
        Item::make()
            ->title('PHP RSS rebuilt')
            ->link('https://pharaonic.dev/blog/php-rss-rebuilt')
            ->publishedAt(new DateTimeImmutable('2026-10-06 10:00:00'))
    );

header('Content-Type: application/rss+xml; charset=UTF-8');
echo $feed->toXml();
```

## Documentation

Full documentation: [PHP RSS Documentation](https://pharaonic.dev/packages/php/rss).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
