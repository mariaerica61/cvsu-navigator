<?php
declare(strict_types=1);

/* Scope: CvSU Silang Campus, starting from CvSU Silang Circle (verified from Google Maps). */
const CIRCLE_LAT = 14.2403753;
const CIRCLE_LNG = 120.9785324;
const VIEW_LAT   = 14.2412;     // middle of the campus
const VIEW_LNG   = 120.9789;
const BOUNDS_PAD = 0.0055;      // about 600 m around the middle of the campus

header('X-Content-Type-Options: nosniff');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#9c3d60">
<title>MeowMap | CvSU Silang Campus Mapping System</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%2222%20-2%20156%20156%22%3E%3Ccircle%20cx%3D%22100%22%20cy%3D%2276%22%20r%3D%2276%22%20fill%3D%22%23F8D3DD%22/%3E%3Cg%20stroke%3D%22%233f1d2b%22%20stroke-width%3D%226%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20fill%3D%22%23fff%22%20d%3D%22M50%2062%2046%2018l34%2022q20-7%2040%200l34-22-4%2044c8%2010%2011%2020%209%2031-5%2022-30%2032-59%2032s-54-10-59-32c-2-11%201-21%209-31z%22/%3E%3Cpath%20fill%3D%22%23EA9CAF%22%20stroke%3D%22none%22%20d%3D%22m55%2031%203%2020%2014-9zm90%200-17%2011%2014%209z%22/%3E%3Cpath%20fill%3D%22none%22%20d%3D%22M71%2082q7-9%2014%200M115%2082q7-9%2014%200M91%2097q4%207%209%200%205%207%209%200M32%2084l22%205M33%20104l21-4M168%2084l-22%205M167%20104l-21-4%22/%3E%3Cellipse%20fill%3D%22%23EA9CAF%22%20stroke%3D%22none%22%20cx%3D%2266%22%20cy%3D%2299%22%20rx%3D%229%22%20ry%3D%226%22/%3E%3Cellipse%20fill%3D%22%23EA9CAF%22%20stroke%3D%22none%22%20cx%3D%22134%22%20cy%3D%2299%22%20rx%3D%229%22%20ry%3D%226%22/%3E%3C/g%3E%3C/svg%3E">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap">
<link rel="stylesheet" href="map.css">
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-logo" viewBox="0 0 24 24"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="i-office" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18"/></symbol>
    <symbol id="i-classroom" viewBox="0 0 24 24"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c3 2.4 9 2.4 12 0v-4.5"/></symbol>
    <symbol id="i-laboratory" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5 9a2 2 0 0 0 1.8 3h10.4a2 2 0 0 0 1.8-3l-5-9V3M7.5 15h9"/></symbol>
    <symbol id="i-computer" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></symbol>
    <symbol id="i-library" viewBox="0 0 24 24"><path d="M4 4h5a3 3 0 0 1 3 3v13a2 2 0 0 0-2-2H4zM20 4h-5a3 3 0 0 0-3 3v13a2 2 0 0 1 2-2h6z"/></symbol>
    <symbol id="i-gym" viewBox="0 0 24 24"><path d="M6 7v10M3 9v6M18 7v10M21 9v6M6 12h12"/></symbol>
    <symbol id="i-canteen" viewBox="0 0 24 24"><path d="M7 3v8M4 3v5a3 3 0 0 0 6 0V3M7 11v10M17 21V3c-2.5 1.5-3.5 4-3.5 7 0 2 1.5 3 3.5 3"/></symbol>
    <symbol id="i-clinic" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 8v8M8 12h8"/></symbol>
    <symbol id="i-facility" viewBox="0 0 24 24"><path d="M4 21V4h10v17M14 9h6v12M2 21h20M8 8h2M8 12h2M8 16h2"/></symbol>
    <symbol id="i-evacuation" viewBox="0 0 24 24"><path d="M12 3l8 4v5c0 5-3.5 8.5-8 9.8C7.5 20.5 4 17 4 12V7z"/><path d="M9 12l2 2 4-4"/></symbol>
    <symbol id="i-entrance" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/></symbol>
    <symbol id="i-parking" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="3"/><path d="M9.5 17V8h3.5a3 3 0 0 1 0 6H9.5"/></symbol>
    <symbol id="i-restroom" viewBox="0 0 24 24"><circle cx="12" cy="5" r="2"/><path d="M9 22v-7H7l2-6h6l2 6h-2v7M12 15v7"/></symbol>
    <symbol id="i-other" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></symbol>
    <symbol id="i-all" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></symbol>
    <symbol id="i-mic" viewBox="0 0 24 24"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/></symbol>
    <symbol id="i-sound" viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9zM16 9a4 4 0 0 1 0 6M19 6a8 8 0 0 1 0 12"/></symbol>
    <symbol id="i-mute" viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9zM17 9l5 6M22 9l-5 6"/></symbol>
    <symbol id="i-gps" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="8"/><path d="M12 1v3M12 20v3M1 12h3M20 12h3"/></symbol>
    <symbol id="i-route" viewBox="0 0 24 24"><circle cx="6" cy="19" r="2"/><circle cx="18" cy="5" r="2"/><path d="M8 19h8a3 3 0 0 0 0-6H8a3 3 0 0 1 0-6h8"/></symbol>
    <symbol id="i-ext" viewBox="0 0 24 24"><path d="M14 3h7v7M21 3l-9 9M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/></symbol>
    <symbol id="i-center" viewBox="0 0 24 24"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/><circle cx="12" cy="12" r="2.5"/></symbol>
    <symbol id="i-legend" viewBox="0 0 24 24"><path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2zM9 4v14M15 6v14"/></symbol>
    <symbol id="i-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 12.5l9 5 9-5M3 17l9 5 9-5"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
    <symbol id="i-photo" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16l-5-5-8 8"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-star" viewBox="0 0 24 24"><path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9z"/></symbol>
    <symbol id="i-share" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 10.5l6.8-4M8.6 13.5l6.8 4"/></symbol>
    <symbol id="i-flag" viewBox="0 0 24 24"><path d="M5 22V4M5 4h12l-2 4 2 4H5"/></symbol>
    <!-- locator designs -->
    <symbol id="l-cat" viewBox="0 0 24 24"><path d="M4 10V3l5 3.5a10 10 0 0 1 6 0L20 3v7c.7 1.1 1 2.3 1 3.5 0 4.1-4 7-9 7s-9-2.9-9-7c0-1.2.3-2.4 1-3.5z"/><path d="M8.5 12.5v.5M15.5 12.5v.5M11 15.5l1 1 1-1M2 15l4 .5M22 15l-4 .5"/></symbol>
    <symbol id="l-walk" viewBox="0 0 24 24"><circle cx="13" cy="4" r="2"/><path d="M10 22l2-7-2-3 1-5 4 3 3 1M11 7l-4 3v3M13 15l3 3v4"/></symbol>
    <symbol id="l-paw" viewBox="0 0 24 24"><circle cx="5.5" cy="10" r="2"/><circle cx="9.5" cy="5.5" r="2"/><circle cx="14.5" cy="5.5" r="2"/><circle cx="18.5" cy="10" r="2"/><path d="M12 11c-3 0-6 4-6 6.5 0 3 3.5 2.5 6 1.5 2.5 1 6 1.5 6-1.5 0-2.5-3-6.5-6-6.5z"/></symbol>
    <symbol id="l-arrow" viewBox="0 0 24 24"><path d="M12 3l7 18-7-4-7 4z"/></symbol>
    <symbol id="l-pin" viewBox="0 0 24 24"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="l-dot" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="cathead" viewBox="28 3 144 144"><g stroke="#3f1d2b" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"><path fill="#fff" d="M50 62 46 18l34 22q20-7 40 0l34-22-4 44c8 10 11 20 9 31-5 22-30 32-59 32s-54-10-59-32c-2-11 1-21 9-31z"/><path fill="#EA9CAF" stroke="none" d="m55 31 3 20 14-9zm90 0-17 11 14 9z"/><path fill="none" d="M71 82q7-9 14 0M115 82q7-9 14 0M91 97q4 7 9 0 5 7 9 0M32 84l22 5M33 104l21-4M168 84l-22 5M167 104l-21-4"/><ellipse fill="#EA9CAF" stroke="none" cx="66" cy="99" rx="9" ry="6"/><ellipse fill="#EA9CAF" stroke="none" cx="134" cy="99" rx="9" ry="6"/></g></symbol>
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 20.5S3 15 3 8.8C3 6 5.1 4 7.6 4c1.9 0 3.4 1 4.4 2.6C13 5 14.5 4 16.4 4 18.9 4 21 6 21 8.8 21 15 12 20.5 12 20.5z"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></symbol>
    <symbol id="i-dog" viewBox="0 0 24 24"><path d="M7 6C4 5 2 8 3 13l3 1M17 6c3-1 5 2 4 7l-3 1M7 6q5-3 10 0l1 8c0 4-3 7-6 7s-6-3-6-7zM9.5 11v.5M14.5 11v.5M10.5 15h3L12 17z"/></symbol>
    <!-- original mascot: campus cat holding a map -->
    <symbol id="mascot" viewBox="0 0 200 190">
      <g stroke="#3f1d2b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
        <path fill="none" d="M146 150c30 6 44-18 33-38-6-10 3-20 11-14"/>
        <path fill="#fff" d="M62 112c-14 16-18 40-14 62h24l8-14h38l8 14h24c4-22 0-46-14-62z"/>
        <path fill="#fff" d="M50 62 46 18l34 22q20-7 40 0l34-22-4 44c8 10 11 20 9 31-5 22-30 32-59 32s-54-10-59-32c-2-11 1-21 9-31z"/>
        <path fill="#EA9CAF" stroke="none" d="m55 31 3 20 14-9zm90 0-17 11 14 9z"/>
        <path fill="none" d="M71 82q7-9 14 0M115 82q7-9 14 0M91 97q4 7 9 0 5 7 9 0M32 84l22 5M33 104l21-4M168 84l-22 5M167 104l-21-4"/>
        <ellipse fill="#EA9CAF" stroke="none" cx="66" cy="99" rx="9" ry="6"/><ellipse fill="#EA9CAF" stroke="none" cx="134" cy="99" rx="9" ry="6"/>
        <path fill="#F8D3DD" d="m58 128 28 8 28-8 28 8v40l-28-8-28 8-28-8z"/>
        <path fill="none" d="M86 136v40M114 128v40"/>
        <path fill="none" stroke="#9c3d60" stroke-dasharray="2 10" d="M68 160q20-22 34-6t30-12"/>
        <circle fill="#fff" cx="58" cy="150" r="10"/><circle fill="#fff" cx="142" cy="154" r="10"/>
      </g>
    </symbol>
  </defs>
</svg>

