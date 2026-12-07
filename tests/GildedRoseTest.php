<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testStandardItemLosesOneQualityBeforeExpiration(): void
    {
        $item = new Item('foo', 5, 10);

        $this->updateQuality($item);

        $this->assertSame(9, $item->quality);
        $this->assertSame(4, $item->sellIn);
    }

    public function testStandardItemLosesTwoQualityAfterExpiration(): void
    {
        $item = new Item('foo', 0, 10);

        $this->updateQuality($item);

        $this->assertSame(8, $item->quality);
        $this->assertSame(-1, $item->sellIn);
    }

    public function testQualityNeverBecomesNegative(): void
    {
        $item = new Item('foo', 0, 0);

        $this->updateQuality($item);

        $this->assertSame(0, $item->quality);
    }

    public function testAgedBrieGainsOneQualityBeforeExpiration(): void
    {
        $item = new Item('Aged Brie', 5, 10);

        $this->updateQuality($item);

        $this->assertSame(11, $item->quality);
    }

    public function testAgedBrieGainsTwoQualityAfterExpiration(): void
    {
        $item = new Item('Aged Brie', 0, 10);

        $this->updateQuality($item);

        $this->assertSame(12, $item->quality);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $item = new Item('Aged Brie', 5, 50);

        $this->updateQuality($item);

        $this->assertSame(50, $item->quality);
    }

    public function testSulfurasKeepsItsQuality(): void
    {
        $item = new Item('Sulfuras, Hand of Ragnaros', 5, 80);

        $this->updateQuality($item);

        $this->assertSame(80, $item->quality);
    }

    public function testSulfurasKeepsItsSellIn(): void
    {
        $item = new Item('Sulfuras, Hand of Ragnaros', 5, 80);

        $this->updateQuality($item);

        $this->assertSame(5, $item->sellIn);
    }

    public function testBackstagePassGainsOneQualityWhenMoreThanTenDays(): void
    {
        $item = new Item('Backstage passes to a TAFKAL80ETC concert', 15, 10);

        $this->updateQuality($item);

        $this->assertSame(11, $item->quality);
    }

    public function testBackstagePassGainsTwoQualityWhenTenDaysOrLess(): void
    {
        $item = new Item('Backstage passes to a TAFKAL80ETC concert', 10, 10);

        $this->updateQuality($item);

        $this->assertSame(12, $item->quality);
    }

    public function testBackstagePassGainsThreeQualityWhenFiveDaysOrLess(): void
    {
        $item = new Item('Backstage passes to a TAFKAL80ETC concert', 5, 10);

        $this->updateQuality($item);

        $this->assertSame(13, $item->quality);
    }

    public function testBackstagePassQualityDropsToZeroAfterConcert(): void
    {
        $item = new Item('Backstage passes to a TAFKAL80ETC concert', 0, 10);

        $this->updateQuality($item);

        $this->assertSame(0, $item->quality);
        $this->assertSame(-1, $item->sellIn);
    }

    public function testBackstagePassQualityNeverExceedsFifty(): void
    {
        $item = new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49);

        $this->updateQuality($item);

        $this->assertSame(50, $item->quality);
    }

    public function testConjuredItemLosesTwoQualityBeforeExpiration(): void
    {
        $item = new Item('Conjured Mana Cake', 5, 10);

        $this->updateQuality($item);

        $this->assertSame(8, $item->quality);
    }

    public function testConjuredItemLosesFourQualityAfterExpiration(): void
    {
        $item = new Item('Conjured Mana Cake', 0, 10);

        $this->updateQuality($item);

        $this->assertSame(6, $item->quality);
    }

    public function testConjuredQualityNeverBecomesNegative(): void
    {
        $item = new Item('Conjured Mana Cake', 0, 1);

        $this->updateQuality($item);

        $this->assertSame(0, $item->quality);
    }

    private function updateQuality(Item $item): void
    {
        $gildedRose = new GildedRose([$item]);
        $gildedRose->updateQuality();
    }
}
