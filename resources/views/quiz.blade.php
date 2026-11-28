<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Quiz Hacker - RyukH</title>
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Courier New',monospace;background:black;color:white;overflow-x:hidden}canvas{position:fixed;top:0;left:0;width:100%;height:100%;z-index:0;opacity:.3}.wrap{position:relative;z-index:2;max-width:700px;margin:0 auto;padding:30px 20px;text-align:center}.top{border-bottom:2px solid #00ff41;padding-bottom:15px;display:flex;justify-content:space-between;text-align:left}.top b{color:#00ff41}h1{font-size:36px;margin:25px 0 5px}h1 span{color:#00ff41}.box{background:rgba(0,20,0,.92);border:1px solid #00ff41;border-radius:10px;padding:25px;margin:20px 0;text-align:left}.box h2{color:#00ff41;margin-bottom:15px}.opt{background:#001a00;border:1px solid #00ff41;color:#d1fae5;padding:12px;border-radius:8px;margin:8px 0;cursor:pointer;width:100%;text-align:left;font-family:inherit;font-size:15px}.opt:hover{background:#00ff41;color:black}.btn{display:inline-block;background:#00ff41;color:black;padding:12px 25px;border-radius:6px;text-decoration:none;font-weight:bold;margin-top:15px}a{color:#00ff41}#result{font-size:22px;margin-top:15px;font-weight:bold}</style></head>
<body><canvas id="matrix"></canvas>
<div class="wrap"><div class="top"><b>🐉 RyukH | plaNETWORK</b><span>QUIZ</span></div>
<h1>🎯 QUIZ <span>HACKER</span></h1><p>5 Soal - Buktikan Paduka Hacker Beneran!</p>
<div class="box"><h2 id="q">Loading...</h2><div id="opts"></div><div id="result"></div></div>
<div id="score">Score: 0 / 5</div><br>
<a href="/materi">← Kembali ke Materi</a>
</div>
<script>
const quiz=[
{q:"Apa kepanjangan CIA Triad?",o:["Confidentiality, Integrity, Availability","Central Intelligence Agency","Computer Internet Access","Cyber Investigation Agency"],a:0},
{q:"Tool untuk scan port?",o:["Photoshop","Nmap","Microsoft Word","Canva"],a:1},
{q:"Port untuk website (HTTP)?",o:["22","443","80","21"],a:2},
{q:"Perintah lihat IP di Linux?",o:["ip a","hack now","open ip","show me ip"],a:0},
{q:"Yang LEGAL untuk hacker?",o:["Hack web orang tanpa izin","Curi password teman","Pentest di Lab sendiri / Bug Bounty","Sebar malware"],a:2}
];
let idx=0,score=0;
const qEl=document.getElementById('q'),optsEl=document.getElementById('opts'),res=document.getElementById('result'),scoreEl=document.getElementById('score');
function load(){if(idx>=quiz.length){qEl.innerHTML="SELESAI!";optsEl.innerHTML="";res.style.color="#00ff41";res.innerHTML=score>=4?"🎉 ACCESS GRANTED! Paduka HACKER BENERAN!":"⚠️ ACCESS DENIED! Belajar lagi, Paduka!";return}qEl.innerHTML="Soal "+(idx+1)+"/5: "+quiz[idx].q;optsEl.innerHTML="";res.innerHTML="";quiz[idx].o.forEach((t,i)=>{let b=document.createElement('button');b.className='opt';b.innerHTML=t;b.onclick=()=>{if(i===quiz[idx].a){score++;res.style.color="#00ff41";res.innerHTML="✅ BENAR!";}else{res.style.color="#ff4444";res.innerHTML="❌ SALAH! Jawaban: "+quiz[idx].o[quiz[idx].a];}scoreEl.innerHTML="Score: "+score+" / 5";idx++;setTimeout(load,1200)};optsEl.appendChild(b)})}
load();
const c=document.getElementById('matrix'),x=c.getContext('2d');c.width=innerWidth;c.height=innerHeight;const ch='01ABC$#@!<>',fs=16,cols=c.width/fs,dr=[];for(let i=0;i<cols;i++)dr[i]=Math.random()*-100;setInterval(()=>{x.fillStyle='rgba(0,0,0,0.05)';x.fillRect(0,0,c.width,c.height);x.fillStyle='#00ff41';x.font=fs+'px monospace';for(let i=0;i<dr.length;i++){x.fillText(ch[Math.floor(Math.random()*ch.length)],i*fs,dr[i]*fs);if(dr[i]*fs>c.height&&Math.random()>0.975)dr[i]=0;dr[i]++}},33)
</script></body></html>
