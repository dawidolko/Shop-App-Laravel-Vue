<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Accounts: signing in, the length of a session, the password and the limits. */
class AccountTest extends TestCase
{
    use RefreshDatabase;

    private function forgetWhoIsSignedIn(): void
    {
        $this->app['auth']->forgetGuards();
    }

    public function test_a_wrong_password_and_an_unknown_address_get_the_same_answer(): void
    {
        $user = User::factory()->create();

        $wrong = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'wrong'])->assertUnprocessable()->json();
        $unknown = $this->postJson('/api/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])->assertUnprocessable()->json();

        $this->assertSame($wrong, $unknown);
        $this->assertArrayHasKey('email', $wrong['errors']);
    }

    public function test_sign_in_attempts_are_limited(): void
    {
        foreach (range(1, 6) as $attempt) {
            $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'x'])->assertUnprocessable();
        }
        $this->postJson('/api/login', ['email' => 'a@example.com', 'password' => 'x'])->assertTooManyRequests();
    }

    public function test_an_old_or_missing_token_answers_401_whatever_the_browser_accepts(): void
    {
        $this->withToken('1|gone')->get('/api/user')->assertUnauthorized()->assertJsonStructure(['message']);
        $this->get('/api/cart')->assertUnauthorized();
    }

    public function test_logging_out_ends_only_this_session(): void
    {
        $user = User::factory()->create();
        $other = $user->createToken('web')->plainTextToken;
        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertOk()->json('token');

        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->forgetWhoIsSignedIn();
        $this->getJson('/api/user')->assertUnauthorized();
        $this->withToken($other)->getJson('/api/user')->assertOk();
    }

    public function test_a_session_ends_after_thirty_days(): void
    {
        $fields = ['name' => 'A', 'email' => 'a@example.com', 'password' => 'secret1', 'password_confirmation' => 'secret1'];
        $token = $this->postJson('/api/register', $fields)->assertOk()->json('token');

        $this->travel(29)->days();
        $this->withToken($token)->getJson('/api/user')->assertOk();
        $this->travel(2)->days();
        $this->forgetWhoIsSignedIn();
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_a_new_password_needs_the_current_one_and_ends_the_other_sessions(): void
    {
        $user = User::factory()->create();
        $other = $user->createToken('web')->plainTextToken;
        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertOk()->json('token');
        $new = ['name' => 'New', 'password' => 'another-one', 'password_confirmation' => 'another-one'];

        $this->withToken($token)->postJson('/api/user/update', $new)->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->postJson('/api/user/update', [...$new, 'current_password' => 'wrong'])->assertUnprocessable()->assertJsonValidationErrors('current_password');
        $this->assertTrue(Hash::check('password', $user->refresh()->password));

        $this->postJson('/api/user/update', ['name' => 'Only the name', 'email' => 'taken@example.com'])->assertOk()->assertJsonPath('user.name', 'Only the name');
        $this->assertNotSame('taken@example.com', $user->refresh()->email);
        $this->assertSame(2, $user->tokens()->count());

        $this->postJson('/api/user/update', [...$new, 'current_password' => 'password'])->assertOk();
        $this->assertTrue(Hash::check('another-one', $user->refresh()->password));
        $this->getJson('/api/user')->assertOk();
        $this->forgetWhoIsSignedIn();
        $this->withToken($other)->getJson('/api/user')->assertUnauthorized();
    }

    public function test_a_password_of_spaces_is_refused_and_changes_nothing(): void
    {
        $user = User::factory()->create();
        $this->withToken($user->createToken('web')->plainTextToken)->withoutMiddleware(ThrottleRequests::class);

        foreach ([' ', '        ', [' '], ['another-one'], []] as $password) {
            foreach ([[], ['current_password' => null], ['current_password' => 'password']] as $current) {
                $this->postJson('/api/user/update', ['name' => 'New', 'password' => $password, 'password_confirmation' => $password, ...$current]);
                $this->assertTrue(Hash::check('password', $user->refresh()->password), json_encode([$password, $current]));
            }
        }

        $this->postJson('/api/user/update', ['name' => 'New', 'password' => '        ', 'password_confirmation' => '        '])
            ->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->postJson('/api/user/update', ['name' => 'Only the name', 'password' => '', 'password_confirmation' => ''])->assertOk();
    }

    public function test_a_new_account_brings_no_new_quota_to_an_address(): void
    {
        foreach (range(1, 120) as $call) {
            $this->actingAs($call % 2 ? User::factory()->create() : User::first())->getJson('/api/cart')->assertOk();
        }

        $this->actingAs(User::factory()->create())->getJson('/api/cart')->assertTooManyRequests();
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])->getJson('/api/cart')->assertOk();
    }
}
