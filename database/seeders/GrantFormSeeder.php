<?php

namespace Database\Seeders;

use App\Models\GrantForm;
use App\Models\User;
use Illuminate\Database\Seeder;

class GrantFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(): void
    {
         $user = User::factory()->create();

    GrantForm::factory()->count(50)->create([
        'user_id' => $user->id,
    ]);
    }
}
