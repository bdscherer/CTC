"""Assemble starter-content sources (dev/starter/*.html) from the canonical
patterns, filled with the site's existing wording. Run dev/canon.js on
dev/starter afterwards, then dev/build_starter.py.

Placeholders resolved at import time:
  https://starter.invalid/media/<file>   uploaded media URL
  9000NN                                  uploaded media ID (see MEDIA_IDS)
  https://starter.invalid/page/<slug>/   page permalink
  9001NN                                  navigation menu ID (see NAV_IDS)
"""
import json, os, re
os.makedirs(os.path.join(os.path.dirname(os.path.abspath(__file__)), 'src', 'starter'), exist_ok=True)

ROOT = os.path.dirname(os.path.abspath(__file__))
def pat(slug):
    t = open(os.path.join(ROOT, 'build', 'patterns', slug + '.html')).read()
    return re.sub(r'^<!--meta .*? -->\n', '', t)

def fill(markup, values):
    """Replace {{tokens}} in order of appearance with values (list)."""
    it = iter(values)
    def rep(m):
        if m.group(1).startswith('IMG:'):
            return m.group(0)
        return next(it)
    out = re.sub(r'\{\{(.+?)\}\}', rep, markup)
    rest = list(it)
    assert not rest, rest
    return out

MEDIA = 'https://starter.invalid/media/'
PAGE = 'https://starter.invalid/page/'
def link_buttons(markup, urls):
    it = iter(urls)
    return re.sub(r'<a class="wp-block-button__link wp-element-button">', lambda m: '<a class="wp-block-button__link wp-element-button" href="' + next(it) + '">', markup)

# ---------- Home
hero = pat('hero')
hero = hero.replace('"url":"{{IMG:placeholder.svg}}"', '"url":"' + MEDIA + 'header.jpg","id":900001,"focalPoint":{"x":0.62,"y":0.42}')
hero = hero.replace('src="{{IMG:placeholder.svg}}"', 'src="' + MEDIA + 'header.jpg"')
hero = fill(hero, ['A Community of', 'Disciples', 'A covenanted body of brothers and sisters — a people of praise and worship, living a common way of life, welcoming anyone who wants to walk it with us.', 'New here? Start here', 'What’s on'])
hero = hero.replace('</mark></em></h1>', '</mark></em> on Mission</h1>')
hero = link_buttons(hero, [PAGE + 'new-here/', PAGE + 'calendar/'])

scripture = fill(pat('scripture'), [
    'Ephesians<br>2:19–22',
    'So then you are no longer strangers and sojourners, but you are fellow citizens with the saints and members of the household of God, built upon the foundation of the apostles and prophets,',
    'Christ Jesus himself being the cornerstone',
    ', in whom the whole structure is joined together and grows into a holy temple in the Lord.',
])

pillars = pat('pillars')
icons = iter([('icon-community.png', 900003), ('icon-disciples.png', 900004), ('icon-mission.png', 900005)])
def icon(m):
    f, i = next(icons)
    return '<!-- wp:image {"id":' + str(i) + ',"sizeSlug":"full","linkDestination":"none","className":"is-style-icon"} -->\n<figure class="wp-block-image size-full is-style-icon"><img src="' + MEDIA + f + '" alt="" class="wp-image-' + str(i) + '"/></figure>'
pillars = re.sub(r'<!-- wp:image \{"sizeSlug":"full","linkDestination":"none","className":"is-style-icon"\} -->\n<figure class="wp-block-image size-full is-style-icon"><img src="\{\{IMG:icon.svg\}\}" alt=""/></figure>', icon, pillars)
pillars = fill(pillars, [
    'Community', 'We are called to be a covenanted body of brothers and sisters, a people of praise and worship, living a common way of life, with a common mission.',
    'Disciples', 'We are called to do the will of God the Father, by following Jesus Christ the Lord, in the Holy Spirit with all of our lives, for the rest of our lives.',
    'Mission', 'We are called to live, work, and strive, by the power of the Holy Spirit, so that others might have true life in Christ, now and forever.',
])
open(os.path.join(ROOT, 'src', 'starter', 'home.html'), 'w').write(hero + '\n' + scripture + '\n' + pillars)

