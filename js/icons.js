/**
 * Local SVG icons — replaces Material Symbols font for dynamically injected HTML.
 */
(function (global) {
  'use strict';

  var PATHS = global.__EVERGREEN_ICON_PATHS__ || {};

  function pathsFor(name) {
    var p = PATHS[name];
    if (!p) {
      return ['M12 2A10 10 0 1 1 12 22A10 10 0 1 1 12 2', 'M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3', 'M12 17h.01'];
    }
    return Array.isArray(p) ? p : [p];
  }

  function iconSvg(name, extraClass) {
    var cls = ('icon material-symbols-outlined ' + (extraClass || '')).trim();
    var paths = pathsFor(name).map(function (d) {
      return '<path d="' + d + '"></path>';
    }).join('');
    return '<svg class="' + cls + '" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + paths + '</svg>';
  }

  function replaceNode(el) {
    if (!el || el.nodeType !== 1) return;
    var name = (el.textContent || '').trim();
    if (!/^[a-z0-9_]+$/i.test(name)) return;
    var cls = (el.getAttribute('class') || '')
      .replace(/\bmaterial-symbols-outlined\b/g, '')
      .replace(/\bmaterial-icons-round\b/g, '')
      .replace(/\bmaterial-icons\b/g, '')
      .replace(/\s+/g, ' ')
      .trim();
    if (el.tagName && el.tagName.toLowerCase() === 'svg') {
      if (el.querySelector('path')) return;
      var wrapSvg = document.createElement('span');
      wrapSvg.innerHTML = iconSvg(name, cls);
      var restored = wrapSvg.firstChild;
      if (restored) el.innerHTML = restored.innerHTML;
      return;
    }
    var wrap = document.createElement('span');
    wrap.innerHTML = iconSvg(name, cls);
    var svg = wrap.firstChild;
    if (svg && el.parentNode) el.parentNode.replaceChild(svg, el);
  }

  function replaceAll(root) {
    var scope = root || document;
    if (!scope.querySelectorAll) return;
    scope.querySelectorAll('.material-symbols-outlined, .material-icons, .material-icons-round').forEach(replaceNode);
  }

  global.EvergreenIcons = { iconSvg: iconSvg, replaceAll: replaceAll, pathsFor: pathsFor };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { replaceAll(document); });
  } else {
    replaceAll(document);
  }

  if (typeof MutationObserver !== 'undefined') {
    var mo = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        m.addedNodes.forEach(function (n) {
          if (n.nodeType !== 1) return;
          if (n.matches && (n.matches('.material-symbols-outlined') || n.matches('.material-icons') || n.matches('.material-icons-round'))) {
            replaceNode(n);
          } else if (n.querySelectorAll) {
            replaceAll(n);
          }
        });
      });
    });
    mo.observe(document.documentElement, { childList: true, subtree: true });
  }
})(typeof window !== 'undefined' ? window : this);
