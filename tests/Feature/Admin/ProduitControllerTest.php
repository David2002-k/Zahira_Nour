<?php

namespace Tests\Feature\Admin;

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class ProduitControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_product_catalog_shows_four_products_and_pagination_links(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createProducts();

        $response = $this->actingAs($admin)->get(route('admin.produits.index'));

        $response
            ->assertOk()
            ->assertViewHas('produits', fn (LengthAwarePaginator $produits): bool => $produits->perPage() === 4
                && $produits->count() === 4
                && $produits->total() === 6)
            ->assertSee('Produit 6')
            ->assertSee('Produit 3')
            ->assertDontSee('Produit 2')
            ->assertSeeText('Affichage de 1 à 4 sur 6 résultats')
            ->assertDontSee('Showing')
            ->assertSee('page=2');
    }

    public function test_second_admin_product_page_shows_the_remaining_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createProducts();

        $response = $this->actingAs($admin)->get(route('admin.produits.index', ['page' => 2]));

        $response
            ->assertOk()
            ->assertViewHas('produits', fn (LengthAwarePaginator $produits): bool => $produits->currentPage() === 2
                && $produits->count() === 2
                && $produits->total() === 6)
            ->assertSee('Produit 2')
            ->assertSee('Produit 1')
            ->assertDontSee('Produit 3');
    }

    private function createProducts(): void
    {
        $categorie = Categorie::query()->create([
            'nom' => 'Accessoires',
            'slug' => 'accessoires',
        ]);

        foreach (range(1, 6) as $numero) {
            $dateCreation = now()->addSeconds($numero);

            $produit = new Produit([
                'categorie_id' => $categorie->getKey(),
                'nom' => "Produit {$numero}",
                'slug' => "produit-{$numero}",
                'prix' => 1000,
                'stock' => 10,
                'statut' => 'disponible',
            ]);
            $produit->created_at = $dateCreation;
            $produit->updated_at = $dateCreation;
            $produit->save();
        }
    }
}
