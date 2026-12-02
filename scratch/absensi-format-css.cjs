const fs = require('node:fs');
const postcss = require('postcss');
const path = 'absensi-qr/Index.html';
const html = fs.readFileSync(path, 'utf8');
const css = html.match(/<style>([\s\S]*?)<\/style>/)[1];
const root = postcss.parse(css);
const fragments = [];
function format(container, depth) {
  const indent = '  '.repeat(depth);
  for (const item of container.nodes) {
    if (item.type === 'decl') fragments.push(`${indent}${item.prop}: ${item.value};`);
    else if (item.nodes) {
      const label = item.type === 'rule' ? item.selector : `@${item.name}${item.params ? ` ${item.params}` : ''}`;
      if (item.nodes.length === 1 && item.nodes[0].type === 'decl') {
        const [declaration] = item.nodes;
        fragments.push(`${indent}${label} { ${declaration.prop}: ${declaration.value}; }`);
      } else {
        fragments.push(`${indent}${label} {`);
        format(item, depth + 1);
        fragments.push(`${indent}}`);
      }
    }
  }
}
format(root, 2);
fs.writeFileSync(path, html.replace(css, `\n${fragments.join('\n')}\n  `));
