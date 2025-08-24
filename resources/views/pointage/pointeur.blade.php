<!DOCTYPE html>
<html lang="fr">
<head>

 <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Pointage Présence – QR & RFID</title>
<style>
  :root{
    --bg:#0f1220;
    --panel:#171b2e;
    --panel-2:#1d2240;
    --text:#e9ecf5;
    --muted:#9aa3c7;
    --accent:#6ea8ff;
    --ok:#2ecc71;
    --warn:#ffb02e;
    --err:#ff6262;
    --card-radius:18px;
    --gap:16px;
    --shadow:0 8px 30px rgba(0,0,0,.35);
  }
  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0; background:radial-gradient(1200px 800px at 80% -10%,#1f2550 0%, #0f1220 60%),
              radial-gradient(800px 600px at -10% 110%,#2a2f66 0%, #0f1220 55%);
    color:var(--text); font:15px/1.4 system-ui,Segoe UI,Roboto,Ubuntu,Arial;
  }
  .app{
    display:grid; grid-template-rows:auto 1fr auto; min-height:100%;
  }
  /* Top bar */
  .topbar{
    display:flex; align-items:center; justify-content:space-between;
    padding:14px 18px; background:linear-gradient(180deg,rgba(255,255,255,.06),transparent);
    border-bottom:1px solid rgba(255,255,255,.08); backdrop-filter: blur(8px);
  }
  .brand{display:flex; align-items:center; gap:12px; font-weight:700; letter-spacing:.3px}
  .brand .logo{
    width:34px; height:34px; border-radius:10px; background:linear-gradient(135deg,#6ea8ff,#9f7aea);
    box-shadow: inset 0 0 14px rgba(255,255,255,.18), 0 6px 20px rgba(0,0,0,.35);
  }
  .clock{font-variant-numeric:tabular-nums; font-size: 28px; color:var(--muted)}
  .date{font-variant-numeric:tabular-nums; font-size: 28px; color:var(--muted)}
  .actions{display:flex; gap:10px}
  button{
    all:unset; display:inline-flex; align-items:center; gap:8px; cursor:pointer;
    padding:10px 14px; background:var(--panel); border:1px solid rgba(255,255,255,.08);
    border-radius:12px; box-shadow:var(--shadow); transition:.2s transform, .2s background;
  }
  button:hover{transform:translateY(-1px); background:var(--panel-2)}
  button .dot{width:8px;height:8px;border-radius:50%}
  .green{background:var(--ok)} .amber{background:var(--warn)} .red{background:var(--err)}
  .accent{color:var(--text); background:linear-gradient(180deg, #2a325d, #1b2145); border-color:#3b4a93}
  /* Layout main */
  .main{
    padding:20px; display:grid; grid-template-columns: 1.25fr 1fr; gap:20px;
  }
  @media (max-width:1100px){ .main{grid-template-columns:1fr} }
  .card{
    background:linear-gradient(180deg,var(--panel-2), var(--panel));
    border:1px solid rgba(255,255,255,.08); border-radius:var(--card-radius);
    box-shadow:var(--shadow); padding:18px;
  }
  .card h2{margin:0 0 10px 0; font-weight:700}
  .sub{color:var(--muted); font-size:13px; margin-bottom:12px}
  /* Camera panel */
  .camera-wrap{display:grid; grid-template-columns: 1fr; gap:12px}
  .camera-box{
    position:relative; width:100%; aspect-ratio:auto; border-radius:16px; overflow:hidden; height: 100%; max-height: 80vh; 
    background:#0a0d1a; border:1px dashed rgba(255,255,255,.12);
  }
  video{width:100%; height:100%; object-fit:cover; display:block;}
  .scan-overlay{
    position:absolute; inset:0; pointer-events:none; display:grid; place-items:center;
  }
  .scan-overlay .corner{
    position:absolute; width:22%; height:22%; border:3px solid rgba(110,168,255,.85); border-radius:14px;
    box-shadow:0 0 25px rgba(110,168,255,.25) inset;
  }
  .scan-overlay .hint{
    position:absolute; bottom:12px; background:rgba(0,0,0,.45); padding:8px 12px; border-radius:10px; font-size:13px;
    border:1px solid rgba(255,255,255,.15)
  }
  .status-row{display:flex; gap:10px; flex-wrap:wrap}
  .pill{
    display:inline-flex; align-items:center; gap:8px; padding:8px 10px; border-radius:999px;
    background:#121733; border:1px solid rgba(255,255,255,.08); color:var(--muted); font-size:13px;
  }
  .pill .light{width:10px;height:10px;border-radius:50%}
  /* Inputs */
  .grid{display:grid; gap:12px}
  .two{grid-template-columns: 1fr 1fr}
  @media (max-width:700px){ .two{grid-template-columns:1fr} }
  label{font-size:13px; color:var(--muted); margin-bottom:6px; display:block}
  input.display{
    width:100%; padding:14px 14px; border-radius:12px; border:1px solid #2c376c; background:#0c1230;
    color:var(--text); font-weight:600; letter-spacing:.3px; font-size:16px; outline:none;
    box-shadow: inset 0 0 30px rgba(0,0,0,.35);
  }
  .readonly{opacity:.9}
  .ok{border-color:rgba(46,204,113,.55)}
  .warn{border-color:rgba(255,176,46,.55)}
  .err{border-color:rgba(255,98,98,.55)}
  /* History */
  .history{max-height:320px; overflow:auto; padding-right:20px;}
.row {  display: flex;  align-items: center; /* aligne verticalement les éléments */ justify-content: space-between; /* espace entre le premier et dernier élément */}

.row-left { display: flex; /* groupe small + strong */ align-items: center;}

.row-left strong {font-weight: 700; margin-left: 20px;  font-size:12px        /* distance depuis small */}

.row-left small { color: var(--muted);}

.row-right {/* élément complètement à droite */}

  .row strong{font-weight:700; margin-left:20px;  font-size:12px}
  .row small{color:var(--muted);display: inline-block; }
  .tag{justify-self:end; padding:6px 10px; border-radius:999px; border:1px solid rgba(255,255,255,.1); background:#101538; font-size:8px}
  .tag.rfid{border-color:rgba(46,204,113,.45)}
  /*.tag.qr{border-color:rgba(110,168,255,.45)} */
  /* Footer */
  .footer{padding:12px 18px; color:var(--muted); display:flex; gap:14px; align-items:center; border-top:1px solid rgba(255,255,255,.08)}
  .kbd{font-family:ui-monospace, SFMono-Regular, Menlo, monospace; font-size:12px; background:#0d1230; padding:4px 8px; border-radius:6px; border:1px solid rgba(255,255,255,.12)}
  


  .window-controls {
            display: flex;
            gap: 8px;
        }

        .control-btn {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            cursor: pointer;
        }

         .close { background: #ff5f57; }
        .minimize { background: #ffbd2e; }
        .maximize { background: #28ca42; }

</style>
</head>






<body>
<div class="app">
  <div class="topbar">
    <div class="brand">
      <div class="logo"></div>
      <div>
        <div style="font-size:16px">Pointage de Présence</div>
        <div class="sub" style="margin:0">QR & RFID – Temps réel</div>
      </div>
    </div>
          <div class="date" id="date">--:--:--</div>


           <div class="window-controls">
                <div class="control-btn minimize"></div>
                <div class="control-btn maximize"></div>
                <div class="control-btn close"></div>
            </div>
          


          <div class="clock" id="clock">--:--:--</div>
    <div class="actions">
      <button id="btnSerial" class="accent" title="Se connecter à un lecteur RFID en port série">
        <span class="dot amber" id="serialDot"></span> Connecter RFID (Série)
      </button>
      <button id="btnCamera" class="accent" title="(Dés)activer la caméra">
        <span class="dot amber" id="cameraDot"></span> Caméra
      </button>
    </div>
  </div>

  <div class="main">
    <!-- Caméra & QR -->
    <section class="card">
      <h2>Caméra & Détection QR</h2>
      <div class="sub">Présentez la carte avec QR dans le cadre.</div>
      <div class="camera-box">
        <video id="preview" autoplay></video>
      </div>
      <div class="status-row">
        <div class="pill"><span class="light amber" id="detectorLight"></span> Détecteur QR</div>
      </div>
    </section>

    <!-- Données lues -->
    <section class="card">
      <h2>Données lues</h2>
      <div class="sub">Les champs sont remplis automatiquement.</div>
      <div class="grid two">
        <div>
          <label>Dernière lecture RFID</label>
          <input id="rfidValue" class="display readonly" type="text" placeholder="En attente…" readonly>
        </div>
        <div>
          <label>Dernière lecture QR</label>
          <input id="qrValue" class="display readonly" type="text" placeholder="En attente…" readonly>
        </div>
      </div>
      <h3>Historique</h3>
      <div class="history" id="history"></div>
    </section>
  </div>

  <div class="footer">
    <span>Astuce :</span>
    <span class="kbd">Lecteur → ajoutez “Enter”</span>
    <span>Tout fonctionne en parallèle (caméra + USB + série).</span>
  </div>
</div>


 
<script src="{{ asset('js/adapter.min.js') }}"></script>
<script src="{{ asset('js/vue.min.js') }}"></script>
<script src="{{ asset('js/instascan.min.js') }}"></script>

<script>
  const $ = (sel) => document.querySelector(sel);
  function setLight(el, state){ // "green"|"amber"|"red"
    el.classList.remove("green","amber","red");
    el.classList.add(state);
  }

  const cameraDot = $("#cameraDot");
  const btnSerial = $("#btnSerial");
  const btnCamera = $("#btnCamera");

  // --- Horloge temps réel ---
  function updateClock() {
    const now = new Date();
    document.getElementById('clock').innerText = now.toLocaleTimeString();
  }
  setInterval(updateClock, 1000);
  updateClock();


   function afficherDate() {
    const dateElement = document.getElementById("date");
    const aujourdHui = new Date();

    // Format long : vendredi 22 août 2025
    const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
    const dateFormatee = aujourdHui.toLocaleDateString('fr-FR', options);

    dateElement.textContent = dateFormatee;
  }

  afficherDate(); // Appel initial

  // --- Instascan QR ---
  let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
  let historyList = [];
  let cameras = [];
  let currentCam = null;
  let isCameraOn = false;

  // Récupère les caméras disponibles
  Instascan.Camera.getCameras().then(function(list){
    cameras = list;
    if(cameras.length > 0){
      // essaie d'abord la caméra "back" si dispo
      currentCam = cameras.find(cam => cam.name.toLowerCase().includes('back')) || cameras[0];
      setLight(cameraDot, "amber"); // dispo mais non démarrée
    } else {
      alert('Aucune caméra détectée');
      setLight(cameraDot, "red");
    }
  }).catch(function(e){
    console.error(e);
    setLight(cameraDot, "red");
  });

  // Fonction démarrage caméra
  async function startCamera(){
    if(!currentCam) return;
    try {
      await scanner.start(currentCam);
      isCameraOn = true;
      //btnCamera.textContent = "⛔ Désactiver caméra";
      setLight(cameraDot, "green");
    } catch(e){
      console.error("Impossible de démarrer la caméra : ", e);
      setLight(cameraDot, "red");
    }
  }

  // Fonction arrêt caméra
  async function stopCamera(){
    try {
      await scanner.stop();
      // libère le flux vidéo
      let stream = document.getElementById('preview').srcObject;
      if(stream){
        stream.getTracks().forEach(t => t.stop());
        document.getElementById('preview').srcObject = null;
      }
    } catch(e){
      console.warn("Erreur à l'arrêt de la caméra :", e);
    }
    isCameraOn = false;
    //btnCamera.textContent = "📷 Activer caméra";
    setLight(cameraDot, "amber");
  }

  // Toggle bouton
  btnCamera.addEventListener('click', function(){
    if(isCameraOn){
      stopCamera();
    } else {
      startCamera();
    }
  });

  // Listener QR
  scanner.addListener('scan', function(content){
      document.getElementById('qrValue').value = content;
      document.getElementById('qrValue').style.backgroundColor = '#48d448ff'; // vert clair
      document.getElementById('qrValue').style.color = '#48d448ff'; // texte vert plus foncé pour contraste
      

      const now = new Date().toLocaleTimeString();
      historyList.unshift(
        `<div class="row"><strong>${content}</strong><small>${now}</small><span class="tag qr">QR</span></div>`
      );
      if(historyList.length > 20) historyList.pop();
      document.getElementById('history').innerHTML = historyList.join('');

      const light = document.getElementById('detectorLight');
      light.classList.add('green');
      setTimeout(()=> light.classList.remove('green'), 300);

       var audio = new Audio("{{ asset('audio/1.mp3') }}"); audio.play();
  });






           function enterFullscreen() {
            const element = document.documentElement;
            
            if (element.requestFullscreen) {
                element.requestFullscreen();
            } else if (element.mozRequestFullScreen) { // Firefox
                element.mozRequestFullScreen();
            } else if (element.webkitRequestFullscreen) { // Chrome, Safari, Opera
                element.webkitRequestFullscreen();
            } else if (element.msRequestFullscreen) { // Internet Explorer/Edge
                element.msRequestFullscreen();
            }
        }



          // Gestion des contrôles de fenêtre (simulation)
        document.querySelector('.close').addEventListener('click', () => {
            if (confirm('Voulez-vous vraiment fermer l\'application ?')) {
                window.close();
            }
        });

        document.querySelector('.minimize').addEventListener('click', () => {
            // Simulation de minimisation
            document.body.style.opacity = '0.5';
            setTimeout(() => document.body.style.opacity = '1', 500);
        });

        document.querySelector('.maximize').addEventListener('click', () => {
            // Toggle plein écran
            if (document.fullscreenElement) {
                document.exitFullscreen?.();
            } else {
                enterFullscreen();
            }
        });
</script>



<script src="{{ asset('js/verifier_qr.js') }}"></script>

</body>

</html>
