# lpr.py
import sys, json, re
import numpy as np
import cv2

# --- add near your imports ---
import re
ALNUM = re.compile(r'[A-Z0-9]')

# Nigerian plate regex (with/without dash)
NG_PLATE = re.compile(r'^[A-Z]{3}[-]?\d{3}[A-Z]{2}$')

# Maps for common OCR confusions
TO_LETTER = {
    '0':'O','1':'I','2':'Z','3':'B','4':'A','5':'S','6':'G','7':'T','8':'B','9':'G'
}
TO_DIGIT = {
    'O':'0','D':'0','Q':'0','I':'1','L':'1','Z':'2','S':'5','B':'8','G':'6','A':'4','T':'7'
}

def normalize_text(s: str) -> str:
    s = (s or "").upper()
    return ''.join(ch for ch in s if ALNUM.match(ch))

def pretty_format_ng(s: str) -> str:
    """Return AAA-123AA if possible, else original s."""
    s = normalize_text(s)
    # If already matches (with/without dash), return formatted
    if NG_PLATE.match(s) or NG_PLATE.match(s.replace('-', '')):
        s = s.replace('-', '')
        return f"{s[0:3]}-{s[3:6]}{s[6:8]}"

    # Try to coerce shape: AAA???AA
    if len(s) < 8:
        return s
    s = s[:8]  # truncate anything extra

    # Force positions 0..2 & 6..7 to letters, 3..5 to digits
    chars = list(s)
    for i in range(0, min(3, len(chars))):
        chars[i] = TO_LETTER.get(chars[i], chars[i])
        if not chars[i].isalpha():
            # last resort: if still not a letter, assume 'A'
            chars[i] = 'A'
    for i in range(3, min(6, len(chars))):
        chars[i] = TO_DIGIT.get(chars[i], chars[i])
        if not chars[i].isdigit():
            chars[i] = '0'
    for i in range(6, min(8, len(chars))):
        chars[i] = TO_LETTER.get(chars[i], chars[i])
        if not chars[i].isalpha():
            chars[i] = 'A'

    coerced = ''.join(chars)
    # If it now matches the Nigerian pattern, pretty format
    if NG_PLATE.match(coerced):
        return f"{coerced[0:3]}-{coerced[3:6]}{coerced[6:8]}"
    return coerced

try:
    import easyocr
except Exception as e:
    # If easyocr is missing, fail with clear message
    print(json.dumps({"plate": "", "confidence": 0.0, "error": "easyocr not available"}))
    sys.exit(0)

ALNUM = re.compile(r'[A-Z0-9]')

def normalize_plate(s: str) -> str:
    s = s.upper()
    return ''.join(ch for ch in s if ALNUM.match(ch))

def pick_best(results):
    """
    results: list of tuples (text, conf)
    return best normalized text with highest confidence and reasonable length (5..12)
    """
    best = ("", 0.0)
    for txt, conf in results:
        norm = normalize_plate(txt)
        if len(norm) < 4:  # too short
            continue
        # prefer alnum ratio and length between 4 and 12
        score = conf
        if 5 <= len(norm) <= 12:
            score += 0.05
        if conf > best[1] or score > best[1]:
            best = (norm, score)
    return best

def detect_regions(img):
    """Return list of candidate plate ROIs (as images)"""
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    gray = cv2.bilateralFilter(gray, 11, 17, 17)
    edges = cv2.Canny(gray, 30, 200)

    cnts, _ = cv2.findContours(edges.copy(), cv2.RETR_TREE, cv2.CHAIN_APPROX_SIMPLE)
    cnts = sorted(cnts, key=cv2.contourArea, reverse=True)[:30]
    rois = []
    for c in cnts:
        peri = cv2.arcLength(c, True)
        approx = cv2.approxPolyDP(c, 0.018 * peri, True)
        if len(approx) == 4:  # quadrilateral
            x, y, w, h = cv2.boundingRect(approx)
            if w < 60 or h < 20:  # too small
                continue
            aspect = w / float(h)
            if 1.5 <= aspect <= 6.5:  # typical plate aspect
                roi = img[y:y+h, x:x+w]
                rois.append(roi)
    return rois

def ocr_images(reader, images):
    out = []
    for im in images:
        h, w = im.shape[:2]
        # Crop vertical middle band to avoid "LAGOS" header
        y0, y1 = int(h*0.30), int(h*0.75)
        crop = im[y0:y1, :]
        gray = cv2.cvtColor(crop, cv2.COLOR_BGR2GRAY)
        gray = cv2.bilateralFilter(gray, 11, 17, 17)

        hh, ww = gray.shape
        if min(hh, ww) < 100:
            gray = cv2.resize(gray, (ww*2, hh*2), interpolation=cv2.INTER_CUBIC)

        res = reader.readtext(gray, detail=1, allowlist='ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789-')
        for (_bbox, text, conf) in res:
            if text:
                out.append((text, float(conf)))
    return out

def main(path):
    img = cv2.imread(path)
    if img is None:
        print(json.dumps({"plate": "", "confidence": 0.0, "error": "image not readable"}))
        return

    reader = easyocr.Reader(['en'], gpu=False)

    # 1) Try candidate plate regions first
    rois = detect_regions(img)
    results = []
    if rois:
        results.extend(ocr_images(reader, rois))

    # 2) Fallback to entire image if nothing decent
    if not results:
        results.extend(ocr_images(reader, [img]))

    best_text, best_conf = pick_best(results)  # your existing scoring/pick
    best_text = pretty_format_ng(best_text)    # <-- fixes A/4, etc., by segment

    print(json.dumps({
        "plate": best_text.replace('-', ''),   # you can output without dash for DB lookup
        "confidence": float(best_conf),
        "engine": "easyocr"
    }))


if __name__ == '__main__':
    if len(sys.argv) < 2:
        print(json.dumps({"plate": "", "confidence": 0.0, "error": "no input"}))
    else:
        main(sys.argv[1])
