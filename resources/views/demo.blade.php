<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Créez un aperçu de rapport à partir de l’activité réelle d’un dépôt GitHub public.">
  <title>Démo gratuite | ProofWork</title>
  <link rel="stylesheet" href="{{ asset('assets/public-pages.css') }}">
</head>
<body>
<header class="top wrap">
  <a class="brand" href="{{ route('home') }}"><span class="mark" aria-hidden="true">✓</span>ProofWork</a>
  <nav class="nav" aria-label="Navigation principale"><a href="{{ route('login') }}">Se connecter</a></nav>
</header>
<main class="demo wrap">
  <span class="label">Démo sans inscription</span>
  <h1>Essayez avec <em>un vrai projet.</em></h1>
  <p class="lead">Choisissez un dépôt GitHub public. Vous verrez les changements récents et pourrez ouvrir chaque preuve directement sur GitHub.</p>
  <form class="card" id="report-form" data-endpoint="{{ route('demo.generate', [], false) }}">
    <label for="repo">Dépôt GitHub public</label>
    <div class="form-row">
      <input id="repo" name="repo" placeholder="organisation/projet" maxlength="120" required autocomplete="off" autocapitalize="none" spellcheck="false" aria-describedby="repo-hint">
      <button class="btn primary" type="submit">Générer l’aperçu</button>
    </div>
    <p class="note" id="repo-hint">Nom du dépôt ou lien GitHub. L’aperçu n’est ni enregistré ni publié.</p>
    <button class="secondary" id="load-example" type="button">Essayer avec le projet MLOps</button>
    <p class="status" id="status" role="status" aria-live="polite"></p>
  </form>
  <article class="card results" id="result" aria-labelledby="report-title" hidden>
    <span class="label">Aperçu · Activité GitHub publique</span>
    <h2 id="report-title" tabindex="-1"></h2>
    <p class="note">Échantillon récent, pas un total sur toute la durée du projet.</p>
    <div class="counts">
      <div class="count"><strong id="commit-count"></strong>Commits affichés</div>
      <div class="count"><strong id="pr-count"></strong>Demandes de fusion affichées</div>
    </div>
    <h3>Changements intégrés</h3>
    <ul class="entries" id="pulls"></ul>
    <h3>Commits récents</h3>
    <ul class="entries" id="commits"></ul>
    <div class="actions"><a class="btn" id="source-link" href="https://github.com/">Ouvrir le dépôt GitHub ↗</a></div>
  </article>
</main>
<footer class="foot wrap"><a href="{{ route('home') }}">Accueil</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('privacy') }}">Confidentialité</a></footer>
<script>
(() => {
  'use strict';
  const get = id => document.getElementById(id);
  const form = get('report-form');
  const input = get('repo');
  const result = get('result');
  const status = get('status');
  const submit = form.querySelector('[type="submit"]');
  const example = get('load-example');
  const ownerRepo = /^[A-Za-z0-9_.-]+\/[A-Za-z0-9_.-]+$/;
  let pending = false;

  function githubUrl(value) {
    try {
      const url = new URL(value);
      return url.origin === 'https://github.com' && !url.username && !url.password ? url : null;
    } catch { return null; }
  }
  function repoName(value) {
    const url = githubUrl(value.trim());
    const name = (url ? url.pathname.replace(/^\/+|\/+$/g, '') : value.trim()).replace(/\.git$/, '');
    return ownerRepo.test(name) && name.split('/').every(part => part !== '.' && part !== '..') ? name : null;
  }
  function showStatus(message, isError = false) {
    status.classList.toggle('error', isError);
    status.textContent = message;
  }
  function showList(id, items, empty) {
    const rows = items.map(item => {
      const row = document.createElement('li');
      const url = githubUrl(item.url);
      const label = document.createElement(url ? 'a' : 'span');
      label.textContent = item.title;
      if (url) { label.href = url.href; label.target = '_blank'; label.rel = 'noopener noreferrer'; }
      row.append(label);
      return row;
    });
    if (!rows.length) {
      const item = document.createElement('li');
      item.textContent = empty;
      rows.push(item);
    }
    get(id).replaceChildren(...rows);
  }
  example.addEventListener('click', () => {
    if (pending) return;
    input.value = 'Honneyhema/Pipeline-MLOps-multi-agents-equipe';
    form.requestSubmit();
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (pending) return;
    result.hidden = true;
    const repo = repoName(input.value);
    if (!repo) { showStatus('Saisissez un dépôt au format organisation/projet ou son lien GitHub.', true); input.focus(); return; }

    pending = true;
    submit.disabled = example.disabled = true;
    form.setAttribute('aria-busy', 'true');
    showStatus('Récupération des changements sur GitHub…');
    const controller = new AbortController();
    const timeout = setTimeout(() => controller.abort(), 30000);
    try {
      const response = await fetch(form.dataset.endpoint, {
        method: 'POST', signal: controller.signal,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ input: repo })
      });
      if (response.status === 419) { showStatus('La session a expiré. Actualisez la page et réessayez.', true); return; }
      if (response.status === 422) { showStatus('GitHub n’a pas renvoyé ce dépôt. Vérifiez le nom, l’accès public et réessayez.', true); return; }
      if (!response.ok) throw new Error('Request failed');
      const data = await response.json();
      if (data.mode !== 'repo' || !data.activity) throw new Error('Invalid response');

      get('report-title').textContent = data.repo.full_name;
      get('source-link').href = githubUrl(data.repo.url)?.href ?? 'https://github.com/';
      const commits = data.activity.commit_list ?? [];
      const pulls = data.activity.merged_pr_list ?? [];
      get('commit-count').textContent = commits.length;
      get('pr-count').textContent = pulls.length;
      showList('commits', commits, 'Aucun commit dans cet échantillon.');
      showList('pulls', pulls, 'Aucune demande de fusion intégrée dans cet échantillon.');
      result.hidden = false;
      showStatus('Aperçu prêt.');
      get('report-title').focus();
    } catch (error) {
      showStatus(error.name === 'AbortError' ? 'GitHub met trop de temps à répondre. Réessayez dans un instant.' : 'La démo n’a pas pu charger le rapport. Réessayez dans un instant.', true);
    } finally {
      clearTimeout(timeout);
      pending = false;
      submit.disabled = example.disabled = false;
      form.removeAttribute('aria-busy');
    }
  });
})();
</script>
</body>
</html>
