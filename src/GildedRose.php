<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    private const QUALITY_STEP = 1;

    private const DAY_STEP = 1;

    private const EXPIRATION_THRESHOLD = 0;

    private const BACKSTAGE_DOUBLE_INCREASE_DAYS = 10;

    private const BACKSTAGE_TRIPLE_INCREASE_DAYS = 5;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            if ($item->name !== self::AGED_BRIE && $item->name !== self::BACKSTAGE_PASS) {
                if ($item->quality > self::MIN_QUALITY) {
                    if ($item->name !== self::SULFURAS) {
                        $item->quality = $item->quality - self::QUALITY_STEP;
                    }
                }
            } else {
                if ($item->quality < self::MAX_QUALITY) {
                    $item->quality = $item->quality + self::QUALITY_STEP;
                    if ($item->name === self::BACKSTAGE_PASS) {
                        if ($item->sellIn <= self::BACKSTAGE_DOUBLE_INCREASE_DAYS) {
                            if ($item->quality < self::MAX_QUALITY) {
                                $item->quality = $item->quality + self::QUALITY_STEP;
                            }
                        }
                        if ($item->sellIn <= self::BACKSTAGE_TRIPLE_INCREASE_DAYS) {
                            if ($item->quality < self::MAX_QUALITY) {
                                $item->quality = $item->quality + self::QUALITY_STEP;
                            }
                        }
                    }
                }
            }

            if ($item->name !== self::SULFURAS) {
                $item->sellIn = $item->sellIn - self::DAY_STEP;
            }

            if ($item->sellIn < self::EXPIRATION_THRESHOLD) {
                if ($item->name !== self::AGED_BRIE) {
                    if ($item->name !== self::BACKSTAGE_PASS) {
                        if ($item->quality > self::MIN_QUALITY) {
                            if ($item->name !== self::SULFURAS) {
                                $item->quality = $item->quality - self::QUALITY_STEP;
                            }
                        }
                    } else {
                        $item->quality = self::MIN_QUALITY;
                    }
                } else {
                    if ($item->quality < self::MAX_QUALITY) {
                        $item->quality = $item->quality + self::QUALITY_STEP;
                    }
                }
            }
        }
    }
}
