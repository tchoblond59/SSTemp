<?php

namespace Tchoblond59\SSTemp;

use LaraHome\Contracts\Data\PluginDefinition;
use LaraHome\Contracts\Data\WidgetDefinition;
use LaraHome\Contracts\Plugins\ProvidesSettings;
use LaraHome\Contracts\Messages\MessageDescription;
use LaraHome\Contracts\Messages\MessageFrame;
use LaraHome\Contracts\Messages\MessageMatch;
use LaraHome\Contracts\Plugins\ProvidesMessageDescriptions;
use LaraHome\Contracts\Plugins\ProvidesMessageHandlers;
use LaraHome\Contracts\Widgets\ProvidesWidgets;

final class SSTempPlugin implements ProvidesMessageDescriptions, ProvidesWidgets, ProvidesSettings, ProvidesMessageHandlers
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

    public function describeMessage(MessageFrame $frame): ?MessageDescription
    {
        if ($frame->command !== 1) {
            return null;
        }

        if (!is_numeric($frame->value) || !is_finite((float) $frame->value)) {
            return null;
        }
        $title = match ($frame->type) {
            0 => "Température de {$frame->value} °C",
            1 => "Humidité de {$frame->value} %",
            default => null,
        };

        return $title === null ? null : new MessageDescription(
            $title,
            $frame->deviceType === self::TYPE ? MessageMatch::AssociatedSensor : MessageMatch::Generic,
            'thermometer',
        );
    }
}
