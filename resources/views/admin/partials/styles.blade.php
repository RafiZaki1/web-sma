<style>
/*
 * Panel admin Smansa: pola kerangka & komponen mengikuti panel admin JHIC (dealtech-ui starter),
 * warnanya memakai palet logo SMAN 1 Kota Mojokerto.
 */
@font-face{font-family:"Plus Jakarta Sans";src:url("/fonts/plus-jakarta-sans.woff2") format("woff2");font-weight:200 800;font-style:normal;font-display:swap}
:root{
  --app-bg:#F3F6FC;--app-surface:#fff;--app-primary:#1D4691;--app-primary-hover:#132F66;--app-primary-soft:#EDF2FB;
  --app-text:#0F1B36;--app-body:#172340;--app-muted:#5A6684;--app-border:#DDE5F2;--app-fill:#F3F6FC;
  --app-sidebar:#0E1F45;--app-sidebar-text:#D6E0F0;--app-sidebar-muted:#8D9BBD;
  --app-sun:#FFD21A;--app-gold:#F3BA10;--app-red:#E3262B;--app-leaf:#2F7A4D;--app-sky:#3B82C4;
  --app-success-soft:#DCFCE7;--app-success-text:#166534;--app-warning-soft:#FEF3C7;--app-warning-text:#92400E;
  --app-danger:#C8282C;--app-danger-soft:#FDE8E8;--app-danger-text:#9B1C1F;
  --app-radius:10px;--app-card-radius:16px;--app-control-h:46px;
  --app-shadow:0 1px 2px rgba(15,27,54,.04),0 4px 16px rgba(15,27,54,.05);
}
*{box-sizing:border-box}
html,body{margin:0}
body{font-family:"Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",sans-serif;background:var(--app-bg);color:var(--app-body);font-size:15px;line-height:1.55;-webkit-font-smoothing:antialiased}
a{color:var(--app-primary)}
h1,h2,h3,p{margin:0}
.ico{flex-shrink:0}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0}
:focus-visible{outline:3px solid var(--app-sun);outline-offset:2px}

