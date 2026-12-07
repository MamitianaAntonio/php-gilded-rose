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
            $this->updateQualityBeforeSale($item);
            $this->decreaseSellIn($item);
            $this->updateQualityAfterExpiration($item);
        }
    }

    private function updateQualityBeforeSale(Item $item): void
    {
        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                break;
            case self::BACKSTAGE_PASS:
                $this->increaseBackstagePassQuality($item);
                break;
            case self::SULFURAS:
                break;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        if ($item->name !== self::SULFURAS) {
            $item->sellIn = $item->sellIn - self::DAY_STEP;
        }
    }

    private function updateQualityAfterExpiration(Item $item): void
    {
        if ($item->sellIn >= self::EXPIRATION_THRESHOLD) {
            return;
        }

        switch ($item->name) {
            case self::AGED_BRIE:
                $this->increaseQuality($item);
                break;
            case self::BACKSTAGE_PASS:
                $item->quality = self::MIN_QUALITY;
                break;
            case self::SULFURAS:
                break;
            default:
                $this->decreaseQuality($item);
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + self::QUALITY_STEP;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - self::QUALITY_STEP;
        }
    }

    private function increaseBackstagePassQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn <= self::BACKSTAGE_DOUBLE_INCREASE_DAYS) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn <= self::BACKSTAGE_TRIPLE_INCREASE_DAYS) {
            $this->increaseQuality($item);
        }
    }
}
