/* OPTINOV — interactions du site public (sans dépendance) */
(function () {
  'use strict';
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var suivre = function (evt, data) { window.dataLayer = window.dataLayer || []; data = data || {}; data.event = evt; window.dataLayer.push(data); };

  /* ---------- Menu principal (mobile) et sous-menu Services ---------- */
  var header = document.querySelector('.header');
  if (header) {
    var burger = header.querySelector('.burger');
    var voile = header.querySelector('.nav-voile');
    var basculer = function (ouvrir) {
      header.setAttribute('data-menu', ouvrir ? 'open' : 'closed');
      if (burger) burger.setAttribute('aria-expanded', String(ouvrir));
      if (voile) voile.hidden = !ouvrir;
      document.body.style.overflow = ouvrir ? 'hidden' : '';
    };
    if (burger) burger.addEventListener('click', function () { basculer(header.getAttribute('data-menu') !== 'open'); });
    if (voile) voile.addEventListener('click', function () { basculer(false); });
    $$('.nav a', header).forEach(function (a) { a.addEventListener('click', function () { basculer(false); }); });
    $$('.has-sub', header).forEach(function (li) {
      var btn = li.querySelector('button');
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var ouvert = li.getAttribute('data-open') === 'true';
        li.setAttribute('data-open', String(!ouvert));
        btn.setAttribute('aria-expanded', String(!ouvert));
      });
    });
    document.addEventListener('click', function (e) {
      $$('.has-sub[data-open="true"]').forEach(function (li) {
        if (!li.contains(e.target)) { li.setAttribute('data-open', 'false'); li.querySelector('button').setAttribute('aria-expanded', 'false'); }
      });
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') basculer(false); });
  }

  /* ---------- Accordéons (FAQ) ---------- */
  // Une seule réponse ouverte à la fois par bloc, comme sur le site d'origine.
  $$('.accordion').forEach(function (acc) {
    var boutons = $$('.accordion__btn', acc);
    boutons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var ouvrir = btn.getAttribute('aria-expanded') !== 'true';
        boutons.forEach(function (b) {
          var actif = ouvrir && b === btn;
          b.setAttribute('aria-expanded', String(actif));
          var panneau = document.getElementById(b.getAttribute('aria-controls'));
          if (panneau) { if (actif) panneau.setAttribute('data-open', ''); else panneau.removeAttribute('data-open'); }
        });
      });
    });
  });

  /* ---------- Barre d'action fixe (mobile, PROS.CARDS) ---------- */
  if (document.querySelector('.sticky-cta')) document.body.classList.add('has-sticky-cta');

  /* ---------- Méthode V.I.S.I.O.N. : frise interactive ---------- */
  $$('.vision').forEach(function (bloc) {
    var noeuds = $$('.vision__node', bloc);
    var cartes = $$('.vision__carte', bloc);
    var detail = bloc.querySelector('.vision__detail');
    if (!detail || noeuds.length !== cartes.length) return;
    var afficher = function (i) {
      var c = cartes[i];
      var desc = $$('p', c).filter(function (p) { return !p.classList.contains('vision__accroche') && !p.classList.contains('vision__resultat'); })[0];
      noeuds.forEach(function (n, j) { n.setAttribute('aria-selected', String(i === j)); n.setAttribute('data-active', String(i === j)); });
      detail.querySelector('.vision__detail-num').textContent = c.querySelector('.vision__lettre').textContent;
      var h3 = detail.querySelector('h3');
      h3.textContent = c.querySelector('h3').textContent + ' — ';
      var span = document.createElement('span');
      span.textContent = c.querySelector('.vision__accroche').textContent;
      h3.appendChild(span);
      var ps = $$('p', detail);
      ps[0].textContent = desc ? desc.textContent : '';
      ps[1].innerHTML = c.querySelector('.vision__resultat').innerHTML;
    };
    noeuds.forEach(function (n, i) {
      n.addEventListener('click', function () { afficher(i); });
      n.addEventListener('keydown', function (e) {
        var k = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (k) { var j = (i + k + noeuds.length) % noeuds.length; noeuds[j].focus(); afficher(j); }
      });
    });
  });

  /* ---------- Onglets (PROS.CARDS) ---------- */
  $$('[role="tablist"].tabs').forEach(function (liste) {
    var onglets = $$('[role="tab"]', liste);
    var activer = function (actif) {
      onglets.forEach(function (o) {
        var sel = o === actif;
        o.setAttribute('aria-selected', String(sel));
        o.tabIndex = sel ? 0 : -1;
        var panneau = document.getElementById(o.getAttribute('aria-controls'));
        if (panneau) panneau.hidden = !sel;
      });
    };
    onglets.forEach(function (o, i) {
      o.addEventListener('click', function () { activer(o); });
      o.addEventListener('keydown', function (e) {
        var k = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (k) { var s = onglets[(i + k + onglets.length) % onglets.length]; s.focus(); activer(s); }
      });
    });
  });

  /* ---------- Apparition au défilement ---------- */
  var aReveler = $$('[data-reveal]');
  if ('IntersectionObserver' in window) {
    var obs = new IntersectionObserver(function (entrees) {
      entrees.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); obs.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    aReveler.forEach(function (el) { obs.observe(el); });
  } else {
    aReveler.forEach(function (el) { el.classList.add('is-in'); });
  }

  /* ---------- Filtre des fonctionnalités PROS.CARDS ---------- */
  $$('[data-filtre-profils]').forEach(function (groupe) {
    var section = groupe.parentNode;
    var cartes = $$('[data-profils]', section);
    var statut = section.querySelector('[data-filtre-statut]');
    var boutons = $$('button', groupe);
    boutons.forEach(function (b) {
      b.addEventListener('click', function () {
        var profil = b.getAttribute('data-profil');
        boutons.forEach(function (autre) { autre.setAttribute('aria-pressed', String(autre === b)); });
        var n = 0;
        cartes.forEach(function (c) {
          var garde = !profil || c.getAttribute('data-profils').split(' ').indexOf(profil) > -1;
          c.hidden = !garde;
          if (garde) n++;
        });
        if (statut) statut.textContent = n + ' fonctionnalités affichées.';
      });
    });
  });

  /* ---------- Bandeau de consentement aux cookies ---------- */
  var CLE = 'optinov_consent';
  var bandeau = document.querySelector('.cookie');
  var lire = function () { try { var v = JSON.parse(localStorage.getItem(CLE)); return v && v.version === 1 ? v : null; } catch (e) { return null; } };
  if (bandeau) {
    var prefs = bandeau.querySelector('.cookie__prefs');
    var btnPerso = bandeau.querySelector('[data-cookies="personnaliser"]');
    var enregistrer = function (choix) {
      var v = { version: 1, date: new Date().toISOString(), necessaires: true, audience: !!choix.audience, marketing: !!choix.marketing };
      try { localStorage.setItem(CLE, JSON.stringify(v)); } catch (e) { /* stockage indisponible */ }
      suivre('consentement_cookies', { mesure_audience: v.audience ? 'granted' : 'denied', marketing: v.marketing ? 'granted' : 'denied' });
      bandeau.removeAttribute('data-open'); basculerPrefs(false);
    };
    var basculerPrefs = function (ouvrir) {
      if (ouvrir) prefs.setAttribute('data-open', ''); else prefs.removeAttribute('data-open');
      btnPerso.setAttribute('aria-expanded', String(ouvrir));
    };
    var ouvrirPrefs = function () {
      var v = lire() || {};
      prefs.querySelector('[name="audience"]').checked = !!v.audience;
      prefs.querySelector('[name="marketing"]').checked = !!v.marketing;
      basculerPrefs(true);
      bandeau.setAttribute('data-open', '');
    };
    if (!lire()) bandeau.setAttribute('data-open', '');
    bandeau.addEventListener('click', function (e) {
      var action = e.target.getAttribute && e.target.getAttribute('data-cookies');
      if (action === 'accepter') enregistrer({ audience: true, marketing: true });
      else if (action === 'refuser') enregistrer({ audience: false, marketing: false });
      else if (action === 'personnaliser') { if (prefs.hasAttribute('data-open')) basculerPrefs(false); else ouvrirPrefs(); }
      else if (action === 'enregistrer') enregistrer({ audience: prefs.querySelector('[name="audience"]').checked, marketing: prefs.querySelector('[name="marketing"]').checked });
    });
    $$('[data-cookies-ouvrir]').forEach(function (b) { b.addEventListener('click', ouvrirPrefs); });
  }

  /* ---------- Formulaires (contact, rappel, devis, newsletter) ---------- */
  var MSG = {
    requis: 'Ce champ est obligatoire.',
    email: 'Merci de saisir une adresse e-mail valide.',
    tel: 'Merci de saisir un numéro de téléphone valide.',
    consentement: 'Vous devez accepter le traitement de vos données pour continuer.',
    echec: "L'envoi n'a pas abouti. Réessayez dans un instant, ou écrivez-nous directement sur WhatsApp."
  };
  var token = (document.querySelector('meta[name="csrf-token"]') || {}).content;

  var marquer = function (champ, message) {
    var bloc = champ.closest('.field') || champ.parentNode;
    var err = bloc.querySelector('.error-msg');
    if (err) err.remove();
    champ.setAttribute('aria-invalid', message ? 'true' : 'false');
    if (message) {
      bloc.setAttribute('data-state', 'error');
      err = document.createElement('p');
      err.className = 'error-msg'; err.setAttribute('role', 'alert'); err.textContent = message;
      bloc.appendChild(err);
    } else {
      bloc.removeAttribute('data-state');
    }
  };

  var verifier = function (form) {
    var erreurs = 0;
    $$('input, select, textarea', form).forEach(function (c) {
      if (!c.name || c.type === 'hidden' || c.name === 'site_web' || form.dataset.formulaire === 'newsletter') return;
      var v = (c.value || '').trim(), m = null;
      if (c.type === 'checkbox') m = c.checked ? null : MSG.consentement;
      else if (c.required && !v) m = MSG.requis;
      else if (c.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) m = MSG.email;
      else if (c.type === 'tel' && v && !/^[+\d][\d\s().-]{6,}$/.test(v)) m = MSG.tel;
      marquer(c, m);
      if (m) erreurs++;
    });
    return erreurs === 0;
  };

  $$('form[data-formulaire]').forEach(function (form) {
    if (form.dataset.formulaire !== 'newsletter') form.noValidate = true;
    var type = form.dataset.formulaire;
    var bouton = form.querySelector('[type="submit"]');
    var libelle = bouton ? bouton.textContent : '';
    var alerte = form.querySelector('[data-alert]');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!verifier(form)) { var inv = form.querySelector('[aria-invalid="true"]'); if (inv) inv.focus(); return; }
      if (type === 'newsletter' && !form.reportValidity()) return;
      if (alerte) alerte.removeAttribute('data-show');
      if (bouton) { bouton.disabled = true; if (type !== 'newsletter') bouton.textContent = "Envoi en cours… (jusqu'à une minute)"; }

      fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' },
        body: new FormData(form)
      }).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (data) { return { statut: r.status, data: data }; });
      }).then(function (res) {
        if (bouton) { bouton.disabled = false; bouton.textContent = libelle; }
        if (res.statut === 422 && res.data.errors) {
          Object.keys(res.data.errors).forEach(function (nom) {
            var c = form.querySelector('[name="' + nom + '"]');
            if (c) marquer(c, res.data.errors[nom][0]);
          });
          return;
        }
        if (res.statut < 200 || res.statut >= 300 || !res.data.ok) throw new Error('HTTP ' + res.statut);
        suivre(bouton && bouton.getAttribute('data-ga') || 'formulaire', { formulaire: type });
        if (type === 'newsletter') {
          form.reset();
          if (alerte) { alerte.className = 'form-alert form-alert--ok'; alerte.textContent = res.data.message; alerte.setAttribute('data-show', ''); }
          return;
        }
        var ok = document.createElement('div');
        ok.className = 'form-alert form-alert--ok'; ok.setAttribute('role', 'status'); ok.setAttribute('data-show', '');
        var fort = document.createElement('strong'); fort.textContent = 'Message bien reçu.';
        ok.appendChild(fort);
        ok.appendChild(document.createTextNode(' ' + res.data.message.replace(/^Message bien reçu\.\s*/, '')));
        form.replaceWith(ok);
      }).catch(function () {
        if (bouton) { bouton.disabled = false; bouton.textContent = libelle; }
        if (!alerte) return;
        alerte.className = 'form-alert form-alert--error';
        alerte.innerHTML = '';
        var fort = document.createElement('strong'); fort.textContent = 'Message non envoyé.';
        alerte.appendChild(fort); alerte.appendChild(document.createTextNode(' ' + MSG.echec));
        alerte.setAttribute('data-show', '');
      });
    });
  });

  /* ---------- Mesure des clics (WhatsApp, appels à l'action) ---------- */
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[data-ga]');
    if (a) suivre(a.getAttribute('data-ga'), { lien: a.getAttribute('href') });
  });
})();
