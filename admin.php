<?php
declare(strict_types=1);

const VIEW_LAT   = 14.2412;
const VIEW_LNG   = 120.9789;
const BOUNDS_PAD = 0.0055;

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#9c3d60">
<title>MeowMap Admin | CvSU Silang Campus Mapping System</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%2222%20-2%20156%20156%22%3E%3Ccircle%20cx%3D%22100%22%20cy%3D%2276%22%20r%3D%2276%22%20fill%3D%22%23F8D3DD%22/%3E%3Cg%20stroke%3D%22%233f1d2b%22%20stroke-width%3D%226%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20fill%3D%22%23fff%22%20d%3D%22M50%2062%2046%2018l34%2022q20-7%2040%200l34-22-4%2044c8%2010%2011%2020%209%2031-5%2022-30%2032-59%2032s-54-10-59-32c-2-11%201-21%209-31z%22/%3E%3Cpath%20fill%3D%22%23EA9CAF%22%20stroke%3D%22none%22%20d%3D%22m55%2031%203%2020%2014-9zm90%200-17%2011%2014%209z%22/%3E%3Cpath%20fill%3D%22none%22%20d%3D%22M71%2082q7-9%2014%200M115%2082q7-9%2014%200M91%2097q4%207%209%200%205%207%209%200M32%2084l22%205M33%20104l21-4M168%2084l-22%205M167%20104l-21-4%22/%3E%3Cellipse%20fill%3D%22%23EA9CAF%22%20stroke%3D%22none%22%20cx%3D%2266%22%20cy%3D%2299%22%20rx%3D%229%22%20ry%3D%226%22/%3E%3Cellipse%20fill%3D%22%23EA9CAF%22%20stroke%3D%22none%22%20cx%3D%22134%22%20cy%3D%2299%22%20rx%3D%229%22%20ry%3D%226%22/%3E%3C/g%3E%3C/svg%3E">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700;800&display=swap">
<link rel="stylesheet" href="admin.css">
</head>
<body>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></symbol>
    <symbol id="i-dash" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="i-off" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></symbol>
    <symbol id="i-restore" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="i-save" viewBox="0 0 24 24"><path d="M5 3h11l3 3v15H5zM8 3v6h7V3M8 21v-7h8v7"/></symbol>
    <symbol id="i-out" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
    <symbol id="i-in" viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></symbol>
    <symbol id="i-map" viewBox="0 0 24 24"><path d="M9 4L3 6v14l6-2 6 2 6-2V4l-6 2zM9 4v14M15 6v14"/></symbol>
    <symbol id="i-list" viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
    <symbol id="i-photo" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M21 16l-5-5-8 8"/></symbol>
    <symbol id="i-upload" viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M12 4v12M7 11l5 5 5-5M4 20h16"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-eyeoff" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12zM4 4l16 16"/></symbol>
    <symbol id="i-mic" viewBox="0 0 24 24"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></symbol>
    <symbol id="i-gps" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="8"/><path d="M12 1v3M12 20v3M1 12h3M20 12h3"/></symbol>
    <symbol id="i-flag" viewBox="0 0 24 24"><path d="M5 22V4M5 4h12l-2 4 2 4H5"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></symbol>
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
    <symbol id="cathead" viewBox="28 3 144 144"><g stroke="#3f1d2b" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"><path fill="#fff" d="M50 62 46 18l34 22q20-7 40 0l34-22-4 44c8 10 11 20 9 31-5 22-30 32-59 32s-54-10-59-32c-2-11 1-21 9-31z"/><path fill="#EA9CAF" stroke="none" d="m55 31 3 20 14-9zm90 0-17 11 14 9z"/><path fill="none" d="M71 82q7-9 14 0M115 82q7-9 14 0M91 97q4 7 9 0 5 7 9 0M32 84l22 5M33 104l21-4M168 84l-22 5M167 104l-21-4"/><ellipse fill="#EA9CAF" stroke="none" cx="66" cy="99" rx="9" ry="6"/><ellipse fill="#EA9CAF" stroke="none" cx="134" cy="99" rx="9" ry="6"/></g></symbol>
    <symbol id="l-cat" viewBox="0 0 24 24"><path d="M4 10V3l5 3.5a10 10 0 0 1 6 0L20 3v7c.7 1.1 1 2.3 1 3.5 0 4.1-4 7-9 7s-9-2.9-9-7c0-1.2.3-2.4 1-3.5z"/><path d="M8.5 12.5v.5M15.5 12.5v.5M11 15.5l1 1 1-1M2 15l4 .5M22 15l-4 .5"/></symbol>
    <symbol id="l-paw" viewBox="0 0 24 24"><circle cx="5.5" cy="10" r="2"/><circle cx="9.5" cy="5.5" r="2"/><circle cx="14.5" cy="5.5" r="2"/><circle cx="18.5" cy="10" r="2"/><path d="M12 11c-3 0-6 4-6 6.5 0 3 3.5 2.5 6 1.5 2.5 1 6 1.5 6-1.5 0-2.5-3-6.5-6-6.5z"/></symbol>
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

<header class="bar">
  <h1>
    <div class="mark">
      <svg aria-hidden="true"><use href="#cathead"/></svg>
    </div>
    <div>
      <span class="brand">Meow<b>Map</b></span>
      <span class="tagline">Campus Mapping System · Admin</span>
    </div>
  </h1>
  <span class="who" id="who"></span>
  <a href="index.php"><svg class="ico"><use href="#i-map"/></svg>Public map</a>
  <button type="button" id="logoutBtn" hidden><svg class="ico"><use href="#i-out"/></svg>Sign out</button>
</header>

<p id="msg" role="status" aria-live="polite"></p>

<section id="loginView" class="card" hidden>
  <div class="loginart">
    <p class="bubble" id="bubble">Meow! Who goes there?</p>
    <svg id="guard" viewBox="20 0 160 160" aria-hidden="true"><g stroke="#3f1d2b" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"><path fill="#fff" d="M50 62 46 18l34 22q20-7 40 0l34-22-4 44c8 10 11 20 9 31-5 22-30 32-59 32s-54-10-59-32c-2-11 1-21 9-31z"/><path fill="#EA9CAF" stroke="none" d="m55 31 3 20 14-9zm90 0-17 11 14 9z"/><path fill="none" d="M71 82q7-9 14 0M115 82q7-9 14 0M91 97q4 7 9 0 5 7 9 0M32 84l22 5M33 104l21-4M168 84l-22 5M167 104l-21-4"/><ellipse fill="#EA9CAF" stroke="none" cx="66" cy="99" rx="9" ry="6"/><ellipse fill="#EA9CAF" stroke="none" cx="134" cy="99" rx="9" ry="6"/></g>
      <g class="paws" stroke="#3f1d2b" stroke-width="5"><g transform="translate(74 82)"><path fill="#fff" d="M-17 14c-6-18 2-32 17-32s23 14 17 32c-4 12-30 12-34 0z"/><g fill="#EA9CAF" stroke="none"><ellipse cx="0" cy="6" rx="9" ry="7"/><circle cx="-9" cy="-6" r="4"/><circle cx="0" cy="-10" r="4"/><circle cx="9" cy="-6" r="4"/></g></g><g transform="translate(126 82)"><path fill="#fff" d="M-17 14c-6-18 2-32 17-32s23 14 17 32c-4 12-30 12-34 0z"/><g fill="#EA9CAF" stroke="none"><ellipse cx="0" cy="6" rx="9" ry="7"/><circle cx="-9" cy="-6" r="4"/><circle cx="0" cy="-10" r="4"/><circle cx="9" cy="-6" r="4"/></g></g></g>
    </svg>
  </div>
  <div class="loginform">
  <h2>Administrator Sign-In</h2>
  <p class="sub">Authorized staff only.</p>
  <form id="loginForm" novalidate>
    <label for="u">Username <em>*</em></label>
    <input id="u" class="field" type="text" autocomplete="username" placeholder="Please input your username" required data-msg="Please input your username.">
    <label for="p">Password <em>*</em></label>
    <div class="withbtn">
      <input id="p" class="field" type="password" autocomplete="current-password" placeholder="Please input your password" required data-msg="Please input your password.">
      <button type="button" id="seePass" aria-label="Show password" aria-pressed="false"><svg class="ico"><use id="seeIcon" href="#i-eye"/></svg></button>
    </div>
    <p class="hint" id="capsNote" hidden>Caps Lock is on.</p>
    <button type="submit" class="btn wide" id="loginBtn"><svg class="ico"><use href="#i-in"/></svg>Sign In</button>
  </form>
  </div>
