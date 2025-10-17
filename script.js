document.addEventListener('DOMContentLoaded', () => {

  /* PAGE SWITCH & NAV */
  function showPage(target) {
    document.querySelectorAll('.nav-link').forEach(x => x.classList.remove('active'));
    const nav = document.querySelector('.nav-link[data-target="' + target + '"]');
    if (nav) nav.classList.add('active');

    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    const el = document.getElementById(target);
    if (el) el.classList.add('active');

    if (target === 'map') {
      document.body.classList.add('map-visible');
      setTimeout(() => { if (window.map) { window.map.invalidateSize(); fitToMarkersIfAny(); } }, 240);
    } else {
      document.body.classList.remove('map-visible');
    }
  }

  document.querySelectorAll('.nav-link[data-target]').forEach(a => {
    a.addEventListener('click', (e) => { e.preventDefault(); showPage(a.dataset.target); });
  });

  document.getElementById('openMapBtn')?.addEventListener('click', e => { e.preventDefault(); showPage('map'); });
  document.getElementById('closeMapBtn')?.addEventListener('click', e => { e.preventDefault(); showPage('home'); });

  /* ABOUT — Versi Valid (bukan dummy) */
  const aboutSlides = [
    {
      id: 'intro',
      title: 'Tentang Peta Segar',
      html: `
        <h2>Peta Segar — Proyek Pemetaan Stand Minuman di Palu</h2>
        <p><strong>Peta Segar</strong> adalah website pemetaan interaktif yang menampilkan lokasi stand minuman segar di Kota Palu. 
        Data diperoleh dari survei lapangan secara langsung, mencakup nama stand, jenis minuman, jam buka, alamat, dan foto lokasi.</p>
        <p>Tujuan utamanya adalah membantu masyarakat menemukan minuman lokal seperti <em>es teh, kopi, jus, dan camilan segar</em> dengan mudah,
        sekaligus mendukung pelaku UMKM agar lebih dikenal luas.</p>`
    },
    {
      id: 'features',
      title: 'Fitur Utama',
      html: `
        <h2>Fitur & Teknologi</h2>
        <ul>
          <li>🗺️ Peta interaktif berbasis <strong>Leaflet.js</strong> dengan clustering marker</li>
          <li>🔍 Fitur pencarian dan filter berdasarkan kategori minuman</li>
          <li>📊 Statistik jumlah stand, kategori, dan data survei</li>
          <li>🧭 Navigasi antar halaman tanpa reload</li>
          <li>🛠️ CRUD admin menggunakan <strong>PHP</strong> dan <strong>Firebase</strong></li>
          <li>📱 Tampilan responsif dan ramah pengguna (mobile-friendly)</li>
        </ul>`
    },
    {
      id: 'development',
      title: 'Proses Pengembangan',
      html: `
        <h2>Metode & Proses Pengembangan</h2>
        <p>Proyek ini dikembangkan dengan metode <strong>Prototyping</strong>, di mana sistem dirancang secara iteratif dan langsung diuji oleh pengguna.
        Data dikumpulkan melalui observasi dan survei lapangan, dilengkapi dokumentasi foto lokasi dan hasil wawancara singkat dengan pemilik stand.</p>
        <p>Teknologi yang digunakan mencakup HTML, CSS, JavaScript, PHP, dan Firebase Realtime Database sebagai penyimpanan data.</p>`
    },
    {
      id: 'team',
      title: 'Tim Pengembang',
      html: `
        <h2>Tim Pengembang Peta Segar</h2>
        <div style="display:flex;gap:16px;flex-wrap:wrap;justify-content:center;margin-top:14px;text-align:center">
          <div style="flex:1 1 240px;max-width:280px">
            <img src="img/syahrul.jpg" alt="Moh. Syahrul" style="width:100%;height:160px;object-fit:cover;border-radius:10px">
            <h3>Moh. Syahrul</h3>
            <p><em>Pengembang utama & perancang sistem (UI/UX, database, pemrograman, integrasi penuh proyek)</em></p>
          </div>
          <div style="flex:1 1 240px;max-width:280px">
            <img src="img/mifta.jpg" alt="Miftahul Hidayat" style="width:100%;height:160px;object-fit:cover;border-radius:10px">
            <h3>Miftahul Hidayat</h3>
            <p><em>Kontributor sebagian pada diagram & penyusunan laporan</em></p>
          </div>
          <div style="flex:1 1 240px;max-width:280px">
            <img src="img/randy.jpg" alt="Randy Raditya" style="width:100%;height:160px;object-fit:cover;border-radius:10px">
            <h3>Randy Raditya</h3>
            <p><em>Kontributor sebagian pada diagram & laporan dokumentasi</em></p>
          </div>
        </div>`
    }
  ];

  let aboutIndex = 0;
  const aboutFrame = document.getElementById('aboutFrame');
  function renderAbout() { aboutFrame.innerHTML = aboutSlides[aboutIndex].html; }
  document.getElementById('leftAbout').addEventListener('click', () => { aboutIndex = (aboutIndex - 1 + aboutSlides.length) % aboutSlides.length; renderAbout(); });
  document.getElementById('rightAbout').addEventListener('click', () => { aboutIndex = (aboutIndex + 1) % aboutSlides.length; renderAbout(); });
  renderAbout();

  /* MAP SETUP */
  window.map = L.map('mapid', { zoomControl: true, preferCanvas: true }).setView([-0.8433, 119.8875], 14);
  L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; OSM | CARTO',
    maxZoom: 19
  }).addTo(map);

  const cluster = L.markerClusterGroup({ spiderfyOnMaxZoom: true, showCoverageOnHover: false, disableClusteringAtZoom: 17 });
  map.addLayer(cluster);

  const colors = {
    'Es Teh': '#ff9f1c',
    'Kopi': '#b45309',
    'Jus / Smoothies': '#16a34a',
    'Minuman & Snack (campur)': '#06b6d4',
    'Lainnya': '#ec4899'
  };

  let markersByCategory = {}, allMarkers = [];

  function createIcon(color) {
    return L.divIcon({
      html: `<i style="background:${color};display:block;width:16px;height:16px;border-radius:50%;border:2px solid #fff"></i>`,
      className: '', iconSize: [18, 18], iconAnchor: [9, 9]
    });
  }

  function escapeHtml(s) { return String(s || '').replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;').replaceAll('"', '&quot;').replaceAll("'", '&#039;'); }

  function popupHtml(d) {
    const name = d.name_stand || d.name || d.title || d.nama || '-';
    const category = d.category || d.kategori || '-';
    const address = d.address || d.alamat || '-';
    const hours = d.open_hours || d.jam || '-';
    const phone = d.phone || d.telepon || d.hp || '-';
    const desc = d.description || d.keterangan || '';
    const standImg = d.photo_stand || d.foto_stand || d.photo || d.img || d.photo_menu || d.foto_menu || '';

    return `<div style="font-family:Poppins, sans-serif;max-width:420px">
      <h3>${escapeHtml(name)}</h3>
      <div style="font-size:13px;color:#444">
        <div><strong>Kategori:</strong> ${escapeHtml(category)}</div>
        <div><strong>Alamat:</strong> ${escapeHtml(address)}</div>
        <div><strong>Jam:</strong> ${escapeHtml(hours)}</div>
        <div><strong>Kontak:</strong> ${escapeHtml(phone)}</div>
      </div>
      ${desc ? `<p style="margin-top:8px;color:#333">${escapeHtml(desc)}</p>` : ''}
      ${standImg ? `<img src="${escapeHtml(standImg)}" alt="${escapeHtml(name)}" style="width:100%;margin-top:8px;border-radius:8px">` : ''}
    </div>`;
  }

  function toLatLng(item) {
    const latKeys = ['latitude', 'lat', 'y']; const lonKeys = ['longitude', 'lng', 'lon', 'long', 'x'];
    let lat = null, lon = null;
    for (const k of latKeys) if (item[k] !== undefined) { lat = parseFloat(item[k]); break; }
    for (const k of lonKeys) if (item[k] !== undefined) { lon = parseFloat(item[k]); break; }
    if ((lat === null || isNaN(lat)) && item.location && typeof item.location === 'string') {
      const p = item.location.split(/[,\s]+/); if (p.length >= 2) { lat = parseFloat(p[0]); lon = parseFloat(p[1]); }
    }
    if (lat === null || lon === null || isNaN(lat) || isNaN(lon)) return null;
    return [lat, lon];
  }

  function addMarkerFromItem(item) {
    const ll = toLatLng(item); if (!ll) return null;
    const cat = item.category || item.kategori || 'Lainnya';
    const color = colors[cat] || '#ff66aa';
    const icon = createIcon(color);
    const marker = L.marker(ll, { icon });
    marker.bindPopup(popupHtml(item), { maxWidth: 420, autoPan: true });
    if (!markersByCategory[cat]) markersByCategory[cat] = [];
    markersByCategory[cat].push(marker);
    cluster.addLayer(marker);
    allMarkers.push({ marker, data: item });
    return marker;
  }

  const legendContainer = document.getElementById('legendContainer');
  function buildLegend() {
    legendContainer.innerHTML = '';
    const div = document.createElement('div');
    div.className = 'legend';
    div.innerHTML = `<h4>Kategori</h4>`;
    Object.keys(colors).forEach(cat => {
      const row = document.createElement('div');
      row.className = 'legend-item'; row.dataset.cat = cat;
      row.innerHTML = `<span class="legend-color" style="background:${colors[cat]}"></span><span style="flex:1">${cat}</span><span class="count">0</span>`;
      row.addEventListener('click', () => { toggleCategory(cat, row); });
      div.appendChild(row);
    });
    legendContainer.appendChild(div);
  }

  function toggleCategory(cat, elem) {
    const disabled = elem.classList.toggle('disabled');
    const list = markersByCategory[cat] || [];
    if (disabled) { list.forEach(m => cluster.removeLayer(m)); elem.style.opacity = 0.45; }
    else { list.forEach(m => cluster.addLayer(m)); elem.style.opacity = 1; }
  }

  async function loadData() {
    try {
      const resp = await fetch('get_titik.php', { cache: 'no-store' });
      if (!resp.ok) throw new Error('Network response not ok');
      const data = await resp.json();

      data.forEach(item => {
        ['photo_stand', 'foto_stand', 'photo', 'img', 'photo_menu', 'foto_menu'].forEach(k => {
          if (item[k] && typeof item[k] === 'string') {
            const v = item[k].trim();
            if (v && !v.match(/^https?:\/\//i) && !v.startsWith('/')) item[k] = 'img/' + v;
          }
        });
      });

      markersByCategory = {}; allMarkers = []; cluster.clearLayers();
      const dl = document.getElementById('listStand'); if (dl) dl.innerHTML = '';

      data.forEach(item => {
        addMarkerFromItem(item);
        const nm = item.name_stand || item.name || item.title || item.nama;
        if (dl && nm) { const opt = document.createElement('option'); opt.value = nm; dl.appendChild(opt); }
      });

      buildLegend();
      document.querySelectorAll('.legend-item').forEach(it => {
        const c = it.dataset.cat; it.querySelector('.count').textContent = (markersByCategory[c] || []).length;
      });

      if (document.body.classList.contains('map-visible')) fitToMarkersIfAny();
    } catch (err) { console.error('Gagal load titik', err); }
  }

  function fitToMarkersIfAny() {
    if (!allMarkers.length) return;
    const bounds = L.latLngBounds(allMarkers.map(it => it.marker.getLatLng()));
    map.fitBounds(bounds.pad(0.12));
  }

  function doSearch(text) {
    if (!text || text.trim() === '') { map.setView([-0.8433, 119.8875], 14); return; }
    const t = text.toLowerCase();
    const found = allMarkers.find(it => ((it.data.name_stand || it.data.name || '').toLowerCase()).includes(t));
    if (found) {
      showPage('map');
      setTimeout(() => {
        if (window.map) { window.map.invalidateSize(); map.setView(found.marker.getLatLng(), 17); found.marker.openPopup(); }
      }, 260);
    } else alert('Stand tidak ditemukan');
  }

  document.getElementById('btnSearch').addEventListener('click', () => doSearch(document.getElementById('searchInput').value));
  document.getElementById('searchInput').addEventListener('keyup', e => { if (e.key === 'Enter') doSearch(e.target.value); });

  // Start
  loadData();
  window.addEventListener('resize', () => { if (window.map) window.map.invalidateSize(); });
  setTimeout(() => { if (document.body.classList.contains('map-visible') && window.map) { map.invalidateSize(); fitToMarkersIfAny(); } }, 400);
});
