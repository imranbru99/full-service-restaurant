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
                'phone' => '(312) 555-0284',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@marlowandfinch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0284',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'host@marlowandfinch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0284',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marlow & Finch',
            'company_phone' => '(312) 555-0284',
            'company_email' => 'hello@marlowandfinch.example',
            'whatsapp' => '13125550284',
            'service_area' => 'Chicago Loop, West Loop, River North & downtown private dining',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Tasting Menu (pp)', 'sku' => 'MF-TASTE', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Wine Pairing (pp)', 'sku' => 'MF-WINE', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Private Room Deposit', 'sku' => 'MF-PRIV-D', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 500, 'stock_qty' => 999],
            ['name' => 'Brunch Prix Fixe', 'sku' => 'MF-BRUNCH', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'House Bread Basket', 'sku' => 'KIT-BREAD', 'category' => 'inventory', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 80],
            ['name' => 'Reserve Cabernet Magnum', 'sku' => 'CELL-CAB-M', 'category' => 'inventory', 'unit_cost' => 48, 'unit_price' => 145, 'stock_qty' => 12],
            ['name' => 'Private AV Package', 'sku' => 'MF-AV', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 200, 'stock_qty' => 999],
            ['name' => 'Corporate Buyout Hour', 'sku' => 'MF-BUY-HR', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 950, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Claire Donovan', 'email' => 'claire@looplegal.example', 'phone' => '(312) 555-4401', 'company' => 'Loop Legal Partners', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60601', 'address' => '200 N LaSalle'],
            ['name' => 'Marcus Chen', 'email' => 'marcus.chen@example.com', 'phone' => '(312) 555-4410', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '900 W Madison'],
            ['name' => 'Amelia Brooks', 'email' => 'amelia@rivernorth.example', 'phone' => '(312) 555-4499', 'company' => 'River North Agency', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '350 W Hubbard'],
            ['name' => 'Diego Alvarez', 'email' => 'diego.alvarez@example.com', 'phone' => '(312) 555-4188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '401 N Michigan'],
            ['name' => 'Helen Park', 'email' => 'helen@westloop.example', 'phone' => '(312) 555-4177', 'company' => 'West Loop Collective', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '1000 W Fulton'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Private dinner — Loop Legal', 'service_type' => 'private', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Tasting for two — Chen', 'service_type' => 'tasting', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Wine pairing night — Agency', 'service_type' => 'wine', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'Brunch booking — Alvarez', 'service_type' => 'brunch', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Corporate buyout — Collective', 'service_type' => 'buyout', 'status' => 'invoiced', 'sq_ft' => 80, 'quoted_amount' => 14500, 'final_amount' => 14500],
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
                    'notes' => 'Seeded demo job for Marlow ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Private room walkthrough — Donovan'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Tasting seating — Chen'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(19, 0),
                'ends_at' => now()->addDays(2)->setTime(21, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Hold Private Rooms Without Ghost Deposits',
                'excerpt' => 'A hold is not a booking until the deposit clears.',
                'cover' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Marlow publishes deposit rules and floor-plan notes so event planners are not guessing.",
            ],
            [
                'title' => 'Allergen Callouts That Reach the Pass',
                'excerpt' => 'Guest notes belong on the ticket, not a whispered aside.',
                'cover' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every tasting booking stores allergy flags the kitchen can trust.",
            ],
            [
                'title' => 'Brunch Capacity Is a Kitchen Decision',
                'excerpt' => 'Pastry drops fail when covers are fiction.',
                'cover' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sunday windows are capped against real prep — not wishful marketing.",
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
            ['category' => 'issues', 'title' => 'Guest allergy not on ticket', 'body' => "1. Check the booking record.
2. Update allergen flags.
3. Reprint or notify the pass.
4. Note the correction on the cover."],
            ['category' => 'issues', 'title' => 'Private deposit overdue', 'body' => "Pause the hold, send the invoice reminder, and release the room if policy windows expire."],
            ['category' => 'guides', 'title' => 'New reservation first-touch checklist', 'body' => "1. Confirm party size.
2. Capture allergens.
3. Offer tasting vs a la carte.
4. Set arrival window.
5. Save WhatsApp for day-of changes."],
            ['category' => 'guides', 'title' => 'From inquiry to private dining contract', 'body' => "Tour the room.
Confirm headcount.
Issue deposit invoice.
Lock menu.
Staff the floor."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/clients.
2. Create a booking or event job.
3. Schedule appointments.
4. Track cellar and kitchen stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: floor and reservation updates."],
            ['category' => 'troubleshoot', 'title' => 'Wine SKU shows zero but cellar has bottles', 'body' => "Adjust inventory after receiving. Link pairings to open cellar SKUs. Recount weekly."],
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
