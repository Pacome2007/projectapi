<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Système de Gestion des Fonctionnaires de l'État</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:        #0d0f14;
    --surface:   #161921;
    --card:      #1e2330;
    --border:    #2a3040;
    --accent:    #4f8ef7;
    --accent2:   #f7a24f;
    --accent3:   #4ff7a2;
    --danger:    #f74f4f;
    --text:      #e8ecf4;
    --muted:     #7a8499;
    --soap-clr:  #b36ef7;
    --rest1-clr: #4f8ef7;
    --rest2-clr: #f7a24f;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    min-height: 100vh;
  }

  /* HEADER */
  header {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 0 32px;
    display: flex;
    align-items: center;
    gap: 16px;
    height: 64px;
    position: sticky; top: 0; z-index: 100;
  }
  .logo {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 18px;
    letter-spacing: -0.5px;
    color: var(--text);
  }
  .logo span { color: var(--accent); }
  .badge-service {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.5px;
  }
  .b-soap  { background: rgba(179,110,247,.15); color: var(--soap-clr); border: 1px solid rgba(179,110,247,.3); }
  .b-rest1 { background: rgba(79,142,247,.15);  color: var(--rest1-clr); border: 1px solid rgba(79,142,247,.3); }
  .b-rest2 { background: rgba(247,162,79,.15);  color: var(--rest2-clr); border: 1px solid rgba(247,162,79,.3); }
  .header-right { margin-left: auto; display: flex; gap: 8px; align-items: center; }
  .status-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent3); box-shadow: 0 0 8px var(--accent3); animation: pulse 2s infinite; }
  @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

  /* LAYOUT */
  .container { max-width: 1400px; margin: 0 auto; padding: 28px 32px; }
  .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
  .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

  /* TABS */
  .tabs { display: flex; gap: 4px; margin-bottom: 24px; background: var(--surface); padding: 4px; border-radius: 12px; border: 1px solid var(--border); width: fit-content; }
  .tab {
    padding: 8px 20px; border-radius: 8px; cursor: pointer;
    font-family: 'Syne', sans-serif; font-weight: 600; font-size: 13px;
    color: var(--muted); transition: all .2s; border: none; background: none;
  }
  .tab:hover { color: var(--text); }
  .tab.active { background: var(--card); color: var(--text); box-shadow: 0 2px 8px rgba(0,0,0,.3); }
  .tab.soap.active  { color: var(--soap-clr); }
  .tab.rest1.active { color: var(--rest1-clr); }
  .tab.rest2.active { color: var(--rest2-clr); }
  .panel { display: none; }
  .panel.active { display: block; }

  /* CARDS */
  .card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 20px;
    transition: border-color .2s;
  }
  .card:hover { border-color: rgba(255,255,255,.1); }
  .card-title {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 13px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .card-title .dot {
    width: 6px; height: 6px;
    border-radius: 50%;
  }

  /* STAT CARDS */
  .stat-card { text-align: center; }
  .stat-num {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 36px;
    line-height: 1;
    margin-bottom: 4px;
  }
  .stat-label { color: var(--muted); font-size: 12px; }

  /* FORM */
  .form-group { margin-bottom: 14px; }
  label { display: block; font-size: 12px; color: var(--muted); margin-bottom: 6px; font-weight: 500; }
  input, select, textarea {
    width: 100%;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    transition: border-color .2s;
    outline: none;
  }
  input:focus, select:focus, textarea:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(79,142,247,.1);
  }
  select option { background: var(--surface); }
  textarea { resize: vertical; min-height: 80px; }

  /* BUTTONS */
  .btn {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    font-size: 13px;
    transition: all .2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .btn-primary { background: var(--accent); color: #fff; }
  .btn-primary:hover { background: #3a7ef0; transform: translateY(-1px); }
  .btn-soap  { background: rgba(179,110,247,.2); color: var(--soap-clr); border: 1px solid rgba(179,110,247,.3); }
  .btn-soap:hover { background: rgba(179,110,247,.35); }
  .btn-rest1 { background: rgba(79,142,247,.2);  color: var(--rest1-clr); border: 1px solid rgba(79,142,247,.3); }
  .btn-rest1:hover { background: rgba(79,142,247,.35); }
  .btn-rest2 { background: rgba(247,162,79,.2);  color: var(--rest2-clr); border: 1px solid rgba(247,162,79,.3); }
  .btn-rest2:hover { background: rgba(247,162,79,.35); }
  .btn-danger { background: rgba(247,79,79,.2); color: var(--danger); border: 1px solid rgba(247,79,79,.3); }
  .btn-sm { padding: 6px 12px; font-size: 12px; }

  /* TABLE */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; }
  th {
    text-align: left;
    padding: 10px 14px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
  }
  td {
    padding: 12px 14px;
    border-bottom: 1px solid rgba(42,48,64,.5);
    font-size: 13px;
    vertical-align: middle;
  }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(255,255,255,.02); }
  .mono { font-family: monospace; font-size: 12px; color: var(--accent); }

  /* PILL STATUT */
  .pill {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }
  .pill-green  { background: rgba(79,247,162,.1); color: var(--accent3); }
  .pill-amber  { background: rgba(247,162,79,.1); color: var(--rest2-clr); }
  .pill-red    { background: rgba(247,79,79,.1);  color: var(--danger); }
  .pill-purple { background: rgba(179,110,247,.1); color: var(--soap-clr); }

  /* RESPONSE BOX */
  .response-box {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 16px;
    font-family: monospace;
    font-size: 12px;
    line-height: 1.6;
    color: var(--accent3);
    white-space: pre-wrap;
    word-break: break-all;
    max-height: 260px;
    overflow-y: auto;
    margin-top: 12px;
  }
  .response-label {
    font-size: 11px;
    color: var(--muted);
    margin-bottom: 6px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  /* HTTP METHOD BADGES */
  .method {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 700;
    font-family: monospace;
    letter-spacing: 0.5px;
  }
  .get    { background: rgba(79,247,162,.15); color: var(--accent3); }
  .post   { background: rgba(79,142,247,.15); color: var(--accent); }
  .put    { background: rgba(247,162,79,.15); color: var(--rest2-clr); }
  .delete { background: rgba(247,79,79,.15);  color: var(--danger); }

  /* SEPARATOR */
  .sep { height: 1px; background: var(--border); margin: 20px 0; }
  .section-title {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 16px;
    margin-bottom: 16px;
  }
  .loading { color: var(--muted); font-style: italic; }
  .empty   { color: var(--muted); padding: 24px; text-align: center; }
</style>
</head>
<body>

<header>
  <div class="logo">Fonct<span>.</span>État</div>
  <span class="badge-service b-soap">SOAP :
  


  </span>
  <span class="badge-service b-rest1">REST1</span>
  <span class="badge-service b-rest2">REST2</span>
  <div class="header-right">
    <div class="status-dot"></div>
    <span style="font-size:12px;color:var(--muted)">Serveurs actifs</span>
  </div>
</header>

<div class="container">

  <!-- STATS -->
  <div class="grid-3" style="margin-bottom:24px">
    <div class="card stat-card">
      <div class="stat-num" style="color:var(--soap-clr)" id="stat-fonct">—</div>
      <div class="stat-label">Fonctionnaires (SOAP)</div>
    </div>
    <div class="card stat-card">
      <div class="stat-num" style="color:var(--rest1-clr)" id="stat-conges">—</div>
      <div class="stat-label">Demandes de congés (REST 1)</div>
    </div>
    <div class="card stat-card">
      <div class="stat-num" style="color:var(--rest2-clr)" id="stat-aff">—</div>
      <div class="stat-label">Affectations actives (REST 2)</div>
    </div>
  </div>

  <!-- TABS -->
  <div class="tabs">
    <button class="tab soap active" onclick="showPanel('soap')">SOAP — Fonctionnaires</button>
    <button class="tab rest1"       onclick="showPanel('rest1')">REST 1 — Congés & Salaires</button>
    <button class="tab rest2"       onclick="showPanel('rest2')">REST 2 — Affectations</button>
  </div>

  <!-- ============================================================
       PANEL SOAP
  ============================================================ -->
  <div id="panel-soap" class="panel active">
    <div class="grid-2">
      <!-- Recherche -->
      <div class="card">
        <div class="card-title"><div class="dot" style="background:var(--soap-clr)"></div>Consulter un fonctionnaire</div>
        <div class="form-group">
          <label>Matricule</label>
          <input id="soap-matricule" placeholder="FCT-2015-00101" type="text">
        </div>
        <div style="display:flex;gap:8px">
          <button class="btn btn-soap" onclick="soapGetOne()">
            <span class="method get">GET</span> Rechercher
          </button>
          <button class="btn btn-soap" onclick="soapGetAll()">
            <span class="method get">GET</span> Tous
          </button>
        </div>
        <div class="response-label" style="margin-top:16px">Réponse XML / JSON</div>
        <div class="response-box" id="soap-response">En attente d'une requête...</div>
      </div>

      <!-- Nouveau fonctionnaire -->
      <div class="card">
        <div class="card-title"><div class="dot" style="background:var(--soap-clr)"></div>Enregistrer un fonctionnaire</div>
        <div class="form-group">
          <label>Matricule</label>
          <input id="s-mat" placeholder="FCT-2025-00500" type="text">
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label>Nom</label>
            <input id="s-nom" placeholder="AHOUANDJINOU" type="text">
          </div>
          <div class="form-group">
            <label>Prénom</label>
            <input id="s-prenom" placeholder="Koffi" type="text">
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label>Grade</label>
            <input id="s-grade" placeholder="Conseiller Principal" type="text">
          </div>
          <div class="form-group">
            <label>Catégorie</label>
            <select id="s-cat">
              <option value="A">Catégorie A</option>
              <option value="B" selected>Catégorie B</option>
              <option value="C">Catégorie C</option>
            </select>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label>Date de naissance</label>
            <input id="s-naiss" type="date">
          </div>
          <div class="form-group">
            <label>Date de recrutement</label>
            <input id="s-recrut" type="date" value="2025-01-01">
          </div>
        </div>
        <button class="btn btn-soap" onclick="soapCreate()">
          <span class="method post">POST</span> Enregistrer
        </button>
        <div class="response-box" id="soap-create-resp" style="margin-top:12px">En attente...</div>
      </div>
    </div>

    <!-- Liste -->
    <div class="card" style="margin-top:16px">
      <div class="card-title"><div class="dot" style="background:var(--soap-clr)"></div>Liste des fonctionnaires</div>
      <div class="table-wrap">
        <table id="table-fonct">
          <thead>
            <tr>
              <th>Matricule</th><th>Nom & Prénom</th><th>Grade</th>
              <th>Catégorie</th><th>Recrutement</th><th>Statut</th>
            </tr>
          </thead>
          <tbody><tr><td colspan="6" class="empty">Chargement...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ============================================================
       PANEL REST 1 — CONGÉS & SALAIRES
  ============================================================ -->
  <div id="panel-rest1" class="panel">
    <div class="grid-2">
      <!-- Demande de congé -->
      <div class="card">
        <div class="card-title"><div class="dot" style="background:var(--rest1-clr)"></div>Nouvelle demande de congé</div>
        <div class="form-group">
          <label>Matricule</label>
          <input id="c-mat" placeholder="FCT-2015-00101" type="text">
        </div>
        <div class="form-group">
          <label>Type de congé</label>
          <select id="c-type">
            <option value="annuel">Congé annuel</option>
            <option value="maladie">Congé maladie</option>
            <option value="maternite">Congé maternité</option>
            <option value="exceptionnel">Congé exceptionnel</option>
          </select>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group">
            <label>Date début</label>
            <input id="c-debut" type="date">
          </div>
          <div class="form-group">
            <label>Date fin</label>
            <input id="c-fin" type="date">
          </div>
        </div>
        <div class="form-group">
          <label>Motif</label>
          <textarea id="c-motif" placeholder="Motif de la demande..."></textarea>
        </div>
        <button class="btn btn-rest1" onclick="createConge()">
          <span class="method post">POST</span> Soumettre la demande
        </button>
        <div class="response-box" id="rest1-create-resp" style="margin-top:12px">En attente...</div>
      </div>

      <!-- Consulter -->
      <div class="card">
        <div class="card-title"><div class="dot" style="background:var(--rest1-clr)"></div>Consulter congés & salaires</div>
        <div class="form-group">
          <label>Matricule fonctionnaire</label>
          <input id="r1-mat" placeholder="FCT-2015-00101" type="text">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="btn btn-rest1" onclick="getConges()">
            <span class="method get">GET</span> Congés
          </button>
          <button class="btn btn-rest1" onclick="getSalaires()">
            <span class="method get">GET</span> Salaires
          </button>
          <button class="btn btn-rest1" onclick="getAllConges()">
            <span class="method get">GET</span> Tous les congés
          </button>
        </div>
        <div class="response-label" style="margin-top:16px">Réponse JSON</div>
        <div class="response-box" id="rest1-response">En attente d'une requête...</div>
      </div>
    </div>

    <!-- Table congés -->
    <div class="card" style="margin-top:16px">
      <div class="card-title"><div class="dot" style="background:var(--rest1-clr)"></div>Toutes les demandes de congés</div>
      <div class="table-wrap">
        <table id="table-conges">
          <thead>
            <tr>
              <th>ID</th><th>Matricule</th><th>Type</th>
              <th>Début</th><th>Fin</th><th>Jours</th><th>Statut</th><th>Actions</th>
            </tr>
          </thead>
          <tbody><tr><td colspan="8" class="empty">Chargement...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ============================================================
       PANEL REST 2 — AFFECTATIONS
  ============================================================ -->
  <div id="panel-rest2" class="panel">
    <div class="grid-2">
      <!-- Nouvelle affectation -->
      <div class="card">
        <div class="card-title"><div class="dot" style="background:var(--rest2-clr)"></div>Nouvelle affectation</div>
        <div class="form-group">
          <label>Matricule</label>
          <input id="a-mat" placeholder="FCT-2015-00101" type="text">
        </div>
        <div class="form-group">
          <label>Poste</label>
          <select id="a-poste"></select>
        </div>
        <div class="form-group">
          <label>Ministère</label>
          <select id="a-min"></select>
        </div>
        <div class="form-group">
          <label>Type d'affectation</label>
          <select id="a-type">
            <option value="premiere_affectation">Première affectation</option>
            <option value="mutation">Mutation</option>
            <option value="detachement">Détachement</option>
          </select>
        </div>
        <div class="form-group">
          <label>Date de prise de fonction</label>
          <input id="a-date" type="date" value="2025-01-01">
        </div>
        <button class="btn btn-rest2" onclick="createAffectation()">
          <span class="method post">POST</span> Créer l'affectation
        </button>
        <div class="response-box" id="rest2-create-resp" style="margin-top:12px">En attente...</div>
      </div>

      <!-- Consulter -->
      <div class="card">
        <div class="card-title"><div class="dot" style="background:var(--rest2-clr)"></div>Consulter affectations</div>
        <div class="form-group">
          <label>Matricule fonctionnaire</label>
          <input id="r2-mat" placeholder="FCT-2015-00101" type="text">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <button class="btn btn-rest2" onclick="getAffectationsMat()">
            <span class="method get">GET</span> Par matricule
          </button>
          <button class="btn btn-rest2" onclick="getAllAffectations()">
            <span class="method get">GET</span> Toutes
          </button>
          <button class="btn btn-rest2" onclick="getPostes()">
            <span class="method get">GET</span> Postes disponibles
          </button>
        </div>
        <div class="response-label" style="margin-top:16px">Réponse JSON</div>
        <div class="response-box" id="rest2-response">En attente d'une requête...</div>
      </div>
    </div>

    <!-- Table affectations -->
    <div class="card" style="margin-top:16px">
      <div class="card-title"><div class="dot" style="background:var(--rest2-clr)"></div>Toutes les affectations actives</div>
      <div class="table-wrap">
        <table id="table-aff">
          <thead>
            <tr>
              <th>ID</th><th>Matricule</th><th>Poste</th>
              <th>Ministère</th><th>Type</th><th>Depuis</th><th>Actions</th>
            </tr>
          </thead>
          <tbody><tr><td colspan="7" class="empty">Chargement...</td></tr></tbody>
        </table>
      </div>
    </div>
  </div>

</div><!-- /container -->

<script>
// ============================================================
//  CONFIGURATION DES URLS
// ============================================================
const SOAP_URL  = 'http://localhost/projetapi/api/proxy.php';
const REST1_URL = 'http://localhost/projetapi/api/restconge.php';
const REST2_URL = 'http://localhost/projetapi/api/restaffectation.php';

// ============================================================
//  TABS
// ============================================================
function showPanel(name) {
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
  document.getElementById('panel-' + name).classList.add('active');
  document.querySelector('.tab.' + name).classList.add('active');
  if (name === 'rest1') loadCongesTable();
  if (name === 'rest2') { loadAffectationsTable(); loadSelects(); }
}

// ============================================================
//  UTILITAIRES
// ============================================================
function fmt(obj) { return JSON.stringify(obj, null, 2); }
function pill(v) {
  const map = {
    'actif':'pill-green','active':'pill-green','approuve':'pill-green',
    'en_attente':'pill-amber','retraite':'pill-red','suspendu':'pill-red',
    'refuse':'pill-red','archive':'pill-red',
    'mutation':'pill-purple','premiere_affectation':'pill-purple','detachement':'pill-purple'
  };
  return `<span class="pill ${map[v]||'pill-amber'}">${v.replace(/_/g,' ')}</span>`;
}
async function apiFetch(url, opts={}) {
  try {
    const r = await fetch(url, opts);
    return await r.json();
  } catch(e) { return { error: e.message }; }
}

// ============================================================
//  SOAP CALLS (via PHP proxy simulé — appel direct REST)
// ============================================================
async function soapGetAll() {
  const box = document.getElementById('soap-response');
  box.textContent = 'Appel SOAP : getFonctionnaires()...';
  const data = await apiFetch(SOAP_URL + '?action=getAll');
  box.textContent = fmt(data);
  loadFonctTable(data.data || []);
  if (data.count !== undefined) document.getElementById('stat-fonct').textContent = data.count;
}

async function soapGetOne() {
  const mat = document.getElementById('soap-matricule').value.trim();
  if (!mat) { alert('Entrez un matricule'); return; }
  const box = document.getElementById('soap-response');
  box.textContent = 'Appel SOAP : getFonctionnaireByMatricule("' + mat + '")...';
  const data = await apiFetch(SOAP_URL + '?action=getOne&matricule=' + encodeURIComponent(mat));
  box.textContent = fmt(data);
}

async function soapCreate() {
  const box = document.getElementById('soap-create-resp');
  const payload = {
    matricule: document.getElementById('s-mat').value,
    nom:       document.getElementById('s-nom').value,
    prenom:    document.getElementById('s-prenom').value,
    grade:     document.getElementById('s-grade').value,
    categorie: document.getElementById('s-cat').value,
    date_naissance:   document.getElementById('s-naiss').value,
    date_recrutement: document.getElementById('s-recrut').value
  };
  box.textContent = 'Envoi SOAP : createFonctionnaire()...';
  const data = await apiFetch(SOAP_URL + '?action=create', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(payload)
  });
  box.textContent = fmt(data);
  soapGetAll();
}

function loadFonctTable(rows) {
  const tbody = document.querySelector('#table-fonct tbody');
  if (!rows.length) { tbody.innerHTML = '<tr><td colspan="6" class="empty">Aucun résultat</td></tr>'; return; }
  tbody.innerHTML = rows.map(r => `
    <tr>
      <td class="mono">${r.matricule}</td>
      <td><strong>${r.nom}</strong> ${r.prenom}</td>
      <td>${r.grade}</td>
      <td><span class="pill pill-purple">${r.categorie}</span></td>
      <td>${r.date_recrutement}</td>
      <td>${pill(r.statut)}</td>
    </tr>
  `).join('');
}

// ============================================================
//  REST 1 — CONGÉS
// ============================================================
async function getConges() {
  const mat = document.getElementById('r1-mat').value.trim();
  const url = mat ? REST1_URL + '?resource=conges&matricule=' + mat : REST1_URL + '?resource=conges';
  const data = await apiFetch(url);
  document.getElementById('rest1-response').textContent = fmt(data);
}

async function getAllConges() {
  const data = await apiFetch(REST1_URL + '?resource=conges');
  document.getElementById('rest1-response').textContent = fmt(data);
  loadCongesTable(data.data || []);
  if (data.count !== undefined) document.getElementById('stat-conges').textContent = data.count;
}

async function getSalaires() {
  const mat = document.getElementById('r1-mat').value.trim();
  if (!mat) { alert('Entrez un matricule'); return; }
  const data = await apiFetch(REST1_URL + '?resource=salaires&matricule=' + mat);
  document.getElementById('rest1-response').textContent = fmt(data);
}

async function createConge() {
  const body = {
    matricule:  document.getElementById('c-mat').value,
    type_conge: document.getElementById('c-type').value,
    date_debut: document.getElementById('c-debut').value,
    date_fin:   document.getElementById('c-fin').value,
    motif:      document.getElementById('c-motif').value
  };
  const data = await apiFetch(REST1_URL + '?resource=conges', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(body)
  });
  document.getElementById('rest1-create-resp').textContent = fmt(data);
  loadCongesTable();
}

