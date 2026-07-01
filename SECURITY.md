# Security Policy

## Supported Versions

This project is pre-1.0 and not yet publicly released. Security fixes will target the current development branch until the first public release.

## Reporting a Vulnerability

Please report security issues privately to Jonathan Leenman through:

- Website: https://www.vassal.nl
- LinkedIn: https://www.linkedin.com/in/jonathan-leenman-9616116/

Do not open public GitHub issues for vulnerabilities.

## Security Model

- Runtime has no remote requests.
- No tracking or telemetry.
- Provider SVG output is generated from local manifests.
- Renderers only render known provider icon keys.
- User input is not treated as SVG or HTML.
- Debug logging is only active when `WP_DEBUG` is true.
