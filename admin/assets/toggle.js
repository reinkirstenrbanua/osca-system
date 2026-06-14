/* ════════════════════════════════════════════════════════════════
   OSCA-CSWDO — Sidebar Toggle + Clock
   Place in: assets/toggle.js
   ════════════════════════════════════════════════════════════════ */

(function(){

  /* ── Clock ──────────────────────────────────────────────────── */
  function updateClock(){
    var el = document.getElementById('liveClock');
    if(!el) return;
    var now = new Date();
    var days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var h = now.getHours(), m = now.getMinutes(), s = now.getSeconds();
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    var pad = function(n){ return n < 10 ? '0'+n : n; };
    el.textContent = days[now.getDay()]+', '+months[now.getMonth()]+' '+now.getDate()+' '+now.getFullYear()+
      ' — '+pad(h)+':'+pad(m)+':'+pad(s)+' '+ampm;
  }
  setInterval(updateClock, 1000);

  /* ── Sidebar Collapse ───────────────────────────────────────── */
  var SIDEBAR_WIDTH = '240px';
  var _collapsed = false;

  /* Inject collapse CSS once */
  var style = document.createElement('style');
  style.textContent = [
    '#sidebar{transition:transform .28s cubic-bezier(.4,0,.2,1),width .28s cubic-bezier(.4,0,.2,1);}',
    '#sidebar.collapsed{transform:translateX(-'+SIDEBAR_WIDTH+')!important;}',
    '#mainContent{transition:margin-left .28s cubic-bezier(.4,0,.2,1);}',
    '#mainContent.expanded{margin-left:0!important;}',
    /* Burger lines */
    '.burger-bar{display:block;width:20px;height:2px;background:currentColor;border-radius:2px;transition:transform .2s,opacity .2s;}',
    '.burger-btn.is-open .burger-bar:nth-child(1){transform:translateY(6px) rotate(45deg);}',
    '.burger-btn.is-open .burger-bar:nth-child(2){opacity:0;}',
    '.burger-btn.is-open .burger-bar:nth-child(3){transform:translateY(-6px) rotate(-45deg);}',
  ].join('');
  document.head.appendChild(style);

  function wireToggle(){
    /* Find or create the burger button */
    var btn = document.getElementById('sidebarToggle');
    if(!btn){
      /* Create one and prepend to header strip */
      btn = document.createElement('button');
      btn.id = 'sidebarToggle';
      btn.className = 'burger-btn';
      btn.title = 'Toggle Sidebar';
      btn.style.cssText = 'display:flex;flex-direction:column;justify-content:center;gap:4px;'+
        'background:none;border:none;cursor:pointer;padding:6px;color:#94a3b8;flex-shrink:0;'+
        'margin-right:8px;border-radius:6px;transition:background .15s;';
      btn.innerHTML = '<span class="burger-bar"></span><span class="burger-bar"></span><span class="burger-bar"></span>';
      btn.onmouseenter = function(){ this.style.background='rgba(255,255,255,.08)'; };
      btn.onmouseleave = function(){ this.style.background='none'; };
      /* Try prepending to the header top strip */
      var strip = document.querySelector('.header-strip') ||
                  document.querySelector('[class*="top-strip"]') ||
                  document.querySelector('header > div:first-child') ||
                  document.getElementById('topStrip');
      if(strip){ strip.prepend(btn); }
      else {
        /* Fallback: fixed position top-left */
        btn.style.cssText += 'position:fixed;top:14px;left:14px;z-index:600;'+
          'background:rgba(15,23,42,.7);backdrop-filter:blur(6px);';
        document.body.appendChild(btn);
      }
    }
    btn.addEventListener('click', function(){
      _collapsed = !_collapsed;
      var sidebar = document.getElementById('sidebar') ||
                    document.querySelector('aside') ||
                    document.querySelector('.sidebar') ||
                    document.querySelector('nav[id]');
      var main    = document.getElementById('mainContent');
      if(sidebar){
        sidebar.classList.toggle('collapsed', _collapsed);
      }
      if(main){
        main.classList.toggle('expanded', _collapsed);
      }
      btn.classList.toggle('is-open', _collapsed);
      /* Persist state */
      try{ localStorage.setItem('sidebarCollapsed', _collapsed ? '1' : '0'); }catch(e){}
    });
    /* Restore last state */
    try{
      if(localStorage.getItem('sidebarCollapsed') === '1'){
        btn.click();
      }
    }catch(e){}
  }

  /* Run after DOM ready */
  if(document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', function(){ updateClock(); wireToggle(); });
  } else {
    updateClock();
    wireToggle();
  }

})();