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
                'phone' => '(503) 555-0415',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inkstitch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0415',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@inkstitch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0415',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Inkstitch Studio',
            'company_phone' => '(503) 555-0415',
            'company_email' => 'hello@inkstitch.example',
            'whatsapp' => '15035550415',
            'service_area' => 'Portland, SE Hawthorne, Sellwood & metro eastside',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Design Consult', 'sku' => 'IS-CONS', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 50, 'stock_qty' => 999],
            ['name' => 'Fine-Line Hour', 'sku' => 'IS-FL', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Blackwork Session Hour', 'sku' => 'IS-BW', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 200, 'stock_qty' => 999],
            ['name' => 'Touch-Up Visit', 'sku' => 'IS-TU', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 80, 'stock_qty' => 999],
            ['name' => 'Needle Cartridge Pack', 'sku' => 'SUP-NDL', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'Aftercare Balm Retail', 'sku' => 'RTL-BALM', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 60],
            ['name' => 'Ink Set Credit', 'sku' => 'SUP-INK', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Machine Maintenance Kit', 'sku' => 'EQ-MACH', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 8],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Lee', 'email' => 'jordan@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1100 SE Hawthorne Blvd'],
            ['name' => 'Ava Morales', 'email' => 'ava@eastsidearts.example', 'phone' => '(503) 555-3310', 'company' => 'Eastside Arts', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '3000 SE Division St'],
            ['name' => 'Cam Reyes', 'email' => 'ops@sellwoodcollective.example', 'phone' => '(503) 555-3399', 'company' => 'Sellwood Collective', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE 13th Ave'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW Couch St'],
            ['name' => 'Maya Chen', 'email' => 'maya@pnwfilms.example', 'phone' => '(503) 555-3177', 'company' => 'PNW Films', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97205', 'address' => '800 SW 10th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Fine-line botanical — Lee', 'service_type' => 'fineline', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 540],
            ['customer' => 1, 'title' => 'Blackwork sleeve stage 1 — Eastside Arts', 'service_type' => 'blackwork', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 1000],
            ['customer' => 2, 'title' => 'Cover-up plan — Sellwood', 'service_type' => 'coverup', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 80],
            ['customer' => 3, 'title' => 'Color piece — Kim', 'service_type' => 'color', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 720, 'final_amount' => 700],
            ['customer' => 4, 'title' => 'Touch-up — PNW Films', 'service_type' => 'touchup', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 80, 'final_amount' => 80],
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
                    'notes' => 'Seeded demo job for Inkstitch ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Consult — Lee botanical'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(12, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Session — Eastside blackwork'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'session',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Consult Before Deposit: Why We Insist',
                'excerpt' => 'Permanence deserves a conversation.',
                'cover' => 'https://images.unsplash.com/photo-1562962230-16e4623e36ed?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inkstitch locks dates after design clarity — not impulse pressure.",
            ],
            [
                'title' => 'Fine-Line Longevity in Real Life',
                'excerpt' => 'Sun, friction, and aftercare matter.',
                'cover' => 'https://images.unsplash.com/photo-1590245611991-59c0dd2fdedf?auto=format&fit=crop&w=1200&q=80',
                'body' => "We design for healed contrast, not only day-one sharpness.",
            ],
            [
                'title' => 'Cover-Ups Need Honesty First',
                'excerpt' => 'Density and color set the ceiling.',
                'cover' => 'https://images.unsplash.com/photo-1611501275019-9b5cda352bdd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We assess what can be covered before promising a redesign.",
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
            ['category' => 'issues', 'title' => 'Tattoo looks dull after healing', 'body' => "Wait full heal window. Moisturize as directed. Book touch-up if lines need reinforcement."],
            ['category' => 'issues', 'title' => 'Unsure about cover-up feasibility', 'body' => "Book a cover-up planning consult with clear photos of the existing piece."],
            ['category' => 'guides', 'title' => 'Prep for tattoo day', 'body' => "1. Eat and hydrate.
2. Wear accessible clothing.
3. Avoid alcohol.
4. Confirm design approval."],
            ['category' => 'guides', 'title' => 'From consult to healed photos', 'body' => "Consult.
Deposit.
Session.
Aftercare.
Heal check.
Touch-up if needed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a session project.
3. Schedule consults and tattoo days.
4. Track needles and ink.
5. Invoice and record deposits/payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sessions, inventory, invoices, scheduling.
Staff: room notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Needle packs show zero mid-week', 'body' => "Reconcile used packs from sessions. Reorder sterile stock. Adjust stock_qty."],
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
