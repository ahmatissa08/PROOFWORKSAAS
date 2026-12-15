<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Transformez l’activité de vos projets GitHub en rapports de livraison que vos clients peuvent vérifier.">
  <title>ProofWork | Des rapports de livraison vérifiables</title>
  <link rel="stylesheet" href="{{ asset('assets/public-pages.css') }}">
</head>
<body>
<header class="top wrap">
  <a class="brand" href="{{ route('home') }}"><span class="mark" aria-hidden="true">✓</span>ProofWork</a>
  <nav class="nav" aria-label="Navigation principale">
    <a href="#fonctionnement" class="optional">Fonctionnement</a>
    <a href="{{ route('login') }}">Se connecter</a>
  </nav>
</header>
<main class="wrap">
  <section class="hero">
    <div>
      <span class="label">Pour les freelances et les agences</span>
      <h1>Montrez à vos clients <em>ce que vous avez livré.</em></h1>
      <p class="lead">ProofWork transforme l’activité de vos projets GitHub en un rapport clair, avec des liens qui permettent de vérifier chaque réalisation.</p>
      <div class="actions">
        <a class="btn primary" href="{{ route('demo') }}">Voir un exemple de rapport <span aria-hidden="true">↗</span></a>
        <a class="btn" href="{{ route('register') }}">Créer un compte</a>
      </div>
      <p class="note">Démo gratuite, sans compte, sur un dépôt GitHub public.</p>
    </div>
    <article class="card example" aria-labelledby="example-title">
      <span class="label">Extrait d’un vrai projet</span>
      <h2 id="example-title">Pipeline MLOps</h2>
      <p class="note">Résumé de livraison · Sources GitHub publiques</p>
      <ul class="sample">
        <li><div><strong>Ce qui a été livré</strong><small>Un modèle de classification déployé sur Kubernetes.</small></div>
          <a href="https://github.com/Honneyhema/Pipeline-MLOps-multi-agents-equipe/actions/runs/49499033729">Déploiement ↗</a></li>
        <li><div><strong>Comment ça a été vérifié</strong><small>151 tests réussis et 1 ignoré sur GitHub Actions.</small></div>
          <a href="https://github.com/Honneyhema/Pipeline-MLOps-multi-agents-equipe/actions/runs/49484684088">Tests CI ↗</a></li>
        <li><div><strong>Retour arrière testé</strong><small>La version initiale a été restaurée et testée.</small></div>
          <a href="https://github.com/Honneyhema/Pipeline-MLOps-multi-agents-equipe/actions/runs/49529904132">Rollback ↗</a></li>
      </ul>
    </article>
  </section>
  <section id="fonctionnement" class="steps">
    <span class="label">Le principe</span>
    <h2>De GitHub au compte rendu</h2>
    <div class="steps-grid">
      <article class="card"><span class="label">01</span><h3>Sourcez les changements</h3><p>Retrouvez les modifications récentes et les demandes de fusion intégrées.</p></article>
      <article class="card"><span class="label">02</span><h3>Expliquez la livraison</h3><p>Mettez en avant ce qui a été livré et les vérifications qui comptent pour votre client.</p></article>
      <article class="card"><span class="label">03</span><h3>Joignez les preuves</h3><p>Donnez au client les liens d’origine pour qu’il puisse retrouver le détail.</p></article>
    </div>
  </section>
</main>
<footer class="foot wrap"><span>ProofWork</span><a href="{{ route('contact') }}">Contact</a><a href="{{ route('privacy') }}">Confidentialité</a><a href="{{ route('terms') }}">Conditions</a></footer>
</body>
</html>