</section>

<div id="dash" class="layout" hidden>
  <nav class="sidenav" aria-label="Admin sections">
    <svg class="peek" aria-hidden="true"><use href="#cathead"/></svg>
    <button type="button" data-tab="places" class="on"><svg class="ico"><use href="#i-list"/></svg>Places</button>
    <button type="button" data-tab="form"><svg class="ico"><use href="#i-plus"/></svg>Add / Edit</button>
    <button type="button" data-tab="reports"><svg class="ico"><use href="#i-flag"/></svg>Reports <b class="badge" id="reportBadge" hidden></b></button>
    <button type="button" data-tab="notices"><svg class="ico"><use href="#i-bell"/></svg>Notices</button>
  </nav>

  <main>
    <div data-view="places">
      <section class="welcome">
        <div>
          <small id="today"></small>
          <h2 id="greet">Hello!</h2>
          <div class="quickacts">
            <button type="button" id="quickPlace"><svg class="ico"><use href="#i-pin"/></svg>Add a place</button>
            <button type="button" id="quickRoom"><svg class="ico"><use href="#i-facility"/></svg>Add a room</button>
            <button type="button" id="quickAnimal"><svg class="ico"><use href="#l-paw"/></svg>Pin an animal</button>
            <button type="button" id="quickNotice"><svg class="ico"><use href="#i-bell"/></svg>Post a notice</button>
          </div>
        </div>
        <svg class="welcomecat" viewBox="0 0 200 190" aria-hidden="true"><use href="#mascot"/></svg>
      </section>
      <div class="board">
        <div class="stats">
          <div class="stat"><svg class="ico"><use href="#i-pin"/></svg><strong id="sTotal">0</strong><span>Total pins</span></div>
          <div class="stat"><svg class="ico"><use href="#i-eye"/></svg><strong id="sActive">0</strong><span>On public map</span></div>
          <div class="stat"><svg class="ico"><use href="#l-paw"/></svg><strong id="sAnimal">0</strong><span>Animal pins</span></div>
          <div class="stat"><svg class="ico"><use href="#i-off"/></svg><strong id="sMaint">0</strong><span>Maintenance / closed</span></div>
          <div class="stat"><svg class="ico"><use href="#i-eyeoff"/></svg><strong id="sOff">0</strong><span>Deactivated</span></div>
          <div class="stat"><svg class="ico"><use href="#i-photo"/></svg><strong id="sNoPhoto">0</strong><span>Need a photo</span></div>
        </div>
        <div class="glance"><h3>Campus at a glance</h3><div id="glance"></div></div>
      </div>
      <section class="card">
        <h2><svg class="ico"><use href="#i-list"/></svg>Campus Locations</h2>
        <div class="tools">
          <div class="withbtn grow">
            <input id="filterText" class="field" type="search" placeholder="Please input a name, category or building to filter" aria-label="Filter locations">
            <button type="button" data-mic="filterText" aria-label="Filter by voice"><svg class="ico"><use href="#i-mic"/></svg></button>
          </div>
          <select id="filterStatus" class="field narrow" aria-label="Filter by status">
            <option value="">All statuses</option><option value="open">Open</option><option value="closed">Closed</option>
            <option value="maintenance">Maintenance</option><option value="unknown">Unknown</option><option value="inactive">Inactive</option>
          </select>
          <button type="button" class="btn ghost" id="exportBtn"><svg class="ico"><use href="#i-download"/></svg>Export CSV</button>
          <button type="button" class="btn" id="newBtn"><svg class="ico"><use href="#i-plus"/></svg>Add location</button>
        </div>
        <div class="wall" id="rows"></div>
      </section>
    </div>

    <div data-view="form" class="formgrid" hidden>
      <section class="card">
        <h2><svg class="ico"><use href="#i-edit"/></svg><span id="formTitle">Add Campus Location</span></h2>
        <p class="hint">Fields marked <em>*</em> are required.</p>
        <p class="animalnote" id="animalNote" hidden><svg class="ico"><use href="#l-paw"/></svg>Animal pin: put it where the animal is usually seen.</p>
        <form id="locForm" novalidate>
          <label for="name"><span id="nameLabel">Location name</span> <em>*</em></label>
          <div class="withbtn">
            <input id="name" class="field" maxlength="160" placeholder="Please input the location name" required data-msg="Please input the location name.">
            <button type="button" data-mic="name" aria-label="Say the location name"><svg class="ico"><use href="#i-mic"/></svg></button>
          </div>
          <div class="row">
            <div><label for="category">Category <em>*</em></label><select id="category" class="field" required data-msg="Please choose a category."></select></div>
            <div><label for="status">Status</label>
              <select id="status" class="field">
                <option value="unknown">Unknown</option><option value="open">Open</option>
                <option value="closed">Closed</option><option value="maintenance">Maintenance</option>
                <option value="inactive">Inactive</option>
              </select></div>
          </div>
          <label for="department" id="deptLabel">Building / department</label>
          <input id="department" class="field" maxlength="120" list="buildingOptions" placeholder="Please input the building, e.g. Third Building">
          <datalist id="buildingOptions"></datalist>
          <div class="row">
            <div><label for="floor_info" id="floorLabel">Floor</label><input id="floor_info" class="field" maxlength="100" list="floorOptions" placeholder="e.g. 1st Floor - 5th Floor"></div>
            <div><label for="room_info" id="roomLabel">Room / specific area</label><input id="room_info" class="field" maxlength="120" placeholder="e.g. Room 215A or Behind the stage"></div>
          </div>
          <datalist id="floorOptions">
            <option value="Ground Floor">
            <option value="1st Floor">
            <option value="2nd Floor">
            <option value="3rd Floor">
            <option value="4th Floor">
            <option value="5th Floor">
            <option value="1st Floor - 2nd Floor">
            <option value="1st Floor - 5th Floor">
            <option value="Behind the Stage">
            <option value="Outdoor">
          </datalist>
          <label for="description">Description and search keywords</label>
          <textarea id="description" class="field" maxlength="5000" placeholder="Please input a description. Add keywords such as gym, comlab, CR"></textarea>
          <div class="row">
            <div><label for="opening_hours" id="hoursLabel">Opening hours</label><input id="opening_hours" class="field" maxlength="120" placeholder="Mon-Fri 8:00 AM - 5:00 PM"></div>
            <div class="placeonly"><label for="contact_info">Contact</label><input id="contact_info" class="field" maxlength="160" placeholder="Phone number or email"></div>
          </div>
          <label class="check placeonly"><input type="checkbox" id="is_accessible"> Wheelchair accessible</label>
          <div class="row">
            <div><label for="latitude">Latitude <em>*</em></label><input id="latitude" class="field" type="number" step="any" min="-90" max="90" placeholder="Pick on the map" required data-msg="Please input the latitude or pick it on the map."></div>
            <div><label for="longitude">Longitude <em>*</em></label><input id="longitude" class="field" type="number" step="any" min="-180" max="180" placeholder="Pick on the map" required data-msg="Please input the longitude or pick it on the map."></div>
          </div>
          <div class="actions">
            <button type="submit" class="btn" id="saveBtn"><svg class="ico"><use href="#i-save"/></svg><span id="saveLabel">Save Location</span></button>
            <button type="button" class="btn ghost" id="cancelBtn"><svg class="ico"><use href="#i-x"/></svg>Cancel</button>
          </div>
        </form>
      </section>

      <div class="stack">
        <section class="card">
          <h2><svg class="ico"><use href="#i-pin"/></svg>Select Coordinates</h2>
          <form id="mapSearchForm" class="tools" novalidate>
            <div class="withbtn grow">
              <input id="mapSearch" class="field" type="text" placeholder="Please input a place or 14.2412, 120.9789" aria-label="Search the map">
              <button type="button" data-mic="mapSearch" aria-label="Search the map by voice"><svg class="ico"><use href="#i-mic"/></svg></button>
            </div>
            <button type="submit" class="btn" id="mapSearchBtn"><svg class="ico"><use href="#i-search"/></svg>Search</button>
            <button type="button" class="btn ghost" id="myPosBtn"><svg class="ico"><use href="#i-gps"/></svg>My position</button>
          </form>
          <small class="err" id="mapSearchErr" role="alert"></small>
          <div id="mapResults" class="results"></div>
          <div id="pickMap" aria-label="Map for choosing coordinates"></div>
          <p class="hint">Search, click the map, or drag the marker to the building entrance. Online results come from OpenStreetMap.</p>
        </section>

        <section class="card">
          <h2><svg class="ico"><use href="#i-photo"/></svg>Photos of this Place</h2>
          <p class="hint" id="photoNote">Save the location first, then the photo upload opens here.</p>
          <div id="photoTools" hidden>
            <p class="hint">JPG, PNG, WebP or HEIC (iPhone), up to 4 MB, up to 6 photos. Hover to preview, click to enlarge.</p>
            <div id="photoGrid" class="photogrid"></div>
            <form id="photoForm" novalidate>
              <label for="photoFile">Choose photo <em>*</em></label>
              <input id="photoFile" class="field" type="file" accept="image/jpeg,image/png,image/webp,image/heic,image/heif,.heic,.heif" required data-msg="Please choose a photo.">
              <img id="photoPreview" class="preview" alt="Preview of the chosen photo" hidden>
              <label for="photoCap">Caption / landmark hint</label>
              <input id="photoCap" class="field" maxlength="200" placeholder="Please input a hint, e.g. Main entrance beside the flagpole">
              <div class="actions"><button type="submit" class="btn alt" id="photoBtn"><svg class="ico"><use href="#i-upload"/></svg>Upload photo</button></div>
            </form>
          </div>
        </section>

        <section class="card" id="roomsCard">
          <h2><svg class="ico"><use href="#i-facility"/></svg>Rooms &amp; Floors inside this Building</h2>
          <p class="hint" id="roomHint">Choose an existing building below (or save a new building first) to add specific floors and rooms.</p>
          <form id="roomForm" novalidate>
            <div class="row">
              <div><label for="rLocation">Building / facility pin <em>*</em></label><select id="rLocation" class="field" required data-msg="Please choose a building."></select></div>
              <div><label for="rBuilding">Building label</label><input id="rBuilding" class="field" maxlength="120" list="buildingOptions" placeholder="e.g. Third Building"></div>
            </div>
            <div class="row">
              <div><label for="rFloor">Floor <em>*</em></label><input id="rFloor" class="field" maxlength="60" list="floorOptions" placeholder="e.g. 1st Floor" required data-msg="Please input the floor."></div>
              <div><label for="rNumber">Room #</label><input id="rNumber" class="field" maxlength="40" placeholder="e.g. 315, 215A, ComLab 1"></div>
            </div>
            <div class="row">
              <div><label for="rName">Room / office / facility name <em>*</em></label><input id="rName" class="field" maxlength="160" placeholder="e.g. HRM Laboratory" required data-msg="Please input the room name."></div>
              <div><label for="rType">Category / type</label><select id="rType" class="field"></select></div>
            </div>
            <label for="rNotes">Notes / keywords</label>
            <input id="rNotes" class="field" maxlength="255" placeholder="Optional details, e.g. Behind the stage, OSAS">
            <div class="actions">
              <button type="submit" class="btn alt" id="roomSaveBtn"><svg class="ico"><use href="#i-save"/></svg><span id="roomSaveLabel">Add Room</span></button>
              <button type="button" class="btn ghost" id="roomCancelBtn" hidden><svg class="ico"><use href="#i-x"/></svg>Cancel Edit</button>
            </div>
          </form>
          <div id="roomList" class="roomadmin"></div>
        </section>
      </div>
    </div>

    <div data-view="reports" hidden>
      <section class="card">
        <h2><svg class="ico"><use href="#i-flag"/></svg>Visitor Reports</h2>
        <div id="reports" class="items"></div>
      </section>
    </div>

    <div data-view="notices" class="formgrid" hidden>
      <section class="card">
        <h2><svg class="ico"><use href="#i-bell"/></svg>Post a Notice</h2>
        <form id="noticeForm" novalidate>
          <label for="nTitle">Title <em>*</em></label>
          <input id="nTitle" class="field" maxlength="160" placeholder="Please input the notice title" required data-msg="Please input the notice title.">
          <label for="nBody">Message <em>*</em></label>
          <textarea id="nBody" class="field" maxlength="2000" placeholder="Please input the notice message" required data-msg="Please input the notice message."></textarea>
          <div class="row">
            <div><label for="nType">Type</label><select id="nType" class="field"><option value="info">Info</option><option value="warning">Warning</option><option value="closure">Closure</option></select></div>
            <div><label for="nExpires">Expires (optional)</label><input id="nExpires" class="field" type="datetime-local"></div>
          </div>
          <div class="actions"><button type="submit" class="btn"><svg class="ico"><use href="#i-plus"/></svg>Post notice</button></div>
        </form>
      </section>
      <section class="card">
        <h2><svg class="ico"><use href="#i-list"/></svg>Active Notices</h2>
        <div id="noticeList" class="items"></div>
      </section>
    </div>
  </main>
