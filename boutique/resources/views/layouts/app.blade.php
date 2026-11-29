<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titre', 'AmbamSport')</title>
<style>
:root{--bg:#f3f5f9;--card:#fff;--ink:#0b1220;--muted:#64748b;--line:#e5e7eb;--brand:#e10600;--brand-d:#b30500;--navy:#0b1220;--ok:#15803d;--r:18px;--shadow:0 10px 30px rgba(11,18,32,.08)}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:var(--ink);line-height:1.5}
a{color:var(--brand);text-decoration:none}a:hover{text-decoration:underline}
header.top{position:sticky;top:0;z-index:30;background:var(--navy);border-bottom:4px solid var(--brand);border-radius:0 0 28px 0}
.nav{max-width:1180px;margin:0 auto;padding:12px 22px;display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.nav form{margin:0}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;font-style:italic;font-size:24px;color:#fff!important;margin-right:auto;letter-spacing:-.5px}
.brand:hover{text-decoration:none}.brand b{color:var(--brand)}
.logo{display:inline-grid;place-items:center;width:38px;height:38px;border-radius:12px;background:var(--brand);font-style:normal;font-size:20px}
.pill{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:999px;font-weight:600;font-size:15px;color:#e2e8f0;background:transparent;border:0;cursor:pointer;transition:.15s}
.pill:hover{color:#fff;background:rgba(255,255,255,.12);text-decoration:none;transform:none}
.pill.on,.pill.red{background:var(--brand);color:#fff}.pill.red:hover{background:var(--brand-d)}
main{max-width:1180px;margin:0 auto;padding:24px 22px 70px}
h1{font-size:34px;letter-spacing:-.8px;margin:.2em 0 .5em;line-height:1.15}
h2{font-size:22px;margin:1.6em 0 .7em}
.sport,.muted{color:var(--muted);font-size:14px}
.prix{font-weight:800;font-size:18px;color:var(--brand)}.prix-grand{font-size:30px;font-weight:800;margin:14px 0;color:var(--brand)}
.btn,button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 22px;font-size:15px;font-weight:700;border:0;border-radius:999px;background:var(--brand);color:#fff;cursor:pointer;transition:.15s;text-decoration:none;font-family:inherit}
.btn:hover,button:hover{background:var(--brand-d);text-decoration:none;transform:translateY(-1px)}
.btn.ghost{background:#fff;color:var(--brand);border:2px solid var(--brand)}.btn.ghost:hover{background:#fff1f0}
button:disabled{background:#cbd5e1;cursor:not-allowed;transform:none}
.lien{background:none;padding:0;color:var(--brand);font-weight:600}.lien:hover{background:none;transform:none;text-decoration:underline}
.card,.carte,.fiche,.filtres{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px;margin:18px 0;box-shadow:var(--shadow)}
.grille{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(170px,1fr))}
label{display:block;font-size:13px;font-weight:700;color:var(--muted);margin:12px 0 6px}
input,select,textarea{width:100%;padding:11px 14px;font-size:15px;border:1px solid var(--line);border-radius:14px;background:#fff;color:var(--ink);font-family:inherit}
input:focus,select:focus,textarea:focus{outline:2px solid rgba(225,6,0,.3);border-color:var(--brand)}
input[type=checkbox]{width:auto}
.ok{color:#166534;background:#dcfce7;padding:12px 16px;border-radius:14px;font-weight:600}
.erreur{color:#991b1b;background:#fee2e2;padding:12px 16px;border-radius:14px;margin:12px 0}
.vide{padding:36px;text-align:center;color:var(--muted);background:#fff;border:2px dashed var(--line);border-radius:var(--r)}
.test{background:#fef3c7;color:#92400e;padding:10px 14px;border-radius:14px;font-size:14px}
.dispo{color:var(--ok);font-weight:600}.indispo{color:#b45309}
.badge,.tag{display:inline-block;padding:3px 12px;border-radius:999px;background:#fee2e2;color:var(--brand-d);font-size:12px;font-weight:700}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:var(--r);overflow:hidden;box-shadow:var(--shadow)}
th{background:var(--navy);color:#fff;font-size:13px;text-transform:uppercase;letter-spacing:.4px}
td,th{padding:12px 14px;text-align:left;border-bottom:1px solid var(--line)}
.inline{display:inline-flex;gap:8px;align-items:center;margin:0}.inline input,.inline select{width:auto}
/* --- bandeau d'accueil --- */
.hero{display:grid;grid-template-columns:1.1fr 1fr;background:linear-gradient(120deg,#fff 0%,#fff 55%,#ffe4e1 100%);border-radius:0 0 var(--r) var(--r);overflow:hidden;box-shadow:var(--shadow);min-height:230px}
.hero-text{padding:34px 30px;align-self:center}
.hero h1{font-size:46px;font-style:italic;margin:0 0 6px}.hero h1 em{color:var(--brand);font-style:italic}
.hero p{color:#334155;font-size:18px;margin:0 0 16px}
.tagline{display:inline-block;background:var(--brand);color:#fff;font-style:italic;font-weight:700;padding:8px 22px 8px 16px;border-radius:8px 999px 999px 8px}
.hero-art{display:grid;place-items:center;font-size:100px;background:center/cover linear-gradient(135deg,#0b1220,#7f1d1d);clip-path:polygon(16% 0,100% 0,100% 100%,0 100%);min-height:200px}
/* --- barre de filtres --- */
.filtre-bar{display:flex;gap:18px;align-items:flex-end;flex-wrap:wrap;background:#fff;border-radius:var(--r);padding:20px 24px;margin:-26px 14px 8px;position:relative;box-shadow:var(--shadow)}
.filtre-id{display:flex;align-items:center;gap:12px;padding-right:18px;border-right:1px solid var(--line)}
.filtre-id .rond{display:grid;place-items:center;width:54px;height:54px;border-radius:50%;background:var(--brand)}
.filtre-id b{display:block}.filtre-id span{font-size:13px;color:var(--muted)}
.filtre-champs{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));flex:1;min-width:260px}
/* --- sections et cartes produits --- */
.sec-head{display:flex;align-items:center;gap:12px;margin:34px 0 14px}
.sec-head .bar{width:6px;height:34px;background:var(--brand);border-radius:3px}
.sec-head .ico{font-size:30px}.sec-head h2{margin:0;font-style:italic;font-size:28px}
.sec-head .ligne{flex:1;height:1px;background:var(--line)}
.produits{display:grid;gap:18px;grid-template-columns:repeat(auto-fill,minmax(330px,1fr))}
.pcard{position:relative;display:flex;gap:16px;align-items:center;background:#fff;border-radius:var(--r);padding:16px;box-shadow:var(--shadow);min-height:150px;transition:.15s}
.pcard:hover{transform:translateY(-3px)}
.thumb{flex:0 0 118px;height:118px;border-radius:16px;background:#f1f5f9 center/contain no-repeat;display:grid;place-items:center;font-size:58px}
.pinfo{display:flex;flex-direction:column;gap:6px;padding-bottom:8px}
.pname{font-weight:800;color:var(--ink);font-size:17px}.pname:hover{color:var(--brand);text-decoration:none}
.pprice{font-weight:800;font-size:20px;color:var(--brand)}
.btn-add{position:absolute;right:14px;bottom:14px;padding:9px 18px;font-size:14px}
footer{text-align:center;color:var(--muted);font-size:13px;padding:30px 0}
@media(max-width:760px){.hero{grid-template-columns:1fr}.hero-art{display:none}.hero h1{font-size:36px}.filtre-id{border:0}.filtre-bar{margin:-20px 0 8px}}

/* --- version sobre : cartes, filtres et boutons --- */
.sec-head .ico{display:none}
.produits{grid-template-columns:repeat(auto-fill,minmax(380px,1fr))}
.pcard{flex-wrap:nowrap}
.pinfo{flex:1;min-width:0;padding-bottom:0}
.btn-add{position:static;margin-left:auto;flex:0 0 auto;white-space:nowrap}
.thumb{flex:0 0 110px;height:110px}
.filtre-bar{display:grid;grid-template-columns:auto 1fr auto;gap:20px;align-items:end}
.filtre-champs{grid-template-columns:repeat(5,minmax(0,1fr))}
.filtre-bar .btn,.filtre-bar button{padding:12px 24px;height:46px}
.filtre-id{align-self:center}
.tagline{font-style:normal}
@media(max-width:1000px){.filtre-bar{grid-template-columns:1fr}.filtre-champs{grid-template-columns:repeat(2,minmax(0,1fr))}.produits{grid-template-columns:1fr}}
</style>
</head>
<body>
<header class="top"><nav class="nav">
  <a class="brand" href="{{ url('/produits') }}"><span class="logo">A</span>Ambam<b>Sport</b></a>
  <a class="pill {{ request()->is('produit*') || request()->is('/') ? 'on' : '' }}" href="{{ url('/produits') }}"> Boutique</a>
  @auth
    @if(Route::has('panier.index'))<a class="pill" href="{{ route('panier.index') }}"> Panier</a>@endif
    @if(Route::has('commandes.index'))<a class="pill" href="{{ route('commandes.index') }}"> Mes commandes</a>@endif
    <a class="pill" href="{{ route('profil') }}"> Profil</a>
    @if(Auth::user()->estAdmin() && Route::has('admin.produits'))
      <a class="pill" href="{{ route('admin.produits') }}">Produits (admin)</a>
      <a class="pill" href="{{ route('admin.commandes') }}">Commandes (admin)</a>
    @endif
    <form method="POST" action="{{ route('deconnexion') }}">@csrf<button class="pill red" type="submit">Déconnexion</button></form>
  @else
    <a class="pill" href="{{ route('login') }}"> Connexion</a>
    <a class="pill red" href="{{ route('inscription') }}"> Inscription</a>
  @endauth
</nav></header>
<main>
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@if($errors->any())<div class="erreur">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('contenu')
</main>
<footer>© 2026 AmbamSport · Équipement sportif à Ambam</footer>
</body>
</html>
