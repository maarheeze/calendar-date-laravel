# maarheeze/calendar-date-laravel

Laravel integration for [maarheeze/calendar-date](https://github.com/maarheeze/calendar-date).

## Installation

```bash
composer require maarheeze/calendar-date-laravel
```

## Usage

### Eloquent cast

```php
use Maarheeze\CalendarDate\Laravel\Model\Casts\CalendarDateCast;

class Article extends Model
{
    protected $casts = [
        'publication_date' => CalendarDateCast::class,
    ];
}
```

The cast handles `null` and `string` values from the database, and stores as `Y-m-d`.

### Eloquent period cast

A `CalendarPeriod` is stored in two date columns, named as cast arguments:

```php
use Maarheeze\CalendarDate\Laravel\Model\Casts\CalendarPeriodCast;

class Contract extends Model
{
    protected $casts = [
        'period' => CalendarPeriodCast::class . ':period_starts_on,period_ends_on',
    ];
}
```

Both columns `null` reads as `null`; both filled reads as a `CalendarPeriod`. Only one filled is refused. Writing `null`
clears both columns; writing a `CalendarPeriod` stores both dates as `Y-m-d`.

### Blade

Since `CalendarDate` implements `__toString()`, it renders directly in Blade:

```blade
{{ $article->publication_date }} // results in 2000-01-01
{{ $article->publication_date->format('d-m-Y') }} // results in 01-01-2000
```

## License

MIT
