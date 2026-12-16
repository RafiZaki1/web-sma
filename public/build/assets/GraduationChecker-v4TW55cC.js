import{o as F,E as U,b as r,d as e,k as _,t as n,g as S,F as M,w as T,v as D,h as L,f as $,n as B,x as C,m as A,a as l}from"./runtime-dom.esm-bundler-D6nfDQyH.js";import{_ as R}from"./_plugin-vue_export-helper-DlAUqK2U.js";function c(a){return String(a??"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;")}function P(a){if(!a)return;const p={pass:{bg:"#137333",border:"#137333"},fail:{bg:"#B91C1C",border:"#B91C1C"},neutral:{bg:"#1D4691",border:"#1D4691"}},x=p[a.status_tone]||p.neutral,k=(a.fields||[]).map(h=>`<div class="field"><dt>${c(h.label)}</dt><dd>${c(h.value)}</dd></div>`).join(""),y=`${window.location.origin}/images/logo-smansa-sm.webp`,u=new Intl.DateTimeFormat("id-ID",{dateStyle:"long",timeStyle:"short"}).format(new Date),s=`<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kartu Kelulusan - ${c(a.name)}</title>
<style>
  @page { size: A4 portrait; margin: 16mm; }
  * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
  body { margin: 0; font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif; color: #0E1F45; background: #fff; }
  .sheet { max-width: 680px; margin: 0 auto; }
  .kop { display: flex; align-items: center; gap: 14px; padding-bottom: 14px; border-bottom: 3px solid #1D4691; margin-bottom: 22px; }
  .kop img { width: 54px; height: auto; }
  .kop h1 { margin: 0; font-size: 18px; letter-spacing: .04em; color: #0E1F45; }
  .kop p { margin: 3px 0 0; font-size: 12px; color: #475569; }
  .card { border: 1.5px solid #CBD5E1; border-radius: 16px; overflow: hidden; background: #fff; }
  .card-top { display: flex; justify-content: space-between; align-items: center; padding: 14px 22px; background: #F1F5F9; border-bottom: 1px solid #E2E8F0; font-size: 11px; font-weight: 800; letter-spacing: .08em; color: #1D4691; }
  .card-body { display: grid; grid-template-columns: 110px 1fr; gap: 22px; padding: 24px 22px; align-items: start; }
  .avatar { width: 110px; height: 128px; border-radius: 14px; background: linear-gradient(145deg, #0E1F45, #1D4691); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; }
  .avatar span { font-size: 36px; font-weight: 800; line-height: 1; }
  .avatar small { font-size: 10px; font-weight: 700; letter-spacing: .16em; color: #FFD21A; }
  .name { margin: 0; font-size: 22px; font-weight: 800; color: #0E1F45; }
  .nis { margin: 4px 0 16px; font-size: 13px; font-weight: 600; color: #475569; }
  .fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 20px; margin: 0; }
  .field { border-top: 1px dashed #CBD5E1; padding-top: 8px; }
  .field dt { font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #64748B; }
  .field dd { margin: 4px 0 0; font-size: 14px; font-weight: 700; color: #0F172A; }
  .band { display: flex; justify-content: space-between; align-items: center; padding: 16px 22px; background: ${x.bg}; color: #fff; }
  .band span { font-size: 11px; font-weight: 700; letter-spacing: .1em; }
  .band strong { font-size: 19px; font-weight: 800; letter-spacing: .04em; }
  .foot { margin-top: 16px; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; }
</style>
</head>
<body>
  <div class="sheet">
    <header class="kop">
      <img src="${y}" alt="Logo SMAN 1 Kota Mojokerto">
      <div>
        <h1>SMA NEGERI 1 KOTA MOJOKERTO</h1>
        <p>Bukti Informasi Kelulusan Siswa · Tahun Ajaran ${c(a.year)}</p>
      </div>
    </header>
    <article class="card">
      <div class="card-top">
        <span>SMAN 1 KOTA MOJOKERTO</span>
        <span>TAHUN AJARAN ${c(a.year)}</span>
      </div>
      <div class="card-body">
        <div class="avatar"><span>${c(a.initials)}</span><small>SISWA</small></div>
        <div>
          <h2 class="name">${c(a.name)}</h2>
          <p class="nis">NIS ${c(a.nis)}</p>
          <dl class="fields">${k}</dl>
        </div>
      </div>
      <div class="band">
        <span>STATUS KELULUSAN</span>
        <strong>${c(a.status)}</strong>
      </div>
    </article>
    <footer class="foot">
      <span>Dicetak dari portal resmi SMAN 1 Kota Mojokerto</span>
      <span>${c(u)} WIB</span>
    </footer>
  </div>
</body>
</html>`,o=document.createElement("iframe");o.setAttribute("aria-hidden","true"),o.style.cssText="position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;",document.body.appendChild(o);const v=o.contentWindow,g=o.contentDocument||v?.document;if(!v||!g){o.remove(),window.print();return}g.open(),g.write(s),g.close();let d=!1;const b=()=>{if(!d){d=!0;try{v.focus(),v.print()}finally{setTimeout(()=>o.remove(),1200)}}},m=g.querySelector("img");m&&!m.complete?(m.addEventListener("load",b,{once:!0}),m.addEventListener("error",b,{once:!0}),setTimeout(b,900)):setTimeout(b,120)}const J={class:"grad-wrap"},q={key:0,class:"grad-countdown",role:"timer","aria-live":"polite"},H={class:"grad-cd-head"},V={key:0},G={class:"grad-cd-grid"},W={class:"grad-cd-box"},X={class:"grad-cd-num"},Y={class:"grad-cd-box"},Q={class:"grad-cd-num"},Z={class:"grad-cd-box"},ee={class:"grad-cd-num"},te={class:"grad-cd-box"},ae={class:"grad-cd-num"},se={key:0,class:"grad-ext-card"},ne=["href"],oe={key:1,class:"grad-panel"},ie={class:"grad-field"},re={class:"grad-field"},le={class:"grad-submit-wrap"},de=["disabled"],ce={key:0,class:"grad-alert",role:"alert"},ue={key:2,class:"grad-result","aria-live":"polite"},pe={class:"grad-idcard-top"},ge={class:"grad-idcard-year"},me={class:"grad-idcard-body"},fe={class:"grad-idcard-avatar","aria-hidden":"true"},ve={class:"grad-idcard-info"},be={class:"grad-idcard-name"},he={class:"grad-idcard-nis"},xe={class:"grad-idcard-fields"},ke={class:"grad-idcard-band"},ye={class:"grad-band-status"},we={class:"grad-result-actions"},Se={__name:"GraduationChecker",props:{config:{type:Object,required:!0}},setup(a){const p=a,x=A(""),k=A(""),y=A(!1),u=A(""),s=A(null),o=p.config.openAtIso?Date.parse(p.config.openAtIso):null,v=p.config.serverNowMs?p.config.serverNowMs-Date.now():0,g=A(Date.now()+v);let d=null;const b=C(()=>!o||Number.isNaN(o)?0:Math.max(0,o-g.value)),m=C(()=>b.value>0),h=C(()=>{const f=Math.floor(b.value/1e3),t=Math.floor(f/86400),i=Math.floor(f%86400/3600),w=Math.floor(f%3600/60),j=f%60,N=z=>String(z).padStart(2,"0");return{days:N(t),hours:N(i),minutes:N(w),seconds:N(j)}});F(()=>{m.value&&(d=setInterval(()=>{g.value=Date.now()+v,!m.value&&d&&(clearInterval(d),d=null)},1e3))}),U(()=>{d&&(clearInterval(d),d=null)});function E(){return document.querySelector('meta[name="csrf-token"]')?.getAttribute("content")||""}async function I(){u.value="";const f=x.value.trim(),t=k.value.trim();if(!f||!t){u.value="Mohon isi Nama Lengkap dan NIS terlebih dahulu.";return}y.value=!0;try{const i=await fetch(p.config.endpoint,{method:"POST",headers:{"Content-Type":"application/json",Accept:"application/json","X-CSRF-TOKEN":E()},body:JSON.stringify({name:f,nis:t})}),w=await i.json().catch(()=>({}));if(!i.ok){s.value=null,u.value=w.message||"Data kelulusan tidak ditemukan.";return}s.value=w.data}catch{s.value=null,u.value="Tidak dapat terhubung ke server. Coba beberapa saat lagi."}finally{y.value=!1}}function K(){s.value=null,u.value="",x.value="",k.value=""}function O(){P(s.value)}return(f,t)=>(l(),r("div",J,[m.value?(l(),r("div",q,[e("div",H,[t[3]||(t[3]=e("span",{class:"grad-cd-badge"},"Pengumuman Kelulusan Terjadwal",-1)),t[4]||(t[4]=e("h3",null,"Cek kelulusan akan dibuka dalam",-1)),a.config.openAtLabel?(l(),r("p",V,[t[2]||(t[2]=_(" Dibuka otomatis pada ",-1)),e("strong",null,n(a.config.openAtLabel),1)])):S("",!0)]),e("div",G,[e("div",W,[e("span",X,n(h.value.days),1),t[5]||(t[5]=e("span",{class:"grad-cd-unit"},"Hari",-1))]),e("div",Y,[e("span",Q,n(h.value.hours),1),t[6]||(t[6]=e("span",{class:"grad-cd-unit"},"Jam",-1))]),e("div",Z,[e("span",ee,n(h.value.minutes),1),t[7]||(t[7]=e("span",{class:"grad-cd-unit"},"Menit",-1))]),e("div",te,[e("span",ae,n(h.value.seconds),1),t[8]||(t[8]=e("span",{class:"grad-cd-unit"},"Detik",-1))])]),t[9]||(t[9]=e("p",{class:"grad-cd-foot"},[_(" Siapkan "),e("strong",null,"Nama Lengkap"),_(" dan "),e("strong",null,"NIS"),_(" Anda. Form cek kelulusan akan muncul otomatis saat hitungan mundur berakhir. ")],-1))])):(l(),r(M,{key:1},[a.config.externalUrl?(l(),r("div",se,[t[10]||(t[10]=e("div",{class:"grad-ext-copy"},[e("span",{class:"grad-ext-badge"},"Pengumuman Dibuka"),e("h3",null,"Portal Cek Kelulusan Resmi"),e("p",null,"Klik tombol di samping untuk membuka halaman cek kelulusan yang disediakan sekolah.")],-1)),e("a",{href:a.config.externalUrl,target:"_blank",rel:"noopener",class:"btn btn-sun grad-ext-btn"}," Buka Halaman Cek Kelulusan ↗ ",8,ne)])):S("",!0),a.config.hasRecords||!a.config.externalUrl?(l(),r("div",oe,[e("form",{class:"grad-form",onSubmit:L(I,["prevent"]),novalidate:""},[e("div",ie,[t[11]||(t[11]=e("label",{for:"grad-name"},"Nama Lengkap Siswa",-1)),T(e("input",{id:"grad-name","onUpdate:modelValue":t[0]||(t[0]=i=>x.value=i),type:"text",placeholder:"Contoh: Alya Rahmawati",autocomplete:"name",maxlength:"120",required:""},null,512),[[D,x.value]])]),e("div",re,[t[12]||(t[12]=e("label",{for:"grad-nis"},"NIS / Nomor Induk",-1)),T(e("input",{id:"grad-nis","onUpdate:modelValue":t[1]||(t[1]=i=>k.value=i),type:"text",placeholder:"Contoh: 2026001",inputmode:"numeric",maxlength:"60",required:""},null,512),[[D,k.value]])]),e("div",le,[e("button",{type:"submit",class:"btn btn-ink grad-submit",disabled:y.value},n(y.value?"Memeriksa…":"Cek Status Kelulusan"),9,de)])],32),u.value?(l(),r("p",ce,n(u.value),1)):S("",!0)])):S("",!0),s.value?(l(),r("div",ue,[e("article",{class:B(["grad-idcard","is-"+s.value.status_tone])},[e("div",pe,[t[13]||(t[13]=e("span",{class:"grad-idcard-school"},"SMAN 1 KOTA MOJOKERTO",-1)),e("span",ge,"TAHUN AJARAN "+n(s.value.year),1)]),e("div",me,[e("div",fe,[e("span",null,n(s.value.initials),1),t[14]||(t[14]=e("small",null,"SISWA",-1))]),e("div",ve,[e("h3",be,n(s.value.name),1),e("p",he,"NIS "+n(s.value.nis),1),e("dl",xe,[(l(!0),r(M,null,$(s.value.fields,(i,w)=>(l(),r("div",{key:w,class:"grad-idcard-field"},[e("dt",null,n(i.label),1),e("dd",null,n(i.value),1)]))),128))])])]),t[16]||(t[16]=e("img",{class:"grad-idcard-seal",src:"/images/logo-smansa-sm.webp",alt:"",width:"54",height:"47",loading:"lazy"},null,-1)),e("div",ke,[t[15]||(t[15]=e("span",{class:"grad-band-label"},"STATUS KELULUSAN",-1)),e("strong",ye,n(s.value.status),1)])],2),e("div",we,[a.config.showPrint!==!1?(l(),r("button",{key:0,type:"button",class:"btn btn-ink",onClick:O},"Cetak Kartu")):S("",!0),e("button",{type:"button",class:"btn btn-line",onClick:K},"Cek Siswa Lain")])])):S("",!0)],64))]))}},_e=R(Se,[["__scopeId","data-v-a9ec6065"]]);export{_e as default};
