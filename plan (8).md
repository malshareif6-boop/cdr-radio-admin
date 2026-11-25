# CDR Centralized Online Radio System — Implementation Plan (Revision 2)

**Assessment:** CDR Group – Al Qubtan for Restaurants (Ghammas Baladi) — Practical Technical Assessment
**Window:** Sunday 22 Nov 2026 → delivery deadline Thursday 26 Nov 2026
**Plan type:** Planning document only. Nothing here has been built, deployed or tested. Every "expected result" is a *target*, not a recorded outcome. Where this document says something was "verified", it means *read in official release notes / documentation during planning*, not *tested on your server*. Items that can only be proven by running them are marked **SPIKE**, **GATE** or **Assumption A#** and have a scheduled test.

> **Priorities:** P0 = essential, P1 = important, P2 = optional. If time runs short, protect P0. Never sacrifice the working audio stream for dashboard features.

---

## 0. Revision 2 — Engineering Review Summary

### 0.1 What changed and why

| # | Review finding | Change in this revision |
|---|---|---|
| 1 | **v1 assumed "watch the M3U + atomic rename" would work. That was an unverified assumption, and the 2.4.6 release notes show a real risk.** The Liquidsoap 2.4.6 release notes state that `file.watch` used to *lose track of a file that was replaced rather than written in place* (an inotify watch follows the inode), and that `playlist` with `reload_mode="watch"` now also waits for the writer to finish. So a rename-based write is only trustworthy on **≥ 2.4.6**, and must be proven by a multi-update test. | New **Section 13.4**: an explicit **reload-mechanism ladder** (A watch → B timed reload → B′ poll+`reload()` → C restart-on-change via systemd path unit → D architecture fallback), a Day 1 **SPIKE-R** that selects the mechanism with pass/fail criteria, and a version **GATE** (Liquidsoap ≥ 2.4.6). |
| 2 | v1 claimed an update "applies after the current song" and "continues the new order". Whether a reload continues from the current position or **restarts from the top of the new list** is unverified (older community material says it moves to the top of the new playlist). | Documented as an open behavior (A3) measured in SPIKE-R; acceptance criteria no longer assume either. |
| 3 | Laravel 13 vs older. | **Keep Laravel 13 / PHP 8.3+**, with Breeze (Blade) 2.4.x (Packagist lists `illuminate ^13` support). Laravel 12 is the documented fallback (Section 5.2). |
| 4 | v1 Day 3 was overloaded (~7.5 h of work with no slack) and Day 2 included features not needed for the assessment. | Hours recalculated (Section 16.0): **24.8 h planned work + 7.2 h buffer = 32 h**. Removed: soft deletes, delayed cleanup job + cron scheduler, `stream_logs` table, generated-column hardening, Node on the server, search/pagination polish, extra tests. |
| 5 | v1 mixed HTTP/IP and HTTPS/domain steps. | **Two explicit stages**: Stage A (IP + HTTP, Days 1–3) and Stage B (domain + HTTPS, end of Day 3). Port tables per stage. Provider-neutral checklist (Section 14.1). |
| 6 | The decisive requirement ("changing the active playlist in Laravel changes the real live stream") was only a row in a matrix. | New **Critical Integration Test T11 (E2E-1)** with exact steps, evidence and pass criteria (Section 17.2). Run on Day 3 (Stage A and again in Stage B) and in Day 4. |
| 7 | No requirement-to-task-to-test mapping; assumptions scattered. | New **Section 21.3 traceability matrix** and **Section 21.4 assumptions register** (A1–A22). |
| 8 | Liquidsoap install failure had no defined path. | New **Section 13.9 fallback ladder with decision gates** (official apt repo → Docker image → ffmpeg-to-Icecast). |

### 0.2 What I could NOT verify (be honest in the interview)

- I could not run Liquidsoap, so **nothing about reload behavior has been tested**. The "tested fallback strategy" you asked for is implemented as a **Day 1 test protocol with a decision tree** that *produces* a tested choice on your actual server within ~45 minutes. Until SPIKE-R is done, no mechanism is "confirmed".
- Exact function/argument names for your installed Liquidsoap build must be confirmed with the installed binary's own help (`liquidsoap -h playlist`) — see A4.
- Which Ubuntu/Debian images receive the 2.4.6 packages from the official repository (A1).

---

## 1. Executive Summary

**Goal.** One central internet radio stream that all branches open from one URL. A Laravel dashboard (control plane) manages songs and playlists; Liquidsoap plays them continuously and Icecast distributes one live stream (data plane).

| Plane | Purpose | Components |
|---|---|---|
| **Control plane** | Humans decide *what* plays | Laravel + MySQL + Blade admin |
| **Data plane** | Machines play and distribute audio continuously | Liquidsoap → Icecast → listeners |

The data plane keeps running if the dashboard or admin browser is closed.

**Architecture (single VPS, no microservices):**

```
Admin ─> Nginx ─> PHP-FPM (Laravel) ─> MySQL
                      │ writes MP3 files + active.m3u (+ version marker)
                      ▼
              /opt/radio/  ──read──> Liquidsoap ──MP3──> Icecast ──> Branch players
```

**Key decisions (summary):**

1. Icecast + Liquidsoap; Laravel never streams audio.
2. MP3 128 kbps, 44.1 kHz, stereo, one mount `/radio.mp3`.
3. Playlist sync via files; **reload mechanism chosen by a Day 1 spike** (A → B → B′ → C → D ladder).
4. Laravel 13 + PHP ≥ 8.3 + Breeze (Blade).
5. VPS-first for the audio pipeline; **Stage A (IP/HTTP)** first, **Stage B (domain/HTTPS)** last.
6. Honest synchronization: same source, same order, **approximate** timing (seconds).

---

## 2. Project Requirements Analysis

### 2.1 Official requirements → where satisfied

| # | Requirement (PDF) | Satisfied by | Priority |
|---|---|---|---|
| R1 | Direct radio link, plays on multiple devices | Public player page + stream URL | P0 |
| R2 | One central stream, not per-branch playlists | One Liquidsoap → one Icecast mount | P0 |
| R3 | Same songs, same period, minimal delay | Single live source; measured offset | P0 |
| R4 | Continuous operation without branch intervention | Looping playlist + systemd | P0 |
| R5 | Central content management | Laravel admin (songs, playlists, order, activate) | P0 |
| R6 | Cloud hosting, branch connectivity explained | VPS + docs | P0 |
| R7 | Working link testable on ≥ 2 devices | Day 3–4 tests + demo | P0 |

Full requirement → task → test mapping: **Section 21.3**.

### 2.2 Submission items (PDF §4)

| Item | Deliverable |
|---|---|
| S1 Stream link | Public URL (README top) |
| S2 Short technical explanation | `docs/TECHNICAL_OVERVIEW.md` |
| S3 Cloud architecture | `docs/ARCHITECTURE.md` + `docs/DEPLOYMENT.md` |
| S4 AI tools documentation | `docs/AI_USAGE.md` (real log) |
| S5 Operation & central control | `docs/OPERATIONS.md` |
| S6 Challenges and solutions | `docs/CHALLENGES.md` |

### 2.3 Non-technical conditions

- **Idea ownership** belongs to the company; code rights are a separate agreement → keep the repo **private**, and don't present the concept as your invention.
- **Music rights:** only test/licensed audio (PDF note 5); record sources in `docs/LICENSES.md`. Mention that real restaurant use needs proper broadcast/public-performance licensing (not legal advice).
- The committee evaluates your **thinking and use of AI**, not just the result — keep a decision log and a real prompt log from minute one.

---

## 3. Functional Requirements

| ID | Requirement | Priority |
|---|---|---|
| F1 | Public player page (play/pause, volume) | P0 |
| F2 | Stable public stream URL playable in any player (browser, VLC) | P0 |
| F3 | Admin login/logout; protected dashboard | P0 |
| F4 | Upload MP3 (validated) | P0 |
| F5 | List songs | P0 |
| F6 | Edit song metadata | P0 |
| F7 | Enable/disable song | P0 |
| F8 | Delete song safely | P0 |
| F9 | Create/edit/delete playlist | P0 |
| F10 | Add/remove songs in a playlist | P0 |
| F11 | Reorder songs (up/down buttons) | P0 |
| F12 | Activate one playlist | P0 |
| F13 | Playlist changes reach the live stream without a manual step | P0 |
| F14 | Fallback audio when playlist is empty/unplayable | P0 |
| F15 | Dashboard stream status (online/offline, listeners, now playing) | P1 |
| F16 | Player auto-reconnect | P1 |
| F17 | Last-sync result shown on dashboard | P1 |
| F18 | Now-playing on public page | P1 (first to cut) |
| F19 | Drag-and-drop reorder, analytics, per-branch management, restart buttons | **P2 — not planned** |

## 4. Non-Functional Requirements

| Area | Target |
|---|---|
| Availability | Services auto-start on boot and auto-restart on crash |
| Continuity | Stream keeps playing with the admin closed and with Laravel stopped |
| Latency | Differences of several seconds between devices are acceptable and documented |
| Capacity | ≥ 10 concurrent listeners (real: 2–5 devices; optional synthetic clients) |
| Security | CSRF, validated uploads, uploads not web-accessible/executable, secrets in env/restricted files, HTTPS in Stage B |
| Simplicity | One developer, 4 days, no Docker/queues/scheduler/extra packages unless a fallback requires it |

---

## 5. Proposed Technology Stack

