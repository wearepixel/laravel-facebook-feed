<?php

declare(strict_types=1);

namespace Wearepixel\LaravelFacebookFeed;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Spatie\ArrayToXml\ArrayToXml;
use Wearepixel\LaravelFacebookFeed\Exceptions\MissingRequiredFieldException;

class LaravelFacebookFeed
{
    public readonly string $title;
    public readonly string $description;
    public readonly string $link;

    protected array $products = [];

    protected const array REQUIRED_PRODUCT_FIELDS = [
        'id',
        'link',
        'title',
        'price',
        'image_link',
    ];

    public static function init(string $title = '', string $description = '', string $link = ''): static
    {
        $feed = new static;
        $feed->title = $title;
        $feed->description = $description;
        $feed->link = $link;

        return $feed;
    }

    public function addItem(array $item): void
    {
        foreach (self::REQUIRED_PRODUCT_FIELDS as $field) {
            if (! isset($item[$field])) {
                throw new MissingRequiredFieldException("Required field '{$field}' is missing");
            }
        }

        $this->products[] = $item;
    }

    public function toXml(): string
    {
        $data = [
            'rss' => [
                '_attributes' => [
                    'xmlns:g' => 'http://base.google.com/ns/1.0',
                    'version' => '2.0',
                ],
                'channel' => [
                    'title' => $this->title,
                    'description' => $this->description,
                    'link' => $this->link,
                ],
            ],
        ];

        if ($this->products !== []) {
            $data['rss']['channel']['item'] = $this->products;
        }

        $xml = ArrayToXml::convert($data, '');

        return str_replace(['    ', '<root>', '</root>', "\n", "\r", '<remove>remove</remove>'], '', $xml);
    }

    public function generate(): Response
    {
        return ResponseFacade::make($this->toXml(), headers: ['Content-Type' => 'application/rss+xml']);
    }
}