# ---------- New here
head = fill(pat('page-header'), ['New here', 'Come as you are. Sit', 'wherever', 'you like.', 'We gather Sunday mornings for worship, teaching and prayer. There’s nothing to bring and nothing you need to know first — someone at the door will be glad to sit with you.'])
head = head.replace('</em> you like.</h1>', '</em> you like.</h1>')
facts = fill(pat('three-facts'), [
    'When', 'Sundays at 10:00 am. Most people stay for coffee afterward.',
    'What to expect', 'Singing, Scripture, a teaching, and prayer together. About ninety minutes.',
    'Children', 'Kids are welcome in the room with us — no need to slip out.',
])
btn = link_buttons(fill(pat('button-row'), ['Tell us you’re coming']), [PAGE + 'contact/'])
open(os.path.join(ROOT, 'src', 'starter', 'new-here.html'), 'w').write(head + '\n' + facts + '\n' + btn)

# ---------- Pages that are not published on the current site yet:
# keep the pattern's generic placeholder text, set only the label/title.
def placeholder_page(slug, label, title):
    m = pat(slug)
    m = m.replace('{{Section label}}', label, 1)
    for t in ['{{Calendar title}}', '{{Get in touch}}', '{{Members}}']:
        m = m.replace(t, title, 1)
    m = re.sub(r'\{\{IMG:[^}]+\}\}', 'https://starter.invalid/theme/placeholder.svg', m)
    m = re.sub(r'\{\{(.+?)\}\}', r'\1', m)
    return m
open(os.path.join(ROOT, 'src', 'starter', 'calendar.html'), 'w').write(placeholder_page('calendar', 'Calendar', 'What’s on'))
giving = placeholder_page('giving', 'Donations', '')
open(os.path.join(ROOT, 'src', 'starter', 'giving.html'), 'w').write(giving)
open(os.path.join(ROOT, 'src', 'starter', 'contact.html'), 'w').write(placeholder_page('contact', 'Contact', 'Get in touch'))
open(os.path.join(ROOT, 'src', 'starter', 'members.html'), 'w').write(placeholder_page('members', 'Members', 'Members'))

# ---------- Header & footer (site-specific versions saved as customised template parts)
header = open(os.path.join(ROOT, 'build', 'parts', 'header.html')).read()
header = header.replace('<!-- wp:navigation {', '<!-- wp:navigation {"ref":900101,', 1)
open(os.path.join(ROOT, 'src', 'starter', 'part-header.html'), 'w').write(header)

footer = open(os.path.join(ROOT, 'build', 'parts', 'footer.html')).read()
footer = re.sub(r'<!-- wp:site-tagline [^\n]*?/-->',
    '<!-- wp:heading {"className":"ctc-measure-short","style":{"typography":{"fontSize":"clamp(28px, 3.4vw, 46px)","letterSpacing":"-0.025em","lineHeight":"1.12"}},"textColor":"base"} -->\n'
    '<h2 class="wp-block-heading has-base-color has-text-color" style="font-size:clamp(28px, 3.4vw, 46px);letter-spacing:-0.025em;line-height:1.12">A Community of <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-peach-dark-color">Disciples</mark> on Mission</h2>\n'
    '<!-- /wp:heading -->', footer, count=1)
footer = footer.replace('<!-- wp:navigation {', '<!-- wp:navigation {"ref":900102,', 1)
footer = re.sub(r'(<!-- wp:site-title \{"level":0,[^\n]*?/-->)',
    r'\1\n<!-- wp:paragraph {"style":{"typography":{"fontSize":"12px","letterSpacing":"0.06em"}}} -->\n<p style="font-size:12px;letter-spacing:0.06em">Ephesians 2:19–22</p>\n<!-- /wp:paragraph -->', footer, count=1)
open(os.path.join(ROOT, 'src', 'starter', 'part-footer.html'), 'w').write(footer)
print(sorted(os.listdir(os.path.join(ROOT, 'src', 'starter'))))
