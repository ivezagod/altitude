#!/usr/bin/env python3
"""Export the running WordPress site to static files for GitHub Pages.

Fetches the home page and every expedition it links to, rewrites absolute
URLs to relative ones, and writes the result next to a copy of the theme's
CSS, JavaScript, fonts and images.

Usage:
    python3 bin/export-static.py --site http://localhost:10003 --theme theme/altitude --out docs

Only the Python standard library is needed.
"""

import argparse
import os
import re
import shutil
import urllib.request

HEAD = """<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title}</title>
<meta name="description" content="Altitude: an animated concept site for a mountain expedition studio, built as a custom WordPress theme.">
<meta property="og:title" content="{title}">
<meta property="og:image" content="{prefix}assets/img/hero.jpg">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 32 32%27%3E%3Crect width=%2732%27 height=%2732%27 rx=%276%27 fill=%27%230a0c0f%27/%3E%3Cpath d=%27M4 25 L13 9 L18 17 L21 13 L28 25 Z%27 fill=%27%23ff5a1f%27/%3E%3C/svg%3E">
<link rel="preload" href="{prefix}assets/fonts/Manrope-VariableFont_wght.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{prefix}style.css">
<script>document.documentElement.classList.add('js');</script>
</head>
<body class="{body_class}">
{body}
<script src="{prefix}assets/js/main.js" defer></script>
</body>
</html>
"""


def fetch(url):
    """Return (status, text) for a URL without raising on 404."""
    try:
        with urllib.request.urlopen(url) as response:
            return response.status, response.read().decode("utf-8")
    except urllib.error.HTTPError as error:
        return error.code, error.read().decode("utf-8")


def convert(html, site, theme_url, prefix, out_dir):
    """Turn one rendered WordPress page into a standalone static page."""
    title = re.search(r"<title>(.*?)</title>", html, re.S)
    body_tag = re.search(r"<body[^>]*class=\"([^\"]*)\"", html)
    body = re.search(r"<body[^>]*>(.*)</body>", html, re.S).group(1)

    # WordPress prints its own scripts and styles in the body; the static
    # page loads exactly one stylesheet and one script instead.
    body = re.sub(r"<(script|style)\b.*?</\1>", "", body, flags=re.S)
    body = re.sub(r"<link\b[^>]*>", "", body)

    # Media library images are downloaded so the export is self-contained.
    for upload in set(re.findall(re.escape(site) + r"/wp-content/uploads/[^\"')\s]+", body)):
        name = "uploads/" + upload.split("/wp-content/uploads/")[1].replace("/", "-")
        target = os.path.join(out_dir, name)
        os.makedirs(os.path.dirname(target), exist_ok=True)
        urllib.request.urlretrieve(upload, target)
        body = body.replace(upload, prefix + name)

    body = body.replace(theme_url + "/", prefix)
    body = re.sub(re.escape(site) + r"/(#[\w-]+)", lambda m: (prefix or "./") + m.group(1), body)
    body = re.sub(re.escape(site) + r"/(expeditions/[\w-]+/)", lambda m: prefix + m.group(1), body)
    body = body.replace(site + "/", prefix or "./")
    body = re.sub(r"\n\s*\n+", "\n", body).strip()

    return HEAD.format(
        title=title.group(1).strip() if title else "Altitude",
        prefix=prefix,
        body_class=body_tag.group(1) if body_tag else "",
        body=body,
    )


def main():
    parser = argparse.ArgumentParser(description=__doc__.split("\n")[0])
    parser.add_argument("--site", default="http://localhost:10003", help="URL of the running WordPress site")
    parser.add_argument("--theme", default="theme/altitude", help="path to the theme folder")
    parser.add_argument("--out", default="docs", help="folder to write the static site into")
    args = parser.parse_args()

    site = args.site.rstrip("/")
    theme_url = site + "/wp-content/themes/altitude"

    # Start clean so deleted expeditions do not linger in the export.
    shutil.rmtree(args.out, ignore_errors=True)
    os.makedirs(args.out)
    shutil.copy(os.path.join(args.theme, "style.css"), args.out)
    shutil.copytree(
        os.path.join(args.theme, "assets"),
        os.path.join(args.out, "assets"),
        ignore=shutil.ignore_patterns("README.txt", "editor.css", ".DS_Store"),
    )
    open(os.path.join(args.out, ".nojekyll"), "w").close()  # Serve files as they are.

    _, home = fetch(site + "/")
    pages = {"": home}
    for slug in sorted(set(re.findall(re.escape(site) + r"/(expeditions/[\w-]+)/", home))):
        status, html = fetch(f"{site}/{slug}/")
        if status == 200:
            pages[slug] = html

    for path, html in pages.items():
        depth = path.count("/") + 1 if path else 0
        target = os.path.join(args.out, path, "index.html")
        os.makedirs(os.path.dirname(target), exist_ok=True)
        with open(target, "w") as handle:
            handle.write(convert(html, site, theme_url, "../" * depth, args.out))
        print("wrote", target)

    # GitHub Pages serves 404.html for unknown URLs. It can be requested from
    # any depth, so it uses root-relative paths under the repository name.
    _, missing = fetch(site + "/this-page-does-not-exist/")
    with open(os.path.join(args.out, "404.html"), "w") as handle:
        handle.write(convert(missing, site, theme_url, "/altitude/", args.out))
    print("wrote", os.path.join(args.out, "404.html"))


if __name__ == "__main__":
    main()