| Layer | Choice | Notes |
|---|---|---|
| Backend | **Laravel 13**, **PHP 8.3+** | Laravel 13 requires PHP 8.3 (supports 8.3–8.5); released 17 Mar 2026; security fixes until 17 Mar 2028 |
| Auth scaffolding | **laravel/breeze ^2.4 (Blade stack)** | Packagist v2.4.2 lists `illuminate/* ^11 | ^12 | ^13`, `php ^8.2`. Its README says newer official starter kits exist — Breeze still installs; see A12 |
| Database | MySQL 8.x | utf8mb4 |
| Frontend | Blade + Tailwind (via Breeze) + vanilla JS + HTML5 `<audio>` | No SPA, no Livewire |
| Streaming server | Icecast | 2.5.0 is current upstream; distro may ship 2.4.x (see A8) |
| Automation | **Liquidsoap 2.4.x, ≥ 2.4.6** | From the official repository (`repo.liquidsoap.info`) or Docker; 2.5.0 is only at release-candidate stage — **do not use**; the distro's own `liquidsoap` package may be old — don't use unless `--version` ≥ 2.4.6 |
| Web | Nginx + PHP-FPM | |
| Process mgmt | systemd | |
| TLS | Let's Encrypt (Certbot) | Stage B only |
| Firewall | UFW **and** the provider's cloud firewall | |
| Audio tools | ffmpeg / ffprobe | test audio generation; upload validation; (fallback D) |

### 5.1 Exact requirements (to verify on the day)

**PHP extensions** (Laravel baseline): `ctype`, `fileinfo` (MIME detection — essential for upload validation), `json`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `curl`. Confirm the list against the Laravel 13 docs; check with `php -m`.

**Composer packages:** `laravel/framework ^13.0` (from the installer), `laravel/breeze ^2.4` (dev). **No other packages.** (No Spatie, no audio libraries, no Pest unless already the default.)

**Local tooling:** PHP ≥ 8.3, Composer, MySQL, current Node LTS + npm (Vite/Tailwind; confirm Node requirement in the Laravel/Vite docs). **Assets are built locally** and the built `public/build` is copied to the server (no Node on the VPS).

**VPS packages:** `nginx`, `php-fpm` + extensions, `mysql-server`, `icecast2`, `liquidsoap` (official repo), `ffmpeg`, `certbot` (Stage B), `ufw`, `git`, `unzip`.

### 5.2 Laravel version decision (reconsidered)

| Option | PHP | Support (from Laravel release notes) | Verdict |
|---|---|---|---|
| **Laravel 13** | 8.3–8.5 | Released 17 Mar 2026; bug fixes until Q3 2027; security until 17 Mar 2028 | **Chosen.** Current, and it matches the toolchain you are already using for your other Laravel work (PHP 8.3, Blade + Tailwind, Breeze) — no second stack to learn. Breeze 2.4.x declares `^13` support. |
| Laravel 12 | 8.2–8.5 | Bug fixes ended 13 Aug 2026; security until 24 Feb 2027 | **Fallback only**, if the VPS cannot provide PHP 8.3 or Composer reports an unresolvable conflict. Works for the demo; less future-proof. |
| Laravel 11 or older | — | Out of support | Do not use |

Time-box: if `composer create-project` / Breeze install fails and is not fixed in **30 minutes**, switch to Laravel 12 and log it in `DECISIONS.md`.

---

## 6. Technology Comparison and Justification

| Decision | Options | Choice |
|---|---|---|
| Streaming server | Icecast / AzuraCast / custom PHP | **Icecast** — purpose-built; matches brief; custom PHP streaming rejected (ties up workers per listener) |
| Automation | Liquidsoap / ices / MPD / ffmpeg loop | **Liquidsoap**; MPD and ffmpeg are fallbacks (13.9) |
| Format | MP3 / AAC / Ogg / Opus | **MP3 128 kbps** — universal `<audio>` support |
| Control→audio link | Playlist file / telnet-harbor commands / integration daemon | **Playlist file**; telnet/harbor rejected (open control surface), daemon rejected (extra moving part) |
| Layout | One VPS / split / Docker | **One VPS, systemd.** Docker only as an install fallback for Liquidsoap |
| Auth | Breeze / hand-rolled | **Breeze (Blade)** you already know, then remove registration/profile-delete |
| Stream URL | Direct `:8000` / Nginx proxy | **Direct in Stage A; Nginx `/stream` proxy in Stage B** — URL held in one env value (`RADIO_STREAM_URL`) so no code change between stages |

---

## 7. System Architecture

### 7.1 Components

| Component | Responsibility | Talks to |
|---|---|---|
| Nginx | Serves Laravel via PHP-FPM; (Stage B) TLS + proxies `/stream` | PHP-FPM, Icecast |
| Laravel | Auth, validation, upload, DB, writes playlist files, reads Icecast status | MySQL, filesystem, Icecast status (HTTP GET) |
| MySQL | Songs, playlists, order, admin | Laravel only |
| `/opt/radio/music` | MP3 files (outside web root) | Laravel writes, Liquidsoap reads |
| `/opt/radio/playlist/active.m3u` (+ `active.version`) | Contract between control and data planes | Laravel writes, Liquidsoap (and optionally systemd) read |
| Liquidsoap | Plays playlist forever, fallback, encodes MP3, pushes to Icecast | files, Icecast |
| Icecast | One source in, many listeners out at `/radio.mp3` | Liquidsoap, listeners/Nginx |

### 7.2 Failure behavior

| Failure | Behavior | Recovery |
|---|---|---|
| Branch disconnects | Only that listener drops | Player retries and joins the *current live* point |
| Liquidsoap crashes | Mount disappears; listeners stall/drop | systemd restart; player reconnects |
| Icecast crashes | Source output drops | systemd restarts Icecast; Liquidsoap's output must reconnect (A7 — tested T13); else restart ordering/`Restart=` handles it |
| Laravel/MySQL/PHP-FPM down | Admin unavailable; **stream unaffected** (Stage A: stream is direct; Stage B: Nginx must be up) | Restart service |
| VPS down | Everything stops (no redundancy) | Reboot; services auto-start; limitation documented |
| Missing/corrupt file | Skipped (A5, tested T07) | Fix content |
| Empty playlist | Emergency track plays (A6, tested T08) | Add songs |

---

## 8. Mermaid Architecture Diagram

```mermaid
flowchart TB
    subgraph Control["Control Plane"]
        A[Admin Browser] -->|HTTP Stage A / HTTPS Stage B| N[Nginx]
        N --> L[Laravel via PHP-FPM]
        L --> DB[(MySQL)]
        L -->|store MP3| M[/opt/radio/music/]
        L -->|temp file + rename| P[/opt/radio/playlist/active.m3u/]
        L -->|in-place write| V[/active.version marker/]
    end

    subgraph Data["Data Plane (independent of Laravel)"]
        P -->|reload mechanism A/B/B'| LS[Liquidsoap 2.4.x, systemd]
        V -.->|only if fallback C| SP[systemd .path unit -> restart]
        SP -.-> LS
        M --> LS
        LS -->|MP3 128 kbps, localhost| IC[Icecast :8000]
    end

    IC -->|Stage A: direct :8000| B1[Branch 1]
    IC -->|Stage B: via Nginx /stream| N
    N -->|HTTPS /stream| B2[Branch 2]
    B1 --> S1[Speakers]
    B2 --> S2[Speakers]
    L -.->|GET status JSON| IC
```

Reload-mechanism decision tree (selected in Day 1 SPIKE-R):

```mermaid
flowchart TD
    S[SPIKE-R: Liquidsoap >= 2.4.6 running] --> A{A: reload_mode=watch<br/>3 consecutive atomic replaces<br/>all reloaded? current track not cut?}
    A -- yes --> DONE[Use A]
    A -- no --> B{B: reload_mode=seconds, 15 s<br/>reload works, current track not cut?}
    B -- yes --> DONE2[Use B]
    B -- no --> B2{B': script poll of marker + reload method<br/>available per -h / docs?}
    B2 -- yes --> DONE3[Use B']
    B2 -- no --> C[C: systemd path unit restarts Liquidsoap on marker change<br/>listeners interrupted for seconds]
    C --> D{Liquidsoap unusable / not installable?}
    D -- yes --> FD[D: ffmpeg -> Icecast loop + same path-unit restart]
```

---

## 9. Audio Streaming Data Flow

1. **Upload:** validate → store under a random name in `/opt/radio/music/` → DB row.
2. **Change:** admin edits playlist → DB transaction → `PlaylistSyncService` writes `active.m3u` (temp file in the same directory, then rename) and updates `active.version` in place.
3. **Detection:** per the mechanism selected by SPIKE-R (13.4).
4. **Apply:** the **currently playing track is not cut** under mechanisms A/B/B′ (to be proven, T00/T11). Under C it is cut by design (restart).
5. **Encode/publish:** Liquidsoap re-encodes to one MP3 stream and pushes it to Icecast.
6. **Distribute:** Icecast copies one stream to each listener.
7. **Listen:** `<audio>` element on the branch page; browser buffering gives seconds of lag.

---

## 10. Database Design

InnoDB, `utf8mb4` / `utf8mb4_unicode_ci` (Arabic titles must work).

### 10.1 `users`
Laravel default + `is_admin` BOOLEAN default 0. No public registration (registration routes/views removed). One seeded admin from env values.

### 10.2 `songs`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| title | VARCHAR(255) | |
| artist | VARCHAR(255) NULL | |
| file_path | VARCHAR(500) UNIQUE | relative, Laravel-generated name |
| checksum_sha256 | CHAR(64) UNIQUE | blocks duplicate uploads |
| duration_seconds | UNSIGNED INT NULL | from `ffprobe` (optional locally) |
| mime_type | VARCHAR(100) | server-detected |
| file_size | UNSIGNED BIGINT | bytes |
| is_active | BOOLEAN default 1 | disabled songs are left out of the M3U |
| created_at, updated_at | TIMESTAMP | |

