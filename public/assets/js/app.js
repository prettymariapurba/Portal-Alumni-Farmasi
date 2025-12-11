// Portal Alumni Farmasi - JavaScript

const API_BASE_URL = "/api";

// Fetch data from API
async function fetchAPI(endpoint) {
  try {
    const response = await fetch(`${API_BASE_URL}/${endpoint}`);
    const data = await response.json();
    return data;
  } catch (error) {
    console.error("Error fetching data:", error);
    return null;
  }
}

// Load Alumni
async function loadAlumni(program = "", tahun = "") {
  const alumniList = document.getElementById("alumniList");
  alumniList.innerHTML = '<div class="loading">Memuat data alumni...</div>';

  let url = "alumni?limit=50";
  if (program) url += `&program=${program}`;
  if (tahun) url += `&tahun=${tahun}`;

  const result = await fetchAPI(url);

  if (!result || !result.success) {
    alumniList.innerHTML = '<div class="error">Gagal memuat data alumni</div>';
    return;
  }

  if (result.data.length === 0) {
    alumniList.innerHTML = '<div class="error">Tidak ada data alumni</div>';
    return;
  }

  alumniList.innerHTML = "";
  result.data.forEach((alumni) => {
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `
            <h3>${alumni.nama}</h3>
            <span class="badge">${alumni.program}</span>
            <span class="badge">${alumni.tahun_lulus}</span>
            <p class="info">📍 ${alumni.tempat_kerja || "-"}</p>
            <p class="info">🏙️ ${alumni.kota || "-"}</p>
            <p class="info">📊 Nilai: ${alumni.nilai_akhir || "-"}</p>
        `;
    alumniList.appendChild(card);
  });
}

// Load Testimonials
async function loadTestimonials() {
  const testimonialList = document.getElementById("testimonialList");
  testimonialList.innerHTML = '<div class="loading">Memuat testimoni...</div>';

  const result = await fetchAPI("testimonials?limit=20");

  if (!result || !result.success) {
    testimonialList.innerHTML =
      '<div class="error">Gagal memuat testimoni</div>';
    return;
  }

  if (result.data.length === 0) {
    testimonialList.innerHTML = '<div class="error">Belum ada testimoni</div>';
    return;
  }

  testimonialList.innerHTML = "";
  result.data.forEach((testi) => {
    const card = document.createElement("div");
    card.className = "card";

    const stars = "⭐".repeat(testi.rating);

    card.innerHTML = `
            <div class="rating">${stars}</div>
            <p>"${testi.testimoni}"</p>
            <hr style="margin: 1rem 0; border: none; border-top: 1px solid #eee;">
            <h4>${testi.nama}</h4>
            <span class="badge">${testi.program}</span>
            <p class="info">${testi.tempat_kerja || ""}</p>
        `;
    testimonialList.appendChild(card);
  });

  // Update average rating in summary
  if (result.average_rating) {
    document.getElementById("avgRating").textContent =
      result.average_rating + " ⭐";
  }
}

// Load Statistics
async function loadStatistics() {
  const statisticsList = document.getElementById("statisticsList");
  statisticsList.innerHTML = '<div class="loading">Memuat statistik...</div>';

  const result = await fetchAPI("statistics");

  if (!result || !result.success) {
    statisticsList.innerHTML =
      '<div class="error">Gagal memuat statistik</div>';
    return;
  }

  if (result.data.length === 0) {
    statisticsList.innerHTML = '<div class="error">Belum ada statistik</div>';
    return;
  }

  statisticsList.innerHTML = "";

  // Display overall stats
  if (result.overall && result.overall.length > 0) {
    result.overall.forEach((stat) => {
      const card = document.createElement("div");
      card.className = "card";
      card.innerHTML = `
                <h3>${stat.program}</h3>
                <p class="info">Total Peserta: ${stat.total_peserta}</p>
                <p class="info">Total Lulus: ${stat.total_lulus}</p>
                <p class="info" style="color: #28a745; font-weight: bold;">
                    Success Rate: ${stat.avg_persentase_lulus}%
                </p>
                <p class="info">Rata-rata Nilai: ${stat.avg_nilai}</p>
            `;
      statisticsList.appendChild(card);
    });
  }
}

// Load Summary Stats
async function loadSummary() {
  // Total Alumni
  const alumniResult = await fetchAPI("alumni?limit=1");
  if (alumniResult && alumniResult.success) {
    document.getElementById("totalAlumni").textContent = alumniResult.total;
  }

  // Success Rate (from statistics)
  const statsResult = await fetchAPI("statistics");
  if (statsResult && statsResult.success && statsResult.overall) {
    const totalPeserta = statsResult.overall.reduce(
      (sum, s) => sum + parseInt(s.total_peserta),
      0
    );
    const totalLulus = statsResult.overall.reduce(
      (sum, s) => sum + parseInt(s.total_lulus),
      0
    );
    const successRate =
      totalPeserta > 0 ? ((totalLulus / totalPeserta) * 100).toFixed(1) : 0;
    document.getElementById("successRate").textContent = successRate + "%";
  }
}

// Event Listeners
document.addEventListener("DOMContentLoaded", function () {
  // Load initial data
  loadAlumni();
  loadTestimonials();
  loadStatistics();
  loadSummary();

  // Filter listeners
  document
    .getElementById("programFilter")
    .addEventListener("change", function () {
      const program = this.value;
      const tahun = document.getElementById("tahunFilter").value;
      loadAlumni(program, tahun);
    });

  document
    .getElementById("tahunFilter")
    .addEventListener("change", function () {
      const tahun = this.value;
      const program = document.getElementById("programFilter").value;
      loadAlumni(program, tahun);
    });

  // Smooth scroll for navigation
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });
});