async function approuverConge(id) {
  const data = await apiFetch(REST1_URL + '?resource=conges&id=' + id, {
    method: 'PUT',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({statut:'approuve'})
  });
  loadCongesTable();
}

async function supprimerConge(id) {
  if (!confirm('Supprimer ce congé ?')) return;
  await apiFetch(REST1_URL + '?resource=conges&id=' + id, { method: 'DELETE' });
  loadCongesTable();
}

async function loadCongesTable(rows) {
  if (!rows) {
    const data = await apiFetch(REST1_URL + '?resource=conges');
    rows = data.data || [];
    if (data.count !== undefined) document.getElementById('stat-conges').textContent = data.count;
  }
  const tbody = document.querySelector('#table-conges tbody');
  if (!rows.length) { tbody.innerHTML = '<tr><td colspan="8" class="empty">Aucun congé</td></tr>'; return; }
  tbody.innerHTML = rows.map(r => `
    <tr>
      <td>${r.id}</td>
      <td class="mono">${r.matricule}</td>
      <td>${r.type_conge}</td>
      <td>${r.date_debut}</td>
      <td>${r.date_fin}</td>
      <td><strong>${r.nb_jours || '—'}</strong></td>
      <td>${pill(r.statut)}</td>
      <td style="display:flex;gap:6px">
        ${r.statut === 'en_attente' ? `<button class="btn btn-rest1 btn-sm" onclick="approuverConge(${r.id})">Approuver</button>` : ''}
        <button class="btn btn-danger btn-sm" onclick="supprimerConge(${r.id})">Suppr.</button>
      </td>
    </tr>
  `).join('');
}

