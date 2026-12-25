<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

/**
 * The products a visitor asked for: words, department, brands, price, rating
 * and order. Everything comes from the address of a page, so every value is
 * brought into known limits here and a strange one is dropped, not answered with
 * an error. The words are cut and counted because each one adds conditions to
 * the query, and the order is taken from a list because it cannot be bound as a
 * value. "+ 0" beside the prices makes SQLite compare numbers: a bound value
 * reaches it as text.
 */
class Catalogue
{
    public const LENGTH = 100;

    public const WORDS = 6;

    public const BRANDS = 30;

    public const PAGE = 36;

    public const LARGEST_PAGE = 60;

    private const PRICE = 'ROUND(price * (1 - discount_percentage / 100.0), 2)';

    private const ORDERS = [
        'shelf' => ['id', 'asc'],
        'cheap' => [self::PRICE, 'asc'],
        'dear' => [self::PRICE, 'desc'],
        'rating' => ['rating', 'desc'],
        'discount' => ['discount_percentage', 'desc'],
        'name' => ['title', 'asc'],
    ];

    private array $filters;

    public function __construct(private readonly array $asked)
    {
        $this->filters = [
            'words' => self::words($asked['q'] ?? ''),
            'category' => self::text($asked['category'] ?? ''),
            'brands' => array_slice(array_values(array_unique(array_filter(array_map(self::text(...), (array) ($asked['brand'] ?? []))))), 0, self::BRANDS),
            'min' => self::number($asked['min'] ?? null),
            'max' => self::number($asked['max'] ?? null),
            'rating' => self::number($asked['rating'] ?? null),
        ];
    }

    /** The page of products with their number and the choices that are left for each filter. */
    public function answer(): array
    {
        $size = min(max((int) (self::number($this->asked['per_page'] ?? null) ?? self::PAGE), 1), self::LARGEST_PAGE);
        $total = $this->query()->count();
        $pages = max((int) ceil($total / $size), 1);
        $page = min(max((int) (self::number($this->asked['page'] ?? null) ?? 1), 1), $pages);
        [$column, $direction] = self::ORDERS[self::text($this->asked['sort'] ?? '')] ?? self::ORDERS['shelf'];

        return [
            'products' => $this->query()->orderByRaw("$column $direction")->orderBy('id')->forPage($page, $size)->get(),
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'categories' => $this->counted('category'),
            'brands' => $this->counted('brand'),
            'prices' => $this->range(),
        ];
    }

    /** At most six different words of at most a hundred characters. */
    public static function words(mixed $text): array
    {
        $words = preg_split('/\s+/u', mb_strtolower(self::text($text)), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_slice(array_values(array_unique($words)), 0, self::WORDS);
    }

    /** Every word has to be somewhere in the product; % and _ are letters like the others. */
    public static function matching(Builder $query, array $words): Builder
    {
        foreach ($words as $word) {
            $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $word).'%';
            $query->where(function (Builder $any) use ($like) {
                foreach (['title', 'description', 'category', 'brand'] as $column) {
                    $any->orWhereRaw("$column LIKE ? ESCAPE '!'", [$like]);
                }
            });
        }

        return $query;
    }

    private function query(string $without = ''): Builder
    {
        $filters = [...$this->filters, ...($without === 'brand' ? ['brands' => []] : []), ...($without === 'category' ? ['category' => '', 'brands' => []] : []), ...($without === 'price' ? ['min' => null, 'max' => null] : [])];

        return self::matching(Product::query(), $filters['words'])
            ->when($filters['category'], fn (Builder $query, string $category) => $query->where('category', $category))
            ->when($filters['brands'], fn (Builder $query, array $brands) => $query->whereIn('brand', $brands))
            ->when($filters['min'], fn (Builder $query, float $min) => $query->whereRaw(self::PRICE.' >= ? + 0', [$min]))
            ->when($filters['max'] !== null, fn (Builder $query) => $query->whereRaw(self::PRICE.' <= ? + 0', [$filters['max']]))
            ->when($filters['rating'], fn (Builder $query, float $rating) => $query->where('rating', '>=', $rating));
    }

    /** Name and number of products; the filter itself is left out, so the visitor sees what else can be chosen. */
    private function counted(string $column): array
    {
        return $this->query($column)->selectRaw("$column AS name, COUNT(*) AS products")->groupBy($column)
            ->orderByRaw($column === 'brand' ? 'name' : 'MIN(id)')->toBase()->get()->all();
    }

    private function range(): array
    {
        $range = $this->query('price')->selectRaw('MIN('.self::PRICE.') AS lowest, MAX('.self::PRICE.') AS highest')->toBase()->first();

        return ['lowest' => (float) $range->lowest, 'highest' => (float) $range->highest];
    }

    private static function text(mixed $value): string
    {
        return is_string($value) ? mb_substr(trim(mb_scrub($value)), 0, self::LENGTH) : '';
    }

    private static function number(mixed $value): ?float
    {
        return is_string($value) && is_numeric($value) ? min(max((float) $value, 0), 1_000_000) : null;
    }
}
