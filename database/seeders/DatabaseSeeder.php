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
                'phone' => '(512) 555-0411',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenveil.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@lumenveil.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0411',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenveil Salon',
            'company_phone' => '(512) 555-0411',
            'company_email' => 'hello@lumenveil.example',
            'whatsapp' => '15125550411',
            'service_area' => 'Austin, South Congress, Zilker & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cut & Style Ticket', 'sku' => 'LV-CUT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Color Service Ticket', 'sku' => 'LV-COLOR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Balayage Ticket', 'sku' => 'LV-BAL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Blowout Ticket', 'sku' => 'LV-BLOW', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Color Tube Credit', 'sku' => 'SUP-COL', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 180],
            ['name' => 'Shampoo Retail Bottle', 'sku' => 'RTL-SHMP', 'category' => 'retail', 'unit_cost' => 9, 'unit_price' => 28, 'stock_qty' => 64],
            ['name' => 'Conditioner Retail Bottle', 'sku' => 'RTL-COND', 'category' => 'retail', 'unit_cost' => 10, 'unit_price' => 32, 'stock_qty' => 58],
            ['name' => 'Styling Chair Day Kit', 'sku' => 'EQ-CHAIR', 'category' => 'equipment', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Morales', 'email' => 'ava@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1200 S Congress Ave'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@southsideevents.example', 'phone' => '(512) 555-3310', 'company' => 'Southside Events', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4400 S 1st St'],
            ['name' => 'Nia Patel', 'email' => 'ops@zilkerlofts.example', 'phone' => '(512) 555-3399', 'company' => 'Zilker Lofts', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 Barton Springs'],
            ['name' => 'Cam Reyes', 'email' => 'cam.reyes@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '200 W 2nd St'],
            ['name' => 'Elena Brooks', 'email' => 'elena@oakpine.example', 'phone' => '(512) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78756', 'address' => '5501 Burnet Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Balayage + cut — Morales', 'service_type' => 'balayage', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 245],
            ['customer' => 1, 'title' => 'Bridal trial — Southside Events', 'service_type' => 'bridal', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 2, 'title' => 'Color refresh — Zilker Lofts', 'service_type' => 'color', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 165],
            ['customer' => 3, 'title' => 'Cut & blowout — Reyes', 'service_type' => 'cut', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 110, 'final_amount' => 105],
            ['customer' => 4, 'title' => 'Scalp + color — Brooks', 'service_type' => 'scalp', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 210, 'final_amount' => 210],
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
                    'notes' => 'Seeded demo job for Lumenveil ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Balayage — Morales'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bridal trial — Southside'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Formula Notes Beat Guesswork at Touch-Up',
                'excerpt' => 'Your last color should not live only in a stylist\'s memory.',
                'cover' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenveil stores recipes on the ticket so grow-out and toner decisions start from what actually worked.",
            ],
            [
                'title' => 'Austin Heat and Color Longevity',
                'excerpt' => 'UV and pool days fade tone faster than you think.',
                'cover' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We plan aftercare and gloss timing around how you actually spend summer weekends.",
            ],
            [
                'title' => 'Bridal Trials That Match Day-Of Reality',
                'excerpt' => 'Photos under salon lights are not venue lights.',
                'cover' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trials include movement checks and product notes so the style survives ceremony and dancing.",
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
            ['category' => 'issues', 'title' => 'Color looks brassier after two weeks', 'body' => "Check shampoo pH and swimming. Book a gloss. Confirm formula notes before a full redo."],
            ['category' => 'issues', 'title' => 'Appointment ran long last visit', 'body' => "Ask front desk to pace processing time on the ticket. Prefer morning slots for complex color."],
            ['category' => 'guides', 'title' => 'Prep for a color appointment', 'body' => "1. Arrive with dry hair unless told otherwise.
2. Bring inspiration photos.
3. Note allergies.
4. Plan for processing time."],
            ['category' => 'guides', 'title' => 'From consult to checkout', 'body' => "Consult.
Formula.
Service.
Retail recs.
Next booking.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a service ticket.
3. Schedule chairs.
4. Track color and retail stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: chair notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Color tube stock shows zero mid-week', 'body' => "Reconcile open tickets holding product. Restock high-use shades. Adjust stock_qty after count."],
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
