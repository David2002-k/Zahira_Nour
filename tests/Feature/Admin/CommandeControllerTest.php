<?php

namespace Tests\Feature\Admin;

use App\Models\Client;
use App\Models\Commande;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_command_list_displays_customer_full_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $commande = $this->createCommande();

        $response = $this->actingAs($admin)->get(route('admin.commandes.index'));

        $response
            ->assertOk()
            ->assertSee($commande->numero_commande)
            ->assertSee('Aminata Diallo')
            ->assertDontSee('Client inconnu');
    }

    public function test_admin_command_details_display_customer_full_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $commande = $this->createCommande();

        $response = $this->actingAs($admin)->get(route('admin.commandes.show', $commande));

        $response
            ->assertOk()
            ->assertSee('Aminata Diallo')
            ->assertDontSee('Client inconnu')
            ->assertSee('Aucune position fournie.')
            ->assertDontSee('Ouvrir dans Google Maps');
    }

    public function test_admin_command_details_link_to_the_delivery_location_when_available(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $commande = $this->createCommande('12.3456789', '-1.2345678');

        $response = $this->actingAs($admin)->get(route('admin.commandes.show', $commande));

        $response
            ->assertOk()
            ->assertSee('Ouvrir dans Google Maps')
            ->assertSee(
                'href="https://www.google.com/maps/search/?api=1&amp;query=12.3456789%2C-1.2345678"',
                false,
            );
    }

    private function createCommande(?string $latitude = null, ?string $longitude = null): Commande
    {
        $user = User::factory()->create([
            'prenom' => 'Aminata',
            'nom' => 'Diallo',
        ]);
        $client = Client::query()->create(['user_id' => $user->getKey()]);

        return $client->commandes()->create([
            'numero_commande' => 'CMD-CLIENT-001',
            'montant_total' => '2500.00',
            'adresse_livraison' => '1 rue du Test',
            'telephone_livraison' => '0102030405',
            'latitude_livraison' => $latitude,
            'longitude_livraison' => $longitude,
        ]);
    }
}
