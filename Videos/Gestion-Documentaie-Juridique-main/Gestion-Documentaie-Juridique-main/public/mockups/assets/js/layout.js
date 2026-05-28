/* Shared sidebar + topbar injector for GED Juridique mockups.
   Each page sets <body data-role="..." data-active="..."> */

const ROLES = {
  admin: {
    name: 'Administrateur',
    user: { initials: 'AD', name: 'Adam Drissi', role: 'Super Admin' },
    nav: [
      { sec: 'Pilotage' },
      { id: 'command-center', label: 'Command Center', icon: 'gauge-circle', href: '../admin/command-center.html' },
      { id: 'explorer',       label: 'Explorateur Global', icon: 'database',     href: '../admin/explorer.html' },
      { id: 'org-chart',      label: 'Organigramme & Users', icon: 'users-round', href: '../admin/org-chart.html' },
      { sec: 'Système' },
      { id: 'settings',       label: 'Paramètres', icon: 'settings-2', href: '#' },
      { id: 'security',       label: 'Sécurité',   icon: 'shield-check', href: '#' }
    ]
  },
  saisie: {
    name: 'Gestionnaire de Saisie',
    user: { initials: 'NB', name: 'Nora Benali', role: 'Saisie' },
    nav: [
      { sec: 'Productivité' },
      { id: 'dashboard', label: 'Mes Statistiques', icon: 'activity', href: '../saisie/dashboard.html' },
      { id: 'upload',    label: 'Mass Upload',      icon: 'upload-cloud', href: '../saisie/upload.html' },
      { id: 'drafts',    label: 'Brouillons & Saisies', icon: 'file-stack', href: '../saisie/drafts.html' },
      { sec: 'Outils' },
      { id: 'scan', label: 'OCR & Scan', icon: 'scan-line', href: '#' }
    ]
  },
  juridique: {
    name: 'Responsable Juridique',
    user: { initials: 'YT', name: 'Youssef Taleb', role: 'Juridique' },
    nav: [
      { sec: 'Workflow' },
      { id: 'kanban',   label: 'Kanban Validation', icon: 'kanban-square', href: '../juridique/kanban.html' },
      { id: 'review',   label: 'Laboratoire Révision', icon: 'flask-conical', href: '../juridique/review-lab.html' },
      { id: 'calendar', label: 'Calendrier Juridique', icon: 'calendar-days', href: '../juridique/calendar.html' },
      { sec: 'Bibliothèque' },
      { id: 'contracts', label: 'Contrats actifs', icon: 'file-signature', href: '#' }
    ]
  },
  archiviste: {
    name: 'Archiviste',
    user: { initials: 'SK', name: 'Salma Kettani', role: 'Archiviste' },
    nav: [
      { sec: 'Coffre-fort' },
      { id: 'vault',     label: 'Le Vault', icon: 'folder-lock', href: '../archiviste/vault.html' },
      { id: 'retention', label: 'Plan de Rétention', icon: 'timer', href: '../archiviste/retention.html' },
      { id: 'sealing',   label: 'Salle de Scellement', icon: 'shield-plus', href: '../archiviste/sealing.html' },
      { sec: 'Index' },
      { id: 'classify',  label: 'Classification', icon: 'list-tree', href: '#' }
    ]
  },
  audit: {
    name: 'Auditeur',
    user: { initials: 'OL', name: 'Omar Lahlou', role: 'Auditeur' },
    nav: [
      { sec: 'Conformité' },
      { id: 'security', label: 'Security Dashboard', icon: 'shield-alert', href: '../audit/security.html' },
      { id: 'trail',    label: 'Live Audit Trail',   icon: 'terminal',     href: '../audit/audit-trail.html' },
      { id: 'reports',  label: 'Générateur Rapports', icon: 'file-output', href: '../audit/reports.html' },
      { sec: 'Investigations' },
      { id: 'cases', label: 'Mes Investigations', icon: 'search-check', href: '#' }
    ]
  },
  client: {
    name: 'Client / Consultant',
    user: { initials: 'CV', name: 'Cabinet Veridia', role: 'Client Premium' },
    nav: [
      { sec: 'Mon espace' },
      { id: 'portal',   label: 'Portail Premium', icon: 'crown', href: '../client/portal.html' },
      { id: 'gallery',  label: 'Mes Dossiers',    icon: 'gallery-vertical-end', href: '../client/gallery.html' },
      { id: 'timeline', label: 'Suivi Temps Réel', icon: 'milestone', href: '../client/timeline.html' },
      { sec: 'Support' },
      { id: 'contact', label: 'Mon Conseiller', icon: 'headset', href: '#' }
    ]
  }
};

function buildLayout() {
  const role = document.body.dataset.role;
  const activeId = document.body.dataset.active;
  const cfg = ROLES[role];
  if (!cfg) return;

  // Sidebar
  const navHtml = cfg.nav.map(item => {
    if (item.sec) return `<div class="nav-section">${item.sec}</div>`;
    return `<a class="nav-item ${item.id===activeId?'active':''}" href="${item.href}">
              <i data-lucide="${item.icon}"></i><span>${item.label}</span>
            </a>`;
  }).join('');

  const sidebar = `
    <aside class="sidebar">
      <div class="brand">
        <div class="logo">⚖</div>
        <div>
          <div class="name">Lex&shy;Vault</div>
          <div class="tag">GED · Juridique</div>
        </div>
      </div>
      <div class="role-pill">
        <span class="dot"></span>
        <div>
          <div style="font-weight:600;color:#fff">${cfg.name}</div>
          <div style="color:rgba(255,255,255,.55);font-size:10.5px;letter-spacing:.6px;text-transform:uppercase">Session active</div>
        </div>
      </div>
      <nav>${navHtml}</nav>
      <div class="footer-card">
        <div style="display:flex;align-items:center;gap:8px;color:#fff;font-weight:600;margin-bottom:4px">
          <i data-lucide="life-buoy" style="width:14px;height:14px"></i> Support 24/7
        </div>
        <div>+212 5 22 00 00 00<br>support@lexvault.ma</div>
      </div>
    </aside>`;

  const topbar = `
    <header class="topbar">
      <div class="omnisearch">
        <i data-lucide="search" class="search-ic" style="width:16px;height:16px"></i>
        <input placeholder="Omnisearch — Rechercher un document, un contrat, un dossier, un hash…" />
        <span class="kbd">⌘ K</span>
      </div>
      <div class="top-actions">
        <button class="icon-btn" title="Aide"><i data-lucide="help-circle"></i></button>
        <button class="icon-btn" title="Notifications"><i data-lucide="bell"></i><span class="badge-dot"></span></button>
        <button class="icon-btn" title="Messages"><i data-lucide="mail"></i></button>
        <div class="profile-chip">
          <div class="avatar">${cfg.user.initials}</div>
          <div>
            <div class="name">${cfg.user.name}</div>
            <div class="role">${cfg.user.role}</div>
          </div>
          <i data-lucide="chevron-down" style="width:14px;height:14px;color:var(--slate-500);margin-left:4px"></i>
        </div>
      </div>
    </header>`;

  document.body.insertAdjacentHTML('afterbegin', `<div class="app-shell">${sidebar}<div class="main">${topbar}<div id="page" class="page"></div></div></div>`);

  // move existing page content into #page
  const tpl = document.getElementById('page-content');
  if (tpl) document.getElementById('page').innerHTML = tpl.innerHTML;

  if (window.lucide) window.lucide.createIcons();
}

document.addEventListener('DOMContentLoaded', buildLayout);
