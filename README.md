# 🔥🧠 hAI.HotLinkStuff

[![Buy me a coffee](https://img.shields.io/badge/Buy%20Me%20A%20Coffee-ffdd00?style=for-the-badge&logo=buy-me-a-coffee&logoColor=black)](https://www.buymeacoffee.com/highfish)

> Eine Web-App für **Hotlinks** (Links, Bilder, Texte) und **Prompts** – in einer gemeinsamen Oberfläche mit PHP + SQLite.

[![Repo Status](https://img.shields.io/badge/status-active-16a34a?style=for-the-badge)](https://github.com/jbkunama1/hAi.HotLinkStuff)
[![Stack](https://img.shields.io/badge/stack-PHP%20%7C%20SQLite%20%7C%20JS-0f766e?style=for-the-badge)](https://github.com/jbkunama1/hAi.HotLinkStuff)
[![Deployment](https://img.shields.io/badge/deploy-Portainer%20Stack-2563eb?style=for-the-badge)](https://github.com/jbkunama1/hAi.HotLinkStuff)
[![License](https://img.shields.io/badge/license-MIT-f59e0b?style=for-the-badge)](https://github.com/jbkunama1/hAi.HotLinkStuff)

---

## ✨ Überblick

hAI.HotLinkStuff zeigt Hotlinks und Prompts auf **einer einzigen Seite** („Sammlung“). Beim Anlegen eines Eintrags wählst du den **Typ**:

- 🔗 **Hotlink** – Titel, Beschreibung, URL und optional ein Bild.
- 🧠 **Prompt** – Titel, Prompt-Inhalt und Kategorie (`general`, `gemini`, `chatgpt`) mit Kopieren-Button.

Im Hintergrund bleiben **zwei getrennte SQLite-Datenbanken** bestehen, damit vorhandene Daten unverändert weiterverwendet werden können. Die Seite lädt beide und führt sie zusammen.

---

## 🚀 Features

- 🧭 Eine gemeinsame Liste mit Filter **Alle / Hotlinks / Prompts** und gemeinsamer Suche.
- ➕ Ein Formular mit Typ-Auswahl; die Felder passen sich dem Typ an.
- ✅ Nach dem Speichern schließt das Fenster automatisch und der neue Eintrag erscheint sofort.
- 👀 Gut lesbares Design mit hohem Kontrast, Typ-Badges, Monospace-Darstellung für Prompts und mobilem Layout.
- 🌗 Hell/Dunkel-Modus und Spaltenanzahl über das Admin-Modul.
- 📋 Prompts mit einem Klick in die Zwischenablage kopieren.
- 💾 JSON-Export über das Admin-Modul.
- 🔐 Passwortgeschützte API und Login.
- 🐳 Deployment über Docker und Portainer-Stack.

---

## 🧰 Verwendeter Stack

```text
Frontend: HTML, CSS, Vanilla JavaScript
Backend: PHP
Datenbanken: SQLite (2 getrennte DBs)
Deployment: Docker + Portainer
```

---

## 📁 Projektstruktur

```text
hAI.HotLinkStuff/
├── app/
│   ├── index.php
│   ├── index.html
│   ├── api.php
│   ├── logout.php
│   ├── modules/
│   │   ├── collection.html
│   │   ├── admin.html
│   │   └── markdown-import.html
│   └── assets/
│       └── app.css
├── data/
├── docker/
├── docker-compose.yml
├── README.md
└── .gitignore
```

---

## 🗄️ Datenbanken

### `heisser-scheiss.db` (Hotlinks)

Tabelle `items`: `id`, `title`, `category`, `content`, `link`, `image`, `created_at`, `updated_at`.

Die Spalte `category` wird beim Speichern automatisch gesetzt (`image`, `link` oder `text`).

### `prompts.db` (Prompts)

Tabelle `prompts`: `id`, `uuid`, `title`, `content`, `category`, `created_at`, `updated_at`, `created_timestamp`, `updated_timestamp`.

---

## ⚙️ Installation

```bash
git clone https://github.com/jbkunama1/hAi.HotLinkStuff.git
cd hAi.HotLinkStuff
```

Lege deine produktiven DB-Dateien in `data/` ab:

```text
data/heisser-scheiss.db
data/prompts.db
```

Deployment per Portainer oder lokal mit Docker Compose:

```bash
docker network create highfishNetwork
docker compose pull
docker compose up -d
```

`docker-compose.yml` verwendet standardmäßig `/data` als Host-Ordner. Für einen anderen Speicherort:

```bash
DATA_PATH=/srv/hotlinkstuff/data APP_PASSWORD='dein-passwort' docker compose up -d
```

---

## 🐳 Portainer / Docker

- basiert auf `php:8.2-apache`
- installiert `pdo_sqlite`
- bindet das Datenverzeichnis als Volume ein
- setzt das Passwort über die ENV-Variable `APP_PASSWORD`

```yaml
environment:
  APP_PASSWORD: ${APP_PASSWORD:-hotstuff}
volumes:
  - ${DATA_PATH:-/data}:/data
```

`DATA_PATH` muss auf einen absoluten, beschreibbaren Host-Pfad zeigen. Das externe Docker-Netzwerk `highfishNetwork` muss vor dem Start vorhanden sein.

---

## 🔐 Sicherheit

- Setze `APP_PASSWORD` immer als ENV-Variable und lass den Standardwert nicht stehen.
- Committe nie echte `.db`-Dateien.
- Empfohlen: Reverse Proxy mit HTTPS davorschalten.

---

## 💡 Roadmap

- [x] HotStuff und PromptSave in einer Seite zusammengeführt.
- [x] Typ-Auswahl beim Anlegen (Hotlink oder Prompt).
- [x] Lesbareres Design.
- [x] Fenster schließt nach dem Speichern, Eintrag erscheint sofort.
- [ ] CSV-Import/-Export für Prompts in der Sammlung.
- [ ] Optional: Tags, Favoriten, Backup-UI.

---

## 🏷️ Tags

`php` `sqlite` `vanilla-js` `docker` `portainer` `teacher-tools` `prompt-management` `linksammlung`

---

## 📄 Lizenz

MIT License

---

## 🙌 Autor

**TheRealTeacher / Daniel Lienhard**

Praxisnahe Tools für Unterricht, Technikprojekte und digitale Organisation.
