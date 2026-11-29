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
                'phone' => '(864) 555-0129',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@loomwright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(864) 555-0129',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'mill@loomwright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(864) 555-0129',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Loomwright Textiles',
            'company_phone' => '(864) 555-0129',
            'company_email' => 'hello@loomwright.example',
            'whatsapp' => '18645550129',
            'service_area' => 'Greenville, Spartanburg, Anderson, Clemson & Upstate SC',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cotton Yarn Cone', 'sku' => 'TEX-CTN-Y', 'category' => 'yarn', 'unit_cost' => 6.5, 'unit_price' => 0, 'stock_qty' => 800],
            ['name' => 'Poly Blend Yarn', 'sku' => 'TEX-PLY-Y', 'category' => 'yarn', 'unit_cost' => 5.2, 'unit_price' => 0, 'stock_qty' => 600],
            ['name' => 'Reactive Dye Kit', 'sku' => 'TEX-DYE-R', 'category' => 'dye', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 50],
            ['name' => 'Softener Drum', 'sku' => 'TEX-SOFT', 'category' => 'finish', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Roll Core Pack', 'sku' => 'TEX-CORE', 'category' => 'packaging', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Ticket Printer Ribbon', 'sku' => 'TEX-TIX', 'category' => 'packaging', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Knit Machine Hour', 'sku' => 'SVC-KNIT-HR', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Dye Lot Day', 'sku' => 'SVC-DYE-DAY', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 380, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Claire Bennett', 'email' => 'claire@upstateapparel.example', 'phone' => '(864) 555-6601', 'company' => 'Upstate Apparel Co', 'city' => 'Greenville', 'state' => 'SC', 'zip' => '29601', 'address' => '100 N Main St'],
            ['name' => 'Jamal Reed', 'email' => 'jamal@spartanworkwear.example', 'phone' => '(864) 555-6610', 'company' => 'Spartan Workwear', 'city' => 'Spartanburg', 'state' => 'SC', 'zip' => '29306', 'address' => '200 E Main St'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@andersonsoftgoods.example', 'phone' => '(864) 555-6699', 'company' => 'Anderson Soft Goods', 'city' => 'Anderson', 'state' => 'SC', 'zip' => '29621', 'address' => '115 N Main St'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks@example.com', 'phone' => '(864) 555-6688', 'company' => null, 'city' => 'Clemson', 'state' => 'SC', 'zip' => '29631', 'address' => '400 College Ave'],
            ['name' => 'Nora Patel', 'email' => 'nora@piedmontbrands.example', 'phone' => '(864) 555-6677', 'company' => 'Piedmont Brands', 'city' => 'Greenville', 'state' => 'SC', 'zip' => '29605', 'address' => '500 Mills Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Jersey knit — Upstate Apparel', 'service_type' => 'knit', 'status' => 'scheduled', 'sq_ft' => 4200, 'quoted_amount' => 16800],
            ['customer' => 1, 'title' => 'Twill weave — Spartan', 'service_type' => 'woven', 'status' => 'in_progress', 'sq_ft' => 2800, 'quoted_amount' => 14200],
            ['customer' => 2, 'title' => 'Shade dye — Anderson', 'service_type' => 'dye', 'status' => 'quoted', 'sq_ft' => 900, 'quoted_amount' => 5400],
            ['customer' => 3, 'title' => 'Soft finish — Clemson sample', 'service_type' => 'finish', 'status' => 'completed', 'sq_ft' => 200, 'quoted_amount' => 1800, 'final_amount' => 1750],
            ['customer' => 4, 'title' => 'Cut tickets — Piedmont', 'service_type' => 'cut', 'status' => 'invoiced', 'sq_ft' => 3500, 'quoted_amount' => 3200, 'final_amount' => 3200],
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
                    'notes' => 'Seeded demo job for Loomwright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Lab dip — Upstate Apparel'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sample',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Knit start — Spartan Workwear'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'production',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Lab Dips Before Bulk Dye',
                'excerpt' => 'Shade approval is cheaper than a rejected dye house day.',
                'cover' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Loomwright holds volume until shade numbers are signed.",
            ],
            [
                'title' => 'Yarn Lots Travel With the Bolt',
                'excerpt' => 'Genealogy matters when a line fails wash tests.',
                'cover' => 'https://images.unsplash.com/photo-1590736969955-71cc94901144?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach fiber and dye lots to every mill job.",
            ],
            [
                'title' => 'Finish Recipes Are Cut-Room Assets',
                'excerpt' => 'Soft hand should not be a mystery at sewing.',
                'cover' => 'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Recipes stay with the roll for cut-and-sew handoff.",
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
            ['category' => 'issues', 'title' => 'Shade drift between sample and bulk', 'body' => "1. Quarantine the lot.
2. Compare dye recipes.
3. Recheck yarn lots.
4. Re-dip or remake with buyer."],
            ['category' => 'issues', 'title' => 'Bolt length short on cut tickets', 'body' => "Recount rolls, update tickets, notify sewing floor, adjust inventory."],
            ['category' => 'guides', 'title' => 'Brand prep for mill quote', 'body' => "1. Share construction targets.
2. Provide shade references.
3. Note finish hand.
4. State sample yards needed."],
            ['category' => 'guides', 'title' => 'From yarn to bolt', 'body' => "Quote.
Yarn.
Knit/weave.
Dye.
Finish.
Ticket.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add brands.
2. Create a mill job.
3. Schedule lab dip or production.
4. Track yarn and dye.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: mill notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Yarn inventory shows zero cotton', 'body' => "Receive inbound cones, return unused from completed jobs, recount."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