Index: `is_active`. **Simplification:** no soft deletes — deleting removes the DB row, then syncs, then unlinks the file.

### 10.3 `playlists`
`id`, `name` VARCHAR(150) UNIQUE, `description` TEXT NULL, `is_active` BOOLEAN default 0, timestamps. Only one active: set all to 0 then the chosen to 1 **inside one transaction**.

### 10.4 `playlist_song`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| playlist_id | FK → playlists ON DELETE CASCADE | |
| song_id | FK → songs ON DELETE CASCADE | |
| position | UNSIGNED INT | 1-based |
| timestamps | | |

`UNIQUE(playlist_id, song_id)`; `INDEX(playlist_id, position)`. **Do not** make `(playlist_id, position)` unique (reorder would transiently violate it); reorder by rewriting positions in one transaction.

### 10.5 Last-sync status
Not a table. After each sync, store `{time, result, track_count}` in Laravel's cache (default driver) and show it on the dashboard (F17). Errors also go to Laravel's log.

### 10.6 Integrity rules
Checksum unique (no duplicates); FKs + `exists:` validation; disabled songs may stay in playlists (marked in UI, excluded in M3U); delete order: remove DB rows → sync → unlink file.

## 11. Mermaid ERD

```mermaid
erDiagram
    PLAYLISTS ||--o{ PLAYLIST_SONG : contains
    SONGS ||--o{ PLAYLIST_SONG : appears_in
    USERS {
        bigint id PK
        string email UK
        string password
        boolean is_admin
    }
    SONGS {
        bigint id PK
        string title
        string artist
        string file_path UK
        char checksum_sha256 UK
        int duration_seconds
        string mime_type
        bigint file_size
        boolean is_active
    }
    PLAYLISTS {
        bigint id PK
        string name UK
        text description
        boolean is_active
    }
    PLAYLIST_SONG {
        bigint id PK
        bigint playlist_id FK
        bigint song_id FK
        int position
    }
```

---

## 12. Laravel Application Structure

| Layer | Items |
|---|---|
| Models | `User`, `Song`, `Playlist` (`songs()` belongsToMany ordered by pivot `position`) |
| Controllers | `DashboardController`, `SongController`, `PlaylistController` (+`activate`), `PlaylistSongController` (add/remove/move), `StreamStatusController` (JSON, P1), `PublicPlayerController` |
| Form Requests | `StoreSongRequest`, `UpdateSongRequest`, `StorePlaylistRequest` |
| Middleware | `auth`, `admin` (checks `is_admin`), login throttle (Breeze default) |
| Authorization | Single `admin` middleware/gate — no policies |
| Services | **`PlaylistSyncService`** (the only code that touches playlist files), `StreamStatusService` (Icecast status GET, short cache) |
| Config (`.env`) | `RADIO_MUSIC_PATH`, `RADIO_PLAYLIST_PATH`, `RADIO_STREAM_URL`, `ICECAST_STATUS_URL` — same code locally and on the VPS |
| Console | `radio:sync` (manual re-sync; used in ops and troubleshooting) |

**`PlaylistSyncService` — yes, keep.** One job: *active playlist → enabled + existing songs in order → write `active.m3u` atomically → bump `active.version` in place → store last-sync result.* Called after every content change.

**Safe interaction with the streaming side:** files + read-only status GET only; **no `exec` with user input**; `ffprobe` only through Laravel's `Process` with an **argument array** and a Laravel-generated path; Icecast passwords **never** in Laravel (it only needs the public status URL); no restart buttons (P2 — would need sudo for the web user).

**Auth plan:** Breeze Blade install → delete registration routes/views and profile-deletion → add `is_admin` + `admin` middleware → seed admin from env.

---

## 13. Streaming Configuration Design

### 13.1 Tools (beginner explanation)
**Icecast** is the "transmitter": a source client connects once, Icecast keeps a live buffer per mount point and hands it to every listener over HTTP. **Liquidsoap** is the "automation/DJ": a script describing *playlist → fallback → encoder → Icecast*.

### 13.2 Audio
MP3 only (P0). Liquidsoap re-encodes everything to one consistent MP3 stream. Validation: Laravel (extension, MIME via fileinfo, size ≤ ~20 MB) + `ffprobe` audio-stream check. Files stored outside the web root in `/opt/radio/music/` (group `radio`, setgid), never served by Nginx.

