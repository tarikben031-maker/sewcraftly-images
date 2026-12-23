import sys,glob
from PIL import Image
f=sys.argv[2:]; w=Image.new('RGB',(600*3,400*((len(f)+2)//3)),'white')
for k,x in enumerate(f): w.paste(Image.open(x).resize((600,400),Image.LANCZOS),(600*(k%3),400*(k//3)))
w.save(sys.argv[1],quality=85)