/* --- Kerangka ---------------------------------------------------------------- */
.app-shell{display:flex;min-height:100vh;min-height:100dvh;overflow-x:clip}
.app-sidebar{position:fixed;inset:0 auto 0 0;z-index:50;display:flex;flex-direction:column;width:min(280px,calc(100vw - 48px));height:100dvh;background:var(--app-sidebar);color:#fff;transform:translateX(-100%);transition:transform .28s cubic-bezier(.22,1,.36,1)}
.app-sidebar.is-open{transform:none;box-shadow:16px 0 40px rgba(8,18,43,.38)}
.app-content{display:flex;flex:1;min-width:0;flex-direction:column}
.app-main{flex:1;width:100%;max-width:1440px;margin-inline:auto;padding:20px 16px 40px}
.sidebar-overlay{position:fixed;inset:0;z-index:40;background:rgba(15,27,54,.5);opacity:0;pointer-events:none;transition:opacity .3s}
.sidebar-overlay.is-open{opacity:1;pointer-events:auto}
@media(min-width:640px){.app-main{padding:28px 24px 48px}}
@media(min-width:1024px){
  .app-sidebar{position:sticky;top:0;width:272px;flex-shrink:0;transform:none;box-shadow:none}
  .app-main{padding:34px 36px 48px}
  .app-topbar,.sidebar-close-btn,.sidebar-overlay{display:none!important}
}
.sidebar-header{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:88px;padding:0 20px;border-bottom:1px solid rgba(255,255,255,.08)}
.sidebar-brand{display:inline-flex;align-items:center;gap:12px;min-width:0;color:#fff;text-decoration:none}
.sidebar-brand img{width:42px;height:42px;object-fit:contain;background:#fff;border-radius:50%;padding:2px}
.sidebar-brand strong{display:block;font-size:16px;font-weight:700;line-height:1.2;white-space:nowrap}
.sidebar-brand small{display:block;font-size:13px;color:var(--app-sidebar-muted)}
.sidebar-close-btn,.app-topbar button,.sidebar-logout-btn{display:flex;width:38px;height:38px;flex-shrink:0;align-items:center;justify-content:center;border:0;border-radius:8px;background:rgba(255,255,255,.08);color:#fff;cursor:pointer}
.sidebar-nav-scroll{flex:1;overflow-y:auto;padding:10px 16px 16px;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.15) transparent}
.sidebar-section-title{padding:18px 10px 8px;color:var(--app-sidebar-muted);font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.sidebar-menu{display:flex;flex-direction:column;gap:3px;list-style:none;margin:0;padding:0}
.sidebar-menu-btn{display:flex;min-height:44px;align-items:center;gap:12px;padding:9px 13px;border-radius:var(--app-radius);color:var(--app-sidebar-text);font-size:14.5px;font-weight:500;text-decoration:none;transition:background-color .2s,color .2s}
.sidebar-menu-btn>svg{flex-shrink:0}
.sidebar-menu-btn>span:not(.sidebar-menu-badge){min-width:0;flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sidebar-menu-btn:hover{background:rgba(255,255,255,.07);color:#fff}
.sidebar-menu-btn.active{background:var(--app-primary);color:#fff;box-shadow:inset 3px 0 0 var(--app-sun)}
.sidebar-menu-badge{margin-left:auto;display:inline-flex;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 7px;border-radius:999px;background:var(--app-sun);color:#3A2C00;font-size:11.5px;font-weight:800;line-height:1;white-space:nowrap;flex-shrink:0}
.sidebar-footer{display:flex;align-items:center;gap:12px;padding:16px 20px 20px;border-top:1px solid rgba(255,255,255,.08)}
.sidebar-user-avatar{display:flex;width:42px;height:42px;flex-shrink:0;align-items:center;justify-content:center;border-radius:999px;background:var(--app-sun);color:#3A2C00;font-size:15px;font-weight:800}
.sidebar-user-name{display:block;font-size:15px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sidebar-user-role{display:block;font-size:13px;color:var(--app-sidebar-muted)}
.sidebar-footer form{margin-left:auto}
.sidebar-logout-btn{background:transparent;color:var(--app-sidebar-muted)}
.sidebar-logout-btn:hover{background:rgba(255,255,255,.08);color:#fff}
.app-topbar{position:sticky;top:0;z-index:30;display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:62px;padding:0 14px;background:var(--app-sidebar);color:#fff;box-shadow:0 2px 10px rgba(8,18,43,.16)}
.app-topbar__left{display:flex;min-width:0;align-items:center;gap:12px}
.app-topbar .sidebar-brand img{width:34px;height:34px}
.app-topbar .sidebar-brand strong{font-size:14px}
.app-topbar .sidebar-brand small{font-size:12px}

/* --- Judul halaman ---------------------------------------------------------------- */
.stack{display:flex;flex-direction:column;gap:24px}
@media(min-width:1024px){.stack{gap:30px}}
.pagetitle{display:flex;flex-direction:column;gap:14px}
.pagetitle__title{color:var(--app-text);font-size:clamp(1.375rem,1.15rem + 1vw,1.75rem);font-weight:800;line-height:1.25}
.pagetitle__subtitle{margin-top:6px;color:var(--app-muted);font-size:15px}
.pagetitle__action{display:flex;flex-wrap:wrap;gap:10px}
.pagetitle__crumb{display:inline-flex;align-items:center;gap:6px;margin-bottom:8px;color:var(--app-muted);font-size:14px;font-weight:600;text-decoration:none}
.pagetitle__crumb:hover{color:var(--app-primary)}
@media(min-width:640px){.pagetitle{flex-direction:row;align-items:flex-start;justify-content:space-between}.pagetitle__action{flex-shrink:0}}
@media(max-width:639px){.pagetitle__action>*{flex:1}}

/* --- Tombol ------------------------------------------------------------------------- */
.adm-btn{display:inline-flex;min-height:44px;align-items:center;justify-content:center;gap:8px;padding:0 18px;border:1px solid transparent;border-radius:var(--app-radius);font:inherit;font-size:15px;font-weight:600;white-space:nowrap;text-decoration:none;cursor:pointer;transition:background-color .15s,border-color .15s,color .15s}
.adm-btn--normal{background:var(--app-primary);color:#fff}
.adm-btn--normal:hover{background:var(--app-primary-hover)}
.adm-btn--ghost{border-color:var(--app-border);background:#fff;color:var(--app-body)}
.adm-btn--ghost:hover{background:var(--app-fill);border-color:#C5D2E8}
.adm-btn--sun{background:var(--app-sun);color:#3A2C00}
.adm-btn--sun:hover{background:#FFE04D}
.adm-btn--danger{background:var(--app-danger);color:#fff}
.adm-btn--danger:hover{background:#A61F23}
.adm-icon-btn{display:inline-flex;width:36px;height:36px;align-items:center;justify-content:center;border:0;border-radius:8px;background:transparent;color:var(--app-muted);cursor:pointer;text-decoration:none;transition:background-color .15s,color .15s}
.adm-icon-btn:hover{background:var(--app-primary-soft);color:var(--app-primary)}
.adm-icon-btn--danger:hover{background:var(--app-danger-soft);color:var(--app-danger)}
.row-actions{display:flex;align-items:center;gap:2px;justify-content:flex-end}
.row-actions form{margin:0}

/* --- Badge -------------------------------------------------------------------------- */
.badge{display:inline-flex;align-items:center;gap:5px;padding:2px 10px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap;vertical-align:middle}
.badge--green{background:var(--app-success-soft);color:var(--app-success-text)}
.badge--amber{background:var(--app-warning-soft);color:var(--app-warning-text)}
.badge--red{background:var(--app-danger-soft);color:var(--app-danger-text)}
.badge--blue{background:var(--app-primary-soft);color:var(--app-primary)}
.badge--gray{background:var(--app-fill);color:var(--app-muted)}
.status-select{appearance:auto;min-height:32px;padding:4px 10px;border-radius:999px;border:1px solid transparent;font-family:inherit;font-size:12.5px;font-weight:700;cursor:pointer;outline:none;transition:box-shadow .15s}
.status-select:focus{box-shadow:0 0 0 3px rgba(29,70,145,.18)}
.status-select--red{background:var(--app-danger-soft);color:var(--app-danger-text);border-color:#FCA5A5}
.status-select--blue{background:var(--app-primary-soft);color:var(--app-primary);border-color:#93C5FD}
.status-select--green{background:var(--app-success-soft);color:var(--app-success-text);border-color:#86EFAC}
.status-select--gray{background:var(--app-fill);color:var(--app-muted);border-color:var(--app-border)}

/* --- Kartu -------------------------------------------------------------------------- */
.app-card{border:1px solid var(--app-border);border-radius:var(--app-card-radius);background:var(--app-surface);box-shadow:var(--app-shadow)}
.card-pad{padding:20px}
@media(min-width:640px){.card-pad{padding:24px}}
.card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:18px}
.card-title{color:var(--app-text);font-size:17px;font-weight:700}
.card-sub{margin-top:2px;color:var(--app-muted);font-size:13px}
.flash{display:flex;align-items:center;gap:10px;padding:12px 16px;margin-bottom:20px;border:1px solid #A6DCB7;border-radius:12px;background:#E7F6EC;color:#14532D;font-weight:500}
.flash--warn{border-color:#F5C518;background:#FFF4D1;color:#5C4400}

/* --- Tabel -------------------------------------------------------------------------- */
.tablelist{overflow:hidden}
.tablelist__toolbar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:14px 16px;border-bottom:1px solid var(--app-border)}
@media(min-width:640px){.tablelist__toolbar{padding:16px 18px}}
.tablelist__filters{display:flex;flex-wrap:wrap;gap:10px;flex:1;min-width:0}
.tablelist__count{color:var(--app-muted);font-size:14px;font-weight:600}
.tablelist__scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}
.tablelist table{width:100%;min-width:720px;border-collapse:collapse}
.tablelist th{padding:13px 16px;background:#F7F9FE;color:var(--app-muted);font-size:12px;font-weight:700;letter-spacing:.06em;text-align:left;text-transform:uppercase;white-space:nowrap}
.tablelist td{padding:14px 16px;border-top:1px solid var(--app-border);font-size:14px;vertical-align:middle}
.tablelist tbody tr:hover td{background:#FAFCFF}
.tablelist td img.thumb{width:68px;height:48px;object-fit:cover;border-radius:8px;background:var(--app-fill)}
.tablelist__title{color:var(--app-text);font-weight:600;text-decoration:none}
.tablelist__title:hover{color:var(--app-primary);text-decoration:underline}
.tablelist__tags{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
.tablelist__empty{padding:48px 18px!important;color:var(--app-muted);text-align:center}
.tablelist__foot{padding:14px 18px;border-top:1px solid var(--app-border)}
.muted{color:var(--app-muted)}
.num{font-variant-numeric:tabular-nums}

.pager{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;color:var(--app-muted);font-size:14px}
.pager ul{display:flex;flex-wrap:wrap;gap:4px;list-style:none;margin:0;padding:0}
.pager a,.pager span.pg{display:inline-flex;min-width:36px;height:36px;align-items:center;justify-content:center;padding:0 10px;border:1px solid var(--app-border);border-radius:8px;background:#fff;color:var(--app-body);font-weight:600;text-decoration:none}
.pager a:hover{border-color:var(--app-primary);color:var(--app-primary)}
.pager span.pg.is-current{background:var(--app-primary);border-color:var(--app-primary);color:#fff}
.pager span.pg.is-disabled{opacity:.45}

/* --- Form --------------------------------------------------------------------------- */
.field{margin-bottom:18px}
label,.field__label{display:block;margin-bottom:7px;color:var(--app-text);font-size:14px;font-weight:600}
.check{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border:1px solid var(--app-border);border-radius:var(--app-radius);font-weight:500;cursor:pointer}
.check input{width:18px;height:18px;margin-top:2px;accent-color:var(--app-primary)}
input[type=text],input[type=email],input[type=password],input[type=url],input[type=date],input[type=number],input[type=search],select,textarea{width:100%;min-height:var(--app-control-h);padding:10px 14px;border:1px solid var(--app-border);border-radius:var(--app-radius);background:#fff;color:var(--app-body);font:inherit;font-size:15px;transition:border-color .15s,box-shadow .15s}
input[type=file]{width:100%;padding:10px;border:2px dashed #C5D2E8;border-radius:12px;background:#F7F9FE;font:inherit;font-size:14px;cursor:pointer}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--app-primary);box-shadow:0 0 0 3px rgba(29,70,145,.14)}
textarea{min-height:100px;line-height:1.6;resize:vertical}
select{appearance:none;padding-right:40px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%235A6684' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;cursor:pointer}
.search-wrap{position:relative;flex:1;min-width:180px;max-width:340px}
.search-wrap .ico{position:absolute;top:50%;left:13px;color:var(--app-muted);transform:translateY(-50%);pointer-events:none}
.search-wrap input{min-height:42px;padding-left:40px}
.tablelist__filters select{width:auto;min-height:42px}
.tablelist__filters .adm-btn{min-height:42px}
.hint{margin-top:6px;color:var(--app-muted);font-size:13px}
.err{margin-top:6px;color:var(--app-danger-text);font-size:13px;font-weight:600}
.readonly{padding:11px 14px;border-radius:var(--app-radius);background:var(--app-fill);white-space:pre-wrap}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px 18px}
.span-all{grid-column:1/-1}
@media(max-width:700px){.grid2{grid-template-columns:1fr}}
.form-card{max-width:980px}
.form-card .card-pad{padding:24px}
@media(min-width:640px){.form-card .card-pad{padding:28px}}
.form-footer{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:10px;padding:18px 24px;border-top:1px solid var(--app-border);background:#FAFCFF;border-radius:0 0 var(--app-card-radius) var(--app-card-radius)}
@media(max-width:639px){.form-footer>*{flex:1}}
.preview-img{max-width:240px;margin-top:12px;border-radius:10px;border:1px solid var(--app-border)}
.form-section{margin:10px 0 14px;padding:18px 0 6px;border-top:1px solid var(--app-border);color:var(--app-primary);font-size:13px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
.form-section:first-child{margin-top:0;padding-top:0;border-top:0}
@media(max-width:639px){
  .card-pad{padding:16px}
  .form-card .card-pad{padding:18px 16px}
  .form-footer{padding:14px 16px}
  .tablelist__toolbar{padding:12px 14px}
  .tablelist__filters{width:100%}
  .search-wrap{max-width:none;width:100%}
  .tablelist__filters select,.tablelist__filters .adm-btn{flex:1}
}

/* --- Login -------------------------------------------------------------------------- */
.auth-page{display:grid;min-height:100vh;min-height:100dvh;place-items:center;padding:24px 16px;background:radial-gradient(1200px 500px at 10% -10%,#2D57A6 0,transparent 60%),linear-gradient(160deg,#0E1F45 0%,#132F66 55%,#1D4691 100%)}
.auth-card{width:100%;max-width:420px;padding:32px 28px;border-radius:20px;background:#fff;box-shadow:0 24px 60px rgba(8,18,43,.35)}
.auth-card__brand{display:flex;align-items:center;gap:12px;margin-bottom:24px}
.auth-card__brand img{width:52px;height:52px}
.auth-card__brand strong{display:block;color:var(--app-text);font-size:17px}
.auth-card__brand small{color:var(--app-muted);font-size:13px}
.auth-card h1{margin-bottom:6px;color:var(--app-text);font-size:22px;font-weight:800}
.auth-card .adm-btn{width:100%;margin-top:4px}
.auth-stripe{height:4px;margin:-32px -28px 28px;border-radius:20px 20px 0 0;background:linear-gradient(90deg,#2D57A6 0 60%,#FFD21A 60% 85%,#E3262B 85% 100%)}

/* --- Dashboard ---------------------------------------------------------------------- */
.hero{position:relative;overflow:hidden;display:flex;flex-direction:column;gap:18px;padding:22px;border-radius:20px;background:linear-gradient(115deg,#2D57A6 0%,#1D4691 50%,#0E1F45 100%);color:#fff}
.hero::after{content:"";position:absolute;right:-60px;top:-80px;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(255,210,26,.35),transparent 70%);pointer-events:none}
.hero__eyebrow{color:rgba(255,255,255,.78);font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.hero__title{margin-top:4px;font-size:clamp(1.5rem,1.1rem + 1.8vw,2.4rem);font-weight:800;line-height:1.15}
.hero__sub{margin-top:8px;max-width:640px;color:rgba(255,255,255,.85);font-size:15px}
.hero__actions{position:relative;z-index:1;display:flex;flex-wrap:wrap;gap:10px}
.hero .adm-btn--glass{border-color:rgba(255,255,255,.4);background:rgba(255,255,255,.1);color:#fff}
.hero .adm-btn--glass:hover{background:rgba(255,255,255,.2)}
@media(min-width:768px){.hero{flex-direction:row;align-items:center;justify-content:space-between;padding:30px 34px}}

.kpis{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;list-style:none;margin:0;padding:0}
@media(min-width:768px){.kpis{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(min-width:1280px){.kpis{grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}}
.kpi{position:relative;display:flex;flex-direction:column;gap:4px;padding:18px;text-decoration:none;color:inherit;transition:transform .15s,box-shadow .15s}
.kpi:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(15,27,54,.08)}
.kpi__icon{display:flex;width:42px;height:42px;align-items:center;justify-content:center;margin-bottom:8px;border-radius:12px}
.kpi__value{color:var(--app-text);font-size:clamp(1.5rem,1.2rem + 1vw,2rem);font-weight:800;line-height:1.1}
.kpi__label{color:var(--app-muted);font-size:14px;font-weight:600}
.kpi__delta{display:inline-flex;align-items:center;gap:4px;margin-top:6px;font-size:12px;font-weight:700}
.kpi__delta--up{color:var(--app-leaf)}
.kpi__delta--flat{color:var(--app-muted)}
.tone-blue{background:#E4ECFA;color:#1D4691}.tone-sun{background:#FFF3C4;color:#8A6400}.tone-red{background:#FDE3E3;color:#B3191E}
.tone-leaf{background:#E0F1E6;color:#256B41}.tone-sky{background:#E0F0FB;color:#1E6AA8}.tone-violet{background:#ECE7FB;color:#5B3FB8}

.dash-grid{display:grid;gap:20px}
@media(min-width:1180px){.dash-grid--main{grid-template-columns:minmax(0,1fr) 360px;align-items:start}.dash-grid--3{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(min-width:768px) and (max-width:1179px){.dash-grid--3{grid-template-columns:1fr 1fr}.dash-grid--3>:last-child{grid-column:1/-1}}

.seg{display:inline-flex;padding:3px;border-radius:10px;background:var(--app-fill)}
.seg button{min-height:32px;padding:0 12px;border:0;border-radius:8px;background:transparent;color:var(--app-muted);font:inherit;font-size:13px;font-weight:700;cursor:pointer}
.seg button[aria-pressed=true]{background:#fff;color:var(--app-primary);box-shadow:0 1px 3px rgba(15,27,54,.1)}

.chart{position:relative}
.chart svg{display:block;width:100%;height:auto;overflow:visible}
.chart .gridline{stroke:#E8EEF8;stroke-width:1}
.chart .axis{fill:var(--app-muted);font-size:11px;font-family:inherit}
.chart .bar{fill:#C9D8F2;transition:fill .15s}
.chart .bar.is-current{fill:var(--app-primary)}
.chart .hit:hover .bar,.chart .hit:focus .bar{fill:#2D57A6}
.chart .line{fill:none;stroke:var(--app-gold);stroke-width:2.5;stroke-linejoin:round;stroke-linecap:round}
.chart .area{fill:url(#viewsFill)}
.chart .dot{fill:#fff;stroke:var(--app-gold);stroke-width:2}
.chart .hit{cursor:default;outline:none}
.chart .hit rect.zone{fill:transparent}
.chart .hit:hover rect.zone,.chart .hit:focus rect.zone{fill:rgba(29,70,145,.05)}
.chart-tip{position:absolute;z-index:2;min-width:150px;padding:10px 12px;border-radius:10px;background:#0F1B36;color:#fff;font-size:13px;line-height:1.45;pointer-events:none;transform:translate(-50%,-110%);box-shadow:0 10px 24px rgba(8,18,43,.25);opacity:0;transition:opacity .12s}
.chart-tip.is-on{opacity:1}
.chart-tip strong{display:block;margin-bottom:3px;font-size:12px;color:#C9D6EE}
.chart-tip i{display:inline-block;width:9px;height:9px;margin-right:6px;border-radius:2px;vertical-align:middle}
.legend{display:flex;flex-wrap:wrap;gap:14px;color:var(--app-muted);font-size:13px;font-weight:600}
.legend i{display:inline-block;width:10px;height:10px;margin-right:6px;border-radius:3px;vertical-align:-1px}
.chart-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-top:18px;padding-top:16px;border-top:1px solid var(--app-border)}
.chart-summary b{display:block;color:var(--app-text);font-size:19px;font-weight:800}
.chart-summary span{color:var(--app-muted);font-size:12px;font-weight:600}

.donut{display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.donut svg{width:150px;height:150px;flex-shrink:0}
.donut__total{fill:var(--app-text);font-size:26px;font-weight:800;font-family:inherit}
.donut__cap{fill:var(--app-muted);font-size:11px;font-weight:600;font-family:inherit}
.donut ul{flex:1;min-width:150px;list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px}
.donut li{display:flex;align-items:center;gap:8px;font-size:14px}
.donut li i{width:10px;height:10px;border-radius:3px;flex-shrink:0}
.donut li b{margin-left:auto;color:var(--app-text)}

.hbars{display:flex;flex-direction:column;gap:13px;list-style:none;margin:0;padding:0}
.hbars__row{display:flex;justify-content:space-between;gap:10px;margin-bottom:5px;font-size:14px}
.hbars__row span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.hbars__row b{color:var(--app-text)}
.hbars__track{height:8px;border-radius:999px;background:var(--app-fill);overflow:hidden}
.hbars__fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#2D57A6,#1D4691)}
.hbars--sun .hbars__fill{background:linear-gradient(90deg,#FFD21A,#F3BA10)}

.rank{list-style:none;margin:0;padding:0;counter-reset:r}
.rank li{display:flex;align-items:center;gap:12px;padding:11px 0;border-top:1px solid var(--app-border)}
.rank li:first-child{border-top:0;padding-top:0}
.rank__n{display:flex;width:28px;height:28px;flex-shrink:0;align-items:center;justify-content:center;border-radius:8px;background:var(--app-fill);color:var(--app-muted);font-size:13px;font-weight:800}
.rank li:first-child .rank__n{background:var(--app-sun);color:#3A2C00}
.rank__t{flex:1;min-width:0}
.rank__t a{display:block;color:var(--app-text);font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rank__t a:hover{color:var(--app-primary)}
.rank__t small{color:var(--app-muted);font-size:12px}
.rank__v{color:var(--app-text);font-size:14px;font-weight:800;white-space:nowrap}

.feed{list-style:none;margin:0;padding:0}
.feed li{display:flex;align-items:center;gap:14px;padding:13px 0;border-top:1px solid var(--app-border)}
.feed li:first-child{border-top:0;padding-top:0}
.feed__icon{display:flex;width:40px;height:40px;flex-shrink:0;align-items:center;justify-content:center;border-radius:11px}
.feed__t{flex:1;min-width:0}
.feed__t a,.feed__t span.t{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;color:var(--app-text);font-size:14px;font-weight:600;line-height:1.4;text-decoration:none;overflow-wrap:anywhere}
.feed__t a:hover{color:var(--app-primary)}
.feed__t small{display:block;margin-top:3px;color:var(--app-muted);font-size:12px;line-height:1.4}

.todo{display:flex;flex-direction:column;gap:10px}
.todo a{display:flex;align-items:flex-start;gap:10px;padding:12px 14px;border:1px solid #F4D543;border-radius:12px;background:#FFF8DC;color:#5F4900;font-size:14px;font-weight:600;text-decoration:none}
.todo a:hover{background:#FFF0B8}
.todo a.is-red{border-color:#F3B4B5;background:#FDECEC;color:#8E1B1E}
.todo a.is-red:hover{background:#FBDCDC}
.todo-ok{display:flex;align-items:center;gap:8px;color:var(--app-success-text);font-size:14px;font-weight:600}

.quick{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.quick a{display:flex;min-height:88px;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:12px;border:1px solid var(--app-border);border-radius:12px;color:var(--app-body);font-size:14px;font-weight:600;text-align:center;text-decoration:none;transition:border-color .15s,color .15s,background-color .15s}
.quick a:hover{border-color:var(--app-primary);background:var(--app-primary-soft);color:var(--app-primary)}

.agenda-date{display:flex;min-width:62px;width:62px;flex-shrink:0;flex-direction:column;align-items:center;justify-content:center;gap:2px;padding:8px 6px;border-radius:11px;background:var(--app-primary-soft);color:var(--app-primary);line-height:1.1;text-align:center}
.agenda-date b{font-size:18px;font-weight:800;font-variant-numeric:tabular-nums}
.agenda-date small{font-size:10px;font-weight:700;letter-spacing:.02em;text-transform:uppercase;white-space:nowrap;text-align:center}
</style>
