
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090914">
    <title>CDR Group Radio | Live</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            color: #fff;
            background:
                radial-gradient(ellipse at 50% 35%, #29204f 0%, transparent 55%),
                #090914;
            display: flex;
            flex-direction: column;
        }

        header {
            width: 100%;
            padding: 28px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ffffff12;
        }

        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-icon {
            width: 42px; height: 42px;
            display: grid; place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #7957ff, #a855f7);
            font-size: 22px;
        }
        .brand-name { font-weight: 800; letter-spacing: 2px; }
        .brand-sub { color: #9995b5; font-size: 11px; margin-top: 4px; }

        .live {
            display: flex; align-items: center; gap: 8px;
            padding: 9px 15px;
            border: 1px solid #ff555544;
            border-radius: 30px;
            color: #ff7777;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }
        .live-dot {
            width: 8px; height: 8px;
            background: #ff5555;
            border-radius: 50%;
            box-shadow: 0 0 12px #ff5555;
            animation: pulse 1.5s infinite;
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 850px;
            margin: auto;
            padding: 65px 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .eyebrow {
            color: #aa91ff;
            font-size: 12px;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        h1 {
            font-size: clamp(38px, 7vw, 68px);
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 15px;
        }

        h1 span {
            background: linear-gradient(90deg, #a78bfa, #e0b8ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .description {
            color: #aaa7c0;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 48px;
        }

        .visualizer {
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-bottom: 40px;
        }

        .bar {
            width: 5px;
            height: 18px;
            border-radius: 10px;
            background: linear-gradient(to top, #7657ff, #d4a5ff);
            opacity: .65;
        }

        .playing .bar {
            animation: equalize .8s ease-in-out infinite alternate;
            opacity: 1;
        }

        .bar:nth-child(2n) { animation-delay: .2s; }
        .bar:nth-child(3n) { animation-delay: .4s; }
        .bar:nth-child(4n) { animation-delay: .1s; }

        .player {
            width: 100%;
            max-width: 560px;
            padding: 25px;
            border: 1px solid #ffffff18;
            border-radius: 22px;
            background: #ffffff08;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 70px #0005;
        }

        .station {
            color: #aaa7c0;
            font-size: 12px;
            letter-spacing: 2px;
            margin-bottom: 22px;
        }

        .now-playing {
            margin: 0 auto 25px;
            padding: 20px;
            max-width: 440px;
            border: 1px solid #a78bfa30;
            border-radius: 16px;
            background: #a78bfa0d;
        }

        .now-playing-label {
            color: #a78bfa;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        .track-title {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            line-height: 1.4;
            overflow-wrap: anywhere;
        }

        .track-artist {
            color: #aaa7c0;
            font-size: 14px;
            margin-top: 7px;
            overflow-wrap: anywhere;
        }

        .track-waiting {
            color: #aaa7c0;
            font-size: 14px;
        }

        .controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
        }

        .play-btn {
            width: 76px; height: 76px;
            border: none;
            border-radius: 50%;
            background: linear-gradient(135deg, #8060ff, #b05bfa);
            color: white;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 0 35px #8c62ff55;
            transition: .2s;
        }

        .play-btn:hover { transform: scale(1.07); }

        .volume {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #aaa7c0;
        }

        input[type="range"] {
            width: 95px;
            accent-color: #a78bfa;
            cursor: pointer;
        }

        #status {
            color: #aaa7c0;
            font-size: 13px;
            margin-top: 20px;
            min-height: 18px;
        }

        footer {
            padding: 25px;
            text-align: center;
            color: #77738e;
            font-size: 12px;
            border-top: 1px solid #ffffff12;
        }

        @keyframes pulse {
            50% { opacity: .35; }
        }

        @keyframes equalize {
            from { height: 12px; }
            to { height: 75px; }
        }

        @media(max-width: 480px) {
            header { padding: 20px; }
            main { padding: 55px 18px; }
            .player { padding: 22px 15px; }
            .controls { gap: 18px; }
            .play-btn { width: 66px; height: 66px; }
            input[type="range"] { width: 70px; }
        }
    </style>
</head>

<body>
    <header>
        <div class="brand">
            <div class="brand-icon">♫</div>
            <div>
                <div class="brand-name">CDR GROUP</div>
                <div class="brand-sub">RADIO NETWORK</div>
            </div>
        </div>

        <div class="live">
            <span class="live-dot"></span>
            LIVE
        </div>
    </header>

    <main>
        <div class="eyebrow">Your Music. Our Atmosphere.</div>

        <h1>CDR Group <span>Radio</span></h1>

        <p class="description">
            Enjoy the music, wherever you are.<br>
            Streaming live from CDR Group.
        </p>

        <div class="visualizer" id="visualizer">
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div><div class="bar"></div>
            <div class="bar"></div>
        </div>

        <section class="player">
            <div class="station">CDR GROUP · INTERNET RADIO</div>

            <div class="now-playing" aria-live="polite">
                <div class="now-playing-label">NOW PLAYING</div>
                <div class="track-title" id="trackTitle">Waiting for next track...</div>
                <div class="track-artist" id="trackArtist"></div>
            </div>

            <div class="controls">
                <button class="play-btn" id="playButton"
                        aria-label="Play radio">▶</button>

                <div class="volume">
                    <span>VOL</span>
                    <input type="range" id="volume"
                           min="0" max="1" step="0.05" value="0.8">
                </div>
            </div>

            <div id="status" role="status" aria-live="polite">
                Press play to listen live
            </div>
        </section>

        <audio id="radio" preload="none">
            <source src="/radio-stream"
                    type="audio/mpeg">
        </audio>
    </main>

    <footer>
        © 2026 CDR Group. All Rights Reserved.
    </footer>

    <script>
        const radio = document.getElementById('radio');
        const button = document.getElementById('playButton');
        const status = document.getElementById('status');
        const volume = document.getElementById('volume');
        const visualizer = document.getElementById('visualizer');

        const trackTitle = document.getElementById('trackTitle');
        const trackArtist = document.getElementById('trackArtist');

        async function updateNowPlaying() {
            try {
                const response = await fetch('/api/now-playing', {
                    cache: 'no-store'
                });

                if (!response.ok) {
                    throw new Error('Now Playing request failed');
                }

                const track = await response.json();

                if (track.status === 'playing' && track.title) {
                    trackTitle.textContent = track.title;
                    trackArtist.textContent = track.artist || 'Unknown Artist';
                } else {
                    trackTitle.textContent = 'Waiting for next track...';
                    trackArtist.textContent = '';
                }
            } catch (error) {
                trackTitle.textContent = 'Track information unavailable';
                trackArtist.textContent = '';
            }
        }

        updateNowPlaying();
        setInterval(updateNowPlaying, 10000);

        radio.volume = 0.8;

        button.addEventListener('click', async () => {
            if (radio.paused) {
                status.textContent = 'Connecting to live stream...';

                try {
                    await radio.play();
                } catch (error) {
                    status.textContent =
                        'Unable to connect. Please try again.';
                }
            } else {
                radio.pause();
            }
        });

        radio.addEventListener('playing', () => {
            button.textContent = 'Ⅱ';
            status.textContent = 'You are listening live';
            visualizer.classList.add('playing');
        });

        radio.addEventListener('pause', () => {
            button.textContent = '▶';
            status.textContent = 'Radio paused';
            visualizer.classList.remove('playing');
        });

        radio.addEventListener('waiting', () => {
            status.textContent = 'Buffering stream...';
        });

        radio.addEventListener('error', () => {
            status.textContent =
                'Stream connection error. Please try again.';
            visualizer.classList.remove('playing');
            button.textContent = '▶';
        });

        volume.addEventListener('input', () => {
            radio.volume = Number(volume.value);
        });
    </script>
</body>
</html>
