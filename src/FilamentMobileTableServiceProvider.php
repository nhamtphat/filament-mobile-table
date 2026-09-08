<?php

namespace Nhamtphat\FilamentMobileTable;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentMobileTableServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-mobile-table';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews();
    }
}
