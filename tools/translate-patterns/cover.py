"""Localized post cover from the finished EN cover: keeps photo, sketch card, bar; redraws the texts.
make(en_cover, out, lang, title_lines, subtitle, code, sizes_key, level)  sizes_key: women|men|kids|xsxl"""
import os
from PIL import Image, ImageDraw, ImageFont, ImageFilter
import numpy as np
FD='/usr/share/fonts/truetype/google-fonts/'
def F(n,s): return ImageFont.truetype(FD+n,s)
TERRA=(181,83,60); INK=(30,27,25); MUTED=(110,98,90)
TX={'fr':('PATRON DE COUTURE PDF GRATUIT','CODE PATRON','A4 & US Letter','Instructions pas à pas','NIVEAU'),
'de':('KOSTENLOSES PDF-SCHNITTMUSTER','SCHNITT-CODE','A4 & US Letter','Nähanleitung inklusive','NIVEAU'),
'nl':('GRATIS PDF-NAAIPATROON','PATROONCODE','A4 & US Letter','Stap-voor-stap uitleg','NIVEAU'),
'es':('PATRÓN DE COSTURA PDF GRATIS','CÓDIGO','A4 y US Letter','Instrucciones paso a paso','NIVEL'),
'it':('CARTAMODELLO PDF GRATIS','CODICE','A4 e US Letter','Istruzioni passo dopo passo','LIVELLO')}
SIZES={'women':('Tailles 36 – 56','Größen 34 – 54','Maten 34 – 54','Tallas 36 – 56','Taglie 40 – 60'),'men':('Tailles 35 – 52 (XS – 2XL)','Größen 35 – 52 (XS – 2XL)','Maten 35 – 52 (XS – 2XL)','Tallas 35 – 52 (XS – 2XL)','Taglie 35 – 52 (XS – 2XL)'),
'kids':('Tailles US 2 – 18 (enfant)','US-Größen 2 – 18 (Kinder)','Maten US 2 – 18 (kinderen)','Tallas US 2 – 18 (niños)','Taglie US 2 – 18 (bambini)'),'xsxl':('Tailles XS – XL','Größen XS – XL','Maten XS – XL','Tallas XS – XL','Taglie XS – XL')}
LEVEL={'beginner':(1,'Débutante','Anfänger','Beginner','Principiante','Principiante'),'confident':(1,'Débutante confiante','Anfänger mit Übung','Ervaren beginner','Principiante con práctica','Principiante con pratica'),
'intermediate':(2,'Intermédiaire','Fortgeschritten','Gemiddeld','Intermedio','Intermedio'),'advanced':(3,'Confirmée','Profi','Gevorderd','Avanzado','Avanzato')}
def make(src,out,l,title,sub,code,sizes,level,filled=None):
    i=('fr','de','nl','es','it').index(l); im=Image.open(src).convert('RGB'); W,H=im.size
    if (W,H)!=(1650,1100): im=im.resize((1650,1100),Image.LANCZOS); W,H=1650,1100
    a=np.array(im); BY=H-110; PX=632
    bg=tuple(int(v) for v in np.median(a[4:40,1500:1645].reshape(-1,3),axis=0))
    wh=(a[:BY-4,1050:].min(axis=2)>=253); ys=np.where(wh.sum(axis=1)>150)[0]; xs=np.where(wh.sum(axis=0)>80)[0]
    x0,x1,y0,y1=xs.min()+1050,xs.max()+1050,ys.min(),ys.max()
    card=im.crop((x0+6,y0+6,x1-5,y1-5)); cw,ch=x1-x0+1,y1-y0+1   # inside of the card, redrawn with a clean shadow below
    if y1>=BY-8:   # EN card runs into the bottom bar: keep the last rows (hem line) and give it a white margin
        yb=y1+1
        while yb<BY+14 and a[yb,x1-34:x1-14].min()>200: yb+=1
        c2=Image.new('RGB',(card.width,yb-(y0+6)+16),(255,255,255)); c2.paste(im.crop((x0+6,y0+6,x1-5,yb)),(0,0)); cc=np.array(c2); t=cc[y1-y0-46:]; t[t.min(axis=2)>185]=255; card=Image.fromarray(cc); ch=card.height+11
    ca=np.array(card); g=ca.min(axis=2)<235   # the old EN pill may overlap the top of the card: wipe it
    if g[0].sum()>12:
        xs2=np.where(g[0])[0]; r=0
        while r<60 and g[r,xs2.min():xs2.max()+1].sum()>0: r+=1
        ca[:r+3,max(0,xs2.min()-6):xs2.max()+30]=255; card=Image.fromarray(ca)
    bar=im.crop((PX,BY,W,H)); d=ImageDraw.Draw(im); d.rectangle((PX,0,W,BY-1),fill=bg)
    tx=690; maxw=W-60-tx; size=96
    while max(d.textlength(t,font=F('Poppins-Bold.ttf',size)) for t in title)>maxw: size-=2
    kf=F('Poppins-Bold.ttf',size); kw='\n'.join(title)
    d.multiline_text((tx,80),kw,font=kf,fill=INK,spacing=6); bottom=d.multiline_textbbox((tx,80),kw,font=kf,spacing=6)[3]
    if sub:
        s=40
        while d.textlength(sub,font=F('Poppins-Light.ttf',s))>maxw: s-=1
        d.text((tx,bottom+18),sub,font=F('Poppins-Light.ttf',s),fill=MUTED); bottom+=82
    else: bottom+=18
    T=TX[l]; py=bottom+18; pf=F('Poppins-Bold.ttf',38)
    pw=d.textlength(T[0],font=pf)+60; ty=py+76+20; th=64
    issues=[]
    ny=max(y0,round(py+76+20)); k=min(1,(BY-26-ny)/ch)
    if k<1: card=card.resize((round(card.width*k),round(card.height*k)),Image.LANCZOS)
    nw,nh=card.width+11,card.height+11; nx=x1-nw; box=(nx,ny,nx+nw,ny+nh)
    m=Image.new('L',(W,H),0); ImageDraw.Draw(m).rounded_rectangle(box,26,fill=70); m=m.filter(ImageFilter.GaussianBlur(18))
    im.paste(Image.new('RGB',(W,H),(120,90,70)),(0,8),m); d=ImageDraw.Draw(im)
    if BY<ny+nh+40: d.rectangle((PX,BY,W,H),fill=INK); im.paste(bar,(PX,BY)); d=ImageDraw.Draw(im)
    d.rounded_rectangle(box,26,fill=(255,255,255)); im.paste(card,(nx+6,ny+6)); y0=ny; x0=nx
    if k<0.8: issues.append('card scaled %.2f'%k)
    lim=x0-30  # text must stay left of the card when level with it
    d.rounded_rectangle((tx,py,tx+pw,py+76),38,fill=INK); d.text((tx+30,py+38),T[0],font=pf,fill='white',anchor='lm')
    cf=F('Poppins-Bold.ttf',21); k2=F('Poppins-Bold.ttf',34); lw=d.textlength(T[1],font=cf); c='#'+code
    xe=tx+28+lw+34+d.textlength(c,font=k2)+30
    d.rounded_rectangle((tx,ty,xe,ty+th),32,fill=TERRA); d.text((tx+28,ty+32),T[1],font=cf,fill='white',anchor='lm')
    d.line((tx+28+lw+17,ty+16,tx+28+lw+17,ty+th-16),fill='white',width=2); d.text((tx+28+lw+34,ty+33),c,font=k2,fill='white',anchor='lm')
    if ty+th>y0-10 and xe>lim: issues.append('code/card')
    y=max(610,ty+th+40); ff=F('Poppins-Medium.ttf',30)
    for t in (SIZES[sizes][i],T[2],T[3]):
        s=30
        while tx+52+d.textlength(t,font=F('Poppins-Medium.ttf',s))>lim: s-=1
        d.ellipse((tx,y+4,tx+34,y+38),fill=TERRA); d.line((tx+9,y+21,tx+15,y+28,tx+26,y+13),fill='white',width=4)
        d.text((tx+52,y+21),t,font=F('Poppins-Medium.ttf',s),fill=INK,anchor='lm'); y+=58
    y+=22; Hh=64; lf=F('Poppins-Bold.ttf',20); n=filled or LEVEL[level][0]; L=LEVEL[level][i+1]; vs=25
    lw=d.textlength(T[4],font=lf)+40
    while tx+lw+d.textlength(L,font=F('Poppins-Bold.ttf',vs))+119>lim: vs-=1
    vf=F('Poppins-Bold.ttf',vs); vw=d.textlength(L,font=vf)+119
    m=Image.new('L',(W,H),0); ImageDraw.Draw(m).rounded_rectangle((tx,y,tx+lw+vw,y+Hh),32,fill=60); m=m.filter(ImageFilter.GaussianBlur(10))
    im.paste(Image.new('RGB',(W,H),(120,90,70)),(0,5),m); d=ImageDraw.Draw(im)
    d.rounded_rectangle((tx,y,tx+lw+vw,y+Hh),32,fill='white',outline=TERRA,width=3); d.rounded_rectangle((tx,y,tx+lw+32,y+Hh),32,fill=TERRA)
    d.rectangle((tx+lw,y+3,tx+lw+32,y+Hh-3),fill='white'); d.text((tx+22,y+32),T[4],font=lf,fill='white',anchor='lm'); vx=tx+lw+20
    for j in range(3):
        cx,cy=vx+j*25+9,y+32; pts=[(cx,cy-10),(cx+9,cy),(cx,cy+10),(cx-9,cy)]
        if j<n: d.polygon(pts,fill=TERRA)
        else: d.polygon(pts,outline=TERRA,width=2)
    d.text((vx+81,y+32),L,font=vf,fill=INK,anchor='lm')
    if y+Hh>BY-10: issues.append('level/bar %d'%(y+Hh))
    im.save(out,quality=86); return issues