// ============================================================
//  REST 2 — AFFECTATIONS
// ============================================================
async function loadSelects() {
  const [posts, mins] = await Promise.all([
    apiFetch(REST2_URL + '?resource=postes'),
    apiFetch(REST2_URL + '?resource=ministeres')
  ]);
  const selP = document.getElementById('a-poste');
  selP.innerHTML = (posts.data||[]).map(p => `<option value="${p.id}">${p.titre} (${p.disponible ? 'disponible' : 'occupé'})</option>`).join('');
  const selM = document.getElementById('a-min');
  selM.innerHTML = (mins.data||[]).map(m => `<option value="${m.id}">${m.nom}</option>`).join('');
}

async function getAffectationsMat() {
  const mat = document.getElementById('r2-mat').value.trim();
  if (!mat) { alert('Entrez un matricule'); return; }
  const data = await apiFetch(REST2_URL + '?resource=affectations&matricule=' + mat);
  document.getElementById('rest2-response').textContent = fmt(data);
}

async function getAllAffectations() {
  const data = await apiFetch(REST2_URL + '?resource=affectations');
  document.getElementById('rest2-response').textContent = fmt(data);
  loadAffectationsTable(data.data || []);
}

async function getPostes() {
  const data = await apiFetch(REST2_URL + '?resource=postes&disponible=1');
  document.getElementById('rest2-response').textContent = fmt(data);
}

