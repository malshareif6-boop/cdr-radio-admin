# CDR Group Internet Radio --- Day 1 + Day 2 Progress Work Log

**Date:** 23 November 2026\
**Server:** Ubuntu VPS --- `167.114.120.41`\
**Linux user:** `ubuntu`\
**Phase:** Day 1 completed; Day 2 partially completed --- VPS/radio infrastructure and Laravel admin panel

## 1. Day 1 objective

Bring a central internet-radio stream online using Liquidsoap for
playlist/audio automation and Icecast for distribution to listeners.
Verify public access, multiple listeners, service startup, and baseline
server security. Laravel was not deployed on Day 1.

## 2. Implemented architecture and paths

  Component                     Implemented value
  ----------------------------- ----------------------------------------------
  Icecast service               `icecast2`
  Icecast port                  `8000/TCP`
  Stream mount                  `/radio`
  Public stream                 `http://167.114.120.41:8000/radio`
  Icecast status                `http://167.114.120.41:8000/status-json.xsl`
  Liquidsoap executable         `/usr/bin/liquidsoap`
  Liquidsoap config             `/opt/radio/radio.liq`
  Playlist                      `/opt/radio/playlist.m3u`
  Music directory               `/opt/radio/music/`
  Observed Liquidsoap version   `2.4.6`
  Observed Icecast version      `2.4.4`

**Plan deviation:** The implemented mount is `/radio`; the earlier
project plan specified `/radio.mp3`. Keep this documented or
deliberately align it later.

## 3. Playlist and audio files

The active M3U playlist contains:

``` text
/opt/radio/music/test4-converted.mp3
/opt/radio/music/test3-converted.mp3
/opt/radio/music/test2-converted.mp3
/opt/radio/music/test-converted.mp3
```

Six MP3 files were present in `/opt/radio/music/`: -
`test-converted.mp3` - `test.mp3` - `test2-converted.mp3` -
`test2.mp3` - `test3-converted.mp3` - `test4-converted.mp3`

A read-permission test was run as the `liquidsoap` account for every MP3
file. All six returned `OK`. Liquidsoap logs also showed the playlist
entries being prepared and decoded.

## 4. Liquidsoap dedicated service account

The systemd service was changed from running as `ubuntu` to running as
the dedicated `liquidsoap` user.

Relevant unit settings:

``` ini
[Service]
Type=simple
User=liquidsoap
ExecStart=/usr/bin/liquidsoap /opt/radio/radio.liq
Restart=always
RestartSec=5
```

Unit path: `/etc/systemd/system/liquidsoap.service`

The unit was verified with `systemd-analyze verify`, systemd was
reloaded, and Liquidsoap was restarted successfully. The effective
`User=liquidsoap` setting was checked.

The config contains the Icecast source credential, so it was not made
world-readable. Its intended permissions were set to:

``` text
owner: ubuntu
group: liquidsoap
mode: 640
```

Commands used:

``` bash
sudo chown ubuntu:liquidsoap /opt/radio/radio.liq
sudo chmod 640 /opt/radio/radio.liq
```

The service account was verified able to read the config, playlist, and
audio files. A backup of the prior unit was created at
`/etc/systemd/system/liquidsoap.service.bak`.

## 5. Public stream verification

From Windows PowerShell, the public stream was tested with a GET
request:

``` powershell
curl.exe -v --max-time 8 http://167.114.120.41:8000/radio -o NUL
```

Observed: - HTTP `200 OK` - `Content-Type: audio/mpeg` - 128 kbps - 44.1
kHz - 2 channels (stereo)

The curl command timed out after eight seconds because a live stream
continues sending data; audio data had been received. An earlier HEAD
request (`curl.exe -I`) returned `400 Bad Request`, but the subsequent
GET returned `200 OK`; the HEAD result was not treated as a stream
failure.

## 6. Multiple listeners

The stream was opened on more than one device, including a laptop and a
phone using mobile data. Icecast's status endpoint later reported:

``` json
{
  "bitrate": 128,
  "channels": 2,
  "listener_peak": 4,
  "listeners": 3,
  "samplerate": 44100,
  "server_name": "CDR Group Radio",
  "server_type": "audio/mpeg"
}
```

This confirms three current listener connections and a peak of four at
the time of that check. It does not establish that all three connections
belonged to the two test devices, and it does not prove
millisecond-level synchronization.

## 7. Playlist hot reload (SPIKE-R)

A playlist reload test was completed earlier: - The playlist was updated
through a temporary file followed by atomic replacement (`.tmp` then
`mv`). - Liquidsoap logs showed the playlist being reloaded. - The
currently playing track was not forcibly interrupted. - The new order
took effect on a subsequent track.

