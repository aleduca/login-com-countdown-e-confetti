<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // User::factory(10)->create();

    User::factory()->create([
      'name' => 'Alexandre Cardoso',
      'email' => 'xandecar@hotmail.com',
      'password' => password_hash('123', PASSWORD_DEFAULT)
    ]);
  }
}