<header class="top">
  <div class="logo"><svg aria-hidden="true"><use href="#cathead"/></svg></div>
  <div>
    <h1><span class="brand">Meow<b>Map</b></span><span class="tagline">Campus Mapping System<em> &middot; CvSU Silang</em></span></h1>
  </div>
  <span class="spacer"></span>
  <button type="button" class="pillbtn stoptalk" id="stopTalk" hidden><svg class="ico"><use href="#i-x"/></svg><span>Stop talking</span></button>
  <button type="button" class="pillbtn" id="voiceToggle" aria-pressed="false"><svg class="ico"><use id="voiceIcon" href="#i-mute"/></svg><span id="voiceLabel">Voice off</span></button>
</header>

<div class="app">
  <aside class="side collapsed" id="side">
    <button type="button" class="handle" id="handle" aria-expanded="false" aria-controls="side"><span id="handleText">Show details and places</span></button>


    <p id="message" role="status" aria-live="polite"></p>

    <!-- EXPLORE -->
    <div class="view" data-view="explore">
      <section class="hero">
        <h2 class="bouncy" aria-label="Where to?"><b><span>W</span><span>h</span><span>e</span><span>r</span><span>e</span></b><b><span>t</span><span>o</span><span>?</span></b></h2>
        <p>Your campus cat knows the way.</p>
        <svg class="mascot" id="heroCat" viewBox="0 0 200 190" aria-hidden="true"><g stroke="#3f1d2b" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
        <path class="tail" fill="none" d="M146 150c30 6 44-18 33-38-6-10 3-20 11-14"/>
        <path fill="#fff" d="M62 112c-14 16-18 40-14 62h24l8-14h38l8 14h24c4-22 0-46-14-62z"/>
        <path fill="#fff" d="M50 62 46 18l34 22q20-7 40 0l34-22-4 44c8 10 11 20 9 31-5 22-30 32-59 32s-54-10-59-32c-2-11 1-21 9-31z"/>
        <path fill="#EA9CAF" stroke="none" d="m55 31 3 20 14-9zm90 0-17 11 14 9z"/>
        <path fill="none" d="M91 97q4 7 9 0 5 7 9 0M32 84l22 5M33 104l21-4M168 84l-22 5M167 104l-21-4"/>
        <path class="eyes" fill="none" d="M71 82q7-9 14 0M115 82q7-9 14 0"/>
        <ellipse fill="#EA9CAF" stroke="none" cx="66" cy="99" rx="9" ry="6"/><ellipse fill="#EA9CAF" stroke="none" cx="134" cy="99" rx="9" ry="6"/>
        <path fill="#F8D3DD" d="m58 128 28 8 28-8 28 8v40l-28-8-28 8-28-8z"/>
        <path fill="none" d="M86 136v40M114 128v40"/>
        <path fill="none" stroke="#9c3d60" stroke-dasharray="2 10" d="M68 160q20-22 34-6t30-12"/>
        <circle fill="#fff" cx="58" cy="150" r="10"/><circle fill="#fff" cx="142" cy="154" r="10"/>
      </g></svg>
        <span class="sticker">let's go!</span>
        <button type="button" class="banner" id="heroSearch"><svg class="ico"><use href="#i-search"/></svg>Search a place</button>
      </section>

      <div class="quick" id="quick"></div>

      <section class="stampcard">
        <div><b>Explorer stamps</b><span id="stampCount">0/7</span></div>
        <p id="stampNote">Open 7 different places to fill your card.</p>
        <div class="stamps" id="stamps"></div>
        <div class="awardbtns" id="awardBtns" hidden>
          <button type="button" id="awardShow">See my award</button>
          <button type="button" id="awardReset">Start a new card</button>
        </div>
      </section>

      <section class="panel" aria-live="polite">
        <h3><svg class="ico"><use href="#i-logo"/></svg>Selected Place</h3>
        <div id="details" class="empty">Tap a marker, a list item or a search result to see its photo and details.</div>
      </section>

      <section class="panel" id="savedPanel" hidden>
        <h3><svg class="ico"><use href="#i-heart"/></svg>My Places</h3>
        <div id="saved" class="list"></div>
      </section>

      <section class="panel">
        <h3><svg class="ico"><use href="#i-all"/></svg>All Places <small id="total"></small></h3>
        <label class="check"><input type="checkbox" id="accessibleOnly"> Wheelchair accessible only</label>
        <div id="list" class="list"><span class="empty">Loading&hellip;</span></div>
      </section>
    </div>

    <!-- DIRECTIONS -->
    <div class="view" data-view="route" hidden>
      <section class="panel">
        <h3><svg class="ico"><use href="#i-route"/></svg>Where to?</h3>
        <form id="routeForm" novalidate>
          <label for="fromSel">Starting point <em>*</em></label>
          <select id="fromSel" class="field"></select>
          <small class="err" id="fromErr"></small>
          <label for="toSel">Destination <em>*</em></label>
          <select id="toSel" class="field"></select>
          <small class="err" id="toErr"></small>
          <fieldset class="seg">
            <legend>Route preference</legend>
            <label><input type="radio" name="mode" value="fast" checked><span>Fastest</span></label>
            <label><input type="radio" name="mode" value="calm"><span>Less crowded</span></label>
          </fieldset>
          <button type="submit" class="btn">Get directions</button>
          <button type="button" class="btn ghost" id="swapBtn">Swap start and destination</button>
        </form>
      </section>

      <section class="panel" id="routeResult" hidden>
        <div id="routeWarn"></div>
        <div id="routeOptions" class="routes"></div>
        <button type="button" class="btn alt" id="walkBtn">Start walking (live GPS)</button>
        <button type="button" class="btn ghost" id="previewBtn">Preview the walk</button>
        <button type="button" class="btn ghost" id="speakBtn">Read directions aloud</button>
        <button type="button" class="btn line" id="clearBtn">Clear route</button>
        <ol id="steps" class="steps"></ol>
      </section>
    </div>

    <!-- NOTICES -->
    <div class="view" data-view="alerts" hidden>
      <section class="panel">
        <h3>Campus Notices</h3>
        <div id="notices" class="empty">Loading notices&hellip;</div>
      </section>
    </div>

    <nav class="tabs" aria-label="Panels">
      <button type="button" data-tab="explore" class="on"><svg class="ico"><use href="#l-paw"/></svg>Explore</button>
      <button type="button" data-tab="route"><svg class="ico"><use href="#l-walk"/></svg>Go</button>
      <button type="button" data-tab="alerts"><svg class="ico"><use href="#i-bell"/></svg>News <b id="noticeBadge" class="badge" hidden></b></button>
    </nav>
  </aside>

  <main class="stage">
    <div id="map" role="application" aria-label="Interactive map of CvSU Silang Campus"></div>

    <div class="mapbar">
    <form class="float-search" id="searchForm" role="search" novalidate>
      <svg class="ico"><use href="#i-search"/></svg>
      <input id="search" type="text" placeholder="Where to? e.g. 315, library, clinic, evacuation" aria-label="Where to? Search a campus place" autocomplete="off">
      <button type="button" class="mic" id="micBtn" aria-label="Search by voice" title="Search by voice"><svg class="ico"><use href="#i-mic"/></svg></button>
      <button type="submit" class="go">Go</button>
      <small class="err" id="searchErr" role="alert"></small>
      <div class="suggest" id="suggest" hidden></div>
    </form>

    <nav class="chips" id="chips" aria-label="Filter places by category"></nav>
    </div>

    <div class="tools">
      <button type="button" id="recenterBtn" title="Recenter on campus" aria-label="Recenter map"><svg class="ico"><use href="#i-center"/></svg></button>
      <button type="button" id="layersBtn" title="Map style and building outlines" aria-label="Map style and building outlines" aria-expanded="false"><svg class="ico"><use href="#i-layers"/></svg></button>
      <button type="button" id="gpsButton" title="My current location" aria-label="My current location"><svg class="ico"><use href="#i-gps"/></svg></button>
      <button type="button" id="evacBtn" title="Evacuation area and exit lines" aria-label="Show evacuation area and exit lines" aria-pressed="false"><svg class="ico"><use href="#i-evacuation"/></svg></button>
      <button type="button" id="locatorBtn" title="Choose locator design" aria-label="Choose locator design" aria-expanded="false"><svg class="ico"><use id="locatorIcon" href="#l-cat"/></svg></button>
      <button type="button" id="voiceBtn" title="Choose voice" aria-label="Choose voice" aria-expanded="false"><svg class="ico"><use href="#i-sound"/></svg></button>
      <button type="button" id="legendBtn" title="Map legend" aria-label="Map legend" aria-expanded="false"><svg class="ico"><use href="#i-legend"/></svg></button>
    </div>

    <div class="evac-key" id="evacKey" hidden>
      <div><span class="evac-sym area"></span><b>Evacuation Area</b></div>
      <div><span class="evac-sym line"></span><b>Exit Line to Evacuation Area</b></div>
      <button type="button" id="evacClose" aria-label="Hide evacuation lines"><svg class="ico"><use href="#i-x"/></svg></button>
    </div>

    <div class="popbox" id="layerBox" hidden>
      <h4>Map style</h4>
      <div class="choices two" id="baseChoices"></div>
    </div>
    <div class="popbox" id="locatorBox" hidden>
      <h4>My locator design</h4>
      <div class="choices" id="locatorChoices"></div>
    </div>
    <div class="popbox" id="legend" hidden></div>
    <div class="popbox" id="voiceBox" hidden>
      <h4>Voice settings</h4>
      <label for="voiceSel">Voice</label>
      <select id="voiceSel" class="field"></select>
      <label for="voiceRate">Speed</label>
      <select id="voiceRate" class="field">
        <option value="0.8">Slow</option>
        <option value="1">Normal</option>
        <option value="1.2">Fast</option>
      </select>
      <button type="button" class="btn" id="voiceTest">Test voice</button>
      <small class="err" id="voiceNote"></small>
    </div>

    <div class="routecard" id="routecard" aria-live="polite" hidden>
      <div class="to"><small id="rcLabel">Destination</small><b id="rcName">-</b></div>
      <div class="m"><small>Distance</small><strong id="rcDist">-</strong></div>
      <div class="m"><small>Walking</small><strong id="rcTime">-</strong></div>
      <button type="button" id="rcStop" aria-label="Clear route"><svg class="ico"><use href="#i-x"/></svg></button>
    </div>
  </main>
</div>

<div class="hovercard" id="hovercard" hidden></div>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer" hidden>
  <button type="button" id="lbClose" aria-label="Close photo"><svg class="ico"><use href="#i-x"/></svg></button>
  <figure><img id="lbImg" alt=""><figcaption id="lbCap"></figcaption></figure>
</div>

<dialog id="awardDialog" class="award" aria-labelledby="awardTitle">
  <div class="confetti" id="confetti" aria-hidden="true"></div>
  <div id="awardCat"></div>
  <small>Achievement unlocked</small>
  <h3 id="awardTitle">Card full! You are a campus explorer!</h3>
  <p>You visited 7 places on MeowMap. Meow-velous!</p>
  <button type="button" class="btn" id="awardClose">Yay!</button>
