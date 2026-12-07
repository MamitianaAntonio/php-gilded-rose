<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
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
            Quality::updateBeforeSale($item);
            $this->decreaseSellIn($item);
            Quality::updateAfterExpiration($item);
        }
    }

    private function decreaseSellIn(Item $item): void
    {
        if ($item->name !== Constants::SULFURAS) {
            $item->sellIn = $item->sellIn - Constants::DAY_STEP;
        }
    }
}
