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
                'phone' => '(612) 555-5677',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pulsetimeroomtools.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-5677',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@pulsetimeroomtools.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-5677',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'PulseTimeRoom',
            'company_phone' => '(612) 555-5677',
            'company_email' => 'hello@pulsetimeroomtools.example',
            'whatsapp' => '16125555677',
            'service_area' => 'Minneapolis & remote teams worldwide',
            'tax_rate' => '7.70',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Time Tracking Tool Run', 'sku' => 'PUL-RUN', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 29, 'stock_qty' => 999],
            ['name' => 'Batch Pack (10)', 'sku' => 'PUL-BATCH', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 99, 'stock_qty' => 999],
            ['name' => 'Preset Setup', 'sku' => 'PUL-PRE', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 49, 'stock_qty' => 999],
            ['name' => 'Priority Export', 'sku' => 'PUL-EXP', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 19, 'stock_qty' => 999],
            ['name' => 'Analytics Review', 'sku' => 'PUL-AN', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 79, 'stock_qty' => 999],
            ['name' => 'Support Hour', 'sku' => 'PUL-SUP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 59, 'stock_qty' => 999],
            ['name' => 'Brand Kit Add-on', 'sku' => 'PUL-BRAND', 'category' => 'supplies', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'White-label Desk', 'sku' => 'PUL-WL', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 199, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Alex Rivera', 'email' => 'alex@example.com', 'phone' => '(612) 555-5677', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '10 Nicollet Mall'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@northdesk.example', 'phone' => '(612) 555-5677', 'company' => 'North Desk', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '20 Nicollet Mall'],
            ['name' => 'Sam Ortiz', 'email' => 'ops@pixellane.example', 'phone' => '(612) 555-5677', 'company' => 'Pixel Lane', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '30 Nicollet Mall'],
            ['name' => 'Riley Chen', 'email' => 'riley.chen@example.com', 'phone' => '(612) 555-5677', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '40 Nicollet Mall'],
            ['name' => 'Casey Morgan', 'email' => 'casey@harborops.example', 'phone' => '(612) 555-5677', 'company' => 'Harbor Ops', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '50 Nicollet Mall'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Time Tracking Tool — Rivera', 'service_type' => 'workspace', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 29],
            ['customer' => 1, 'title' => 'Batch — North Desk', 'service_type' => 'batch', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 99],
            ['customer' => 2, 'title' => 'Presets — Pixel Lane', 'service_type' => 'presets', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 49],
            ['customer' => 3, 'title' => 'Export — Chen', 'service_type' => 'export', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 19, 'final_amount' => 19],
            ['customer' => 4, 'title' => 'Analytics — Harbor Ops', 'service_type' => 'analytics', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 79, 'final_amount' => 79],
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
                    'notes' => 'Seeded demo job for PulseTimeRoom ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.70/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.70/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.70/100), 2) : 0,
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
            ['title' => 'Time Tracking Tool onboarding'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'workspace',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Batch review'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'batch',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How we designed the Time Tracking Tool visual screen',
                'excerpt' => 'Bare forms hide state.',
                'cover' => 'https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1200&q=80',
                'body' => "PulseTimeRoom shows progress, presets, and export in one stage.",
            ],
            [
                'title' => 'Admin overview metrics that matter for Time Tracking Tool',
                'excerpt' => 'Vanity charts waste time.',
                'cover' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track runs, failures, and conversion to paid packs.",
            ],
            [
                'title' => 'Install notes for Time Tracking Tool demos',
                'excerpt' => 'Demos die on missing seeds.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Migrate --seed gives you jobs, invoices, and a working admin.",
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
            ['category' => 'issues', 'title' => 'Time Tracking Tool job stuck in preview', 'body' => "Refresh the workspace, clear browser cache for large files, then re-run with a smaller sample."],
            ['category' => 'issues', 'title' => 'Export link expired', 'body' => "Open Export Center, regenerate the signed link, and confirm retention settings in admin."],
            ['category' => 'guides', 'title' => 'First-run checklist for Time Tracking Tool', 'body' => "1. Open /workspace.\n2. Follow the step rail.\n3. Save a preset.\n4. Export once.\n5. Review admin overview KPIs."],
            ['category' => 'guides', 'title' => 'From input to invoice close', 'body' => "Workspace run.\nBatch queue.\nPreset library.\nExport center.\nAnalytics.\nInvoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Review overview widgets.\n2. Open customers.\n3. Inspect seeded tool jobs.\n4. Check invoices.\n5. Update Settings.\n6. Try AI Studio."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: job status and customer updates."],
            ['category' => 'troubleshoot', 'title' => 'Storage permission errors', 'body' => "Ensure storage/ and bootstrap/cache are writable, then php artisan storage:link."],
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
