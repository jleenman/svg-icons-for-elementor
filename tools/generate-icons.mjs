import { mkdir, readdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const require = createRequire(import.meta.url);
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
    .replace(/fill="currentColor"/g, 'fill="black"')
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

const heroiconsPackage = JSON.parse(await readFile(join(root, 'node_modules/@heroicons/react/package.json'), 'utf8'));
const heroiconsAttributeNames = {
  clipRule: 'clip-rule',
  fillRule: 'fill-rule',
  strokeLinecap: 'stroke-linecap',
  strokeLinejoin: 'stroke-linejoin',
  strokeWidth: 'stroke-width',
};
const heroiconsSafeTags = new Set(['svg', 'path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'ellipse']);

function escapeAttribute(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/"/g, '&quot;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');
}

function heroiconName(file) {
  return file
    .replace(/Icon\.js$/, '')
    .replace(/([a-z0-9])([A-Z])/g, '$1-$2')
    .toLowerCase();
}

function renderHeroiconElement(element) {
  if (element === null || element === undefined || element === false) {
    return '';
  }

  if (typeof element !== 'object' || !heroiconsSafeTags.has(element.type)) {
    throw new Error('Heroicons component contains an unsupported SVG element.');
  }

  const { children, ...props } = element.props;
  const attributes = Object.entries(props)
    .filter(([name, value]) => !['aria-hidden', 'aria-labelledby', 'data-slot', 'ref'].includes(name) && value !== null && value !== undefined && value !== false)
    .map(([name, value]) => `${heroiconsAttributeNames[name] ?? name}="${escapeAttribute(value)}"`)
    .join(' ');
  const inner = (Array.isArray(children) ? children : [children]).map(renderHeroiconElement).join('');

  return `<${element.type}${attributes ? ` ${attributes}` : ''}>${inner}</${element.type}>`;
}

async function generateHeroiconsVariant(variant) {
  const iconDirectory = join(root, 'node_modules/@heroicons/react/24', variant);
  const iconFiles = (await readdir(iconDirectory))
    .filter((file) => file.endsWith('Icon.js'))
    .sort((a, b) => a.localeCompare(b));
  const icons = {};

  for (const file of iconFiles) {
    const icon = require(join(iconDirectory, file));
    const element = icon.render({}, null);
    const svg = renderHeroiconElement(element);
    const name = heroiconName(file);

    if (!svg.includes('viewBox="0 0 24 24"')) {
      throw new Error(`${file} does not use the 24px Heroicons viewBox.`);
    }

    const requiredColor = variant === 'solid' ? 'fill="currentColor"' : 'stroke="currentColor"';
    if (!svg.includes(requiredColor)) {
      throw new Error(`${file} does not use ${requiredColor}.`);
    }

    icons[name] = { name, svg };
  }

  const providerKey = `heroicons-${variant}`;
  const iconNames = Object.keys(icons);
  await writeFile(join(buildDir, `${providerKey}-icons.json`), `${JSON.stringify({ icons: iconNames }, null, 2)}\n`, 'utf8');

  const manifestLines = [
    '<?php',
    '/**',
    ` * Generated Heroicons ${variant} icon manifest.`,
    ' *',
    ' * @package SvgIconsForElementor',
    ' */',
    '',
    'return array(',
    `\t'version' => ${phpString(heroiconsPackage.version)},`,
    "\t'icons'   => array(",
  ];

  for (const name of iconNames) {
    manifestLines.push(`\t\t${phpString(name)} => array(`);
    manifestLines.push(`\t\t\t'name' => ${phpString(name)},`);
    manifestLines.push(`\t\t\t'svg'  => ${phpString(icons[name].svg)},`);
    manifestLines.push('\t\t),');
  }

  manifestLines.push('\t),');
  manifestLines.push(');');
  manifestLines.push('');
  await writeFile(join(buildDir, `${providerKey}-icons.php`), manifestLines.join('\n'), 'utf8');

  const previewLines = [
    `/* Generated Heroicons ${variant} editor icon previews. */`,
    `.elementor-icons-manager i[class*=" ${providerKey}-"],`,
    `.elementor-icons-manager i[class^="${providerKey}-"],`,
    `.elementor-panel i[class*=" ${providerKey}-"],`,
    `.elementor-panel i[class^="${providerKey}-"] {`,
    '  display: inline-block;',
    '  width: 1em;',
    '  height: 1em;',
    '}',
    `.elementor-icons-manager i[class*=" ${providerKey}-"]::before,`,
    `.elementor-icons-manager i[class^="${providerKey}-"]::before,`,
    `.elementor-panel i[class*=" ${providerKey}-"]::before,`,
    `.elementor-panel i[class^="${providerKey}-"]::before {`,
    '  content: "";',
    '}',
  ];

  for (const name of iconNames) {
    const iconUrl = cssDataUrl(icons[name].svg);
    previewLines.push(`i.${providerKey}-${name} { display: inline-block; width: 1em; height: 1em; background-color: currentColor; -webkit-mask: ${iconUrl} no-repeat center / contain; mask: ${iconUrl} no-repeat center / contain; }`);
    previewLines.push(`i.${providerKey}-${name}::before { content: ""; }`);
  }

  await writeFile(join(buildDir, `${providerKey}-icons.css`), `${previewLines.join('\n')}\n`, 'utf8');
  return iconNames.length;
}

const heroiconsOutlineCount = await generateHeroiconsVariant('outline');
const heroiconsSolidCount = await generateHeroiconsVariant('solid');

const tablerPackage = JSON.parse(await readFile(join(root, 'node_modules/@tabler/icons/package.json'), 'utf8'));
const tablerIconsDirectory = join(root, 'node_modules/@tabler/icons/icons/outline');
const tablerFiles = (await readdir(tablerIconsDirectory))
  .filter((file) => file.endsWith('.svg'))
  .sort((a, b) => a.localeCompare(b));
const tablerIcons = {};

for (const file of tablerFiles) {
  const name = file.replace(/\.svg$/, '');
  const svg = normalizeSvg(await readFile(join(tablerIconsDirectory, file), 'utf8'));

  if (!svg.includes('viewBox="0 0 24 24"')) {
    throw new Error(`${file} does not use the 24px Tabler viewBox.`);
  }

  if (!svg.includes('stroke="currentColor"')) {
    throw new Error(`${file} does not use currentColor.`);
  }

  tablerIcons[name] = { name, svg };
}

const tablerIconNames = Object.keys(tablerIcons);
await writeFile(join(buildDir, 'tabler-icons.json'), `${JSON.stringify({ icons: tablerIconNames }, null, 2)}\n`, 'utf8');

const tablerManifestLines = [
  '<?php',
  '/**',
  ' * Generated Tabler icon manifest.',
  ' *',
  ' * @package SvgIconsForElementor',
  ' */',
  '',
  'return array(',
  `\t'version' => ${phpString(tablerPackage.version)},`,
  "\t'icons'   => array(",
];

for (const name of tablerIconNames) {
  tablerManifestLines.push(`\t\t${phpString(name)} => array(`);
  tablerManifestLines.push(`\t\t\t'name' => ${phpString(name)},`);
  tablerManifestLines.push(`\t\t\t'svg'  => ${phpString(tablerIcons[name].svg)},`);
  tablerManifestLines.push('\t\t),');
}

tablerManifestLines.push('\t),');
tablerManifestLines.push(');');
tablerManifestLines.push('');
await writeFile(join(buildDir, 'tabler-icons.php'), tablerManifestLines.join('\n'), 'utf8');

const tablerPreviewLines = [
  '/* Generated Tabler editor icon previews. */',
  '.elementor-icons-manager i[class*=" tabler-"],',
  '.elementor-icons-manager i[class^="tabler-"],',
  '.elementor-panel i[class*=" tabler-"],',
  '.elementor-panel i[class^="tabler-"] {',
  '  display: inline-block;',
  '  width: 1em;',
  '  height: 1em;',
  '}',
  '.elementor-icons-manager i[class*=" tabler-"]::before,',
  '.elementor-icons-manager i[class^="tabler-"]::before,',
  '.elementor-panel i[class*=" tabler-"]::before,',
  '.elementor-panel i[class^="tabler-"]::before {',
  '  content: "";',
  '}',
];

for (const name of tablerIconNames) {
  const iconUrl = cssDataUrl(tablerIcons[name].svg);
  tablerPreviewLines.push(`i.tabler-${name} { display: inline-block; width: 1em; height: 1em; background-color: currentColor; -webkit-mask: ${iconUrl} no-repeat center / contain; mask: ${iconUrl} no-repeat center / contain; }`);
  tablerPreviewLines.push(`i.tabler-${name}::before { content: ""; }`);
}

await writeFile(join(buildDir, 'tabler-icons.css'), `${tablerPreviewLines.join('\n')}\n`, 'utf8');

const phosphorPackage = JSON.parse(await readFile(join(root, 'node_modules/@phosphor-icons/core/package.json'), 'utf8'));
const phosphorIconsDirectory = join(root, 'node_modules/@phosphor-icons/core/assets/regular');
const phosphorFiles = (await readdir(phosphorIconsDirectory))
  .filter((file) => file.endsWith('.svg'))
  .sort((a, b) => a.localeCompare(b));
const phosphorIcons = {};

for (const file of phosphorFiles) {
  const name = file.replace(/\.svg$/, '');
  const svg = normalizeSvg(await readFile(join(phosphorIconsDirectory, file), 'utf8'));

  if (!svg.includes('viewBox="0 0 256 256"')) {
    throw new Error(`${file} does not use the 256px Phosphor viewBox.`);
  }

  if (!svg.includes('fill="currentColor"')) {
    throw new Error(`${file} does not use currentColor.`);
  }

  phosphorIcons[name] = { name, svg };
}

const phosphorIconNames = Object.keys(phosphorIcons);
await writeFile(join(buildDir, 'phosphor-icons.json'), `${JSON.stringify({ icons: phosphorIconNames }, null, 2)}\n`, 'utf8');

const phosphorManifestLines = [
  '<?php',
  '/**',
  ' * Generated Phosphor icon manifest.',
  ' *',
  ' * @package SvgIconsForElementor',
  ' */',
  '',
  'return array(',
  `\t'version' => ${phpString(phosphorPackage.version)},`,
  "\t'icons'   => array(",
];

for (const name of phosphorIconNames) {
  phosphorManifestLines.push(`\t\t${phpString(name)} => array(`);
  phosphorManifestLines.push(`\t\t\t'name' => ${phpString(name)},`);
  phosphorManifestLines.push(`\t\t\t'svg'  => ${phpString(phosphorIcons[name].svg)},`);
  phosphorManifestLines.push('\t\t),');
}

phosphorManifestLines.push('\t),');
phosphorManifestLines.push(');');
phosphorManifestLines.push('');
await writeFile(join(buildDir, 'phosphor-icons.php'), phosphorManifestLines.join('\n'), 'utf8');

const phosphorPreviewLines = [
  '/* Generated Phosphor editor icon previews. */',
  '.elementor-icons-manager i[class*=" phosphor-"],',
  '.elementor-icons-manager i[class^="phosphor-"],',
  '.elementor-panel i[class*=" phosphor-"],',
  '.elementor-panel i[class^="phosphor-"] {',
  '  display: inline-block;',
  '  width: 1em;',
  '  height: 1em;',
  '}',
  '.elementor-icons-manager i[class*=" phosphor-"]::before,',
  '.elementor-icons-manager i[class^="phosphor-"]::before,',
  '.elementor-panel i[class*=" phosphor-"]::before,',
  '.elementor-panel i[class^="phosphor-"]::before {',
  '  content: "";',
  '}',
];

for (const name of phosphorIconNames) {
  const iconUrl = cssDataUrl(phosphorIcons[name].svg);
  phosphorPreviewLines.push(`i.phosphor-${name} { display: inline-block; width: 1em; height: 1em; background-color: currentColor; -webkit-mask: ${iconUrl} no-repeat center / contain; mask: ${iconUrl} no-repeat center / contain; }`);
  phosphorPreviewLines.push(`i.phosphor-${name}::before { content: ""; }`);
}

await writeFile(join(buildDir, 'phosphor-icons.css'), `${phosphorPreviewLines.join('\n')}\n`, 'utf8');

const carbonPackage = JSON.parse(await readFile(join(root, 'node_modules/@carbon/icons/package.json'), 'utf8'));
const carbonMetadata = JSON.parse(await readFile(join(root, 'node_modules/@carbon/icons/metadata.json'), 'utf8'));
const carbonSafeTags = new Set(['svg', 'path', 'circle', 'rect']);
const carbonSafeAttributes = new Set(['xmlns', 'viewBox', 'fill', 'fill-rule', 'd', 'cx', 'cy', 'r', 'rx', 'width', 'height', 'x', 'y', 'opacity', 'transform', 'data-icon-path']);

function carbonName(name) {
  return name.toLowerCase();
}

function renderCarbonElement(element) {
  if (!element || !carbonSafeTags.has(element.tagName)) {
    throw new Error('Carbon icon contains an unsupported SVG element.');
  }

  const attributes = Object.entries(element.attributes || {})
    .filter(([name]) => carbonSafeAttributes.has(name))
    .map(([name, value]) => `${name}="${escapeAttribute(value)}"`)
    .join(' ');
  const children = (element.children || []).map(renderCarbonElement).join('');

  return `<${element.tagName}${attributes ? ` ${attributes}` : ''}>${children}</${element.tagName}>`;
}

const carbonIcons = {};
const skippedCarbonIcons = [];

for (const icon of carbonMetadata.icons) {
  const size32 = icon.moduleInfo?.sizes?.find((size) => size.size === 32);

  if (!size32) {
    skippedCarbonIcons.push(icon.name);
    continue;
  }

  try {
    const svg = normalizeSvg(renderCarbonElement(size32.ast));
    const name = carbonName(icon.name);

    if (!/^[a-z0-9]+(?:--?[a-z0-9]+)*$/.test(name)) {
      throw new Error('Carbon icon name is not compatible with Elementor classes.');
    }

    if (!svg.includes('viewBox="0 0 32 32"')) {
      throw new Error('Carbon icon does not use the 32px viewBox.');
    }

    carbonIcons[name] = { name, svg };
  } catch {
    skippedCarbonIcons.push(icon.name);
  }
}

const carbonIconNames = Object.keys(carbonIcons).sort((a, b) => a.localeCompare(b));
await writeFile(join(buildDir, 'carbon-icons.json'), `${JSON.stringify({ icons: carbonIconNames }, null, 2)}\n`, 'utf8');

const carbonManifestLines = [
  '<?php',
  '/**',
  ' * Generated Carbon icon manifest.',
  ' *',
  ' * @package SvgIconsForElementor',
  ' */',
  '',
  'return array(',
  `\t'version' => ${phpString(carbonPackage.version)},`,
  "\t'icons'   => array(",
];

for (const name of carbonIconNames) {
  carbonManifestLines.push(`\t\t${phpString(name)} => array(`);
  carbonManifestLines.push(`\t\t\t'name' => ${phpString(name)},`);
  carbonManifestLines.push(`\t\t\t'svg'  => ${phpString(carbonIcons[name].svg)},`);
  carbonManifestLines.push('\t\t),');
}

carbonManifestLines.push('\t),');
carbonManifestLines.push(');');
carbonManifestLines.push('');
await writeFile(join(buildDir, 'carbon-icons.php'), carbonManifestLines.join('\n'), 'utf8');

const carbonPreviewLines = [
  '/* Generated Carbon editor icon previews. */',
  '.elementor-icons-manager i[class*=" carbon-"],',
  '.elementor-icons-manager i[class^="carbon-"],',
  '.elementor-panel i[class*=" carbon-"],',
  '.elementor-panel i[class^="carbon-"] {',
  '  display: inline-block;',
  '  width: 1em;',
  '  height: 1em;',
  '}',
  '.elementor-icons-manager i[class*=" carbon-"]::before,',
  '.elementor-icons-manager i[class^="carbon-"]::before,',
  '.elementor-panel i[class*=" carbon-"]::before,',
  '.elementor-panel i[class^="carbon-"]::before {',
  '  content: "";',
  '}',
];

for (const name of carbonIconNames) {
  const iconUrl = cssDataUrl(carbonIcons[name].svg);
  carbonPreviewLines.push(`i.carbon-${name} { display: inline-block; width: 1em; height: 1em; background-color: currentColor; -webkit-mask: ${iconUrl} no-repeat center / contain; mask: ${iconUrl} no-repeat center / contain; }`);
  carbonPreviewLines.push(`i.carbon-${name}::before { content: ""; }`);
}

await writeFile(join(buildDir, 'carbon-icons.css'), `${carbonPreviewLines.join('\n')}\n`, 'utf8');

console.log(`Generated ${files.length} Lucide icons from lucide-static ${packageJson.version}.`);
console.log(`Generated ${heroiconsOutlineCount} Heroicons outline and ${heroiconsSolidCount} Heroicons solid icons from @heroicons/react ${heroiconsPackage.version}.`);
console.log(`Generated ${tablerIconNames.length} Tabler icons from @tabler/icons ${tablerPackage.version}.`);
console.log(`Generated ${phosphorIconNames.length} Phosphor regular icons from @phosphor-icons/core ${phosphorPackage.version}.`);
console.log(`Generated ${carbonIconNames.length} Carbon icons from @carbon/icons ${carbonPackage.version}; skipped ${skippedCarbonIcons.length} unsupported or non-32px source icons.`);
