
(() => {
 'use strict';
 const root=document.documentElement;
 const key='portfolio.hud.v1';
 const themes=['original','arcane','eclipse'];
 const quests=[
  ['start','Primeiro acesso','Inicie a exploração.'],
  ['projects','Explorador','Visite os projetos.'],
  ['about','Arsenal','Conheça as competências.'],
  ['journey','Nova jornada','Explore a trajetória.'],
  ['contact','Conexão','Encontre os canais de contato.'],
  ['secret','Código secreto','Descubra o comando secreto no terminal.']
 ];
 let state={theme:'original',done:[]};
 try {
  const saved=JSON.parse(localStorage.getItem(key)||'null');
  if(saved && themes.includes(saved.theme) && Array.isArray(saved.done)) state={theme:saved.theme,done:quests.map(q=>q[0]).filter(id=>saved.done.includes(id))};
 } catch {}
 const save=()=>{try{localStorage.setItem(key,JSON.stringify(state));}catch{}};
 root.dataset.hudTheme=state.theme;
 document.addEventListener('DOMContentLoaded',()=>{
  const stage=document.querySelector('.creative-stage');
  const home=!!stage;
  let toastTimer;
  const toast=document.createElement('div');
  toast.className='hud-toast';toast.hidden=true;toast.setAttribute('role','status');document.body.append(toast);
  const notify=message=>{clearTimeout(toastTimer);toast.textContent=message;toast.hidden=false;toastTimer=setTimeout(()=>{toast.hidden=true;},3200);};
  const profile=document.createElement('div');
  profile.className='hud-profile';
  profile.innerHTML='<span class="hud-avatar"><img src="assets/img/fabio-campaign.webp" width="96" height="132" alt="Avatar ilustrado de Fabio"></span><div><small>PLAYER / 01</small><strong>Fabio</strong><small>DEV / GAME CREATOR</small></div><div class="hud-meter"><label for="hud-progress"><span>MISSÕES / EXPLORAÇÃO</span><span id="hud-count"></span></label><progress id="hud-progress" max="6" value="0"></progress></div>';
  if(home) stage.prepend(profile);
  const dialog=document.createElement('dialog');dialog.className='hud-dialog';dialog.setAttribute('aria-labelledby','hud-dialog-title');
  dialog.innerHTML='<header><h2 id="hud-dialog-title">Painel de exploração</h2><button type="button" class="hud-tool hud-close" aria-label="Fechar painel">✕</button></header><div id="hud-settings"><p>Escolha seu tema e descubra as conquistas do portfólio. Seu progresso fica salvo neste navegador.</p><div class="hud-theme-options" role="group" aria-label="Tema visual"><button class="hud-tool" data-theme="original">Original</button><button class="hud-tool" data-theme="arcane">Arcano</button><button class="hud-tool" data-theme="eclipse">Eclipse</button></div><h3>Conquistas</h3><ul class="hud-quests"></ul><button class="hud-tool" type="button" id="hud-reset">Reiniciar exploração</button></div><div class="hud-terminal" hidden><p>Terminal interativo local. Digite help para os comandos.</p><pre aria-live="polite" id="hud-output">FABIO OS / pronto.</pre><form><label for="hud-command" class="sr-only">Comando</label><input id="hud-command" placeholder="help" autocomplete="off" maxlength="80"><button class="hud-tool" type="submit">Executar</button></form></div>';
  document.body.append(dialog);
  const render=()=>{
   const progress=document.getElementById('hud-progress');
   if(progress){progress.value=state.done.length;document.getElementById('hud-count').textContent=state.done.length+'/6';}
   const list=dialog.querySelector('.hud-quests');list.replaceChildren();
   for(const [id,title,description] of quests){const li=document.createElement('li');const done=state.done.includes(id);li.dataset.done=String(done);li.textContent=(done?'✓ ':'◇ ')+title+' — '+description;list.append(li);}
   dialog.querySelectorAll('[data-theme]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.theme===state.theme)));
  };
  const unlock=(id,announce=true)=>{if(state.done.includes(id))return;state.done.push(id);save();render();if(announce)notify('Conquista desbloqueada: '+quests.find(q=>q[0]===id)[1]);};
  let opener=null;
  const open=(terminal=false,trigger=null)=>{
   opener=trigger||document.activeElement;
   dialog.querySelector('#hud-settings').hidden=terminal;
   dialog.querySelector('.hud-terminal').hidden=!terminal;
   dialog.querySelector('h2').textContent=terminal?'Terminal / Fabio OS':'Painel de exploração';
   if(typeof dialog.showModal==='function'&&!dialog.open){dialog.showModal();dialog.querySelector(terminal?'input':'.hud-close').focus();}
  };
  dialog.querySelector('.hud-close').addEventListener('click',()=>dialog.close());
  dialog.addEventListener('close',()=>{if(opener instanceof HTMLElement)opener.focus();});
  const controls=document.createElement('div');controls.className='hud-tools';
  controls.innerHTML='<button type="button" class="hud-tool" data-open="quests"><span class="hud-symbol" aria-hidden="true">◇</span> Temas e conquistas</button><button type="button" class="hud-tool" data-open="terminal"><span class="hud-symbol" aria-hidden="true">&gt;_</span> Terminal</button>';
  const host=home?document.querySelector('.hero-copy'):document.querySelector('.site-footer');
  if(host){host.append(controls);controls.querySelectorAll('button').forEach(b=>b.addEventListener('click',()=>open(b.dataset.open==='terminal',b)));}
  const applyTheme=theme=>{if(!themes.includes(theme))return;state.theme=theme;root.dataset.hudTheme=theme;save();render();};
  dialog.querySelectorAll('[data-theme]').forEach(b=>b.addEventListener('click',()=>applyTheme(b.dataset.theme)));
  dialog.querySelector('#hud-reset').addEventListener('click',()=>{state.done=['start'];save();render();notify('Exploração reiniciada.');});
  const output=dialog.querySelector('#hud-output');
  const input=dialog.querySelector('#hud-command');
  dialog.querySelector('form').addEventListener('submit',event=>{
   event.preventDefault();const command=input.value.trim().toLowerCase();input.value='';
   if(!command)return;
   const paths={projects:'projetos',about:'sobre',journey:'experiencia',contact:'contato'};
   if(Object.hasOwn(paths,command)){dialog.close();location.href=(home?'':'index.html')+'#'+paths[command];return;}
   if(command==='clear'){output.textContent='';return;}
   let answer='Comando não encontrado. Digite help.';
   if(command==='help')answer='help · projects · about · journey · contact · theme original/arcane/eclipse · clear\nDica: o eclipse esconde um segredo.';
   else if(command==='darklight'){unlock('secret');answer='Eclipse localizado. A história continua.';}
   else if(command.startsWith('theme ')){const t=command.slice(6);if(themes.includes(t)){applyTheme(t);answer='Tema ativado: '+t;}else answer='Temas disponíveis: original, arcane, eclipse.';}
   output.textContent=(output.textContent+'\n> '+command+'\n'+answer).slice(-5000);output.scrollTop=output.scrollHeight;
  });
  if(home && 'IntersectionObserver' in window){
   const sections={projetos:'projects',sobre:'about',experiencia:'journey',contato:'contact'};
   const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){unlock(sections[entry.target.id]);observer.unobserve(entry.target);}}),{rootMargin:'-15% 0px -25% 0px',threshold:0});
   Object.keys(sections).forEach(id=>{const el=document.getElementById(id);if(el)observer.observe(el);});
  }
  unlock('start',false);render();
 });
})();
