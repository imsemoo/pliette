import json,sys
from fontTools.ttLib import TTFont
from fontTools.varLib.instancer import instantiateVariableFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.pens.boundsPen import BoundsPen
d='node_modules/@fontsource-variable/bricolage-grotesque/files/'
for n in ['standard','opsz','wght','wdth']:
    f=TTFont(d+'bricolage-grotesque-latin-%s-normal.woff2'%n)
    print(n,[(a.axisTag,a.minValue,a.defaultValue,a.maxValue) for a in f['fvar'].axes])
f=TTFont(d+'bricolage-grotesque-latin-standard-normal.woff2')
tags={a.axisTag for a in f['fvar'].axes}
loc={'wght':800}
if 'opsz' in tags: loc['opsz']=96
if 'wdth' in tags: loc['wdth']=100
f=instantiateVariableFont(f,loc)
gs=f.getGlyphSet(); cmap=f.getBestCmap(); upm=f['head'].unitsPerEm
def run(text,track):
    pen=SVGPathPen(gs); x=0
    for ch in text:
        g=cmap[ord(ch)]
        gs[g].draw(TransformPen(pen,(1,0,0,-1,x,0)))
        x+=gs[g].width+track*upm
    x-=track*upm
    bp=BoundsPen(gs); 
    # bounds via second pass
    xx=0
    for ch in text:
        g=cmap[ord(ch)]; gs[g].draw(TransformPen(bp,(1,0,0,-1,xx,0))); xx+=gs[g].width+track*upm
    return {'d':pen.getCommands(),'adv':x,'bounds':bp.bounds}
out={'upm':upm,'loc':loc,'word':run('pliette',-0.04),'p':run('p',0),'asc':f['hhea'].ascent,'desc':f['hhea'].descent,'xh':getattr(f['OS/2'],'sxHeight',None)}
json.dump(out,open('glyphs.json','w'))
print(out['loc'],out['word']['bounds'],out['p']['bounds'],len(out['word']['d']))
