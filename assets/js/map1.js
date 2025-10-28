document.addEventListener("DOMContentLoaded", () => {
  // 1. Inisialisasi Peta
  // Koordinat pusat Banda Aceh
  const map = L.map("map").setView([5.55, 95.32], 13);

  // Tambahkan layer OpenStreetMap
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution:
      '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
  }).addTo(map);

  const faskesListContainer = document.getElementById("faskes-list");
  const findNearestBtn = document.getElementById("find-nearest-btn");
  let userMarker;
  const markers = {}; // Objek untuk menyimpan semua marker faskes

  // 2. Fungsi untuk memuat dan menampilkan data faskes
  async function loadFaskes(lat = null, lon = null) {
    let apiUrl = "api/get_faskes.php";
    if (lat && lon) {
      apiUrl += `?lat=${lat}&lon=${lon}`;
    }

    try {
      const response = await fetch(apiUrl);
      const faskesData = await response.json();

      // Hapus marker lama
      Object.values(markers).forEach((marker) => map.removeLayer(marker));

      faskesListContainer.innerHTML = ""; // Kosongkan daftar

      faskesData.forEach((faskes) => {
        // Tambahkan marker ke peta
        const marker = L.marker([faskes.latitude, faskes.longitude]).addTo(map);

        // Konten Popup
        let popupContent = `<b>${faskes.nama_faskes}</b><br>${faskes.alamat}<br>Jenis: ${faskes.jenis}`;
        if (faskes.jarak_km) {
          popupContent += `<br>Jarak: ${faskes.jarak_km} km`;
        }
        marker.bindPopup(popupContent);

        markers[faskes.id] = marker; // Simpan marker

        // Tambahkan item ke sidebar
        const item = document.createElement("div");
        item.className = "faskes-item";
        item.innerHTML = `
                    <h3>${faskes.nama_faskes}</h3>
                    <p>${faskes.jenis}</p>
                    ${
                      faskes.jarak_km
                        ? `<p><strong>Jarak: ${faskes.jarak_km} km</strong></p>`
                        : ""
                    }
                `;
        // Ketika item di sidebar di-klik, buka popup marker di peta
        item.addEventListener("click", () => {
          map.flyTo([faskes.latitude, faskes.longitude], 15);
          marker.openPopup();
        });
        faskesListContainer.appendChild(item);
      });
    } catch (error) {
      console.error("Gagal memuat data faskes:", error);
      faskesListContainer.innerHTML =
        "<p>Gagal memuat data. Silakan coba lagi nanti.</p>";
    }
  }

  // 3. Fungsi untuk mencari lokasi pengguna dan faskes terdekat
  findNearestBtn.addEventListener("click", () => {
    if (!navigator.geolocation) {
      alert("Geolocation tidak didukung oleh browser Anda.");
      return;
    }

    faskesListContainer.innerHTML = "<p>Mencari lokasi Anda...</p>";

    navigator.geolocation.getCurrentPosition(
      (position) => {
        const userLat = position.coords.latitude;
        const userLon = position.coords.longitude;

        // Hapus marker lokasi pengguna sebelumnya jika ada
        if (userMarker) {
          map.removeLayer(userMarker);
        }

        // Tambahkan marker untuk lokasi pengguna
        userMarker = L.marker([userLat, userLon], {
          icon: L.icon({
            iconUrl:
              "https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png",
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41],
          }),
        }).addTo(map);
        userMarker.bindPopup("<b>Lokasi Anda</b>").openPopup();
        map.setView([userLat, userLon], 14);

        // Muat data faskes terdekat berdasarkan lokasi pengguna
        loadFaskes(userLat, userLon);
      },
      () => {
        alert(
          "Tidak dapat mengakses lokasi Anda. Pastikan Anda mengizinkan akses lokasi."
        );
        faskesListContainer.innerHTML = "<p>Gagal mendapatkan lokasi.</p>";
      }
    );
  });

  // Muat semua faskes saat halaman pertama kali dibuka
  loadFaskes();
});
