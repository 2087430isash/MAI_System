document.querySelectorAll('.sidebar-nav a').forEach(a=>{if(a.pathname===location.pathname)a.classList.add('active')});

const menu=document.createElement('button');
menu.className='mobile-menu';
menu.setAttribute('aria-label','Open navigation');
menu.innerHTML='<i class="fas fa-bars"></i>';
document.body.prepend(menu);

const overlay=document.createElement('div');
overlay.className='sidebar-overlay';
document.body.append(overlay);

const sidebar=document.querySelector('.sidebar');
function toggleSidebar(open){
  sidebar?.classList.toggle('open',open);
  overlay.classList.toggle('show',open);
  menu.setAttribute('aria-expanded',open?'true':'false');
}
menu.addEventListener('click',()=>toggleSidebar(!sidebar?.classList.contains('open')));
overlay.addEventListener('click',()=>toggleSidebar(false));
document.querySelectorAll('.sidebar-nav a').forEach(a=>a.addEventListener('click',()=>toggleSidebar(false)));