### 13.3 Liquidsoap design (concepts; confirm names with `liquidsoap -h <function>`, A4)
1. `playlist` source on `active.m3u`, **normal** (non-shuffled) order, looping.
2. Reload mechanism per 13.4.
3. Missing/unreadable files are skipped (verify, A5; if not, use the playlist's pre-check hook — in 2.4 `check_next` runs before the request is resolved, so resolving inside it is required to detect bad files).
4. `fallback` with **track-sensitive** switching: `[playlist, emergency single track]`, then a "never-ending" wrapper.
5. Output: `output.icecast` MP3 128 kbps, host `127.0.0.1`, port 8000, mount `/radio.mp3`, password from an environment file, reconnect enabled. **Do not enable `chunked`** (2.4.6 notes mention a reconnect bug fixed for it; unnecessary here).
6. MP3 encoder availability in your build must be confirmed (A7): run a 10-second test early on Day 1.
7. No telnet/harbor/server interfaces.
8. Run as the unprivileged `liquidsoap` user (2.4.6 only warns if root, but root is not allowed by our policy).

### 13.4 Playlist reload — verified facts, mechanism ladder, and SPIKE-R

**What the sources say (read during planning):**
- `reload_mode` accepts `"seconds"`, `"rounds"` or `"watch"` (watch = reload the file whenever it changes); `reload` is the amount for seconds/rounds. (Liquidsoap documentation/community references.)
- **Version-critical:** the 2.4.6 release notes say watching a file *replaced rather than written in place* used to be lost (inotify follows the inode), and `playlist` with `reload_mode="watch"` now waits for the writer to finish before reloading. → **Use ≥ 2.4.6** for any rename-based write.
- A Liquidsoap maintainer comment (Nov 2026) says a script can poll and call the playlist source's `reload()` method; this confirms such a method exists, but the exact signature on your build must be checked (A4).
- Watching only works for **local files** (remote playlists must be polled) — ours is local.
- Unknown (to be measured): after a reload, does playback **continue** or **restart from the top** of the new list, and is the track already pre-queued still played?

**The ladder — in order of preference:**

| Level | Mechanism | Update latency | Current track cut? | Complexity | Use when |
|---|---|---|---|---|---|
| **A** | `reload_mode="watch"` on `active.m3u` (≥ 2.4.6); Laravel writes temp + rename | ~immediate (applies at next track boundary) | No (expected) | Lowest | SPIKE-R passes |
| **B** | `reload_mode="seconds"`, `reload=15` (periodic reload) | ≤ 15 s | No (expected) | Lowest; documented | A fails or is unreliable. **Must verify** that a periodic reload of an *unchanged* list does not restart the list every 15 s (measure!) |
| **B′** | Script-level poll (`thread.run` every few seconds) comparing `active.version`, then calling the playlist's `reload()` method | ≤ poll interval | No (expected) | Small script addition | A fails, B restarts unchanged lists, and `reload()` exists on your build |
| **C** | systemd **path unit** watches `active.version` (written in place by Laravel) and triggers a oneshot service that restarts `radio-liquidsoap` | few seconds, **listeners interrupted** | **Yes** (restart) | Low; no sudo for Laravel; reliable | A, B, B′ all fail |
| **D** | Architecture fallback (13.9) | — | — | — | Liquidsoap unusable |

All rungs use the **same files written by the same `PlaylistSyncService`**: switching mechanism changes only the Liquidsoap/systemd side, not Laravel.

**SPIKE-R (Day 1, 45 min, after the first stream and systemd are working) — protocol:**

Prepare: 6 distinguishable tracks of **30 s** each (T1…T6, each clearly announcing its number, e.g., spoken digits or distinct tones); playlist file 1 = [T1,T2,T3]; file 2 = [T6,T5,T4].

| Step | Action | Record |
|---|---|---|
| R1 | Start Liquidsoap with mechanism A on file 1. While T1 plays, replace `active.m3u` with file 2 **by writing a temp file in the same directory and `mv` over it** | Log line showing reload? Did T1 finish uncut? What plays next (T6 = restart-from-top, or T3 = continuing, or T2 = already queued)? |
| R2 | Repeat the replace **3 more times in a row** (alternate file 1/file 2), several seconds apart | **Every** replace must reload (this is the inotify-inode risk test; failure on the 2nd or 3rd replace means A is unreliable) |
| R3 | Write the file **in place** once (`>` redirect style) and observe | Reloaded? partial-read artifacts? (informational) |
| R4 | Empty the file, then restore | Fallback track plays? Recovery? (A6) |
| R5 | Put a nonexistent path in the list | Skipped without stalling? (A5) |
| R6 | If R2 failed: switch to mechanism B (15 s) and repeat R1 + leave an *unchanged* file for 2 minutes | Does the list restart every 15 s? |
| R7 | If B is unsuitable: mechanism C with the systemd path unit | Does a marker change restart the service? How long is the outage? |

**Decision record (write into `DECISIONS.md`):** chosen level, Liquidsoap exact version, observed "continue vs restart-from-top" behavior, measured outage/latency. **Pass criteria for choosing A:** all of R1–R2 pass; T1 never cut; R4–R5 acceptable.

**Documented behavior regardless of level (to put in the ops docs):** admin changes take effect **at the next track boundary** (A/B/B′), and the list may **start again from its first track** after a reload (depending on measurement). For a restaurant loop this is acceptable; state it plainly.

**Timing buffer:** if Day 1 overruns, SPIKE-R may move to the **first 30 minutes of Day 2** (nothing on Day 2 depends on it). It **must be done before Day 3 task 3.3**.

### 13.5 Icecast design (concepts)
- Stage A: listen on `0.0.0.0:8000` temporarily (public stream); Stage B: bind `127.0.0.1:8000` and let Nginx proxy.
- Change **all** default passwords; source password is a long random value (≥ 20 chars) — important because port 8000 is public in Stage A. Stored only in `icecast.xml` and the Liquidsoap env file (root-restricted).
- Mount `/radio.mp3`; sensible `clients` and per-mount listener limits; **small burst-on-connect** (smaller burst = less lag, slightly less cushion — tune in T19).
- Admin UI (`/admin/`) never exposed through Nginx.
- Status JSON endpoint for Laravel (path to confirm on your Icecast version, A9), read from localhost.

### 13.6 Nginx stream proxy (Stage B)
Proxy `/stream` → `http://127.0.0.1:8000/radio.mp3`, buffering **off**, long read timeout, HTTP/1.1, no compression. HTTPS page + HTTP stream would be blocked as mixed content — this proxy solves it. (A10 — tested T21.)

### 13.7 Public player
`<audio controls>` with `src` taken from `RADIO_STREAM_URL`. One click needed per page load (autoplay policies) — say so in the docs. Reconnect (P1): on `error`/`stalled`/`ended`, wait with backoff (2→5→10 s), reset `src` with a cache-busting query, `play()`. A reconnecting listener joins the **live** point, not where it stopped. Mobile browsers may pause audio when the screen locks (A19) — recommend a dedicated tablet/PC with screen-sleep disabled.

### 13.8 Synchronization (Requirement 3)

| Concept | Meaning | Provided? |
|---|---|---|
| Centralized streaming | All branches pull from one source | **Yes** |
| Consistent playback sequence | Same songs in the same order | **Yes** (consequence of one source) |
| Approximate synchronization | Same song at roughly the same time (seconds apart) | **Yes**, measured in T19 |
| Perfect synchronization | Sample-accurate identical playback | **No — not claimed.** Requires timestamped, clock-synchronized playback clients |

Why devices differ: join time + Icecast burst, per-device buffering (Safari/mobile buffer more), network jitter, Bluetooth speaker delay (~100–300 ms). Minimize: single server and mount, small burst/queue, always rejoin the live edge, `preload="none"`, stable networks. **Acceptance:** same sequence; song transitions within ~10 s of each other normally; **report the measured value**.

### 13.9 Fallback architecture (Liquidsoap install or reload failure)

**Decision gates (hard time limits):**

| Gate | Condition | Action |
|---|---|---|
| **G1** | By **cumulative Day-1 hour 4**, no audible stream via Liquidsoap→Icecast | Move one rung down the install ladder below |
| **G2** | SPIKE-R: A/B/B′ all fail | Use **C** (restart-on-change via systemd path unit) — still meets all requirements |
| **G3** | Day 3 integration test T11 fails with the chosen mechanism and cannot be fixed in 60 min | Drop one rung (e.g., A → B → C) |

**Install ladder:**

| Rung | Approach | Notes |
|---|---|---|
| I-1 | Official apt repository, pinned to a 2.4.x ≥ 2.4.6 channel (the release notes show `curl -fsSL https://repo.liquidsoap.info/setup.sh | sudo sh [-s -- --channel v2.4.6]`) | **Read the setup script before running it.** After setup, confirm `apt-cache policy liquidsoap` shows candidate ≥ 2.4.6 for *your* OS release (A1). Ubuntu LTS 26.04 appears in the supported list; 24.04 binary support for 2.4.x was reported as ending after 2.4.3 — so check |
| I-2 | **Docker** official image (tag `savonet/liquidsoap:v2.4.x`) used *only* for Liquidsoap, with music/playlist/config directories mounted read-only and host networking or a published port to Icecast | Adds one tool to learn; acceptable if I-1 fails. Still systemd-managed (a unit running the container) |
| I-3 | Different OS image (the release the docs list as supported) | Only on Day 1 before anything else is built |

**Architecture fallback D (Liquidsoap unusable):** Icecast stays. Replace Liquidsoap with a **systemd-supervised ffmpeg process** that reads the playlist (as a concat list generated by `PlaylistSyncService`), encodes MP3 and publishes to Icecast; changes are applied by **restarting the ffmpeg service via the systemd path unit** (same as rung C — a few seconds of interruption). It is still *one central stream, centrally managed* and satisfies every requirement. Unverified items (A22): ffmpeg's Icecast output syntax, behavior when Icecast restarts (the service exits → systemd restarts it), and looping (loop in a small supervisor loop or let systemd restart it when the list ends). MPD with an Icecast output is another viable alternative (supports live queue edits), but adds a new tool and a TCP control protocol — only consider it if ffmpeg proves unsuitable.

**Rule:** fallback is applied **immediately at the gate** — do not spend the whole day on Liquidsoap.

---

## 14. Cloud Infrastructure (provider-independent)

### 14.1 Provider-neutral requirements checklist
Pick any provider that offers all of:

| Requirement | Minimum / check |
|---|---|
| OS image | Ubuntu LTS (26.04 preferred if offered — A1; else 24.04 with the version check) or Debian stable |
| Access | Public IPv4, root/sudo, **SSH key** login |
| Resources | 1–2 vCPU, **2 GB RAM recommended** (MySQL + PHP-FPM + Liquidsoap + Icecast + Nginx), ≥ 25 GB SSD |
| Network | Ability to open TCP 22/80/443/8000; check whether the provider has a **separate cloud firewall/security group** (it is *in addition to* UFW — a port open in UFW can still be blocked at the provider, the #1 "my stream doesn't open" cause) |
| Transfer | 128 kbps ≈ 16 KB/s ≈ 57.6 MB/h **per listener**; confirm the monthly transfer cap/egress cost |
| Billing | Hourly/monthly, no long contract; snapshots available |
| Region | Reasonably near Jordan (test latency) |
| Cost | **Verify on the provider's site on the day**; do not assume any free tier |

### 14.2 Two stages — never mix them

| | **Stage A — IP + HTTP (Days 1–3)** | **Stage B — Domain + HTTPS (end of Day 3 → final)** |
|---|---|---|
| Admin/player URL | `http://<VPS-IP>/` | `https://radio.<domain>/` |
| Stream URL (`RADIO_STREAM_URL`) | `http://<VPS-IP>:8000/radio.mp3` (direct from Icecast) | `/stream` (Nginx proxy → Icecast on localhost) |
| Mixed content? | None (everything HTTP) | None (everything HTTPS) |
| `APP_URL` / `SESSION_SECURE_COOKIE` | `http://<IP>` / **false** | `https://…` / true |
| TLS | None | Let's Encrypt via Certbot (needs a domain with a DNS A record that has propagated) |
| Purpose | Prove the system fast, run T11 | Professional final deliverable |

**Go/no-go for Stage B:** only if a domain/subdomain exists *and* its A record resolves to the VPS by **Day 3 midday**. Otherwise stay on Stage A: the submission is still valid for all P0 requirements (HTTPS is P1), and the README states this honestly. If no domain is available, a free DNS-name option may exist — **verify that Let's Encrypt will issue for it before relying on it** (A14).

### 14.3 Ports

| Port | Service | Stage A | Stage B |
|---|---|---|---|
| 22/tcp | SSH (key-only, no root login) | **Public** (restrict by source IP if possible) | Public |
| 80/tcp | Nginx | **Public** (Laravel) | Public (redirect to 443 + Certbot challenge) |
| 443/tcp | Nginx TLS | Closed | **Public** |
| 8000/tcp | Icecast | **Public — temporary** (direct stream) | **Private** (127.0.0.1 only; UFW and provider firewall closed) |
| 3306/tcp | MySQL | **Private** (127.0.0.1) | **Private** |
| PHP-FPM | Unix socket | Private | Private |
| Liquidsoap control interfaces | — | **Disabled** | **Disabled** |

UFW baseline: default deny incoming; allow only the public ports of the current stage. After Stage B go-live: remove the 8000 rule from UFW **and** the provider firewall, and verify with an external scan (T20).

### 14.4 Layout, users and permissions

```
/opt/radio/                      root-owned, NOT writable by www-data
/opt/radio/radio.liq             Liquidsoap config (NOT writable by www-data)
/opt/radio/music/                group radio, setgid, 2775 (Laravel writes MP3s)
/opt/radio/playlist/             active.m3u, active.version (group radio, setgid, 2775)
/opt/radio/fallback/             emergency.mp3 (read-only for liquidsoap)
/etc/icecast2/icecast.xml        passwords (restricted)
/var/www/radio-admin/            Laravel (web root = public/)
```
**Confirmed paths (decision):** music `/opt/radio/music/`, playlist `/opt/radio/playlist/active.m3u`, version marker `/opt/radio/playlist/active.version`, Liquidsoap config `/opt/radio/radio.liq`. Laravel gets write access **only** to `/opt/radio/music/` and `/opt/radio/playlist/` (the atomic temp-file + rename needs write access to the playlist directory), never to `/opt/radio/` itself or `radio.liq`. Laravel `.env`: `RADIO_MUSIC_PATH=/opt/radio/music`, `RADIO_PLAYLIST_PATH=/opt/radio/playlist/active.m3u`, `RADIO_VERSION_PATH=/opt/radio/playlist/active.version`.
`www-data` and `liquidsoap` both join group `radio`. Verify both directions in advance (A17): `sudo -u www-data` can write; `sudo -u liquidsoap` can read.

### 14.5 Decisions A–F (short)
- **A. Local first vs cloud first:** **VPS-first for the audio pipeline (Day 1)**; Laravel developed locally (Day 2); deploy Day 3. Fallback: WSL2/Ubuntu locally if VPS provisioning is blocked — deploy anyway on Day 3.
- **B. One VPS:** yes for MVP; split streaming when listener count, SLA or CPU contention demands it.
- **C. Sync mechanism:** **file-based**, mechanism chosen by SPIKE-R (13.4).
- **D. Stream sync:** approximate only (13.8).
- **E. Reliability:** systemd `Restart=`, enabled at boot, ordered after Icecast; no HA claimed.
- **F. Scaling:** Section 23.

### 14.6 Reliability and operations
systemd units (`Restart=always`, short `RestartSec`) for Liquidsoap (and Icecast via its own unit); logs via `journalctl -u`; Laravel log in `storage/logs`; backups (P1): `mysqldump` + `/opt/radio` + configs; unattended security updates enabled. **Do not describe this as high availability.**

---

## 15. Security Design

| Topic | Plan |
|---|---|
| Authentication | Breeze session login, hashed passwords, throttling, **registration removed** |
| Authorization | `auth` + `admin` middleware on `/admin/*`; tested with guest and non-admin (T16) |
| CSRF | `@csrf` on every form |
| Validation | Server-side Form Requests; `exists:` for IDs |
| Uploads | Extension + fileinfo MIME + size + `ffprobe` audio stream; random filenames; duplicate checksum rejected |
| Why uploads are dangerous | An executable (`.php`) or script/HTML file that the server runs or serves yields code execution or stored XSS → whitelist, rename, **store outside web root**, never serve uploads from Nginx, no PHP handler in that path |
| Deletion | Paths come only from DB values Laravel generated (no user-supplied paths → no traversal) |
| Secrets | Icecast passwords only in `icecast.xml` and `radio.env` (restricted); never in Laravel, Git, or responses; `.env` not committed; `APP_DEBUG=false` |
| Public 8000 in Stage A | Strong random source password; temporary exposure; closed in Stage B |
| HTTPS | Stage B; `Secure` cookies |
| Firewall | UFW + provider firewall; MySQL private; Liquidsoap control disabled; Icecast admin not proxied |
| Commands | No shell from user input; `ffprobe` via argument array only |
| SSH | Key-only; root login and password auth disabled |
| Repo | Private; secrets scan (`git grep`) before final push |

---

## 16. Four-Day Detailed Implementation Roadmap

**Calendar:** Day 1 = Sun 22 Nov · Day 2 = Mon 23 · Day 3 = Tue 24 · Day 4 = Wed 25 · **Thu 26 Nov = verification and submission only (≤ 30 min, no features).**

### 16.0 Recalculated hours

v1 summed to ~9 h/day with almost no slack on Day 3. Revision 2 plans **≈ 8 h per day**, work + explicit buffer:

| Day | Planned work | Buffer | Total | Notes |
|---|---|---|---|---|
| 1 | 6.6 h | 1.4 h | 8.0 h | Stream first; spike last |
| 2 | 6.5 h | 1.5 h | 8.0 h | Local Laravel only |
| 3 | 6.2 h | 1.8 h | 8.0 h | Integration + deploy + Stage B |
| 4 | 5.5 h | 2.5 h | 8.0 h | Tests, bug fixes, docs; soak result |
| Thu | 0.5 h | — | 0.5 h | Final check and submit |
| **Total** | **25.3 h** | **7.2 h** | **32.5 h** | |

**Removed or simplified vs v1:** soft deletes, delayed-file-deletion job and scheduler/cron, `stream_logs` table (replaced by cache + Laravel log), active-playlist generated-column constraint, Node/npm on the server (assets built locally), search/pagination polish, `StreamStatusController`'s extras (kept as P1), extended feature-test suite (5 tests only), drag-and-drop, restart buttons, now-playing on dashboard (kept only as P1 on player). Docs: **15 minutes of notes at the end of each day** inside the buffer, so Day 4 documentation is assembly, not discovery.

**Rules:** commit/tag at the end of each day; log AI prompts as you go; if a task exceeds its estimate by 50%, take its fallback.

---

### DAY 1 — Environment & First Working Stream *(highest-priority milestone: M1)*

**Main objective:** An audible MP3 stream from Liquidsoap through Icecast on a VPS, playable on two devices over HTTP+IP, auto-restarting. **No Laravel work today.**

**Dependencies:** SSH client, VPS account, test audio, official docs.

| # | Task | Est. |
|---|---|---|
| 1.1 | Re-read PDF; private GitHub repo; folder skeleton; `docs/DECISIONS.md` (record Laravel 13 decision, A–F) | 30 min |
| 1.2 | Provision VPS (provider-neutral checklist 14.1), SSH key, non-root sudo user, disable root/password SSH, `apt update/upgrade`, UFW (22 now; 80 and 8000 later), check provider firewall | 60 min |
| 1.3 | Install Icecast; change all default passwords (strong random source password); set mount `/radio.mp3`; start; confirm status page/JSON | 30 min |
| 1.4 | Audio: generate 6 distinguishable **30 s** MP3s (ffmpeg) + 2 licensed real MP3s (record license in `LICENSES.md`) + emergency track | 30 min |
| 1.5 | Install Liquidsoap via I-1 (read setup script; pin 2.4.x ≥ 2.4.6); `liquidsoap --version`; `liquidsoap -h playlist` and `-h output.icecast` saved to notes; 10-s encoder test (A7) | 45 min |
| 1.6 | **First stream:** `radio.liq` with a hand-written M3U (T1–T3), playlist → fallback → MP3 → Icecast; run in foreground, then listen in VLC and browser | 75 min |
| 1.7 | systemd unit for Liquidsoap (user `liquidsoap`, env file for secrets, `Restart=always`, after Icecast); enable both at boot; `kill` + reboot test | 40 min |
| 1.8 | Open 8000 in UFW **and** provider firewall; play `http://<IP>:8000/radio.mp3` on laptop + phone (mobile data) — **milestone M1** | 20 min |
| 1.9 | **SPIKE-R** (13.4) — time-boxed; may move to Day 2 morning | 45 min |
| 1.10 | Commit configs (secrets removed → `.example`); end-of-day notes; AI log | 20 min |
| — | Buffer | 84 min |

**Tools:** SSH, ffmpeg, VLC, browser DevTools, Git, official docs. **Gates:** G1 applies (hour 4).

**Expected output:** a running stream; chosen reload mechanism recorded (or SPIKE-R scheduled for Day 2); configs in Git.

**Testing checklist**
- [ ] Icecast shows a source on `/radio.mp3`
- [ ] Browser **and** VLC play it; tracks advance and loop
- [ ] Second device (other network) plays it over HTTP+IP
- [ ] Killing Liquidsoap → returns automatically; reboot → both services return
- [ ] MySQL not installed yet / 3306 not exposed; no other ports public except 22/80/8000
- [ ] T00 (SPIKE-R) results recorded

**Risks & fallbacks**

| Risk | Fallback |
|---|---|
| Liquidsoap not available for the image | I-1 → I-2 (Docker) → I-3 (other image) at **G1**; then fallback D |
| Provider firewall blocks 8000 | Open it in the provider panel; test from phone on mobile data |
| Stutter/encoder failure | Check `%mp3` support (A7), CPU, bitrate |
| VPS creation delayed | WSL2 locally for Day 1; deploy on Day 3 |
| Reload spike inconclusive | Take rung C (still compliant) and move on |

**Definition of Done (Day 1):** M1 reached (public HTTP stream, 2 devices); services auto-start; SPIKE-R done or scheduled for Day 2 morning; nothing of Laravel started.

---

### DAY 2 — Laravel Backend, Database & Admin (local)

**Main objective:** Admin can log in and manage songs, playlists and order locally. Streaming integration is Day 3.

**Dependencies:** Local PHP ≥ 8.3, Composer, MySQL, Node LTS; Day 1 sample audio. (If SPIKE-R slipped: do it first, 30 min.)

| # | Task | Est. |
|---|---|---|
| 2.1 | Create Laravel 13 project; configure MySQL (utf8mb4); install Breeze (Blade); build assets; **30-min limit → Laravel 12 fallback** | 40 min |
| 2.2 | Migrations (users flag, songs, playlists, playlist_song), models/relationships, seeder for admin (env password) | 45 min |
| 2.3 | Remove registration + profile-delete; `admin` middleware on `/admin/*`; verify guest/non-admin blocked | 30 min |
| 2.4 | Songs: upload (validation, random name, checksum, ffprobe duration optional locally), list, edit, toggle, delete (rows → file) | 100 min |
| 2.5 | Playlists: CRUD, add/remove songs, move up/down, activate (transaction) | 100 min |
| 2.6 | Shared admin layout, nav, flash messages, mobile-friendly tables | 20 min |
| 2.7 | 5 feature tests (guest blocked, non-admin blocked, invalid upload rejected, duplicate rejected, activate-one-only) + manual QA | 35 min |
| 2.8 | Notes, commit/tag `day2` | 15 min |
| — | Buffer | 90 min |

**Tools:** VS Code, Composer, npm, Artisan, MySQL client, DevTools, Git.
**Expected output:** local admin app; migrations; tests; tag.

**Testing checklist (Day 2):** guest/non-admin denied (T16); valid MP3 accepted; `.txt`, renamed-extension, empty, oversize rejected (T15); duplicate rejected (T23); edit/toggle/delete; playlist create/edit/delete; add/remove/reorder persists; exactly one active playlist; Arabic title displays correctly; usable at phone width.

**Risks & fallbacks:** Breeze/composer conflict → Laravel 12; upload-limit mismatches → align `upload_max_filesize`, `post_max_size` early; ffprobe missing locally → duration "unknown"; behind schedule → cut UI polish and tests 4–5, keep CRUD + order + activate.

**Definition of Done (Day 2):** all P0 admin functions work locally; tests pass; no streaming integration yet.

---

### DAY 3 — Integration, Deployment and Critical Test

**Main objective:** Deploy; prove that changing the active playlist in Laravel changes the real live stream (T11); move to Stage B if possible.

**Dependencies:** Day 1 stream; Day 2 app; mechanism chosen; domain (optional) with DNS propagated.

| # | Task | Est. |
|---|---|---|
| 3.1 | `PlaylistSyncService`: active playlist → enabled + existing songs → temp file + rename `active.m3u`; bump `active.version`; cache last-sync; hook into every content change; `radio:sync` command | 60 min |
| 3.2 | Deploy Laravel on VPS: Nginx, PHP-FPM + extensions, MySQL (localhost-only), Composer install `--no-dev`, production `.env` (Stage A values), key, migrate, seed; copy built assets; shared-group permissions; Nginx/PHP upload limits | 105 min |
| 3.3 | Point Liquidsoap at the managed `active.m3u` using the SPIKE-R mechanism; restart service | 40 min |
| 3.4 | **Critical integration test T11 (E2E-1) on Stage A** — Section 17.2 | 45 min |
| 3.5 | Stream status service + dashboard panel; public player page with reconnect JS (P1 now-playing only if time) | 60 min |
| 3.6 | **Stage B** (if go): DNS check, Certbot, redirect, Nginx `/stream` proxy, Icecast to localhost, close 8000 (UFW + provider), update `.env`; re-run T11 quickly; start the soak test (T22) | 60 min |
| 3.7 | Notes, commit/tag `day3`, VPS snapshot | 10 min |
| — | Buffer | 108 min |

**Expected output:** public admin + player + stream; T11 evidence; Stage B live or consciously deferred.

**Testing checklist (Day 3):** M3U content matches DB after each change type; T11 passes (both devices); disabled/removed songs skipped; empty playlist → fallback (T08); dashboard shows Icecast up/down; reboot VPS → all services back (T14); only intended ports public (T20); HTTPS/no mixed content if Stage B (T21).

**Risks & fallbacks**

| Risk | Fallback |
|---|---|
| Reload unreliable in production | G3: drop one rung (A→B→C) |
| PHP/Liquidsoap permission mismatch | Shared `radio` group, setgid; test both users |
| Nginx proxy stutters | Keep Stage A direct stream as the demo URL; document |
| DNS/Certbot problem | Stay on Stage A (HTTPS is P1) |
| Late | Defer player polish, status panel, Stage B. **Never defer** sync, deployment, T11 |

**Definition of Done (Day 3):** public Stage A (or B) system where a Laravel playlist change alters the live stream, proven by T11 on two devices.

---

### DAY 4 — Testing, Reliability, Documentation

**Main objective:** Evidence-backed testing, bug fixes, complete documentation, rehearsed demo.

| # | Task | Est. |
|---|---|---|
| 4.1 | Full test matrix (Section 17) on ≥ 2 real devices; record results honestly | 90 min |
| 4.2 | Reliability tests: Liquidsoap/Icecast restart, `kill -9`, reboot, network drop, Laravel stopped; **check soak-test result (T22)** | 60 min |
| 4.3 | Fix critical bugs (priority: audio > sync > security > UI); feature freeze after this | 60 min |
| 4.4 | Documentation assembly: README, ARCHITECTURE, DEPLOYMENT, OPERATIONS, TECHNICAL_OVERVIEW, TEST_RESULTS, AI_USAGE, CHALLENGES, LICENSES, Arabic summary | 90 min |
| 4.5 | Screenshots (redact secrets), demo script rehearsal, backup screen recording | 30 min |
| — | Buffer | 150 min |
| Thu AM | Re-verify public URL from an outside network; submit | 30 min |

**Expected output:** filled test results; docs; tag `v1.0-submission`.

**Testing checklist:** all rows T00–T23; plus fresh-browser load, mid-song refresh, secrets scan, public URL tested from a network other than the VPS/home.

**Risks & fallbacks:** late critical bug → roll back to `day3` tag; docs time pressure → ops + architecture + AI usage first; provider issue → snapshot + recorded demo.

**Definition of Done (Day 4):** results table filled (including failures and fixes), all deliverables present and consistent with what was built, demo rehearsed, soak result recorded.

**Demo script (≈ 5 min):** 1) open the public URL on laptop → Play; 2) open on phone (mobile data) → same song; 3) activate a different playlist in admin → show both devices change at the next track boundary (T11); 4) show dashboard status (2 listeners); 5) restart Liquidsoap briefly and show recovery; 6) explain architecture and honest sync limits.

