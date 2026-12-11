#!/usr/bin/env python3
"""Actualiza data/videos.json con los últimos videos del canal de YouTube de la radio.
Uso:  python3 tools/update_videos.py
(Se puede correr cada tanto; en la versión WordPress esto se hace solo.)"""
import re, html, json, urllib.request
CHANNEL_ID = "UCIVdnrngt_-xpnm7fYbON4g"
url = f"https://www.youtube.com/feeds/videos.xml?channel_id={CHANNEL_ID}"
xml = urllib.request.urlopen(url, timeout=30).read().decode("utf8")
out = []
for e in re.findall(r"<entry>.*?</entry>", xml, flags=re.S)[:12]:
    out.append({
        "id": re.search(r"<yt:videoId>(.*?)<", e).group(1),
        "date": re.search(r"<published>(.*?)<", e).group(1)[:10],
        "title": re.sub(r"\s+", " ", html.unescape(re.search(r"<title>(.*?)</title>", e).group(1))).strip(),
    })
json.dump(out, open("data/videos.json", "w", encoding="utf8"), ensure_ascii=False, indent=1)
print(len(out), "videos guardados")