</div>

<div class="hovercard" id="hovercard" hidden></div>
<div class="lightbox" id="lightbox" hidden><img id="lbImg" alt="Full size photo"><button type="button" aria-label="Close photo"><svg class="ico"><use href="#i-x"/></svg></button></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/heic2any@0.0.4/dist/heic2any.min.js"></script>
<script>
'use strict';

const API = 'api.php';
const VIEW = [<?= VIEW_LAT ?>, <?= VIEW_LNG ?>];
const PAD = <?= BOUNDS_PAD ?>;
const BOUNDS = L.latLngBounds([VIEW[0] - PAD, VIEW[1] - PAD], [VIEW[0] + PAD, VIEW[1] + PAD]).pad(0.6);
const MAX_BYTES = 4 * 1024 * 1024;
const MAROON = '#9c3d60';

const ICON_BY_CAT = {
  'Office':'i-office', 'Classroom':'i-classroom', 'Laboratory':'i-laboratory',
  'Computer Laboratory':'i-computer', 'Library':'i-library', 'Gymnasium':'i-gym',
  'Canteen':'i-canteen', 'Clinic':'i-clinic', 'Facility':'i-facility', 'Evacuation':'i-evacuation',
  'Entrance':'i-entrance', 'Parking':'i-parking', 'Restroom':'i-restroom', 'Other':'i-other',
  'Campus Cat':'l-cat', 'Campus Dog':'i-dog', 'Other Animal':'l-paw'
};
const ANIMALS = ['Campus Cat', 'Campus Dog', 'Other Animal'];

