import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const packageJson = JSON.parse(await readFile(join(root, 'node_modules/lucide-static/package.json'), 'utf8'));
const iconsDir = join(root, 'node_modules/lucide-static/icons');
const buildDir = join(root, 'build');

function normalizeSvg(svg) {
  return svg
    .replace(/<!--[\s\S]*?-->/g, '')
    .replace(/\r?\n/g, '')
    .replace(/\s{2,}/g, ' ')
    .replace(/\s(width|height)="[^"]*"/g, '')
    .replace(/\sclass="[^"]*"/g, '')
    .replace(/<svg /, '<svg ')
    .trim();
}

function phpString(value) {
  return `'${value.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
}

function cssDataUrl(svg) {
  const maskSvg = svg
    .replace(/stroke="currentColor"/g, 'stroke="black"')
    .replace(/"/g, "'");

  return `url("data:image/svg+xml,${encodeURIComponent(maskSvg)}")`;
}

const files = (await readdir(iconsDir))
  .filter((file) => file.endsWith('.svg'))
  .sort((a, b) => a.localeCompare(b));

const icons = {};

for (const file of files) {
  const name = file.replace(/\.svg$/, '');
  const raw = await readFile(join(iconsDir, file), 'utf8');
  const svg = normalizeSvg(raw);

  if (!svg.includes('stroke="currentColor"')) {
    throw new Error(`${file} does not use currentColor`);
  }

  icons[name] = {
    name,
    label: name,
    svg,
  };
}

await mkdir(buildDir, { recursive: true });

const jsonIcons = [];
for (const name of Object.keys(icons)) {
  jsonIcons.push(name);
}

await writeFile(
  join(buildDir, 'lucide-icons.json'),
  `${JSON.stringify({ icons: jsonIcons }, null, 2)}\n`,
  'utf8',
);

const phpLines = [
  '<?php',
  '/**',
  ' * Generated Lucide icon manifest.',
  ' *',
  ' * @package SvgIconsForElementor',
  ' */',
  '',
  'return array(',
  `\t'version' => ${phpString(packageJson.version)},`,
  "\t'icons'   => array(",
];

for (const name of Object.keys(icons)) {
  phpLines.push(`\t\t${phpString(name)} => array(`);
  phpLines.push(`\t\t\t'name' => ${phpString(name)},`);
  phpLines.push(`\t\t\t'svg'  => ${phpString(icons[name].svg)},`);
  phpLines.push('\t\t),');
}

phpLines.push('\t),');
phpLines.push(');');
phpLines.push('');

await writeFile(join(buildDir, 'lucide-icons.php'), phpLines.join('\n'), 'utf8');

const cssLines = [
  '/* Generated Lucide editor icon previews. */',
  '.elementor-icons-manager i[class*=" lucide-"],',
  '.elementor-icons-manager i[class^="lucide-"],',
  '.elementor-panel i[class*=" lucide-"],',
  '.elementor-panel i[class^="lucide-"],',
  '.elementor-icons-manager__tab__item i.lucide,',
  '.elementor-icons-manager__tab__item i[class*=" lucide-"],',
  '.elementor-icons-manager__tab__item i[class^="lucide-"] {',
  '  display: inline-block;',
  '  width: 1em;',
  '  height: 1em;',
  '}',
  '.elementor-icons-manager i[class*=" lucide-"]::before,',
  '.elementor-icons-manager i[class^="lucide-"]::before,',
  '.elementor-panel i[class*=" lucide-"]::before,',
  '.elementor-panel i[class^="lucide-"]::before,',
  '.elementor-icons-manager__tab__item i.lucide::before,',
  '.elementor-icons-manager__tab__item i[class*=" lucide-"]::before,',
  '.elementor-icons-manager__tab__item i[class^="lucide-"]::before {',
  '  content: "";',
  '}',
];

for (const name of Object.keys(icons)) {
  const iconUrl = cssDataUrl(icons[name].svg);
  cssLines.push(`i.lucide-${name} { display: inline-block; width: 1em; height: 1em; background-color: currentColor; -webkit-mask: ${iconUrl} no-repeat center / contain; mask: ${iconUrl} no-repeat center / contain; }`);
  cssLines.push(`i.lucide-${name}::before { content: ""; }`);
}

await writeFile(join(buildDir, 'lucide-icons.css'), `${cssLines.join('\n')}\n`, 'utf8');

console.log(`Generated ${files.length} Lucide icons from lucide-static ${packageJson.version}.`);
