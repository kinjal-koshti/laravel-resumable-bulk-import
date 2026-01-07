<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Services\Csv\UserCsvImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserCsvImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_is_updated_by_email()
    {
        User::create([
            'name' => 'Old Name',
            'email' => 'test@test.com',
            'profile_image_ref' => 'old.jpg'
        ]);

        $csvPath = storage_path('app/test_users.csv');

        file_put_contents($csvPath,
            "name,email,profile_image_ref
            New Name,test@test.com,new.jpg"
        );

        $service = new UserCsvImportService();
        $service->import($csvPath);

        $this->assertDatabaseHas('users', [
            'email' => 'test@test.com',
            'name' => 'New Name',
            'profile_image_ref' => 'new.jpg'
        ]);
    }
}
