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
                'phone' => '(303) 555-0261',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@deedspanrealty.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@deedspanrealty.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0261',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Deedspan Realty',
            'company_phone' => '(303) 555-0261',
            'company_email' => 'hello@deedspanrealty.example',
            'whatsapp' => '13035550261',
            'service_area' => 'Denver, Boulder, Highlands Ranch & Front Range metros',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Buyer Representation Retainer', 'sku' => 'RE-BUY', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Seller Listing Package', 'sku' => 'RE-SELL', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Relocation Desk Onboarding', 'sku' => 'RE-RELO', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Investment Search Sprint', 'sku' => 'RE-INV', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Transaction Coordination', 'sku' => 'RE-TC', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 550, 'stock_qty' => 999],
            ['name' => 'CMA Market Brief', 'sku' => 'RE-CMA', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Listing Photo Kit Tokens', 'sku' => 'SUP-PHOTO', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Sign & Lockbox Kit', 'sku' => 'SUP-SIGN', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 18],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Amelia Croft', 'email' => 'amelia@example.com', 'phone' => '(303) 555-3401', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2200 Larimer St'],
            ['name' => 'Noah Briggs', 'email' => 'noah@bouldertech.example', 'phone' => '(303) 555-3410', 'company' => 'Boulder Tech Relo', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80301', 'address' => '1900 15th St'],
            ['name' => 'Priya Dalal', 'email' => 'ops@highlandsranchhr.org', 'phone' => '(303) 555-3499', 'company' => 'Highlands Ranch HR', 'city' => 'Highlands Ranch', 'state' => 'CO', 'zip' => '80129', 'address' => '9568 S University'],
            ['name' => 'Ethan Morse', 'email' => 'ethan.morse@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '7200 W Alameda'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@frontinvest.example', 'phone' => '(303) 555-3177', 'company' => 'Front Range Invest', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1401 17th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Buyer search — Amelia Croft', 'service_type' => 'buyer', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 0],
            ['customer' => 1, 'title' => 'Relocation desk — Boulder Tech', 'service_type' => 'relocation', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 450],
            ['customer' => 2, 'title' => 'Seller listing launch — Highlands Ranch HR', 'service_type' => 'seller', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'CMA brief — Ethan Morse', 'service_type' => 'cma', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 225, 'final_amount' => 225],
            ['customer' => 4, 'title' => 'Investment sprint — Front Range Invest', 'service_type' => 'investment', 'status' => 'invoiced', 'sq_ft' => 5, 'quoted_amount' => 750, 'final_amount' => 750],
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
                    'notes' => 'Seeded demo job for Deedspan ERP.',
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
            ['title' => 'Buyer consult — Amelia Croft'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Listing prep walk — Highlands Ranch'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'listing',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Listing Launches Without Weekend Chaos',
                'excerpt' => 'Photo day and go-live should share one checklist.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Deedspan stores prep tasks on the listing job so Denver sellers know what is left before the sign goes up.",
            ],
            [
                'title' => 'Buyer Tours That Capture Real Feedback',
                'excerpt' => 'Memory fades after the fifth house.',
                'cover' => 'https://images.unsplash.com/photo-1582407947304-fd86f028f716?auto=format&fit=crop&w=1200&q=80',
                'body' => "Showing notes attach to the client record so offer strategy uses what they actually said on site.",
            ],
            [
                'title' => 'Closing Timelines Agents Can See',
                'excerpt' => 'Wire day should not be a surprise.',
                'cover' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=1200&q=80',
                'body' => "Transaction boards track inspection, appraisal, and title milestones for Front Range deals.",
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
            ['category' => 'issues', 'title' => 'Offer rejected without clear feedback', 'body' => "1. Log seller counter notes.
2. Adjust comps on the buyer job.
3. Prep a revised offer with contingency options.
4. Confirm showing access for a second look."],
            ['category' => 'issues', 'title' => 'Listing photo delay blocking launch', 'body' => "Confirm vendor ETA, hold MLS draft, update seller WhatsApp, and reschedule open house."],
            ['category' => 'guides', 'title' => 'First week as a Deedspan seller', 'body' => "1. Complete pricing consult.
2. Schedule repairs and photos.
3. Approve marketing copy.
4. Confirm launch day and showing rules."],
            ['category' => 'guides', 'title' => 'From first tour to under contract', 'body' => "Buyer consult.
Tour board.
Offer draft.
Negotiation.
TC kickoff.
Closing checklist."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create deal/listing jobs.
3. Schedule tours and listing prep.
4. Track signage and photo kits.
5. Invoice coordination fees.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: deals, inventory, invoices, scheduling.
Staff: showing and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Showing slots double-booked', 'body' => "Check open appointment blocks on the listing. Close completed tours. Reopen only free lockbox windows."],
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