const $ = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c =>
  ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
const safeColor = c => /^#[0-9a-f]{6}$/i.test(c || '') ? c : MAROON;
const safeUrl = u => /^uploads\/[A-Za-z0-9._-]+$/.test(u || '') ? u : '';
function inkFor(color) {
  const h = safeColor(color).slice(1);
  const [r, g, b] = [0, 2, 4].map(i => parseInt(h.substr(i, 2), 16));
  return (r * 299 + g * 587 + b * 114) / 1000 > 140 ? '#3f1d2b' : '#ffffff';
}
const ico = id => `<svg class="ico"><use href="#${id}"/></svg>`;

let msgTimer = null, msgFade = null;
function say(text, isErr = false) {
  const m = $('msg');
  clearTimeout(msgTimer); clearTimeout(msgFade);
  m.textContent = text || '';
  m.className = isErr ? 'err' : '';
  if (!text) return;
  msgTimer = setTimeout(() => {              // fade out after 5 seconds
    m.classList.add('fade');
    msgFade = setTimeout(() => { m.textContent = ''; m.className = ''; }, 600);
  }, 5000);
}

async function request(url, options = {}) {
  const res = await fetch(url, { credentials: 'same-origin', ...options });
  let data;
  try { data = await res.json(); }
  catch { throw new Error(res.ok ? 'Unexpected server response.' : `Server error (${res.status}).`); }
  if (!res.ok) { const e = new Error(data.message || 'Request failed.'); e.status = res.status; throw e; }
  return data;
}
const send = (method, action, body) => request(`${API}?action=${action}`, {
  method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body || {})
});
function fail(e) {
  if (e.status === 401) showAuth(null);
  say(e.message, true);
}

let categories = [], locations = [], photos = [], notices = [], reports = [];
let editingId = null, editingRoomId = null, pickMarker = null, pickMap = null, allLayer = null, signedIn = false;

function setError(input, text) {
  const box = input.closest('.withbtn') || input;
  let note = box.nextElementSibling;
  if (!note || !note.classList.contains('ferr')) {
    if (!text) return;
    note = document.createElement('small');
    note.className = 'err ferr';
    box.after(note);
  }
  note.textContent = text;
  input.setAttribute('aria-invalid', String(!!text));
}
function validate(form) {
  let first = null;
  form.querySelectorAll('[required]').forEach(el => {
    const empty = !el.value.trim();
    const text = empty ? el.dataset.msg : (el.validity.valid ? '' : 'Please input a valid value.');
    setError(el, text);
    if (text && !first) first = el;
  });
  if (first) first.focus();
  return !first;
}
document.addEventListener('input', e => { if (e.target.matches('[aria-invalid="true"]')) setError(e.target, ''); });

const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;
let activeRec = null;
document.addEventListener('click', e => {
  const b = e.target.closest('[data-mic]');
  if (!b) return;
  if (!Recognition) return say('Voice input is not supported by this browser. Try Chrome or Edge.', true);
  if (activeRec) return activeRec.abort();          // tap again to cancel
  const input = $(b.dataset.mic), rec = new Recognition();
  let got = false, failed = '', timer = null;
  rec.lang = 'en-PH';
  rec.onstart = () => { b.classList.add('live'); say('Listening...'); timer = setTimeout(() => rec.stop(), 8000); };
  rec.onresult = ev => {
    got = true;
    input.value = ev.results[0][0].transcript.replace(/\.$/, '');
    input.dispatchEvent(new Event('input', { bubbles: true }));
    if (input.id === 'mapSearch') $('mapSearchForm').requestSubmit();
  };
  rec.onerror = ev => { failed = ev.error; };
  rec.onend = () => {
    clearTimeout(timer); activeRec = null; b.classList.remove('live');
    if (got || failed === 'aborted') return say('');
    say(failed === 'not-allowed' ? 'Microphone permission was denied.'
      : failed === 'network' ? 'Voice input needs internet. Try Chrome or Edge.' : 'I did not hear anything. Please try again.', true);
  };
  activeRec = rec;
  try { rec.start(); } catch { activeRec = null; say('Voice input could not start.', true); }
});

function showAuth(user) {
  signedIn = !!user;
  $('loginView').hidden = signedIn;
  $('dash').hidden = !signedIn;
  $('logoutBtn').hidden = !signedIn;
  $('who').textContent = user ? `${user.full_name} (${user.role})` : '';
  if (user) {
    const h = new Date().getHours();
    $('greet').textContent = `Good ${h < 12 ? 'morning' : h < 18 ? 'afternoon' : 'evening'}, ${user.full_name.split(' ')[0]}!`;
    $('today').textContent = new Date().toLocaleDateString('en-PH', { weekday: 'long', month: 'long', day: 'numeric' });
  }
  if (signedIn) { setTab('places'); loadData(); }
}
async function checkAuth() {
  try { showAuth((await request(`${API}?action=me`)).user); } catch (e) { showAuth(null); say(e.message, true); }
}
$('loginForm').addEventListener('submit', async e => {
  e.preventDefault();
  if (!validate($('loginForm'))) return;
  $('loginBtn').disabled = true;
  try {
    const r = await send('POST', 'login', { username: $('u').value.trim(), password: $('p').value });
    $('p').value = ''; showPassword(false); say(r.message); showAuth(r.user);
  } catch (err) { say(err.message, true); }
  $('loginBtn').disabled = false;
});
function showPassword(show) {
  $('p').type = show ? 'text' : 'password';
  $('seePass').setAttribute('aria-pressed', String(show));
  $('seePass').setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  $('seeIcon').setAttribute('href', show ? '#i-eyeoff' : '#i-eye');
  moveGuard();
}

function moveGuard() {
  const typing = document.activeElement === $('p') || $('p').value !== '';
  const show = $('p').type === 'text';
  $('guard').classList.toggle('hide', typing && !show);
  $('bubble').textContent = show && typing ? 'I can see it now!' : typing ? 'I am not looking!' : 'Meow! Who goes there?';
}
['focus', 'blur', 'input'].forEach(ev => $('p').addEventListener(ev, () => setTimeout(moveGuard)));
$('seePass').addEventListener('click', () => showPassword($('p').type === 'password'));
$('p').addEventListener('keyup', e => { $('capsNote').hidden = !e.getModifierState?.('CapsLock'); });
$('logoutBtn').addEventListener('click', async () => {
  try { await send('POST', 'logout'); } catch {}
  say('Signed out.'); showAuth(null);
});

function setTab(name) {
  document.querySelectorAll('[data-tab]').forEach(b => b.classList.toggle('on', b.dataset.tab === name));
  document.querySelectorAll('[data-view]').forEach(v => { v.hidden = v.dataset.view !== name; });
  hideHover();
  if (name === 'form') { initPickMap(); setTimeout(() => { pickMap.invalidateSize(); drawAllOnMap(); }, 50); }
}
document.querySelector('.sidenav').addEventListener('click', e => {
  const b = e.target.closest('[data-tab]');
  if (b) setTab(b.dataset.tab);
});

