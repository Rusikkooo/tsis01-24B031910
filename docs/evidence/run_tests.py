import json, re, subprocess, time, datetime, sys
from playwright.sync_api import sync_playwright
SRC="src"
srv=subprocess.Popen(["php","-S","127.0.0.1:8099","-t",SRC],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
time.sleep(1.5)
B="http://127.0.0.1:8099"
PAGES=["index.php","education.php","projects.php","contact.php"]
LANGS=["kk","ru","en"]
res={}
def rec(t,ok,actual): res[t]={"ok":bool(ok),"actual":actual}
with sync_playwright() as p:
    br=p.chromium.launch()
    # T01 pages open, one h1
    bad=[]
    ctx=br.new_context(); pg=ctx.new_page()
    for l in LANGS:
        for pa in PAGES:
            r=pg.goto(f"{B}/{pa}?lang={l}")
            if r.status!=200 or pg.locator("h1").count()!=1: bad.append((pa,l,r.status,pg.locator("h1").count()))
    rec("T01",not bad,"12 page/lang combos: 200 OK and exactly one h1" if not bad else str(bad))
    # T02 language switch + html lang + cookie persistence
    out=[]
    for l in LANGS:
        c=br.new_context(); g=c.new_page(); g.goto(B+"/index.php")
        g.click(f'[data-testid="lang-{l}"]')
        a=g.eval_on_selector("html","e=>e.lang")
        g.click('.nav a[href*="projects"]') if g.locator('.nav a[href*="projects"]').count() else g.goto(B+"/projects.php")
        b=g.eval_on_selector("html","e=>e.lang")
        out.append((l,a,b)); c.close()
    rec("T02",all(a==l and b==l for l,a,b in out),f"click then next page, html lang: {out}")
    # T03 invalid lang
    c=br.new_context(); g=c.new_page(); g.goto(B+"/index.php?lang=xx")
    v1=g.eval_on_selector("html","e=>e.lang")
    g.goto(B+"/index.php?lang=%3Cscript%3Ealert(1)%3C/script%3E"); html=g.content()
    v2=g.eval_on_selector("html","e=>e.lang")
    rec("T03",v1=="ru" and v2=="ru" and "alert(1)" not in html,f"lang=xx -> {v1}; script payload -> {v2}, payload reflected: {'alert(1)' in html}")
    # T04 testids
    ok=True;det=[]
    for l in LANGS:
        pg.goto(f"{B}/index.php?lang={l}")
        n=[pg.locator(f'[data-testid="{x}"]').count() for x in ("lang-kk","lang-ru","lang-en","menu")]
        det.append(n); ok&=all(x==1 for x in n)
    rec("T04",ok,f"counts kk/ru/en/menu per lang: {det}")
    # T05 sections
    need={"index.php":["intro","plans"],"education.php":["education","subjects"],"projects.php":["projects","activities"],"contact.php":["contact","privacy"]}
    miss=[]
    for pa,secs in need.items():
        for l in LANGS:
            pg.goto(f"{B}/{pa}?lang={l}")
            for s in secs:
                if pg.locator(f'[data-section="{s}"]').count()!=1: miss.append((pa,l,s))
    rec("T05",not miss,"all 8 data-section markers present once in every language" if not miss else str(miss))
    # T06 meta
    bad=[]
    for pa in PAGES:
        for l in LANGS:
            pg.goto(f"{B}/{pa}?lang={l}")
            h=pg.content()
            cs=pg.locator('meta[charset]').count(); vp=pg.locator('meta[name=viewport]').count(); ti=pg.title()
            if not(cs==1 and vp==1 and ti.strip()): bad.append((pa,l,cs,vp,ti))
    rec("T06",not bad,"charset, viewport, non-empty title on 12 combos" if not bad else str(bad))
    # T07 alt
    bad=[]
    for pa in PAGES:
        pg.goto(f"{B}/{pa}?lang=ru")
        for e in pg.query_selector_all("img"):
            a=e.get_attribute("alt")
            if a is None or (a.strip()=="" and e.get_attribute("aria-hidden")!="true" and e.get_attribute("role")!="presentation"): bad.append((pa,e.get_attribute("src")))
    rec("T07",not bad,"every <img> has alt (decorative ones marked)" if not bad else str(bad))
    # T08 no horizontal scroll at 375
    bad=[]
    m=br.new_context(viewport={"width":375,"height":800},device_scale_factor=2,is_mobile=True); mp=m.new_page()
    for pa in PAGES:
        for l in LANGS:
            mp.goto(f"{B}/{pa}?lang={l}"); mp.wait_for_timeout(300)
            sw,cw=mp.evaluate("[document.documentElement.scrollWidth,document.documentElement.clientWidth]")
            if sw>cw: bad.append((pa,l,sw,cw))
    rec("T08",not bad,"scrollWidth <= clientWidth at 375 px on 12 combos" if not bad else str(bad))
    mp.goto(B+"/index.php?lang=ru"); mp.screenshot(path="shot_mobile_home.png",full_page=True)
    # T09 mobile menu
    mp.goto(B+"/index.php?lang=en")
    before=mp.get_attribute('[data-testid="menu"]',"aria-expanded")
    mp.click('[data-testid="menu"]'); after=mp.get_attribute('[data-testid="menu"]',"aria-expanded")
    vis=mp.locator("#nav a").first.is_visible()
    mp.keyboard.press("Escape"); closed=mp.get_attribute('[data-testid="menu"]',"aria-expanded")
    rec("T09",before=="false" and after=="true" and vis and closed=="false",f"aria-expanded {before} -> {after}, link visible {vis}, after Escape {closed}")
    # T10 theme persistence
    c=br.new_context(); g=c.new_page(); g.goto(B+"/index.php"); t0=g.eval_on_selector("html","e=>e.dataset.theme")
    g.click("#theme"); t1=g.eval_on_selector("html","e=>e.dataset.theme"); g.reload(); t2=g.eval_on_selector("html","e=>e.dataset.theme")
    rec("T10",t0=="light" and t1=="dark" and t2=="dark",f"default {t0}, after click {t1}, after reload {t2}")
    # T11 external requests
    hosts=set()
    c=br.new_context(); g=c.new_page(); g.on("request",lambda r:hosts.add(re.sub(r"^https?://([^/]+).*",r"\1",r.url)))
    for pa in PAGES: g.goto(f"{B}/{pa}?lang=kk")
    rec("T11",hosts=={"127.0.0.1:8099"},f"hosts contacted: {sorted(hosts)}")
    # T12 Kazakh glyphs use local font
    g.goto(B+"/index.php?lang=kk"); g.wait_for_timeout(500)
    chk=g.evaluate("document.fonts.ready.then(()=>document.fonts.check('16px \"Inter Tight\"','ӘҒҚҢӨҰҮҺІәғқңөұүһі'))")
    rec("T12",chk,f"document.fonts.check for Kazakh letters: {chk}")
    # T13 no private data
    pat=re.compile(r"(\+?\d[\d\s\-()]{9,}\d)|([\w.-]+@[\w.-]+\.\w+)")
    found=[]
    for pa in PAGES:
        for l in LANGS:
            pg.goto(f"{B}/{pa}?lang={l}"); txt=pg.inner_text("body")
            for m_ in pat.finditer(txt): found.append((pa,l,m_.group(0)))
    rec("T13",not found,"no phone or e-mail pattern in rendered text of 12 combos" if not found else str(found))
    # T14 external link safety + keyboard
    pg.goto(B+"/contact.php?lang=en")
    a=pg.locator('[data-section="contact"] a[href^="https://github.com"]')
    rel=a.first.get_attribute("rel"); href=a.first.get_attribute("href")
    pg.goto(B+"/index.php?lang=en"); pg.keyboard.press("Tab"); f=pg.evaluate("document.activeElement.className")
    rec("T14",rel and "noopener" in rel and href=="https://github.com/Rusikkooo" and "skip" in f,f"github rel={rel}, href={href}, first Tab focus: {f}")
    # T15 all pages: aria-current
    pg.goto(B+"/projects.php?lang=en"); ac=pg.locator('.nav a[aria-current="page"]').count()
    rec("T15",ac==1,f"aria-current links on projects page: {ac}")
    br.close()
srv.terminate()
res["_date"]=datetime.date.today().isoformat()
json.dump(res,open("results.json","w"),ensure_ascii=False,indent=1)
for k,v in res.items():
    if k!="_date": print(k,"PASS" if v["ok"] else "FAIL",v["actual"])
