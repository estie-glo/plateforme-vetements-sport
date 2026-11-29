@extends('layouts.app')
@section('titre', 'Récapitulatif de commande')
@section('contenu')
<h1>Récapitulatif de la commande</h1>
<table>
  <tr><th>Article</th><th>Prix</th><th>Qté</th><th>Sous-total</th></tr>
  @foreach($lignes as $l)
    <tr>
      <td>{{ $l->variante->produit->nom }} <span class="badge">{{ $l->variante->taille }} · {{ $l->variante->couleur }}</span></td>
      <td>{{ number_format($l->variante->prix_final, 0, ',', ' ') }}</td>
      <td>{{ $l->quantite }}</td>
      <td>{{ number_format($l->variante->prix_final * $l->quantite, 0, ',', ' ') }}</td>
    </tr>
  @endforeach
</table>

<form class="card" method="GET" action="{{ route('commande.recap') }}">
  <label for="adresse_id">📍 Adresse de livraison</label>
  <select id="adresse_id" name="adresse_id" onchange="this.form.submit()">
    @foreach($adresses as $a)
      <option value="{{ $a->id }}" @selected($a->id == $adresse->id)>{{ $a->nom_destinataire }} — {{ $a->quartier }} {{ $a->ville }}</option>
    @endforeach
  </select>
</form>

<div class="card">
  <div style="display:flex;justify-content:space-between"><span class="muted">Sous-total</span><span>{{ number_format($sousTotal, 0, ',', ' ') }} FCFA</span></div>
  <div style="display:flex;justify-content:space-between"><span class="muted">Livraison ({{ $adresse->ville }})</span><span>{{ number_format($frais, 0, ',', ' ') }} FCFA</span></div>
  <hr style="border:0;border-top:1px solid var(--line);margin:12px 0">
  <div style="display:flex;justify-content:space-between;align-items:center"><strong>Total à payer</strong><span class="prix-grand" style="margin:0">{{ number_format($total, 0, ',', ' ') }} FCFA</span></div>
  <form method="POST" action="{{ route('commande.valider') }}" style="margin-top:16px">
    @csrf
    <input type="hidden" name="adresse_id" value="{{ $adresse->id }}">
    <button type="submit">Valider la commande</button>
  </form>
</div>
@endsection
