"""Draws a looping GIF per spinner theme into docs-assets/, one exact spinner cycle each.

Run inside ddev: ddev exec python3 scripts/draw-gifs.py [theme ...]
"""

import json
import subprocess
import sys
import unicodedata
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parent.parent
WIDTH, HEIGHT, PADDING = 720, 140, 30
BACKGROUND, TEXT, SPINNER = '#282a36', '#f8f8f2', '#8be9fd'

MONO = ImageFont.truetype('/usr/share/fonts/truetype/dejavu/DejaVuSansMono.ttf', 20)
FALLBACK = ImageFont.truetype('/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf', 20)  # has the braille dots
EMOJI = ImageFont.truetype('/usr/share/fonts/truetype/noto/NotoColorEmoji.ttf', 109)  # its only size
CELL = round(MONO.getlength('M'))  # whole pixels, so block characters join without seams
MISSING = bytes(MONO.getmask('\ue000'))
EMOJI_PRESENTATION = '\ufe0f'


def font_for(char):
    return MONO if char == ' ' or bytes(MONO.getmask(char)) != MISSING else FALLBACK


def characters(frame):
    """Yields each character of a frame and whether a terminal shows it as a two-cell emoji."""
    for i, char in enumerate(frame):
        if char == EMOJI_PRESENTATION:
            continue
        emoji = frame[i + 1:i + 2] == EMOJI_PRESENTATION or unicodedata.east_asian_width(char) in ('W', 'F')
        yield char, emoji


def draw_emoji(image, char, x):
    """Noto Color Emoji only comes in one size, so draw it large and scale it into two cells."""
    glyph = Image.new('RGBA', (136, 128))
    ImageDraw.Draw(glyph).text((0, 0), char, font=EMOJI, embedded_color=True)
    glyph = glyph.crop(glyph.getbbox())
    size = round(CELL * 1.8)
    glyph.thumbnail((size, size), Image.LANCZOS)
    image.paste(glyph, (round(x), (HEIGHT - glyph.height) // 2), glyph)


def draw_frame(frame, message):
    """One terminal line as Laravel Prompts renders it: " {frame} {message}", one cell per character."""
    image = Image.new('RGB', (WIDTH, HEIGHT), BACKGROUND)
    draw = ImageDraw.Draw(image)
    x = PADDING + CELL

    for char, emoji in characters(frame):
        if emoji:
            draw_emoji(image, char, x)
            x += 2 * CELL
        else:
            draw.text((x + CELL / 2, HEIGHT / 2), char, font=font_for(char), fill=SPINNER, anchor='mm')
            x += CELL

    draw.text((x + CELL, HEIGHT / 2), message, font=MONO, fill=TEXT, anchor='lm')

    return image


def delays(count, interval):
    """GIF delays are whole centiseconds and browsers slow down anything under 2: round the running
    total so the cycle keeps its exact length (125 ms becomes 130, 120, 130, ... ms)."""
    result, elapsed = [], 0
    for i in range(1, count + 1):
        delay = max(2, round(i * interval / 10) - elapsed)
        elapsed += delay
        result.append(delay * 10)
    return result


def draw(theme):
    frames = [draw_frame(frame, f"SpinnerTheme::{theme['name']}") for frame in theme['frames']]
    frames[0].save(
        ROOT / 'docs-assets' / f"{theme['value']}.gif",
        save_all=True,
        append_images=frames[1:],
        duration=delays(len(frames), theme['interval']),
        loop=0,
    )


themes = {theme['value']: theme for theme in json.loads(subprocess.check_output(['php', ROOT / 'scripts' / 'themes.php']))}
unknown = [value for value in sys.argv[1:] if value not in themes]

if unknown:
    sys.exit(f"Unknown theme: {', '.join(unknown)}. Choose from: {', '.join(themes)}")

for value in sys.argv[1:] or themes:
    print(f"Drawing {value}")
    draw(themes[value])
