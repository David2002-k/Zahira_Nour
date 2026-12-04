<?php

namespace Tests\Feature\Admin;

use App\Models\Categorie;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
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

    public function test_admin_can_upload_a_jpeg_product_photo(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(UploadedFile::fake()->image('photo.jpg'), 'Produit JPEG')
            ->assertRedirect(route('admin.produits.index'));

        $product = Produit::query()->where('nom', 'Produit JPEG')->sole();

        $this->assertNotNull($product->photo);
        Storage::disk('public')->assertExists($product->photo);
    }

    public function test_admin_can_upload_a_png_product_photo(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(UploadedFile::fake()->image('photo.png'), 'Produit PNG')
            ->assertRedirect(route('admin.produits.index'));

        $product = Produit::query()->where('nom', 'Produit PNG')->sole();

        $this->assertNotNull($product->photo);
        Storage::disk('public')->assertExists($product->photo);
    }

    public function test_admin_cannot_upload_a_pdf_as_a_product_photo(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(
            UploadedFile::fake()->createWithContent('document.pdf', '%PDF-1.4 test document'),
            'Produit PDF'
        )->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('produits', ['nom' => 'Produit PDF']);
        Storage::disk('public')->assertEmpty();
    }

    public function test_admin_cannot_upload_a_file_with_an_image_extension_and_non_image_content(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(
            UploadedFile::fake()->createWithContent('photo.jpg', 'not an image')->mimeType('text/plain'),
            'Produit MIME invalide'
        )->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('produits', ['nom' => 'Produit MIME invalide']);
        Storage::disk('public')->assertEmpty();
    }

    public function test_admin_cannot_upload_a_product_photo_larger_than_two_megabytes(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(
            UploadedFile::fake()->image('photo.jpg')->size(2049),
            'Produit trop volumineux'
        )->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('produits', ['nom' => 'Produit trop volumineux']);
        Storage::disk('public')->assertEmpty();
    }

    public function test_double_extension_product_photo_is_stored_with_a_generated_name(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(UploadedFile::fake()->image('photo.php.jpg'), 'Produit double extension')
            ->assertRedirect(route('admin.produits.index'));

        $product = Produit::query()->where('nom', 'Produit double extension')->sole();

        $this->assertStringStartsWith('produits/', $product->photo);
        $this->assertNotSame('photo.php.jpg', basename($product->photo));
        Storage::disk('public')->assertExists($product->photo);
    }

    public function test_unusual_product_photo_filename_is_not_used_as_storage_path(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(UploadedFile::fake()->image('photo @ #.jpg'), 'Produit nom inhabituel')
            ->assertRedirect(route('admin.produits.index'));

        $product = Produit::query()->where('nom', 'Produit nom inhabituel')->sole();

        $this->assertStringStartsWith('produits/', $product->photo);
        $this->assertStringNotContainsString('photo @ #.jpg', $product->photo);
        Storage::disk('public')->assertExists($product->photo);
    }

    public function test_replacing_a_product_photo_removes_the_previous_file(): void
    {
        Storage::fake('public');

        $this->uploadProductPhoto(UploadedFile::fake()->image('ancienne.jpg'), 'Produit à modifier')
            ->assertRedirect(route('admin.produits.index'));
        $product = Produit::query()->where('nom', 'Produit à modifier')->sole();
        $anciennePhoto = $product->photo;

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->put(route('admin.produits.update', $product), [
                'nom' => 'Produit à modifier',
                'categorie_id' => $product->categorie_id,
                'prix' => 1000,
                'stock' => 1,
                'photo' => UploadedFile::fake()->image('nouvelle.png'),
            ])
            ->assertRedirect(route('admin.produits.index'));

        $product->refresh();

        $this->assertNotSame($anciennePhoto, $product->photo);
        Storage::disk('public')->assertMissing($anciennePhoto);
        Storage::disk('public')->assertExists($product->photo);
    }

    public function test_deleting_a_product_removes_its_photo(): void
    {
        Storage::fake('public');
        $categorie = $this->createCategory();
        $photo = 'produits/photo-a-supprimer.jpg';
        Storage::disk('public')->put($photo, 'synthetic image');
        $product = Produit::query()->create([
            'categorie_id' => $categorie->getKey(),
            'nom' => 'Produit à supprimer',
            'slug' => 'produit-a-supprimer',
            'prix' => 1000,
            'stock' => 1,
            'photo' => $photo,
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->delete(route('admin.produits.destroy', $product))
            ->assertRedirect(route('admin.produits.index'));

        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing($photo);
    }

    private function uploadProductPhoto(UploadedFile $photo, string $name): TestResponse
    {
        $categorie = $this->createCategory();
        $admin = User::factory()->create(['role' => 'admin']);

        return $this->actingAs($admin)->post(route('admin.produits.store'), [
            'nom' => $name,
            'categorie_id' => $categorie->getKey(),
            'description' => null,
            'prix' => 1000,
            'stock' => 1,
            'photo' => $photo,
        ]);
    }

    private function createCategory(): Categorie
    {
        return Categorie::query()->create([
            'nom' => 'Accessoires',
            'slug' => 'accessoires',
        ]);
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
