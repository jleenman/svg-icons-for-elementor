import { cp, mkdir, rm } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';

const root = dirname(dirname(fileURLToPath(import.meta.url)));
const dist = join(root, 'dist');
const zipPath = join(dist, 'svg-icons-for-elementor.zip');
const slug = 'svg-icons-for-elementor';
const packageRoot = join(dist, 'package');
const packagePluginRoot = join(packageRoot, slug);

await mkdir(dist, { recursive: true });
await rm(zipPath, { force: true });
await rm(packageRoot, { recursive: true, force: true });
await mkdir(packagePluginRoot, { recursive: true });

const runtimeFiles = [
  'svg-icons-for-elementor.php',
  'includes',
  'assets',
  'build/lucide-icons.php',
  'build/lucide-icons.json',
  'build/lucide-icons.css',
  'build/heroicons-outline-icons.php',
  'build/heroicons-outline-icons.json',
  'build/heroicons-outline-icons.css',
  'build/heroicons-solid-icons.php',
  'build/heroicons-solid-icons.json',
  'build/heroicons-solid-icons.css',
  'build/tabler-icons.php',
  'build/tabler-icons.json',
  'build/tabler-icons.css',
  'build/phosphor-icons.php',
  'build/phosphor-icons.json',
  'build/phosphor-icons.css',
  'build/carbon-icons.php',
  'build/carbon-icons.json',
  'build/carbon-icons.css',
  'readme.txt',
  'README.md',
  'CHANGELOG.md',
  'LICENSE',
  'THIRD-PARTY-NOTICES.md',
];

for (const file of runtimeFiles) {
  await cp(join(root, file), join(packagePluginRoot, file), { recursive: true });
}

const result = spawnSync(
  'zip',
  ['-r', zipPath, slug, '-x', '*/.DS_Store'],
  {
    cwd: packageRoot,
    stdio: 'inherit',
  },
);

if (result.status !== 0) {
  throw new Error('zip command failed');
}

console.log(`Created ${zipPath}`);
