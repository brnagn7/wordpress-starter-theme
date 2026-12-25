#!/usr/bin/env python3
"""Initialize a fresh clone of the Alpha WordPress starter theme."""

import argparse
import re
import subprocess
import sys
from pathlib import Path
from urllib.parse import urlsplit


def git(root, *args):
    return subprocess.check_output(
        ["git", "-C", str(root), *args], text=True
    ).strip()


def header(text, key, value):
    """Edit exactly one metadata field; remove optional empty fields."""
    pattern = rf"(?m)^([ \t]*(?:\*[ \t]*)?{re.escape(key)}:[ \t]*)[^\r\n]*"
    if value is None:
        pattern += r"(?:\r?\n|$)"
        result, count = re.subn(pattern, "", text)
    else:
        result, count = re.subn(
            pattern, lambda match: match.group(1) + value, text
        )

    if count != 1:
        raise ValueError(f"Expected exactly one {key!r} field in style.css.")

    return result


def validate_value(value, label):
    if not value or any(ch in value for ch in "\r\n\x00") or "*/" in value:
        raise ValueError(f"Invalid {label}; use a non-empty single line.")


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("slug", help="New theme directory slug, e.g. omega-theme")
    parser.add_argument("--name", help="Display name; defaults to title-cased slug")
    parser.add_argument("--uri", help="Optional theme website URL")
    parser.add_argument("--dry-run", action="store_true", help="Preview without writing")
    args = parser.parse_args()

    slug = args.slug
    if not re.fullmatch(r"[a-z][a-z0-9]*(?:-[a-z0-9]+)*", slug):
        raise ValueError("Use a lowercase slug, beginning with a letter, with optional hyphens.")
    if slug in {"alpha-theme", "wordpress-starter-theme"}:
        raise ValueError("Choose a new theme slug, not the starter's name.")

    name = args.name if args.name is not None else slug.replace("-", " ").title()
    validate_value(name, "theme name")
    if args.uri is not None:
        validate_value(args.uri, "theme URI")
        uri = urlsplit(args.uri)
        if uri.scheme not in {"http", "https"} or not uri.netloc or any(
            char.isspace() for char in args.uri
        ):
            raise ValueError("The theme URI must be an HTTP or HTTPS URL without spaces.")

    # A namespace derived from the slug preserves its word boundaries.
    # Hyphens become underscores because PHP identifiers cannot contain hyphens.
    namespace = "SpyderOps\\" + "_".join(part.capitalize() for part in slug.split("-"))
    prefix = slug.replace("-", "_")

    # Locate the clone from scripts/init-theme.py, regardless of the working directory.
    root = Path(__file__).resolve().parents[1]
    if root.name != slug:
        raise ValueError(f"Run this from a clone named {slug!r}; found {root.name!r}.")
    if Path(git(root, "rev-parse", "--show-toplevel")).resolve() != root:
        raise ValueError("The theme must be its own Git repository.")
    if git(root, "status", "--porcelain", "--untracked-files=all"):
        raise ValueError("The clone must have a clean Git working tree. Commit or stash changes first.")

    stylesheet = root / "style.css"
    functions = root / "functions.php"
    if not stylesheet.is_file() or not functions.is_file():
        raise ValueError("The expected starter theme files are missing.")
    if not re.search(r"(?m)^\s*(?:\*\s*)?Text Domain:\s*alpha-theme\s*$",
                     stylesheet.read_text(encoding="utf-8")):
        raise ValueError("This is not an uninitialized Alpha starter theme.")
    if "namespace SpyderOps\\Alpha;" not in functions.read_text(encoding="utf-8"):
        raise ValueError("Expected the namespaced Alpha starter functions.php.")

    # One replacement pass prevents newly generated identifiers from being renamed again.
    tokens = {
        "SpyderOps\\Alpha": namespace,
        "alpha-theme": slug,
        "alpha-": slug + "-",
        "alpha_": prefix + "_",
        "Alpha Theme": name,
    }
    pattern = re.compile("|".join(re.escape(token) for token in tokens))

    # Only tracked, first-party PHP templates and the root stylesheet are changed.
    # Never rewrite third-party libraries, Git history, images or the documentation.
    tracked = git(root, "ls-files", "-z").split("\x00")
    changes = {}
    for relative in sorted(filter(None, tracked)):
        path = root / relative
        if relative != "style.css":
            if path.suffix != ".php":
                continue
            parts = Path(relative).parts
            if len(parts) > 1 and parts[0] not in {"template-parts", "page-templates", "inc"}:
                continue
        if path.is_symlink():
            raise ValueError(f"Unexpected symbolic link: {relative}")
        path.resolve().relative_to(root)

        # Read text without silently converting existing line endings.
        old = path.read_bytes().decode("utf-8")
        new = pattern.sub(lambda match: tokens[match.group(0)], old)

        if relative == "style.css":
            new = header(new, "Theme Name", name)
            new = header(new, "Theme URI", args.uri)
            new = header(new, "Description", f"Custom WordPress theme: {name}.")
            new = header(new, "Version", "1.0.0")
            new = header(new, "Text Domain", slug)

        if new != old:
            changes[path] = new

    if stylesheet not in changes or functions not in changes:
        raise ValueError("Expected metadata and namespace changes were not found.")

    print(f"Theme:       {name}")
    print(f"Slug:        {slug}")
    print(f"Namespace:   {namespace}")
    print(f"Text domain: {slug}")
    print(f"Version:     1.0.0")
    print("\nFiles to update:")
    for path in changes:
        print(f"  {path.relative_to(root)}")

    if args.dry_run:
        print("\nDry run: no files changed.")
        return

    for path, content in changes.items():
        path.write_bytes(content.encode("utf-8"))

    print("\nTheme initialized. Review git diff, test the theme, then commit and push.")
    print("Replace screenshot.png with an image of the new theme when it is customized.")


if __name__ == "__main__":
    try:
        main()
    except (ValueError, OSError, subprocess.CalledProcessError) as exc:
        print(f"Error: {exc}", file=sys.stderr)
        sys.exit(1)
