'use strict';
const $ = (id) => document.getElementById(id);
const state = {context:null, plan:null, connected:false, running:false, stop:false, mode:'live', busy:0};
let draftTimer=null,pendingDraft=Promise.resolve();
let draftRevision=0,unsavedDraft=false;
const labels = {ready:'Готово',saved:'Сохранено',existing:'Уже есть',blocked:'Недоступно',unknown:'Не подтверждено',omitted:'Исключено',error:'Ошибка',auth_required:'Нужна сессия МЭШ'};
function notice(text,kind='error') { const n=$('notice');n.textContent=text;n.className='notice'+(kind==='error'?'':' '+kind);n.hidden=!text; }
async function request(action,data={}) {
  let response;
  try { response=await fetch('api.php',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':document.querySelector('meta[name=csrf-token]').content},body:JSON.stringify({action,...data}),credentials:'same-origin'}); }
  catch { throw new Error('Нет связи с PHP-сервером. Если отправлялась оценка, проверьте её в журнале перед продолжением.'); }
  let result;
  try {result=await response.json();}catch {throw new Error('Сервер вернул не JSON. Проверьте PHP в Apache и обновите страницу.');}
  if(!result.ok){if(result.auth_expired)setConnected({connected:false});throw new Error(result.error || 'Ошибка сервера');}
  return result.data;
}
async function busy(button,fn) {
  if(state.running || state.busy)return;
  state.busy++;const original=button.textContent;button.disabled=true;button.textContent='Подождите…';notice('');
  try {await fn();}catch(e){notice(e.message);}finally{state.busy--;button.disabled=false;button.textContent=original;}
}
function el(tag,text,className) {const n=document.createElement(tag);if(text!==undefined)n.textContent=text;if(className)n.className=className;return n;}
function select(options,value,className) {const s=el('select',undefined,className);for(const [id,text] of options){const o=el('option',text);o.value=id;s.append(o);}s.value=String(value);return s;}
function setConnected(data) {
  if(data.app_authorized!==undefined){$('appLogin').hidden=!!data.app_authorized;$('application').hidden=!data.app_authorized;}
  if(data.has_plan!==undefined)$('restoreBanner').hidden=!data.has_plan;
  if(data.pause_ms!==undefined)state.pauseMs=data.pause_ms;
  state.connected=!!data.connected;$('sessionBadge').textContent=data.connected?`Подключено · ${data.teacher || 'Преподаватель'}`:'Сессия не подключена';$('sessionBadge').className='badge'+(data.connected?' green':'');
  $('connectedInfo').hidden=!data.connected;$('teacherName').textContent=data.connected?`✓ ${data.teacher} · профиль ${data.teacher_id}`:'';
  if(data.teacher_id)$('teacherId').value=data.teacher_id;
  if(data.year_id)$('yearId').value=data.year_id;
  if(data.years){$('yearOptions').replaceChildren(...data.years.map(y=>{const o=el('option');o.value=y.id;o.label=y.name;return o;}));}
}
$('connectForm').addEventListener('submit',e=>{e.preventDefault();busy($('connectBtn'),async()=>{
  const data=await request('connect',{source:$('authSource').value,teacher_id:$('teacherId').value.trim()});
  $('authSource').value='';setConnected(data);setMode('live');
  if(data.has_plan)await restore();else clearWorkspace();
  notice(data.has_plan?'Сессия обновлена, план восстановлен. Выполните сверку перед продолжением.':'Сессия подключена. Укажите журнал и период.','success');
});});
$('disconnectBtn').addEventListener('click',()=>busy($('disconnectBtn'),async()=>{const data=await request('disconnect');setConnected(data);notice('Доступ к МЭШ отключён. План сохранён для восстановления.','success');}));
$('checkAuthBtn').addEventListener('click',()=>busy($('checkAuthBtn'),async()=>{setConnected(await request('check_auth'));notice('Сессия МЭШ действительна.','success');}));
$('appLoginForm').addEventListener('submit',e=>{e.preventDefault();busy($('appLoginBtn'),async()=>{await request('login',{password:$('appPassword').value});$('appPassword').value='';setConnected(await request('status'));notice('Вход выполнен.','success');});});
$('logoutBtn').addEventListener('click',()=>busy($('logoutBtn'),async()=>{clearTimeout(draftTimer);await pendingDraft;await request('logout');clearWorkspace();setConnected(await request('status'));notice('Сессия МЭШ удалена. План останется доступен в этом браузере после входа.','success');}));
$('diagnosticsBtn').addEventListener('click',()=>busy($('diagnosticsBtn'),async()=>{const d=await request('diagnostics');notice(`Версия ${d.version} · PHP ${d.php}\ncURL: ${d.curl?'OK':'нет'} · Sodium: ${d.sodium?'OK':'нет'} · Приватное хранилище: ${d.storage?'OK':'ошибка'}\nHTTPS: ${d.https?'да':'нет'} · Доступ: ${d.local?'локальный':'удалённый'}\nОчередь: ${d.queue}\nИнтервал записи: ${d.pause_ms} мс`, 'neutral');}));
function showRestored(data){renderContext(data.context);setMode(data.context.mode);state.plan=data.plan;if(state.plan){renderPlan();lockControls(false);$('saveStatus').textContent='План восстановлен с сервера. Перед продолжением выполните сверку.';}$('restoreBanner').hidden=true;}
async function restore(){showRestored(await request('resume'));}
$('restoreBtn').addEventListener('click',()=>busy($('restoreBtn'),restore));
$('historyBtn').addEventListener('click',()=>busy($('historyBtn'),async()=>{await flushDraft();const jobs=await request('history');$('historyList').replaceChildren();for(const job of jobs){const row=el('p');const btn=el('button',`${job.mode==='demo'?'Демо · ':''}${job.group} · ${new Date(job.date*1000).toLocaleString('ru-RU')} · сохранено ${job.counts.saved||0}`,'button secondary history-item');btn.addEventListener('click',()=>busy(btn,async()=>{showRestored(await request('restore_job',{plan_id:job.id}));$('historyDialog').close();}));row.append(btn);$('historyList').append(row);}if(!jobs.length)$('historyList').append(el('p','Пока нет сохранённых планов.'));$('historyDialog').showModal();}));
$('closeHistoryBtn').addEventListener('click',()=>$('historyDialog').close());
$('reconcileBtn').addEventListener('click',()=>busy($('reconcileBtn'),async()=>{await flushDraft();const data=await request('reconcile',{plan_id:state.plan.id});state.plan=data.plan;renderPlan();lockControls(false);notice('Сверка завершена. Неопределённые операции не отправляются повторно автоматически.','success');}));
function scheduleDraft(){unsavedDraft=true;draftRevision++;clearTimeout(draftTimer);draftTimer=setTimeout(()=>{draftTimer=null;pendingDraft=saveDraft();},600);}
async function saveDraft(){if(!state.plan||state.plan.frozen||state.running)return;const revision=draftRevision,planId=state.plan.id;try{await request('edit',{plan_id:planId,edits:edits()});if(state.plan?.id===planId){if(revision===draftRevision)unsavedDraft=false;$('saveStatus').textContent='Черновик сохранён на сервере. В МЭШ ничего не отправлено.';}}catch(e){if(state.plan?.id===planId)notice('Черновик не сохранён: '+e.message);}}
async function flushDraft(){clearTimeout(draftTimer);await pendingDraft;if(state.plan&&!state.plan.frozen)await saveDraft();}
function setMode(mode) {state.mode=mode;$('modeBadge').textContent=mode==='demo'?'Демонстрация · без записи в МЭШ':'Работа с МЭШ';$('modeBadge').className='badge'+(mode==='demo'?' demo':'');}
function clearWorkspace(){clearTimeout(draftTimer);unsavedDraft=false;state.context=null;state.plan=null;$('workspace').hidden=true;$('preview').hidden=true;$('results').hidden=true;}
$('demoBtn').addEventListener('click',()=>busy($('demoBtn'),async()=>{
  const data=await request('demo');setMode('demo');renderContext(data);notice('Деморежим: вымышленные студенты. Сохранение меняет только данные текущей PHP-сессии.','success');
}));
$('loadForm').addEventListener('submit',e=>{e.preventDefault();busy($('loadBtn'),async()=>{
  if(!state.connected)throw new Error('Сначала подключите учительскую сессию. Для знакомства с интерфейсом используйте деморежим.');
  const source=$('groupId').value.trim(), match=source.match(/\/(\d+)(?:\?.*)?\/?$/), id=/^\d+$/.test(source)?source:match?.[1];
  if(!id)throw new Error('Введите ID группы или полную ссылку на её журнал.');
  const data=await request('load',{group_id:id,year_id:$('yearId').value.trim(),from:$('dateFrom').value,to:$('dateTo').value});
  setMode('live');renderContext(data);notice('Журнал загружен. Выберите студентов и базовые оценки.','success');
});});
function renderContext(context) {
  clearTimeout(draftTimer);unsavedDraft=false;
  state.context=context;state.plan=null;$('workspace').hidden=false;$('preview').hidden=true;$('results').hidden=true;
  $('statGroup').textContent=context.group.name;$('statStudents').textContent=context.students.length;$('statLessons').textContent=context.lessons.length;
  const lessonIds=new Set(context.lessons.map(l=>Number(l.id)));$('statExisting').textContent=context.marks.filter(m=>lessonIds.has(Number(m.schedule_lesson_id))).length;
  $('warnings').textContent=context.warnings.join('\n');$('warnings').hidden=!context.warnings.length;
  $('selectAll').checked=true;$('studentsList').replaceChildren();
  for(const student of context.students) {
    const row=el('div',undefined,'student-row');const label=el('label',undefined,'inline-label');const check=el('input');check.type='checkbox';check.checked=true;check.dataset.student=student.id;
    label.append(check,el('span',student.name));const grade=select([['5','5'],['4','4'],['3','3'],['2','2']],4);grade.dataset.baseline=student.id;grade.setAttribute('aria-label',`Базовая оценка: ${student.name}`);row.append(label,grade);$('studentsList').append(row);
  }
  $('formsList').replaceChildren();
  for(const form of context.forms){const label=el('label',undefined,'form-option');const check=el('input');check.type='checkbox';check.checked=true;check.dataset.form=form.id;label.append(check,el('span',form.name),el('small',`вес ${form.weight}`));$('formsList').append(label);}
  $('buildBtn').disabled=false;$('fillAllBtn').disabled=false;$('reviewBtn').disabled=false;$('rerollBtn').disabled=false;$('reviewBtn').textContent='Проверить и сохранить →';
  for(const input of $('workspace').querySelectorAll('input,select'))input.disabled=false;
}
$('selectAll').addEventListener('change',e=>{for(const c of document.querySelectorAll('[data-student]'))c.checked=e.target.checked;});
$('fillAllBtn').addEventListener('click',()=>{for(const c of document.querySelectorAll('[data-student]:checked'))document.querySelector(`[data-baseline="${c.dataset.student}"]`).value=$('allGrade').value;});
$('buildBtn').addEventListener('click',()=>busy($('buildBtn'),async()=>{
  const students={};for(const c of document.querySelectorAll('[data-student]:checked'))students[c.dataset.student]=Number(document.querySelector(`[data-baseline="${c.dataset.student}"]`).value);
  const forms=Array.from(document.querySelectorAll('[data-form]:checked'),c=>Number(c.dataset.form));
  state.plan=await request('plan',{students,forms});renderPlan();$('preview').scrollIntoView({behavior:'smooth',block:'start'});
}));
function studentRows(){const grouped=new Map();for(const row of state.plan.rows){if(!grouped.has(row.student_id))grouped.set(row.student_id,[]);grouped.get(row.student_id).push(row);}return grouped;}
function mean(rows) {
  let sum=0,weights=0;
  for(const row of rows){if(!['ready','saved'].includes(row.state))continue;const form=state.context.forms.find(f=>Number(f.id)===Number(row.form_id));const w=form?.weight||1;sum+=row.grade*w;weights+=w;}
  return weights?(sum/weights).toLocaleString('ru-RU',{minimumFractionDigits:2,maximumFractionDigits:2}):'—';
}
function planSummary(){const counts={};for(const row of state.plan.rows)counts[row.state]=(counts[row.state]||0)+1;return counts;}
function updateSummary(){const c=planSummary();$('planSummary').textContent=`Новых: ${c.ready||0} · Уже есть: ${c.existing||0} · Сохранено: ${c.saved||0} · Исключено: ${(c.omitted||0)+(c.blocked||0)}${c.unknown?` · Не подтверждено: ${c.unknown}`:''}`;}
function updateMean(student){const rows=state.plan.rows.filter(r=>r.student_id===student);const n=document.querySelector(`[data-mean="${student}"]`);if(n)n.textContent=`Среднее новых: ${mean(rows)}`;updateSummary();}
function renderPlan() {
  $('preview').hidden=false;const table=$('gradeTable');table.replaceChildren();const head=el('thead'),tr=el('tr');tr.append(el('th','Студент / занятие'));
  for(const lesson of state.context.lessons){const th=el('th',new Date(lesson.date+'T12:00:00').toLocaleDateString('ru-RU',{day:'2-digit',month:'short'})+' · '+lesson.time);th.append(el('small',lesson.name),el('small',`ID ${lesson.id}`));tr.append(th);}head.append(tr);table.append(head);
  const body=el('tbody');
  for(const [studentId,rows] of studentRows()) {
    const student=state.context.students.find(s=>s.id===studentId);const tr=el('tr'),name=el('td',student.name),average=el('small',`Среднее новых: ${mean(rows)}`);average.dataset.mean=studentId;name.append(average);tr.append(name);
    for(const row of rows){const td=el('td');td.dataset.key=row.key;drawCell(td,row,student.name);tr.append(td);}body.append(tr);
  }
  table.append(body);updateSummary();
}
function drawCell(td,row,studentName='') {
  td.replaceChildren();td.className=row.state;
  if(['ready','omitted'].includes(row.state) && !state.plan.frozen){
    const grade=select([['','—'],['5','5'],['4','4'],['3','3'],['2','2']],row.state==='omitted'?'':row.grade,'cell-grade');grade.setAttribute('aria-label',`Оценка ${studentName}, занятие ${row.lesson_id}`);
    // Only forms included when building the plan may be used later.
    const formOptions=state.context.forms.filter(f=>state.plan.form_ids.includes(Number(f.id)));
    const form=select(formOptions.map(f=>[f.id,f.name]),row.form_id,'cell-form');form.setAttribute('aria-label',`За что оценка ${studentName}, занятие ${row.lesson_id}`);form.disabled=row.state==='omitted';
    grade.addEventListener('change',()=>{row.state=grade.value?'ready':'omitted';if(grade.value)row.grade=Number(grade.value);row.message=row.state==='omitted'?'Исключено':'';td.className=row.state;form.disabled=row.state==='omitted';updateMean(row.student_id);scheduleDraft();});
    form.addEventListener('change',()=>{row.form_id=Number(form.value);updateMean(row.student_id);scheduleDraft();});td.append(grade,form);
  }else{
    if(['saved','ready','unknown','auth_required'].includes(row.state)){td.append(el('strong',String(row.grade)));const f=state.context.forms.find(f=>f.id===row.form_id);if(f)td.append(el('small',f.name));}
    td.append(el('span',row.message||labels[row.state],'cell-message'));
    if(row.state==='unknown'){
      const retry=el('button','Проверил в МЭШ: оценки нет','text-button');
      retry.addEventListener('click',()=>busy(retry,async()=>{if(!confirm('Вы открыли живой журнал МЭШ и убедились, что в этой ячейке нет оценки? Сервер дополнительно проверит её дважды.'))return;
        state.plan=await request('confirm_absent',{plan_id:state.plan.id,key:row.key,confirmed_absent:true});renderPlan();lockControls(false);}));td.append(retry);
    }
  }
}
function edits(){return state.plan.rows.filter(r=>['ready','omitted'].includes(r.state)).map(r=>({key:r.key,grade:r.grade,form_id:r.form_id,omit:r.state==='omitted'}));}
$('rerollBtn').addEventListener('click',()=>{
  if(!state.plan || state.plan.frozen || state.running)return;
  const formIds=state.plan.form_ids;
  for(const row of state.plan.rows)if(row.state==='ready')row.form_id=formIds[crypto.getRandomValues(new Uint32Array(1))[0]%formIds.length];renderPlan();scheduleDraft();
});
$('exportBtn').addEventListener('click',()=>{
  if(!state.plan)return;const blob=new Blob([JSON.stringify({mode:state.context.mode,group:state.context.group,from:state.context.from,to:state.context.to,students:state.context.students,lessons:state.context.lessons,forms:state.context.forms,rows:state.plan.rows},null,2)],{type:'application/json'});
  const url=URL.createObjectURL(blob),a=el('a');a.href=url;a.download=`mesh-plan-${state.context.from}.json`;document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),1000);
});
$('reviewBtn').addEventListener('click',()=>{
  if(state.running || state.busy || !state.plan)return;
  const count=planSummary().ready||0;if(!count){notice('Нет новых оценок для сохранения.');return;}
  $('confirmText').textContent=`${state.context.mode==='demo'?'ДЕМОРЕЖИМ. В МЭШ ничего не отправится. ':''}Запланировано новых оценок: ${count}. Период: ${state.context.from} — ${state.context.to}. Перед записью проверим актуальное состояние журнала.`;
  $('confirmDialog').showModal();
});
$('cancelSaveBtn').addEventListener('click',()=>$('confirmDialog').close());
$('confirmSaveBtn').addEventListener('click',async()=>{
  $('confirmDialog').close();await runQueue();
});
$('stopBtn').addEventListener('click',()=>{state.stop=true;$('stopBtn').disabled=true;$('stopBtn').textContent='Останавливаем…';});
function lockControls(lock) {
  for(const button of document.querySelectorAll('button'))button.disabled=lock;
  for(const field of document.querySelectorAll('input,select,textarea'))field.disabled=lock;
  if(lock){$('stopBtn').hidden=false;$('stopBtn').disabled=false;}
  else{$('stopBtn').hidden=true;$('stopBtn').textContent='Остановить после текущей';$('reviewBtn').disabled=!state.plan?.rows.some(r=>r.state==='ready')||state.plan.rows.some(r=>['unknown','auth_required'].includes(r.state));$('rerollBtn').disabled=!!state.plan?.frozen;$('buildBtn').disabled=!!state.plan?.frozen;$('reviewBtn').textContent=state.plan?.frozen?'Проверить и продолжить →':'Проверить и сохранить →';}
}
async function runQueue() {
  if(state.running || state.busy || !state.plan)return;
  clearTimeout(draftTimer);await pendingDraft;
  state.running=true;state.stop=false;lockControls(true);notice('');$('results').replaceChildren();$('results').hidden=false;$('saveStatus').textContent='Проверяем актуальные оценки и расписание…';
  try {
    const checked=await request('preflight',{plan_id:state.plan.id,edits:edits()});unsavedDraft=false;state.plan=checked.plan;renderPlan();
    const queue=state.plan.rows.filter(r=>r.state==='ready');$('progress').hidden=false;$('progress').max=queue.length||1;$('progress').value=0;
    if(!queue.length && checked.blocked_count){
      notice(`Запись не началась: проверка заблокировала ${checked.blocked_count} ячеек. Причина указана в каждой ячейке. После исправления нажмите «Сверить с МЭШ».`);
      $('saveStatus').textContent='Ни одной новой оценки не отправлено. Нужна сверка причин блокировки.';
      return;
    }
    let processed=0;
    for(const row of queue){
      if(state.stop)break;$('saveStatus').textContent=`${state.context.mode==='demo'?'Демо: ':''}Сохраняем ${processed+1} из ${queue.length}…`;
      let result;
      try{result=await request('save_one',{plan_id:state.plan.id,key:row.key});}
      catch(e){row.state='unknown';row.message=e.message;notice(e.message);state.stop=true;}
      if(result){Object.assign(row,result.row);if(result.stop)state.stop=true;if(row.state==='auth_required')setConnected({connected:false});}
      const td=document.querySelector(`td[data-key="${row.key}"]`);if(td)drawCell(td,row);
      const student=state.context.students.find(s=>s.id===row.student_id);const lesson=state.context.lessons.find(l=>l.id===row.lesson_id);
      $('results').append(el('p',`${student.name} · ${lesson.date} ${lesson.time} · ${row.grade} → ${row.message||labels[row.state]}`));$('results').scrollTop=$('results').scrollHeight;
      processed++;$('progress').value=processed;updateMean(row.student_id);
      if(state.context.mode==='live' && !state.stop)await new Promise(r=>setTimeout(r,state.pauseMs||800));
    }
    $('saveStatus').textContent=(state.stop?'Очередь остановлена. ':'Обработка завершена. ')+(state.context.mode==='demo'?'Это демонстрация, МЭШ не изменён.':'План сохранён. Для продолжения выполните сверку.');
  }catch(e){notice(e.message);$('saveStatus').textContent='Обработка остановлена. Перед продолжением загрузите журнал заново.';}
  finally{state.running=false;lockControls(false);updateSummary();}
}
window.addEventListener('beforeunload',e=>{if(state.running||unsavedDraft){e.preventDefault();e.returnValue='';}});
request('status').then(setConnected).catch(e=>notice(e.message));