This validates the basic playlist-reordering behavior needed for a later
admin-panel integration.

## 8. Automatic startup and reboot

Both `icecast2` and `liquidsoap` were configured as enabled services.
Earlier restart and VPS reboot checks were reported as successful, with
the stream working again afterward.

## 9. UFW firewall

UFW was initially inactive, then enabled with a default-deny incoming
policy:

``` bash
sudo ufw allow 22/tcp
sudo ufw allow 8000/tcp
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw enable
```

Observed policy: - UFW active. - Incoming: deny by default. - Outgoing:
allow by default. - TCP 22 allowed for SSH. - TCP 8000 allowed for
public Icecast streaming.

Ports 80/443 had not yet been opened for the future web application.
MySQL 3306 was not exposed publicly.

## 10. SSH hardening

An ED25519 key pair was generated on Windows. The public key was
installed for the `ubuntu` account in `~/.ssh/authorized_keys`.
Permissions were set to `700` for `~/.ssh` and `600` for
`authorized_keys`. A fresh PowerShell SSH session using the key
succeeded.

A dedicated SSH config file was created:

`/etc/ssh/sshd_config.d/00-cdr-security.conf`

It contains:

``` text
PermitRootLogin no
PubkeyAuthentication yes
PasswordAuthentication no
```

Effective settings were verified with `sshd -T`:

``` text
permitrootlogin no
pubkeyauthentication yes
passwordauthentication no
```

`sudo sshd -t` passed, SSH was safely reloaded, and a new SSH connection
succeeded.

**Credential safety:** Never share the private SSH key or Icecast
source/admin passwords. Do not put secrets in project documentation.

## 11. Logs and warnings

Logs were checked with:

``` bash
sudo journalctl -u liquidsoap -n 40 --no-pager
sudo journalctl -u liquidsoap --since "2026-11-23 09:04:00" --no-pager | grep -iE 'error|failed|fatal|warning'
```

Two parser messages appeared at startup:

``` text
Error while parsing XML playlist: xml error: expected root element
Error while parsing SCPLS playlist: Not_found
```

The active playlist is plain M3U, and Liquidsoap subsequently prepared
and decoded the listed MP3 files. The messages have not been
conclusively diagnosed. They may be alternate-format parser attempts,
but that explanation is not confirmed; do not mark them as fixed without
further verification.

FFmpeg also logged:

``` text
Could not update timestamps for skipped samples.
Could not update timestamps for discarded samples.
```

The logs showed decoding and playlist progression, with no confirmed
service failure corresponding to these messages. Their audible effect
has not been conclusively assessed.

The MP3 inputs were observed as 48 kHz mono, while the outgoing stream
was 44.1 kHz stereo at 128 kbps.

## 12. Service stability observations

After the service-user migration, Liquidsoap was observed with:

``` text
ActiveState=active
SubState=running
NRestarts=0
ExecMainStartTimestamp=Mon 2026-11-23 09:04:11 UTC
```

A later stop/start occurred. The service subsequently showed:

``` text
ActiveState=active
NRestarts=0
ExecMainStartTimestamp=Mon 2026-11-23 10:44:01 UTC
```

At approximately 10:56 UTC, this represented about 11 minutes of
operation after that start, with no automatic restart at the time of the
check.

**The planned 30-minute continuous soak test was not completed in the
captured checks.** Do not record it as passed.

## 13. Temporary stop and restart commands

To stop only the radio source temporarily:

``` bash
sudo systemctl stop liquidsoap
```

To start it again:

``` bash
sudo systemctl start liquidsoap
```

To inspect it:

``` bash
sudo systemctl status liquidsoap --no-pager
```

Exiting SSH or closing PowerShell does not shut down the VPS. Stopping
Liquidsoap is not the same as shutting down the VPS. Do not use
`disable` for a temporary stop.

## 14. Day 1 status

  -----------------------------------------------------------------------
  Requirement             Evidence                Status
  ----------------------- ----------------------- -----------------------
  Icecast                 Service and status      Completed
  installed/running       endpoint checks         

  Liquidsoap              systemd status and      Completed
  installed/running       decoder logs            

  Public stream           External GET returned   Completed
                          `200 OK` and audio data 

  Multiple listener       Icecast reported 3      Verified
  connections             listeners, peak 4       

  Playlist and MP3 access M3U entries prepared;   Verified
                          all six files readable  

  Playlist hot reload     New order applied after Verified
                          current track           

  Services enabled        systemd showed services Completed
                          enabled                 

  Dedicated Liquidsoap    Service configured as   Completed
  account                 `liquidsoap`            

  SSH key-only            Effective settings and  Completed
  authentication/root     fresh login verified    
  login disabled                                  

  UFW baseline            Default deny incoming;  Completed
                          22 and 8000 allowed     

  30-minute stability     Not completed           Pending
  test                                            

  Inter-device sync       Not measured            Pending
  offset                                          

  Parser/FFmpeg messages  Cause/effect not fully  Review if needed
                          diagnosed               

  Laravel admin panel     Not part of Day 1       Later phase
  -----------------------------------------------------------------------

