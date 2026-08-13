<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $dept['name'] ?> | <?= $dept['name_en'] ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600;700;800&family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #08091a;
  --bg2: #0d1025;
  --bg3: #111430;
  --gold: #f5a623;
  --gold2: #ffc947;
  --orange: #e8560a;
  --cyan: #00d4ff;
  --cyan2: #00ffe7;
  --text: #e8eaf6;
  --text2: #9aa0c4;
  --card: rgba(255,255,255,0.04);
  --border: rgba(245,166,35,0.18);
  --border2: rgba(0,212,255,0.18);
  --radius: 18px;
  --shadow: 0 8px 40px rgba(0,0,0,0.55);
  --glow-gold: 0 0 30px rgba(245,166,35,0.4);
  --glow-cyan: 0 0 30px rgba(0,212,255,0.35);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;font-size:16px;}
body{
  background:var(--bg);
  color:var(--text);
  font-family:'Sarabun','Inter',sans-serif;
  overflow-x:hidden;
  cursor:none;
}
::selection{background:rgba(245,166,35,0.3);color:#fff;}
::-webkit-scrollbar{width:6px;}
::-webkit-scrollbar-track{background:var(--bg2);}
::-webkit-scrollbar-thumb{background:var(--gold);border-radius:3px;}

/* ── Custom Cursor ── */
#cursor-dot{
  position:fixed;width:8px;height:8px;border-radius:50%;
  background:var(--gold);pointer-events:none;z-index:9999;
  transform:translate(-50%,-50%);transition:transform .08s,opacity .2s;
  box-shadow:0 0 14px 4px rgba(245,166,35,0.7);
}
#cursor-orb{
  position:fixed;width:42px;height:42px;border-radius:50%;pointer-events:none;
  z-index:9998;transform:translate(-50%,-50%);
  background:radial-gradient(circle,rgba(245,166,35,0.22) 0%,transparent 70%);
  transition:transform .18s ease,width .2s,height .2s;
  border:1px solid rgba(245,166,35,0.25);
}

/* ── NAV ── */
nav{
  position:fixed;top:0;left:0;right:0;z-index:1000;
  display:flex;align-items:center;justify-content:space-between;
  padding:0 5vw;height:70px;
  background:rgba(8,9,26,0);
  backdrop-filter:blur(0px);
  transition:background .4s,backdrop-filter .4s,box-shadow .4s;
}
nav.scrolled{
  background:rgba(8,9,26,0.92);
  backdrop-filter:blur(20px);
  box-shadow:0 2px 30px rgba(0,0,0,0.5);
  border-bottom:1px solid var(--border);
}
.nav-logo{
  display:flex;align-items:center;gap:12px;text-decoration:none;
}
.nav-logo-icon{
  width:42px;height:42px;border-radius:10px;
  background:linear-gradient(135deg,var(--gold),var(--orange));
  display:flex;align-items:center;justify-content:center;
  font-size:20px;box-shadow:var(--glow-gold);
}
.nav-logo-text{
  display:flex;flex-direction:column;line-height:1.1;
}
.nav-logo-text span:first-child{font-size:.7rem;color:var(--gold);letter-spacing:.1em;font-family:'Inter',sans-serif;font-weight:600;text-transform:uppercase;}
.nav-logo-text span:last-child{font-size:1rem;font-weight:700;color:#fff;}
.nav-links{display:flex;align-items:center;gap:8px;list-style:none;}
.nav-links a{
  color:var(--text2);text-decoration:none;font-size:.88rem;font-weight:500;
  padding:7px 14px;border-radius:8px;
  transition:color .25s,background .25s;letter-spacing:.02em;
}
.nav-links a:hover{color:var(--gold);background:rgba(245,166,35,0.1);}
.nav-cta{
  background:linear-gradient(135deg,var(--gold),var(--orange)) !important;
  color:#fff !important;padding:8px 20px !important;border-radius:25px !important;
  font-weight:700 !important;box-shadow:var(--glow-gold);
  transition:transform .2s,box-shadow .2s !important;
}
.nav-cta:hover{transform:translateY(-2px) scale(1.04) !important;box-shadow:0 0 40px rgba(245,166,35,0.6) !important;}
.nav-hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:8px;}
.nav-hamburger span{display:block;width:24px;height:2px;background:var(--gold);border-radius:2px;transition:.3s;}

/* ── HERO ── */
#hero{
  position:relative;width:100%;height:100vh;min-height:600px;
  display:flex;align-items:center;justify-content:center;
  overflow:hidden;
}
#hero-bg{
  position:absolute;inset:0;
  background:url('assets/hero.jpg') center/cover no-repeat;
  filter:brightness(.28) saturate(1.2);z-index:0;
}
#three-canvas{position:absolute;inset:0;z-index:1;}
.hero-overlay{
  position:absolute;inset:0;z-index:2;
  background:linear-gradient(135deg,rgba(8,9,26,.7) 0%,rgba(13,16,37,.4) 50%,rgba(8,9,26,.7) 100%);
}
.hero-content{
  position:relative;z-index:3;text-align:center;
  padding:0 5vw;max-width:900px;
}
.hero-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(245,166,35,0.12);border:1px solid rgba(245,166,35,0.3);
  border-radius:30px;padding:6px 18px;margin-bottom:28px;
  font-size:.8rem;color:var(--gold);letter-spacing:.12em;text-transform:uppercase;
  font-family:'Inter',sans-serif;font-weight:600;
  animation:fadeInDown .8s ease both;
}
.hero-badge::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--gold);animation:pulse 1.5s infinite;}
.hero-title{
  font-size:clamp(2.4rem,6vw,5rem);font-weight:800;line-height:1.1;
  margin-bottom:20px;letter-spacing:-.02em;
  animation:fadeInUp .9s .2s ease both;
}
.hero-title .gold{
  background:linear-gradient(135deg,var(--gold),var(--gold2));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  display:block;
}
.hero-sub{
  font-size:clamp(1rem,2.2vw,1.25rem);color:var(--text2);line-height:1.7;
  margin-bottom:40px;animation:fadeInUp .9s .35s ease both;max-width:650px;margin-left:auto;margin-right:auto;
}
.hero-btns{
  display:flex;gap:16px;justify-content:center;flex-wrap:wrap;
  animation:fadeInUp .9s .5s ease both;
}
.btn-primary{
  background:linear-gradient(135deg,var(--gold),var(--orange));
  color:#fff;border:none;padding:14px 36px;border-radius:50px;
  font-size:1rem;font-weight:700;cursor:pointer;text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;
  box-shadow:var(--glow-gold);transition:transform .2s,box-shadow .2s;
  font-family:'Sarabun',sans-serif;
}
.btn-primary:hover{transform:translateY(-3px) scale(1.04);box-shadow:0 0 50px rgba(245,166,35,.65);}
.btn-outline{
  background:transparent;color:var(--cyan);
  border:1.5px solid rgba(0,212,255,0.5);
  padding:14px 36px;border-radius:50px;
  font-size:1rem;font-weight:600;cursor:pointer;text-decoration:none;
  display:inline-flex;align-items:center;gap:8px;
  transition:transform .2s,background .2s,box-shadow .2s,border-color .2s;
  font-family:'Sarabun',sans-serif;
}
.btn-outline:hover{background:rgba(0,212,255,0.1);border-color:var(--cyan);box-shadow:var(--glow-cyan);transform:translateY(-3px);}
.hero-floating{
  position:absolute;z-index:2;pointer-events:none;font-size:1.6rem;
  animation:floatA 6s ease-in-out infinite;opacity:.6;
}
.hero-floating:nth-child(1){top:18%;left:8%;animation-delay:0s;}
.hero-floating:nth-child(2){top:28%;right:10%;animation-delay:1.2s;font-size:2rem;}
.hero-floating:nth-child(3){bottom:28%;left:12%;animation-delay:2.5s;font-size:1.2rem;}
.hero-floating:nth-child(4){top:60%;right:7%;animation-delay:.7s;}
.hero-floating:nth-child(5){bottom:18%;right:18%;animation-delay:3.2s;font-size:1.4rem;}
.hero-floating:nth-child(6){top:40%;left:5%;animation-delay:1.8s;font-size:1.1rem;}
.hero-scroll{
  position:absolute;bottom:32px;left:50%;transform:translateX(-50%);
  z-index:3;display:flex;flex-direction:column;align-items:center;gap:8px;
  animation:fadeInUp 1s 1s ease both;
}
.hero-scroll span{font-size:.72rem;color:var(--text2);letter-spacing:.15em;text-transform:uppercase;}
.scroll-line{width:1.5px;height:48px;background:linear-gradient(to bottom,var(--gold),transparent);animation:scrollLine 1.8s ease-in-out infinite;}

