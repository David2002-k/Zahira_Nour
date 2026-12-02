@extends('layouts.public')

@section('title', 'Zahira Nour | Pourquoi nous')
@section('meta-description', 'Découvrez l’attention portée à la sélection Zahira Nour.')

@section('content')
    <main class="container py-5">
        <section aria-labelledby="why-title">
            <div class="public-page-intro public-page-intro-centered mx-auto mb-4">
                <p class="public-page-eyebrow mb-2">Le plaisir d’offrir</p>
                <h1 id="why-title" class="display-5 fw-semibold mb-3">Pourquoi choisir Zahira Nour ?</h1>
                <p class="lead text-secondary mb-0">Découvrez les produits proposés par la boutique et choisissez une attention qui fera plaisir aux personnes qui comptent.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <article class="card public-feature-card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="public-feature-index" aria-hidden="true">01</span>
                            <h2 class="h4">Une sélection à découvrir</h2>
                            <p class="text-secondary mb-0">Consultez les produits proposés, leurs prix et les disponibilités indiquées dans la boutique.</p>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card public-feature-card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="public-feature-index" aria-hidden="true">02</span>
                            <h2 class="h4">Commandez depuis votre compte</h2>
                            <p class="text-secondary mb-0">Créez un compte pour commander, puis retrouvez l’historique de vos commandes dans votre espace client.</p>
                        </div>
                    </article>
                </div>
                <div class="col">
                    <article class="card public-feature-card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <span class="public-feature-index" aria-hidden="true">03</span>
                            <h2 class="h4">Une équipe à votre écoute</h2>
                            <p class="text-secondary mb-0">Une question ? Envoyez-nous un message depuis le formulaire de contact.</p>
                        </div>
                    </article>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('public.boutique') }}" class="btn btn-dark">Découvrir la boutique</a>
            </div>
        </section>
    </main>
@endsection
