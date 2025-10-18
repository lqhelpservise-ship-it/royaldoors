(function(){
  'use strict';

  var run = function(){
    var article = document.querySelector('.helpful-article__content');
    var header  = document.querySelector('.helpful-article__header') || document.querySelector('.helpful-article');
    if(!article || !header) return;

    // ===== Progress bar =====
    var progress = document.querySelector('.read-progress');
    if(!progress){
      progress = document.createElement('div');
      progress.className = 'read-progress';
      document.body.appendChild(progress);
    }
    var onScroll = function(){
      var h = document.documentElement, b = document.body;
      var scrolled = (h.scrollTop || b.scrollTop);
      var height   = (h.scrollHeight - h.clientHeight);
      var pct = height ? (scrolled / height) * 100 : 0;
      progress.style.transform = 'scaleX(' + (pct/100) + ')';
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // ===== Table of contents (TOC) =====
    (function(){
      var heads = article.querySelectorAll('h2, h3');
      if(!heads.length) return;

      // Assign IDs if missing
      heads.forEach(function(h, i){ if(!h.id) h.id = 'h-' + (i+1); });

      // Prevent duplicates
      if (document.querySelector('.toc-box')) return;

      var toc = document.createElement('nav');
      toc.className = 'toc-box';
      toc.innerHTML = '<button type="button" class="toc-toggle" aria-expanded="false">Оглавление</button><ul class="toc-list"></ul>';
      var list = toc.querySelector('.toc-list');

      heads.forEach(function(h){
        var li = document.createElement('li');
        li.className = 'lvl-' + h.tagName.toLowerCase();
        var a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent.trim();
        li.appendChild(a);
        list.appendChild(li);
      });

      header.parentNode.insertBefore(toc, header.nextSibling);

      // Smooth scroll with offset
      var OFFSET = 80;
      toc.addEventListener('click', function(e){
        var a = e.target.closest('a[href^="#"]');
        if(!a) return;
        e.preventDefault();
        var id = a.getAttribute('href').slice(1);
        var target = document.getElementById(id);
        if(!target) return;
        var y = target.getBoundingClientRect().top + window.pageYOffset - OFFSET;
        window.scrollTo({ top: y, behavior: 'smooth' });
      });

      // Active link highlight (safe if no IO support)
      try {
        var links = toc.querySelectorAll('a');
        var io = new IntersectionObserver(function(entries){
          entries.forEach(function(ent){
            if(ent.isIntersecting){
              links.forEach(function(l){ l.classList.remove('active'); });
              var el = toc.querySelector('a[href="#' + ent.target.id + '"]');
              if(el) el.classList.add('active');
            }
          });
        }, { rootMargin: '0px 0px -70% 0px', threshold: 0 });
        heads.forEach(function(h){ io.observe(h); });
      } catch (e) { /* no-op */ }

      // Mobile accordion
      var btn = toc.querySelector('.toc-toggle');
      btn.addEventListener('click', function(){
        var exp = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!exp));
        toc.classList.toggle('is-open');
      });
    })();

    // ===== Image effects (alternate fx-1..fx-3) =====
    (function(){
      var imgs = article.querySelectorAll('img');
      if(!imgs.length) return;
      var fx = ['fx-1','fx-2','fx-3'];
      imgs.forEach(function(img, i){
        img.classList.add('is-decor', fx[i % fx.length]);
      });
    })();
  };

  if (document.readyState === 'loading') {
    window.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }
})();