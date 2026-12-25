<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Support\Catalogue;
use Database\Seeders\ProductsTableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The list page: filters, order, pages and the limits of what an address may ask for. */
class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductsTableSeeder::class);
    }

    private function ids(string $asked): array
    {
        return array_column($this->getJson("/api/catalogue?$asked")->assertOk()->json('products'), 'id');
    }

    public function test_filters_work_alone_and_together(): void
    {
        $this->assertCount(30, $this->ids(''));
        $this->assertSame([6, 7, 8, 9, 10], $this->ids('category=laptops'));
        $this->assertSame([1, 2, 6], $this->ids('brand[]=Apple'));
        $this->assertSame([1, 2, 5], $this->ids('category=smartphones&brand[]=Apple&brand[]=Huawei'));
        $this->assertSame([22], $this->ids('q=macaroni%20bake'));
        $this->assertSame([10], $this->ids('min=1000&max=1100&q=gaming'));
        foreach ($this->getJson('/api/catalogue?rating=4.8&max=50')->json('products') as $product) {
            $this->assertGreaterThanOrEqual(4.8, $product['rating']);
            $this->assertLessThanOrEqual(50, $product['final_price']);
        }
    }

    public function test_every_order_from_the_list_works_and_an_unknown_one_is_the_order_of_the_shelves(): void
    {
        $prices = array_column($this->getJson('/api/catalogue?sort=cheap')->json('products'), 'final_price');
        $sorted = $prices;
        sort($sorted);
        $this->assertSame($sorted, $prices);
        $this->assertSame(24, $this->ids('sort=rating')[0]);
        $this->assertSame(2, $this->ids('sort=discount')[0]);
        $this->assertSame(28, $this->ids('sort=name')[0]);
        $this->assertSame(range(1, 30), $this->ids('sort=id;drop table products'));
        $this->assertSame(range(1, 30), $this->ids('sort[]=cheap'));
    }

    public function test_the_choices_of_a_filter_ignore_the_filter_itself(): void
    {
        $answer = $this->getJson('/api/catalogue?category=laptops&brand[]=Apple')->assertOk()->json();

        $this->assertSame(1, $answer['total']);
        $this->assertCount(6, $answer['categories']);
        $this->assertSame(['name' => 'smartphones', 'products' => 5], $answer['categories'][0]);
        $this->assertCount(5, $answer['brands']);
        $this->assertSame(1556.26, $answer['prices']['highest']);
    }

    public function test_pages_have_a_largest_size_and_an_end(): void
    {
        $this->assertSame([11, 12, 13, 14, 15, 16, 17, 18, 19, 20], $this->ids('per_page=10&page=2'));
        $this->getJson('/api/catalogue?per_page=10&page=99999999999999')->assertJsonPath('page', 3)->assertJsonPath('pages', 3);
        $this->getJson('/api/catalogue?per_page=-5&page=-1')->assertOk()->assertJsonCount(1, 'products');

        $one = Product::first()->replicate();
        foreach (range(1, 40) as $copy) {
            $one->replicate()->save();
        }
        $this->getJson('/api/catalogue?per_page=100000')->assertJsonCount(Catalogue::LARGEST_PAGE, 'products');
        foreach (['', '/category/smartphones', '/brand/Apple', '/search?query=phone', '?ids='.implode(',', range(1, 70))] as $list) {
            $this->assertLessThanOrEqual(Catalogue::LARGEST_PAGE, count($this->getJson("/api/products$list")->assertOk()->json()));
        }
    }

    public function test_a_search_stays_small_whatever_is_typed(): void
    {
        $this->assertSame(['one', 'two', 'three', 'four', 'five', 'six'], Catalogue::words('one two ONE three four five six seven'));
        $this->assertSame([str_repeat('a', 100)], Catalogue::words(str_repeat('a', 5000)));
        $this->assertSame([], Catalogue::words(['an', 'array']));

        foreach (['/api/catalogue?q=', '/api/products/search?query='] as $address) {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->getJson($address.urlencode(implode(' ', range(1, 2000))))->assertOk();
            $this->assertNotEmpty(DB::getQueryLog());
            foreach (DB::getQueryLog() as $query) {
                $this->assertLessThanOrEqual(4 * Catalogue::WORDS + 1, count($query['bindings']));
            }
        }
    }

    public function test_signs_of_the_like_pattern_are_ordinary_letters(): void
    {
        $this->assertSame([16], $this->ids('q=%25'));
        $this->assertSame([], $this->ids('q=!'));
        $this->assertSame([12], $this->ids('q=royal_mirage'));
        $this->assertSame([], $this->ids('q=royal%25mirage'));
        $this->getJson('/api/products/search?query=%25')->assertOk()->assertJsonCount(1);
    }

    public function test_strange_values_are_dropped_and_not_an_error(): void
    {
        $this->assertCount(30, $this->ids('min=abc&max[]=5&rating=&category[]=laptops&brand=&page[]=1&per_page=x'));
        $this->assertSame([], $this->ids('category=nothing'));
        $this->getJson('/api/catalogue?q=%FF%FE')->assertOk();
        $this->getJson('/api/products?ids=a,,-1')->assertOk()->assertJsonCount(0);
        $this->getJson('/api/products?ids=3,1')->assertOk()->assertJsonCount(2)->assertJsonPath('0.id', 1);
    }

    public function test_related_products_come_from_the_same_department(): void
    {
        $related = $this->getJson('/api/products/8/related')->assertOk()->assertJsonCount(4)->json();

        $this->assertSame(['laptops'], array_values(array_unique(array_column($related, 'category'))));
        $this->assertSame(7, $related[0]['id']);
        $this->assertNotContains(8, array_column($related, 'id'));
        $this->getJson('/api/products/999/related')->assertNotFound();
    }
}