---

## 17. Testing Strategy

### 17.1 Matrix (IDs are used by the traceability matrix)

| ID | Test | How | Confirm success |
|---|---|---|---|
| T00 | **SPIKE-R reload spike** (Day 1) | Protocol in 13.4 | Chosen mechanism recorded with evidence |
| T01 | Open radio URL | Desktop + phone | Player loads, no console errors |
| T02 | Start playback | Press Play | Audio within seconds; long-lived stream request in DevTools |
| T03 | Open on second device | Different device/network | Same song; Icecast/dashboard shows 2 listeners |
| T04 | Add new song | Upload → add to active playlist | Appears in M3U; plays in a later rotation |
| T05 | Change order | Reorder | M3U updated; later sequence follows; current track uncut |
| T06 | Disable song | Toggle off | Removed from M3U; skipped |
| T07 | Missing file | Remove a file on disk (test copy) | Skipped; stream continues |
| T08 | Empty playlist | Empty the active playlist | Emergency track plays; recovery when refilled |
| T09 | Disconnect one listener | Close tab / airplane mode | Others unaffected |
| T10 | Reconnect listener | Restore/refresh | Rejoins the **live** point |
| **T11** | **CRITICAL E2E-1: Laravel activation changes the live stream** | See 17.2 | See 17.2 |
| T12 | Restart Liquidsoap | `systemctl restart` + `kill -9` | Recovers; outage time recorded |
| T13 | Restart Icecast | `systemctl restart` | Liquidsoap reconnects; outage recorded |
| T14 | Reboot VPS | `reboot` | All services active without manual action |
| T15 | Invalid upload | `.txt`, renamed `.php`, empty, oversize | Rejected; nothing stored |
| T16 | Unauthorized access | Guest and non-admin to `/admin/*` | Redirect/403 |
| T17 | Laravel down, stream up | Stop PHP-FPM | Audio unaffected |
| T18 | Concurrent listeners | 3–5 real devices (+ optional VLC clients) | Count correct; CPU/bandwidth sane |
| T19 | Sync measurement | Two devices at a track boundary | Measured offset in seconds recorded |
| T20 | Port exposure | External scan | Only the current stage's public ports open |
| T21 | HTTPS / mixed content (Stage B) | Load over HTTPS | Valid cert; stream plays; no mixed-content block |
| T22 | Soak test | Leave playing ≥ 12 h (overnight from Day 3) | No dropouts needing intervention; log result |
| T23 | Duplicate/large upload | Same file twice; ~10 MB file | Duplicate rejected; large accepted |