async function loadPhotos() {
  try { photos = (await request('photos.php')).photos || []; } catch { photos = []; }
}
async function loadData() {
  try {
    [categories, locations, , notices, reports] = await Promise.all([
      request(`${API}?action=categories`), request(`${API}?action=locations&all=1`), loadPhotos(),
      request(`${API}?action=notices`), request(`${API}?action=feedback`)
    ]);
    const keep = $('category').value;
    $('category').innerHTML = '<option value="">Choose a category</option>' + categories.map(c => `<option>${esc(c.category_name)}</option>`).join('');
    $('category').value = keep;
    const keepType = $('rType').value;
    $('rType').innerHTML = '<option value="">Choose room type</option>' + categories.filter(c => !ANIMALS.includes(c.category_name)).map(c => `<option>${esc(c.category_name)}</option>`).join('');
    $('rType').value = keepType;
    const bldgs = [...new Set(locations.map(l => l.department || l.location_name).filter(Boolean))];
    $('buildingOptions').innerHTML = bldgs.map(b => `<option value="${esc(b)}">`).join('');
    const keepParent = $('rLocation').value;
    $('rLocation').innerHTML = '<option value="">Choose a building / facility</option>' +
      locations.filter(l => !ANIMALS.includes(l.category)).map(l => `<option value="${l.id}">${esc(l.location_name)}</option>`).join('');
    if (editingId && locations.some(l => l.id === editingId)) $('rLocation').value = String(editingId);
    else if (keepParent) $('rLocation').value = keepParent;
    render(); drawAllOnMap(); renderPhotos(); renderRoomsPanel(); renderNotices(); renderReports();
  } catch (e) { fail(e); }
}

const photosOf = id => photos.filter(p => p.location_id === id && safeUrl(p.url));
function filtered() {
  const t = $('filterText').value.trim().toLowerCase(), st = $('filterStatus').value;
  return locations.filter(l => (!st || l.status === st) &&
    (!t || [l.location_name, l.category, l.department, l.floor_info, l.room_info,
      ...(l.rooms || []).flatMap(r => [r.room_number, r.room_name, r.floor_label])].some(v => String(v || '').toLowerCase().includes(t))));
}
function render() {
  $('sTotal').textContent = locations.length;
  $('sActive').textContent = locations.filter(l => l.status !== 'inactive').length;
  $('sAnimal').textContent = locations.filter(l => ANIMALS.includes(l.category)).length;
  $('sMaint').textContent = locations.filter(l => l.status === 'maintenance' || l.status === 'closed').length;
  $('sOff').textContent = locations.filter(l => l.status === 'inactive').length;
  $('sNoPhoto').textContent = locations.filter(l => !photosOf(l.id).length).length;

  const counts = {};
  locations.forEach(l => { counts[l.category || 'Other'] = (counts[l.category || 'Other'] || 0) + 1; });
  const top = Object.entries(counts).sort((a, b) => b[1] - a[1]).slice(0, 6);
  $('glance').innerHTML = top.map(([name, n]) =>
    `<div class="bar-row"><span>${ico(ICON_BY_CAT[name] || 'i-other')}${esc(name)}</span><i style="width:${Math.round(n / top[0][1] * 100)}%"></i><b>${n}</b></div>`).join('')
    || '<p class="hint">Nothing pinned yet.</p>';

  const rows = filtered();
  $('rows').innerHTML = rows.length ? rows.map(l => {
    const mine = photosOf(l.id);
    const rcount = (l.rooms || []).length;
    const color = `--c:${safeColor(l.marker_color)};--i:${inkFor(l.marker_color)}`;
    const icon = ico(ICON_BY_CAT[l.category] || 'i-other');
    return `
    <article class="polaroid${l.status === 'inactive' ? ' off' : ''}">
      <div class="shot" style="${color}" data-preview="${l.id}" tabindex="0">
        ${mine.length ? `<img src="${esc(mine[0].url)}" alt="">` : `${icon}<small>No photo yet</small>`}
        <span class="stampmark ${esc(l.status)}">${esc(l.status)}</span>
      </div>
      <h3><span class="ci" style="${color}">${icon}</span>${esc(l.location_name)}</h3>
      <p>${esc(l.category || '-')}${l.department ? ' &middot; ' + esc(l.department) : ''}${l.floor_info ? ' &middot; ' + esc(l.floor_info) : ''}</p>
      <small>${rcount ? `${rcount} room${rcount === 1 ? '' : 's'} &middot; ` : ''}${mine.length} photo${mine.length === 1 ? '' : 's'} &middot; ${esc(l.updated_at || '-')}</small>
      <div class="act">
        <button type="button" class="btn ghost sm" data-edit="${l.id}">${ico('i-edit')}Edit</button>
        ${l.status === 'inactive'
          ? `<button type="button" class="btn alt sm" data-restore="${l.id}">${ico('i-restore')}Restore</button>`
          : `<button type="button" class="btn line sm" data-off="${l.id}">${ico('i-off')}Deactivate</button>`}
      </div>
    </article>`;
  }).join('') : '<p class="hint">No locations found.</p>';
}
$('filterText').addEventListener('input', render);
$('filterStatus').addEventListener('change', render);
$('newBtn').addEventListener('click', () => { resetForm(); setTab('form'); });
$('quickPlace').addEventListener('click', () => { resetForm(); setTab('form'); });
$('quickRoom').addEventListener('click', () => {
  resetForm();
  const firstBldg = locations.find(l => !ANIMALS.includes(l.category));
  if (firstBldg) {
    $('rLocation').value = String(firstBldg.id);
    $('rBuilding').value = firstBldg.department || firstBldg.location_name;
    renderRoomsPanel();
  }
  setTab('form');
  $('roomsCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
  $('rFloor').focus();
});
$('quickNotice').addEventListener('click', () => setTab('notices'));
$('quickAnimal').addEventListener('click', () => {
  const found = categories.find(c => ANIMALS.includes(c.category_name));
  if (!found) return say('Run animals.sql in phpMyAdmin first to add the animal categories.', true);
  resetForm(); setTab('form');
  $('category').value = categories.some(c => c.category_name === 'Campus Cat') ? 'Campus Cat' : found.category_name;
  $('status').value = 'open';
  adaptForm();
});

function adaptForm() {
  const animal = ANIMALS.includes($('category').value), editing = editingId !== null;
  $('formTitle').textContent = animal ? (editing ? 'Edit Animal Pin' : 'Pin an Animal') : (editing ? 'Edit Location' : 'Add Campus Location');
  $('nameLabel').textContent = animal ? 'Animal name' : 'Location / pin name';
  $('name').placeholder = animal ? "Please input the animal's name" : 'Please input the location name';
  $('name').dataset.msg = animal ? "Please input the animal's name." : 'Please input the location name.';
  $('deptLabel').textContent = animal ? 'Usually seen at (building / area)' : 'Building / department';
  $('department').placeholder = animal ? 'e.g. Second Building or Canteen' : 'e.g. Third Building';
  $('floorLabel').textContent = animal ? 'Floor / level' : 'Floor';
  $('floor_info').placeholder = animal ? 'e.g. 2nd Floor or Ground Level' : 'e.g. 1st Floor - 5th Floor';
  $('roomLabel').textContent = animal ? 'Specific spot / room' : 'Room / specific area';
  $('room_info').placeholder = animal ? "e.g. Female's Restroom or Guardpost" : 'e.g. Rooms 311 - 359 or Behind the stage';
  $('hoursLabel').textContent = animal ? 'Usual time seen' : 'Opening hours';
  $('opening_hours').placeholder = animal ? 'e.g. Mornings and lunch time' : 'Mon-Fri 8:00 AM - 5:00 PM';
  $('animalNote').hidden = !animal;
  $('roomsCard').hidden = animal;
  document.querySelectorAll('.placeonly').forEach(el => { el.hidden = animal; });
}
$('category').addEventListener('change', adaptForm);

$('exportBtn').addEventListener('click', () => {
  const cols = ['location_name', 'category', 'department', 'status', 'latitude', 'longitude', 'floor_info', 'room_info', 'opening_hours', 'contact_info'];
  const cell = v => {
    let s = String(v ?? '');
    if (typeof v === 'string' && /^[=+\-@]/.test(s)) s = "'" + s;   // stop spreadsheet formulas
    return `"${s.replace(/"/g, '""')}"`;
  };
  const csv = [cols.join(','), ...filtered().map(l => cols.map(c => cell(l[c])).join(','))].join('\r\n');
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob(['﻿' + csv], { type: 'text/csv' }));
  a.download = 'campus-locations.csv';
  a.click();
  setTimeout(() => URL.revokeObjectURL(a.href), 1000);
});

