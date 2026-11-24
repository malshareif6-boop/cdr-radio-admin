<?php


namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = config('admin.name');
        $email = config('admin.email');
        $password = config('admin.password');

        if (empty($name) || empty($email) || empty($password)) {
            throw new RuntimeException(
                'Admin credentials must be configured in the environment.'
            );
        }

        $admin = User::firstOrNew(['email' => $email]);

        $admin->name = $name;
        $admin->password = $password;
        $admin->is_admin = true;

        $admin->save();
    }
}
