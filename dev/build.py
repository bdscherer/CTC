"""Build theme patterns/templates/parts from dev/ sources.

Sources are canonical block markup (run dev/canon.js first). Tokens:
  {{Some text}}      -> translatable generic placeholder text
  {{IMG:file.svg}}   -> bundled theme image URL
"""
import json, os, re, sys

ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'build')
THEME = os.path.join(ROOT, '..', '..', 'wp-content', 'themes', 'cornerstone')

def php_str(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"

def convert(markup):
    # Tokens inside block-comment JSON need attribute escaping.
    def in_comment(m):
        c = m.group(0)
        c = re.sub(r'\{\{IMG:([^}]+)\}\}', lambda t: "<?php echo esc_url( get_theme_file_uri( 'assets/images/" + t.group(1) + "' ) ); ?>", c)
        c = re.sub(r'\{\{(.+?)\}\}', lambda t: "<?php echo esc_attr__( " + php_str(t.group(1)) + ", 'cornerstone' ); ?>", c)
        return c
    markup = re.sub(r'<!-- wp:.*?-->', in_comment, markup, flags=re.S)
    markup = re.sub(r'\{\{IMG:([^}]+)\}\}', lambda t: "<?php echo esc_url( get_theme_file_uri( 'assets/images/" + t.group(1) + "' ) ); ?>", markup)
    markup = re.sub(r'\{\{(.+?)\}\}', lambda t: "<?php echo esc_html__( " + php_str(t.group(1)) + ", 'cornerstone' ); ?>", markup)
    return markup

def build_patterns():
    out = os.path.join(THEME, 'patterns'); os.makedirs(out, exist_ok=True)
    for f in os.listdir(out):
        if f.endswith('.php'): os.remove(os.path.join(out, f))
    for f in sorted(os.listdir(os.path.join(ROOT, 'patterns'))):
        text = open(os.path.join(ROOT, 'patterns', f)).read()
        m = re.match(r'<!--meta (.*?) -->\n', text)
        meta = json.loads(m.group(1)); body = text[m.end():]
        head = ['<?php', '/**', ' * Title: ' + meta['title'], ' * Slug: cornerstone/' + meta['slug']]
        if meta.get('categories'): head.append(' * Categories: ' + ', '.join(meta['categories']))
        if meta.get('description'): head.append(' * Description: ' + meta['description'])
        if meta.get('keywords'): head.append(' * Keywords: ' + ', '.join(meta['keywords']))
        if meta.get('inserter') is False: head.append(' * Inserter: no')
        head += [' *', ' * Generated from dev/src/patterns/' + f + ' — edit the source and run dev/build.sh.', ' *', ' * @package Cornerstone', ' */', '', "defined( 'ABSPATH' ) || exit;", '?>']
        open(os.path.join(out, meta['slug'] + '.php'), 'w').write('\n'.join(head) + '\n' + convert(body).rstrip() + '\n')

def build_plain(kind):
    out = os.path.join(THEME, kind); os.makedirs(out, exist_ok=True)
    for f in os.listdir(os.path.join(ROOT, kind)):
        src = open(os.path.join(ROOT, kind, f)).read()
        if '{{' in src: sys.exit(kind + '/' + f + ': tokens are not allowed in templates/parts (use a pattern)')
        open(os.path.join(out, f), 'w').write(src)

def build_starter():
    out = os.path.join(ROOT, '..', '..', 'wp-content', 'plugins', 'ctc-starter-content', 'content')
    for f in os.listdir(os.path.join(ROOT, 'starter')):
        src = open(os.path.join(ROOT, 'starter', f)).read()
        if '{{' in src: sys.exit('starter/' + f + ': unresolved token')
        open(os.path.join(out, f), 'w').write(src)

build_patterns(); build_plain('templates'); build_plain('parts')
if os.path.isdir(os.path.join(ROOT, 'starter')): build_starter()
print('built', len(os.listdir(os.path.join(THEME, 'patterns'))), 'patterns,', len(os.listdir(os.path.join(THEME, 'templates'))), 'templates,', len(os.listdir(os.path.join(THEME, 'parts'))), 'parts')
