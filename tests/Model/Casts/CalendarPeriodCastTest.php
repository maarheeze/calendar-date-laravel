<?php

declare(strict_types=1);

namespace Model\Casts;

use Illuminate\Database\Eloquent\Model;
use Maarheeze\CalendarDate\CalendarDate;
use Maarheeze\CalendarDate\CalendarPeriod;
use Maarheeze\CalendarDate\Laravel\Model\Casts\CalendarPeriodCast;
use PHPUnit\Framework\TestCase;
use UnexpectedValueException;

class CalendarPeriodCastTest extends TestCase
{
    public function testGetReturnsNullWhenBothColumnsAreNull(): void
    {
        $model = $this->createModel(['period_starts_on' => null, 'period_ends_on' => null]);

        $this->assertNull($model->getAttribute('period'));
    }

    public function testGetReturnsCalendarPeriodWhenBothColumnsAreFilled(): void
    {
        $model = $this->createModel(['period_starts_on' => '2000-01-01', 'period_ends_on' => '2000-01-31']);

        $result = $model->getAttribute('period');

        $this->assertInstanceOf(CalendarPeriod::class, $result);
        $this->assertEquals('2000-01-01', $result->startsOn->format('Y-m-d'));
        $this->assertEquals('2000-01-31', $result->endsOn->format('Y-m-d'));
    }

    public function testGetThrowsWhenOnlyStartsOnIsFilled(): void
    {
        $model = $this->createModel(['period_starts_on' => '2000-01-01', 'period_ends_on' => null]);

        $this->expectException(UnexpectedValueException::class);

        $model->getAttribute('period');
    }

    public function testGetThrowsWhenOnlyEndsOnIsFilled(): void
    {
        $model = $this->createModel(['period_starts_on' => null, 'period_ends_on' => '2000-01-31']);

        $this->expectException(UnexpectedValueException::class);

        $model->getAttribute('period');
    }

    public function testSetWritesNullToBothColumns(): void
    {
        $model = $this->createModel(['period_starts_on' => '2000-01-01', 'period_ends_on' => '2000-01-31']);

        $model->setAttribute('period', null);

        $this->assertNull($model->getAttributes()['period_starts_on']);
        $this->assertNull($model->getAttributes()['period_ends_on']);
    }

    public function testSetWritesBothDates(): void
    {
        $model = $this->createModel([]);

        $model->setAttribute('period', new CalendarPeriod(
            CalendarDate::createFromFormat('Y-m-d', '2000-01-01'),
            CalendarDate::createFromFormat('Y-m-d', '2000-01-31'),
        ));

        $this->assertEquals('2000-01-01', $model->getAttributes()['period_starts_on']);
        $this->assertEquals('2000-01-31', $model->getAttributes()['period_ends_on']);
    }

    public function testSetThrowsForUnexpectedType(): void
    {
        $model = $this->createModel([]);

        $this->expectException(UnexpectedValueException::class);

        $model->setAttribute('period', 12345);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function createModel(array $attributes): Model
    {
        $model = new class extends Model {
            /**
             * @return array<string, string>
             */
            protected function casts(): array
            {
                return [
                    'period' => CalendarPeriodCast::class . ':period_starts_on,period_ends_on',
                ];
            }
        };

        return $model->setRawAttributes($attributes);
    }
}
