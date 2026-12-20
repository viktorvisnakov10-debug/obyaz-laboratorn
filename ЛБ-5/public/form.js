const f=document.querySelector('form');
const key=new URLSearchParams(location.search).get('event');
if([...f.event.options].some(o=>o.value===key)) f.event.value=key;
f.date.min=new Intl.DateTimeFormat('sv-SE',{timeZone:'Europe/Moscow'}).format(new Date());
if(location.protocol==='file:'){
 document.querySelector('#info').textContent='Для отправки заявки откройте сайт через Запустить.cmd';
 f.querySelector('button').disabled=true;
}
