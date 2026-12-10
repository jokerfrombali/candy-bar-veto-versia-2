"""Статическая копия CandyBar v2 (все варианты дизайна) для GitHub Pages.

python3 -I v2/tools/export_static.py [OUT]
Обходит http://localhost:8091 отдельно для каждого варианта (cookie cbv=a|b|c) и кладёт
страницы в OUT/<вариант>/…/index.html. Картинки и файлы темы общие — OUT/wp-content/…,
чтобы не хранить их трижды. В корне — страница выбора варианта.
"""
import concurrent.futures as cf
import json
import os
import re
import shutil
import sys
import urllib.parse
import urllib.request

SRC = "http://localhost:8091"
BASE = "/candy-bar-veto-versia-2"
SITE = "https://jokerfrombali.github.io" + BASE
OUT = sys.argv[1] if len(sys.argv) > 1 else "/Users/macbookm4/candybar/v2/site"
VARIANTS = {"a": "Маркет", "b": "Бутик", "c": "Праздник"}

SKIP = re.compile(r"^/(wp-admin|wp-json|wp-login|xmlrpc|cart|checkout|personal|feed|comments|product-tag)|[?#]|/feed/|\.xml$|/embed/")
SHARED = re.compile(r"^/(wp-content|wp-includes|upload)/")
ATTR = re.compile(r'''(\s(?:href|src|data-src|data-full|xlink:href|action|content)=)(["'])(.*?)\2''', re.S)
SRCSET = re.compile(r'''(\ssrcset=)(["'])(.*?)\2''', re.S)
CSSURL = re.compile(r'''url\((['"]?)(.*?)\1\)''')


def fetch(path, v="a"):
    req = urllib.request.Request(SRC + path, headers={"User-Agent": "static-export", "Cookie": "cbv=" + v})
    try:
        with urllib.request.urlopen(req, timeout=90) as r:
            return r.status, r.headers.get("Content-Type", ""), r.read()
    except urllib.error.HTTPError as e:
        return e.code, e.headers.get("Content-Type", ""), e.read()


def norm(u, cur="/"):
    u = u.strip().replace("&amp;", "&")
    if not u or u.startswith(("data:", "mailto:", "tel:", "javascript:", "#", "//")):
        return None
    if u.startswith(SRC):
        u = u[len(SRC):] or "/"
    elif re.match(r"^https?://", u):
        return None
    elif not u.startswith("/"):
        u = urllib.parse.urljoin(cur, u)
    return urllib.parse.unquote(u)


def is_page(p):
    last = p.split("?")[0].rstrip("/").rsplit("/", 1)[-1]
    return "." not in last or p.endswith("/")


START = ["/", "/catalog/", "/projects/", "/brands/", "/reviews/", "/contacts/", "/help/delivery/", "/help/payment/",
         "/help/company/", "/info/faq/", "/info/vacancy/", "/help/personal-data/", "/help/user-agreement/", "/help/marketing-consent/"]
assets = set()


def collect(html, cur):
    pages, found = set(), set()
    for m in ATTR.finditer(html):
        attr = m.group(1).strip().rstrip("=")
        p = norm(m.group(3), cur)
        if not p:
            continue
        p = p.split("#")[0] or "/"
        if "?ver=" in p or (SHARED.match(p) and "?" in p):
            found.add(p.split("?")[0])
            continue
        if SKIP.search(p.split("?")[0] + ("?" if "?" in p else "")):
            continue
        if attr == "content" and not re.search(r"\.(png|jpe?g|webp|gif|svg)$", p):
            continue
        if attr in ("src", "data-src", "data-full", "xlink:href", "content") or not is_page(p):
            found.add(p)
        elif attr == "href":
            pages.add(p if p.endswith("/") else p + "/")
    for m in SRCSET.finditer(html):
        for part in m.group(3).split(","):
            p = norm(part.strip().split(" ")[0], cur)
            if p:
                found.add(p.split("?")[0])
    # пути картинок внутри JSON (data-p, data-viewed) — тоже нужны в статике
    for m in re.finditer(r'(?:&quot;|")i(?:&quot;|"):(?:&quot;|")(\\?/wp-content[^"&]+)', html):
        found.add(m.group(1).replace("\\/", "/"))
    return pages, found


