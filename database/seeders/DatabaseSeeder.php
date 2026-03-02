<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Neighborhood;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create neighborhoods
        $neighborhoods = [
            ['name' => 'Downtown', 'slug' => 'downtown', 'description' => 'City center area'],
            ['name' => 'Riverside', 'slug' => 'riverside', 'description' => 'Near the river'],
            ['name' => 'Hillside', 'slug' => 'hillside', 'description' => 'Upper part of town'],
            ['name' => 'Lakefront', 'slug' => 'lakefront', 'description' => 'By the lake'],
        ];

        foreach ($neighborhoods as $neighborhood) {
            Neighborhood::firstOrCreate(['slug' => $neighborhood['slug']], $neighborhood);
        }

        // Create test users
        $user1 = User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'john@example.com'],
            ['name' => 'John Smith', 'password' => bcrypt('password')]
        );

        $user3 = User::firstOrCreate(
            ['email' => 'jane@example.com'],
            ['name' => 'Jane Doe', 'password' => bcrypt('password')]
        );

        // Create sample posts
        $neighborhoods = Neighborhood::all();
        $users = [$user1, $user2, $user3];

        $samplePosts = [
            [
                'title' => 'Looking for a babysitter',
                'content' => "Hi neighbors! I'm looking for a reliable and trustworthy babysitter for my 2 kids. Preferably someone experienced with young children. Please let me know if you have any recommendations!",
                'type' => 'request',
                'category' => 'Babysitter',
            ],
            [
                'title' => 'Community Cleanup Day - This Saturday!',
                'content' => "Let's make our neighborhood beautiful! We're organizing a community cleanup day this Saturday at 10 AM. We'll meet at the park and clean up our streets and green spaces. Bring gloves and a positive attitude!",
                'type' => 'announcement',
                'category' => 'Event',
            ],
            [
                'title' => 'Free piano lessons',
                'content' => "I'm offering free piano lessons to beginners in the neighborhood. I have a music degree and love teaching! Contact me if interested. Can teach kids and adults.",
                'type' => 'offer',
                'category' => 'Skills',
            ],
            [
                'title' => "Mike's Plumbing Services",
                'content' => "Local plumber with 15 years of experience. Specializing in residential repairs and installations. Fast, reliable, and affordable. Call for a free quote!",
                'type' => 'directory',
                'category' => 'Plumbing',
            ],
            [
                'title' => 'Lost Cat - Orange tabby',
                'content' => "Missing since last Tuesday evening from Riverside area. Answers to the name 'Whiskers'. Please call if you've seen him. Any information appreciated!",
                'type' => 'request',
                'category' => 'Lost Pet',
            ],
            [
                'title' => 'Community Farmers Market',
                'content' => "Fresh produce and local goods every Sunday from 9 AM to 2 PM at the community center. Support local farmers!",
                'type' => 'announcement',
                'category' => 'Event',
            ],
        ];

        foreach ($samplePosts as $key => $post) {
            Post::firstOrCreate(
                ['title' => $post['title']],
                [
                    'user_id' => $users[$key % count($users)]->id,
                    'neighborhood_id' => $neighborhoods[$key % count($neighborhoods)]->id,
                    'content' => $post['content'],
                    'type' => $post['type'],
                    'category' => $post['category'],
                ]
            );
        }
    }
}
