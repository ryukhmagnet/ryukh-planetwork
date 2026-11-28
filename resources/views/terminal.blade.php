<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Terminal - RyukH</title>
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Courier New',monospace;background:black;color:#00ff41;overflow-x:hidden}canvas{position:fixed;top:0;left:0;width:100%;height:100%;z-index:0;opacity:.25}.wrap{position:relative;z-index:2;max-width:800px;margin:0 auto;padding:30px 20px}.top{border-bottom:2px solid #00ff41;padding-bottom:15px;display:flex;justify-content:space-between;color:white}.top b{color:#00ff41}h1{color:white;font-size:32px;margin:20px 0 5px;text-align:center}h1 span{color:#00ff41}p{color:#d1fae5;text-align:center}.term{background:#000;border:2px solid #00ff41;border-radius:10px;margin-top:20px;overflow:hidden;box-shadow:0 0 25px #00ff41}.term-head{background:#001a00;padding:10px 15px;display:flex;gap:8px}.dot{width:12px;height:12px;border-radius:50%}.red{background:#ff5f56}.yel{background:#ffbd2e}.grn{background:#27c93f}#output{height:380px;overflow-y:auto;padding:15px;text-align:left;line-height:1.6;font-size:15px}.line{margin-bottom:5px;white-space:pre-wrap;word-break:break-word}.input-line{display:flex;padding:10px 15px;border-top:1px solid #00ff41}.prompt{color:#00ff41;margin-right:8px;white-space:nowrap}input{flex:1;background:transparent;border:none;outline:none;color:white;font-family:inherit;font-size:15px}.btn{display:inline-block;background:#00ff41;color:black;padding:10px 20px;border-radius:6px;text-decoration:none;font-weight:bold;margin-top:15px}.center{text-align:center}</style></head>
<body><canvas id="matrix"></canvas><div class="wrap"><div class="top"><b>🐉 RyukH | plaNETWORK</b><span>TERMINAL</span></div>
<h1>💻 Terminal <span>Hacker</span></h1><p>Ketik <b>help</b> lalu Enter. Coba ketik <b>hack</b> juga, Paduka!</p>
<div class="term"><div class="term-head"><div class="dot red"></div><div class="dot yel"></div><div class="dot grn"></div><span style="color:#d1fae5;margin-left:10px;font-size:13px">kali@kali: ~</span></div><div id="output"></div><div class="input-line"><span class="prompt">kali@kali:~$</span><input id="cmd" autofocus autocomplete="off" placeholder="ketik help..."></div></div>
<div class="center"><a class="btn" href="/materi">← Kembali ke Materi</a> <a class="btn" href="/quiz">Quiz →</a></div></div>
<script>
const out=document.getElementById('output'),inp=document.getElementById('cmd');
function print(t,color='#00ff41'){let d=document.createElement('div');d.className='line';d.style.color=color;d.textContent=t;out.appendChild(d);out.scrollTop=out.scrollHeight}
print('By RyukH plaNETWORK v1.0 - Terminal Simulator');
print('Ketik "help" untuk lihat perintah.');
print('');
inp.addEventListener('keydown',e=>{
if(e.key==='Enter'){let c=inp.value.trim().toLowerCase();print('kali@kali:~$ '+inp.value,'#a7f3d0');inp.value='';
if(c==='' )return;
if(c==='help'){print('Perintah yang bisa dipakai:');print('  help - Lihat perintah');print('  whoami - Siapa kamu?');print('  ls - Lihat file');print('  hack - Hack target!');print('  nmap - Scan port');print('  about - Tentang RyukH');print('  clear - Bersihkan layar');}
else if(c==='whoami'){print('Paduka - Hacker Pemula yang Akan Jadi Legenda! 👑');}
else if(c==='ls'){print('materi.txt  quiz.py  terminal.sh  secret.txt');}
else if(c==='cat secret.txt'){print('Rahasia: Paduka akan jadi hacker hebat! Jangan berhenti belajar.');}
else if(c==='nmap'){print('[*] Scanning 127.0.0.1...');print('PORT  STATE  SERVICE');print('22/tcp  open  ssh');print('80/tcp  open  http');print('443/tcp open  https');print('[+] Scan selesai!');}
else if(c==='hack'){print('[*] Memulai serangan...','#ffbd2e');setTimeout(()=>print('[*] Bypassing firewall...','#ffbd2e'),600);setTimeout(()=>print('[*] Mendapatkan akses...','#ffbd2e'),1200);setTimeout(()=>print('[+] ACCESS GRANTED! Selamat, Paduka! 🎉'),1800);}
else if(c==='about'){print('Dibuat oleh Paduka - By RyukH plaNETWORK');print('Belajar Ethical Hacking - Legal & Aman');}
else if(c==='clear'){out.innerHTML='';}
else if(c==='sudo'){print('Paduka tidak perlu sudo. Paduka sudah jadi ROOT! 👑');}
else{print("Perintah '"+c+"' tidak ditemukan. Ketik 'help' ya, Paduka.",'#ff4444');}
}});
const c=document.getElementById('matrix'),x=c.getContext('2d');c.width=innerWidth;c.height=innerHeight;const ch='01ABC$#@!<>',fs=16,cols=c.width/fs,dr=[];for(let i=0;i<cols;i++)dr[i]=Math.random()*-100;setInterval(()=>{x.fillStyle='rgba(0,0,0,0.05)';x.fillRect(0,0,c.width,c.height);x.fillStyle='#00ff41';x.font=fs+'px monospace';for(let i=0;i<dr.length;i++){x.fillText(ch[Math.floor(Math.random()*ch.length)],i*fs,dr[i]*fs);if(dr[i]*fs>c.height&&Math.random()>0.975)dr[i]=0;dr[i]++}},33)
</script></body></html>
