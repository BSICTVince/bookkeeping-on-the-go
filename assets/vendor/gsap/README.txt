GSAP 3.15.1 (self-hosted, so the site does not depend on a CDN).
Source: the official "gsap" npm package, dist/ folder. Files: gsap, ScrollTrigger, SplitText, Flip, ScrollSmoother (minified).
License: GSAP Standard "no charge" license, https://gsap.com/standard-license
To update: npm pack gsap@<version>, copy the same five dist/*.min.js files here, and change BOOTG_GSAP_VERSION in inc/gsap.php.
They are registered by inc/gsap.php and only load when enabled (see that file).
