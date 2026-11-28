<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>By RyukH | plaNETWORK</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Courier New', monospace; background: black; color: #e5e7eb; overflow-x: hidden; }
canvas#matrix { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; opacity: 0.35; }
.topbar { position: relative; z-index: 2; background: rgba(0,0,0,0.8); padding: 12px 20px; display: flex; justify-content: space-between; font-size: 13px; border-bottom: 2px solid #00ff41; backdrop-filter: blur(5px); }
.topbar b { color: #00ff41; }
.hero { position: relative; z-index: 2; text-align: center; padding: 40px 20px 10px; text-shadow: 0 0 20px #00ff41; }
.hero h1 { font-size: 44px; color: white; }
.hero h1 span { color: #00ff41; }
.hero p { color: #a7f3d0; margin-top: 10px; }
.terminal { position: relative; z-index: 2; background: rgba(0,20,0,0.9); max-width: 750px; margin: 25px auto; border-radius: 10px; overflow: hidden; border: 1px solid #00ff41; box-shadow: 0 0 30px rgba(0,255,65,0.4); }
.term-head { background: #001a00; padding: 10px 15px; text-align: left; font-size: 13px; color: #00ff41; }
.term-body { padding: 20px; text-align: left; color: #00ff41; line-height: 1.7; }
.card { position: relative; z-index: 2; background: rgba(0,20,0,0.9); max-width: 750px; margin: 15px auto; padding: 22px; border-radius: 10px; border-left: 5px solid #00ff41; text-align: left; backdrop-filter: blur(5px); }
.card h2 { color: white; margin-bottom: 8px; }
.card p { color: #d1fae5; line-height: 1.6; margin-bottom: 15px; }
.btn { display: inline-block; background: #00ff41; color: black; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; box-shadow: 0 0 15px #00ff41; }
a { color: #00ff41; }
.center { position: relative; z-index: 2; text-align: center; margin: 25px; }
</style>
</head>
<body>
<canvas id="matrix"></canvas>

<div class="topbar">
<span><b>🐉 RyukH | plaNETWORK</b></span>
<span>kali@kali: ~ | Ethical Hacking Lab</span>
</div>

<div class="hero">
<h1>By <span>RyukH</span> plaNETWORK</h1>
<p>Belajar Ethical Hacking - Legal, Aman, dan Terstruktur</p>
</div>

<div class="terminal">
<div class="term-head">● ● ● &nbsp; kali@kali: ~/darsify</div>
<div class="term-body">
┌──(kali㉿kali)-[~]<br>
└─$ cat materi.txt<br><br>
[+] Memuat 3 modul...<br>
[+] Status: READY TO HACK (LEGALLY)<br>
[+] Target: Lab Sendiri, Bukan Web Orang!
</div>
</div>

<div class="card">
<h2>🛡️ 01. Dasar Cyber Security</h2>
<p>CIA Triad, jenis serangan, social engineering, dan cara melindungi data. Fondasi wajib sebelum pegang tools.</p>
<a class="btn" href="/cyber">Buka Modul →</a>
</div>

<div class="card">
<h2>💻 02. Ethical Hacking & Pentest</h2>
<p>Recon, Scanning, Exploitation, Reporting. Belajar Nmap, Burp Suite, dan cara bikin laporan pentest profesional.</p>
<a class="btn" href="/hacking">Mulai Hacking →</a>
</div>

<div class="card">
<h2>🐧 03. Linux & Networking Untuk Hacker</h2>
<p>Perintah Kali Linux, IP, Port, DNS, TCP/IP. Biar Paduka tidak bingung saat buka terminal.</p>
<a class="btn" href="/linux">Buka Terminal →</a>
</div>

<div class="center">
<a href="/quiz" style="display:inline-block;background:#00ff41;color:black;padding:12px 25px;border-radius:6px;text-decoration:none;font-weight:bold;">🎯 COBA QUIZ HACKER →</a><br><br>
<a href="/terminal" style="display:inline-block;background:black;color:#00ff41;border:2px solid #00ff41;padding:12px 25px;border-radius:6px;text-decoration:none;font-weight:bold;">💻 BUKA TERMINAL →</a><br><br><a href="/">← cd .. / Kembali ke Beranda</a>
</div>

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