### 17.2 Critical Integration Test T11 (E2E-1) — "Changing the active playlist in Laravel updates the live stream"

**Purpose:** Prove the end-to-end control-to-data-plane path on the real server with real devices. This is the one test that proves requirement R5 (central control) and R3/R7 together.

**Preparation**
- Six 30-second tracks T1…T6, each clearly announcing its number.
- Playlist A = [T1, T2, T3]; Playlist B = [T6, T5, T4]; both created in Laravel; **A active**.
- Device 1 = laptop (browser); Device 2 = phone on mobile data (browser). Optionally Device 3 = VLC.
- Terminal on the VPS with `journalctl -u radio-liquidsoap -f` and `watch cat /opt/radio/playlist/active.m3u`; stopwatch.

**Steps and expected observations**

| Step | Action | Expected / record |
|---|---|---|
| 1 | Both devices press Play | Both hear the same track from A (e.g., T2); record both devices' track and clock times; dashboard/Icecast shows **2 listeners** |
| 2 | While a track is mid-play (≥ 10 s remaining), in Laravel **activate Playlist B** (note time **t0**) | `active.m3u` now contains B's paths (within ~1 s); Laravel shows sync "success" |
| 3 | Observe Liquidsoap log | A reload event appears (mechanism A/B/B′), or a restart (mechanism C) |
| 4 | Observe both devices **without touching them** | **The current track finishes uncut** (A/B/B′); the next track is from B's set (T6/T5/T4) — per the behavior measured in SPIKE-R (restart-from-top or continue), **which must match what T00 recorded** |
| 5 | Record the time each device switches to the new playlist's track | Devices switch within the measured sync tolerance (target ≤ ~10 s of each other) |
| 6 | Check connections | **Neither device had to reconnect or reload** (no new stream request in DevTools; Icecast listener count still 2) — *except* with mechanism C, where a brief reconnect is expected and recorded |
| 7 | Switch back to A (t1), repeat steps 2–6 | Works repeatedly (not just once — guards against the "lost watch after first replace" bug) |
| 8 | Reorder within the active playlist (T-A: move T3 first) and disable one song | Order change/skip reflected at the next boundary |
| 9 | Stop PHP-FPM during playback | Audio continues (control-plane independence) |
| 10 | Remove the file of a future track | Skipped; stream continues |

