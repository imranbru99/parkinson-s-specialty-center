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
                'phone' => '(612) 555-0971',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stepverapd.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0971',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@stepverapd.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0971',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stepvera Parkinson\'s Specialty Center',
            'company_phone' => '(612) 555-0971',
            'company_email' => 'hello@stepverapd.example',
            'whatsapp' => '16125550971',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Twin Cities metro',
            'tax_rate' => '7.525',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Movement-Disorder Consult', 'sku' => 'SV-MDC', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Gait Lab Assessment', 'sku' => 'SV-GLA', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'DBS Programming Follow-up', 'sku' => 'SV-DBS', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 550, 'stock_qty' => 999],
            ['name' => 'Medication Titration Clinic', 'sku' => 'SV-MED', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'PT / Speech Coord', 'sku' => 'SV-THR', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Caregiver Education Visit', 'sku' => 'SV-CGV', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Gait Marker Kit', 'sku' => 'SV-GMK', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 90],
            ['name' => 'DBS Programmer Wipe Pack', 'sku' => 'SV-WIP', 'category' => 'supplies', 'unit_cost' => 9, 'unit_price' => 0, 'stock_qty' => 110],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Norberg', 'email' => 'helen@example.com', 'phone' => '(612) 555-7801', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55455', 'address' => '909 Fulton St SE'],
            ['name' => 'Omar Patel', 'email' => 'omar@stpaulneuro.example', 'phone' => '(651) 555-7810', 'company' => 'St. Paul Neuro Partners', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '225 Smith Ave N'],
            ['name' => 'Grace Lindstrom', 'email' => 'ops@bloomingtongait.org', 'phone' => '(952) 555-7899', 'company' => 'Bloomington Gait Network', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '8100 34th Ave S'],
            ['name' => 'Theo Bergman', 'email' => 'theo.bergman@example.com', 'phone' => '(763) 555-4188', 'company' => null, 'city' => 'Plymouth', 'state' => 'MN', 'zip' => '55441', 'address' => '3005 Harbor Ln N'],
            ['name' => 'Nina Voss', 'email' => 'nina@twinmovement.example', 'phone' => '(612) 555-4177', 'company' => 'Twin Movement Group', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Hennepin Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Gait lab — Norberg', 'service_type' => 'gait', 'status' => 'scheduled', 'sq_ft' => 90, 'quoted_amount' => 680],
            ['customer' => 1, 'title' => 'Movement consult — St. Paul Neuro', 'service_type' => 'consult', 'status' => 'in_progress', 'sq_ft' => 60, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'DBS follow-up — Bloomington Gait', 'service_type' => 'dbs', 'status' => 'quoted', 'sq_ft' => 75, 'quoted_amount' => 550],
            ['customer' => 3, 'title' => 'Titration clinic — Bergman', 'service_type' => 'meds', 'status' => 'completed', 'sq_ft' => 45, 'quoted_amount' => 280, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'Caregiver education — Twin Movement', 'service_type' => 'caregiver', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Stepvera ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.525/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.525/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.525/100), 2) : 0,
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
            ['title' => 'Gait lab — Norberg'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'gait',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'DBS check — Bloomington Gait'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'dbs',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Gait Return Clocks Prevent Lost Scores',
                'excerpt' => 'Missing markers delay titration.',
                'cover' => 'https://images.unsplash.com/photo-1551077577-c6c6c9f84cac?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stepvera stores FOG notes on the assessment job.",
            ],
            [
                'title' => 'DBS Clinics Without Scattered PDFs',
                'excerpt' => 'Programming needs one file.',
                'cover' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish next-check windows beside the invoice.",
            ],
            [
                'title' => 'Therapy Hand-offs Families Can Follow',
                'excerpt' => 'PT and SLP need shared goals.',
                'cover' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Therapy jobs attach LS VT targets next to claims.",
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
            ['category' => 'issues', 'title' => 'Gait marker kit stock shows zero', 'body' => "1. Pause same-day labs.
2. Confirm open assessments still holding kits.
3. Restock after count.
4. Adjust inventory."],
            ['category' => 'issues', 'title' => 'DBS programmer wipe pack low', 'body' => "Check open programming visits. Restock after count. Note on supply board."],
            ['category' => 'guides', 'title' => 'First movement consult checklist', 'body' => "1. Bring medication list and timing diary.
2. Note fall history.
3. Wear comfortable walking shoes.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From referral to therapy plan', 'body' => "Referral.
Consult.
Gait/DBS.
Titration.
Therapy.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create Parkinson's cases.
3. Schedule gait/DBS.
4. Track kits and wipes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Gait lab double-booked', 'body' => "Check appointment board for overlapping rooms. Move non-urgent assessments."],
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
    }
}
