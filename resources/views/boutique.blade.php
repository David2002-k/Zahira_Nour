@extends('layouts.public')

@section('title', 'Zahira Nour | Boutique')
@section('meta-description', 'Découvrez les produits disponibles dans la boutique Zahira Nour.')

@section('content')
    <main class="container py-5">
        <section id="catalogue" aria-labelledby="catalogue-title">
            <div class="public-page-intro d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <p class="public-page-eyebrow mb-2">Le plaisir d’offrir</p>
                    <h1 id="catalogue-title" class="display-5 fw-semibold mb-2">Notre boutique</h1>
                    <p class="lead text-secondary mb-0">Découvrez notre sélection et trouvez le cadeau idéal.</p>
                </div>
                <p class="public-page-count mb-0">
                    {{ $produits->total() }} {{ $produits->total() === 1 ? 'produit disponible' : 'produits disponibles' }}
                </p>
            </div>

            <aside class="public-order-notice d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4" aria-labelledby="public-order-notice-title">
                <div>
                    <p class="public-page-eyebrow mb-2">Commander en ligne</p>
                    <h2 id="public-order-notice-title" class="h5 mb-2">Ce catalogue public permet de consulter les produits, pas de passer commande.</h2>
                    <p class="text-secondary mb-0">
                        Créez un compte pour commander ou connectez-vous si vous en avez déjà un.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a class="public-order-register btn btn-dark" href="{{ route('register') }}">Créer un compte</a>
                        <a class="public-order-login btn btn-outline-dark" href="{{ route('login') }}">Se connecter</a>
                    @else
                        @if (auth()->user()->role === 'client')
                            <a class="public-order-client-shop btn btn-dark" href="{{ route('client.boutique.index') }}">Commander depuis mon espace</a>
                        @else
                            <span class="small text-secondary">La commande est réservée aux comptes clients.</span>
                        @endif
                    @endguest
                </div>
            </aside>

            @if ($produits->isEmpty())
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body p-5">
                        <h2 class="h4 mb-2">La boutique est momentanément vide</h2>
                        <p class="text-secondary mb-0">Les nouveaux produits apparaîtront ici dès qu’ils seront disponibles.</p>
                    </div>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">
                    @foreach ($produits as $produit)
                        <article class="col">
                            <div class="card public-product-card h-100 border-0 shadow-sm">
                                @if ($produit->photo)
                                    <div class="public-product-media ratio ratio-4x3 bg-white">
                                        <img
                                            src="{{ Storage::url($produit->photo) }}"
                                            class="public-product-image card-img-top object-fit-cover"
                                            alt="{{ $produit->nom }}"
                                            loading="lazy"
                                        >
                                    </div>
                                @else
                                    <div class="public-product-media ratio ratio-4x3 bg-body-secondary text-secondary">
                                        <span class="d-flex align-items-center justify-content-center">Photo à venir</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <p class="small text-uppercase text-secondary mb-2">{{ $produit->categorie?->nom ?? 'Sélection Zahira Nour' }}</p>
                                    <h2 class="h5">{{ $produit->nom }}</h2>
                                    <p class="text-secondary flex-grow-1">
                                        {{ \Illuminate\Support\Str::limit($produit->description ?: 'Découvrez ce produit de notre sélection.', 110) }}
                                    </p>
                                    <p class="h5 fw-semibold mb-1">{{ number_format((float) $produit->prix, 2, ',', ' ') }} FCFA</p>
                                    <p class="small text-secondary mb-0">
                                        {{ $produit->stock }} {{ $produit->stock === 1 ? 'article disponible' : 'articles disponibles' }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-5">
                    {{ $produits->links() }}
                </div>
            @endif
        </section>
    </main>
@endsection
