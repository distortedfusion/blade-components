<?php

declare(strict_types=1);

namespace DistortedFusion\BladeComponents\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use DistortedFusion\BladeComponents\BladeComponents;
use DistortedFusion\BladeComponents\Components;
use DistortedFusion\BladeComponents\LayoutServiceProvider;
use DistortedFusion\BladeComponents\Tests\Fixtures\FixtureAssetManager;
use DistortedFusion\BladeComponents\ThemeManager;
use Illuminate\View\DynamicComponent;
use Orchestra\Testbench\TestCase as Orchestra;
use ReflectionClass;

abstract class TestCase extends Orchestra
{
    /**
     * Classes holding static configuration, which would otherwise leak between
     * tests. The dynamic component caches the registered component aliases.
     */
    private const STATEFUL_CLASSES = [
        BladeComponents::class,
        ThemeManager::class,
        Components\Accordion\Toggle::class,
        Components\Alert\Index::class,
        Components\Avatar\Index::class,
        Components\Layout\SidebarToggle::class,
        Components\ListGroup\Item::class,
        Components\Text\DateTime::class,
        DynamicComponent::class,
        FixtureAssetManager::class,
    ];

    protected function tearDown(): void
    {
        foreach (self::STATEFUL_CLASSES as $class) {
            $this->resetStaticProperties($class);
        }

        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [
            BladeIconsServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            LayoutServiceProvider::class,
        ];
    }

    private function resetStaticProperties(string $class): void
    {
        $reflection = new ReflectionClass($class);

        foreach ($reflection->getProperties() as $property) {
            if ($property->isStatic() && $property->getDeclaringClass()->getName() === $class) {
                $reflection->setStaticPropertyValue($property->getName(), $property->getDefaultValue());
            }
        }
    }
}