async function createAffectation() {
  const body = {
    matricule:        document.getElementById('a-mat').value,
    poste_id:         document.getElementById('a-poste').value,
    ministere_id:     document.getElementById('a-min').value,
    date_debut:       document.getElementById('a-date').value,
    type_affectation: document.getElementById('a-type').value
  };
  const data = await apiFetch(REST2_URL + '?resource=affectations', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(body)
  });
  document.getElementById('rest2-create-resp').textContent = fmt(data);
  loadAffectationsTable();
}

async function supprimerAffectation(id) {
  if (!confirm('Supprimer cette affectation ?')) return;
  await apiFetch(REST2_URL + '?resource=affectations&id=' + id, { method: 'DELETE' });
  loadAffectationsTable();
}

async function loadAffectationsTable(rows) {
  if (!rows) {
    const data = await apiFetch(REST2_URL + '?resource=affectations');
    rows = data.data || [];
    if (data.count !== undefined) document.getElementById('stat-aff').textContent = data.count;
  }
  const tbody = document.querySelector('#table-aff tbody');
  if (!rows.length) { tbody.innerHTML = '<tr><td colspan="7" class="empty">Aucune affectation</td></tr>'; return; }
  tbody.innerHTML = rows.map(r => `
    <tr>
      <td>${r.id}</td>
      <td class="mono">${r.matricule}</td>
      <td>${r.poste_titre || r.poste_id}</td>
      <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${r.ministere_nom || r.ministere_id}</td>
      <td>${pill(r.type_affectation)}</td>
      <td>${r.date_debut}</td>
      <td><button class="btn btn-danger btn-sm" onclick="supprimerAffectation(${r.id})">Suppr.</button></td>
    </tr>
  `).join('');
}

// ============================================================
//  INITIALISATION
// ============================================================
window.addEventListener('DOMContentLoaded', () => {
  soapGetAll();
  loadCongesTable();
  loadAffectationsTable();
  // Mise à jour stats REST2
  apiFetch(REST2_URL + '?resource=affectations').then(d => {
    if (d.count !== undefined) document.getElementById('stat-aff').textContent = d.count;
  });
});
</script>
</body>
</html>
