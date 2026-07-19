<?php

namespace Database\Seeders;

use App\Models\Drink;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DrinkSeeder::class);

        $admin = User::create([
            'name' => 'Admin Wedding',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $client = User::create([
            'name' => 'Client Demo',
            'email' => 'client@example.com',
            'role' => 'client',
            'password' => Hash::make('password'),
        ]);

        $invitation = Invitation::create([
            'user_id' => $client->id,
            'slug' => 'naomie-ornold-demo',
            'bride_name' => 'Naomie',
            'groom_name' => 'Ornold',
            'wedding_date' => now()->addMonths(3)->toDateString(),
            'venue_name' => 'Salle Lumiere',
            'venue_address' => 'Kinshasa, RDC',
            'intro_text' => 'Nous avons la joie de vous inviter a celebrer notre union dans une ambiance elegante et chaleureuse.',
            'dress_code' => 'Noir, blanc et touches dorees.',
            'is_published' => true,
        ]);

        $this->seedDemoInvitationPagesToStorage($invitation);

        $invitation->programs()->createMany([
            ['title' => 'Mariage civil', 'starts_at' => now()->addMonths(3)->setTime(10, 0), 'location' => 'Maison communale', 'sort_order' => 1],
            ['title' => 'Benediction nuptiale', 'starts_at' => now()->addMonths(3)->setTime(14, 0), 'location' => 'Eglise principale', 'sort_order' => 2],
            ['title' => 'Soiree de reception', 'starts_at' => now()->addMonths(3)->setTime(18, 0), 'location' => 'Salle Lumiere', 'sort_order' => 3],
        ]);

        $invitation->sections()->create([
            'title' => 'Notre histoire',
            'body' => 'Une rencontre, une promesse, puis le choix de construire une vie ensemble.',
            'sort_order' => 1,
        ]);

        $cola = Drink::query()->where('name', 'Coca cola')->where('category', Drink::NO_ALCOHOL)->first();

        $invitation->guests()->create([
            'full_name' => 'Invite Demo',
            'phone' => '+243000000000',
            'email' => 'invite@example.com',
            'attendance' => 'yes',
            'people_count' => 2,
            'drink_id' => $cola?->id,
            'drink_custom' => null,
            'gift_type' => 'money',
            'message' => 'Tous nos voeux de bonheur.',
        ]);
    }

    /**
     * Enregistre des visuels d’exemple en base (chemins /storage) pour la page publique,
     * en copiant les images du projet si elles existent.
     */
    private function seedDemoInvitationPagesToStorage(Invitation $invitation): void
    {
        $disk = Storage::disk('public');

        for ($i = 1; $i <= 3; $i++) {
            $name = Invitation::defaultPublicPageFile($i);
            $source = public_path($name);
            if (! is_file($source)) {
                continue;
            }
            $ext = pathinfo($name, PATHINFO_EXTENSION) ?: 'bin';
            $path = "invitations/{$invitation->id}/pages/demo-{$i}-".Str::lower(Str::random(8)).".{$ext}";
            $disk->put($path, file_get_contents($source) ?: '');

            $attr = "page_{$i}_path";
            $invitation->update([$attr => $path]);
        }
    }
}
