/**
 * Canonicalise block markup using WordPress's own parser/serializer.
 * Usage: node dev/canon.js <wp-url> <user> <pass> <srcDir> <outDir>
 * Reads every .html under srcDir (patterns/, templates/, parts/), rebuilds each
 * block from its attributes and writes canonical markup to outDir.
 */
const { chromium } = require('playwright');
const fs = require('fs');
const path = require('path');
const [url, user, pass, src, out] = process.argv.slice(2);

(async () => {
  const b = await chromium.launch();
  const p = await b.newPage();
  await p.route(u => !u.href.startsWith(url), r => r.abort());
  p.on('dialog', d => d.accept());
  await p.goto(url + '/wp-login.php');
  await p.fill('#user_login', user); await p.fill('#user_pass', pass); await p.click('#wp-submit');
  await p.waitForLoadState('load');
  await p.goto(url + '/wp-admin/post-new.php?post_type=page', { waitUntil: 'load' });
  await p.waitForFunction(() => window.wp && wp.blocks && wp.blocks.getBlockType('core/paragraph') && wp.blocks.getBlockType('cornerstone/upcoming-events'), null, { timeout: 60000 });
  let problems = 0;
  for (const dir of ['patterns', 'templates', 'parts', 'starter']) {
    const sd = path.join(src, dir); if (!fs.existsSync(sd)) continue;
    fs.mkdirSync(path.join(out, dir), { recursive: true });
    for (const f of fs.readdirSync(sd).filter(f => f.endsWith('.html'))) {
      let text = fs.readFileSync(path.join(sd, f), 'utf8');
      let meta = '';
      const m = text.match(/^<!--meta (.*?) -->\n/);
      if (m) { meta = m[0]; text = text.slice(m[0].length); }
      const res = await p.evaluate((html) => {
        // Parse the raw block grammar (no validation, no deprecation migrations),
        // derive attributes from comment JSON + sourced HTML, rebuild, serialise.
        const issues = [];
        const raw = wp.blockSerializationDefaultParser.parse(html);
        const build = (node, trail) => {
          const type = wp.blocks.getBlockType(node.blockName);
          if (!type) { issues.push('unknown block ' + node.blockName + ' at ' + trail); return null; }
          const attrs = wp.blocks.getBlockAttributes(type, node.innerHTML || '', node.attrs || {});
          // Keep every comment attribute verbatim (supports like style/layout/className).
          Object.assign(attrs, node.attrs || {});
          const inner = (node.innerBlocks || []).filter(n => n.blockName).map(n => build(n, trail + ' > ' + node.blockName)).filter(Boolean);
          return wp.blocks.createBlock(node.blockName, attrs, inner);
        };
        raw.forEach(n => { if (!n.blockName && (n.innerHTML || '').trim()) issues.push('stray HTML: ' + n.innerHTML.trim().slice(0, 60)); });
        const blocks = raw.filter(n => n.blockName).map(n => build(n, 'root')).filter(Boolean);
        const out = wp.blocks.serialize(blocks);
        // Validate the result with the full parser.
        const bad = [];
        const walk = bl => bl.forEach(x => { if (x.name && x.isValid === false) bad.push(x.name); walk(x.innerBlocks || []); });
        walk(wp.blocks.parse(out));
        // Make sure no comment attributes were lost.
        const lost = [];
        const cmp = (a, b) => a.forEach((n, i) => {
          if (!n.blockName) return;
          const m = b.filter(x => x.blockName)[i];
          if (!m) { lost.push('missing ' + n.blockName); return; }
          Object.keys(n.attrs || {}).forEach(k => { if (JSON.stringify(n.attrs[k]) !== JSON.stringify((m.attrs || {})[k]) && !(k in (m.attrs||{}))) lost.push(n.blockName + '.' + k); });
          cmp(n.innerBlocks || [], m.innerBlocks || []);
        });
        cmp(raw.filter(n => n.blockName), wp.blockSerializationDefaultParser.parse(out).filter(n => n.blockName));
        return { out, issues: issues.concat(lost.map(l => 'lost ' + l)), bad };
      }, text);
      if (res.issues.length || res.bad.length) { problems++; console.log(dir + '/' + f, JSON.stringify(res.issues), 'post-rebuild invalid:', JSON.stringify(res.bad)); }
      fs.writeFileSync(path.join(out, dir, f), meta + res.out + '\n');
    }
  }
  console.log(problems ? problems + ' file(s) with notes' : 'all blocks valid');
  await b.close();
})();