</dialog>

<dialog id="reportDialog">
  <form id="reportForm" novalidate>
    <h3>Report a problem</h3>
    <p class="empty" id="reportPlace"></p>
    <label for="reportType">Problem type <em>*</em></label>
    <select id="reportType" class="field">
      <option value="">Choose one</option>
      <option value="wrong_coordinates">Wrong map position</option>
      <option value="outdated_hours">Outdated hours</option>
      <option value="missing_facility">Missing facility</option>
      <option value="blocked_path">Blocked path</option>
      <option value="other">Other</option>
    </select>
    <small class="err" id="typeErr"></small>
    <label for="reportText">Details <em>*</em></label>
    <textarea id="reportText" class="field" maxlength="1000" placeholder="Tell us what is wrong"></textarea>
    <small class="err" id="textErr"></small>
    <button type="submit" class="btn">Send report</button>
    <button type="button" class="btn line" id="reportCancel">Cancel</button>
  </form>
</dialog>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
'use strict';

const API = 'api.php';
const ROUTER = 'https://routing.openstreetmap.de/routed-foot/route/v1/foot/';
const CIRCLE = [<?= CIRCLE_LAT ?>, <?= CIRCLE_LNG ?>];
const VIEW = [<?= VIEW_LAT ?>, <?= VIEW_LNG ?>];
const PAD = <?= BOUNDS_PAD ?>;
const BOUNDS = L.latLngBounds([VIEW[0] - PAD, VIEW[1] - PAD], [VIEW[0] + PAD, VIEW[1] + PAD]);
const WALK_MPS = 1.25;
const MAROON = '#9c3d60';   // main route and outline colour
const isMobile = () => window.matchMedia('(max-width:860px)').matches;
const canHover = window.matchMedia('(hover:hover)').matches;

/* ---------- icons ---------- */
const ICON_BY_CAT = {
  'Office':'i-office', 'Classroom':'i-classroom', 'Laboratory':'i-laboratory',
  'Computer Laboratory':'i-computer', 'Library':'i-library', 'Gymnasium':'i-gym',
  'Canteen':'i-canteen', 'Clinic':'i-clinic', 'Facility':'i-facility', 'Evacuation':'i-evacuation',
  'Entrance':'i-entrance', 'Parking':'i-parking', 'Restroom':'i-restroom', 'Other':'i-other',
  'Campus Cat':'l-cat', 'Campus Dog':'i-dog', 'Other Animal':'l-paw'
};
const ANIMALS = ['Campus Cat', 'Campus Dog', 'Other Animal'];
const isAnimal = l => ANIMALS.includes(l.category);
const LOCATORS = { cat:'Cat', walk:'Walker', paw:'Paw', arrow:'Arrow', pin:'Pin', dot:'Dot' };
const iconId = cat => ICON_BY_CAT[cat] || 'i-other';
const svg = id => `<svg class="ico"><use href="#${id}"/></svg>`;

/* ---------- helpers ---------- */
const $ = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c =>
  ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
const safeColor = c => /^#[0-9a-f]{6}$/i.test(c || '') ? c : MAROON;
function inkFor(color) {
  const h = safeColor(color).slice(1);
  const [r, g, b] = [0, 2, 4].map(i => parseInt(h.substr(i, 2), 16));
  return (r * 299 + g * 587 + b * 114) / 1000 > 140 ? '#3f1d2b' : '#ffffff';
}
const colorVars = c => `--c:${safeColor(c)};--i:${inkFor(c)}`;
const safeUrl = u => /^uploads\/[A-Za-z0-9._-]+$/.test(u || '') ? u : '';
let msgTimer = null, msgFade = null;
function setMsg(t) {
  const m = $('message');
  clearTimeout(msgTimer); clearTimeout(msgFade);
  m.classList.remove('fade');
  m.textContent = t || '';
  if (!t) return;
  msgTimer = setTimeout(() => {              // fade out after 5 seconds
    m.classList.add('fade');
    msgFade = setTimeout(() => { m.textContent = ''; m.classList.remove('fade'); }, 600);
  }, 5000);
}
const fmtDist = d => d < 1000 ? `${Math.round(d)} m` : `${(d / 1000).toFixed(2)} km`;
const fmtMin = d => `${Math.max(1, Math.round(d / WALK_MPS / 60))} min`;
const store = {
  get(k, fallback) { try { return JSON.parse(localStorage.getItem(k)) ?? fallback; } catch { return fallback; } },
  set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} }
};

async function request(url, options = {}) {
  const res = await fetch(url, { credentials: 'same-origin', ...options });
  let data;
  try { data = await res.json(); }
  catch { throw new Error(res.ok ? 'Unexpected server response.' : `Server error (${res.status}).`); }
  if (!res.ok) throw new Error(data.message || 'Request failed.');
  return data;
}
const post = (action, body) => request(`${API}?action=${action}`, {
  method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body)
});

/* ---------- map ---------- */
const map = L.map('map', {
  center: VIEW, zoom: 17, minZoom: 15, maxZoom: 20,
  maxBounds: BOUNDS.pad(0.6), maxBoundsViscosity: 0.85, zoomControl: false
});
L.control.zoom({ position: 'bottomright' }).addTo(map);
const TILES = {
  street: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxNativeZoom: 19, maxZoom: 20,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &middot; <a href="https://www.openstreetmap.org/fixthemap">Fix the map</a>'
  }),
  // Esri World Imagery: real roofs and pathways. If tiles show "data not yet available" when
  // zoomed in, lower maxNativeZoom to 18 (the map then enlarges the 18 tiles instead).
  satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxNativeZoom: 19, maxZoom: 20,
    attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community'
  })
};
let baseName = store.get('basemap', 'street');
if (!TILES[baseName]) baseName = 'street';
TILES[baseName].addTo(map);
map.getContainer().classList.toggle('sat', baseName === 'satellite');

/* ---------- state ---------- */
let categories = [], locations = [], filter = '', selected = null;
let userPos = null, userMarker = null, accCircle = null;
let routes = [], routeIdx = 0, routeDest = null, routeLayer = L.layerGroup().addTo(map);
let watchId = null, stepIdx = 0, previewTimer = null, previewMarker = null, routeToken = 0;
let curPhotos = [], curIdx = 0;
let locator = store.get('locator', 'cat');
let voiceOn = store.get('voice', false);
let favorites = store.get('favorites', []), recent = store.get('recent', []);
if (!LOCATORS[locator]) locator = 'cat';
const photosBy = new Map(), markerById = new Map(), crowdBy = new Map();

const byId = id => locations.find(l => l.id === Number(id));
const roomById = (loc, rid) => (loc?.rooms || []).find(r => r.id === Number(rid)) || null;
const pos = l => [l.latitude, l.longitude];
const crowdOf = l => crowdBy.get(l.id)?.level || '';
const inFilter = l => !filter || (filter === '__animals'
  ? isAnimal(l)
  : (l.category === filter || (l.rooms || []).some(r => r.room_type === filter)));
const visible = () => locations.filter(l =>
  inFilter(l) && (!$('accessibleOnly').checked || l.is_accessible));

/* ---------- voice ---------- */
const talks = 'speechSynthesis' in window;
let utterance = null, speakTimer = null, lastSaid = '', lastSaidAt = 0, activeRec = null;

function stopSpeaking() {
  clearTimeout(speakTimer);
  utterance = null;
  if (talks) speechSynthesis.cancel();
  $('stopTalk').hidden = true;
}
function speak(text, force = false) {
  if ((!voiceOn && !force) || !talks || activeRec) return;                     // never talk while listening
  if (!force && text === lastSaid && Date.now() - lastSaidAt < 8000) return;   // no repeating
  lastSaid = text; lastSaidAt = Date.now();
  stopSpeaking();
  const u = new SpeechSynthesisUtterance(text);
  const chosen = speechSynthesis.getVoices().find(v => v.name === voiceName);
  if (chosen) u.voice = chosen;
  u.lang = chosen ? chosen.lang : 'en-US';
  u.rate = voiceRate;
  u.onend = u.onerror = () => { if (utterance === u) $('stopTalk').hidden = true; };
  utterance = u;
  // some browsers stay silent if speak() runs immediately after cancel()
  speakTimer = setTimeout(() => { $('stopTalk').hidden = false; speechSynthesis.speak(u); }, 120);
}
$('stopTalk').addEventListener('click', stopSpeaking);
document.addEventListener('keydown', e => { if (e.key === 'Escape') stopSpeaking(); });
window.addEventListener('pagehide', stopSpeaking);

/* Browsers do not say if a voice is female, so we recognise common female voice names. */
const FEMALE = /female|zira|hazel|susan|aria|jenny|michelle|libby|sonia|natasha|clara|neerja|rosa|blessica|samantha|victoria|karen|moira|tessa|veena|fiona|google us english/i;
let voiceName = store.get('voiceName', '');
let voiceRate = Number(store.get('voiceRate', 1)) || 1;

function loadVoices() {
  if (!('speechSynthesis' in window)) {
    $('voiceNote').textContent = 'Voice is not supported by this browser.';
    return;
  }
  const all = speechSynthesis.getVoices();
  if (!all.length) return;                          // they arrive a moment later
  const usable = all.filter(v => /^(en|fil|tl)/i.test(v.lang));
  const list = (usable.length ? usable : all).slice()
    .sort((a, b) => FEMALE.test(b.name) - FEMALE.test(a.name) || a.name.localeCompare(b.name));
  if (!list.some(v => v.name === voiceName)) voiceName = list[0].name;   // female first
  $('voiceSel').innerHTML = list.map(v =>
    `<option value="${esc(v.name)}">${FEMALE.test(v.name) ? '\u2640 ' : ''}${esc(v.name)} (${esc(v.lang)})</option>`).join('');
  $('voiceSel').value = voiceName;
  $('voiceNote').textContent = list.some(v => FEMALE.test(v.name)) ? ''
    : 'No female voice was recognised on this device. Add one in your device settings, or try Microsoft Edge.';
}
$('voiceSel').addEventListener('change', () => {
  voiceName = $('voiceSel').value;
  store.set('voiceName', voiceName);
  speak('Hello! I will be your campus guide.', true);
});
$('voiceRate').addEventListener('change', () => {
  voiceRate = Number($('voiceRate').value);
  store.set('voiceRate', voiceRate);
});
$('voiceTest').addEventListener('click', () => speak('Hello! The library is just ahead.', true));
function renderVoice() {
  $('voiceToggle').setAttribute('aria-pressed', String(voiceOn));
  $('voiceIcon').setAttribute('href', voiceOn ? '#i-sound' : '#i-mute');
  $('voiceLabel').textContent = voiceOn ? 'Voice on' : 'Voice off';
}
$('voiceToggle').addEventListener('click', () => {
  voiceOn = !voiceOn; store.set('voice', voiceOn); renderVoice();
  if (voiceOn) speak('Voice guide is on.', true);
  else stopSpeaking();
});

