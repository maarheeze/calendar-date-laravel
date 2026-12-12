<?php

declare(strict_types=1);

namespace Maarheeze\CalendarDate\Laravel\Model\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Maarheeze\CalendarDate\CalendarDate;
use Maarheeze\CalendarDate\CalendarPeriod;
use UnexpectedValueException;

use function is_string;

/**
 * @implements CastsAttributes<CalendarPeriod, mixed>
 */
readonly class CalendarPeriodCast implements CastsAttributes
{
    public function __construct(
        private string $startsOnColumn,
        private string $endsOnColumn,
    ) {
    }

    /**
     * @param array<string, mixed> $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?CalendarPeriod
    {
        $startsOn = $attributes[$this->startsOnColumn] ?? null;
        $endsOn = $attributes[$this->endsOnColumn] ?? null;

        if ($startsOn === null && $endsOn === null) {
            return null;
        }

        if (is_string($startsOn) && is_string($endsOn)) {
            return new CalendarPeriod(
                CalendarDate::createFromFormat(CalendarDate::DEFAULT_STRING_FORMAT, $startsOn),
                CalendarDate::createFromFormat(CalendarDate::DEFAULT_STRING_FORMAT, $endsOn),
            );
        }

        throw new UnexpectedValueException('Unable to cast values to CalendarPeriod');
    }

    /**
     * @param array<string, mixed> $attributes
     *
     * @return array<string, string|null>
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): array
    {
        if ($value === null) {
            return [
                $this->startsOnColumn => null,
                $this->endsOnColumn => null,
            ];
        }

        if ($value instanceof CalendarPeriod) {
            return [
                $this->startsOnColumn => $value->startsOn->format(CalendarDate::DEFAULT_STRING_FORMAT),
                $this->endsOnColumn => $value->endsOn->format(CalendarDate::DEFAULT_STRING_FORMAT),
            ];
        }

        throw new UnexpectedValueException('Unable to cast value from CalendarPeriod');
    }
}
