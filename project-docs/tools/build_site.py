"""Crawl the local WordPress (localhost:8080) into a flat static preview.

Usage: python3 -I build_site.py <outdir>
Pages get flat names (about.html, service-x.html, project-x.html ...),
local assets go to assets/, internal links are rewritten.
"""
import os, re, sys, urllib.request, urllib.parse, html, shutil

BASE = 'http://localhost:8080'
OUT = sys.argv[1]
os.makedirs(os.path.join(OUT, 'assets'), exist_ok=True)

START = ['/', '/about-us/', '/services/', '/projects/', '/insights/', '/notices/', '/contact/',
         '/salary-tax-calculator/', '/faq/', '/downloads/', '/privacy-policy/']
SPECIAL = {'/': 'index.html', '/about-us/': 'about.html'}
SKIP = re.compile(r'^/(wp-admin|wp-login|wp-json|feed|xmlrpc|comments|author|page/|wp-sitemap|\?)|/feed/$|/page/\d+/$')


def page_name(path):
    path = urllib.parse.urlsplit(path).path
    if not path.endswith('/') and '.' not in path.rsplit('/', 1)[-1]:
        path += '/'
    if path in SPECIAL:
        return SPECIAL[path]
    parts = [p for p in path.strip('/').split('/') if p]
    if parts[0] == 'services' and len(parts) == 2:
        return 'service-' + parts[1] + '.html'
    if parts[0] == 'projects' and len(parts) == 2:
        return 'project-' + parts[1] + '.html'
    if parts[0] == 'notices' and len(parts) == 2:
        return 'notice-' + parts[1] + '.html'
    return '-'.join(parts) + '.html'


def fetch(url):
    with urllib.request.urlopen(url, timeout=60) as r:
        return r.read(), r.headers.get_content_type()


assets = {}


def asset_name(path):
    p = urllib.parse.urlsplit(path).path
    name = p.rsplit('/', 1)[-1]
    if '/themes/alpha-theme/assets/' in p:
        return 'assets/' + name
    if '/alpha-core/assets/downloads/' in p:
        return 'downloads/' + name
    return 'assets/wp/' + re.sub(r'[^A-Za-z0-9._-]', '-', p.strip('/'))


def get_asset(path):
    if path in assets:
        return assets[path]
    name = asset_name(path)
    data, ctype = fetch(BASE + urllib.parse.urlsplit(path).path)
    dest = os.path.join(OUT, name)
    os.makedirs(os.path.dirname(dest), exist_ok=True)
    with open(dest, 'wb') as f:
        f.write(data)
    assets[path] = name
    return name


queue = list(START)
seen = set()
pages = {}
while queue:
    path = queue.pop(0)
    path = urllib.parse.urlsplit(path).path or '/'
    if path in seen:
        continue
    seen.add(path)
    try:
        data, ctype = fetch(BASE + path)
    except Exception as e:
        print('skip', path, e)
        continue
    if ctype != 'text/html':
        continue
    pages[path] = data.decode('utf-8')
    for m in re.finditer(r'href=["\'](?:http://localhost:8080)?(/[^"\'#]*)', pages[path]):
        link = html.unescape(m.group(1))
        lp = urllib.parse.urlsplit(link).path
        if SKIP.search(lp) or '.' in lp.rsplit('/', 1)[-1] or lp.startswith('/wp-'):
            continue
        if lp not in seen:
            queue.append(lp)


def rewrite(doc):
    # Drop REST/feed/oEmbed/edit links WordPress prints in <head>.
    doc = re.sub(r'<link[^>]+rel=["\'](?:alternate|EditURI|https://api\.w\.org/|shortlink|pingback|wlwmanifest)["\'][^>]*>\s*', '', doc)
    doc = re.sub(r'<link[^>]+type=["\']application/(?:json|rss\+xml)[^>]*>\s*', '', doc)

    def repl(m):
        attr, quote, url = m.group(1), m.group(2), html.unescape(m.group(3))
        if url.startswith(BASE):
            url = url[len(BASE):] or '/'
        if not url.startswith('/') or url.startswith('//'):
            return m.group(0)
        split = urllib.parse.urlsplit(url)
        p = split.path
        frag = ('#' + split.fragment) if split.fragment else ''
        last = p.rsplit('/', 1)[-1]
        if p.startswith('/wp-content/') or p.startswith('/wp-includes/'):
            try:
                return f'{attr}={quote}{get_asset(p)}{quote}'
            except Exception:
                return m.group(0)
        if p.startswith('/wp-admin') or p.startswith('/wp-json') or p.startswith('/feed') or p.startswith('/wp-login'):
            return f'{attr}={quote}#{quote}'
        if '.' in last:
            return m.group(0)
        if not p.endswith('/'):
            p += '/'
        if p in pages:
            target = page_name(p)
            q = ('?' + split.query) if split.query and p == '/salary-tax-calculator/' else ''
            return f'{attr}={quote}{target}{q}{frag}{quote}'
        return f'{attr}={quote}index.html{frag}{quote}'

    doc = re.sub(r'(href|src|action|data-link)=(["\'])((?:http://localhost:8080)?/[^"\']*)\2', repl, doc)
    # srcset / CSS url() rarely used; leave external URLs untouched.
    doc = doc.replace('<head>', '<head>\n<meta name="robots" content="noindex, nofollow">', 1)
    doc = re.sub(r"<link rel='dns-prefetch' href='//localhost' />\s*", '', doc)
    # Canonical, Open Graph and schema URLs point at the real domain.
    doc = doc.replace('http://localhost:8080', 'https://alphasolutions.com.np').replace('http:\\/\\/localhost:8080', 'https:\\/\\/alphasolutions.com.np')
    return doc


for path, doc in pages.items():
    with open(os.path.join(OUT, page_name(path)), 'w', encoding='utf-8') as f:
        f.write(rewrite(doc))

# Assets referenced from CSS (fonts/images) are not used by this theme; copy theme assets anyway.
with open(os.path.join(OUT, 'robots.txt'), 'w') as f:
    f.write('User-agent: *\nDisallow: /\n')
print(len(pages), 'pages,', len(assets), 'assets')
for p in sorted(pages):
    print(' ', page_name(p))