const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;
const MIC_ERRORS = {
  'not-allowed':'Microphone permission was denied. Allow it from the address bar.',
  'service-not-allowed':'This browser blocked voice search. Try Chrome or Edge.',
  'audio-capture':'No microphone was found.',
  'network':'Voice search needs an internet connection. If you are online, try Chrome or Edge.',
  'no-speech':'I did not hear anything. Tap the mic and speak.'
};
$('micBtn').addEventListener('click', () => {
  if (!Recognition) return setMsg('Voice search is not supported by this browser. Try Chrome or Edge.');
  if (activeRec) return activeRec.abort();          // tap again to cancel
  stopSpeaking();                                   // so the mic does not hear the guide
  const rec = new Recognition();
  rec.lang = 'en-PH';
  rec.interimResults = true;
  rec.maxAlternatives = 3;
  let heard = [], failed = '', timer = null;
  rec.onstart = () => {
    $('micBtn').classList.add('live');
    setMsg('Listening... say a place, e.g. "take me to the library".');
    timer = setTimeout(() => rec.stop(), 8000);     // never listen forever
  };
  rec.onresult = e => {
    const last = e.results[e.results.length - 1];
    heard = Array.from(last, a => a.transcript);
    $('search').value = heard[0];                   // show the words while you speak
    if (last.isFinal) rec.stop();
  };
  rec.onerror = e => { failed = e.error; };
  rec.onend = () => {
    clearTimeout(timer);
    activeRec = null;
    $('micBtn').classList.remove('live');
    if (heard.length) { setMsg(`Heard: "${heard[0]}"`); handleVoice(heard.find(h => findMatches(cleanSpeech(h)).length) || heard[0]); }
    else if (failed !== 'aborted') setMsg(MIC_ERRORS[failed || 'no-speech'] || 'I did not catch that. Please try again.');
    else setMsg('');
  };
  activeRec = rec;
  try { rec.start(); } catch { activeRec = null; setMsg('Voice search could not start. Please try again.'); }
});

