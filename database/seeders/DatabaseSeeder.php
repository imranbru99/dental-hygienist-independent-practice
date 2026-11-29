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
                'phone' => '(612) 555-0179',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightgroovehygiene.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0179',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@brightgroovehygiene.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0179',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightgroove Hygiene Studio',
            'company_phone' => '(612) 555-0179',
            'company_email' => 'hello@brightgroovehygiene.example',
            'whatsapp' => '16125550179',
            'service_area' => 'Minneapolis, St. Paul, Bloomington, Edina & Twin Cities Metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Preventive Cleaning Visit', 'sku' => 'DH-PRO', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Periodontal Maintenance', 'sku' => 'DH-PER', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 155, 'stock_qty' => 999],
            ['name' => 'Fluoride Application', 'sku' => 'DH-FL', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Sealant Per Tooth', 'sku' => 'DH-SEAL', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Whitening Tray Fit', 'sku' => 'DH-WHT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Interdental Aid Kit', 'sku' => 'SUP-AID', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 100],
            ['name' => 'Home-Care Coaching Session', 'sku' => 'DH-COACH', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Referral Packet', 'sku' => 'SUP-REF', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(612) 555-3301', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '100 S 1st St'],
            ['name' => 'Liam Hart', 'email' => 'liam@northloop.co', 'phone' => '(612) 555-3310', 'company' => 'North Loop Co', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55405', 'address' => '500 W Lyn-Lake'],
            ['name' => 'Nora Ellis', 'email' => 'ops@stpaulwellness.org', 'phone' => '(651) 555-3399', 'company' => 'St Paul Wellness', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '200 W 7th'],
            ['name' => 'Owen Park', 'email' => 'owen.park@example.com', 'phone' => '(952) 555-3188', 'company' => null, 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '50th & France'],
            ['name' => 'Chloe Ng', 'email' => 'chloe@bloomingtonhr.com', 'phone' => '(952) 555-3177', 'company' => 'Bloomington HR', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '8000 American Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Perio maintenance — Ava Brooks', 'service_type' => 'perio', 'status' => 'scheduled', 'sq_ft' => 60, 'quoted_amount' => 155],
            ['customer' => 1, 'title' => 'Prophy + coaching — North Loop', 'service_type' => 'prophy', 'status' => 'in_progress', 'sq_ft' => 50, 'quoted_amount' => 125],
            ['customer' => 2, 'title' => 'Sealants — teen visit', 'service_type' => 'fluoride', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 144],
            ['customer' => 3, 'title' => 'Whitening trays — Owen Park', 'service_type' => 'whitening', 'status' => 'completed', 'sq_ft' => 45, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Referral packet — restorative', 'service_type' => 'referral', 'status' => 'invoiced', 'sq_ft' => 20, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Brightgroove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Hygiene — Ava Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'perio',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Coaching — Liam Hart'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'coach',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Perio Maintenance Needs Real Time',
                'excerpt' => 'Rushing pocket sites undoes months of home care.',
                'cover' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightgroove books lengths that match periodontal needs, not a restorative template.",
            ],
            [
                'title' => 'Home-Care Coaching That Fits Real Life',
                'excerpt' => 'Three steps beat a twelve-product shelf.',
                'cover' => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We write short plans patients can keep between recalls.",
            ],
            [
                'title' => 'Independent Hygiene and Collaborative Care',
                'excerpt' => 'Referrals should carry context, not just a name.',
                'cover' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1200&q=80',
                'body' => "Warm handoffs include hygiene notes for restorative partners.",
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
            ['category' => 'issues', 'title' => 'Patient overdue for perio recall', 'body' => "1. Send recall outreach.
2. Offer earlier slots.
3. Review home-care plan.
4. Log the contact on the visit."],
            ['category' => 'issues', 'title' => 'Sensitivity after whitening tray fit', 'body' => "Adjust wear schedule, review desensitizing options, and note the plan on the record."],
            ['category' => 'guides', 'title' => 'Prep for your first Brightgroove visit', 'body' => "1. Bring med list.
2. Note bleeding sites.
3. Share prior perio history.
4. Arrive with questions."],
            ['category' => 'guides', 'title' => 'From first visit to steady recall', 'body' => "Intake.
Chart.
Clean or maintain.
Coach.
Recall set.
Referral if needed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a visit job.
3. Schedule recalls.
4. Track aid kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: front-desk and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Recall due count looks wrong', 'body' => "Close completed visits, set next recall dates, and refresh dashboard widgets."],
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