**Pass criteria**
1. Both devices play the same sequence from the **new** playlist after the activation, with **no manual action** on the devices (except mechanism C reconnect).
2. The change reaches the stream within **one track boundary + ≤ 30 s** (mechanism A/B′) or **≤ one reload interval + one track** (mechanism B).
3. The current song is not cut (A/B/B′).
4. Steps 2–6 pass **at least twice in a row** (A→B→A).
5. Measured inter-device offset recorded (T19).

**Evidence to keep:** timestamped table of device observations; log excerpts (`journalctl`, `active.m3u` before/after); screen recording of both devices; screenshots of the Laravel activation and Icecast listeners. Run it **on Stage A (Day 3), after Stage B go-live (Day 3, quick), and in the full Day 4 pass**.

**If it fails:** apply G3 (drop one rung), re-run. Record the failure and fix in `CHALLENGES.md` — do not hide it.

---

## 18. Acceptance Criteria

**Must pass (P0):**
- Public URL loads a player that plays audio on ≥ 2 devices; both hear the same sequence from one stream.
- **T11 passes** (Laravel playlist activation changes the live stream; both devices keep receiving the same stream).
- Continuous operation validated by T22 (record real result).
- Admin can upload, edit, disable, delete songs; create, order, activate playlists.
- Invalid uploads rejected; admin protected.
- Reload behavior (continue vs restart-from-top; boundary timing) **documented as measured**.
- Synchronization claim stays honest, with measured offset.
- Cloud-hosted and publicly reachable; all required documents delivered.

**Should pass (P1):** HTTPS (Stage B), reconnect, auto-restart verified (T12–T14), dashboard status.

**Not required (P2):** analytics, multi-role admin, per-branch management, enterprise infrastructure.

---

## 19. Risk Analysis and Fallback Plans

| # | Risk | Likelihood | Impact | Mitigation / fallback |
|---|---|---|---|---|
| R1 | Liquidsoap learning curve / syntax | High | High | Day 1 dedicated; confirm names with `-h`; G1 at hour 4 |
| R2 | Liquidsoap package unavailable for the OS image | Medium | High | I-1 → I-2 Docker → I-3 other image → fallback D |
| R3 | Reload does not trigger / watch lost after first replace (pre-2.4.6 bug class) | Medium | High | Require ≥ 2.4.6; SPIKE-R with ≥ 3 consecutive replaces; ladder A→B→B′→C |
| R4 | Periodic reload restarts the list | Medium | Medium | Measure in R6; prefer A or B′ |
| R5 | Reload restarts from top, surprising admins | High | Low | Document; accept |
| R6 | Provider/cloud firewall blocks ports | High | Medium | Check both firewalls; test from mobile data |
| R7 | VPS or domain delay | Medium | Medium | WSL2 fallback; Stage A is a valid deliverable |
| R8 | Permissions between `www-data` and `liquidsoap` | High | Medium | Shared group + setgid; test both users |
| R9 | Nginx proxy stutter (Stage B) | Medium | Medium | Buffering off; fall back to Stage A direct URL |
| R10 | Autoplay/mobile screen-lock behavior | High | Low | Visible Play button; document; dedicated device |
| R11 | Seen as "not synchronized" | High | Medium | Explain, measure (T19), minimize burst |
| R12 | Breeze/Laravel 13 install problem | Low | Medium | 30-min limit → Laravel 12 |
| R13 | Overbuilding UI | High | High | Priority tags; stop UI work after Day 2 |
| R14 | Music licensing | Medium | High | Test/licensed tracks only; `LICENSES.md` |
| R15 | Secrets in Git | Medium | High | `.gitignore`, `.example` files, `git grep` scan |
| R16 | Single VPS failure during evaluation | Low | High | Snapshot; verify Thursday morning; recorded demo |

**Cut order if short on time:** now-playing → dashboard extras → reconnect polish → Stage B (HTTPS) → test tail. **Never cut:** the stream, systemd, public reachability, T11, documentation.

---

## 20. AI Tools Usage Plan

**Honesty rule:** `docs/AI_USAGE.md` holds only **real** prompts and decisions. You must be able to explain every line (second interview).

| Date/time | Tool | Task | Prompt (real) | Output summary | How verified | Changed/rejected |
|---|---|---|---|---|---|---|

**Claude — architecture/planning.** Provide requirements and constraints. *Example:* "Here is my file-based playlist sync. List failure modes where an update could cut the current track or serve a half-written file, and how to detect each on a VPS." Verify by reproducing on the server; never accept untested firewall/systemd/permission advice.

**ChatGPT — explanations/debugging.** Provide exact error text and versions (`liquidsoap --version`, OS release). *Example:* "Liquidsoap 2.4.x fails with <error>; config below (secrets removed). Explain the cause and minimal fix and cite the doc." Verify against the docs for **your** version; old 1.x tutorials have different syntax — never accept untested Liquidsoap/Icecast snippets.

**Claude Code / coding assistant.** Provide your schema and rules and forbid extra packages. *Example:* "Given this schema, write a Form Request and a transaction-based reorder method; no new packages." Read every line; run tests; try to break validation; never accept untested upload handling, auth, `Process` use or file deletion.

**Tests/docs.** *Example:* "Turn these notes into an operations guide; don't add steps I didn't perform." Run documented commands once from scratch; never accept invented results.

Habits: record the AI's **wrong** answers and how you caught them — that is evidence of verification skill; cite official docs.

---

## 21. Documentation and Submission Checklist

### 21.1 Deliverables

| # | Deliverable | Location | Done |
|---|---|---|---|
| 1 | Public radio URL | README top | ☐ |
| 2 | Laravel source | private GitHub | ☐ |
| 3 | Streaming config (secrets removed) | `deploy/` | ☐ |
| 4 | DB schema/ERD | `docs/DATABASE.md` | ☐ |
| 5 | Architecture diagram | `docs/ARCHITECTURE.md` | ☐ |
| 6 | Technical explanation | `docs/TECHNICAL_OVERVIEW.md` | ☐ |
| 7 | Cloud deployment | `docs/DEPLOYMENT.md` | ☐ |
| 8 | Admin operating instructions | `docs/OPERATIONS.md` | ☐ |
| 9 | AI tools and prompts | `docs/AI_USAGE.md` | ☐ |
| 10 | Challenges/solutions | `docs/CHALLENGES.md` | ☐ |
| 11 | Test results (incl. T00, T11 evidence) | `docs/TEST_RESULTS.md` | ☐ |
| 12 | Screenshots | `docs/screenshots/` | ☐ |
| 13 | Music licenses | `docs/LICENSES.md` | ☐ |

### 21.2 Repo structure and README outline

```
cdr-radio/
├── README.md
├── app/ resources/ routes/ database/ …        # Laravel
├── deploy/ (icecast, liquidsoap, systemd, nginx — *.example for secrets)
├── docs/ (the files above) and docs/screenshots/
└── .env.example
```
README: title/status/**public URL**/demo credentials; Arabic + English summary; features; architecture + control/data plane; stack with **versions actually used**; synchronization (measured); local setup; deployment summary; operations summary; testing summary (link T11); security; AI usage; known limitations (single VPS, approximate sync, reload behavior, Stage A/B status); ownership note.

### 21.3 Requirement → task → test traceability

| Req | Official requirement | Implementation tasks | Verification tests | Deliverable |
|---|---|---|---|---|
| R1 | Direct radio link, multi-device | 1.6, 1.8, 3.5, 3.6 | T01, T02, T03, T21 | S1 URL |
| R2 | One central stream | 1.6, 3.3 | T03, T11, T18 | S3 architecture |
| R3 | Same songs, same period, minimal delay | 1.3 (burst), 1.6, 3.3 | T03, T11, T19 | S2 sync explanation |
| R4 | Continuity, no manual intervention | 1.7, 3.3, 3.6 | T12, T13, T14, T17, T22 | S5 operations |
| R5 | Central content management | 2.4, 2.5, 3.1, 3.5 | T04–T08, T11, T15, T16, T23 | S5 operations |
| R6 | Cloud hosting + branch connectivity | 1.2, 3.2, 3.6 | T14, T20, T21 | S3 cloud architecture |
| R7 | Working link on ≥ 2 devices | 1.8, 3.4, 4.1, 4.5 | T03, T11, T19 | Demo + screenshots |
| S2 | Short technical explanation | 4.4 | Review against built system | TECHNICAL_OVERVIEW |
| S3 | Cloud architecture | 4.4 | Matches `deploy/` configs | ARCHITECTURE/DEPLOYMENT |
| S4 | AI documentation | continuous; 4.4 | Prompts match real work | AI_USAGE |
| S5 | Operation & central control | 4.4 | Follow the guide from scratch once | OPERATIONS |
| S6 | Challenges and solutions | continuous; 4.4 | Includes real failures | CHALLENGES |
| N1 | Idea ownership | 1.1, 4.4 | Private repo; README note | README |
| N5 | Licensed/test music | 1.4 | `LICENSES.md` complete | LICENSES |
| Eval | Explainability | All; 4.5 | Demo rehearsal; you can explain each file | — |

### 21.4 Assumptions register (verify before relying on them)