/* ── SECTION SHARED ── */
section{padding:100px 5vw;position:relative;}
.section-label{
  display:inline-block;font-size:.72rem;font-weight:700;letter-spacing:.2em;
  text-transform:uppercase;color:var(--gold);font-family:'Inter',sans-serif;
  padding:5px 16px;background:rgba(245,166,35,.1);border-radius:20px;
  border:1px solid rgba(245,166,35,.25);margin-bottom:16px;
}
.section-title{
  font-size:clamp(2rem,4.5vw,3.2rem);font-weight:800;line-height:1.15;
  letter-spacing:-.02em;margin-bottom:16px;
}
.section-title.center{text-align:center;}
.section-desc{color:var(--text2);font-size:1.05rem;line-height:1.8;max-width:640px;}
.section-desc.center{text-align:center;margin:0 auto;}
.reveal{opacity:0;transform:translateY(40px);transition:opacity .7s ease,transform .7s ease;}
.reveal.visible{opacity:1;transform:translateY(0);}
.reveal-title{opacity:0;transform:perspective(600px) rotateX(18deg) translateY(25px);transition:opacity .75s ease,transform .75s ease;}
.reveal-title.visible{opacity:1;transform:perspective(600px) rotateX(0deg) translateY(0);}
.container{max-width:1200px;margin:0 auto;}