def crawl(v):
    store, seen, todo = {}, set(), list(START)
    while todo:
        batch = [p for p in dict.fromkeys(todo) if p not in seen]
        todo = []
        seen.update(batch)
        with cf.ThreadPoolExecutor(8) as ex:
            for path, (st, ct, body) in zip(batch, ex.map(lambda p: fetch(p, v), batch)):
                if st != 200 or "text/html" not in ct:
                    continue
                html = body.decode("utf-8", "replace")
                store[path] = html
                np, na = collect(html, path)
                assets.update(na)
                todo += [p for p in np if p not in seen]
        print(f"[{v}] pages: {len(store)}  queued: {len(todo)}  assets: {len(assets)}", flush=True)
    return store


def rewriter(v):
    vb = f"{BASE}/{v}"

    def pre(p):
        if not p.startswith("/") or p.startswith("//") or p.startswith(BASE + "/"):
            return p
        return (BASE if SHARED.match(p) else vb) + p

    def attr(m):
        return m.group(1) + m.group(2) + pre(m.group(3)) + m.group(2)

    def rw(text):
        text = re.sub(re.escape(SRC) + r"(?=/(?:wp-content|wp-includes|upload)/)", BASE, text)
        text = re.sub(re.escape(SRC.replace("/", "\\/")) + r"(?=\\/(?:wp-content|wp-includes|upload)\\/)", BASE.replace("/", "\\/"), text)
        text = text.replace(SRC.replace("/", "\\/"), (SITE + "/" + v).replace("/", "\\/")).replace(SRC, SITE + "/" + v)
        text = ATTR.sub(attr, text)
        text = SRCSET.sub(lambda m: m.group(1) + m.group(2) + ", ".join(pre(x.strip()) for x in m.group(3).split(",")) + m.group(2), text)
        text = CSSURL.sub(lambda m: f"url({m.group(1)}{pre(m.group(2))}{m.group(1)})", text)
        # конфигурация фронтенда: статический режим и базовые пути
        text = re.sub(r'"static":(?:false|"")', f'"static":true,"vbase":"{vb}/","root":"{BASE}/"', text)
        return text
    return rw


def out_path(p):
    return os.path.join(OUT, urllib.parse.unquote(p).lstrip("/"))


def save_asset(p):
    dest = out_path(p)
    if os.path.exists(dest):
        return 0
    st, ct, body = fetch(urllib.parse.quote(p))
    if st != 200:
        return 0
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    extra = set()
    if p.endswith(".css"):
        css = body.decode("utf-8", "replace")
        for m in CSSURL.finditer(css):
            u = m.group(2)
            if u.startswith("data:") or (re.match(r"^https?://", u) and not u.startswith(SRC)):
                continue
            q = norm(u.split("?")[0].split("#")[0], p)
            if q:
                extra.add(q)
        body = rewriter("a")(css).encode()
    with open(dest, "wb") as f:
        f.write(body)
    for q in extra:
        save_asset(q)
    return len(body)


