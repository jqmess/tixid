<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Category;
use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run()
    {
        // Buat kategori jika belum ada
        $categories = [
            ['name' => 'Music Concert', 'description' => 'Konser musik live'],
            ['name' => 'Sports', 'description' => 'Event olahraga'],
            ['name' => 'Workshop', 'description' => 'Seminar dan pelatihan'],
            ['name' => 'Art Exhibition', 'description' => 'Pameran seni'],
            ['name' => 'Technology', 'description' => 'Event teknologi'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        $categories = Category::all();

        // Data events dummy
        $events = [
            [
                'title' => 'Konser Jazz Night 2024',
                'description' => 'Nikmati malam dengan alunan jazz terbaik dari musisi ternama',
                'date' => Carbon::now()->addDays(10),
                'time' => '19:00',
                'venue' => 'Gelora Bung Karno Stadium',
                'price' => 150000,
                'available_tickets' => 500,
                'status' => 'published'
            ],
            [
                'title' => 'Tech Conference Indonesia',
                'description' => 'Konferensi teknologi terbesar se-Indonesia dengan pembicara internasional',
                'date' => Carbon::now()->addDays(15),
                'time' => '09:00',
                'venue' => 'Jakarta Convention Center',
                'price' => 300000,
                'available_tickets' => 1000,
                'status' => 'published'
            ],
            [
                'title' => 'Marathon Jakarta 2024',
                'description' => 'Lari marathon tahunan melalui sudut-sudut menarik kota Jakarta',
                'date' => Carbon::now()->addDays(5),
                'time' => '06:00',
                'venue' => 'Monas - Jakarta',
                'price' => 250000,
                'available_tickets' => 2000,
                'status' => 'published'
            ],
            [
                'title' => 'Workshop Digital Marketing',
                'description' => 'Pelatihan intensif tentang strategi pemasaran digital untuk UMKM',
                'date' => Carbon::now()->addDays(8),
                'time' => '13:00',
                'venue' => 'Co-working Space Sudirman',
                'price' => 200000,
                'available_tickets' => 50,
                'status' => 'published'
            ],
            [
                'title' => 'Pameran Seni Kontemporer',
                'description' => 'Karya seni kontemporer dari seniman muda berbakat Indonesia',
                'date' => Carbon::now()->addDays(3),
                'time' => '10:00',
                'venue' => 'National Gallery',
                'price' => 75000,
                'available_tickets' => 300,
                'status' => 'published'
            ],
            [
                'title' => 'Food Festival 2024',
                'description' => 'Festival kuliner dengan makanan terenak dari seluruh Indonesia',
                'date' => Carbon::now()->addDays(12),
                'time' => '11:00',
                'venue' => 'Lapangan Banteng',
                'price' => 50000,
                'available_tickets' => 1500,
                'status' => 'published'
            ],
            [
                'title' => 'Startup Pitch Competition',
                'description' => 'Kompetisi pitch startup dengan hadiah total 1 Miliar Rupiah',
                'date' => Carbon::now()->addDays(20),
                'time' => '14:00',
                'venue' => 'Indonesia Startup House',
                'price' => 0,
                'available_tickets' => 200,
                'status' => 'published'
            ],
            [
                'title' => 'Konser Rock Legends',
                'description' => 'Reuni band rock legendaris Indonesia dalam satu panggung',
                'date' => Carbon::now()->addDays(25),
                'time' => '20:00',
                'venue' => 'Istora Senayan',
                'price' => 350000,
                'available_tickets' => 0, // Sold out
                'status' => 'published'
            ],
            [
                'title' => 'Seminar Kesehatan Mental',
                'description' => 'Diskusi tentang pentingnya kesehatan mental di era modern',
                'date' => Carbon::now()->addDays(7),
                'time' => '09:30',
                'venue' => 'Auditorium Universitas Indonesia',
                'price' => 0,
                'available_tickets' => 150,
                'status' => 'draft'
            ],
            [
                'title' => 'Festival Budaya Nusantara',
                'description' => 'Merayakan keragaman budaya Indonesia melalui seni dan tradisi',
                'date' => Carbon::now()->addDays(30),
                'time' => '16:00',
                'venue' => 'Taman Mini Indonesia Indah',
                'price' => 100000,
                'available_tickets' => 3000,
                'status' => 'published'
            ],
            [
                'title' => 'Workshop Photography',
                'description' => 'Belajar teknik fotografi dari fotografer profesional',
                'date' => Carbon::now()->addDays(18),
                'time' => '13:00',
                'venue' => 'Studio Kemang',
                'price' => 450000,
                'available_tickets' => 20,
                'status' => 'published'
            ],
            [
                'title' => 'Charity Concert for Education',
                'description' => 'Konser amal untuk mendukung pendidikan anak kurang mampu',
                'date' => Carbon::now()->addDays(22),
                'time' => '19:30',
                'venue' => 'Plenary Hall JCC',
                'price' => 200000,
                'available_tickets' => 800,
                'status' => 'published'
            ]
        ];

        // Create events
        foreach ($events as $eventData) {
            $event = Event::create(array_merge($eventData, [
                'category_id' => $categories->random()->id,
                'created_at' => Carbon::now()->subDays(rand(1, 30)),
                'updated_at' => Carbon::now()->subDays(rand(0, 29)),
            ]));

            // Create some bookings for some events
            if (in_array($event->title, ['Konser Rock Legends', 'Tech Conference Indonesia', 'Marathon Jakarta 2024'])) {
                $this->createBookings($event);
            }
        }

        $this->command->info('Successfully created 12 sample events with categories!');
    }

    private function createBookings(Event $event)
    {
        $users = User::factory(5)->create();

        foreach ($users as $user) {
            Booking::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'quantity' => rand(1, 4),
                'total_price' => $event->price * rand(1, 4),
                'status' => 'confirmed',
                'booking_date' => Carbon::now()->subDays(rand(1, 10)),
                'created_at' => Carbon::now()->subDays(rand(1, 10)),
                'updated_at' => Carbon::now()->subDays(rand(0, 9)),
            ]);
        }
    }
}