function showHover(rect, url, title) {
  const card = $('hovercard');
  card.innerHTML = (url ? `<img src="${esc(url)}" alt="">` : '<div class="nophoto">No photo yet</div>') + `<b>${esc(title)}</b>`;
  card.hidden = false;
  const place = () => {
    let x = rect.right + 12;
    if (x + card.offsetWidth > innerWidth - 8) x = Math.max(8, rect.left - card.offsetWidth - 12);
    card.style.left = x + 'px';
    card.style.top = Math.max(8, Math.min(rect.top, innerHeight - card.offsetHeight - 8)) + 'px';
  };
  place();
  const img = card.querySelector('img');
  if (img) img.onload = place;
}
function hideHover() { $('hovercard').hidden = true; }
function overRow(e) {
  const c = e.target.closest('[data-preview]');
  if (!c) return;
  const l = locations.find(x => x.id === Number(c.dataset.preview));
  if (l) showHover(c.getBoundingClientRect(), photosOf(l.id)[0]?.url, l.location_name);
}
$('rows').addEventListener('mouseover', overRow);
$('rows').addEventListener('focusin', overRow);
$('rows').addEventListener('mouseout', hideHover);
$('rows').addEventListener('focusout', hideHover);
$('photoGrid').addEventListener('mouseover', e => {
  if (e.target.matches('img')) showHover(e.target.getBoundingClientRect(), e.target.getAttribute('src'), e.target.alt);
});
$('photoGrid').addEventListener('mouseout', hideHover);
$('lightbox').addEventListener('click', () => { $('lightbox').hidden = true; });
document.addEventListener('keydown', e => { if (e.key === 'Escape') $('lightbox').hidden = true; });

function initPickMap() {
  if (pickMap) return;
  pickMap = L.map('pickMap', { center: VIEW, zoom: 17, minZoom: 15, maxZoom: 20, maxBounds: BOUNDS, maxBoundsViscosity: .85 });
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxNativeZoom: 19, maxZoom: 20, attribution: '&copy; OpenStreetMap contributors'
  }).addTo(pickMap);
  allLayer = L.layerGroup().addTo(pickMap);
  pickMap.on('click', e => setCoords(e.latlng.lat, e.latlng.lng, false));
}
function drawAllOnMap() {
  if (!allLayer) return;
  allLayer.clearLayers();
  locations.forEach(l => {
    L.circleMarker([l.latitude, l.longitude], {
      radius: 7, color: '#fff', weight: 2, fillColor: safeColor(l.marker_color), fillOpacity: l.status === 'inactive' ? .35 : 1
    }).bindTooltip(esc(l.location_name)).addTo(allLayer);
  });
}
function setCoords(lat, lng, move = true) {
  $('latitude').value = Number(lat).toFixed(7);
  $('longitude').value = Number(lng).toFixed(7);
  setError($('latitude'), ''); setError($('longitude'), '');
  if (pickMarker) pickMarker.setLatLng([lat, lng]);
  else {
    pickMarker = L.marker([lat, lng], { draggable: true, zIndexOffset: 1000 }).addTo(pickMap).bindTooltip('Selected position (drag to adjust)');
    pickMarker.on('dragend', () => { const p = pickMarker.getLatLng(); setCoords(p.lat, p.lng, false); });
  }
  if (move) pickMap.setView([lat, lng], Math.max(pickMap.getZoom(), 18));
}
['latitude', 'longitude'].forEach(id => $(id).addEventListener('change', () => {
  const lat = Number($('latitude').value), lng = Number($('longitude').value);
  if ($('latitude').value && $('longitude').value && Math.abs(lat) <= 90 && Math.abs(lng) <= 180) setCoords(lat, lng);
}));

let found = [], lastLookup = 0;
const lookupCache = new Map();

