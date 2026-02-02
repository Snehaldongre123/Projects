/* Common helpers used by all demo pages */
const storage = {
  get: (k, fallback)=> {
    try { return JSON.parse(localStorage.getItem(k)) ?? fallback; } catch(e){ return fallback; }
  },
  set: (k, v)=> localStorage.setItem(k, JSON.stringify(v)),
  push: (k, item)=> { const arr = storage.get(k, []); arr.push(item); storage.set(k, arr); return arr; }
};

function formatDateISO(d) {
  if(!d) return '';
  const dt = new Date(d);
  return dt.toISOString().split('T')[0];
}

function navHighlight() {
  const links = document.querySelectorAll('.nav-links a');
  links.forEach(a=>{
    if (a.href === location.href || a.getAttribute('href') === location.pathname.split('/').pop()) {
      a.classList.add('active');
    }
  });
}
window.addEventListener('load', navHighlight);