const cleanSpeech = text => text.toLowerCase().replace(/[.?!]/g, '').trim()
  .replace(/^(please )?(where is|where's|take me to|go to|directions to|navigate to|route to|how do i get to|find|search|show me|show)\s+/, '')
  .replace(/^(the|a|an)\s+/, '');

function handleVoice(heard) {
  const said = heard.toLowerCase().replace(/[.?!]/g, '').trim();
  const wantsRoute = /\b(take me|go to|directions|navigate|route|how do i get)\b/.test(said);
  const term = cleanSpeech(heard);
  const near = term.match(/^(nearest|closest)\s+(.+)/);
  $('search').value = near ? near[2] : term;
  if (near) return nearest(near[2]);
  const loc = findMatches(term)[0];
  if (!loc) { setMsg(`I heard "${heard}" but found no matching place.`); return speak('Sorry, I could not find that place.'); }
  showDetails(loc);
  if (wantsRoute) startRouteTo(loc);
}

/* ---------- search ---------- */
const SYNONYMS = {
  cr:'restroom', toilet:'restroom', comfort:'restroom', 'comfort room':'restroom',
  food:'canteen', cafeteria:'canteen', toge:'canteen',
  comlab:'computer', gym:'gymnasium', nurse:'clinic',
  cat:'campus cat', cats:'campus cat', dog:'campus dog', dogs:'campus dog', chicken:'other animal',
  evac:'evacuation', evacuate:'evacuation', emergency:'evacuation', assembly:'evacuation',
  osas:'student affairs', csg:'central student government', avr:'audio and visual',
  hrm:'hrm laboratory', psych:'psychology', ted:'ted faculty', yes:'young educators',
  rotc:'rotc', gad:'gender and development', qa:'quality assurance', hostel:'hostel'
};
function findMatchEntries(raw) {
  const term = raw.trim().toLowerCase();
  if (!term) return [];
  const alt = SYNONYMS[term];
  const entries = [];
  locations.forEach(l => {
    const name = l.location_name.toLowerCase();
    const roomText = (l.rooms || []).map(r => [r.room_number, r.room_name, r.floor_label, r.room_type, r.notes].join(' ')).join(' ');
    const text = [l.location_name, l.department, l.category, l.description, l.floor_info, l.room_info, roomText].join(' ').toLowerCase();
    let score = 0;
    if (name === term) score = 100;
    else if (name.startsWith(term)) score = 80;
    else if (name.includes(term)) score = 60;
    else if (alt && String(l.category).toLowerCase().includes(alt)) score = 50;
    else if (term.length > 1 && text.includes(term)) score = 25;
    else if (alt && text.includes(alt)) score = 20;
    if (score) entries.push({ l, room: null, score });

    (l.rooms || []).forEach(r => {
      const num = String(r.room_number || '').toLowerCase();
      const rname = String(r.room_name || '').toLowerCase();
      const rtext = [r.building_name, r.floor_label, r.room_number, r.room_name, r.room_type, r.notes].join(' ').toLowerCase();
      let rscore = 0;
      if (num && num === term) rscore = 98;
      else if (rname === term) rscore = 96;
      else if (rname.startsWith(term) || (num && num.startsWith(term))) rscore = 84;
      else if (rname.includes(term)) rscore = 68;
      else if (alt && (rname.includes(alt) || String(r.room_type || '').toLowerCase().includes(alt))) rscore = 55;
      else if (term.length > 2 && rtext.includes(term)) rscore = 35;
      if (rscore) entries.push({ l, room: r, score: rscore });
    });
  });
  return entries.sort((a, b) => b.score - a.score);
}
const findMatches = raw => {
  const seen = new Set(), out = [];
  findMatchEntries(raw).forEach(e => { if (!seen.has(e.l.id)) { seen.add(e.l.id); out.push(e.l); } });
  return out;
};

function itemHtml(l, room = null) {
  const crowd = crowdOf(l);
  const title = room ? `${room.room_number ? room.room_number + ' - ' : ''}${room.room_name}` : l.location_name;
  const sub = room
    ? `${l.location_name} \u00b7 ${room.floor_label}`
    : `${l.department || l.category || ''}${l.rooms?.length ? ` \u00b7 ${l.rooms.length} rooms` : ''}`;
  const cat = room?.room_type || l.category;
  return `<button type="button" data-id="${l.id}"${room ? ` data-room="${room.id}"` : ''} class="${selected?.id === l.id && !room ? 'sel' : ''}">` +
    `<span class="mini" style="${colorVars(l.marker_color)}">${svg(iconId(cat))}</span>` +
    `<span class="grow">${esc(title)}<small>${esc(sub)}</small></span>` +
    (favorites.includes(l.id) ? '<svg class="ico heart" role="img" aria-label="Saved"><use href="#i-heart"/></svg>' : '') +
    (crowd ? `<span class="tag ${crowd}">${crowd}</span>` : '') + '</button>';
}

function renderSuggest() {
  const found = findMatchEntries($('search').value).slice(0, 8);
  $('suggest').innerHTML = found.map(e => itemHtml(e.l, e.room)).join('');
  $('suggest').hidden = !found.length;
}
$('search').addEventListener('input', () => {
  $('searchErr').textContent = ''; $('searchForm').classList.remove('bad'); renderSuggest();
});
$('search').addEventListener('focus', renderSuggest);
$('search').addEventListener('keydown', e => { if (e.key === 'Escape') $('suggest').hidden = true; });
document.addEventListener('click', e => { if (!$('searchForm').contains(e.target)) $('suggest').hidden = true; });

function searchError(text) {
  $('searchErr').textContent = text;
  $('searchForm').classList.add('bad');
  $('search').focus();
  speak(text);
}
$('searchForm').addEventListener('submit', e => {
  e.preventDefault();
  const term = $('search').value.trim();
  if (!term) return searchError('Please input a place name.');
  const found = findMatchEntries(term);
  if (!found.length) return searchError('No match found. Try "library", "gym", "315", or "evacuation".');
  $('suggest').hidden = true;
  if (found.length > 1) setMsg(`${found.length} matches. Showing the best one.`);
  const best = found[0];
  showDetails(best.l, true, best.room);
});

/* Any list of places: click selects it, hover shows its photo. */
['list', 'saved', 'suggest'].forEach(id => {
  $(id).addEventListener('click', e => {
    const b = e.target.closest('[data-id]');
    if (!b) return;
    const loc = byId(b.dataset.id);
    if (!loc) return;
    const room = b.dataset.room ? roomById(loc, b.dataset.room) : null;
    $('suggest').hidden = true; hideHover(); showDetails(loc, true, room);
  });
  const over = e => {
    const b = e.target.closest('[data-id]');
    const loc = b && byId(b.dataset.id);
    if (loc && canHover) showHover(loc, b.getBoundingClientRect());
  };
  $(id).addEventListener('mouseover', over);
  $(id).addEventListener('focusin', over);
  $(id).addEventListener('mouseout', hideHover);
  $(id).addEventListener('focusout', hideHover);
});

/* ---------- hover photo preview ---------- */
function showHover(loc, rect) {
  const p = (photosBy.get(loc.id) || [])[0];
  const card = $('hovercard');
  card.innerHTML = (p ? `<img src="${esc(p.url)}" alt="">` : `<div class="nophoto">${svg('i-photo')}No photo yet</div>`) +
    `<b>${esc(loc.location_name)}</b><small>${esc(loc.category || '')}${crowdOf(loc) ? ' &middot; ' + crowdOf(loc) : ''}</small>`;
  card.hidden = false;
  const w = card.offsetWidth, h = card.offsetHeight;
  let x = rect.right + 12;
  if (x + w > innerWidth - 8) x = Math.max(8, rect.left - w - 12);
  card.style.left = x + 'px';
  card.style.top = Math.max(8, Math.min(rect.top, innerHeight - h - 8)) + 'px';
  const img = card.querySelector('img');
  if (img) img.onload = () => { card.style.top = Math.max(8, Math.min(rect.top, innerHeight - card.offsetHeight - 8)) + 'px'; };
}
function hideHover() { $('hovercard').hidden = true; }

/* ---------- markers, chips, lists ---------- */
function pinIcon(loc, isSel) {
  const size = isSel ? 44 : 32, crowd = crowdOf(loc);
  return L.divIcon({
    className: '',
    html: `<span class="pin${isSel ? ' sel' : ''}${isAnimal(loc) ? ' animal' : ''}" style="${colorVars(loc.marker_color)};width:${size}px;height:${size}px">${svg(iconId(loc.category))}` +
      (crowd && crowd !== 'quiet' ? `<i class="dot ${crowd}"></i>` : '') + '</span>',
    iconSize: [size, size], iconAnchor: [size / 2, size / 2]
  });
}
function renderMarkers() {
  markerById.forEach(m => map.removeLayer(m));
  markerById.clear();
  const shown = visible();
  if (selected && !shown.includes(selected)) shown.push(selected);
  shown.forEach(loc => {
    const isSel = selected?.id === loc.id;
    const m = L.marker(pos(loc), { icon: pinIcon(loc, isSel), alt: loc.location_name, zIndexOffset: isSel ? 800 : 0 }).addTo(map);
    m.on('click', () => { hideHover(); showDetails(loc, false); });
    m.on('mouseover', () => { if (canHover) showHover(loc, m.getElement().firstChild.getBoundingClientRect()); });
    m.on('mouseout', hideHover);
    markerById.set(loc.id, m);
  });
}
function renderChips() {
  const items = [{ name:'', label:'All', icon:'i-all' },
    ...categories.map(c => ({ name:c.category_name, label:c.category_name, icon:iconId(c.category_name) }))];
  $('chips').innerHTML = items.map(i =>
    `<button type="button" data-filter="${esc(i.name)}" aria-pressed="${filter === i.name}">${svg(i.icon)}${esc(i.label)}</button>`).join('');
}
function renderLegend() {
  $('legend').innerHTML = '<h4>Legend</h4>' + categories.map(c =>
    `<div><span class="sw" style="${colorVars(c.marker_color)}">${svg(iconId(c.category_name))}</span>${esc(c.category_name)}</div>`).join('') +
    '<div><span class="evac-sym area"></span>Evacuation Area</div>' +
    '<div><span class="evac-sym line"></span>Exit Line to Evacuation Area</div>' +
    '<div><span class="tag moderate">moderate</span><span class="tag crowded">crowded</span></div>';
}
function renderList() {
  const rows = visible();
  $('total').textContent = `(${rows.length})`;
  $('list').innerHTML = rows.length ? rows.map(itemHtml).join('') : '<span class="empty">No places match this filter.</span>';
  const saved = favorites.map(byId).filter(Boolean);
  const seen = recent.filter(id => !favorites.includes(id)).map(byId).filter(Boolean);
  $('savedPanel').hidden = !saved.length && !seen.length;
  $('saved').innerHTML =
    (saved.length ? `<h4 class="sub fav">${svg('i-heart')}Saved (${saved.length})</h4>` + saved.map(itemHtml).join('') : '') +
    (seen.length ? `<h4 class="sub">${svg('i-clock')}Recently viewed</h4>` + seen.map(itemHtml).join('') : '');
}
$('chips').addEventListener('click', e => {
  const b = e.target.closest('[data-filter]');
  if (!b) return;
  filter = b.dataset.filter;
  if (selected && !inFilter(selected)) clearSelection();
  renderChips(); renderMarkers(); renderList();
  if (filter === 'Evacuation') toggleEvacuation(true);
});
$('accessibleOnly').addEventListener('change', () => { renderMarkers(); renderList(); });

/* ---------- nearest shortcuts ---------- */
const QUICK = [
  ['Evacuation','Evacuation'], ['Clinic','Clinic'], ['Library','Library'],
  ['Canteen','Canteen'], ['Gymnasium','Gym'], ['Restroom','Nearest CR'],
  ['Parking','Parking'], ['Entrance','Gate'], ['__animals','Animals']
];
$('quick').innerHTML = QUICK.map(([c, label]) => `<button type="button" data-cat="${c}">${svg(c === '__animals' ? 'l-cat' : iconId(c))}${label}</button>`).join('');
$('quick').addEventListener('click', e => {
  const b = e.target.closest('[data-cat]');
  if (!b) return;
  if (b.dataset.cat === '__animals') showAnimals();
  else nearest(b.dataset.cat);
});
function showAnimals() {
  const found = locations.filter(isAnimal);
  if (!found.length) return setMsg('No animals are pinned yet.');
  clearSelection(); clearRoute();
  filter = '__animals';
  renderChips(); renderMarkers(); renderList();
  if (isMobile()) setSheet(false);
  map.fitBounds(L.latLngBounds(found.map(pos)).pad(0.3), { maxZoom: 19 });
  setMsg(`${found.length} animal pin(s) on the map. Tap "All" to show every place.`);
}
function nearest(word) {
  const w = word.trim().toLowerCase(), key = SYNONYMS[w] || w;
  let found = locations.map(l => {
    if (String(l.category).toLowerCase() === key) return { l, room: null };
    const rm = (l.rooms || []).find(r =>
      String(r.room_type || '').toLowerCase() === key || String(r.room_name || '').toLowerCase().includes(key));
    return rm ? { l, room: rm } : null;
  }).filter(Boolean);
  if (!found.length) found = findMatchEntries(word).map(e => ({ l: e.l, room: e.room }));
  found = found.filter(e => e.l.status !== 'closed' && (!$('accessibleOnly').checked || e.l.is_accessible));
  if (!found.length) return setMsg(`No open "${word}" found.`);
  const from = userPos && BOUNDS.pad(0.6).contains(userPos) ? userPos : CIRCLE;
  const rank = e => distanceM(from, pos(e.l)) + (crowdOf(e.l) === 'crowded' ? 150 : 0);
  found.sort((a, b) => rank(a) - rank(b));
  const best = found[0];
  showDetails(best.l, true, best.room);
  const label = best.room ? `${best.room.room_name} (${best.l.location_name}, ${best.room.floor_label})` : best.l.location_name;
  const text = `${label} is the best nearby choice, about ${fmtDist(distanceM(from, pos(best.l)))} from ${from === CIRCLE ? 'the campus circle' : 'you'}.`;
  setMsg(text); speak(text);
}

/* ---------- explorer stamp card ---------- */
const STAMP_GOAL = 7;
let stamps = store.get('stamps', []);
function renderStamps(fresh = false) {
  const n = Math.min(stamps.length, STAMP_GOAL);
  $('stampCount').textContent = `${n}/${STAMP_GOAL}`;
  $('stamps').innerHTML = Array.from({ length: STAMP_GOAL }, (_, i) =>
    `<span class="${i < n ? 'got' : ''}${fresh && i === n - 1 ? ' fresh' : ''}">${svg('l-paw')}</span>`).join('');
  const full = n === STAMP_GOAL;
  $('stampNote').textContent = full ? 'Card full! You are a campus explorer!' : `Open ${STAMP_GOAL - n} more place(s) to fill your card.`;
  $('awardBtns').hidden = !full;
}
function addStamp(id) {
  if (stamps.includes(id) || stamps.length >= STAMP_GOAL) return;
  stamps.push(id);
  store.set('stamps', stamps);
  renderStamps(true);
  if (stamps.length === STAMP_GOAL) setTimeout(showAward, 700);
  else setMsg(`New paw stamp! ${stamps.length}/${STAMP_GOAL}`);
}
function showAward() {
  if ($('awardDialog').open) return;
  const cat = $('heroCat').cloneNode(true);       // the "Where to?" cat celebrates
  cat.removeAttribute('id');
  cat.setAttribute('class', 'mascot party');
  $('awardCat').replaceChildren(cat);
  const colors = ['#F8D3DD', '#EA9CAF', '#D56989', '#9c3d60'];
  $('confetti').innerHTML = Array.from({ length: 28 }, (_, i) =>
    `<i style="left:${(i * 37) % 100}%;background:${colors[i % 4]};animation-delay:${(i % 9) / 8}s"></i>`).join('');
  $('awardDialog').showModal();
  speak('Card full! You are a campus explorer!');
}
$('awardClose').addEventListener('click', () => $('awardDialog').close());
$('awardShow').addEventListener('click', showAward);
$('awardReset').addEventListener('click', () => { stamps = []; store.set('stamps', stamps); renderStamps(); });
$('heroSearch').addEventListener('click', () => { if (isMobile()) setSheet(false); $('search').focus(); });

/* the category chips scroll with the mouse wheel, without a visible scroll bar */
$('chips').addEventListener('wheel', e => {
  if (Math.abs(e.deltaY) <= Math.abs(e.deltaX)) return;
  e.preventDefault();
  $('chips').scrollLeft += e.deltaY;
}, { passive: false });
let dragX = null, dragged = false;
$('chips').addEventListener('pointerdown', e => { if (e.pointerType === 'mouse') { dragX = e.clientX; dragged = false; } });
window.addEventListener('pointermove', e => {
  if (dragX === null) return;
  if (!dragged && Math.abs(e.clientX - dragX) < 6) return;
  dragged = true;
  $('chips').scrollLeft -= e.clientX - dragX;
  dragX = e.clientX;
});
window.addEventListener('pointerup', () => { dragX = null; setTimeout(() => { dragged = false; }); });
$('chips').addEventListener('click', e => { if (dragged) e.stopImmediatePropagation(); }, true);

/* ---------- panels ---------- */
function setSheet(open) {
  $('side').classList.toggle('collapsed', !open);
  $('handle').setAttribute('aria-expanded', String(open));
  $('handleText').textContent = open ? 'Hide panel' : 'Show details and places';
  setTimeout(() => map.invalidateSize(), 260);
}
$('handle').addEventListener('click', () => setSheet($('side').classList.contains('collapsed')));
if (!isMobile()) setSheet(true);

function setTab(name) {
  document.querySelectorAll('[data-tab]').forEach(b => b.classList.toggle('on', b.dataset.tab === name));
  document.querySelectorAll('[data-view]').forEach(v => { v.hidden = v.dataset.view !== name; });
  $('side').scrollTop = 0;
}
document.querySelector('.tabs').addEventListener('click', e => {
  const b = e.target.closest('[data-tab]');
  if (b) { setTab(b.dataset.tab); setSheet(true); }
});

/* ---------- details ---------- */
function photoBlock(loc) {
  curPhotos = photosBy.get(loc.id) || [];
  curIdx = 0;
  if (!curPhotos.length) return `<div class="photo none">${svg('i-photo')}<span>No photo of this place yet.</span></div>`;
  const p = curPhotos[0];
  let html = `<figure class="photo"><img id="photoImg" src="${esc(p.url)}" alt="${esc(p.caption || loc.location_name)}" title="Click to see the full photo">` +
    `<figcaption id="photoCap">${esc(p.caption || '')}</figcaption></figure>`;
  if (curPhotos.length > 1) html += '<div class="thumbs">' + curPhotos.map((q, i) =>
    `<button type="button" data-thumb="${i}" class="${i ? '' : 'on'}" aria-label="Photo ${i + 1}"><img src="${esc(q.url)}" alt=""></button>`).join('') + '</div>';
  return html;
}
function setPhoto(i) {
  const p = curPhotos[i];
  if (!p || curIdx === i) return;
  curIdx = i;
  $('photoImg').src = p.url;
  $('photoImg').alt = p.caption || '';
  $('photoCap').textContent = p.caption || '';
  document.querySelectorAll('.thumbs button').forEach((b, j) => b.classList.toggle('on', j === i));
}

function crowdText(loc) {
  const c = crowdBy.get(loc.id);
  return c ? `<span class="tag ${c.level}">${c.level}</span> ${c.reports} report(s) in the last hour` : 'No reports in the last hour';
}

let activeFloor = '', activeRoomId = null;

function roomDirectoryBlock(loc) {
  const rooms = loc.rooms || [];
  if (!rooms.length) return '';
  const floors = [];
  rooms.forEach(r => { if (r.floor_label && !floors.includes(r.floor_label)) floors.push(r.floor_label); });
  if (activeFloor && !floors.includes(activeFloor)) activeFloor = '';
  const shown = activeFloor ? rooms.filter(r => r.floor_label === activeFloor) : rooms;
  return `<div class="dir">
    <div class="dir-head"><b>Floors &amp; Rooms</b><small>${rooms.length} listed</small></div>
    <div class="floortabs">
      <button type="button" data-floor="" aria-pressed="${activeFloor === ''}">All (${rooms.length})</button>
      ${floors.map(f => `<button type="button" data-floor="${esc(f)}" aria-pressed="${activeFloor === f}">${esc(f)}</button>`).join('')}
    </div>
    <ul class="roomlist">
      ${shown.map(r => `<li class="room${activeRoomId === r.id ? ' hit' : ''}" data-room-item="${r.id}">
        <span class="rnum">${esc(r.room_number || r.floor_label)}</span>
        <span class="rinfo"><b>${esc(r.room_name)}</b><small>${esc(r.floor_label)}${r.room_type ? ' \u00b7 ' + esc(r.room_type) : ''}${r.notes ? ' \u00b7 ' + esc(r.notes) : ''}</small></span>
      </li>`).join('')}
    </ul>
  </div>`;
}

function renderDetails(loc) {
  const rows = [
    ['Category', loc.category], ['Building', loc.department],
    ['Floor', loc.floor_info], ['Room / Area', loc.room_info],
    ['Status', loc.status], ['Accessible', loc.is_accessible ? 'Yes' : 'Not confirmed'],
    ['Hours', loc.opening_hours], ['Contact', loc.contact_info], ['Updated', loc.updated_at]
  ].filter(r => r[1]);
  const animal = isAnimal(loc);
  if (animal) rows.splice(0, rows.length, ...[
    ['Animal', loc.category], ['Usually at', loc.department], ['Floor', loc.floor_info],
    ['Spot / Room', loc.room_info], ['Usual time', loc.opening_hours], ['Updated', loc.updated_at]
  ].filter(r => r[1]));
  const ll = `${loc.latitude},${loc.longitude}`, fav = favorites.includes(loc.id);

  $('details').className = '';
  $('details').innerHTML =
    photoBlock(loc) +
    `<div class="d-title"><span class="d-badge" style="${colorVars(loc.marker_color)}">${svg(iconId(loc.category))}</span>` +
    `<div><b>${esc(loc.location_name)}</b><small>${esc(loc.department || loc.category || '')}</small></div></div>` +
    (loc.description ? `<p class="d-desc">${esc(loc.description)}</p>` : '') +
    '<dl class="rows">' + rows.map(([k, v]) => `<dt>${k}</dt><dd>${esc(v)}</dd>`).join('') + '</dl>' +
    roomDirectoryBlock(loc) +
    (animal ? '<p class="warn">Be gentle: please do not chase or feed without permission.</p>' :
      `<div class="crowd"><b>How crowded is it?</b><p id="crowdNow">${crowdText(loc)}</p>` +
      '<div class="three">' + ['quiet', 'moderate', 'crowded'].map(l => `<button type="button" data-crowd="${l}">${l}</button>`).join('') + '</div></div>') +
    (loc.category === 'Evacuation' ? `<button type="button" class="btn alt" data-act="evac">${svg('i-evacuation')}${evacOn ? 'Hide exit lines' : 'Show evacuation area & exit lines'}</button>` : '') +
    `<button type="button" class="btn" data-act="go">${svg('i-route')}Directions to here</button>` +
    '<div class="two">' +
    `<button type="button" class="btn ghost favbtn" data-act="fav" aria-pressed="${fav}">${svg('i-heart')}${fav ? 'Saved' : 'Save'}</button>` +
    `<button type="button" class="btn ghost" data-act="share">${svg('i-share')}Share</button>` +
    `<button type="button" class="btn ghost" data-act="say">${svg('i-sound')}Listen</button>` +
    `<button type="button" class="btn ghost" data-act="report">${svg('i-flag')}Report</button>` +
    `<a class="btn line" target="_blank" rel="noopener" href="https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=${ll}">${svg('i-eye')}Street view</a>` +
    `<a class="btn line" target="_blank" rel="noopener" href="https://www.google.com/maps/dir/?api=1&destination=${ll}&travelmode=walking">${svg('i-ext')}Google Maps</a>` +
    '</div>';
  if (activeRoomId) {
    const hit = $('details').querySelector(`[data-room-item="${activeRoomId}"]`);
    if (hit) hit.scrollIntoView({ block: 'nearest' });
  }
}

function showDetails(loc, move = true, room = null) {
  selected = loc;
  activeFloor = room ? room.floor_label : '';
  activeRoomId = room ? room.id : null;
  recent = [loc.id, ...recent.filter(i => i !== loc.id)].slice(0, 5);
  store.set('recent', recent);
  addStamp(loc.id);
  setTab('explore');
  renderDetails(loc);
  renderMarkers(); renderList();
  if (isMobile()) setSheet(true);
  if (move) map.setView(pos(loc), 19, { animate: false });
  else map.panTo(pos(loc));
  if (loc.category === 'Evacuation') toggleEvacuation(true);
  if (!room) $('details').closest('.panel').scrollIntoView({ block: 'start' });
  speak(room
    ? `${room.room_name}, ${room.floor_label}, ${loc.location_name}`
    : loc.location_name + (loc.floor_info ? `, ${loc.floor_info}` : ''));
}
function clearSelection() {
  selected = null;
  activeFloor = '';
  activeRoomId = null;
  $('details').className = 'empty';
  $('details').textContent = 'Tap a marker, a list item or a search result to see its photo and details.';
}

$('details').addEventListener('mouseover', e => {
  const t = e.target.closest('[data-thumb]');
  if (t) setPhoto(Number(t.dataset.thumb));
});
$('details').addEventListener('click', async e => {
  if (e.target.id === 'photoImg') return openLightbox();
  const b = e.target.closest('button');
  if (!b || !selected) return;
  const loc = selected;
  if (b.dataset.floor !== undefined) {
    activeFloor = b.dataset.floor;
    activeRoomId = null;
    return renderDetails(loc);
  }
  if (b.dataset.thumb) return setPhoto(Number(b.dataset.thumb));
  if (b.dataset.crowd) {
    try {
      setMsg((await post('crowd_report', { location_id: loc.id, level: b.dataset.crowd })).message);
      await loadCrowd();
    } catch (err) { setMsg(err.message); }
    $('message').scrollIntoView({ block: 'nearest' });
    return;
  }
  const act = b.dataset.act;
  if (act === 'evac') { toggleEvacuation(); renderDetails(loc); }
  if (act === 'go') startRouteTo(loc);
  if (act === 'say') utterance && !$('stopTalk').hidden ? stopSpeaking() : speak([loc.location_name, loc.description, loc.floor_info, loc.opening_hours].filter(Boolean).join('. '), true);
  if (act === 'fav') {
    favorites = favorites.includes(loc.id) ? favorites.filter(i => i !== loc.id) : [loc.id, ...favorites];
    store.set('favorites', favorites); renderDetails(loc); renderList();
    setMsg(favorites.includes(loc.id) ? `${loc.location_name} saved to My Places.` : `${loc.location_name} removed from saved.`);
  }
  if (act === 'share') {
    const link = `${location.origin}${location.pathname}?to=${loc.id}`;
    try {
      if (navigator.share) await navigator.share({ title: loc.location_name, url: link });
      else { await navigator.clipboard.writeText(link); setMsg('Link copied.'); }
    } catch (err) { if (err.name !== 'AbortError') prompt('Copy this link:', link); }
  }
  if (act === 'report') {
    $('reportForm').reset(); $('typeErr').textContent = ''; $('textErr').textContent = '';
    $('reportPlace').textContent = loc.location_name;
    $('reportForm').dataset.id = loc.id;
    $('reportDialog').showModal();
  }
});

/* ---------- report form ---------- */
$('reportCancel').addEventListener('click', () => $('reportDialog').close());
$('reportForm').addEventListener('submit', async e => {
  e.preventDefault();
  const type = $('reportType').value, text = $('reportText').value.trim();
  $('typeErr').textContent = type ? '' : 'Please choose a problem type.';
  $('textErr').textContent = text.length >= 5 ? '' : 'Please input the details (at least 5 characters).';
  if (!type || text.length < 5) return;
  try {
    const r = await post('feedback', { location_id: Number($('reportForm').dataset.id), report_type: type, message: text });
    $('reportDialog').close(); setMsg(r.message);
  } catch (err) { $('textErr').textContent = err.message; }
});

/* ---------- lightbox ---------- */
function openLightbox() {
  const p = curPhotos[curIdx];
  if (!p) return;
  $('lbImg').src = p.url;
  $('lbImg').alt = p.caption || '';
  $('lbCap').textContent = p.caption || selected?.location_name || '';
  $('lightbox').hidden = false;
  $('lbClose').focus();
}
const closeLightbox = () => { $('lightbox').hidden = true; };
$('lbClose').addEventListener('click', closeLightbox);
$('lightbox').addEventListener('click', e => { if (e.target === $('lightbox')) closeLightbox(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });

/* ---------- locator (my position) ---------- */
function locatorIcon(walking) {
  return L.divIcon({
    className: '',
    html: `<span class="loc${walking ? ' walking' : ''}"><i class="ground"></i><span class="you ${locator}">${svg('l-' + locator)}</span></span>`,
    iconSize: [50, 60], iconAnchor: [25, 58]            // the tip of the pin marks the position
  });
}
let startMarker = null;
function renderLocatorChoices() {
  $('locatorIcon').setAttribute('href', '#l-' + locator);
  $('locatorChoices').innerHTML = Object.entries(LOCATORS).map(([k, name]) =>
    `<button type="button" data-loc="${k}" aria-pressed="${k === locator}"><span class="you ${k}">${svg('l-' + k)}</span>${name}</button>`).join('');
}
$('locatorChoices').addEventListener('click', e => {
  const b = e.target.closest('[data-loc]');
  if (!b) return;
  locator = b.dataset.loc;
  store.set('locator', locator);
  renderLocatorChoices();
  if (userMarker) userMarker.setIcon(locatorIcon(watchId !== null));
  if (previewMarker) previewMarker.setIcon(locatorIcon(true));
  if (startMarker) startMarker.setIcon(locatorIcon(false));
});

function setUser(p) {
  userPos = [p.coords.latitude, p.coords.longitude];
  if (!userMarker) {
    accCircle = L.circle(userPos, { radius: p.coords.accuracy, color: MAROON, weight: 1, fillColor: '#D56989', fillOpacity: .18, interactive: false }).addTo(map);
    userMarker = L.marker(userPos, { icon: locatorIcon(watchId !== null), zIndexOffset: 1200, alt: 'You are here' }).addTo(map).bindPopup('You are here');
  } else {
    userMarker.setLatLng(userPos);
    accCircle.setLatLng(userPos).setRadius(p.coords.accuracy);
  }
}
const GEO_ERRORS = { 1:'Location permission was denied.', 2:'Your position is unavailable. Turn on location services.', 3:'Finding your location took too long. Try again.' };
function locate() {
  return new Promise((resolve, reject) => {
    if (!navigator.geolocation) return reject(new Error('GPS is not supported by this browser.'));
    setMsg('Finding your location...');
    navigator.geolocation.getCurrentPosition(
      p => { setUser(p); setMsg(`Location accuracy about ${Math.round(p.coords.accuracy)} m.`); resolve(userPos); },
      err => reject(new Error(GEO_ERRORS[err.code] || 'Unable to get your location.')),
      { enableHighAccuracy: true, timeout: 12000 });
  });
}
$('gpsButton').addEventListener('click', async () => {
  try {
    await locate();
    if (BOUNDS.pad(0.6).contains(userPos)) map.setView(userPos, 18);
    else setMsg('You are outside the campus area.');
  } catch (e) { setMsg(e.message); }
});

/* ---------- routing ---------- */
function distanceM(a, b) {
  const R = 6371000, rad = x => x * Math.PI / 180;
  const dLat = rad(b[0] - a[0]), dLng = rad(b[1] - a[1]);
  const h = Math.sin(dLat / 2) ** 2 + Math.cos(rad(a[0])) * Math.cos(rad(b[0])) * Math.sin(dLng / 2) ** 2;
  return 2 * R * Math.asin(Math.sqrt(h));
}
const pathLength = pts => pts.slice(1).reduce((sum, p, i) => sum + distanceM(pts[i], p), 0);

/* shortest distance in metres from a point to a line */
function distToPath(p, pts) {
  const k = Math.cos(p[0] * Math.PI / 180) * 111320;
  const xy = q => [(q[1] - p[1]) * k, (q[0] - p[0]) * 110540];
  let best = Infinity;
  for (let i = 1; i < pts.length; i++) {
    const [ax, ay] = xy(pts[i - 1]), [bx, by] = xy(pts[i]);
    const dx = bx - ax, dy = by - ay, len = dx * dx + dy * dy;
    const t = len ? Math.max(0, Math.min(1, -(ax * dx + ay * dy) / len)) : 0;
    best = Math.min(best, Math.hypot(ax + t * dx, ay + t * dy));
  }
  return best;
}

function stepText(s) {
  const turn = s.maneuver.modifier || '', road = s.name ? ` on ${s.name}` : '';
  if (s.maneuver.type === 'depart') return `Start walking${road}`;
  if (s.maneuver.type === 'arrive') return 'You arrive at your destination';
  if (turn === 'straight') return `Continue straight${road}`;
  if (turn === 'uturn') return `Turn around${road}`;
  return turn ? `Turn ${turn}${road}` : `Continue${road}`;
}

async function fetchRoutes(from, to) {
  const url = `${ROUTER}${from[1]},${from[0]};${to[1]},${to[0]}?overview=full&geometries=geojson&steps=true&alternatives=3`;
  const abort = new AbortController(), timer = setTimeout(() => abort.abort(), 9000);
  try {
    const res = await fetch(url, { signal: abort.signal });
    const data = await res.json();
    if (data.code !== 'Ok') return [];
    return data.routes.map(r => {
      const points = [from, ...r.geometry.coordinates.map(c => [c[1], c[0]]), to];
      const steps = r.legs[0].steps.map(s => ({
        text: stepText(s), dist: s.distance, at: [s.maneuver.location[1], s.maneuver.location[0]]
      }));
      return { points, steps, dist: pathLength(points), straight: false };
    });
  } catch { return []; }
  finally { clearTimeout(timer); }
}

/* crowded places that a route walks past (the destination itself is not counted) */
function busyAlong(route, dest) {
  return locations.filter(l => l.id !== dest.id && ['crowded', 'moderate'].includes(crowdOf(l)) && distToPath(pos(l), route.points) < 25);
}
const busyScore = list => list.reduce((s, l) => s + (crowdOf(l) === 'crowded' ? 2 : 1), 0);

function fillSelects() {
  const keepFrom = $('fromSel').value, keepTo = $('toSel').value;
  const opts = locations.map(l => `<option value="${l.id}">${esc(l.location_name)}</option>`).join('');
  $('fromSel').innerHTML = '<option value="">Choose a starting point</option><option value="gps">My current location</option>' + opts;
  $('toSel').innerHTML = '<option value="">Choose a destination</option>' + opts;
  $('fromSel').value = keepFrom || 'gps';
  $('toSel').value = keepTo;
}

function startRouteTo(loc) {
  setTab('route'); setSheet(true);
  $('toSel').value = loc.id;
  $('routeForm').requestSubmit();
}

$('routeForm').addEventListener('submit', async e => {
  e.preventDefault();
  const fromValue = $('fromSel').value, dest = byId($('toSel').value);
  $('fromErr').textContent = fromValue ? '' : 'Please choose a starting point.';
  $('toErr').textContent = dest ? '' : 'Please choose a destination.';
  if (!fromValue || !dest) return;
  if (Number(fromValue) === dest.id) { $('toErr').textContent = 'Start and destination must be different.'; return; }

  clearRoute();
  const token = ++routeToken;
  let from;
  try {
    from = fromValue === 'gps' ? await locate() : pos(byId(fromValue));
    if (fromValue === 'gps' && !BOUNDS.pad(0.6).contains(from)) throw new Error('You are outside the campus area.');
  } catch (err) {
    $('fromErr').textContent = `${err.message} Please choose a starting point from the list.`;
    return;
  }
  setMsg('Finding the best walking route...');
  let found = await fetchRoutes(from, pos(dest));
  if (token !== routeToken) return;
  const fallback = !found.length;
  if (fallback) {
    const points = [from, pos(dest)];
    found = [{ points, steps: [{ text: `Head toward ${dest.location_name}`, dist: pathLength(points), at: from }], dist: pathLength(points), straight: true }];
  }
  found.forEach(r => { r.busy = busyAlong(r, dest); });
  const calm = document.querySelector('[name=mode]:checked').value === 'calm';
  found.sort((a, b) => calm ? (busyScore(a.busy) - busyScore(b.busy)) || (a.dist - b.dist) : a.dist - b.dist);
  routes = found; routeIdx = 0; routeDest = dest;

  const warn = [];
  if (fallback) warn.push('Walking paths are unavailable right now, so this is a straight-line estimate.');
  if (calm && found.length === 1) warn.push('Only one walking route is available for this trip.');
  if (crowdOf(dest) === 'crowded') {
    const other = locations.filter(l => l.id !== dest.id && l.category === dest.category && l.status !== 'closed' && crowdOf(l) !== 'crowded')
      .sort((a, b) => distanceM(from, pos(a)) - distanceM(from, pos(b)))[0];
    warn.push(`${dest.location_name} is reported crowded.` + (other ? ` You could try ${other.location_name}.` : ''));
  }
  $('routeWarn').innerHTML = warn.map(w => `<p class="warn">${esc(w)}</p>`).join('');
  $('routeResult').hidden = false;
  setMsg('');
  drawRoutes();
  speak(`Route to ${dest.location_name}. ${fmtDist(routes[0].dist)}, about ${fmtMin(routes[0].dist)}.`);
});

function drawRoutes() {
  routeLayer.clearLayers();
  const best = routes[routeIdx];
  routes.forEach((r, i) => {
    if (i !== routeIdx) L.polyline(r.points, { color: '#D56989', weight: 5, opacity: .6 })
      .on('click', () => { routeIdx = i; drawRoutes(); }).addTo(routeLayer);
  });
  L.polyline(best.points, { color: '#fff', weight: 10, interactive: false }).addTo(routeLayer);
  L.polyline(best.points, { color: MAROON, weight: 6, dashArray: best.straight ? '1 12' : null, lineCap: 'round' }).addTo(routeLayer);

  const shortest = Math.min(...routes.map(r => r.dist));
  $('routeOptions').innerHTML = routes.map((r, i) =>
    `<button type="button" data-route="${i}" aria-pressed="${i === routeIdx}"><b>${fmtMin(r.dist)} &middot; ${fmtDist(r.dist)}</b>` +
    `<small>${r.dist === shortest ? 'Fastest' : 'Alternative'} &middot; ${r.busy.length ? 'passes ' + r.busy.length + ' busy place(s)' : 'no crowd reports on the way'}</small></button>`).join('');
  $('steps').innerHTML = best.steps.map(s => `<li>${esc(s.text)}${s.dist > 1 ? ` <small>${fmtDist(s.dist)}</small>` : ''}</li>`).join('');

  // your chosen locator marks where you are starting from (GPS uses the live marker)
  if (startMarker) { map.removeLayer(startMarker); startMarker = null; }
  if ($('fromSel').value !== 'gps') {
    startMarker = L.marker(best.points[0], { icon: locatorIcon(false), zIndexOffset: 1300, interactive: false }).addTo(map);
  }
  showCard('Destination', routeDest.location_name, best.dist);
  map.fitBounds(L.latLngBounds(best.points).pad(0.3), { maxZoom: 19 });
}
function showCard(label, name, dist) {
  $('rcLabel').textContent = label;
  $('rcName').textContent = name;
  $('rcDist').textContent = fmtDist(dist);
  $('rcTime').textContent = fmtMin(dist);
  $('routecard').hidden = false;
}
$('routeOptions').addEventListener('click', e => {
  const b = e.target.closest('[data-route]');
  if (!b) return;
  stopMoving(); routeIdx = Number(b.dataset.route); drawRoutes();
});

function stopMoving() {
  if (watchId !== null) { navigator.geolocation.clearWatch(watchId); watchId = null; }
  cancelAnimationFrame(previewTimer);
  if (previewMarker) { map.removeLayer(previewMarker); previewMarker = null; }
  if (userMarker) userMarker.setIcon(locatorIcon(false));
  if (startMarker) startMarker.setOpacity(1);
  $('walkBtn').textContent = 'Start walking (live GPS)';
}
function clearRoute() {
  stopMoving();
  routeToken++;
  routeLayer.clearLayers();
  if (startMarker) { map.removeLayer(startMarker); startMarker = null; }
  routes = []; routeDest = null;
  $('routeResult').hidden = true;
  $('routecard').hidden = true;
}
$('clearBtn').addEventListener('click', () => { stopSpeaking(); clearRoute(); });
$('rcStop').addEventListener('click', () => { stopSpeaking(); clearRoute(); });
$('swapBtn').addEventListener('click', () => {
  const a = $('fromSel').value, b = $('toSel').value;
  if (a === 'gps' || !a || !b) return setMsg('Choose two places from the list to swap them.');
  $('fromSel').value = b; $('toSel').value = a;
});

/* live walking: the locator follows your GPS and announces turns */
$('walkBtn').addEventListener('click', () => {
  if (watchId !== null) return stopMoving();
  if (!routes.length) return;
  if (!navigator.geolocation) return setMsg('GPS is not supported by this browser.');
  stopMoving();
  stepIdx = 1;
  if (isMobile()) setSheet(false);
  $('walkBtn').textContent = 'Stop walking';
  speak(routes[routeIdx].steps[0].text);
  if (startMarker) startMarker.setOpacity(0);
  watchId = navigator.geolocation.watchPosition(p => {
    setUser(p);
    userMarker.setIcon(locatorIcon(true));
    map.panTo(userPos);
    const r = routes[routeIdx], dest = pos(routeDest);
    const left = distanceM(userPos, dest);
    showCard('Walking to', routeDest.location_name, left);
    if (left < 15) {
      const text = `You have arrived at ${routeDest.location_name}.`;
      stopMoving(); setMsg(text); speak(text);
      return;
    }
    const next = r.steps[stepIdx];
    if (next && distanceM(userPos, next.at) < 18) { setMsg(next.text); speak(next.text); stepIdx++; }
    else if (distToPath(userPos, r.points) > 40) setMsg('You seem to be off the route. Press "Get directions" to recalculate.');
  }, err => { setMsg(GEO_ERRORS[err.code] || 'GPS error.'); stopMoving(); },
  { enableHighAccuracy: true, maximumAge: 2000, timeout: 15000 });
});

/* preview: the chosen locator walks along the route */
$('previewBtn').addEventListener('click', () => {
  if (!routes.length) return;
  stopMoving();
  const pts = routes[routeIdx].points, total = pathLength(pts);
  const duration = Math.min(15000, Math.max(5000, total * 25));
  if (startMarker) startMarker.setOpacity(0);
  previewMarker = L.marker(pts[0], { icon: locatorIcon(true), zIndexOffset: 1500, interactive: false }).addTo(map);
  if (isMobile()) setSheet(false);
  let start = null;
  const frame = now => {
    start ??= now;
    const progress = Math.min(1, (now - start) / duration);
    let remain = progress * total, i = 1;
    while (i < pts.length - 1 && remain > distanceM(pts[i - 1], pts[i])) remain -= distanceM(pts[i - 1], pts[i++]);
    const f = Math.min(1, remain / (distanceM(pts[i - 1], pts[i]) || 1));
    previewMarker.setLatLng([pts[i - 1][0] + (pts[i][0] - pts[i - 1][0]) * f, pts[i - 1][1] + (pts[i][1] - pts[i - 1][1]) * f]);
    if (progress < 1) previewTimer = requestAnimationFrame(frame);
  };
  previewTimer = requestAnimationFrame(frame);
});
$('speakBtn').addEventListener('click', () => {
  if (!$('stopTalk').hidden) return stopSpeaking();
  if (routes.length) speak(routes[routeIdx].steps.map(s => s.text + (s.dist > 1 ? `, ${Math.round(s.dist)} metres` : '')).join('. '), true);
});

/* ---------- map tools ---------- */
function togglePop(boxId, btnId) {
  const open = $(boxId).hidden;
  [['legend', 'legendBtn'], ['layerBox', 'layersBtn'], ['locatorBox', 'locatorBtn'], ['voiceBox', 'voiceBtn']].forEach(([box, btn]) => {
    const on = box === boxId && open;
    $(box).hidden = !on;
    $(btn).classList.toggle('on', on);
    $(btn).setAttribute('aria-expanded', String(on));
  });
}
$('legendBtn').addEventListener('click', () => togglePop('legend', 'legendBtn'));
$('layersBtn').addEventListener('click', () => togglePop('layerBox', 'layersBtn'));
$('locatorBtn').addEventListener('click', () => togglePop('locatorBox', 'locatorBtn'));
$('voiceBtn').addEventListener('click', () => { togglePop('voiceBox', 'voiceBtn'); loadVoices(); });
$('recenterBtn').addEventListener('click', () => map.setView(VIEW, 17));

/* ---------- evacuation area & exit lines ---------- */
const EVAC_AREA = CIRCLE;
const EVAC_LINES = [
  // Upper campus walkway (between Third Building & Gymnasium out to G.R. Poblete Ave)
  [[14.24222, 120.97924], [14.24227, 120.97876]],
  // Lower campus walkway (between First Building & Second Building out to G.R. Poblete Ave)
  [[14.24118, 120.97914], [14.24124, 120.97865]],
  // Main exit line heading south along G.R. Poblete Ave to CvSU Silang Circle
  [[14.24227, 120.97876], [14.24181, 120.97869], [14.24124, 120.97865], [14.24078, 120.97861], [14.24056, 120.97856]]
];
const evacLayer = L.layerGroup();
let evacOn = false;

function arrowMarker(a, b) {
  const dx = (b[1] - a[1]) * Math.cos(a[0] * Math.PI / 180);
  const dy = b[0] - a[0];
  const deg = Math.atan2(dx, dy) * 180 / Math.PI;
  const mid = [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2];
  return L.marker(mid, {
    interactive: false,
    zIndexOffset: 600,
    icon: L.divIcon({
      className: '',
      html: `<span class="evac-arrow" style="transform:rotate(${deg.toFixed(1)}deg)"><svg viewBox="0 0 24 24"><path d="M12 2l8 16-8-4-8 4z"/></svg></span>`,
      iconSize: [20, 20],
      iconAnchor: [10, 10]
    })
  });
}

function drawEvacuation() {
  evacLayer.clearLayers();
  L.circle(EVAC_AREA, {
    radius: 24,
    color: '#f59e0b',
    weight: 5,
    fillColor: '#fbbf24',
    fillOpacity: 0.25
  }).bindTooltip('Evacuation Area (CvSU Silang Circle)').addTo(evacLayer);

  EVAC_LINES.forEach(pts => {
    L.polyline(pts, { color: '#ffffff', weight: 8, opacity: 0.9, interactive: false }).addTo(evacLayer);
    L.polyline(pts, { color: '#dc2626', weight: 4.5, opacity: 0.95, lineCap: 'round', lineJoin: 'round' })
      .bindTooltip('Exit line to Evacuation Area').addTo(evacLayer);
    for (let i = 1; i < pts.length; i++) {
      arrowMarker(pts[i - 1], pts[i]).addTo(evacLayer);
    }
  });
}

function toggleEvacuation(force) {
  evacOn = typeof force === 'boolean' ? force : !evacOn;
  $('evacBtn').classList.toggle('on', evacOn);
  $('evacBtn').setAttribute('aria-pressed', String(evacOn));
  $('evacKey').hidden = !evacOn;
  if (evacOn) {
    drawEvacuation();
    evacLayer.addTo(map);
    const pts = [EVAC_AREA, ...EVAC_LINES.flat()];
    map.fitBounds(L.latLngBounds(pts).pad(0.22), { maxZoom: 18 });
    setMsg('Showing Evacuation Area (CvSU Silang Circle) and campus exit lines.');
  } else {
    map.removeLayer(evacLayer);
  }
}
$('evacBtn').addEventListener('click', () => toggleEvacuation());
$('evacClose').addEventListener('click', () => { toggleEvacuation(false); if (selected?.category === 'Evacuation') renderDetails(selected); });

/* ---------- map style switcher ---------- */
function renderBasemapChoices() {
  $('baseChoices').innerHTML = [['street', 'Map'], ['satellite', 'Satellite']].map(([k, name]) =>
    `<button type="button" data-base="${k}" aria-pressed="${k === baseName}"><span class="bm-thumb ${k}"></span>${name}</button>`).join('');
}
function setBasemap(name) {
  if (!TILES[name] || name === baseName) return;
  map.removeLayer(TILES[baseName]);
  baseName = name;
  TILES[baseName].addTo(map).bringToBack();
  map.getContainer().classList.toggle('sat', name === 'satellite');
  store.set('basemap', name);
  renderBasemapChoices();
}
$('baseChoices').addEventListener('click', e => {
  const b = e.target.closest('[data-base]');
  if (b) setBasemap(b.dataset.base);
});

/* ---------- data ---------- */
async function loadPhotos() {
  try {
    const r = await request('photos.php');
    photosBy.clear();
    (r.photos || []).forEach(p => {
      if (!safeUrl(p.url)) return;
      if (!photosBy.has(p.location_id)) photosBy.set(p.location_id, []);
      photosBy.get(p.location_id).push(p);
    });
  } catch { /* the map still works without photos */ }
}
async function loadCrowd() {
  try {
    const rows = await request(`${API}?action=crowd`);
    crowdBy.clear();
    rows.forEach(r => crowdBy.set(r.location_id, r));
    renderMarkers(); renderList();
    if (selected && $('crowdNow')) $('crowdNow').innerHTML = crowdText(selected);
  } catch { /* crowd levels are optional */ }
}
async function loadAll() {
  try {
    [categories, locations] = await Promise.all([
      request(`${API}?action=categories`), request(`${API}?action=locations`), loadPhotos()
    ]);
    renderChips(); renderLegend(); renderMarkers(); renderList(); fillSelects();
    loadCrowd();
    const shared = byId(new URLSearchParams(location.search).get('to'));
    if (shared) showDetails(shared);
  } catch (e) { setMsg(e.message); $('list').innerHTML = '<span class="empty">Could not load places.</span>'; }
}
async function loadNotices() {
  try {
    const list = await request(`${API}?action=notices`);
    $('noticeBadge').textContent = list.length;
    $('noticeBadge').hidden = !list.length;
    $('notices').className = '';
    $('notices').innerHTML = list.length ? list.map(n =>
      `<div class="notice ${esc(n.notice_type)}"><b>${esc(n.title)}</b> <small>[${esc(n.notice_type)}]</small><br>${esc(n.body)}` +
      `<br><small>Expires: ${esc(n.expires_at || 'Not specified')}</small></div>`).join('')
      : '<span class="empty">No active notices.</span>';
  } catch { $('notices').textContent = 'Notices are unavailable.'; }
}

/* ---------- start ---------- */
$('voiceRate').value = String(voiceRate);
loadVoices();
if ('speechSynthesis' in window) speechSynthesis.addEventListener('voiceschanged', loadVoices);
renderVoice();
renderStamps();
renderLocatorChoices();
renderBasemapChoices();
renderChips();
loadAll();
loadNotices();
setInterval(loadCrowd, 60000);
</script>
</body>
</html>