function showResults(list) {
  found = list;
  $('mapResults').innerHTML = list.map((r, i) =>
    `<button type="button" data-result="${i}">${ico('i-pin')}<span>${esc(r.name)}<small>${esc(r.source)}</small></span></button>`).join('');
}
$('mapSearch').addEventListener('input', () => {
  $('mapSearchErr').textContent = '';
  const t = $('mapSearch').value.trim().toLowerCase();   // suggestions from saved places only
  showResults(t.length < 2 ? [] : locations.filter(l => l.location_name.toLowerCase().includes(t)).slice(0, 5)
    .map(l => ({ name: l.location_name, source: 'Saved campus place', lat: l.latitude, lng: l.longitude })));
});
$('mapSearchForm').addEventListener('submit', async e => {
  e.preventDefault();
  const term = $('mapSearch').value.trim();
  $('mapSearchErr').textContent = '';
  if (!term) { $('mapSearchErr').textContent = 'Please input a place name or coordinates.'; return $('mapSearch').focus(); }

  const m = term.match(/^(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)$/);
  if (m) {
    if (Math.abs(m[1]) > 90 || Math.abs(m[2]) > 180) { $('mapSearchErr').textContent = 'Please input valid coordinates.'; return; }
    showResults([]); return setCoords(+m[1], +m[2]);
  }

  const local = locations.filter(l => l.location_name.toLowerCase().includes(term.toLowerCase()))
    .map(l => ({ name: l.location_name, source: 'Saved campus place', lat: l.latitude, lng: l.longitude }));
  let online = lookupCache.get(term.toLowerCase());
  if (!online) {
    // OpenStreetMap allows at most 1 search per second and no search-while-typing.
    if (Date.now() - lastLookup < 1100) { $('mapSearchErr').textContent = 'Please wait a second, then search again.'; return; }
    lastLookup = Date.now();
    $('mapSearchBtn').disabled = true;
    try {
      const box = `${BOUNDS.getWest()},${BOUNDS.getNorth()},${BOUNDS.getEast()},${BOUNDS.getSouth()}`;
      const res = await fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&bounded=1&viewbox=${box}&q=${encodeURIComponent(term)}`);
      if (!res.ok) throw new Error('search failed');
      online = (await res.json()).map(r => ({ name: r.display_name, source: 'OpenStreetMap', lat: +r.lat, lng: +r.lon }));
      lookupCache.set(term.toLowerCase(), online);
    } catch {
      online = [];
      $('mapSearchErr').textContent = 'Online search is unavailable. Showing saved places only.';
    }
    $('mapSearchBtn').disabled = false;
  }
  const all = [...local, ...online];
  showResults(all);
  if (!all.length) $('mapSearchErr').textContent ||= 'No result near the campus. Click the spot on the map instead.';
  else setCoords(all[0].lat, all[0].lng);
});
$('mapResults').addEventListener('click', e => {
  const b = e.target.closest('[data-result]');
  const r = b && found[Number(b.dataset.result)];
  if (r) { setCoords(r.lat, r.lng); showResults([]); }
});
$('myPosBtn').addEventListener('click', () => {
  if (!navigator.geolocation) return say('GPS is not supported by this browser.', true);
  navigator.geolocation.getCurrentPosition(p => {
    if (!BOUNDS.contains([p.coords.latitude, p.coords.longitude])) return say('You are outside the campus area.', true);
    setCoords(p.coords.latitude, p.coords.longitude);
    say(`Position set. Accuracy about ${Math.round(p.coords.accuracy)} m.`);
  }, () => say('Unable to get your position. Allow location access and try again.', true), { enableHighAccuracy: true, timeout: 12000 });
});

/* ---------- photos ---------- */
function renderPhotos() {
  const on = editingId !== null;
  $('photoNote').hidden = on;
  $('photoTools').hidden = !on;
  if (!on) return;
  const mine = photosOf(editingId);
  $('photoGrid').innerHTML = mine.length ? mine.map(p => `
    <figure>
      <img src="${esc(p.url)}" alt="${esc(p.caption || 'Location photo')}" data-zoom>
      <figcaption>${esc(p.caption || 'No caption')}</figcaption>
      <button type="button" class="btn line sm" data-photo-del="${p.id}">${ico('i-trash')}Remove</button>
    </figure>`).join('') : '<span class="hint">No photos yet.</span>';
}

let chosenPhoto = null, convertToken = 0;
const isHeic = f => /^image\/hei[cf]$/i.test(f.type) || /\.hei[cf]$/i.test(f.name);

async function toUploadable(f) {
  if (!isHeic(f)) return f;
  if (!window.heic2any) throw new Error('HEIC converter did not load. Check your internet connection.');
  const out = await heic2any({ blob: f, toType: 'image/jpeg', quality: 0.85 });
  const blob = Array.isArray(out) ? out[0] : out;
  return new File([blob], f.name.replace(/\.hei[cf]$/i, '') + '.jpg', { type: 'image/jpeg' });
}
function clearPreview() {
  chosenPhoto = null;
  if ($('photoPreview').src) URL.revokeObjectURL($('photoPreview').src);
  $('photoPreview').removeAttribute('src');
  $('photoPreview').hidden = true;
}
$('photoFile').addEventListener('change', async () => {
  const token = ++convertToken;
  clearPreview();
  setError($('photoFile'), '');
  let f = $('photoFile').files[0];
  if (!f) return;
  if (isHeic(f)) { say('Converting HEIC photo to JPG...'); $('photoBtn').disabled = true; }
  try {
    f = await toUploadable(f);
  } catch (err) {
    if (token !== convertToken) return;
    $('photoBtn').disabled = false; say('');
    return setError($('photoFile'), err.message || 'This HEIC photo could not be converted.');
  }
  if (token !== convertToken) return;       // a newer file was chosen meanwhile
  $('photoBtn').disabled = false; say('');
  chosenPhoto = f;
  setError($('photoFile'), f.size > MAX_BYTES ? 'That photo is larger than 4 MB.' : '');
  $('photoPreview').src = URL.createObjectURL(f);
  $('photoPreview').hidden = false;
});
$('photoForm').addEventListener('submit', async e => {
  e.preventDefault();
  if (editingId === null || !validate($('photoForm'))) return;
  const f = chosenPhoto;
  if (!f) return setError($('photoFile'), 'Please wait for the photo to finish converting, or choose another.');
  if (f.size > MAX_BYTES) return setError($('photoFile'), 'That photo is larger than 4 MB.');
  const fd = new FormData();
  fd.append('photo', f);
  fd.append('location_id', String(editingId));
  fd.append('caption', $('photoCap').value.trim());
  $('photoBtn').disabled = true;
  try {
    const r = await request('photos.php?action=upload', { method: 'POST', headers: { 'X-Requested-With': 'fetch' }, body: fd });
    say(r.message);
    $('photoForm').reset(); clearPreview();
    await loadPhotos(); renderPhotos(); render();
  } catch (err) { fail(err); }
  $('photoBtn').disabled = false;
});
$('photoGrid').addEventListener('click', async e => {
  if (e.target.matches('[data-zoom]')) {
    hideHover(); $('lbImg').src = e.target.getAttribute('src'); $('lightbox').hidden = false; return;
  }
  const b = e.target.closest('[data-photo-del]');
  if (!b || !confirm('Remove this photo?')) return;
  try {
    const r = await request('photos.php?action=delete', {
      method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' },
      body: JSON.stringify({ id: Number(b.dataset.photoDel) })
    });
    say(r.message);
    await loadPhotos(); renderPhotos(); render();
  } catch (err) { fail(err); }
});

const FIELDS = ['name', 'category', 'description', 'department', 'floor_info', 'room_info', 'opening_hours', 'contact_info', 'latitude', 'longitude'];

function resetRoomForm(keepParent = false) {
  editingRoomId = null;
  const prevLoc = $('rLocation').value;
  $('roomForm').reset();
  ['rLocation', 'rFloor', 'rName'].forEach(f => setError($(f), ''));
  if (editingId) $('rLocation').value = String(editingId);
  else if (keepParent && prevLoc) $('rLocation').value = prevLoc;
  const loc = locations.find(l => l.id === Number($('rLocation').value));
  if (loc) $('rBuilding').value = loc.department || loc.location_name;
  $('roomSaveLabel').textContent = 'Add Room';
  $('roomCancelBtn').hidden = true;
}

function renderRoomsPanel() {
  const locId = Number($('rLocation').value || editingId || 0);
  const loc = locations.find(l => l.id === locId);
  $('roomHint').textContent = loc
    ? `Managing floors & rooms inside "${loc.location_name}".`
    : 'Choose an existing building below (or save a new building first) to add specific floors and rooms.';
  if (!loc) { $('roomList').innerHTML = ''; return; }
  const rooms = loc.rooms || [];
  $('roomList').innerHTML = rooms.length ? rooms.map(r => `
    <div class="rrow">
      <div>
        <span class="rbadge">${esc(r.room_number || r.floor_label)}</span>
        <b>${esc(r.room_name)}</b>
        <small>${esc(r.floor_label)}${r.building_name ? ' &middot; ' + esc(r.building_name) : ''}${r.room_type ? ' &middot; ' + esc(r.room_type) : ''}${r.notes ? ' &middot; ' + esc(r.notes) : ''}</small>
      </div>
      <div class="act">
        <button type="button" class="btn ghost sm" data-room-edit="${r.id}">${ico('i-edit')}Edit</button>
        <button type="button" class="btn line sm" data-room-del="${r.id}">${ico('i-trash')}Delete</button>
      </div>
    </div>`).join('') : '<p class="hint">No rooms listed inside this building yet.</p>';
}

$('rLocation').addEventListener('change', () => {
  const loc = locations.find(l => l.id === Number($('rLocation').value));
  if (loc && !$('rBuilding').value.trim()) $('rBuilding').value = loc.department || loc.location_name;
  renderRoomsPanel();
});
$('roomCancelBtn').addEventListener('click', () => resetRoomForm(true));

$('roomForm').addEventListener('submit', async e => {
  e.preventDefault();
  if (!validate($('roomForm'))) return say('Please fill in the required room fields.', true);
  const v = id => $(id).value.trim();
  const payload = {
    location_id: Number($('rLocation').value),
    building_name: v('rBuilding'),
    floor_label: v('rFloor'),
    room_number: v('rNumber'),
    room_name: v('rName'),
    room_type: $('rType').value,
    notes: v('rNotes'),
  };
  $('roomSaveBtn').disabled = true;
  try {
    const isNew = editingRoomId === null;
    const r = isNew ? await send('POST', 'room', payload) : await send('PUT', 'room', { ...payload, id: editingRoomId });
    say(r.message);
    const keepLoc = String(payload.location_id);
    await loadData();
    $('rLocation').value = keepLoc;
    resetRoomForm(true);
    renderRoomsPanel();
  } catch (err) { fail(err); }
  $('roomSaveBtn').disabled = false;
});

$('roomList').addEventListener('click', async e => {
  const b = e.target.closest('button');
  if (!b) return;
  const loc = locations.find(l => l.id === Number($('rLocation').value));
  const rm = (loc?.rooms || []).find(r => r.id === Number(b.dataset.roomEdit || b.dataset.roomDel));
  if (!rm) return;
  if (b.dataset.roomEdit) {
    editingRoomId = rm.id;
    $('rLocation').value = String(rm.location_id);
    $('rBuilding').value = rm.building_name || loc.department || loc.location_name || '';
    $('rFloor').value = rm.floor_label || '';
    $('rNumber').value = rm.room_number || '';
    $('rName').value = rm.room_name || '';
    $('rType').value = rm.room_type || '';
    $('rNotes').value = rm.notes || '';
    $('roomSaveLabel').textContent = 'Update Room';
    $('roomCancelBtn').hidden = false;
    $('rName').focus();
  } else if (confirm(`Remove "${rm.room_name}"?`)) {
    try {
      const keepLoc = String(rm.location_id);
      say((await request(`${API}?action=room&id=${rm.id}`, { method: 'DELETE' })).message);
      await loadData();
      $('rLocation').value = keepLoc;
      resetRoomForm(true);
      renderRoomsPanel();
    } catch (err) { fail(err); }
  }
});

function resetForm() {
  editingId = null;
  $('locForm').reset();
  FIELDS.forEach(f => setError($(f), ''));
  adaptForm();
  $('saveLabel').textContent = 'Save Location';
  $('mapSearch').value = ''; $('mapSearchErr').textContent = ''; showResults([]);
  if (pickMarker) { pickMap.removeLayer(pickMarker); pickMarker = null; }
  $('photoForm').reset(); clearPreview();
  renderPhotos();
  resetRoomForm(false);
  renderRoomsPanel();
}
function editLocation(l) {
  resetForm();
  editingId = l.id;
  $('name').value = l.location_name;
  FIELDS.slice(1, 8).forEach(f => { $(f).value = l[f] || ''; });
  $('status').value = l.status;
  $('is_accessible').checked = !!l.is_accessible;
  adaptForm();
  $('saveLabel').textContent = 'Update Location';
  setTab('form');
  setCoords(l.latitude, l.longitude);
  renderPhotos();
  $('rLocation').value = String(l.id);
  $('rBuilding').value = l.department || l.location_name;
  renderRoomsPanel();
  scrollTo({ top: 0 });
}
$('cancelBtn').addEventListener('click', () => { resetForm(); setTab('places'); say(''); });

$('locForm').addEventListener('submit', async e => {
  e.preventDefault();
  if (!validate($('locForm'))) return say('Please input all required fields.', true);
  const v = id => $(id).value.trim();
  const d = {
    location_name: v('name'), category: v('category'), status: v('status'),
    department: v('department'), description: v('description'),
    floor_info: v('floor_info'), room_info: v('room_info'), opening_hours: v('opening_hours'), contact_info: v('contact_info'),
    is_accessible: $('is_accessible').checked, latitude: v('latitude'), longitude: v('longitude')
  };
  if (!BOUNDS.contains([Number(d.latitude), Number(d.longitude)]) && !confirm('These coordinates are outside the campus area. Save anyway?')) return;

  $('saveBtn').disabled = true;
  try {
    const isNew = editingId === null;
    const r = isNew ? await send('POST', 'location', d) : await send('PUT', 'location', { ...d, id: editingId });
    say(isNew ? `${r.message} You can now add photos or rooms.` : r.message);
    await loadData();
    if (isNew) {
      const saved = locations.find(l => l.id === r.id);
      if (saved) editLocation(saved);
    } else { resetForm(); setTab('places'); }
  } catch (err) { fail(err); }
  $('saveBtn').disabled = false;
});

function toPayload(l, status) {
  return {
    id: l.id, location_name: l.location_name, category: l.category, status,
    department: l.department || '', description: l.description || '', floor_info: l.floor_info || '',
    room_info: l.room_info || '', opening_hours: l.opening_hours || '', contact_info: l.contact_info || '',
    is_accessible: l.is_accessible, latitude: l.latitude, longitude: l.longitude
  };
}
$('rows').addEventListener('click', async e => {
  const b = e.target.closest('button');
  if (!b) return;
  const l = locations.find(x => x.id === Number(b.dataset.edit || b.dataset.off || b.dataset.restore));
  if (!l) return;
  try {
    if (b.dataset.edit) editLocation(l);
    else if (b.dataset.off) {
      if (!confirm(`Deactivate "${l.location_name}"? It will be hidden from the public map but can be restored.`)) return;
      say((await request(`${API}?action=location&id=${l.id}`, { method: 'DELETE' })).message); await loadData();
    } else {
      await send('PUT', 'location', toPayload(l, 'unknown'));
      say('Location restored.'); await loadData();
    }
  } catch (err) { fail(err); }
});

function renderReports() {
  $('reportBadge').textContent = reports.length;
  $('reportBadge').hidden = !reports.length;
  $('reports').innerHTML = reports.length ? reports.map(r => `
    <article>
      <div><b>${esc(r.location_name || 'General')}</b> <span class="pill">${esc(r.report_type.replace(/_/g, ' '))}</span>
        <p>${esc(r.message)}</p><small>${esc(r.created_at)}</small></div>
      <div class="actions">
        <button type="button" class="btn sm" data-report="${r.id}" data-status="accepted">Accept</button>
        <button type="button" class="btn line sm" data-report="${r.id}" data-status="declined">Decline</button>
      </div>
    </article>`).join('') : '<p class="hint">No pending reports.</p>';
}
$('reports').addEventListener('click', async e => {
  const b = e.target.closest('[data-report]');
  if (!b) return;
  try {
    say((await send('PUT', 'feedback', { id: Number(b.dataset.report), status: b.dataset.status })).message);
    await loadData();
  } catch (err) { fail(err); }
});

function renderNotices() {
  $('noticeList').innerHTML = notices.length ? notices.map(n => `
    <article>
      <div><b>${esc(n.title)}</b> <span class="pill">${esc(n.notice_type)}</span>
        <p>${esc(n.body)}</p><small>Expires: ${esc(n.expires_at || 'Not specified')}</small></div>
      <div class="actions"><button type="button" class="btn line sm" data-notice="${n.id}">${ico('i-trash')}Remove</button></div>
    </article>`).join('') : '<p class="hint">No active notices.</p>';
}
$('noticeForm').addEventListener('submit', async e => {
  e.preventDefault();
  if (!validate($('noticeForm'))) return;
  try {
    say((await send('POST', 'notice', {
      title: $('nTitle').value.trim(), body: $('nBody').value.trim(),
      notice_type: $('nType').value, expires_at: $('nExpires').value
    })).message);
    $('noticeForm').reset(); await loadData();
  } catch (err) { fail(err); }
});
$('noticeList').addEventListener('click', async e => {
  const b = e.target.closest('[data-notice]');
  if (!b || !confirm('Remove this notice?')) return;
  try {
    say((await request(`${API}?action=notice&id=${Number(b.dataset.notice)}`, { method: 'DELETE' })).message);
    await loadData();
  } catch (err) { fail(err); }
});

checkAuth();
</script>
</body>
</html>