<?php

use LaraZeus\Delia\DeliaPlugin;
use LaraZeus\Delia\Filament\Resources\BookmarkResource;

it('returns null by default for navigation sort', function () {
    $plugin = DeliaPlugin::make();

    expect($plugin->getNavigationSort(BookmarkResource::class))->toBeNull();
});

it('supports setting a single int navigation sort', function () {
    $plugin = DeliaPlugin::make()->navigationSort(5);

    expect($plugin->getNavigationSort(BookmarkResource::class))->toBe(5);
});

it('supports setting per-resource navigation sort', function () {
    $plugin = DeliaPlugin::make()->navigationSort([
        BookmarkResource::class => 10,
    ]);

    expect($plugin->getNavigationSort(BookmarkResource::class))->toBe(10);
});

it('supports setting closure navigation sort', function () {
    $plugin = DeliaPlugin::make()->navigationSort(fn (string $resource) => $resource === BookmarkResource::class ? 7 : 99);

    expect($plugin->getNavigationSort(BookmarkResource::class))->toBe(7);
});
