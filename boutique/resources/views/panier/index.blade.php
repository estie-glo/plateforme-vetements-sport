@extends('layouts.app')
@section('titre', 'Mon panier')
@section('contenu')
<h1>Mon panier</h1>
@if($lignes->isEmpty())
  <div class="vide"><div style="font-size:52px">🛒</div><p>Ton panier est vide.</p><a class="btn" href="{{ url('/produits') }}">Voir les produits</a></div>
@else
  @foreach($lignes as $l)
    <div class="card" style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin:12px 0">
      <div style="flex:1;min-width:180px">
        <div style="font-weight:700">{{ $l->variante->produit->nom }}</div>
        <span class="badge">{{ $l->variante->taille }} · {{ $l->variante->couleur }}</span>
        <div class="muted">{{ number_format($l->variante->prix_final, 0, ',', ' ') }} FCFA l'unité</div>
      </div>
      <form class="inline" method="POST" action="{{ route('panier.modifier', $l->id) }}">
        @csrf
        <input type="number" name="quantite" min="1" value="{{ $l->quantite }}" style="width:76px">
        <button type="submit">OK</button>
      </form>
      <div class="prix" style="min-width:110px;text-align:right">{{ number_format($l->variante->prix_final * $l->quantite, 0, ',', ' ') }} FCFA</div>
      <form class="inline" method="POST" action="{{ route('panier.supprimer', $l->id) }}">@csrf<button class="lien" type="submit">Retirer</button></form>
    </div>
  @endforeach
  <div class="card" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div><div class="muted">Total du panier</div><div class="prix-grand" style="margin:0">{{ number_format($total, 0, ',', ' ') }} FCFA</div></div>
    <a class="btn" href="{{ route('commande.recap') }}">Passer la commande →</a>
  </div>
@endif
@endsection
