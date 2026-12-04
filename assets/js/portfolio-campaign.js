
document.addEventListener('DOMContentLoaded',()=>{
 const input=document.getElementById('campaign-query');
 const cards=[...document.querySelectorAll('.projects-grid .project-card')];
 if(!input||!cards.length)return;
 const normalize=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().trim();
 const data=cards.map(card=>({card,text:normalize(card.textContent)}));
 const filters=[...document.querySelectorAll('[data-filter]')];
 const archive=document.querySelector('.projects-archive-heading');
 const count=document.getElementById('campaign-count');
 const status=document.getElementById('filter-status');
 const grid=document.querySelector('.projects-grid');
 function update(){
  const words=normalize(input.value).split(/\s+/).filter(Boolean);
  const filter=filters.find(b=>b.getAttribute('aria-pressed')==='true')?.dataset.filter||'all';
  for(const item of data)item.card.hidden=(filter!=='all'&&item.card.dataset.status!==filter)||!words.every(word=>item.text.includes(word));
  const visible=cards.filter(c=>!c.hidden);
  if(archive)archive.hidden=!visible.some(c=>c.classList.contains('project-compact'));
  if(count)count.textContent=String(visible.length).padStart(2,'0')+' / '+String(cards.length).padStart(2,'0');
  if(status)status.textContent=visible.length+' de '+cards.length+' projetos exibidos.';
  document.querySelector('.campaign-empty').hidden=visible.length!==0;
  grid?.classList.toggle('is-filtered',filter!=='all'||words.length>0);
 }
 input.addEventListener('input',update);
 filters.forEach(b=>b.addEventListener('click',update));
 update();
});
