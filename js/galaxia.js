(() => {
    const canvas = document.querySelector('#galaxia');
    const ctx = canvas.getContext('2d');
    if (!ctx) return;
    const escenario = document.querySelector('#escenario');
    const sinMovimiento = matchMedia('(prefers-reduced-motion:reduce)');
    const polvo = Array.from({length:650}, () => ({
        x:Math.random(), dispersion:(Math.random()+Math.random()+Math.random()-1.5),
        radio:.25+Math.random()*.95, brillo:.16+Math.random()*.43
    }));
    const planetas = [
        {color:'#a9c1ef',sombra:'#243766',franja:'#7399dd',r:27,anillo:true},
        {color:'#ffa77b',sombra:'#452341',franja:'#b6564e',r:19},
        {color:'#c6ecdc',sombra:'#245a69',franja:'#62acaf',r:15}
    ];
    let w,h,limite,imagen,frame,visible=true;
    function preparar() {
        const caja=canvas.getBoundingClientRect(), estrella=escenario.getBoundingClientRect();
        w=caja.width; h=caja.height;
        if(!w || !h) return;
        const escala=Math.min(devicePixelRatio || 1,2);
        canvas.width=Math.round(w*escala);canvas.height=Math.round(h*escala);
        ctx.setTransform(escala,0,0,escala,0,0);
        limite={x:estrella.left-caja.left-12,y:estrella.top-caja.top-14,
            w:estrella.width+24,h:estrella.height+28};
        imagen=document.createElement('canvas');
        imagen.width=w;imagen.height=h;
        const fondo=imagen.getContext('2d');
        for(let i=0;i<34;i++){
            const t=i/33,x=w*t,y=h*(.68-.45*t+.06*Math.sin(t*7)),r=Math.max(50,w*.09);
            const nube=fondo.createRadialGradient(x,y,0,x,y,r);
            nube.addColorStop(0,i%3?'rgba(147,131,229,.095)':'rgba(99,165,208,.12)');
            nube.addColorStop(1,'rgba(87,75,155,0)');
            fondo.fillStyle=nube;fondo.fillRect(x-r,y-r,2*r,2*r);
        }
        for(const p of polvo){
            const x=p.x*w,y=h*(.68-.45*p.x+.06*Math.sin(p.x*7)+p.dispersion*.115);
            fondo.fillStyle='rgba(215,218,255,'+p.brillo+')';
            fondo.beginPath();fondo.arc(x,y,p.radio,0,Math.PI*2);fondo.fill();
        }
        // Atenúa el polvo de forma continua alrededor del logotipo.
        const cx=limite.x+limite.w/2, cy=limite.y+limite.h/2;
        const halo=fondo.createRadialGradient(cx,cy,0,cx,cy,limite.w*.75);
        halo.addColorStop(0,'rgba(0,0,0,.91)');
        halo.addColorStop(.52,'rgba(0,0,0,.72)');
        halo.addColorStop(1,'rgba(0,0,0,0)');
        fondo.globalCompositeOperation='destination-out';
        fondo.fillStyle=halo; fondo.fillRect(0,0,w,h);
        reiniciar();
    }
    function dibujar(ms){
        if(!imagen)return;
        const t=sinMovimiento.matches?4:ms/1000;
        ctx.clearRect(0,0,w,h);ctx.save();

        ctx.drawImage(imagen,0,0);
        planetas.forEach((p,i)=>{
            const fase=t*.13+i*2.35, lado=i%2===0;
            const estrecho=w-limite.w<120;
            const x=estrecho?w*(.16+.30*i)+Math.sin(fase)*8:
                (lado?limite.x*.52:limite.x+limite.w+(w-limite.x-limite.w)*.47)+Math.sin(fase)*12;
            const y=estrecho?Math.max(20,limite.y*.48)+Math.cos(fase)*4:
                h*(.22+i*.23)+Math.cos(fase)*15;
            const r=estrecho?p.r*.56:p.r;
            const distancia = Math.hypot(Math.max(limite.x-x,0,x-limite.x-limite.w),Math.max(limite.y-y,0,y-limite.y-limite.h));
            if (distancia < r*1.65) return;
            ctx.save();ctx.translate(x,y);ctx.rotate(-.30);ctx.globalAlpha=.73*Math.min(1,Math.max(0,(Math.sin(fase)+.78)*1.5));
            if(p.anillo){ctx.strokeStyle=p.color;ctx.lineWidth=2;ctx.beginPath();ctx.ellipse(0,0,r*1.6,r*.34,0,0,Math.PI*2);ctx.stroke();}
            ctx.save();ctx.beginPath();ctx.arc(0,0,r,0,Math.PI*2);ctx.clip();
            const luz=ctx.createRadialGradient(-r*.45,-r*.45,0,0,0,r*1.14);
            luz.addColorStop(0,p.color);luz.addColorStop(1,p.sombra);
            ctx.fillStyle=luz;ctx.fillRect(-r,-r,r*2,r*2);
            ctx.strokeStyle=p.franja;ctx.lineWidth=r*.13;
            for(let k=-2;k<3;k++){const y0=k*r*.32;ctx.beginPath();ctx.moveTo(-r,y0);ctx.quadraticCurveTo(r*Math.sin(fase),y0+r*.52,r,y0);ctx.stroke();}
            ctx.restore();
            if(p.anillo){ctx.beginPath();ctx.ellipse(0,0,r*1.6,r*.34,0,0,Math.PI);ctx.stroke();}
            ctx.restore();
        });
        ctx.restore();
        if(!sinMovimiento.matches && visible && !document.hidden)frame=requestAnimationFrame(dibujar);
    }
    function reiniciar(){cancelAnimationFrame(frame);dibujar(performance.now());}
    new ResizeObserver(preparar).observe(escenario);
    window.addEventListener('resize',preparar);
    new IntersectionObserver(([entrada])=>{visible=entrada.isIntersecting;reiniciar();}).observe(canvas);
    document.addEventListener('visibilitychange',reiniciar);
    sinMovimiento.addEventListener('change',reiniciar);
    preparar();
})();