| # | Assumption | Why it matters | When / how verified | If false |
|---|---|---|---|---|
| A1 | Liquidsoap ≥ 2.4.6 installs on the chosen OS image via the official repo | Rename-safe watch requires ≥ 2.4.6 | Day 1 task 1.5: `apt-cache policy`, `--version` | I-2 Docker / I-3 other image / D |
| A2 | `reload_mode="watch"` reloads on **repeated** atomic replace | Core of mechanism A | SPIKE-R R1–R2 | B → B′ → C |
| A3 | Behavior after reload (continue vs restart from top; current track uncut) | User-visible behavior, T11 expectation | SPIKE-R R1 | Document; adjust expectations |
| A4 | Installed build exposes the parameters/methods assumed (`mode`, `loop`, `reload_mode`, `reload()`, `check_next`) | Config correctness | `liquidsoap -h playlist` and docs for the installed version | Adapt config |
| A5 | Missing/unreadable file is skipped | Reliability | SPIKE-R R5 / T07 | Add pre-check hook |
| A6 | Empty M3U triggers the fallback track | Continuity | SPIKE-R R4 / T08 | Adjust fallback wiring |
| A7 | MP3 encoder available in the build; `output.icecast` reconnects after Icecast restart | Core + recovery | Task 1.5 test; T13 | Different encoder/build; restart order |
| A8 | Installed Icecast version/options (burst, bind) | Config; 2.4.4 support ends 2026-12-31 | Task 1.3 | Note in docs; adapt |
| A9 | Icecast status JSON path/availability from localhost | Dashboard (P1) | Task 3.5 | Parse alternative status endpoint |
| A10 | Nginx proxy of the stream is stable | Stage B | Task 3.6 / T21 | Stay on Stage A direct URL |
| A11 | PHP ≥ 8.3 and required extensions on the image | Laravel 13 | `php -v`, `php -m` | Install from distro; else Laravel 12 |
| A12 | Breeze 2.4.x Blade installs cleanly on Laravel 13 | Day 2 speed | Task 2.1 | 30-min limit → Laravel 12 or minimal custom login |
| A13 | MySQL version/utf8mb4 OK | Arabic titles | Task 2.2 | — |
| A14 | Domain/DNS available; Let's Encrypt issues for it | Stage B | Day 1–3 (start DNS early) | Stay on Stage A |
| A15 | Provider allows needed ports; adequate transfer | Public access | Task 1.2/1.8 | Change provider settings |
| A16 | Demo music is licensed/test content | PDF note 5 | Task 1.4 | Replace tracks |
| A17 | Shared-group permissions work for both service users | Sync + playback | Task 3.2 (`sudo -u` tests) | Adjust modes |
| A18 | Browser autoplay requires one click | UX | T01–T02 | Document |
| A19 | Mobile/locked-screen playback may stop | Branch devices | T09/T10 on phone | Recommend dedicated tablet/PC |
| A20 | Burst/latency values acceptable (~≤ 10 s skew) | R3 | T19 | Tune burst, document |
| A21 | systemd path unit fires on marker change | Mechanism C | SPIKE-R R7 | Different marker/poll |
| A22 | ffmpeg can publish to Icecast and be supervised | Fallback D | Only if G1/G2 leads there | MPD alternative |

---

## 22. Deployment and Operations Guide

*(Seed for `docs/OPERATIONS.md`; names follow what you create on Day 1.)*

| Action | Approach |
|---|---|
| Start | Automatic on boot; manual order: Icecast → Liquidsoap → PHP-FPM/Nginx/MySQL |
| Status | `systemctl status <svc>`, `ss -tlnp`, dashboard panel, public URL |
| Restart | `sudo systemctl restart <svc>`: **Liquidsoap/Icecast restarts interrupt listeners for seconds; Laravel components do not** |
| Stop safely | Warn branches; stop Liquidsoap, then Icecast |
| Logs | `journalctl -u <svc> -f`, Nginx logs, `storage/logs`, dashboard last-sync |
| Add songs | Admin → Songs → Upload → add to playlist → confirm sync success |
| Change order / activate | Admin → Playlists; applies at the next track boundary (may start from the first track — per T00) |
| Force re-sync | `php artisan radio:sync` |

**Troubleshooting**

| Symptom | Likely cause | Checks |
|---|---|---|
| Silent, status offline | Liquidsoap/Icecast down | `systemctl status`, logs |
| Edit doesn't reach stream | Sync failed / reload mechanism not triggering | Dashboard last-sync, `active.m3u` contents/permissions, Liquidsoap log, `radio:sync`; fall to next ladder rung |
| Stream not reachable from outside | Provider firewall/UFW | Check both; test from mobile data |
| Upload 413/422 | Limits | Nginx `client_max_body_size`, PHP limits |
| 502 | PHP-FPM down | `systemctl status php*-fpm` |
| Stutter | Network/CPU/Nginx buffering | `top`, proxy settings |
| Silent on one device | Autoplay/blocked network | Press Play; try VLC |
| Services missing after reboot | Not enabled | `systemctl is-enabled` |

Backups: nightly `mysqldump` + `/opt/radio` + configs, copied off-server; document restore order (DB → files → configs → services).

---

## 23. Scaling Strategy (Decision F)

Rule of thumb: MP3 128 kbps ≈ 0.128 Mbps ≈ 57.6 MB/h per listener.

| Scale | Listeners* | Outbound | Changes |
|---|---|---|---|
| 10 branches | ~10–30 | ~1.3–3.8 Mbps | Same VPS; add backups and uptime checks |
| 50 branches | ~50–150 | ~6.4–19 Mbps | Separate streaming VPS from Laravel; alerts; consider a standby |
| 100 branches | ~100–300+ | ~13–38+ Mbps (≈ 5.8 GB/h at 100 listeners) | Dedicated streaming server, Icecast relays or CDN in front of one origin, separate DB/admin, monitoring, redundancy |

\*Several devices per branch increase the count. Later: failover mount, day-parting schedules, listener stats; tighter synchronization needs a different (clock-synchronized) playback design — a redesign, out of scope.

---

## 24. Official Documentation and References

| Topic | Link |
|---|---|
| Icecast docs / download / news | https://icecast.org/docs/ · https://icecast.org/download · https://icecast.org/news/ |
| Liquidsoap docs | https://www.liquidsoap.info/doc.html |
| Liquidsoap 2.4.6 release notes (watch fix, apt repo) | https://github.com/savonet/liquidsoap/releases/tag/v2.4.6 |
| Liquidsoap package repository | https://repo.liquidsoap.info |
| Liquidsoap migration notes (2.3→2.4, `check_next`) | https://www.liquidsoap.info/doc-2.4.3/migrating.html |
| Laravel 13 release notes | https://laravel.com/docs/13.x/releases |
| Laravel 13 docs (validation, filesystem, auth) | https://laravel.com/docs/13.x |
| Laravel Breeze (Packagist, version constraints) | https://packagist.org/packages/laravel/breeze |
| PHP supported versions | https://www.php.net/supported-versions.php |
| MySQL | https://dev.mysql.com/doc/ |
| Ubuntu Server | https://documentation.ubuntu.com/server/ |
| Nginx | https://nginx.org/en/docs/ |
| systemd (incl. `systemd.path`) | https://www.freedesktop.org/software/systemd/man/latest/ |
| Let's Encrypt / Certbot | https://letsencrypt.org/docs/ · https://certbot.eff.org/ |
| UFW | https://help.ubuntu.com/community/UFW |
| FFmpeg | https://ffmpeg.org/documentation.html |
| Composer / Node.js / Tailwind | https://getcomposer.org/doc/ · https://nodejs.org/en/docs · https://tailwindcss.com/docs |
| HTML audio (MDN) | https://developer.mozilla.org/en-US/docs/Web/HTML/Element/audio |

---

## 25. Final Definition of Done

- [ ] A public URL opens a working player; the direct stream URL plays in VLC.
- [ ] ≥ 2 devices received the same live stream; measured offset (T19) is documented.
- [ ] **T11 passed**: activating a different playlist in Laravel changed the live stream on both devices without manual action on them (except a recorded reconnect if mechanism C was used).
- [ ] The reload mechanism (A/B/B′/C/D) is **chosen by evidence (T00)** and documented with the observed behavior.
- [ ] Stream is produced by Liquidsoap (or documented fallback D) and distributed by Icecast, never by Laravel.
- [ ] Admin can upload, edit, disable, delete songs; create, order and activate playlists.
- [ ] Empty/missing-file cases don't kill playback (T07, T08).
- [ ] Restart and reboot tests pass; services auto-start (T12–T14); soak result recorded (T22).
- [ ] Stage status stated honestly: Stage B HTTPS live, or Stage A (HTTP+IP) with the reason.
- [ ] Only intended ports are public (T20); no secrets in Git or browser output.
- [ ] Unauthorized access and invalid uploads rejected (T15, T16).
- [ ] All 13 deliverables complete and consistent with what was built; traceability matrix (21.3) fully ticked.
- [ ] AI log contains real prompts, verification and corrections.
- [ ] Thursday 26 Nov: public URL re-verified from outside your network, then submitted.

### Appendix — Priorities

| Priority | Features |
|---|---|
| P0 | Stream, public URL, multi-listener, continuous playback, song CRUD, playlist CRUD/order/activate, fallback track, cloud access, 2-device demo, **T11**, documentation |
| P1 | Reconnect, status panel, last-sync display, HTTPS (Stage B), better errors, now-playing |
| P2 | Drag-and-drop, analytics, multi-role admin, per-branch management, reporting, enterprise infrastructure |
