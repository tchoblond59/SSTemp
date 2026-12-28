<?php

namespace Tchoblond59\SSTemp;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSTempPlugin implements ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
{
    public const ID = 'tchoblond59/sstemp';
    public const TYPE = self::ID.':temperature';

    public function definition(): PluginDefinition
    {
        return new PluginDefinition(self::ID, 'SSTemp', 'Température MySensors');
    }

    public function devices(): array
    {
        return ['temperature' => TemperatureSensor::class];
    }

    public function widgets(): array
    {
        return [new WidgetDefinition('temperature', 'Température', 'thermometer', stateKey: 'temperature')];
    }

    public function settingsRoutes(): array
    {
        return ['temperature' => 'settings.'.self::TYPE];
    }

    public function messageHandlers(): array
    {
        return [EventListener\SSTempEventListener::class];
    }
}
