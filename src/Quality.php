<?php

declare(strict_types=1);

namespace GildedRose;

final class Quality
{
    public static function updateBeforeSale(Item $item): void
    {
        switch ($item->name) {
            case Constants::AGED_BRIE:
                self::increase($item);
                break;
            case Constants::BACKSTAGE_PASS:
                self::increaseBackstagePass($item);
                break;
            case Constants::SULFURAS:
                break;
            default:
                if (self::isConjured($item)) {
                    self::decreaseConjured($item);
                } else {
                    self::decrease($item);
                }
        }
    }

    public static function updateAfterExpiration(Item $item): void
    {
        if ($item->sellIn >= Constants::EXPIRATION_THRESHOLD) {
            return;
        }

        switch ($item->name) {
            case Constants::AGED_BRIE:
                self::increase($item);
                break;
            case Constants::BACKSTAGE_PASS:
                $item->quality = Constants::MIN_QUALITY;
                break;
            case Constants::SULFURAS:
                break;
            default:
                if (self::isConjured($item)) {
                    self::decreaseConjured($item);
                } else {
                    self::decrease($item);
                }
        }
    }

    public static function isConjured(Item $item): bool
    {
        return str_starts_with($item->name, Constants::CONJURED);
    }

    private static function increase(Item $item): void
    {
        if ($item->quality < Constants::MAX_QUALITY) {
            $item->quality = $item->quality + Constants::QUALITY_STEP;
        }
    }

    private static function decrease(Item $item, int $steps = Constants::QUALITY_STEP): void
    {
        $item->quality = max(Constants::MIN_QUALITY, $item->quality - $steps);
    }

    private static function decreaseConjured(Item $item): void
    {
        self::decrease($item, Constants::CONJURED_DEGRADATION_MULTIPLIER);
    }

    private static function increaseBackstagePass(Item $item): void
    {
        self::increase($item);

        if ($item->sellIn <= Constants::BACKSTAGE_DOUBLE_INCREASE_DAYS) {
            self::increase($item);
        }

        if ($item->sellIn <= Constants::BACKSTAGE_TRIPLE_INCREASE_DAYS) {
            self::increase($item);
        }
    }
}
