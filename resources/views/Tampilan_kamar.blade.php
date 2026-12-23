<style>
        .room-shell { color:#22372c; margin:0; background:#fafbf7; border-radius:24px; overflow:hidden; }
        .room-header { padding:28px 40px; border-bottom:1px solid #e2e7de; }
        .room-brand { font-size:21px; letter-spacing:-1px; }
        .room-brand span { color:#416451; }
        .room-eyebrow { font-size:11px; letter-spacing:2px; }
        .room-intro { padding:30px 40px 0; }
        .room-kicker { color:#416451; font-size:11px; font-weight:700; letter-spacing:2px; margin-bottom:12px; }
        .room-title { font-size:36px; font-weight:500; letter-spacing:-1.5px; max-width:540px; margin-bottom:12px; }
        .room-muted { color:#758174; font-size:13px; line-height:1.6; }
        .room-badge { background:#e7ede3; padding:9px 14px; border-radius:24px; font-size:12px; white-space:nowrap; }
        .room-viewport { position:relative; height:460px; overflow:hidden; perspective:1500px; touch-action:none; cursor:grab; user-select:none; background:radial-gradient(ellipse at 50% 70%,#e1e7db 0%,#fafbf7 65%); }
        .room-viewport.is-dragging { cursor:grabbing; }
        .room-viewport:focus-visible { outline:3px solid #416451; outline-offset:-4px; }
        .room-scene { position:absolute; left:50%; top:50%; width:360px; height:400px; margin-left:-180px; margin-top:-200px; transform-style:preserve-3d; transform:scale(.76) rotateX(58deg) rotateZ(28deg); }
        .room-box { position:absolute; transform-style:preserve-3d; }
        .room-face { position:absolute; backface-visibility:hidden; box-sizing:border-box; border:1px solid rgba(30,40,30,.08); }
        .room-hotspot { position:absolute; padding:7px 10px; background:white; color:#22372c; border:1px solid #d5ddd4; border-radius:12px; font-size:12px; white-space:nowrap; cursor:pointer; box-shadow:0 3px 14px #0002; }
        .room-hotspot:focus-visible { outline:3px solid #416451; }
        .room-tip { position:absolute; bottom:14px; left:20px; right:20px; text-align:center; color:#758174; font-size:12px; pointer-events:none; }
        .room-footer { padding:22px 40px; border-top:1px solid #e2e7de; background:white; }
        .room-controls .btn { border:1px solid #d5ddd4; background:#fff; color:#263c30; border-radius:10px; padding:10px 15px; font-size:13px; }
        .room-controls .btn:hover { background:#e7ede3; }
        .room-controls .btn:focus-visible { outline:3px solid #416451; outline-offset:2px; }
        .room-details { padding:18px 40px; background:#f0f4ec; border-top:1px solid #e2e7de; }
        @media(max-width:699px) {
            .room-shell { border-radius:18px; }
            .room-header,.room-footer { padding:20px 24px; }
            .room-intro { padding:24px 24px 0; }
            .room-title { font-size:27px; }
            .room-viewport { height:360px; }
            .room-eyebrow { font-size:9px; letter-spacing:1px; }
            .room-details { padding:18px 24px; }
        }
    </style>
<section class="room-shell" aria-labelledby="room-title">
        <div class="room-intro pb-2">
            <h2 id="room-title" class="h5 fw-bold mb-1">Tur 3D kamar</h2>
            <p class="room-muted mb-0">Ilustrasi perkiraan, bukan ukuran asli. Putar, perbesar, lalu klik fasilitasnya.</p>
        </div>
        <div class="room-viewport" id="room-viewport" tabindex="0" role="region"
             aria-label="Kamar 3D interaktif" aria-describedby="room-instructions">
            <div class="room-scene" id="room-scene"></div>
            <p class="room-tip mb-0" id="room-instructions">Geser untuk memutar · Klik kamar lalu scroll untuk zoom</p>
        </div>
        <noscript><p class="px-4">Aktifkan JavaScript untuk melihat dan memutar ilustrasi kamar 3D.</p></noscript>
        <div class="room-details" id="room-details" role="status" aria-live="polite" hidden></div>
        <footer class="room-footer d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="room-controls d-flex flex-wrap gap-2" role="group" aria-label="Kontrol tampilan kamar">
                <button type="button" class="btn" id="rotate-left" aria-label="Putar ke kiri">Putar kiri</button>
                <button type="button" class="btn" id="rotate-right" aria-label="Putar ke kanan">Putar kanan</button>
                <button type="button" class="btn" id="zoom-out" aria-label="Perkecil">−</button>
                <button type="button" class="btn" id="zoom-in" aria-label="Perbesar">+</button>
                <button type="button" class="btn" id="reset-view">Reset tampilan</button>
            </div>
        </footer>
    </section>
<script>
(function () {
    'use strict';
    // Perabot yang digambar mengikuti fasilitas kamar
    let fasilitas = {{ Illuminate\Support\Js::from(array_column($kamar['fasilitas'], 1)) }};
    const ada = nama => fasilitas.includes(nama);
    const viewport = document.getElementById('room-viewport');
    const scene = document.getElementById('room-scene');
    const details = document.getElementById('room-details');
    const initial = { x: 58, y: 28, zoom: 1 };
    let view = { ...initial };
    let drag = null;
    const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

    // Satu balok tersusun dari enam bidang CSS, tanpa React atau pustaka 3D.
    function box(x, y, z, w, h, d, color) {
        const element = document.createElement('div');
        element.className = 'room-box';
        Object.assign(element.style, {
            left:x+'px', top:y+'px', width:w+'px', height:h+'px',
            transform:'translateZ('+z+'px)'
        });
        const faces = [
            [w,h,0,0,'translateZ('+(d/2)+'px)',1],
            [w,h,0,0,'rotateY(180deg) translateZ('+(d/2)+'px)',.72],
            [d,h,(w-d)/2,0,'rotateY(90deg) translateZ('+(w/2)+'px)',.8],
            [d,h,(w-d)/2,0,'rotateY(-90deg) translateZ('+(w/2)+'px)',.9],
            [w,d,0,(h-d)/2,'rotateX(90deg) translateZ('+(h/2)+'px)',1.12],
            [w,d,0,(h-d)/2,'rotateX(-90deg) translateZ('+(h/2)+'px)',.65]
        ];
        faces.forEach(([fw,fh,left,top,transform,brightness]) => {
            const face = document.createElement('div');
            face.className = 'room-face';
            Object.assign(face.style, {
                width:fw+'px', height:fh+'px', left:left+'px', top:top+'px',
                background:color, transform:transform, filter:'brightness('+brightness+')'
            });
            element.appendChild(face);
        });
        scene.appendChild(element);
    }

    // Menyusun ulang isi kamar sesuai fasilitas
    function susun() {
    scene.replaceChildren();
    // Koordinat ilustrasi mengikuti foto Kamar 1
    const kayu='#C9A273', kayuTua='#A98357', putih='#D9E2DF';
    box(-8,-8,-13,376,416,20,'#CFCBBF');
    const lantai=document.createElement('div');
    Object.assign(lantai.style,{position:'absolute',left:'0',top:'0',width:'360px',height:'400px',transform:'translateZ(-2px)',
        background:'repeating-linear-gradient(90deg,#0000 0 58px,#b9b5a8 58px 60px),repeating-linear-gradient(#0000 0 56px,#b9b5a8 56px 58px),#E9E5D8'});
    scene.appendChild(lantai);
    const gambar = daftar => daftar.forEach(part => box(...part));
    if (ada('Kamar mandi dalam')) {
        const keramik=document.createElement('div');
        Object.assign(keramik.style,{position:'absolute',left:'236px',top:'250px',width:'124px',height:'150px',transform:'translateZ(-1px)',
            background:'repeating-linear-gradient(90deg,#0000 0 23px,#fff 23px 25px),repeating-linear-gradient(#0000 0 23px,#fff 23px 25px),#9CC9D6'});
        scene.appendChild(keramik);
        gambar([
            [236,246,36,124,6,74,'#C9D6DA'], [236,252,36,6,62,74,'#C9D6DA'], [236,374,36,6,26,74,'#C9D6DA'], // sekat dengan celah pintu
            [318,344,14,30,24,28,'#FFFFFF'], [348,342,30,10,28,44,'#FFFFFF'], // kloset
            [312,258,19,42,42,38,'#4F8FB0'], [315,261,39,36,36,2,'#BFE4F2'], // bak mandi
            [354,312,82,6,6,96,'#8D969C'], [338,310,128,20,10,4,'#8D969C'] // shower
        ]);
    }
    if (ada('Kipas angin')) gambar([
        [186,190,4,40,40,8,'#3B444D'], [203,207,50,6,6,86,'#8D969C'],
        [180,204,112,52,8,52,'radial-gradient(circle,#3B444D 0 7px,#DCE3E8 8px 22px,#3B444D 23px 25px,#0000 26px)']
    ]);
    gambar([[-8,-8,91,376,8,200,'#E8EAEA'], [-8,0,91,8,408,200,'#DADDDF']]); // dinding

    if (ada('Tempat tidur')) gambar([[4,0,40,150,8,80,kayu], [4,8,17,150,216,34,kayu]]);
    if (ada('Kasur, bantal, dan selimut')) gambar([
        [8,10,46,142,210,24,'#55585F'],
        [6,96,61,146,126,8,'repeating-linear-gradient(20deg,#F2F4F7 0 9px,#2F4A78 9px 16px)'],
        [20,18,66,58,40,14,'#3E8E4B'], [84,18,66,58,40,14,'#B9BEC6']
    ]);
    if (ada('Laci penyimpanan')) gambar([[154,116,17,3,46,24,putih], [154,170,17,3,46,24,putih]]);
    if (ada('Meja belajar')) gambar([[162,0,31,6,52,64,kayu], [226,0,31,6,52,64,kayu], [162,0,66,70,54,6,kayu], [168,42,54,58,10,18,putih]]);
    if (ada('Rak buku')) {
        gambar([[170,0,108,68,20,5,kayu], [192,0,148,46,20,5,kayu]]);
        const warna=['#1F6FB2','#B23A3A','#2B8C9E','#E7E2D0','#26344A','#D9822B'];
        [[174,110,9],[196,150,6]].forEach(([x,z,n])=>{
            for(let i=0;i<n;i++){ const tinggi=22+(i*5)%9; box(x+i*6.6,3,z+tinggi/2,6,13,tinggi,warna[i%warna.length]); }
        });
    }
    if (ada('Lemari')) gambar([
        [238,0,95,112,58,190,kayu], [238,58,95,112,1,32,putih], [293,59,95,2,1,188,kayuTua],
        [285,61,95,4,3,28,'#7D848A'], [299,61,95,4,3,28,'#7D848A']
    ]);
    if (ada('AC')) gambar([[36,0,168,96,20,30,'#FAFBFC'], [42,20,159,84,1,4,'#7D848A']]);
    if (ada('WiFi')) gambar([[0,262,128,10,46,14,'#2F3640'], [2,268,147,3,3,26,'#2F3640'], [2,298,147,3,3,26,'#2F3640']]);

    function hotspot(label, icon, description, x, y, z) {
        const button=document.createElement('button');
        button.type='button';
        button.className='room-hotspot';
        const ikon=document.createElement('i');
        ikon.className='bi bi-'+icon+' me-1';
        ikon.setAttribute('aria-hidden','true');
        button.append(ikon,label);
        button.dataset.z=z;
        button.setAttribute('aria-label','Lihat fasilitas '+label);
        button.setAttribute('aria-controls','room-details');
        Object.assign(button.style,{left:x+'px',top:y+'px',transform:'translateZ('+z+'px)'});
        button.addEventListener('click',()=>{
            details.hidden=false;
            details.textContent=label+' — '+description;
        });
        scene.appendChild(button);
    }
    if (ada('Tempat tidur')) hotspot('Tempat tidur','moon-stars','Kasur single dengan bantal, selimut, dan dua laci di bawahnya.',40,160,100);
    if (ada('Meja belajar')) hotspot('Meja belajar','pencil-square','Meja belajar dengan satu laci.',150,75,70);
    if (ada('Rak buku')) hotspot('Rak buku','book','Dua rak dinding untuk buku dan barang kecil.',150,10,190);
    if (ada('AC')) hotspot('AC','snow','AC dinding untuk menyejukkan kamar.',50,20,200);
    if (ada('WiFi')) hotspot('WiFi','wifi','Koneksi WiFi tersedia di kamar.',10,285,175);
    if (ada('Lemari')) hotspot('Lemari','archive','Lemari dua pintu untuk pakaian dan barang pribadi.',275,40,215);

    if (ada('Kamar mandi dalam')) hotspot('Kamar mandi','droplet','Kamar mandi di dalam kamar, dengan kloset, bak, dan shower.',300,320,115);
    if (ada('Kipas angin')) hotspot('Kipas angin','fan','Kipas angin berdiri.',180,210,165);
    }

    function render() {
        const fit=Math.min(1,viewport.clientWidth/640);
        scene.style.transform='scale('+(view.zoom*.76*fit)+') rotateX('+view.x+'deg) rotateZ('+view.y+'deg)';
        // Label selalu menghadap ke pengguna
        scene.querySelectorAll('.room-hotspot').forEach(b=>b.style.transform='translateZ('+b.dataset.z+'px) rotateZ('+(-view.y)+'deg) rotateX('+(-view.x)+'deg)');
    }
    function zoom(delta) {
        view.zoom=clamp(view.zoom+delta,.6,1.6);
        render();
    }
    function endDrag() {
        drag=null;
        viewport.classList.remove('is-dragging');
    }
    viewport.addEventListener('pointerdown',event=>{
        if(event.target.closest('button') || !event.isPrimary || event.button!==0)return;
        drag={id:event.pointerId,x:event.clientX,y:event.clientY,view:{...view}};
        viewport.setPointerCapture(event.pointerId);
        viewport.classList.add('is-dragging');
        viewport.focus({preventScroll:true});
    });
    viewport.addEventListener('pointermove',event=>{
        if(!drag || drag.id!==event.pointerId)return;
        view.y=drag.view.y+(event.clientX-drag.x)*.4;
        view.x=clamp(drag.view.x-(event.clientY-drag.y)*.25,20,78);
        render();
    });
    viewport.addEventListener('pointerup',endDrag);
    viewport.addEventListener('pointercancel',endDrag);
    viewport.addEventListener('lostpointercapture',endDrag);
    viewport.addEventListener('wheel',event=>{
        if(document.activeElement!==viewport)return; // jangan menahan scroll halaman
        event.preventDefault();
        const pixels=event.deltaY*(event.deltaMode===1?16:event.deltaMode===2?viewport.clientHeight:1);
        zoom(-pixels*.001);
    },{passive:false});
    viewport.addEventListener('keydown',event=>{
        if(event.target!==viewport)return;
        if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','+','=','-'].includes(event.key))return;
        event.preventDefault();
        if(event.key==='ArrowLeft')view.y-=8;
        if(event.key==='ArrowRight')view.y+=8;
        if(event.key==='ArrowUp')view.x=clamp(view.x-5,20,78);
        if(event.key==='ArrowDown')view.x=clamp(view.x+5,20,78);
        if(event.key==='+' || event.key==='=')view.zoom=clamp(view.zoom+.1,.6,1.6);
        if(event.key==='-')view.zoom=clamp(view.zoom-.1,.6,1.6);
        render();
    });
    document.getElementById('rotate-left').addEventListener('click',()=>{view.y-=15;render();});
    document.getElementById('rotate-right').addEventListener('click',()=>{view.y+=15;render();});
    document.getElementById('zoom-in').addEventListener('click',()=>zoom(.15));
    document.getElementById('zoom-out').addEventListener('click',()=>zoom(-.15));
    document.getElementById('reset-view').addEventListener('click',()=>{
        view={...initial};
        details.hidden=true;
        details.textContent='';
        render();
    });
    if('ResizeObserver' in window)new ResizeObserver(render).observe(viewport);
    else window.addEventListener('resize',render);
    susun();
    render();
    // Di form: perabot langsung mengikuti fasilitas yang dicentang
    const pilihan=document.querySelectorAll('input[name="fasilitas[]"]');
    pilihan.forEach(input=>input.addEventListener('change',()=>{
        fasilitas=[...pilihan].filter(p=>p.checked).map(p=>p.value);
        details.hidden=true;
        susun();
        render();
    }));
})();
</script>