/* ── STATS ── */
#stats{
  background:linear-gradient(135deg,var(--bg2) 0%,var(--bg3) 100%);
  padding:70px 5vw;border-top:1px solid var(--border);border-bottom:1px solid var(--border);
}
.stats-grid{
  display:grid;grid-template-columns:repeat(4,1fr);gap:2px;
  max-width:1000px;margin:0 auto;
}
.stat-card{
  text-align:center;padding:48px 20px;position:relative;
  border-right:1px solid var(--border);
}
.stat-card:last-child{border-right:none;}
.stat-num{
  font-size:clamp(3rem,5vw,4.2rem);font-weight:800;
  background:linear-gradient(135deg,var(--gold),var(--gold2));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  line-height:1;font-family:'Inter',sans-serif;
}
.stat-suffix{
  font-size:1.5rem;font-weight:700;
  background:linear-gradient(135deg,var(--gold),var(--orange));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.stat-label{font-size:.92rem;color:var(--text2);margin-top:8px;font-weight:500;}
.stat-icon{font-size:2rem;margin-bottom:12px;display:block;}

/* ── ABOUT ── */
#about{background:var(--bg);}
.about-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center;max-width:1200px;margin:0 auto;}
.about-img-wrap{position:relative;}
.about-img-frame{
  border-radius:var(--radius);overflow:hidden;position:relative;
  aspect-ratio:4/3;
  background:linear-gradient(135deg,var(--bg3),var(--bg2));
  border:1px solid var(--border);
}
.about-img-frame img{width:100%;height:100%;object-fit:cover;display:block;}
.about-img-frame::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,transparent 60%,rgba(245,166,35,.12));
}
.about-accent{
  position:absolute;bottom:-20px;right:-20px;
  width:120px;height:120px;border-radius:var(--radius);
  background:linear-gradient(135deg,var(--gold),var(--orange));
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  box-shadow:var(--glow-gold);z-index:2;
}
.about-accent strong{font-size:2.2rem;font-weight:800;color:#fff;line-height:1;font-family:'Inter',sans-serif;}
.about-accent span{font-size:.72rem;color:rgba(255,255,255,.85);letter-spacing:.08em;}
.about-badges{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px;}
.about-badge{
  display:flex;align-items:center;gap:7px;padding:8px 16px;
  border-radius:30px;border:1px solid var(--border);
  background:rgba(245,166,35,.07);font-size:.82rem;color:var(--gold);
  font-weight:600;
}
.about-badge::before{content:'✓';color:var(--gold);}
.about-info{display:flex;flex-direction:column;gap:24px;margin-top:32px;}
.about-info-item{display:flex;gap:14px;align-items:flex-start;}
.info-icon{
  width:42px;height:42px;border-radius:10px;flex-shrink:0;
  background:rgba(245,166,35,.12);border:1px solid var(--border);
  display:flex;align-items:center;justify-content:center;font-size:1.1rem;
}
.info-text strong{display:block;font-size:.92rem;color:var(--gold);margin-bottom:3px;}
.info-text span{font-size:.87rem;color:var(--text2);line-height:1.5;}

/* ── SERVICES ── */
#services{background:var(--bg2);}
.services-header{text-align:center;margin-bottom:60px;}
.services-grid{
  display:grid;grid-template-columns:repeat(3,1fr);gap:24px;
  max-width:1200px;margin:0 auto;
}
.service-card{
  background:var(--card);border:1px solid var(--border);
  border-radius:var(--radius);padding:36px 28px;
  transition:transform .15s ease,box-shadow .3s ease,border-color .3s ease;
  transform-style:preserve-3d;position:relative;overflow:hidden;
  cursor:default;
}
.service-card::before{
  content:'';position:absolute;inset:0;border-radius:var(--radius);
  background:radial-gradient(circle at var(--mx,50%) var(--my,50%),rgba(245,166,35,.12) 0%,transparent 60%);
  opacity:0;transition:opacity .3s;
}
.service-card:hover::before{opacity:1;}
.service-card:hover{border-color:rgba(245,166,35,.4);box-shadow:var(--glow-gold);}
.service-icon{
  font-size:2.4rem;margin-bottom:20px;display:block;
  filter:drop-shadow(0 0 12px rgba(245,166,35,.5));
}
.service-title{font-size:1.15rem;font-weight:700;margin-bottom:12px;color:#fff;}
.service-desc{font-size:.88rem;color:var(--text2);line-height:1.75;}
.service-shine{
  position:absolute;top:-100%;left:-60%;width:60%;height:300%;
  background:linear-gradient(105deg,transparent,rgba(255,255,255,.05),transparent);
  transform:skewX(-25deg);transition:top .6s ease;pointer-events:none;
}
.service-card:hover .service-shine{top:100%;}

/* ── PROJECTS ── */
#projects{background:var(--bg);}
.projects-header{text-align:center;margin-bottom:60px;}
.projects-grid{
  display:grid;grid-template-columns:repeat(3,1fr);gap:28px;
  max-width:1200px;margin:0 auto;
}
.project-card{
  border-radius:var(--radius);overflow:hidden;
  border:1px solid var(--border);
  background:var(--bg2);
  transform-style:preserve-3d;
  transition:transform .15s ease,box-shadow .3s ease;
  cursor:default;
}
.project-card:hover{box-shadow:0 20px 60px rgba(0,0,0,.6),var(--glow-gold);}
.project-img{
  aspect-ratio:16/9;overflow:hidden;position:relative;
}
.project-img img{
  width:100%;height:100%;object-fit:cover;display:block;
  transition:transform .5s ease;filter:brightness(.85);
}
.project-img-placeholder{
  width:100%;height:100%;
  background:linear-gradient(135deg,var(--bg3),#1a1f4a);
  display:flex;align-items:center;justify-content:center;
  font-size:3rem;
}
.project-card:hover .project-img img{transform:scale(1.07);}
.project-tag{
  position:absolute;top:14px;left:14px;
  background:linear-gradient(135deg,var(--gold),var(--orange));
  color:#fff;font-size:.72rem;font-weight:700;letter-spacing:.08em;
  padding:4px 12px;border-radius:20px;text-transform:uppercase;
}
.project-body{padding:24px;}
.project-name{font-size:1.05rem;font-weight:700;margin-bottom:8px;}
.project-meta{font-size:.82rem;color:var(--text2);}

/* ── TEAM ── */
#team{background:var(--bg2);}
.team-header{text-align:center;margin-bottom:60px;}
.team-grid{
  display:grid;grid-template-columns:repeat(3,1fr);gap:28px;
  max-width:1000px;margin:0 auto;
}
.team-card{
  background:var(--card);border:1px solid var(--border2);
  border-radius:var(--radius);overflow:hidden;text-align:center;
  transform-style:preserve-3d;
  transition:transform .15s ease,box-shadow .3s ease;
  cursor:default;position:relative;
}
.team-card:hover{border-color:rgba(0,212,255,.5);box-shadow:var(--glow-cyan);}
.team-img{
  aspect-ratio:1/1;overflow:hidden;position:relative;
  background:linear-gradient(135deg,var(--bg3),#1a1f4a);
}
.team-img img{width:100%;height:100%;object-fit:cover;object-position:top;display:block;filter:brightness(.9);}
.team-img-placeholder{
  width:100%;height:100%;
  display:flex;align-items:center;justify-content:center;
  font-size:4rem;background:linear-gradient(135deg,var(--bg3),#1c234e);
}
.team-gradient{
  position:absolute;bottom:0;left:0;right:0;height:50%;
  background:linear-gradient(to top,var(--bg2),transparent);
}
.team-body{padding:24px;}
.team-name{font-size:1rem;font-weight:700;margin-bottom:5px;}
.team-role{font-size:.8rem;color:var(--cyan);font-weight:600;margin-bottom:12px;}
.team-bio{font-size:.83rem;color:var(--text2);line-height:1.7;}
.team-shine{
  position:absolute;inset:0;border-radius:var(--radius);
  background:radial-gradient(circle at var(--mx,50%) var(--my,50%),rgba(0,212,255,.08) 0%,transparent 55%);
  opacity:0;transition:opacity .3s;pointer-events:none;
}
.team-card:hover .team-shine{opacity:1;}

/* ── TIMELINE ── */
#timeline-section{background:var(--bg);}
.timeline-header{text-align:center;margin-bottom:70px;}
.timeline-wrap{
  position:relative;max-width:820px;margin:0 auto;
  padding:20px 0;
}
.timeline-line{
  position:absolute;left:50%;top:0;bottom:0;width:2px;
  background:linear-gradient(to bottom,transparent,var(--gold),var(--cyan),transparent);
  transform:translateX(-50%);
}
.timeline-item{
  display:flex;align-items:flex-start;gap:0;margin-bottom:56px;
  position:relative;
}
.timeline-item:nth-child(odd){flex-direction:row;}
.timeline-item:nth-child(even){flex-direction:row-reverse;}
.timeline-side{width:50%;padding:0 44px;}
.timeline-item:nth-child(odd) .timeline-side:first-child{text-align:right;}
.timeline-item:nth-child(even) .timeline-side:last-child{text-align:left;}
.timeline-dot{
  position:absolute;left:50%;transform:translateX(-50%);
  width:48px;height:48px;border-radius:50%;top:0;z-index:2;
  background:linear-gradient(135deg,var(--gold),var(--orange));
  display:flex;align-items:center;justify-content:center;
  font-weight:800;font-size:.72rem;color:#fff;
  box-shadow:var(--glow-gold);font-family:'Inter',sans-serif;
  flex-shrink:0;letter-spacing:-.01em;
}
.timeline-year{
  font-size:.75rem;font-weight:700;color:var(--gold);
  letter-spacing:.14em;text-transform:uppercase;margin-bottom:8px;
  font-family:'Inter',sans-serif;
}
.timeline-title{font-size:1.05rem;font-weight:700;margin-bottom:8px;}
.timeline-desc{font-size:.87rem;color:var(--text2);line-height:1.7;}
.tl-card{
  background:var(--card);border:1px solid var(--border);
  border-radius:var(--radius);padding:24px;
  transition:border-color .3s,box-shadow .3s;
}
.tl-card:hover{border-color:rgba(245,166,35,.4);box-shadow:var(--glow-gold);}

/* ── CONTACT ── */
#contact{background:var(--bg2);}
.contact-grid{display:grid;grid-template-columns:1fr 1.4fr;gap:80px;max-width:1100px;margin:0 auto;align-items:start;}
.contact-info-title{font-size:1.6rem;font-weight:700;margin-bottom:8px;}
.contact-info-sub{font-size:.92rem;color:var(--text2);margin-bottom:36px;line-height:1.7;}
.contact-item{
  display:flex;gap:16px;align-items:flex-start;padding:16px 0;
  border-bottom:1px solid rgba(255,255,255,.06);
}
.c-icon{
  width:44px;height:44px;border-radius:10px;flex-shrink:0;
  background:linear-gradient(135deg,rgba(245,166,35,.15),rgba(232,86,10,.15));
  border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:1.1rem;
}
.c-label{font-size:.75rem;color:var(--text2);font-weight:600;letter-spacing:.06em;text-transform:uppercase;margin-bottom:4px;}
.c-value{font-size:.92rem;color:var(--text);font-weight:500;line-height:1.5;}

/* ── FORM ── */
.contact-form{
  background:var(--card);border:1px solid var(--border);
  border-radius:var(--radius);padding:40px;
}
.form-title{font-size:1.25rem;font-weight:700;margin-bottom:28px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
.form-group{display:flex;flex-direction:column;gap:7px;margin-bottom:18px;}
.form-group label{font-size:.82rem;color:var(--text2);font-weight:600;letter-spacing:.04em;}
.form-group input,
.form-group select,
.form-group textarea{
  background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);
  color:var(--text);border-radius:10px;padding:12px 16px;
  font-size:.9rem;font-family:'Sarabun',sans-serif;
  transition:border-color .25s,box-shadow .25s;outline:none;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus{
  border-color:rgba(245,166,35,.6);
  box-shadow:0 0 0 3px rgba(245,166,35,.12);
}
.form-group textarea{resize:vertical;min-height:110px;}
.form-group select option{background:var(--bg2);color:var(--text);}
.btn-submit{
  width:100%;background:linear-gradient(135deg,var(--gold),var(--orange));
  color:#fff;border:none;padding:15px;border-radius:12px;
  font-size:1rem;font-weight:700;cursor:pointer;
  font-family:'Sarabun',sans-serif;
  box-shadow:var(--glow-gold);
  transition:transform .2s,box-shadow .2s,opacity .2s;
  display:flex;align-items:center;justify-content:center;gap:10px;
}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 0 50px rgba(245,166,35,.6);}
.btn-submit:disabled{opacity:.6;cursor:not-allowed;transform:none;}
#form-msg{
  margin-top:16px;padding:14px 18px;border-radius:10px;
  font-size:.9rem;font-weight:600;display:none;text-align:center;
}
#form-msg.success{background:rgba(0,212,100,.12);border:1px solid rgba(0,212,100,.3);color:#00d464;}
#form-msg.error{background:rgba(232,86,10,.12);border:1px solid rgba(232,86,10,.3);color:var(--orange);}

#formMsg{
  margin-top:10px;padding:12px 16px;border-radius:8px;
  font-size:.9rem;font-weight:600;text-align:center;display:none;
}
#formMsg.success{background:rgba(0,212,100,.12);border:1px solid rgba(0,212,100,.3);color:#00d464;}
#formMsg.error{background:rgba(232,86,10,.12);border:1px solid rgba(232,86,10,.3);color:var(--orange);}

.btn{background:none;border:none;cursor:pointer;font-weight:600;padding:0;transition:all .3s ease;}
.btn-primary{
  display:inline-block;background:linear-gradient(135deg,var(--gold) 0%,var(--gold2) 100%);
  color:#000;padding:12px 28px;border-radius:8px;font-weight:700;
  transition:all .3s ease;border:none;cursor:pointer;font-size:.95rem;
  box-shadow:0 0 30px rgba(245,166,35,.4);
}
.btn-primary:hover{transform:translateY(-3px);box-shadow:0 0 50px rgba(245,166,35,.65);}

/* ── FOOTER ── */
footer{
  background:var(--bg);border-top:1px solid var(--border);
  padding:60px 5vw 30px;
}
.footer-grid{display:grid;grid-template-columns:1.8fr 1fr 1fr;gap:60px;max-width:1200px;margin:0 auto 50px;}
.footer-brand .nav-logo{margin-bottom:18px;}
.footer-desc{font-size:.88rem;color:var(--text2);line-height:1.8;max-width:300px;}
.footer-heading{font-size:.82rem;font-weight:700;color:var(--gold);letter-spacing:.12em;text-transform:uppercase;margin-bottom:18px;font-family:'Inter',sans-serif;}
.footer-links{list-style:none;display:flex;flex-direction:column;gap:10px;}
.footer-links a{color:var(--text2);text-decoration:none;font-size:.88rem;transition:color .2s;}
.footer-links a:hover{color:var(--gold);}
.footer-bottom{
  display:flex;justify-content:space-between;align-items:center;
  border-top:1px solid rgba(255,255,255,.06);padding-top:24px;
  max-width:1200px;margin:0 auto;
  font-size:.8rem;color:var(--text2);
}
.footer-socials{display:flex;gap:12px;}
.social-btn{
  width:36px;height:36px;border-radius:8px;
  border:1px solid var(--border);
  background:var(--card);display:flex;align-items:center;justify-content:center;
  font-size:.95rem;text-decoration:none;transition:border-color .2s,box-shadow .2s;cursor:pointer;
}
.social-btn:hover{border-color:var(--gold);box-shadow:var(--glow-gold);}

/* ── ANIMATIONS ── */
@keyframes floatA{
  0%,100%{transform:translateY(0) rotate(0deg);}
  33%{transform:translateY(-18px) rotate(5deg);}
  66%{transform:translateY(-8px) rotate(-3deg);}
}
@keyframes fadeInDown{from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeInUp{from{opacity:0;transform:translateY(30px);}to{opacity:1;transform:translateY(0);}}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1);}50%{opacity:.5;transform:scale(.7);}}
@keyframes scrollLine{0%{height:48px;opacity:1;}100%{height:0;opacity:0;}}

/* ── RESPONSIVE ── */
@media(max-width:900px){
  .nav-links{display:none;}
  .nav-hamburger{display:flex;}
  .nav-links.open{
    display:flex;flex-direction:column;position:fixed;
    top:70px;left:0;right:0;background:rgba(8,9,26,.97);
    padding:20px 5vw 30px;gap:4px;
    backdrop-filter:blur(20px);border-bottom:1px solid var(--border);z-index:999;
  }
  .about-grid{grid-template-columns:1fr;gap:50px;}
  .about-img-wrap{max-width:480px;margin:0 auto;}
  .stats-grid{grid-template-columns:repeat(2,1fr);}
  .stat-card{border-right:none;border-bottom:1px solid var(--border);}
  .stat-card:nth-child(odd){border-right:1px solid var(--border);}
  .stat-card:last-child{border-bottom:none;}
  .services-grid{grid-template-columns:repeat(2,1fr);}
  .projects-grid{grid-template-columns:1fr 1fr;}
  .team-grid{grid-template-columns:1fr 1fr;}
  .contact-grid{grid-template-columns:1fr;gap:50px;}
  .footer-grid{grid-template-columns:1fr 1fr;gap:40px;}
  .footer-brand{grid-column:1/-1;}
  .timeline-line{left:24px;}
  .timeline-item,.timeline-item:nth-child(even){flex-direction:column;margin-left:60px;}
  .timeline-side{width:100%;padding:0;}
  .timeline-item:nth-child(odd) .timeline-side:first-child{text-align:left;}
  .timeline-dot{left:0;transform:translateX(calc(-100% - 16px));}
  .timeline-item{margin-bottom:40px;}
  .timeline-wrap{padding-left:20px;}
}
@media(max-width:600px){
  section{padding:70px 5vw;}
  .services-grid{grid-template-columns:1fr;}
  .projects-grid{grid-template-columns:1fr;}
  .team-grid{grid-template-columns:1fr;}
  .form-row{grid-template-columns:1fr;}
  .hero-btns{flex-direction:column;align-items:center;}
  .footer-grid{grid-template-columns:1fr;}
  .footer-bottom{flex-direction:column;gap:16px;text-align:center;}
  .stats-grid{grid-template-columns:1fr 1fr;}
  .contact-form{padding:24px 20px;}
}
</style>
</head>
<body>

<!-- Custom cursor -->
<div id="cursor-dot"></div>
<div id="cursor-orb"></div>

<!-- ══ NAV ══ -->
<nav id="navbar">
  <a href="#hero" class="nav-logo">
    <div class="nav-logo-icon">🏗️</div>
    <div class="nav-logo-text">
      <span>Construction Dept</span>
      <span><?= $dept['name'] ?></span>
    </div>
  </a>
  <ul class="nav-links" id="nav-menu">
    <li><a href="#about">เกี่ยวกับ</a></li>
    <li><a href="#services">บริการ</a></li>
    <li><a href="#projects">โครงการ</a></li>
    <li><a href="#team">ทีมงาน</a></li>
    <li><a href="#timeline-section">ประวัติ</a></li>
    <li><a href="#contact" class="nav-cta">ติดต่อเรา</a></li>
  </ul>
  <div class="nav-hamburger" id="hamburger" onclick="toggleNav()">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ══ HERO ══ -->
<section id="hero">
  <div id="hero-bg"></div>
  <canvas id="three-canvas"></canvas>
  <div class="hero-overlay"></div>

  <!-- Floating construction icons -->
  <div class="hero-floating">🏗️</div>
  <div class="hero-floating">🏢</div>
  <div class="hero-floating">⚙️</div>
  <div class="hero-floating">🪛</div>
  <div class="hero-floating">📐</div>
  <div class="hero-floating">🔩</div>

  <div class="hero-content">
    <div class="hero-badge">
      <span>ก่อตั้งปี <?= $dept['founded'] ?> · ประสบการณ์กว่า <?= $dept['years'] ?> ปี</span>
    </div>
    <h1 class="hero-title">
      สร้างอนาคต
      <span class="gold"><?= $dept['name_en'] ?></span>
      ด้วยมาตรฐานระดับโลก
    </h1>
    <p class="hero-sub">
      ผู้นำด้านการก่อสร้างครบวงจร ด้วยทีมวิศวกรและสถาปนิกมืออาชีพกว่า
      <?= $dept['engineers'] ?> คน ผ่านโครงการมากกว่า <?= $dept['projects'] ?> โครงการ
      มูลค่ารวมกว่า 20,000 ล้านบาท
    </p>
    <div class="hero-btns">
      <a href="#contact" class="btn-primary">📞 ปรึกษาฟรี</a>
      <a href="#projects" class="btn-outline">📁 ดูโครงการ</a>
    </div>
  </div>

  <div class="hero-scroll">
    <span>Scroll</span>
    <div class="scroll-line"></div>
  </div>
</section>

<!-- ══ STATS ══ -->
<section id="stats">
  <div class="stats-grid">
    <div class="stat-card reveal">
      <span class="stat-icon">🏗️</span>
      <div class="stat-num" data-target="<?= $dept['projects'] ?>">0</div>
      <div class="stat-label">โครงการแล้วเสร็จ</div>
    </div>
    <div class="stat-card reveal" style="transition-delay:.08s">
      <span class="stat-icon">👷</span>
      <div class="stat-num" data-target="<?= $dept['engineers'] ?>">0</div>
      <div class="stat-label">วิศวกรและผู้เชี่ยวชาญ</div>
    </div>
    <div class="stat-card reveal" style="transition-delay:.16s">
      <span class="stat-icon">📅</span>
      <div class="stat-num" data-target="<?= $dept['years'] ?>">0</div>
      <div class="stat-label">ปีประสบการณ์</div>
    </div>
    <div class="stat-card reveal" style="transition-delay:.24s">
      <span class="stat-icon">⭐</span>
      <div><span class="stat-num" data-target="<?= $dept['satisfy'] ?>">0</span><span class="stat-suffix">%</span></div>
      <div class="stat-label">ความพึงพอใจลูกค้า</div>
    </div>
  </div>
</section>

<!-- ══ ABOUT ══ -->
<section id="about">
  <div class="about-grid container">
    <div class="about-img-wrap reveal">
      <div class="about-img-frame">
        <img src="assets/hero.jpg" alt="<?= $dept['name'] ?>"
             onerror="this.style.display='none';this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-size:6rem;\'>🏗️</div>'">
      </div>
      <div class="about-accent">
        <strong><?= $dept['years'] ?></strong>
        <span>ปีประสบการณ์</span>
      </div>
    </div>
    <div class="reveal" style="transition-delay:.1s">
      <span class="section-label">เกี่ยวกับเรา</span>
      <h2 class="section-title reveal-title"><?= $dept['name'] ?></h2>
      <p class="section-desc" style="margin-bottom:24px;">
        เราคือ<?= $dept['name'] ?>มืออาชีพที่ดำเนินงานมากว่า <?= $dept['years'] ?> ปี
        ด้วยความเชี่ยวชาญด้านโครงสร้างอาคารสูง โรงงานอุตสาหกรรม
        และโครงสร้างพื้นฐาน เราพร้อมส่งมอบงานคุณภาพระดับสากลทุกโครงการ
      </p>
      <div class="about-badges">
        <div class="about-badge">ISO 9001:2015</div>
        <div class="about-badge">ISO 14001:2015</div>
        <div class="about-badge">BIM Certified</div>
        <div class="about-badge">Green Building</div>
      </div>
      <div class="about-info">
        <div class="about-info-item">
          <div class="info-icon">📞</div>
          <div class="info-text">
            <strong>โทรศัพท์</strong>
            <span><?= htmlspecialchars($dept['phone']) ?></span>
          </div>
        </div>
        <div class="about-info-item">
          <div class="info-icon">📧</div>
          <div class="info-text">
            <strong>อีเมล</strong>
            <span><?= htmlspecialchars($dept['email']) ?></span>
          </div>
        </div>
        <div class="about-info-item">
          <div class="info-icon">📍</div>
          <div class="info-text">
            <strong>ที่ตั้ง</strong>
            <span><?= htmlspecialchars($dept['address']) ?></span>
          </div>
        </div>
        <div class="about-info-item">
          <div class="info-icon">🕐</div>
          <div class="info-text">
            <strong>เวลาทำการ</strong>
            <span><?= htmlspecialchars($dept['hours']) ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ SERVICES ══ -->
<section id="services">
  <div class="container">
    <div class="services-header reveal">
      <span class="section-label">บริการของเรา</span>
      <h2 class="section-title center reveal-title">ครบครันทุกด้านการก่อสร้าง</h2>
      <p class="section-desc center" style="margin-top:12px;">
        เราให้บริการครบวงจรตั้งแต่ออกแบบ ก่อสร้าง จนถึงส่งมอบ
        ด้วยทีมผู้เชี่ยวชาญในทุกสาขา
      </p>
    </div>
    <div class="services-grid">
      <?php foreach($services as $i=>$s): ?>
      <div class="service-card reveal" style="transition-delay:<?= $i * 0.08 ?>s">
        <div class="service-shine"></div>
        <span class="service-icon"><?= $s['icon'] ?></span>
        <div class="service-title"><?= htmlspecialchars($s['title']) ?></div>
        <p class="service-desc"><?= htmlspecialchars($s['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ PROJECTS ══ -->
<section id="projects">
  <div class="container">
    <div class="projects-header reveal">
      <span class="section-label">ผลงานโครงการ</span>
      <h2 class="section-title center reveal-title">โครงการที่ภาคภูมิใจ</h2>
      <p class="section-desc center" style="margin-top:12px;">
        ตัวอย่างโครงการล่าสุดที่เราได้รับความไว้วางใจให้ดำเนินการ
      </p>
    </div>
    <div class="projects-grid">
      <?php foreach($projects_list as $i=>$p): ?>
      <div class="project-card reveal" style="transition-delay:<?= $i * 0.1 ?>s">
        <div class="project-img">
          <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
          <div class="project-img-placeholder" style="display:none">🏗️</div>
          <div class="project-tag"><?= htmlspecialchars($p['tag']) ?></div>
        </div>
        <div class="project-body">
          <div class="project-name"><?= htmlspecialchars($p['name']) ?></div>
          <div class="project-meta"><?= htmlspecialchars($p['meta']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ TEAM ══ -->
<section id="team">
  <div class="container">
    <div class="team-header reveal">
      <span class="section-label">ทีมงาน</span>
      <h2 class="section-title center reveal-title">ผู้เชี่ยวชาญของเรา</h2>
      <p class="section-desc center" style="margin-top:12px;">
        ทีมวิศวกรและผู้เชี่ยวชาญที่มากด้วยประสบการณ์และความทุ่มเท
      </p>
    </div>
    <div class="team-grid">
      <?php foreach($team as $i=>$m): ?>
      <div class="team-card reveal" style="transition-delay:<?= $i * 0.12 ?>s">
        <div class="team-shine"></div>
        <div class="team-img">
          <img src="<?= htmlspecialchars($m['img']) ?>" alt="<?= htmlspecialchars($m['name']) ?>"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
          <div class="team-img-placeholder" style="display:none">👷</div>
          <div class="team-gradient"></div>
        </div>
        <div class="team-body">
          <div class="team-name"><?= htmlspecialchars($m['name']) ?></div>
          <div class="team-role"><?= htmlspecialchars($m['role']) ?></div>
          <p class="team-bio"><?= htmlspecialchars($m['bio']) ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ TIMELINE ══ -->
<section id="timeline-section">
  <div class="container">
    <div class="timeline-header reveal">
      <span class="section-label">ประวัติและความเป็นมา</span>
      <h2 class="section-title center reveal-title">เส้นทางความสำเร็จ <?= $dept['years'] ?> ปี</h2>
    </div>
    <div class="timeline-wrap">
      <div class="timeline-line"></div>
      <?php foreach($timeline as $i=>$t): ?>
      <div class="timeline-item reveal" style="transition-delay:<?= $i * 0.1 ?>s">
        <?php if($i % 2 === 0): ?>
          <div class="timeline-side">
            <div class="tl-card">
              <div class="timeline-year"><?= htmlspecialchars($t['year']) ?></div>
              <div class="timeline-title"><?= htmlspecialchars($t['title']) ?></div>
              <p class="timeline-desc"><?= htmlspecialchars($t['desc']) ?></p>
            </div>
          </div>
          <div class="timeline-dot"><?= htmlspecialchars($t['year']) ?></div>
          <div class="timeline-side"></div>
        <?php else: ?>
          <div class="timeline-side"></div>
          <div class="timeline-dot"><?= htmlspecialchars($t['year']) ?></div>
          <div class="timeline-side">
            <div class="tl-card">
              <div class="timeline-year"><?= htmlspecialchars($t['year']) ?></div>
              <div class="timeline-title"><?= htmlspecialchars($t['title']) ?></div>
              <p class="timeline-desc"><?= htmlspecialchars($t['desc']) ?></p>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ ACTIVITIES / EVENTS ══ -->
<section id="activities">
  <div class="container">
    <div class="activities-header reveal">
      <span class="section-label">กิจกรรมและอีเวนต์</span>
      <h2 class="section-title center reveal-title">จัดการกิจกรรม</h2>
      <p style="text-align: center; color: #a0c4ff; margin-top: 15px; font-size: 14px;">
        📖 <strong>แสดงผล (Read-Only):</strong> ใช้ phpMyAdmin หรือ API ในการแก้ไข เพิ่ม ลบ กิจกรรม
      </p>
    </div>

    <!-- Add Activity Form (Hidden - Backend only) -->
    <div class="add-activity-form reveal" style="max-width: 500px; margin: 0 auto 40px; display: none;">
      <h3>เพิ่มกิจกรรมใหม่</h3>
      <form id="addActivityForm">
        <div class="form-group">
          <label>ชื่อกิจกรรม *</label>
          <input type="text" id="actTitle" name="title" required>
        </div>
        <div class="form-group">
          <label>รายละเอียด</label>
          <textarea id="actDescription" name="description" rows="3"></textarea>
        </div>
        <div class="form-group">
          <label>วันที่จัดกิจกรรม *</label>
          <input type="date" id="actDate" name="date" required>
        </div>
        <div class="form-group">
          <label>สถานที่</label>
          <input type="text" id="actLocation" name="location">
        </div>
        <div class="form-group">
          <label>สถานะ</label>
          <select id="actStatus" name="status">
            <option value="upcoming">กำลังจะมา (Upcoming)</option>
            <option value="ongoing">กำลังดำเนิน (Ongoing)</option>
            <option value="completed">เสร็จสิ้น (Completed)</option>
            <option value="cancelled">ยกเลิก (Cancelled)</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">➕ เพิ่มกิจกรรม</button>
        <div id="formMsg" style="margin-top: 10px; display: none;"></div>
      </form>
    </div>

    <!-- Activities List -->
    <div class="activities-list reveal">
      <div id="activitiesContainer" style="display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));">
        <div style="grid-column: 1/-1; text-align: center;">⏳ กำลังโหลดข้อมูล...</div>
      </div>
    </div>
  </div>

  <style>
    #activities { padding: 80px 0; }
    .activities-header { margin-bottom: 40px; }
    .add-activity-form {
      background: linear-gradient(135deg, rgba(30,50,120,0.1) 0%, rgba(0,212,255,0.08) 100%);
      border: 2px solid rgba(0,212,255,0.3);
      border-radius: 12px;
      padding: 30px;
      backdrop-filter: blur(10px);
    }
    .add-activity-form h3 { color: #fff; margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; color: #a0c4ff; font-size: 14px; margin-bottom: 5px; }
    .form-group input,
    .form-group textarea,
    .form-group select {
      width: 100%;
      padding: 10px;
      border: 1px solid rgba(0,212,255,0.3);
      border-radius: 6px;
      background: rgba(20,30,80,0.6);
      color: #fff;
      font-family: inherit;
    }
    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
      outline: none;
      border-color: #00d4ff;
      box-shadow: 0 0 10px rgba(0,212,255,0.3);
    }
    .activities-list { margin-top: 50px; }

    .activity-card {
      background: linear-gradient(135deg, rgba(30,50,120,0.2) 0%, rgba(0,212,255,0.1) 100%);
      border: 2px solid rgba(0,212,255,0.3);
      border-radius: 12px;
      padding: 20px;
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }
    .activity-card:hover {
      border-color: #00d4ff;
      box-shadow: 0 0 20px rgba(0,212,255,0.2);
      transform: translateY(-5px);
    }

    .activity-date { color: #f5a623; font-weight: bold; font-size: 12px; }
    .activity-title { color: #fff; font-size: 18px; font-weight: 600; margin: 8px 0; }
    .activity-status {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 10px;
    }
    .activity-status.upcoming { background: rgba(0,212,255,0.3); color: #00d4ff; }
    .activity-status.ongoing { background: rgba(245,166,35,0.3); color: #f5a623; }
    .activity-status.completed { background: rgba(76,175,80,0.3); color: #4caf50; }
    .activity-status.cancelled { background: rgba(244,67,54,0.3); color: #f44336; }

    .activity-desc { color: #a0c4ff; font-size: 14px; margin: 10px 0; }
    .activity-location { color: #888; font-size: 13px; margin: 5px 0; }
    .activity-meta { margin: 10px 0 15px; }

    .activity-actions {
      display: flex;
      gap: 8px;
      margin-top: 15px;
    }
    .activity-actions button {
      flex: 1;
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-edit {
      background: rgba(245,166,35,0.4);
      color: #f5a623;
      border: 1px solid #f5a623;
    }
    .btn-edit:hover { background: rgba(245,166,35,0.6); }
    .btn-delete {
      background: rgba(244,67,54,0.4);
      color: #f44336;
      border: 1px solid #f44336;
    }
    .btn-delete:hover { background: rgba(244,67,54,0.6); }
  </style>
</section>

<!-- ══ CONTACT ══ -->
<section id="contact">
  <div class="contact-grid container">
    <!-- Left: info -->
    <div class="reveal">
      <span class="section-label">ติดต่อเรา</span>
      <h2 class="section-title reveal-title">พูดคุยกับทีมงาน</h2>
      <p class="contact-info-sub">
        พร้อมให้คำปรึกษาและข้อมูลโครงการตลอดเวลาทำการ
        ทีมงานผู้เชี่ยวชาญพร้อมตอบทุกคำถาม
      </p>
      <div class="contact-item">
        <div class="c-icon">📞</div>
        <div>
          <div class="c-label">โทรศัพท์</div>
          <div class="c-value"><?= htmlspecialchars($dept['phone']) ?></div>
        </div>
      </div>
      <div class="contact-item">
        <div class="c-icon">📧</div>
        <div>
          <div class="c-label">อีเมล</div>
          <div class="c-value"><?= htmlspecialchars($dept['email']) ?></div>
        </div>
      </div>
      <div class="contact-item">
        <div class="c-icon">📍</div>
        <div>
          <div class="c-label">ที่อยู่</div>
          <div class="c-value"><?= htmlspecialchars($dept['address']) ?></div>
        </div>
      </div>
      <div class="contact-item" style="border-bottom:none">
        <div class="c-icon">🕐</div>
        <div>
          <div class="c-label">เวลาทำการ</div>
          <div class="c-value"><?= htmlspecialchars($dept['hours']) ?></div>
        </div>
      </div>
    </div>

    <!-- Right: form -->
    <div class="contact-form reveal" style="transition-delay:.15s">
      <div class="form-title">📨 ส่งข้อความถึงเรา</div>
      <form id="contactForm" novalidate>
        <div class="form-row">
          <div class="form-group">
            <label>ชื่อ-นามสกุล *</label>
            <input type="text" name="name" placeholder="กรอกชื่อของคุณ" required>
          </div>
          <div class="form-group">
            <label>เบอร์โทรศัพท์ *</label>
            <input type="tel" name="phone" placeholder="0xx-xxx-xxxx" required>
          </div>
        </div>
        <div class="form-group">
          <label>อีเมล</label>
          <input type="email" name="email" placeholder="email@example.com">
        </div>
        <div class="form-group">
          <label>บริการที่สนใจ</label>
          <select name="service">
            <option value="">-- เลือกบริการ --</option>
            <?php foreach($services as $s): ?>
            <option value="<?= htmlspecialchars($s['title']) ?>">
              <?= htmlspecialchars($s['icon'].' '.$s['title']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>รายละเอียดโครงการ</label>
          <textarea name="message" placeholder="อธิบายโครงการหรือความต้องการของคุณ..."></textarea>
        </div>
        <button type="submit" class="btn-submit" id="submitBtn">
          <span id="submitText">📤 ส่งข้อมูล</span>
        </button>
        <div id="form-msg"></div>
      </form>
    </div>
  </div>
</section>

<!-- ══ FOOTER ══ -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
        <div class="nav-logo-icon">🏗️</div>
        <div class="nav-logo-text">
          <span>Construction Dept</span>
          <span><?= $dept['name'] ?></span>
        </div>
      </div>
      <p class="footer-desc">
        <?= $dept['name'] ?> ผู้นำด้านก่อสร้างครบวงจร
        ด้วยประสบการณ์กว่า <?= $dept['years'] ?> ปี ก่อตั้งปี <?= $dept['founded'] ?>
        มุ่งมั่นสู่ความเป็นเลิศด้านวิศวกรรมและสถาปัตยกรรม
      </p>
    </div>
    <div>
      <div class="footer-heading">เมนูหลัก</div>
      <ul class="footer-links">
        <li><a href="#about">เกี่ยวกับเรา</a></li>
        <li><a href="#services">บริการ</a></li>
        <li><a href="#projects">โครงการ</a></li>
        <li><a href="#team">ทีมงาน</a></li>
        <li><a href="#timeline-section">ประวัติ</a></li>
        <li><a href="#contact">ติดต่อเรา</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-heading">บริการ</div>
      <ul class="footer-links">
        <?php foreach($services as $s): ?>
        <li><a href="#services"><?= htmlspecialchars($s['icon'].' '.$s['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© <?= date('Y') ?> <?= $dept['name'] ?> · <?= $dept['name_en'] ?> · All rights reserved</span>
    <div class="footer-socials">
      <a href="#" class="social-btn" title="Facebook">📘</a>
      <a href="#" class="social-btn" title="LINE">💬</a>
      <a href="#" class="social-btn" title="Instagram">📸</a>
      <a href="mailto:<?= htmlspecialchars($dept['email']) ?>" class="social-btn" title="Email">📧</a>
    </div>
  </div>
</footer>

<!-- Three.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

<script>
/* ══════════════════════════════════════════════════
   1. CUSTOM CURSOR
══════════════════════════════════════════════════ */
const cursorDot = document.getElementById('cursor-dot');
const cursorOrb = document.getElementById('cursor-orb');
let mouseX = 0, mouseY = 0, orbX = 0, orbY = 0;

document.addEventListener('mousemove', e => {
  mouseX = e.clientX;
  mouseY = e.clientY;
  cursorDot.style.left = mouseX + 'px';
  cursorDot.style.top  = mouseY + 'px';
});

(function animateOrb() {
  orbX += (mouseX - orbX) * 0.12;
  orbY += (mouseY - orbY) * 0.12;
  cursorOrb.style.left = orbX + 'px';
  cursorOrb.style.top  = orbY + 'px';
  requestAnimationFrame(animateOrb);
})();

// Orb expands on interactive elements
document.querySelectorAll('a,button,.service-card,.project-card,.team-card,.tl-card').forEach(el => {
  el.addEventListener('mouseenter', () => { cursorOrb.style.width = '72px'; cursorOrb.style.height = '72px'; });
  el.addEventListener('mouseleave', () => { cursorOrb.style.width = '42px'; cursorOrb.style.height = '42px'; });
});

/* ══════════════════════════════════════════════════
   2. THREE.JS HERO SCENE
══════════════════════════════════════════════════ */
(function initThreeJS() {
  const canvas   = document.getElementById('three-canvas');
  const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.setSize(window.innerWidth, window.innerHeight);

  const scene  = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 1000);
  camera.position.set(0, 2, 22);

  // Lighting
  scene.add(new THREE.AmbientLight(0xffffff, 0.3));
  const goldLight = new THREE.PointLight(0xf5a623, 2.5, 60);
  goldLight.position.set(-10, 12, 5);
  scene.add(goldLight);
  const cyanLight = new THREE.PointLight(0x00d4ff, 2.0, 50);
  cyanLight.position.set(12, 8, 2);
  scene.add(cyanLight);

  // City buildings
  const bldMat = new THREE.MeshStandardMaterial({
    color: 0x1a2060, transparent: true, opacity: 0.75, metalness: 0.6, roughness: 0.3
  });
  const bldData = [
    { x:-14, h:10, z:0 }, { x:-10, h:7,  z:0 }, { x:-6,  h:12, z:-2 },
    { x:-2,  h:9,  z:0 }, { x:2,   h:11, z:0 }, { x:6,   h:13, z:-2 },
    { x:10,  h:8,  z:0 }, { x:14,  h:10, z:0 },
    { x:-17, h:6,  z:-5}, { x:-8,  h:8,  z:-5}, { x:0,   h:14, z:-5 },
    { x:8,   h:7,  z:-5}, { x:17,  h:6,  z:-5},
  ];
  const buildings = [];
  bldData.forEach((b, i) => {
    const geo  = new THREE.BoxGeometry(2.8, b.h, 0.8 + (i % 3) * 0.6);
    const mat  = bldMat.clone();
    const mesh = new THREE.Mesh(geo, mat);
    mesh.position.set(b.x, -7 + b.h / 2, b.z);
    scene.add(mesh);
    buildings.push(mesh);
    // Wireframe edges
    const edges = new THREE.LineSegments(
      new THREE.EdgesGeometry(geo),
      new THREE.LineBasicMaterial({ color: 0x2a3580, transparent: true, opacity: 0.5 })
    );
    mesh.add(edges);
  });

  // Wireframe sphere
  const sphere = new THREE.Mesh(
    new THREE.SphereGeometry(4, 18, 18),
    new THREE.MeshBasicMaterial({ color: 0xf5a623, wireframe: true, transparent: true, opacity: 0.18 })
  );
  sphere.position.set(-8, 3, 0);
  scene.add(sphere);

  // Wireframe cube
  const cube = new THREE.Mesh(
    new THREE.BoxGeometry(3.5, 3.5, 3.5),
    new THREE.MeshBasicMaterial({ color: 0x00d4ff, wireframe: true, transparent: true, opacity: 0.22 })
  );
  cube.position.set(9, 4, 0);
  scene.add(cube);

  // Torus rings
  const toriDefs = [
    { r: 5.5, tube: 0.06, col: 0xf5a623, op: 0.25 },
    { r: 7.0, tube: 0.05, col: 0x00d4ff, op: 0.18 },
    { r: 9.0, tube: 0.04, col: 0xf5a623, op: 0.12 },
  ];
  const tori = toriDefs.map(d => {
    const m = new THREE.Mesh(
      new THREE.TorusGeometry(d.r, d.tube, 16, 80),
      new THREE.MeshBasicMaterial({ color: d.col, transparent: true, opacity: d.op })
    );
    m.position.set(0, 0, -7 - toriDefs.indexOf(d) * 1.5);
    m.rotation.x = Math.PI / 2;
    scene.add(m);
    return m;
  });

  // Gold particles — 1800 pts
  const gpCount = 1800;
  const gpPos   = new Float32Array(gpCount * 3);
  for (let i = 0; i < gpCount * 3; i++) gpPos[i] = (Math.random() - 0.5) * 90;
  const gpGeo = new THREE.BufferGeometry();
  gpGeo.setAttribute('position', new THREE.BufferAttribute(gpPos, 3));
  const gpMesh = new THREE.Points(gpGeo,
    new THREE.PointsMaterial({ color: 0xf5a623, size: 0.12, transparent: true, opacity: 0.6 })
  );
  scene.add(gpMesh);

  // Cyan particles — 600 pts
  const cpCount = 600;
  const cpPos   = new Float32Array(cpCount * 3);
  for (let i = 0; i < cpCount * 3; i++) cpPos[i] = (Math.random() - 0.5) * 70;
  const cpGeo = new THREE.BufferGeometry();
  cpGeo.setAttribute('position', new THREE.BufferAttribute(cpPos, 3));
  const cpMesh = new THREE.Points(cpGeo,
    new THREE.PointsMaterial({ color: 0x00d4ff, size: 0.18, transparent: true, opacity: 0.5 })
  );
  scene.add(cpMesh);

  // Mouse parallax
  let mx = 0, my = 0;
  document.addEventListener('mousemove', e => {
    mx = (e.clientX / window.innerWidth  - 0.5) * 2;
    my = (e.clientY / window.innerHeight - 0.5) * 2;
  });

  // Resize handler
  window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
  });

  let t = 0;
  (function animate() {
    requestAnimationFrame(animate);
    t += 0.008;

    // Mouse-driven camera parallax
    camera.position.x += (mx * 3 - camera.position.x) * 0.04;
    camera.position.y += (my * 1.5 + 2 - camera.position.y) * 0.04;
    camera.lookAt(0, -2, 0);

    // Wireframe rotations
    sphere.rotation.x += 0.005; sphere.rotation.y += 0.007;
    cube.rotation.x   += 0.006; cube.rotation.y   += 0.009; cube.rotation.z += 0.003;

    // Torus animations
    tori[0].rotation.z += 0.004;
    tori[1].rotation.z -= 0.003; tori[1].rotation.x += 0.002;
    tori[2].rotation.z += 0.002;

    // Particle drift
    gpMesh.rotation.y += 0.0012; gpMesh.rotation.x += 0.0005;
    cpMesh.rotation.y -= 0.0015; cpMesh.rotation.x += 0.0008;

    // Building opacity pulse
    buildings.forEach((b, i) => {
      b.material.opacity = 0.6 + Math.sin(t + i * 0.7) * 0.15;
    });

    // Orbiting lights
    goldLight.position.x = Math.sin(t * 0.6) * 15;
    goldLight.position.z = Math.cos(t * 0.6) * 10;
    cyanLight.position.x = Math.cos(t * 0.5) * 12;
    cyanLight.position.z = Math.sin(t * 0.5) * 8;

    renderer.render(scene, camera);
  })();
})();

/* ══════════════════════════════════════════════════
   3. NAVBAR SCROLL BEHAVIOUR
══════════════════════════════════════════════════ */
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 60);
});

function toggleNav() {
  document.getElementById('nav-menu').classList.toggle('open');
}

// Close mobile menu on link click
document.querySelectorAll('#nav-menu a').forEach(a => {
  a.addEventListener('click', () => {
    document.getElementById('nav-menu').classList.remove('open');
  });
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

/* ══════════════════════════════════════════════════
   4. SCROLL REVEAL (IntersectionObserver)
══════════════════════════════════════════════════ */
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      revealObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

document.querySelectorAll('.reveal, .reveal-title').forEach(el => revealObserver.observe(el));

/* ══════════════════════════════════════════════════
   5. COUNTER ANIMATION
══════════════════════════════════════════════════ */
const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (!e.isIntersecting) return;
    const el     = e.target;
    const target = parseInt(el.dataset.target, 10);
    const dur    = 1800; // ms
    const fps    = 60;
    const step   = target / (dur / (1000 / fps));
    let current  = 0;
    const timer  = setInterval(() => {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      el.textContent = Math.round(current);
    }, 1000 / fps);
    counterObserver.unobserve(el);
  });
}, { threshold: 0.5 });

document.querySelectorAll('.stat-num[data-target]').forEach(el => counterObserver.observe(el));

/* ══════════════════════════════════════════════════
   6. 3D CARD TILT + SPECULAR SHINE
══════════════════════════════════════════════════ */
function applyTilt(selector) {
  document.querySelectorAll(selector).forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const cx   = rect.left + rect.width  / 2;
      const cy   = rect.top  + rect.height / 2;
      const dx   = (e.clientX - cx) / rect.width;
      const dy   = (e.clientY - cy) / rect.height;
      card.style.transform = `perspective(900px) rotateY(${dx * 12}deg) rotateX(${-dy * 10}deg) translateZ(10px)`;
      // Specular highlight position (for CSS radial-gradient trick)
      const pctX = ((e.clientX - rect.left) / rect.width)  * 100;
      const pctY = ((e.clientY - rect.top)  / rect.height) * 100;
      card.style.setProperty('--mx', pctX + '%');
      card.style.setProperty('--my', pctY + '%');
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(900px) rotateY(0deg) rotateX(0deg) translateZ(0)';
    });
  });
}
applyTilt('.service-card');
applyTilt('.project-card');
applyTilt('.team-card');
applyTilt('.tl-card');

/* ══════════════════════════════════════════════════
   7. ACTIVITIES MANAGEMENT
══════════════════════════════════════════════════ */

// Load activities on page load
async function loadActivities() {
  try {
    const response = await fetch('/activities');
    const data = await response.json();
    if (data.status === 'success') {
      displayActivities(data.data);
    }
  } catch (err) {
    console.error('Error loading activities:', err);
    document.getElementById('activitiesContainer').innerHTML = 
      '<div style="grid-column: 1/-1; text-align: center; color: #f44336;">❌ ไม่สามารถโหลดข้อมูลกิจกรรม</div>';
  }
}

// Display activities
function displayActivities(activities) {
  const container = document.getElementById('activitiesContainer');
  if (activities.length === 0) {
    container.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: #a0c4ff;">📭 ยังไม่มีกิจกรรม</div>';
    return;
  }

  container.innerHTML = activities.map(act => {
    const statusLabels = {
      'upcoming': 'กำลังจะมา',
      'ongoing': 'กำลังดำเนิน',
      'completed': 'เสร็จสิ้น',
      'cancelled': 'ยกเลิก'
    };
    
    const date = new Date(act.date).toLocaleDateString('th-TH', {
      year: 'numeric', month: 'long', day: 'numeric'
    });

    return `
      <div class="activity-card" data-id="${act.id}">
        <div class="activity-date">📅 ${date}</div>
        <div class="activity-title">${htmlEscape(act.title)}</div>
        <span class="activity-status ${act.status}">${statusLabels[act.status] || act.status}</span>
        <div class="activity-meta">
          ${act.location ? `<div class="activity-location">📍 ${htmlEscape(act.location)}</div>` : ''}
        </div>
        ${act.description ? `<div class="activity-desc">${htmlEscape(act.description)}</div>` : ''}
      </div>
    `;
  }).join('');
}

// HTML escape helper
function htmlEscape(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Add activity form submission (Disabled - use API or phpMyAdmin instead)
/*
document.getElementById('addActivityForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const formMsg = document.getElementById('formMsg');
  formMsg.style.display = 'none';

  const actData = {
    title: document.getElementById('actTitle').value,
    description: document.getElementById('actDescription').value,
    date: document.getElementById('actDate').value,
    location: document.getElementById('actLocation').value,
    status: document.getElementById('actStatus').value
  };

  try {
    const response = await fetch('/activities', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(actData)
    });

    const result = await response.json();
    formMsg.style.display = 'block';

    if (result.status === 'success') {
      formMsg.className = 'success';
      formMsg.innerHTML = '✅ ' + result.message;
      this.reset();
      loadActivities();
    } else {
      formMsg.className = 'error';
      formMsg.innerHTML = '❌ ' + result.message;
    }
  } catch (err) {
    formMsg.style.display = 'block';
    formMsg.className = 'error';
    formMsg.innerHTML = '❌ เกิดข้อผิดพลาด กรุณาลองใหม่';
    console.error('Error adding activity:', err);
  }

  setTimeout(() => { formMsg.style.display = 'none'; }, 5000);
});
*/

// Edit activity (Disabled - use phpMyAdmin or API instead)
/*
async function editActivity(id) {
  const activity = document.querySelector(`[data-id="${id}"]`);
  const title = activity?.querySelector('.activity-title')?.textContent || '';
  const description = activity?.querySelector('.activity-desc')?.textContent || '';
  
  // Create modal form
  const modal = document.createElement('div');
  modal.style.cssText = `
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.7); display: flex; align-items: center;
    justify-content: center; z-index: 10000;
  `;
  
  modal.innerHTML = `
    <div style="
      background: linear-gradient(135deg, rgba(30,50,120,0.95) 0%, rgba(0,212,255,0.1) 100%);
      border: 2px solid rgba(0,212,255,0.5);
      border-radius: 12px;
      padding: 30px;
      max-width: 500px;
      width: 90%;
      backdrop-filter: blur(20px);
      box-shadow: 0 0 40px rgba(0,212,255,0.3);
    ">
      <h3 style="color: #fff; margin-bottom: 20px; font-size: 20px;">แก้ไขกิจกรรม</h3>
      <div class="form-group" style="margin-bottom: 15px;">
        <label style="color: #a0c4ff; font-size: 14px; display: block; margin-bottom: 5px;">ชื่อกิจกรรม</label>
        <input type="text" id="editTitle" value="${htmlEscape(title)}" style="
          width: 100%; padding: 10px; border: 1px solid rgba(0,212,255,0.3);
          border-radius: 6px; background: rgba(20,30,80,0.6); color: #fff;
          font-family: inherit;
        ">
      </div>
      <div class="form-group" style="margin-bottom: 20px;">
        <label style="color: #a0c4ff; font-size: 14px; display: block; margin-bottom: 5px;">รายละเอียด</label>
        <textarea id="editDescription" style="
          width: 100%; padding: 10px; border: 1px solid rgba(0,212,255,0.3);
          border-radius: 6px; background: rgba(20,30,80,0.6); color: #fff;
          font-family: inherit; rows: 3;
        " rows="3">${htmlEscape(description)}</textarea>
      </div>
      <div style="display: flex; gap: 10px;">
        <button onclick="this.parentElement.parentElement.parentElement.remove()" style="
          flex: 1; padding: 10px; border: 1px solid rgba(200,100,100,0.5);
          background: rgba(244,67,54,0.2); color: #f44336;
          border-radius: 6px; cursor: pointer; font-weight: 600;
        ">❌ ยกเลิก</button>
        <button onclick="saveEditActivity(${id}, document.getElementById('editTitle').value, document.getElementById('editDescription').value); this.parentElement.parentElement.parentElement.remove()" style="
          flex: 1; padding: 10px; border: 1px solid rgba(0,212,255,0.5);
          background: rgba(0,212,255,0.2); color: #00d4ff;
          border-radius: 6px; cursor: pointer; font-weight: 600;
        ">✅ บันทึก</button>
      </div>
    </div>
  `;
  
  document.body.appendChild(modal);
  document.getElementById('editTitle').focus();
}
*/

// Save edited activity (Disabled - use phpMyAdmin or API instead)
/*
async function saveEditActivity(id, title, description) {
  if (!title.trim()) {
    alert('❌ กรุณากรอกชื่อกิจกรรม');
    return;
  }

  try {
    const response = await fetch(`/activities/${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ 
        title: title.trim(),
        description: description.trim()
      })
    });

    const result = await response.json();
    if (result.status === 'success') {
      alert('✅ อัปเดตสำเร็จ');
      loadActivities();
    } else {
      alert('❌ ' + result.message);
    }
  } catch (err) {
    alert('❌ เกิดข้อผิดพลาด');
    console.error('Error editing activity:', err);
  }
}
*/

// Delete activity (Disabled - use phpMyAdmin or API instead)
/*
async function deleteActivity(id) {
  if (!confirm('⚠️ ต้องการลบกิจกรรมนี้หรือ?')) return;

  try {
    const response = await fetch(`/activities/${id}`, {
      method: 'DELETE'
    });

    const result = await response.json();
    if (result.status === 'success') {
      alert('✅ ลบสำเร็จ');
      loadActivities();
    } else {
      alert('❌ ' + result.message);
    }
  } catch (err) {
    alert('❌ เกิดข้อผิดพลาด');
    console.error('Error deleting activity:', err);
  }
}
*/

// Load activities when page loads
document.addEventListener('DOMContentLoaded', loadActivities);

/* ══════════════════════════════════════════════════
   8. AJAX CONTACT FORM
══════════════════════════════════════════════════ */
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault();

  const btn = document.getElementById('submitBtn');
  const txt = document.getElementById('submitText');
  const msg = document.getElementById('form-msg');

  btn.disabled   = true;
  txt.textContent = '⏳ กำลังส่ง...';
  msg.style.display = 'none';
  msg.className  = '';

  try {
    const formData = new FormData(this);
    const response = await fetch('submit.php', { method: 'POST', body: formData });
    const json     = await response.json();

    msg.style.display = 'block';
    if (json.ok) {
      msg.className   = 'success';
      msg.textContent = '✅ ' + json.msg;
      this.reset();
    } else {
      msg.className   = 'error';
      msg.textContent = '❌ ' + json.msg;
    }
  } catch (err) {
    msg.style.display = 'block';
    msg.className     = 'error';
    msg.textContent   = '❌ เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง';
  } finally {
    btn.disabled    = false;
    txt.textContent = '📤 ส่งข้อมูล';
    setTimeout(() => { msg.style.display = 'none'; }, 7000);
  }
});
</script>
</body>
</html>
