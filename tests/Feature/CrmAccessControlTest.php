<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function user($email)
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function testCronEndpointsRequireValidToken()
    {
        $this->get('/sentinel/add-cron-data/daily')->assertStatus(403);
        $this->get('/sentinel/add-cron-data/daily?token=wrong')->assertStatus(403);
        $this->get('/sentinel/send-mail')->assertStatus(403);

        $this->get('/sentinel/add-cron-data/daily?token=testing-cron-token')
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);
    }

    public function testGuestCannotReachCrmOrCronAreas()
    {
        $this->get('/clients')->assertStatus(302);
        $this->get('/users')->assertStatus(302);
        $this->get('/performance')->assertStatus(302);
        $this->get('/sentinel')->assertStatus(302);
        $this->post('/files/file_upload')->assertStatus(302);
    }

    public function testAdminCanAccessManagementAreas()
    {
        $admin = $this->user('alex@example.com');

        foreach (['/home', '/clients', '/users', '/users/category', '/clients/category', '/performance', '/reference', '/sentinel', '/sentinel/client-sentinel', '/roles', '/blocker', '/activity', '/logs', '/routes', '/phpinfo', '/themes'] as $uri) {
            $response = $this->actingAs($admin)->get($uri);
            $this->assertSame(200, $response->getStatusCode(), "Unexpected status for {$uri}");
        }
    }

    public function testStaffCannotAccessAdminOnlyAreas()
    {
        $staff = $this->user('jordan@example.com');

        $this->actingAs($staff)->get('/users')->assertStatus(200);
        $this->actingAs($staff)->get('/clients')->assertStatus(200);

        foreach (['/roles', '/blocker', '/logs', '/routes', '/phpinfo', '/performance', '/reference'] as $uri) {
            $this->actingAs($staff)->get($uri)->assertStatus(403);
        }
    }

    public function testStaffCannotCreateOrPromoteAdmin()
    {
        $staff = $this->user('jordan@example.com');

        $response = $this->actingAs($staff)->post('/users', [
            'name'                  => 'newadmin',
            'email'                 => 'newadmin@example.com',
            'password'              => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role'                  => 1,
        ]);

        $response->assertStatus(403);
        $this->assertNull(User::where('email', 'newadmin@example.com')->first());

        $admin = $this->user('alex@example.com');
        $this->actingAs($staff)->put('/users/'.$admin->id, [
            'name'  => $admin->name,
            'email' => $admin->email,
            'role'  => 3,
        ])->assertStatus(403);
    }

    public function testCarerHasLimitedAccess()
    {
        $carer = $this->user('sam@example.com');
        $admin = $this->user('alex@example.com');

        $this->actingAs($carer)->get('/home')->assertStatus(200);
        $this->actingAs($carer)->get('/clients')->assertStatus(200);
        $this->actingAs($carer)->get('/performance/create')->assertStatus(200);

        foreach (['/users', '/users/category', '/performance', '/reference', '/roles', '/blocker', '/activity', '/logs'] as $uri) {
            $this->actingAs($carer)->get($uri)->assertStatus(403);
        }

        $this->actingAs($carer)->get('/profile/'.$admin->name.'/edit')->assertStatus(403);
        $this->actingAs($carer)->put('/profile/'.$admin->id.'/updateUserPassword', [
            'password'              => 'HackedPass123!',
            'password_confirmation' => 'HackedPass123!',
        ])->assertStatus(403);
        $this->actingAs($carer)->delete('/clients/delete/1')->assertStatus(403);
    }

    public function testCarerCannotSubmitReviewForAnotherUser()
    {
        $carer = $this->user('sam@example.com');
        $admin = $this->user('alex@example.com');

        $this->actingAs($carer)->post('/performance/store', [
            'user_id' => $admin->id,
            'position' => 'Admin',
        ])->assertStatus(403);

        $this->actingAs($carer)->post('/performance/store', [
            'user_id' => $carer->id,
            'position' => 'Carer',
            'date_of_review' => '2026-01-01',
        ])->assertStatus(302);

        $this->assertDatabaseHas('performance_records', [
            'user_id' => $carer->id,
            'position' => 'Carer',
            'revised_by' => $carer->id,
        ]);
    }

    public function testRegistrationCreatesUnverifiedUserWhenActivationEnabled()
    {
        $response = $this->post('/register', [
            'name'                  => 'newuser',
            'first_name'            => 'New',
            'last_name'             => 'User',
            'email'                 => 'new.user@example.com',
            'password'              => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $response->assertStatus(302);

        $user = User::where('email', 'new.user@example.com')->firstOrFail();
        $this->assertFalse((bool) $user->activated);
        $this->assertTrue($user->hasRole('unverified'));
        $this->assertFalse($user->hasRole('admin'));
        $this->assertFalse($user->hasPermission('user.management'));
    }

    public function testUserControlledNamesAreEscapedOnAdminPages()
    {
        $admin = $this->user('alex@example.com');
        $victim = User::create([
            'name' => 'xss-test',
            'first_name' => '<script>alert(1)</script>',
            'last_name' => 'Tester',
            'email' => 'xss@example.com',
            'password' => bcrypt('Password123!'),
            'token' => str_random(64),
            'activated' => true,
        ]);
        $victim->attachRole(\jeremykenedy\LaravelRoles\Models\Role::where('slug', 'user')->first());

        $response = $this->actingAs($admin)->get('/users/'.$victim->id);
        $response->assertStatus(200);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }

    public function testUploadsRejectUnsafeTables()
    {
        $admin = $this->user('alex@example.com');

        $response = $this->actingAs($admin)->post('/files/file_upload', [
            'table_name' => 'users',
        ]);

        $this->assertContains($response->getStatusCode(), [302, 422]);
        $this->assertSame(3, User::count());
    }

    public function testUsersCanCreateClients()
    {
        $admin = $this->user('alex@example.com');

        $this->actingAs($admin)->post('/clients/create', [
            'FirstName' => 'Unit',
            'LastName' => 'Client',
            'Status' => 'Active',
        ])->assertStatus(302);

        $this->assertDatabaseHas('form_data', ['FirstName' => 'Unit', 'LastName' => 'Client']);
    }
}
