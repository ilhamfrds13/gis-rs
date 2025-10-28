document.addEventListener("DOMContentLoaded", () => {
  // === 1. Inisialisasi peta ===
  const map = L.map("map").setView([5.55, 95.32], 13);
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
  }).addTo(map);

  // === 2. Variabel global ===
  const faskesListContainer = document.getElementById("faskes-list");
  const findNearestBtn = document.getElementById("find-nearest-btn");
  let userMarker;
  let routingControl = null;

  const markersByType = {
    "Rumah Sakit": [],
    Klinik: [],
    Puskesmas: [],
  };

  // === 3. Ikon marker ===
  const createColorIcon = (color) =>
    new L.Icon({
      iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
      shadowUrl:
        "https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png",
      iconSize: [25, 41],
      iconAnchor: [12, 41],
      popupAnchor: [1, -34],
      shadowSize: [41, 41],
    });

  const icons = {
    "Rumah Sakit": createColorIcon("red"),
    Klinik: createColorIcon("orange"),
    Puskesmas: createColorIcon("green"),
    user: createColorIcon("blue"),
  };

  // === 4. Fungsi tampilkan rute ===
  function tampilkanRute(destLat, destLon) {
    if (!userMarker) {
      alert("Silakan tekan tombol 'Temukan Lokasi Saya' terlebih dahulu!");
      return;
    }
    const userLatLng = userMarker.getLatLng();
    if (routingControl) map.removeControl(routingControl);

    routingControl = L.Routing.control({
      waypoints: [
        L.latLng(userLatLng.lat, userLatLng.lng),
        L.latLng(destLat, destLon),
      ],
      addWaypoints: false,
      draggableWaypoints: false,
      routeWhileDragging: false,
      createMarker: () => null,
      lineOptions: { styles: [{ color: "blue", weight: 5 }] },
    }).addTo(map);
  }

  // === 5. Rangkuman ===
  async function loadSummary() {
    try {
      const res = await fetch("api/get_summary.php");
      const data = await res.json();
      document.getElementById("total-rs").textContent = data["Rumah Sakit"] || 0;
      document.getElementById("total-klinik").textContent = data["Klinik"] || 0;
      document.getElementById("total-puskesmas").textContent =
        data["Puskesmas"] || 0;
    } catch (e) {
      console.error(e);
    }
  }

  // === 6. Muat dan tampilkan faskes ===
  async function loadFaskes(lat = null, lon = null) {
    let url = "api/get_faskes.php";
    if (lat && lon) url += `?lat=${lat}&lon=${lon}`;

    try {
      const res = await fetch(url);
      const data = await res.json();

      // hapus marker lama
      Object.values(markersByType)
        .flat()
        .forEach((m) => map.removeLayer(m));
      Object.keys(markersByType).forEach((k) => (markersByType[k] = []));
      faskesListContainer.innerHTML = "";

      data.forEach((faskes) => {
        const icon = icons[faskes.jenis] || createColorIcon("grey");
        const marker = L.marker([faskes.latitude, faskes.longitude], { icon });

        // isi popup
        const htmlPopup = `
          <div style="font-size:14px;">
            <b>${faskes.nama_faskes}</b><br>
            ${faskes.alamat}<br>
            Jenis: ${faskes.jenis}<br>
            Telepon: ${faskes.no_telepon || "-"}<br>
            Kapasitas: ${faskes.kapasitas || 0} tempat tidur<br>
            ${faskes.jarak_km ? `<b>Jarak: ${faskes.jarak_km} km</b><br>` : ""}
            <button class="lihat-rute" 
              data-lat="${faskes.latitude}" 
              data-lon="${faskes.longitude}"
              style="margin-top:6px;padding:6px;width:100%;background:#007bff;
                     color:#fff;border:none;border-radius:4px;cursor:pointer;">
              🗺️ Lihat Rute
            </button>
          </div>`;
        marker.bindPopup(htmlPopup).addTo(map);

        // === penting: daftar event klik tombol setelah popup terbuka ===
        marker.on("popupopen", (e) => {
          const content = e.popup._contentNode;
          // cegah klik popup menutup otomatis
          L.DomEvent.disableClickPropagation(content);

          const btn = content.querySelector(".lihat-rute");
          if (btn) {
            btn.addEventListener("click", (ev) => {
              ev.stopPropagation(); // cegah popup close
              const destLat = parseFloat(btn.dataset.lat);
              const destLon = parseFloat(btn.dataset.lon);
              tampilkanRute(destLat, destLon);
            });
          }
        });

        // simpan marker
        if (markersByType[faskes.jenis])
          markersByType[faskes.jenis].push(marker);

        // sidebar
        const item = document.createElement("div");
        item.className = "faskes-item";
        item.innerHTML = `
          <h3>${faskes.nama_faskes}</h3>
          <p>${faskes.jenis}</p>
          ${
            faskes.jarak_km
              ? `<p><strong>Jarak: ${faskes.jarak_km} km</strong></p>`
              : ""
          }`;
        item.addEventListener("click", () => {
          map.flyTo([faskes.latitude, faskes.longitude], 15);
          marker.openPopup();
        });
        faskesListContainer.appendChild(item);
      });
    } catch (e) {
      console.error("Gagal memuat data faskes:", e);
    }
  }

  // === 7. Lokasi pengguna ===
  findNearestBtn.addEventListener("click", () => {
    if (!navigator.geolocation) {
      alert("Browser Anda tidak mendukung geolokasi!");
      return;
    }
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const { latitude, longitude } = pos.coords;
        if (userMarker) map.removeLayer(userMarker);
        userMarker = L.marker([latitude, longitude], { icon: icons.user })
          .addTo(map)
          .bindPopup("<b>Lokasi Anda</b>")
          .openPopup();
        map.flyTo([latitude, longitude], 14);
        loadFaskes(latitude, longitude);
      },
      () => alert("Gagal mendeteksi lokasi.")
    );
  });

  // === 8. Load awal ===
  loadSummary();
  loadFaskes();
});