LANDING = """<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CandyBar — версия 2: три варианта дизайна</title><meta name="robots" content="noindex">
<link rel="icon" href="{base}/wp-content/themes/candybar2/assets/img/favicon.png">
<style>body{{margin:0;font:16px/1.5 system-ui,sans-serif;background:#f6f4f2;color:#1d1d1f}}.w{{max-width:1240px;margin:0 auto;padding:40px 20px}}h1{{font-size:clamp(28px,4vw,44px);margin:0 0 8px}}p.l{{color:#6e6e73;max-width:760px}}
.g{{display:grid;gap:24px;margin-top:32px}}@media(min-width:900px){{.g{{grid-template-columns:repeat(3,1fr)}}}}
.c{{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.06);display:flex;flex-direction:column;text-decoration:none;color:inherit;transition:transform .2s}}.c:hover{{transform:translateY(-4px)}}
.f{{position:relative;height:300px;overflow:hidden;background:#eee}}.f iframe{{position:absolute;top:0;left:0;width:1440px;height:1000px;border:0;transform:scale(.27);transform-origin:0 0;pointer-events:none}}
.b{{padding:20px}}.b b{{font-size:22px;display:block}}.b span{{color:#6e6e73;font-size:15px}}.btn{{display:inline-block;margin-top:14px;background:#1d1d1f;color:#fff;padding:10px 18px;border-radius:10px;font-weight:700}}
ul{{color:#444;padding-left:20px}}footer{{margin-top:40px;color:#6e6e73;font-size:14px}}a{{color:#e2457a}}</style></head><body><div class="w">
<h1>CandyBar · версия 2</h1>
<p class="l">Тот же контент мастерской десертов (591 товар, 128 разделов, 165 проектов, 176 отзывов), три варианта интерфейса по мотивам юзабилити лидеров ниши. Переключать варианты можно на любой странице — внизу, в подвале.</p>
<div class="g">{cards}</div>
<h2>Что улучшено во всех вариантах</h2><ul>
<li>Карточка товара: цена за штуку и живой итог, минимальный заказ и кратность, дата готовности, доставка и самовывоз на первом экране, состав, хранение, таблица доставки, FAQ, отзывы, «С этим заказывают», «Вы смотрели», калькулятор «сколько на гостей», «Купить в 1 клик», липкая панель покупки на мобильном.</li>
<li>Каталог: мгновенные фильтры (цена, «за 1 день», «от 1 шт.», тип, вкус), сортировка, «Показать ещё», активные фильтры чипсами, подразделы с картинками.</li>
<li>Корзина-шторка с прогрессом до минимальной суммы, избранное, живой поиск с подсказками, нижняя панель навигации на телефоне.</li>
<li>Сохранена GEO/AI-оптимизация v1: JSON-LD, «Коротко», FAQ, llms.txt.</li></ul>
<footer>Статическая демо-версия: корзина и избранное работают в браузере, заявки и оформление заказа — в полной WordPress-версии (см. репозиторий). <a href="https://github.com/jokerfrombali/candy-bar-veto-versia-2">Исходники</a> · <a href="https://jokerfrombali.github.io/candy-bar-veto-versia-1/">Версия 1</a></footer>
</div></body></html>"""


if __name__ == "__main__":
    if os.path.isdir(OUT):
        shutil.rmtree(OUT)
    os.makedirs(OUT)
    descs = {}
    for v in VARIANTS:
        store = crawl(v)
        rw = rewriter(v)
        for path, html in store.items():
            dest = out_path(f"/{v}{path}") + ("index.html" if path.endswith("/") else "/index.html")
            os.makedirs(os.path.dirname(dest), exist_ok=True)
            with open(dest, "w") as f:
                f.write(rw(html))
        st, ct, body = fetch("/?cb2=search-index", v)
        with open(out_path(f"/{v}/search-index.json"), "wb") as f:
            f.write(body)
        assets.update(x["i"] for x in json.loads(body) if str(x.get("i", "")).startswith("/wp-content/"))
        st, ct, body = fetch("/__nope__/", v)
        with open(out_path(f"/{v}/404.html"), "w") as f:
            f.write(rw(body.decode("utf-8", "replace")))
        print(f"[{v}] saved {len(store)} pages", flush=True)
    with cf.ThreadPoolExecutor(8) as ex:
        total = sum(ex.map(save_asset, sorted(assets)))
    shutil.copy(out_path("/a/404.html"), out_path("/404.html"))
    for extra in ("/llms.txt", "/llms-full.txt", "/robots.txt"):
        st, ct, body = fetch(extra)
        if st == 200:
            with open(out_path(extra), "w") as f:
                f.write(body.decode().replace(SRC, SITE + "/a"))
    meta = {"a": "Интернет-магазин: мегаменю, фильтры, быстрая покупка прямо с карточки. По мотивам Cake&Cake и ВкусВилл.",
            "b": "Премиальная витрина: крупные фото, засечки, минимум шума, акцент на индивидуальный заказ. По мотивам UDC-кафе.",
            "c": "Кенди-бар под ключ: подбор по поводу, калькулятор гостей, заявка и портфолио. По мотивам Конфеттериа и Cake&Cake."}
    cards = "".join(
        f'<a class="c" href="{BASE}/{v}/"><div class="f"><iframe src="{BASE}/{v}/" loading="lazy" tabindex="-1" title="Превью варианта {v.upper()}"></iframe></div>'
        f'<div class="b"><b>{v.upper()} · {name}</b><span>{meta[v]}</span><br><span class="btn">Открыть вариант {v.upper()}</span></div></a>'
        for v, name in VARIANTS.items())
    with open(os.path.join(OUT, "index.html"), "w") as f:
        f.write(LANDING.format(base=BASE, cards=cards))
    open(os.path.join(OUT, ".nojekyll"), "w").close()
    print(f"done: assets {len(assets)}, {total / 1e6:.0f} MB")
