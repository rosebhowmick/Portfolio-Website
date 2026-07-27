/* ============================================================
   ROSE BHOWMICK PORTFOLIO — shared interactions
   ============================================================ */

/* ---------- Toasts (used on every page) ---------- */
function showToast(message, type = 'success'){
  const stack = document.getElementById('toast-stack');
  if(!stack) return;
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<span class="dot"></span><span>${message}</span>`;
  stack.appendChild(t);
  requestAnimationFrame(()=> t.classList.add('show'));
  setTimeout(()=>{
    t.classList.remove('show');
    setTimeout(()=> t.remove(), 400);
  }, 3200);
}

/* ---------- Visit tracking (silent — only works once the PHP backend is set up) ---------- */
(function trackVisit(){
  const page = window.location.pathname.split('/').pop() || 'index.html';
  const inPhpFolder = window.location.pathname.includes('/php/');
  const trackUrl = inPhpFolder ? 'track-visit.php' : 'php/track-visit.php';
  fetch(trackUrl, {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'page=' + encodeURIComponent(page)
  }).catch(()=>{ /* silently ignore — e.g. opened as a static file with no PHP server running */ });
})();

/* ---------- Loader ---------- */
window.addEventListener('load', ()=>{
  const loader = document.getElementById('loader');
  if(loader){ setTimeout(()=> loader.classList.add('hidden'), 500); }
});

/* ---------- Theme toggle (persists via localStorage) ---------- */
(function themeInit(){
  const saved = localStorage.getItem('portfolio-theme');
  if(saved) document.body.setAttribute('data-theme', saved);
  const btn = document.getElementById('themeToggle');
  if(btn){
    btn.addEventListener('click', ()=>{
      const now = document.body.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      document.body.setAttribute('data-theme', now);
      localStorage.setItem('portfolio-theme', now);
      btn.textContent = now === 'light' ? '◑' : '◐';
    });
    btn.textContent = document.body.getAttribute('data-theme') === 'light' ? '◑' : '◐';
  }
})();

/* ---------- Custom cursor ---------- */
(function cursorInit(){
  const dot = document.querySelector('.cursor-dot');
  const ring = document.querySelector('.cursor-ring');
  if(!dot || !ring) return;
  let rx=0, ry=0, mx=0, my=0;
  window.addEventListener('mousemove', e=>{
    dot.style.left = e.clientX+'px'; dot.style.top = e.clientY+'px';
    mx = e.clientX; my = e.clientY;
  });
  (function loop(){
    rx += (mx-rx)*0.18; ry += (my-ry)*0.18;
    ring.style.left = rx+'px'; ring.style.top = ry+'px';
    requestAnimationFrame(loop);
  })();
  document.querySelectorAll('a, button, .pcard, input, textarea').forEach(el=>{
    el.addEventListener('mouseenter', ()=> ring.classList.add('active'));
    el.addEventListener('mouseleave', ()=> ring.classList.remove('active'));
  });
})();

/* ---------- Sticky nav + mobile menu ---------- */
(function navInit(){
  const nav = document.getElementById('siteNav');
  if(nav){
    window.addEventListener('scroll', ()=>{
      nav.classList.toggle('scrolled', window.scrollY > 40);
    });
  }
  const burger = document.getElementById('hamburger');
  const links = document.getElementById('navLinks');
  if(burger && links){
    burger.addEventListener('click', ()=>{
      burger.classList.toggle('open');
      links.classList.toggle('open');
    });
    links.querySelectorAll('a').forEach(a=> a.addEventListener('click', ()=>{
      burger.classList.remove('open'); links.classList.remove('open');
    }));
  }
})();

/* ---------- Typing animation for hero role ---------- */
(function typeInit(){
  const el = document.getElementById('roleText');
  if(!el) return;
  const roles = ['CSE Undergraduate', 'Frontend Developer', 'Aspiring Full-Stack Engineer', 'AI & Data Enthusiast'];
  let r=0, c=0, deleting=false;
  function tick(){
    const word = roles[r];
    el.textContent = deleting ? word.slice(0, c--) : word.slice(0, c++);
    if(!deleting && c === word.length+1){ deleting = true; setTimeout(tick, 1200); return; }
    if(deleting && c === -1){ deleting = false; r = (r+1)%roles.length; c = 0; }
    setTimeout(tick, deleting ? 35 : 65);
  }
  tick();
})();

/* ---------- Scroll reveal + skill bars + counters ---------- */
(function revealInit(){
  const items = document.querySelectorAll('.reveal');
  const bars = document.querySelectorAll('.skill-fill');
  const counters = document.querySelectorAll('[data-count]');
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        entry.target.classList.add('in');
        if(entry.target.classList.contains('skill-row')){
          const fill = entry.target.querySelector('.skill-fill');
          if(fill) fill.style.width = fill.dataset.fill + '%';
        }
        io.unobserve(entry.target);
      }
    });
  }, {threshold:0.15});
  items.forEach(i=> io.observe(i));

  document.querySelectorAll('.skill-row').forEach(row=>{
    row.classList.add('reveal');
    io.observe(row);
  });

  const cio = new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        const el = entry.target;
        const target = parseInt(el.dataset.count, 10);
        let cur = 0;
        const step = Math.max(1, Math.round(target/40));
        const t = setInterval(()=>{
          cur += step;
          if(cur >= target){ cur = target; clearInterval(t); }
          el.textContent = cur;
        }, 30);
        cio.unobserve(el);
      }
    });
  }, {threshold:0.4});
  counters.forEach(c=> cio.observe(c));
})();

/* ---------- Project filter + search ---------- */
(function projectsInit(){
  const grid = document.getElementById('projectGrid');
  if(!grid) return;
  const cards = [...grid.querySelectorAll('.pcard')];
  const buttons = document.querySelectorAll('.filter-btn');
  const search = document.getElementById('projectSearch');
  let activeFilter = 'all';

  function apply(){
    const q = (search?.value || '').toLowerCase().trim();
    cards.forEach(card=>{
      const cat = card.dataset.cat;
      const name = card.dataset.name;
      const matchesFilter = activeFilter === 'all' || cat.includes(activeFilter);
      const matchesSearch = !q || name.includes(q);
      card.classList.toggle('hide', !(matchesFilter && matchesSearch));
    });
  }
  buttons.forEach(btn=>{
    btn.addEventListener('click', ()=>{
      buttons.forEach(b=> b.classList.remove('active'));
      btn.classList.add('active');
      activeFilter = btn.dataset.filter;
      apply();
    });
  });
  search?.addEventListener('input', apply);

  /* 3D tilt */
  cards.forEach(card=>{
    card.addEventListener('mousemove', (e)=>{
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left, y = e.clientY - rect.top;
      const rx = ((y/rect.height)-0.5) * -8;
      const ry = ((x/rect.width)-0.5) * 8;
      card.style.transform = `rotateX(${rx}deg) rotateY(${ry}deg) translateZ(0)`;
      card.style.setProperty('--mx', x+'px');
      card.style.setProperty('--my', y+'px');
    });
    card.addEventListener('mouseleave', ()=>{ card.style.transform = 'rotateX(0) rotateY(0)'; });
  });
})();

/* ---------- Resume "download" button ---------- */
(function resumeDownload(){
  const btn = document.getElementById('downloadBtn');
  if(!btn) return;
  btn.addEventListener('click', ()=>{
    if(btn.classList.contains('downloading')) return;
    btn.classList.add('downloading');
    const fill = btn.querySelector('.dl-fill');
    const label = btn.querySelector('.btn-label');
    label.textContent = 'Preparing PDF…';
    fill.style.width = '100%';
    setTimeout(()=>{
      label.textContent = 'Downloaded ✓';
      showToast('Opening resume — use your browser\u2019s Print → Save as PDF.', 'success');
      window.open('resume.html?print=1', '_blank');
      setTimeout(()=>{
        btn.classList.remove('downloading');
        fill.style.width = '0';
        label.textContent = 'Download PDF ↓';
      }, 1600);
    }, 900);
  });
})();

/* ---------- Contact form validation ---------- */
(function contactInit(){
  const form = document.getElementById('contactForm');
  if(!form) return;
  form.addEventListener('submit', (e)=>{
    e.preventDefault();
    let valid = true;
    const name = form.querySelector('[name=name]');
    const email = form.querySelector('[name=email]');
    const message = form.querySelector('[name=message]');
    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    [ [name, name.value.trim().length > 1],
      [email, emailRe.test(email.value.trim())],
      [message, message.value.trim().length > 4] ].forEach(([field, ok])=>{
        const wrap = field.closest('.field');
        wrap.classList.toggle('error', !ok);
        if(!ok){ valid = false; wrap.classList.remove('shake'); void wrap.offsetWidth; wrap.classList.add('shake'); }
      });

    if(!valid){ showToast('Please fix the highlighted fields.', 'error'); return; }

    const submitBtn = document.getElementById('contactSubmit');
    submitBtn.classList.add('loading');

    const formData = new FormData(form);
    fetch('php/contact-handler.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        submitBtn.classList.remove('loading');
        if(data.success){
          form.reset();
          showToast('Message sent — thank you!', 'success');
        } else {
          showToast(data.error || 'Something went wrong. Please try again.', 'error');
        }
      })
      .catch(()=>{
        submitBtn.classList.remove('loading');
        showToast('Could not reach the server. Is the PHP backend running?', 'error');
      });
  });
})();