## 15. Next steps

1.  Complete an uninterrupted 30-minute (or longer) playback test and
    record start/end times.
2.  Check both services and review relevant logs after the test.
3.  Reconfirm playback from two separate devices.
4.  Measure actual inter-device delay if synchronization is a project
    requirement; listener count alone is not a sync measurement.
5.  Preserve the working stream configuration and proceed with local
    Laravel development according to the project plan.
6.  Design a safe playlist-update integration. Do not allow Laravel to
    execute arbitrary shell commands or expose Icecast credentials.
7.  Use only audio that is licensed or otherwise authorized for the demo
    and deployment.

## Day 1 summary

A public central radio stream using Liquidsoap and Icecast was brought
online on the Ubuntu VPS. Multiple listener connections were observed,
playlist hot reload behavior was tested, and baseline UFW and SSH
hardening were completed. Liquidsoap was migrated to a dedicated service
account. The 30-minute stability test and inter-device synchronization
measurement remain outstanding.


## 16. Final Day 1 stability-test result (23 November 2026)

Final verification command:

```bash
sudo systemctl show liquidsoap -p ActiveState -p NRestarts -p ExecMainStartTimestamp
```

Output at `11:15:52 UTC`:

```text
NRestarts=0
ExecMainStartTimestamp=Mon 2026-11-23 10:44:01 UTC
ActiveState=active
```

Elapsed runtime: **31 minutes and 51 seconds**.

**Conclusion:** The 30-minute Liquidsoap service continuity test passed. The service remained active and did not automatically restart during the observed interval. This result is not a measurement of audio quality or synchronization between listeners.


---

# Day 2 --- Laravel Admin Panel Progress (23 November 2026)

## 17. Day 2 objective

Build the local Laravel administration panel for managing the CDR Group
radio library and playlists. Day 2 is still in progress; the remaining
work is listed below and must be completed before starting Day 3.

## 18. Local development environment

- Project directory: `D:\laravelProjects\cdr-radio-admin`
- Laravel: `13.43.0`
- PHP: `8.4.14`
- Database: MariaDB `10.4.32` via XAMPP, database `cdr_radio`
- Authentication UI: Laravel Breeze with Blade
- Local development URL: `http://127.0.0.1:8000`
- Audio storage is configured outside the public web root using the
  `radio_music` filesystem disk and `RADIO_MUSIC_PATH`.

The local database is MariaDB supplied by XAMPP. Do not assume the
separate Windows `mysql8` service is the active database service.

## 19. Database structure and models

The following application tables/models were created and used:

- `songs`: title, artist, file path, unique SHA-256 checksum, optional
  duration, MIME type, file size, active status, timestamps.
- `playlists`: unique name, optional description, active status,
  timestamps.
- `playlist_song`: playlist/song relationship with a `position` field,
  timestamps, unique playlist/song pair, and foreign-key cascade rules.
- `Song` and `Playlist` Eloquent models define the many-to-many
  relationship and pivot ordering by `position`.

## 20. Authentication and administrator access

- Breeze authentication is installed and the admin login was tested.
- An `is_admin` flag is used to distinguish administrators.
- The `admin` middleware alias is registered in `bootstrap/app.php`.
- Admin routes are protected by `auth` and `admin` middleware.
- Admin seeding is configured through environment-backed settings.
- A non-admin request was tested and returned HTTP 403.
- The `is_admin` flag is deliberately not mass assignable through the
  ordinary user fillable attributes.

## 21. Song management completed

Implemented song management includes:

- Song listing with pagination.
- Add/upload MP3 files, with a 20 MB maximum.
- Edit song title and artist.
- Activate/deactivate a song.
- Delete a song and its stored audio file.
- SHA-256 duplicate-file detection.
- Optional duration extraction using `ffprobe` through Symfony Process.
- Audio files stored outside the public web root.
- Upload validation errors displayed on the form.

Observed tests/checks:

- MP3 uploads of 18.31 MB and 0.08 MB succeeded and duration extraction
  was observed.
- A 27.4 MB upload was rejected with the intended 20 MB validation
  message.
- Duplicate content was rejected with `This audio file already exists.`
- A stored file was checked to exist before deletion and not exist after
  deletion; its database row was also removed.
- Edit, status toggle, and delete UI actions were implemented; delete
  behavior was tested.

