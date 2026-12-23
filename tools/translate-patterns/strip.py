"""python3 strip.py out.jpg covers... : bottom of the sketch card of each cover, enlarged"""
import sys
from PIL import Image
t=[Image.open(f).convert('RGB').crop((1150,480,1650,1010)) for f in sys.argv[2:]]
c=5; r=-(-len(t)//c); o=Image.new('RGB',(c*400,r*424),'red')
for i,x in enumerate(t): o.paste(x.resize((396,420)),(i%c*400,i//c*424))
o.save(sys.argv[1],quality=90)
