<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(740) 555-0136',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fieldemberpatch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(740) 555-0136',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'fields@fieldemberpatch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(740) 555-0136',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldember Patch',
            'company_phone' => '(740) 555-0136',
            'company_email' => 'hello@fieldemberpatch.example',
            'whatsapp' => '17405550136',
            'service_area' => 'Circleville, Columbus south suburbs & central Ohio field trips',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Jack-o\'-Lantern Large', 'sku' => 'PMP-JOL-L', 'category' => 'product', 'unit_cost' => 1.2, 'unit_price' => 8.0, 'stock_qty' => 800],
            ['name' => 'Pie Pumpkin Each', 'sku' => 'PMP-PIE', 'category' => 'product', 'unit_cost' => 0.6, 'unit_price' => 4.0, 'stock_qty' => 600],
            ['name' => 'Mini Pumpkin 3-Pack', 'sku' => 'PMP-MINI-3', 'category' => 'product', 'unit_cost' => 0.9, 'unit_price' => 6.0, 'stock_qty' => 400],
            ['name' => 'Hayride Ticket', 'sku' => 'HAY-TKT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 6.0, 'stock_qty' => 999],
            ['name' => 'Maze Entry', 'sku' => 'MAZE-TKT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 10.0, 'stock_qty' => 999],
            ['name' => 'School Bundle (per student)', 'sku' => 'SCH-BND', 'category' => 'service', 'unit_cost' => 2.0, 'unit_price' => 9.0, 'stock_qty' => 999],
            ['name' => 'Pie Crate (12)', 'sku' => 'PMP-CRATE-12', 'category' => 'product', 'unit_cost' => 8.0, 'unit_price' => 36.0, 'stock_qty' => 80],
            ['name' => 'Wagon Day Lease', 'sku' => 'EQ-WAGON', 'category' => 'equipment', 'unit_cost' => 25.0, 'unit_price' => 0, 'stock_qty' => 4],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Chen', 'email' => 'ava@example.com', 'phone' => '(740) 555-3301', 'company' => null, 'city' => 'Circleville', 'state' => 'OH', 'zip' => '43113', 'address' => '120 Main St'],
            ['name' => 'Noah Blake', 'email' => 'noah@southendpta.org', 'phone' => '(740) 555-3310', 'company' => 'South End PTA', 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '4000 Broadway'],
            ['name' => 'Sofia Patel', 'email' => 'ops@columbusmarkets.com', 'phone' => '(740) 555-3399', 'company' => 'Columbus Markets', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '59 Spruce St'],
            ['name' => 'Liam Ortiz', 'email' => 'liam.ortiz@example.com', 'phone' => '(740) 555-3188', 'company' => null, 'city' => 'Ashville', 'state' => 'OH', 'zip' => '43103', 'address' => '80 Long St'],
            ['name' => 'Mia Kim', 'email' => 'mia@oakridgefarm.org', 'phone' => '(740) 555-3177', 'company' => 'Oakridge Farm Club', 'city' => 'Lancaster', 'state' => 'OH', 'zip' => '43130', 'address' => '150 Broad St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Weekend PYO — Chen family', 'service_type' => 'pyo', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 48],
            ['customer' => 1, 'title' => 'School trip — South End PTA', 'service_type' => 'school', 'status' => 'in_progress', 'sq_ft' => 85, 'quoted_amount' => 920],
            ['customer' => 2, 'title' => 'Hayride block — Saturday PM', 'service_type' => 'hayride', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 240],
            ['customer' => 3, 'title' => 'Pie crates — Columbus Markets', 'service_type' => 'pie_crate', 'status' => 'completed', 'sq_ft' => 24, 'quoted_amount' => 860, 'final_amount' => 840],
            ['customer' => 4, 'title' => 'Maze weekend capacity', 'service_type' => 'maze', 'status' => 'invoiced', 'sq_ft' => 200, 'quoted_amount' => 2000, 'final_amount' => 1980],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Fieldember ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'School arrival — South End PTA'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'school',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Hayride block — Saturday'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'hayride',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Which Pumpkin for Carving vs Pie',
                'excerpt' => 'Thick walls for lanterns, denser flesh for baking.',
                'cover' => 'https://images.unsplash.com/photo-1506919258185-6078bba55d2a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fieldember labels rows so families grab jack-o'-lanterns for carving and pie pumpkins for the oven.",
            ],
            [
                'title' => 'School Group Timing That Actually Works',
                'excerpt' => 'Arrive windows beat free-for-all lunch rushes.',
                'cover' => 'https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book weekday groups with wagon slots and pumpkin bundles so teachers keep headcounts.",
            ],
            [
                'title' => 'Keeping Hayrides on Schedule',
                'excerpt' => 'Ticket blocks and boarding lanes matter more than extra wagons.',
                'cover' => 'https://images.unsplash.com/photo-1567306301408-9b74779a11af?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fieldember attaches hayride tickets to visit records so peak Saturdays stay calm.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'PYO large pumpkins sold out by 2pm', 'body' => "1. Restage from holding rows.
2. Update size-band signs.
3. Offer pie/mini alternatives.
4. Adjust ERP counts."],
            ['category' => 'issues', 'title' => 'School bus arrives early', 'body' => "Open staging lane, start wagon early if staffed, note arrival on the group job."],
            ['category' => 'guides', 'title' => 'Family prep for patch day', 'body' => "1. Wear mud-ready shoes.
2. Bring a wagon if you have one.
3. Measure porch space.
4. Arrive with booking code."],
            ['category' => 'guides', 'title' => 'From row pick to checkout', 'body' => "Pick.
Weigh/count.
Add tickets.
Pay.
Load."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/groups.
2. Create a visit job.
3. Schedule hayrides and school slots.
4. Track pumpkins and tickets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: field and checkout records."],
            ['category' => 'troubleshoot', 'title' => 'Ticket stock zero but wristbands remain', 'body' => "Reconcile scanned tickets vs physical bands. Adjust after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
