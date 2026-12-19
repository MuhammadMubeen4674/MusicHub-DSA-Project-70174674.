<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MusicHub | Music Listening</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Arial,sans-serif;background:#111318;color:#f5f5f5}
header{background:#191c23;padding:20px 7%;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #292d36}
.logo{font-size:26px;font-weight:bold;color:#1ed760}
nav a{color:#ccc;text-decoration:none;margin-left:20px}
nav a:hover{color:#1ed760}
.hero{padding:55px 7%;background:linear-gradient(120deg,#203b38,#111318)}
.hero h1{font-size:40px;margin-bottom:12px}.hero p{color:#c2cbc8;margin-bottom:20px}
.container{padding:35px 7%}
h2{margin-bottom:18px}
.toolbar{display:flex;gap:9px;flex-wrap:wrap;margin-bottom:20px}
input{background:#202530;color:white;border:1px solid #39414e;border-radius:7px;padding:11px}
button{background:#1ed760;color:#101510;border:0;padding:10px 14px;border-radius:7px;font-weight:bold;cursor:pointer}
button:hover{background:#17bd50}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:17px}
.card,.panel{background:#1c2029;border:1px solid #303744;border-radius:11px;padding:17px}
.cover{height:120px;border-radius:8px;background:linear-gradient(135deg,#254d48,#34405c);display:flex;align-items:center;justify-content:center;font-size:48px;margin-bottom:13px}
.card h3{margin-bottom:6px}.muted{color:#a8aeb8;font-size:14px;margin-bottom:13px}
.actions{display:flex;gap:7px;flex-wrap:wrap}.actions button{font-size:12px;padding:8px}
audio{width:100%;margin-top:12px}
.panel{margin-top:20px;line-height:1.8;color:#c3c7ce}
.status{margin:12px 0;color:#1ed760;min-height:20px}
footer{text-align:center;padding:24px;background:#191c23;color:#999;margin-top:35px}
@media(max-width:600px){header{align-items:flex-start;flex-direction:column;gap:15px}.hero h1{font-size:30px}}
</style>
</head>
<body>
<header>
  <div class="logo">♪ MusicHub</div>
  <nav><a href="#home">Home</a><a href="#library">Library</a><a href="#history">History</a><a href="#about">About</a></nav>
</header>
<section class="hero" id="home">
  <h1>Feel Every Beat.</h1>
  <p>Discover your favourite music and manage your playlist.</p>
  <a href="#library" style="display:inline-block;background:#1ed760;color:#101510;padding:11px 17px;border-radius:7px;text-decoration:none;font-weight:bold">Explore Music</a>
</section>

<main class="container" id="library">
  <h2>Music Library</h2>
  <div class="toolbar">
    <input id="search" placeholder="Search title or artist">
    <button onclick="searchSongs()">Search</button>
    <button onclick="loadSongs()">Show all</button>
    <button onclick="sortSongs()">Sort A–Z</button>
  </div>
  <h2>Add a Song</h2>
  <div class="toolbar">
    <input id="title" placeholder="Song title">
    <input id="artist" placeholder="Artist">
    <input id="duration" placeholder="Duration (3:45)">
    <input id="filename" placeholder="MP3 filename">
    <button onclick="addSong()">Add song</button>
  </div>
  <p class="status" id="status"></p>
  <div class="grid" id="songs"></div>

  <section class="panel" style="margin-top:25px">
    <h2>Now Playing</h2>
    <p id="nowPlaying">Select a song from the library.</p>
    <audio id="audio" controls></audio>
    <div class="toolbar" style="margin-top:12px">
      <button onclick="previousSong()">Previous</button>
      <button onclick="nextSong()">Next</button>
      <button onclick="playQueue()">Play next in queue</button>
    </div>
  </section>
</main>

<section class="container" id="history">
  <h2>Recently Played</h2>
  <div class="panel" id="historyList">No listening history yet.</div>
  <h2 style="margin-top:25px">Upcoming Queue</h2>
  <div class="panel" id="queueList">Queue is empty.</div>
</section>

<section class="container" id="about">
  <div class="panel">
    <h2>About MusicHub</h2>
    <p>MusicHub is a Data Structures and Algorithms project demonstrating Doubly Linked Lists, Circular Linked Lists, Stacks and Queues in a music management system.</p>
  </div>
</section>
<footer>MusicHub | Data Structures and Algorithms Project</footer>

<script>
const endpoint = 'api.php';
let displayedSongs = [];

async function api(action, method='GET', data=null, extra='') {
    let url = endpoint + '?action=' + encodeURIComponent(action) + extra;
    const options = {method};
    if (data) {
        options.headers = {'Content-Type':'application/x-www-form-urlencoded'};
        options.body = new URLSearchParams(data).toString();
    }
    const response = await fetch(url, options);
    const result = await response.json();
    if (!response.ok || result.error) throw new Error(result.error || 'Request failed');
    return result;
}

function status(message) {
    document.getElementById('status').textContent = message;
}

function renderSongs(songs) {
    displayedSongs = songs;
    const area = document.getElementById('songs');
    area.innerHTML = '';
    if (!songs.length) {
        area.textContent = 'No songs found.';
        return;
    }

    songs.forEach(song => {
        const card = document.createElement('div');
        card.className = 'card';
        const cover = document.createElement('div');
        cover.className = 'cover';
        cover.textContent = '♫';
        const title = document.createElement('h3');
        title.textContent = song.title;
        const info = document.createElement('p');
        info.className = 'muted';
        info.textContent = song.artist + ' · ' + song.duration;
        const actions = document.createElement('div');
        actions.className = 'actions';

        const play = document.createElement('button');
        play.textContent = 'Play';
        play.onclick = () => playSong(song.id);

        const queue = document.createElement('button');
        queue.textContent = 'Add to queue';
        queue.onclick = () => queueSong(song.id);

        const del = document.createElement('button');
        del.textContent = 'Delete';
        del.onclick = () => deleteSong(song.id);

        actions.append(play, queue, del);
        card.append(cover, title, info, actions);
        area.appendChild(card);
    });
}

async function loadSongs() {
    try { renderSongs(await api('list')); status('Library loaded.'); }
    catch(e) { status(e.message); }
}

async function addSong() {
    const data = {
        title: document.getElementById('title').value.trim(),
        artist: document.getElementById('artist').value.trim(),
        duration: document.getElementById('duration').value.trim(),
        filename: document.getElementById('filename').value.trim()
    };
    if (Object.values(data).some(v => !v)) { status('Complete all song fields.'); return; }
    try {
        await api('add', 'POST', data);
        ['title','artist','duration','filename'].forEach(id => document.getElementById(id).value = '');
        await loadSongs();
        status('Song added successfully.');
    } catch(e) { status(e.message); }
}

async function deleteSong(id) {
    if (!confirm('Delete this song?')) return;
    try { await api('delete','POST',{id}); await loadSongs(); status('Song deleted.'); }
    catch(e) { status(e.message); }
}

async function searchSongs() {
    const q = document.getElementById('search').value.trim();
    try { renderSongs(await api('search','GET',null,'&q='+encodeURIComponent(q))); status('Search complete.'); }
    catch(e) { status(e.message); }
}

async function sortSongs() {
    try { renderSongs(await api('sort','POST')); status('Songs sorted by title.'); }
    catch(e) { status(e.message); }
}

async function playSong(id) {
    try {
        const song = await api('play','POST',{id});
        showSong(song);
        await refreshHistory();
    } catch(e) { status(e.message); }
}

function showSong(song) {
    document.getElementById('nowPlaying').textContent = song.title + ' — ' + song.artist;
    const audio = document.getElementById('audio');
    audio.src = 'songs/' + encodeURIComponent(song.filename);
    audio.play().catch(() => status('Press Play in the audio player to start playback.'));
}

async function nextSong() {
    try { const s = await api('next','POST'); showSong(s); await refreshHistory(); }
    catch(e) { status(e.message); }
}
async function previousSong() {
    try { const s = await api('previous','POST'); showSong(s); await refreshHistory(); }
    catch(e) { status(e.message); }
}
async function queueSong(id) {
    try { await api('queue_add','POST',{id}); await refreshQueue(); status('Added to queue.'); }
    catch(e) { status(e.message); }
}
async function playQueue() {
    try { const s = await api('queue_play','POST'); showSong(s); await refreshQueue(); await refreshHistory(); }
    catch(e) { status(e.message); }
}
async function refreshHistory() {
    try {
        const songs = await api('history');
        const box = document.getElementById('historyList');
        box.innerHTML = '';
        if (!songs.length) box.textContent = 'No listening history yet.';
        songs.forEach(s => { const p=document.createElement('div'); p.textContent=s.title+' — '+s.artist; box.appendChild(p); });
    } catch(e) {}
}
async function refreshQueue() {
    try {
        const songs = await api('queue');
        const box = document.getElementById('queueList');
        box.innerHTML = '';
        if (!songs.length) box.textContent = 'Queue is empty.';
        songs.forEach(s => { const p=document.createElement('div'); p.textContent=s.title+' — '+s.artist; box.appendChild(p); });
    } catch(e) {}
}

loadSongs();
refreshHistory();
refreshQueue();
</script>
</body>
</html>