Test audio records/files were created and removed during testing. Do not
assume any particular test-song count remains without checking the
current database.

## 22. Playlist management completed so far

Implemented:

- Playlist index page with pagination and song counts (`withCount`).
- Create playlist and validate unique playlist names.
- Edit playlist name and description.
- Delete inactive playlists.
- Block deletion of the active playlist with a user-facing error.
- When a playlist is selected as active during create/update, the
  controller deactivates any other active playlist in a database
  transaction.
- Playlist song-management page with checkboxes.
- Save selected songs to the `playlist_song` pivot table in the
  displayed selection order (using the `position` field).
- Playlist list shows the number of associated songs.
- After saving playlist songs, redirect to the playlist index and show
  a success message.

The following playlist routes were verified with `php artisan route:list
--name=playlists`:

```text
GET|HEAD  admin/playlists
POST      admin/playlists
GET|HEAD  admin/playlists/create
PUT|PATCH admin/playlists/{playlist}
DELETE    admin/playlists/{playlist}
GET|HEAD  admin/playlists/{playlist}/edit
GET|HEAD  admin/playlists/{playlist}/songs
PUT       admin/playlists/{playlist}/songs
```

Observed browser verification:

- Playlist index page displayed the playlists and their song counts.
- Editing a playlist displayed the success message.
- Attempting to delete the active playlist was blocked with:
  `Cannot delete the active playlist. Activate another playlist first.`
- Deleting an inactive test playlist succeeded.
- Selecting songs and saving displayed:
  `Playlist songs updated successfully.`
- The user confirmed that saving returns to `/admin/playlists`.
- The playlist index showed the updated song count (3) for
  `CDR Evening Playlist` at the last screenshot.

At the last observed screenshot, both listed playlists were inactive.
The current controller logic enforces **at most one** active playlist
when a playlist is activated; it does not require that one playlist
always remain active. Confirm whether the product requirements should
allow zero active playlists or require exactly one before finalizing.

## 23. Day 2 remaining work / next session checklist

Continue Day 2 from this point; do not start Day 3 yet.

1. **Song ordering UI:** inspect
   `resources/views/admin/playlists/songs.blade.php` and implement
   explicit Move Up / Move Down controls (or another deliberate
   reorder interface). Persist the order to the pivot `position` field.
2. **Reorder verification:** change the order, save, leave the page,
   return, and verify the order remains correct. Confirm boundary
   behavior for the first and last song.
3. **Playlist activation tests:** verify activating one playlist
   deactivates the previously active playlist. Decide and test whether
   zero active playlists is allowed. Ensure the active playlist cannot
   be deleted.
4. **Validation tests:** verify required name, duplicate playlist name,
   optional description, and checkbox behavior when `is_active` is
   unchecked.
5. **Playlist CRUD and song-management feature tests:** add automated
   tests for admin authorization, create/update/delete, active-playlist
   rules, song selection/removal, and persisted ordering.
6. **UI review:** check navigation, validation/error feedback, empty
   states, and responsive layout for song and playlist pages.
7. **Regression check:** run the relevant test suite and confirm the
   existing song upload, duplicate detection, file deletion, and admin
   authorization behavior still work.
8. **Documentation:** update this work log with the final test results
   and any known limitations.
9. **Git checkpoint:** inspect `git status` and the diff, then commit the
   completed Day 2 work and create the `day2` tag. Do this only after
   tests pass and the work log is updated.

## 24. Day 2 completion criteria

Day 2 is complete only when playlist CRUD, active-playlist rules, song
selection/removal, explicit ordering and order persistence have been
verified; automated tests and a UI regression check have been run; this
work log is updated; and the Git commit/tag have been created.

## 25. Resume point for the next work session

Start by opening `resources/views/admin/playlists/songs.blade.php` and
reviewing the current `manageSongs` and `updateSongs` methods in
`app/Http/Controllers/Admin/PlaylistController.php`. The immediate task
is to implement and test explicit song reordering. Do not repeat the
already verified playlist index, edit, delete-guard, or save-and-return
steps unless a regression appears.

---

## Combined status at end of 23 November 2026

- **Day 1:** completed. The 30-minute Liquidsoap continuity test passed
  (31 minutes 51 seconds observed, no automatic restart). Audio quality
  and inter-device synchronization remain separate, unmeasured items.
- **Day 2:** in progress. Song management and core playlist CRUD/song
  selection are implemented and manually exercised. Explicit reorder
  controls, automated feature tests, final QA, documentation closeout,
  and Git checkpoint remain.
- **Day 3:** not started. It will cover the controlled integration from
  the Laravel admin panel to the VPS playlist and Liquidsoap. Keep
  Laravel away from arbitrary shell execution and do not expose
  Icecast credentials.
