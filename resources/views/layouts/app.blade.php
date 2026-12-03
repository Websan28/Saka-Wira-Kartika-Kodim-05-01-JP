<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#2E473B">
  <meta name="description" content="@yield('meta_description', 'Portal Satuan Karya Pramuka Wira Kartika: informasi krida, agenda, pendaftaran, dan pembinaan anggota.')">
  <meta name="robots" content="@yield('robots', 'index,follow')">
  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title', 'Saka Wira Kartika - TNI AD')">
  <meta property="og:description" content="@yield('meta_description', 'Portal Satuan Karya Pramuka Wira Kartika: informasi krida, agenda, pendaftaran, dan pembinaan anggota.')">
  <meta property="og:image" content="{{ asset('images/swk-hero.jpg') }}">
  <meta name="twitter:card" content="summary_large_image">
  <title>@yield('title', 'Saka Wira Kartika - TNI AD')</title>
  <script>document.documentElement.classList.add('js');window.tailwind=window.tailwind||{};window.tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','ui-sans-serif','system-ui','sans-serif']},colors:{saka:{50:'#F2F5F2',100:'#E6ECE7',200:'#CDD9D0',300:'#AABDAF',400:'#829E8D',500:'#597864',600:'#3F624C',700:'#2E473B',800:'#23382E',900:'#192A22'},maroon:{50:'#F9EEEE',100:'#F1DADA',200:'#E2B8B8',300:'#CF898A',400:'#B8585C',500:'#9E1B1B',600:'#8B1E1E',700:'#741919',800:'#5E1718',900:'#431213'},brass:{50:'#FBF8EB',100:'#F4EAC5',200:'#EBDD9F',300:'#E5B80B',400:'#DCB432',500:'#D4AF37',600:'#A98519'},scout:{50:'#F5F0EB',100:'#E9DDD2',200:'#D5BDA9',300:'#B58E6F',400:'#8A6241',500:'#5C3A21',600:'#4A2E1B',700:'#382315',800:'#291A11',900:'#1D120C'},surface:{DEFAULT:'#DDE6DF',50:'#F8F9FA',100:'#DDE6DF',200:'#C7D4C9'}}}}};</script>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    .skip-link{position:fixed;left:1rem;top:-5rem;z-index:100;border-radius:.75rem;background:#F4EAC5;padding:.75rem 1rem;color:#192A22;font-size:.875rem;font-weight:700;box-shadow:0 8px 24px rgba(0,0,0,.2);transition:top .18s ease}.skip-link:focus{top:1rem}
    :root{color-scheme:light;--saka-green:#2E473B;--saka-maroon:#8B1E1E;--saka-gold:#D4AF37;--saka-brown:#5C3A21;--paper:#2E473B;--ink:#1E2421;--surface:#D6E0D8}
    *{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:6rem}body{font-family:Inter,ui-sans-serif,system-ui,sans-serif;background:radial-gradient(ellipse at 12% 0%,rgba(59,83,35,.48),transparent 38%),linear-gradient(145deg,#2E473B,#23382E 78%);background-attachment:fixed;color:var(--ink);overflow-x:hidden}
    #swk-terrain{position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.2;mix-blend-mode:screen}#swk-terrain canvas{display:block;width:100%;height:100%}
    .swk-content{position:relative;z-index:1}.swk-glass{background:rgba(238,242,238,.91);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px)}
    .swk-card{position:relative;isolation:isolate;transform-style:preserve-3d;transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease}.swk-card::after{content:"";position:absolute;inset:0;z-index:-1;border-radius:inherit;pointer-events:none;background:radial-gradient(300px circle at var(--mx,50%) var(--my,0%),rgba(212,175,55,.20),transparent 58%);opacity:0;transition:opacity .2s ease}.swk-card:hover::after{opacity:1}.swk-card:hover{border-color:rgba(139,30,30,.28);box-shadow:0 18px 42px rgba(25,42,34,.10)}
    .hero-feature-card{background:linear-gradient(145deg,rgba(46,71,59,.94),rgba(25,42,34,.94));border-color:rgba(212,175,55,.26);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);box-shadow:0 24px 64px rgba(10,24,18,.28)}
    .swk-nav-active{box-shadow:inset 0 -2px 0 #D4AF37}
    .feature-section{position:relative;isolation:isolate;overflow:hidden;background:linear-gradient(145deg,#E0E8E1 0%,#D4DED6 100%);border-color:rgba(212,175,55,.4)}.feature-section::before{content:"";position:absolute;z-index:-1;right:-5rem;top:-8rem;width:24rem;height:24rem;border-radius:50%;background:radial-gradient(circle,rgba(212,175,55,.12),transparent 68%);pointer-events:none}.feature-section>*{position:relative;z-index:1}
    .feature-intro-copy{max-width:42rem;border-left:2px solid rgba(212,175,55,.65);padding-left:1.25rem}
    .feature-card{min-height:14rem;background:linear-gradient(150deg,#E9EEE9,#DCE5DE);border-color:rgba(46,71,59,.13);box-shadow:0 8px 22px rgba(25,42,34,.055)}.feature-card:hover{transform:translateY(-4px);border-color:rgba(212,175,55,.68)!important;box-shadow:0 18px 34px rgba(25,42,34,.12)}.feature-icon{background:linear-gradient(145deg,#2E473B,#23382E);color:#EBDD9F;box-shadow:0 7px 16px rgba(25,42,34,.16)}.feature-index{font-size:.68rem;font-weight:700;letter-spacing:.16em;color:#8A6D16}
    .krida-detail-card{background:linear-gradient(145deg,#E3EAE4,#D6E0D8)}.krida-detail-hero{min-height:15rem}.krida-skk-row{transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease,background-color .18s ease}.krida-skk-row:hover{transform:translateX(3px);border-color:rgba(212,175,55,.7);background-color:rgba(255,255,255,.72);box-shadow:0 8px 22px rgba(25,42,34,.07)}.krida-module-card{background:linear-gradient(125deg,#F8F4E6,#E9EEE8 72%);box-shadow:0 12px 28px rgba(25,42,34,.06)}.krida-video-frame{isolation:isolate}.krida-video-frame iframe{border:0}
    .activity-section{background:linear-gradient(145deg,#E4EBE5 0%,#D6E0D8 100%)}.activity-card{transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease}.activity-card:hover{transform:translateY(-4px);border-color:rgba(212,175,55,.62);box-shadow:0 20px 42px rgba(25,42,34,.13)}.activity-photo{aspect-ratio:16/9;min-height:11rem;max-height:18rem;background:#C7D4C9}.activity-photo img{transition:transform .5s ease}.activity-card:hover .activity-photo img{transform:scale(1.035)}.activity-photo-placeholder{background:radial-gradient(circle at 70% 25%,rgba(212,175,55,.3),transparent 28%),linear-gradient(135deg,#C7D4C9,#E9EEE9)}.schedule-section{background:linear-gradient(135deg,rgba(46,71,59,.94),rgba(35,56,46,.98))}.schedule-panel{background:linear-gradient(145deg,#E4EBE5,#D6E0D8)}.schedule-item{transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease}.schedule-item:hover{transform:translateY(-2px);border-color:rgba(212,175,55,.68);box-shadow:0 12px 26px rgba(25,42,34,.09)}.schedule-date{background:linear-gradient(145deg,#2E473B,#23382E);color:#F4EAC5;box-shadow:0 6px 15px rgba(25,42,34,.17)}.schedule-empty{max-width:48rem}
    .registration-card{background:linear-gradient(145deg,#E4EBE5,#D6E0D8)}.registration-aside{background-image:radial-gradient(ellipse at 12% 100%,rgba(212,175,55,.09),transparent 42%),linear-gradient(145deg,#192A22,#20372B)}.registration-form-panel{background:linear-gradient(145deg,rgba(248,249,250,.28),rgba(255,255,255,.08))}.registration-input{min-height:3.25rem;border-color:rgba(25,42,34,.17)!important;background-color:rgba(248,249,250,.92)!important;transition:border-color .18s ease,box-shadow .18s ease,background-color .18s ease}.registration-input::placeholder{color:#8A9490}.registration-input:focus{border-color:#8B1E1E!important;background-color:#fff!important;box-shadow:0 0 0 4px rgba(139,30,30,.1)!important}.registration-submit{min-height:3.1rem;box-shadow:0 10px 22px rgba(116,25,25,.2)}.registration-submit:hover{box-shadow:0 14px 28px rgba(116,25,25,.26)}
    .admin-shell{background:linear-gradient(145deg,#E4EBE5 0%,#D6E0D8 100%)}.admin-hero{min-height:13.5rem;background-image:radial-gradient(ellipse at 12% 110%,rgba(212,175,55,.13),transparent 36%),linear-gradient(120deg,#192A22,#20372B 68%,#2E473B);box-shadow:0 20px 48px rgba(25,42,34,.17)}.admin-date{box-shadow:0 10px 24px rgba(9,24,17,.16)}.admin-module-nav a{min-height:2.8rem;border:1px solid rgba(25,42,34,.08);background:linear-gradient(145deg,rgba(248,249,250,.8),rgba(230,236,231,.8));box-shadow:0 3px 9px rgba(25,42,34,.035)}.admin-module-nav a:hover{border-color:rgba(212,175,55,.7);background:#F4EAC5!important;color:#192A22;box-shadow:0 7px 16px rgba(25,42,34,.08)}.admin-section-heading{padding-bottom:.1rem}.finance-stat{position:relative;isolation:isolate;overflow:hidden;transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease}.finance-stat::before{position:absolute;inset:0 0 auto;height:3px;content:"";background:linear-gradient(90deg,#D4AF37,rgba(212,175,55,.08))}.finance-stat-balance{background:linear-gradient(145deg,#EAF0EA,#D9E3DB)!important}.finance-stat-income{background:linear-gradient(145deg,#F5F0DB,#E1E8DF)!important}.finance-stat-expense{background:linear-gradient(145deg,#F2E6E2,#E0E5DE)!important}.finance-stat:hover{transform:translateY(-3px);border-color:rgba(212,175,55,.58);box-shadow:0 16px 34px rgba(25,42,34,.11)}.stat-icon{display:grid;width:2.65rem;height:2.65rem;place-items:center;border:1px solid rgba(46,71,59,.12);border-radius:1rem;background:rgba(255,255,255,.48);color:#2E473B}.finance-stat-expense .stat-icon{color:#8B1E1E}
    .admin-panel{background:linear-gradient(150deg,rgba(230,236,231,.96),rgba(214,224,216,.96));box-shadow:0 8px 24px rgba(25,42,34,.055);transition:border-color .2s ease,box-shadow .2s ease}.admin-empty-state{display:flex;align-items:center;gap:1rem;min-height:6.5rem;border:1px dashed rgba(46,71,59,.2);border-radius:1rem;background:linear-gradient(120deg,rgba(255,255,255,.42),rgba(230,236,231,.4));padding:1.1rem 1.25rem}.empty-state-icon{display:grid;width:2.75rem;height:2.75rem;flex:none;place-items:center;border:1px solid rgba(212,175,55,.3);border-radius:1rem;background:#F4EAC5;color:#735A16}.applicant-row{transition:background-color .18s ease}.applicant-row:hover{background:rgba(255,255,255,.26)}.admin-publish-form{font-size:.875rem}.admin-field{display:block;min-width:0}.admin-field>span{display:block;margin-bottom:.4rem;color:#34483D;font-size:.75rem;font-weight:650}.admin-field>span b{color:#8B1E1E}.admin-field input,.admin-field select,.admin-field textarea{width:100%;min-height:2.9rem;border:1px solid rgba(25,42,34,.15)!important;border-radius:.8rem;background:#F8F9FA!important;padding:.7rem .85rem;color:#1E2421!important;font-size:.875rem!important;transition:border-color .16s ease,box-shadow .16s ease,background-color .16s ease}.admin-field textarea{min-height:6rem;resize:vertical}.admin-field input:focus,.admin-field select:focus,.admin-field textarea:focus{border-color:#8B1E1E!important;background:#fff!important;box-shadow:0 0 0 3px rgba(139,30,30,.11)!important}.admin-upload input[type=file]{max-width:100%;font-size:.75rem}.admin-activity-item{transition:border-color .18s ease,box-shadow .18s ease,background-color .18s ease}.admin-activity-item:hover{border-color:rgba(212,175,55,.55);background:rgba(255,255,255,.55);box-shadow:0 8px 20px rgba(25,42,34,.06)}.admin-attendance summary::-webkit-details-marker{display:none}.attendance-chevron{transition:transform .18s ease}.admin-attendance[open] .attendance-chevron{transform:rotate(180deg)}
    .curriculum-heading{padding-bottom:.1rem}.curriculum-card{min-width:0;background:linear-gradient(150deg,#E7EDE8,#D7E1D9);transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease}.curriculum-card:hover{transform:translateY(-3px);border-color:rgba(212,175,55,.62);box-shadow:0 17px 34px rgba(25,42,34,.105)}.curriculum-icon{border:1px solid rgba(212,175,55,.28);background:linear-gradient(145deg,#F5F2E4,#E6ECE7);color:#2E473B;box-shadow:0 5px 13px rgba(25,42,34,.07)}.curriculum-toggle{min-height:2.7rem;text-align:left;transition:transform .16s ease,border-color .16s ease,background-color .16s ease,box-shadow .16s ease}.curriculum-toggle:hover{transform:translateY(-1px);box-shadow:0 5px 12px rgba(25,42,34,.07)}.curriculum-toggle.is-open{border-color:rgba(46,98,68,.2);background:linear-gradient(135deg,#EDF4EC,#DDEADD);color:#234532}.curriculum-toggle.is-open>span:first-child>i{color:#347249}.curriculum-toggle.is-locked{border-color:rgba(25,42,34,.1);background:linear-gradient(135deg,#F1F2EF,#E3E7E2);color:#59635D}.curriculum-toggle.is-locked>span:first-child>i{color:#7B8580}.toggle-status{flex:none;border-radius:999px;background:rgba(255,255,255,.65);padding:.2rem .4rem;font-size:.58rem;font-weight:700;letter-spacing:.01em}.is-locked .toggle-status{background:rgba(25,42,34,.06);color:#606B64}
    .curriculum-subpanel{background:linear-gradient(145deg,#E3EAE4,#D7E1D9);box-shadow:0 8px 24px rgba(25,42,34,.05)}.meeting-access-card{transition:border-color .18s ease,background-color .18s ease,box-shadow .18s ease}.meeting-access-card:hover{border-color:rgba(212,175,55,.48);background:rgba(255,255,255,.54);box-shadow:0 8px 18px rgba(25,42,34,.06)}.skk-review-row{transition:background-color .18s ease}.skk-review-row:hover{background:rgba(255,255,255,.25)}
    .login-notice-pending{border-color:rgba(169,133,25,.42);background:linear-gradient(130deg,#FBF8EB,#F4EAC5);color:#1E2421}.login-notice-pending>i{color:#8A6D16}.login-notice-approved{border-color:rgba(46,98,68,.24);background:linear-gradient(130deg,#EDF4EC,#DDEADD);color:#1E2421}.login-notice-approved>i{color:#347249}.login-form-panel{background:linear-gradient(145deg,#E4EBE5,#D6E0D8)}.login-input{min-height:3.15rem;border-color:rgba(25,42,34,.15)!important;background:#F8F9FA!important;color:#1E2421!important;transition:border-color .18s ease,box-shadow .18s ease,background-color .18s ease}.login-input:focus{border-color:#8B1E1E!important;background:#fff!important;box-shadow:0 0 0 4px rgba(139,30,30,.1)!important}
    .participant-shell{background:linear-gradient(145deg,#E4EBE5,#D6E0D8)}.participant-hero{background-image:radial-gradient(ellipse at 5% 120%,rgba(212,175,55,.13),transparent 38%),linear-gradient(120deg,#192A22,#20372B 67%,#2E473B);box-shadow:0 20px 48px rgba(25,42,34,.16)}.participant-stat{position:relative;isolation:isolate;overflow:hidden;background:linear-gradient(145deg,#E7EDE8,#D6E0D8)!important;transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease}.participant-stat::before{position:absolute;inset:0 0 auto;height:3px;content:"";background:linear-gradient(90deg,#D4AF37,rgba(212,175,55,.06))}.participant-stat:hover{transform:translateY(-3px);border-color:rgba(212,175,55,.6);box-shadow:0 14px 30px rgba(25,42,34,.1)}.participant-stat-icon{display:grid;width:2.55rem;height:2.55rem;place-items:center;border:1px solid rgba(46,71,59,.1);border-radius:1rem;background:rgba(255,255,255,.52);color:#2E473B}.participant-stat-pending .participant-stat-icon,.participant-stat-skk .participant-stat-icon{color:#A98519}.participant-panel{background:linear-gradient(150deg,rgba(230,236,231,.97),rgba(214,224,216,.97));box-shadow:0 8px 24px rgba(25,42,34,.055)}.participant-panel-icon{border:1px solid rgba(46,71,59,.1);background:linear-gradient(145deg,#F1F5F1,#DCE6DE);color:#2E473B;box-shadow:0 5px 13px rgba(25,42,34,.06)}.participant-panel-icon-gold{border-color:rgba(212,175,55,.25);background:linear-gradient(145deg,#FBF8EB,#F4EAC5);color:#8A6D16}.cash-week-choice{transition:transform .16s ease,border-color .16s ease,background-color .16s ease,box-shadow .16s ease}.cash-week-choice:hover{transform:translateY(-1px);border-color:rgba(212,175,55,.6);box-shadow:0 5px 13px rgba(25,42,34,.06)}.cash-week-choice:has(input:checked){border-color:rgba(46,98,68,.3);background:linear-gradient(135deg,#EDF4EC,#DDEADD);color:#234532;box-shadow:0 4px 12px rgba(25,42,34,.06)}.participant-input{min-height:2.9rem;border-color:rgba(25,42,34,.16)!important;background-color:#F8F9FA!important}.participant-input:focus{border-color:#8B1E1E!important;box-shadow:0 0 0 3px rgba(139,30,30,.1)!important}.participant-file{min-height:2.9rem;border:1px solid rgba(25,42,34,.14)!important;background:#F8F9FA!important;color:#1E2421!important;font-size:.75rem}.payment-status{display:inline-flex;align-items:center;border-radius:999px;padding:.35rem .65rem;font-size:.65rem;font-weight:750;letter-spacing:.035em}.payment-status-paid{background:#E4EFE3;color:#2E6541}.payment-status-pending{background:#F4EAC5;color:#735A16}.payment-status-rejected{background:#F1DADA;color:#8B1E1E}.payment-history-mobile{display:block}.payment-history-desktop{display:none}.payment-history-card{background:linear-gradient(145deg,rgba(255,255,255,.56),rgba(230,236,231,.6))}.participant-skk-card{transition:transform .18s ease,border-color .18s ease,box-shadow .18s ease}.participant-skk-card:hover{transform:translateY(-2px);border-color:rgba(212,175,55,.55);box-shadow:0 10px 22px rgba(25,42,34,.08)}.participant-schedule-card{transition:border-color .18s ease,box-shadow .18s ease,background-color .18s ease}.participant-schedule-card:hover{border-color:rgba(212,175,55,.55);background:rgba(255,255,255,.55);box-shadow:0 10px 24px rgba(25,42,34,.07)}.attendance-status{width:fit-content;border:1px solid rgba(25,42,34,.1);border-radius:999px;background:#E8ECE8;padding:.4rem .75rem;color:#59635D;font-size:.65rem;font-weight:750;letter-spacing:.04em}.attendance-status-izin{border-color:rgba(169,133,25,.25);background:#F4EAC5;color:#735A16}.attendance-status-hadir{border-color:rgba(46,98,68,.2);background:#E4EFE3;color:#2E6541}.participant-field{display:block;min-width:0}.participant-field>span{display:block;margin-bottom:.4rem;color:#34483D;font-size:.72rem;font-weight:650}.participant-field input,.participant-field select{width:100%;min-height:2.9rem;border:1px solid rgba(25,42,34,.15)!important;border-radius:.8rem;background:#F8F9FA!important;padding:.7rem .85rem;color:#1E2421!important;font-size:.82rem!important}.participant-field input:focus,.participant-field select:focus{border-color:#8B1E1E!important;box-shadow:0 0 0 3px rgba(139,30,30,.1)!important}.participant-upload{display:flex;min-width:0;align-items:center;gap:.7rem;border:1px dashed rgba(46,71,59,.2);border-radius:.85rem;background:rgba(255,255,255,.45);padding:.55rem .7rem;cursor:pointer}.participant-upload:hover{border-color:rgba(212,175,55,.65);background:rgba(255,255,255,.62)}
    @media(min-width:768px){.payment-history-desktop{display:block}.payment-history-mobile{display:none}}
    .account-create-form{border-radius:1.15rem;border:1px solid rgba(25,42,34,.08);background:rgba(255,255,255,.27);padding:1rem}.account-row{transition:background-color .18s ease,padding .18s ease}.account-row:hover{background:rgba(255,255,255,.28)}.account-avatar{border:1px solid rgba(212,175,55,.24);background:linear-gradient(145deg,#F4EAC5,#E6ECE7);color:#2E473B}.account-role-badge{border:1px solid rgba(46,71,59,.1);border-radius:999px;background:rgba(255,255,255,.5);padding:.15rem .5rem;color:#2E473B;font-size:.65rem;font-weight:650;text-transform:capitalize}.audit-list{max-height:34rem;overflow-y:auto;padding-right:.25rem}.audit-row{transition:background-color .16s ease}.audit-row:hover{background:rgba(255,255,255,.3)}.audit-category{background:linear-gradient(135deg,#EAF0EA,#DDE6DF);color:#2E473B}
    .swk-button{display:inline-flex;align-items:center;justify-content:center;gap:.55rem;border-radius:.75rem;padding:.7rem 1rem;font-weight:650;transition:transform .16s ease,box-shadow .16s ease,background-color .16s ease,border-color .16s ease,color .16s ease}.swk-button:hover{transform:translateY(-1px)}.swk-button:active{transform:translateY(1px) scale(.99)}.swk-button:focus-visible,a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid rgba(212,175,55,.78);outline-offset:3px}
    input:not([type=checkbox]):not([type=radio]),select,textarea{max-width:100%;background-color:#F8F9FA;color:#1E2421}input:focus,select:focus,textarea:focus{border-color:#8B1E1E!important;box-shadow:0 0 0 3px rgba(139,30,30,.14);outline:none}input[type=checkbox],input[type=radio]{accent-color:#8B1E1E}
    .swk-reveal{opacity:1;transform:none}@media(prefers-reduced-motion:no-preference){.js .swk-reveal{opacity:0;transform:translateY(14px);transition:opacity .55s ease,transform .55s cubic-bezier(.2,.7,.2,1)}.js .swk-reveal.is-visible{opacity:1;transform:translateY(0)}}
    .swk-toast{animation:toast-in .25s ease-out both}.swk-toast.is-leaving{animation:toast-out .2s ease-in both}@keyframes toast-in{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}@keyframes toast-out{to{opacity:0;transform:translateY(-6px)}}
    @media(max-width:640px){#swk-terrain{opacity:.07}.swk-card:hover{transform:none;box-shadow:0 10px 24px rgba(81,21,32,.08)}}
    @media(max-width:1023px){.feature-intro-copy{border-left:0;border-top:1px solid rgba(212,175,55,.55);padding:1rem 0 0}}
    @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}.swk-card:hover,.swk-button:hover,.swk-button:active{transform:none!important}}
    /* Palette utilities are explicit so the visual identity stays consistent on every Blade page. */
    [class~="bg-surface"]{background-color:var(--surface)!important}[class~="bg-surface/70"],[class~="bg-surface/75"],[class~="bg-surface/85"],[class~="bg-surface/90"],[class~="bg-surface/95"]{background-color:rgba(214,224,216,.96)!important}[class~="bg-surface/10"],[class~="bg-surface/5"],[class~="bg-surface/[.08]"],[class~="bg-surface/[.11]"]{background-color:rgba(248,249,250,.1)!important}[class~="bg-saka-900/55"]{background-color:rgba(25,42,34,.55)!important}
    [class~="bg-saka-50"]{background-color:#F2F5F2!important}[class~="bg-saka-100"]{background-color:#E6ECE7!important}[class~="bg-saka-200"]{background-color:#CDD9D0!important}[class~="bg-saka-700"]{background-color:#2E473B!important}[class~="bg-saka-800"]{background-color:#23382E!important}[class~="bg-saka-900"]{background-color:#192A22!important}[class~="bg-stone-50"]{background-color:#E6ECE7!important}[class~="bg-stone-100"]{background-color:#CDD9D0!important}
    [class~="bg-maroon-50"]{background-color:#F9EEEE!important}[class~="bg-maroon-700"]{background-color:#8B1E1E!important}[class~="bg-maroon-800"]{background-color:#741919!important}[class~="bg-brass-50"]{background-color:#FBF8EB!important}[class~="bg-brass-300"]{background-color:#E5B80B!important}[class~="bg-scout-800"]{background-color:#4A2E1B!important}
    [class~="text-saka-50"]{color:#F2F5F2!important}[class~="text-saka-100"]{color:#D6E0D8!important}[class~="text-saka-400"]{color:#597864!important}[class~="text-saka-500"]{color:#3F624C!important}[class~="text-saka-600"]{color:#2E473B!important}[class~="text-saka-700"]{color:#2E473B!important}[class~="text-saka-800"]{color:#23382E!important}[class~="text-saka-900"]{color:#192A22!important}[class~="text-maroon-600"]{color:#8B1E1E!important}[class~="text-maroon-700"]{color:#741919!important}[class~="text-brass-100"]{color:#F4EAC5!important}[class~="text-brass-200"]{color:#EBDD9F!important}[class~="text-brass-300"]{color:#E5B80B!important}[class~="text-brass-500"]{color:#D4AF37!important}[class~="text-brass-600"]{color:#8A6D16!important}[class~="text-surface-50"]{color:#EBDD9F!important}
    [class~="border-saka-100"]{border-color:#E6ECE7!important}[class~="border-saka-200"]{border-color:#CDD9D0!important}[class~="border-saka-300"]{border-color:#AABDAF!important}[class~="border-saka-700"]{border-color:#2E473B!important}[class~="border-maroon-200"]{border-color:#E2B8B8!important}[class~="border-brass-200"]{border-color:#EBDD9F!important}
    [class~="from-saka-900/95"]{--tw-gradient-from:rgba(25,42,34,.95)!important;--tw-gradient-to:rgba(25,42,34,0)!important;--tw-gradient-stops:var(--tw-gradient-from),var(--tw-gradient-to)!important}[class~="via-saka-900/78"]{--tw-gradient-to:rgba(25,42,34,0)!important;--tw-gradient-stops:var(--tw-gradient-from),rgba(25,42,34,.78),var(--tw-gradient-to)!important}[class~="to-saka-900/35"]{--tw-gradient-to:rgba(25,42,34,.35)!important}
    footer [class~="text-surface-100/75"],footer a{color:#E9DDD2!important}footer a:hover{color:#E5B80B!important}
    [class~="hover:bg-maroon-800"]:hover{background-color:#741919!important}[class~="hover:bg-saka-700"]:hover{background-color:#2E473B!important}[class~="hover:bg-saka-800"]:hover{background-color:#23382E!important}
    .swk-card[class~="bg-surface"],article[class~="bg-surface"],section[class~="bg-surface"]{color:#1E2421}
    input:not([type=checkbox]):not([type=radio]),select,textarea{background-color:#F8F9FA!important;color:#1E2421!important}
    .swk-confirm-dialog{width:min(30rem,calc(100vw - 2rem));max-width:none;max-height:calc(100dvh - 2rem);margin:auto;padding:0;border:0;border-radius:1.5rem;background:transparent;color:#1E2421;overflow:visible}.swk-confirm-dialog::backdrop{background:rgba(12,24,18,.62);backdrop-filter:blur(5px);-webkit-backdrop-filter:blur(5px)}.swk-confirm-dialog[open]{animation:confirm-in .2s cubic-bezier(.2,.7,.2,1) both}.swk-confirm-card{border:1px solid rgba(46,71,59,.15);border-radius:1.5rem;background:linear-gradient(145deg,#F8F9FA,#E4EBE5);padding:1.35rem;box-shadow:0 28px 90px rgba(8,24,16,.34)}.swk-confirm-heading{display:flex;align-items:center;justify-content:space-between}.swk-confirm-icon{display:grid;width:2.8rem;height:2.8rem;place-items:center;border:1px solid rgba(46,71,59,.12);border-radius:1rem;background:#E6ECE7;color:#2E473B}.swk-confirm-icon.is-danger{border-color:#E2B8B8;background:#F9EEEE;color:#8B1E1E}.swk-confirm-icon.is-warning{border-color:#EBDD9F;background:#FBF8EB;color:#8A6D16}.swk-confirm-icon.is-success{border-color:#C7DCCB;background:#EAF3EA;color:#2E6541}.swk-confirm-close{display:grid;width:2.25rem;height:2.25rem;place-items:center;border:0;border-radius:.75rem;background:transparent;color:#68756C;cursor:pointer}.swk-confirm-close:hover{background:rgba(46,71,59,.08);color:#1E2421}.swk-confirm-title{margin:1.1rem 0 0;color:#192A22;font-size:1.2rem;font-weight:750;letter-spacing:-.02em}.swk-confirm-message{margin:.55rem 0 0;color:#5B665F;font-size:.9rem;line-height:1.65;overflow-wrap:anywhere}.swk-confirm-actions{display:flex;flex-direction:column-reverse;gap:.65rem;margin-top:1.5rem}.swk-confirm-cancel,.swk-confirm-accept{display:inline-flex;min-height:2.85rem;align-items:center;justify-content:center;border:1px solid transparent;border-radius:.85rem;padding:.7rem 1rem;font-size:.875rem;font-weight:700;cursor:pointer;transition:transform .16s ease,background-color .16s ease,border-color .16s ease,box-shadow .16s ease}.swk-confirm-cancel{border-color:rgba(46,71,59,.16);background:rgba(255,255,255,.64);color:#2E473B}.swk-confirm-cancel:hover{background:#fff;border-color:rgba(46,71,59,.3)}.swk-confirm-accept{background:#2E473B;color:#F4EAC5;box-shadow:0 7px 17px rgba(25,42,34,.16)}.swk-confirm-accept:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(25,42,34,.2)}.swk-confirm-accept.is-danger{background:#8B1E1E;color:#fff}.swk-confirm-accept.is-danger:hover{background:#741919}.swk-confirm-accept.is-warning{background:#D4AF37;color:#1E2421}.swk-confirm-accept.is-warning:hover{background:#C79F25}.swk-confirm-accept.is-success{background:#2E6541;color:#fff}.swk-confirm-accept.is-success:hover{background:#245334}.swk-confirm-cancel:focus-visible,.swk-confirm-accept:focus-visible,.swk-confirm-close:focus-visible{outline:3px solid rgba(212,175,55,.78);outline-offset:3px}@media(min-width:480px){.swk-confirm-card{padding:1.65rem}.swk-confirm-actions{flex-direction:row;justify-content:flex-end}.swk-confirm-cancel,.swk-confirm-accept{min-width:7rem}}@keyframes confirm-in{from{opacity:0;transform:translateY(8px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}@media(prefers-reduced-motion:reduce){.swk-confirm-dialog[open]{animation:none}}
  </style>
  @stack('styles')
</head>
<body class="min-h-screen antialiased selection:bg-saka-200 selection:text-saka-900">
  <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
  <div id="swk-terrain" aria-hidden="true"></div>
  <div class="swk-content">
    @include('partials.portal-nav')
    <main id="main-content">@yield('content')</main>
    <footer class="mt-16 border-t border-scout-700 bg-scout-800">
      <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-7 text-xs text-surface-100/75 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <div><strong class="text-brass-300">Saka Wira Kartika</strong><span class="mx-1.5 text-scout-400">·</span>TNI Angkatan Darat<span class="mt-1 block text-[10px] text-surface-100/55">© {{ now()->year }} · Informasi dan pembinaan anggota</span></div>
        <div class="flex flex-wrap gap-x-4 gap-y-2"><a class="hover:text-brass-300" href="{{ route('home') }}#krida">Lima Krida</a><a class="hover:text-brass-300" href="{{ route('home') }}#kegiatan">Kegiatan</a><a class="hover:text-brass-300" href="{{ route('home') }}#pendaftaran">Pendaftaran</a></div>
      </div>
    </footer>
  </div>

  <dialog id="swk-confirm-dialog" class="swk-confirm-dialog" aria-labelledby="swk-confirm-title" aria-describedby="swk-confirm-message">
    <div class="swk-confirm-card">
      <div class="swk-confirm-heading">
        <span id="swk-confirm-icon" class="swk-confirm-icon" aria-hidden="true"><i data-lucide="shield-question" class="h-5 w-5"></i></span>
        <button type="button" id="swk-confirm-close" class="swk-confirm-close" aria-label="Tutup dialog"><i data-lucide="x" class="h-4 w-4"></i></button>
      </div>
      <h2 id="swk-confirm-title" class="swk-confirm-title">Konfirmasi tindakan</h2>
      <p id="swk-confirm-message" class="swk-confirm-message"></p>
      <div class="swk-confirm-actions">
        <button type="button" id="swk-confirm-cancel" class="swk-confirm-cancel" autofocus>Batal</button>
        <button type="button" id="swk-confirm-accept" class="swk-confirm-accept">Lanjutkan</button>
      </div>
    </div>
  </dialog>
  <div id="swk-toast-stack" class="pointer-events-none fixed right-4 top-20 z-[70] flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-2" aria-live="polite" aria-atomic="false">
    @if(session('success'))<div class="swk-toast pointer-events-auto flex items-start gap-3 rounded-xl border border-saka-200 bg-surface p-4 text-sm text-saka-900 shadow-xl" role="status"><i data-lucide="circle-check" class="mt-0.5 h-5 w-5 shrink-0 text-saka-600"></i><p class="flex-1 leading-5">{{ session('success') }}</p><button type="button" data-dismiss-toast aria-label="Tutup notifikasi" class="rounded-md p-1 text-stone-400 hover:bg-stone-100 hover:text-stone-700"><i data-lucide="x" class="h-4 w-4"></i></button></div>@endif
    @if(session('login_notice'))@php($loginNotice = session('login_notice'))<div class="swk-toast login-notice login-notice-{{ $loginNotice['type'] ?? 'pending' }} pointer-events-auto flex items-start gap-3 rounded-xl border p-4 text-sm shadow-xl" role="status"><i data-lucide="{{ ($loginNotice['type'] ?? '') === 'pending' ? 'clock-3' : 'badge-check' }}" class="mt-0.5 h-5 w-5 shrink-0"></i><p class="flex-1 leading-5">{{ $loginNotice['message'] ?? '' }}</p><button type="button" data-dismiss-toast aria-label="Tutup notifikasi" class="rounded-md p-1 text-stone-500 hover:bg-black/5"><i data-lucide="x" class="h-4 w-4"></i></button></div>@endif
    @if($errors->any())<div class="swk-toast pointer-events-auto flex items-start gap-3 rounded-xl border border-maroon-200 bg-surface p-4 text-sm text-maroon-800 shadow-xl" role="alert"><i data-lucide="circle-alert" class="mt-0.5 h-5 w-5 shrink-0 text-maroon-600"></i><div class="flex-1 leading-5">{{ $errors->first() }}</div><button type="button" data-dismiss-toast aria-label="Tutup notifikasi" class="rounded-md p-1 text-stone-400 hover:bg-stone-100 hover:text-stone-700"><i data-lucide="x" class="h-4 w-4"></i></button></div>@endif
  </div>

  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script>
    (() => {
      if (window.lucide) window.lucide.createIcons();

      const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const menuButton = document.getElementById('btn-mobile-menu');
      const mobileMenu = document.getElementById('mobile-menu');
      if (menuButton && mobileMenu) { const setMenu = (open) => { mobileMenu.classList.toggle('hidden', !open); menuButton.setAttribute('aria-expanded', String(open)); menuButton.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu'); }; menuButton.addEventListener('click', () => setMenu(mobileMenu.classList.contains('hidden'))); mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMenu(false))); document.addEventListener('keydown', (event) => { if (event.key === 'Escape') setMenu(false); }); }
      document.querySelectorAll('[data-dismiss-toast]').forEach((button) => button.addEventListener('click', () => { const toast = button.closest('.swk-toast'); toast?.classList.add('is-leaving'); window.setTimeout(() => toast?.remove(), 220); }));
      document.querySelectorAll('.swk-toast').forEach((toast) => window.setTimeout(() => { if (!toast.isConnected) return; toast.classList.add('is-leaving'); window.setTimeout(() => toast.remove(), 220); }, 5600));

      const revealItems = document.querySelectorAll('[data-reveal]');
      if ('IntersectionObserver' in window && !reduceMotion) {
        const observer = new IntersectionObserver((entries) => entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); } }), { threshold: .12 });
        revealItems.forEach((item) => observer.observe(item));
      } else revealItems.forEach((item) => item.classList.add('is-visible'));

      document.querySelectorAll('[data-tilt]').forEach((card) => {
        if (reduceMotion || window.innerWidth < 768) return;
        card.addEventListener('pointermove', (event) => {
          if (event.pointerType === 'touch') return;
          const rect = card.getBoundingClientRect();
          const x = (event.clientX - rect.left) / rect.width;
          const y = (event.clientY - rect.top) / rect.height;
          card.style.setProperty('--mx', `${x * 100}%`); card.style.setProperty('--my', `${y * 100}%`);
          card.style.transform = `perspective(1100px) rotateX(${(0.5-y)*4}deg) rotateY(${(x-.5)*4}deg) translateY(-2px)`;
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
      });

      const host = document.getElementById('swk-terrain');
      if (!host || !window.THREE || reduceMotion) return;
      try {
        const mobile = window.matchMedia('(max-width: 640px)').matches;
        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: !mobile, powerPreference: 'low-power' });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, mobile ? 1 : 1.35));
        renderer.setSize(window.innerWidth, window.innerHeight);
        host.appendChild(renderer.domElement);
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(42, window.innerWidth/window.innerHeight, .1, 180);
        camera.position.set(0, 0, 44);
        const geometry = new THREE.PlaneGeometry(74, 45, mobile ? 28 : 54, mobile ? 18 : 34);
        const positions = geometry.attributes.position;
        for (let i=0;i<positions.count;i++) {
          const x=positions.getX(i), y=positions.getY(i);
          positions.setZ(i, Math.sin(x*.19+y*.07)*1.25 + Math.cos(y*.24-x*.045)*.9 + Math.sin((x+y)*.12)*.48);
        }
        geometry.computeVertexNormals();
        const terrain = new THREE.Mesh(geometry, new THREE.MeshBasicMaterial({ color: 0xD4AF37, wireframe: true, transparent: true, opacity: .56 }));
        terrain.rotation.x = -.16; scene.add(terrain);
        const starGeometry = new THREE.BufferGeometry();
        const starCount = mobile ? 24 : 72; const stars = new Float32Array(starCount*3);
        for(let i=0;i<starCount;i++){stars[i*3]=(Math.random()-.5)*68;stars[i*3+1]=(Math.random()-.5)*42;stars[i*3+2]=-3-Math.random()*10;}
        starGeometry.setAttribute('position',new THREE.BufferAttribute(stars,3));
        scene.add(new THREE.Points(starGeometry,new THREE.PointsMaterial({color:0x8B1E1E,size:.1,transparent:true,opacity:.55,sizeAttenuation:true})));
        let pointerX=0,pointerY=0,lastRender=0,raf=0;
        const onMove=(event)=>{pointerX=(event.clientX/window.innerWidth-.5);pointerY=(event.clientY/window.innerHeight-.5);};
        if(!mobile) window.addEventListener('pointermove',onMove,{passive:true});
        const render=(time=0)=>{raf=requestAnimationFrame(render);if(mobile && time-lastRender<130)return;lastRender=time;terrain.rotation.z += (pointerX*.035-terrain.rotation.z)*.018;terrain.rotation.x += (-.16-pointerY*.025-terrain.rotation.x)*.02;renderer.render(scene,camera);};
        render();
        let resizeTimer; window.addEventListener('resize',()=>{window.clearTimeout(resizeTimer);resizeTimer=window.setTimeout(()=>{camera.aspect=window.innerWidth/window.innerHeight;camera.updateProjectionMatrix();renderer.setSize(window.innerWidth,window.innerHeight);},120);},{passive:true});
        document.addEventListener('visibilitychange',()=>{if(document.hidden)cancelAnimationFrame(raf);else render();});
      } catch (error) { host.remove(); }
    })();
  </script>
  <script>
    (() => {
      const dialog = document.getElementById('swk-confirm-dialog');
      if (!dialog) return;
      const title = document.getElementById('swk-confirm-title');
      const message = document.getElementById('swk-confirm-message');
      const icon = document.getElementById('swk-confirm-icon');
      const cancelButton = document.getElementById('swk-confirm-cancel');
      const acceptButton = document.getElementById('swk-confirm-accept');
      const closeButton = document.getElementById('swk-confirm-close');
      let pendingForm = null;
      let submitter = null;
      const tones = {
        danger: { icon: 'trash-2', className: 'is-danger' },
        warning: { icon: 'key-round', className: 'is-warning' },
        success: { icon: 'circle-check', className: 'is-success' },
        primary: { icon: 'shield-question', className: '' },
      };
      const clearPending = () => { pendingForm = null; submitter = null; };
      const dismiss = () => { if (dialog.open) dialog.close(); clearPending(); };
      document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;
        if (form.dataset.confirmed === 'true') { delete form.dataset.confirmed; return; }
        event.preventDefault();
        if (typeof dialog.showModal !== 'function') {
          if (window.confirm(form.dataset.confirm)) { form.dataset.confirmed = 'true'; form.requestSubmit(event.submitter || undefined); }
          return;
        }
        pendingForm = form;
        submitter = event.submitter || null;
        const tone = tones[form.dataset.confirmTone] || tones.primary;
        title.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
        message.textContent = form.dataset.confirm;
        acceptButton.textContent = form.dataset.confirmAction || 'Lanjutkan';
        icon.className = `swk-confirm-icon ${tone.className}`.trim();
        acceptButton.className = `swk-confirm-accept ${tone.className}`.trim();
        icon.innerHTML = `<i data-lucide="${tone.icon}" class="h-5 w-5"></i>`;
        window.lucide?.createIcons();
        dialog.showModal();
        cancelButton.focus();
      }, true);
      const cancel = () => dismiss();
      cancelButton.addEventListener('click', cancel);
      closeButton.addEventListener('click', cancel);
      dialog.addEventListener('click', (event) => { if (event.target === dialog) dismiss(); });
      dialog.addEventListener('close', clearPending);
      acceptButton.addEventListener('click', () => {
        if (!pendingForm) return dismiss();
        const form = pendingForm;
        const button = submitter;
        dismiss();
        form.dataset.confirmed = 'true';
        if (button && button.form === form) form.requestSubmit(button);
        else form.requestSubmit();
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
