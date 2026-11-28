<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>By RyukH | plaNETWORK</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Courier New', monospace; background: black; color: white; overflow-x: hidden; }
canvas#matrix { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; opacity: 0.35; }
.topbar { position: relative; z-index: 2; background: rgba(0,0,0,0.8); padding: 12px 20px; display: flex; justify-content: space-between; font-size: 13px; border-bottom: 2px solid #00ff41; }
.topbar b { color: #00ff41; }
.hero { position: relative; z-index: 2; text-align: center; padding: 70px 20px 30px; text-shadow: 0 0 25px #00ff41; }
.hero h1 { font-size: 55px; }
.hero h1 span { color: #00ff41; }
.hero p { color: #a7f3d0; font-size: 18px; margin-top: 15px; }
.btn { position: relative; z-index: 2; display: inline-block; background: #00ff41; color: black; padding: 14px 30px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 18px; box-shadow: 0 0 20px #00ff41; margin-top: 30px; }
.grid { position: relative; z-index: 2; display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; max-width: 900px; margin: 50px auto; padding: 0 20px; }
.card { background: rgba(0,20,0,0.9); border: 1px solid #00ff41; border-radius: 10px; padding: 25px; width: 260px; text-align: center; }
.card h3 { color: #00ff41; margin-bottom: 10px; font-size: 20px; }
.card p { color: #d1fae5; line-height: 1.5; font-size: 14px; }
.footer { position: relative; z-index: 2; text-align: center; padding: 30px; color: #6b7280; font-size: 13px; }
</style>
</head>
<body>
<canvas id="matrix"></canvas>

<div class="topbar">
<span><b>🐉 RyukH | plaNETWORK</b></span>
<span>kali@kali: ~ | HOME</span>
</div>

<div class="hero">
<h1>By <span>RyukH</span><br>plaNETWORK</h1>
<p>>_ Belajar Ethical Hacking Dari Nol<br>Legal, Aman, dan Terstruktur_</p>
<a class="btn" href="/materi">▶ MULAI HACKING</a>
</div>

<div class="grid">
<div class="card"><h3>🛡️ Cyber Security</h3><p>Dasar keamanan, CIA Triad, dan cara melindungi data.</p></div>
<div class="card"><h3>💻 Ethical Hacking</h3><p>Recon, Scanning, Exploitation, Reporting. Pakai Nmap & Burp.</p></div>
<div class="card"><h3>🐧 Linux & Network</h3><p>Perintah Kali Linux, IP, Port, DNS, dan cara kerja internet.</p></div>
</div>

<div class="footer">© 2026 By RyukH plaNETWORK - Dibuat oleh Paduka | Hack Ethically, Stay Legal</div>

<script>
const canvas = document.getElementById('matrix');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
const chars = '01ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz$#@!<>\\/{}[]';
const fontSize = 16;
const columns = canvas.width / fontSize;
const drops = [];
for(let i=0; i<columns; i++) drops[i] = Math.random()* -100;
function draw(){
  ctx.fillStyle = 'rgba(0,0,0,0.05)';
  ctx.fillRect(0,0,canvas.width,canvas.height);
  ctx.fillStyle = '#00ff41';
  ctx.font = fontSize + 'px monospace';
  for(let i=0; i<drops.length; i++){
    const text = chars[Math.floor(Math.random()*chars.length)];
    ctx.fillText(text, i*fontSize, drops[i]*fontSize);
    if(drops[i]*fontSize > canvas.height && Math.random() > 0.975) drops[i]=0;
    drops[i]++;
  }
}
setInterval(draw, 33);
window.addEventListener('resize', ()=>{ canvas.width=window.innerWidth; canvas.height=window.innerHeight; });
</script>
</body>
</html>
