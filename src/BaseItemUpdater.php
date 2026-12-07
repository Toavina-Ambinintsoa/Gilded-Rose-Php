<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Template method: update the quality, age the item, then apply the expired rule.
 */
abstract class BaseItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $this->updateQualityForTheDay($item);
        $this->decreaseSellIn($item);

        if ($this->isExpired($item)) {
            $this->updateQualityOnceExpired($item);
        }
    }

    abstract protected function updateQualityForTheDay(Item $item): void;

    abstract protected function updateQualityOnceExpired(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality = $item->quality + 1;
        }
    }

    protected function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = $item->quality - 1;
        }
    }

    protected function resetQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }

    private function decreaseSellIn(Item $item): void
    {
        $item->sellIn = $item->sellIn - 1;
    }

    private function isExpired(Item $item): bool
    {
        return $item->sellIn < 0;
    }
}