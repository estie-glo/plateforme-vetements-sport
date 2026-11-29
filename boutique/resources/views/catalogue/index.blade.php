@extends('layouts.app')
@section('titre', 'Nos produits')
@section('contenu')
@php
  $heroF = glob(public_path('images/hero.*'))[0] ?? null;
  $emojiCat = ['Ballons' => '⚽', 'Chaussures' => '👟', 'Maillots' => '👕', 'Survêtements' => '🧥'];
  $emojiSport = ['Football' => '⚽', 'Basketball' => '🏀', 'Handball' => '🤾', 'Volleyball' => '🏐', 'Tennis' => '🎾'];
@endphp
<section class="hero">
  <div class="hero-text">
    <h1>Nos <em>produits</em></h1>
    <p>Découvrez notre large gamme d'équipements sportifs</p>
    <span class="tagline">🏆 Sport • Performance • Passion</span>
  </div>
  <div class="hero-art" @if($heroF) style="background-image:url('{{ asset('images/'.basename($heroF)) }}')" @endif>@unless($heroF)⚽@endunless</div>
</section>

<form class="filtre-bar" method="GET" action="{{ url('/produits') }}" autocomplete="off">
  <div class="filtre-id">
    <span class="rond"><svg viewBox="0 0 24 24" width="26" height="26" fill="#fff"><path d="M3 4h18l-7 8v6l-4 2v-8z"/></svg></span>
    <div><b>Filtrer</b><span>Affinez votre recherche</span></div>
  </div>
  <div class="filtre-champs">
    <div><label for="q">Recherche</label><input type="text" id="q" name="q" value="{{ $q }}" placeholder="Ex : maillot, ballon..."></div>
    <div><label for="sport">Sport</label>
      <select id="sport" name="sport"><option value="">Tous les sports</option>
        @foreach($sports as $s)<option value="{{ $s }}" @selected($s == $sport)>{{ $s }}</option>@endforeach
      </select></div>
    <div><label for="taille">Taille</label>
      <select id="taille" name="taille"><option value="">Toutes les tailles</option>
        @foreach($tailles as $t)<option value="{{ $t }}" @selected($t == $taille)>{{ $t }}</option>@endforeach
      </select></div>
    <div><label for="prix_min">Prix min (FCFA)</label><input type="number" min="0" id="prix_min" name="prix_min" value="{{ $prixMin }}" placeholder="0"></div>
    <div><label for="prix_max">Prix max (FCFA)</label><input type="number" min="0" id="prix_max" name="prix_max" value="{{ $prixMax }}" placeholder="0"></div>
  </div>
  <div style="display:flex;gap:10px"><button type="submit">Filtrer</button><a class="btn ghost" href="{{ url('/produits') }}">Réinitialiser</a></div>
</form>

<p class="muted" style="margin:18px 4px 0">{{ $total }} produit{{ $total > 1 ? 's' : '' }} trouvé{{ $total > 1 ? 's' : '' }}</p>

@forelse($groupes as $cat => $produits)
  <div class="sec-head"><span class="bar"></span><span class="ico">{{ $emojiCat[$cat] ?? '🏅' }}</span><h2>{{ $cat }}</h2><span class="ligne"></span></div>
  <div class="produits">
    @foreach($produits as $p)
      @php $f = glob(public_path('images/produits/'.$p->id.'.*'))[0] ?? null; @endphp
      <div class="pcard">
        <a class="thumb" href="{{ url('/produit/'.$p->id) }}" @if($f) style="background-image:url('{{ asset('images/produits/'.basename($f)) }}')" @endif>@unless($f){{ $emojiCat[$cat] ?? '🏅' }}@endunless</a>
        <div class="pinfo">
          <a class="pname" href="{{ url('/produit/'.$p->id) }}">{{ $p->nom }}</a>
          <span class="tag">{{ $emojiSport[$p->sport] ?? '🏅' }} {{ $p->sport }}</span>
          <div class="pprice">{{ number_format($p->prix, 0, ',', ' ') }} FCFA</div>
        </div>
        <a class="btn btn-add" href="{{ url('/produit/'.$p->id) }}">🛒 Ajouter</a>
      </div>
    @endforeach
  </div>
@empty
  <div class="vide">Aucun produit trouvé. Essaie de changer ou de retirer un filtre.</div>
@endforelse
@endsection
