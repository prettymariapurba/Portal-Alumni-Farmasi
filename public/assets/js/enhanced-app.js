// Portal Alumni Farmasi - Enhanced JavaScript

const API_BASE_URL = "/api";
let currentAlumniPage = 1;
let currentFilters = {
  program: "",
  tahun: "",
  kota: "",
  search: "",
};

// Utility: Fetch data from API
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

// Utility: Post data to API
async function postAPI(endpoint, data) {
  try {
    const response = await fetch(`${API_BASE_URL}/${endpoint}`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });
    return await response.json();
  } catch (error) {
    console.error("Error posting data:", error);
    return { success: false, message: "Network error" };
  }
}

// Load Alumni with filters and search
async function loadAlumni(reset = false) {
  if (reset) {
    currentAlumniPage = 1;
    document.getElementById("alumniList").innerHTML = "";
  }

  const alumniList = document.getElementById("alumniList");
  if (currentAlumniPage === 1) {
    alumniList.innerHTML = '<div class="loading">Memuat data alumni...</div>';
  }

  let url = `alumni?page=${currentAlumniPage}&limit=12`;
  if (currentFilters.program) url += `&program=${currentFilters.program}`;
  if (currentFilters.tahun) url += `&tahun=${currentFilters.tahun}`;
  if (currentFilters.kota) url += `&kota=${currentFilters.kota}`;
  if (currentFilters.search) url += `&search=${currentFilters.search}`;

  const result = await fetchAPI(url);

  if (!result || !result.success) {
    alumniList.innerHTML = '<div class="error">Gagal memuat data alumni</div>';
    return;
  }

  if (result.data.length === 0) {
    if (currentAlumniPage === 1) {
      alumniList.innerHTML =
        '<div class="error">Tidak ada data alumni yang sesuai filter</div>';
    }
    document.getElementById("loadMoreAlumni").style.display = "none";
    return;
  }

  if (currentAlumniPage === 1) {
    alumniList.innerHTML = "";
  }

  result.data.forEach((alumni) => {
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `
            <h3><i class="fas fa-user-graduate"></i> ${alumni.nama}</h3>
            <div style="margin-bottom: 1rem;">
                <span class="badge">${alumni.program}</span>
                <span class="badge">${alumni.tahun_lulus}</span>
            </div>
            <p class="info">
                <i class="fas fa-building"></i>
                ${alumni.tempat_kerja || "Belum bekerja"}
            </p>
            <p class="info">
                <i class="fas fa-map-marker-alt"></i>
                ${alumni.kota || "-"}
            </p>
            <p class="info">
                <i class="fas fa-chart-bar"></i>
                Nilai: <strong>${alumni.nilai_akhir || "-"}</strong>
            </p>
        `;
    alumniList.appendChild(card);
  });

  // Show/hide load more button
  const loadMoreBtn = document.getElementById("loadMoreAlumni");
  if (result.data.length >= 12) {
    loadMoreBtn.style.display = "block";
  } else {
    loadMoreBtn.style.display = "none";
  }
}

// Load Testimonials
let currentTestimonialFilter = "all";

async function loadTestimonials(program = "all") {
  const testimonialList = document.getElementById("testimonialList");
  testimonialList.innerHTML = '<div class="loading">Memuat testimoni...</div>';

  currentTestimonialFilter = program;

  let url = "testimonials?limit=20";
  if (program !== "all") {
    url += `&program=${program}`;
  }

  const result = await fetchAPI(url);

  if (!result || !result.success) {
    testimonialList.innerHTML =
      '<div class="error">Gagal memuat testimoni</div>';
    return;
  }

  if (result.data.length === 0) {
    testimonialList.innerHTML =
      '<div class="error">Belum ada testimoni untuk filter ini</div>';
    return;
  }

  testimonialList.innerHTML = "";
  result.data.forEach((testi) => {
    const card = document.createElement("div");
    card.className = "card";

    const stars = "★".repeat(testi.rating) + "☆".repeat(5 - testi.rating);

    card.innerHTML = `
            <div class="rating">${stars}</div>
            <p style="font-style: italic; margin: 1rem 0; line-height: 1.8;">
                "${testi.testimoni}"
            </p>
            <hr style="margin: 1rem 0; border: none; border-top: 1px solid #eee;">
            <h4><i class="fas fa-user"></i> ${testi.nama}</h4>
            <div style="margin-top: 0.5rem;">
                <span class="badge">${testi.program}</span>
            </div>
            ${
              testi.tempat_kerja
                ? `<p class="info"><i class="fas fa-building"></i> ${testi.tempat_kerja}</p>`
                : ""
            }
        `;
    testimonialList.appendChild(card);
  });

  // Update average rating
  if (result.average_rating) {
    document.getElementById("avgRating").textContent =
      parseFloat(result.average_rating).toFixed(1) + " ⭐";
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

      const successRate = parseFloat(stat.avg_persentase_lulus);
      const successColor =
        successRate >= 80
          ? "#28a745"
          : successRate >= 60
          ? "#ffc107"
          : "#dc3545";

      card.innerHTML = `
                <h3><i class="fas fa-graduation-cap"></i> ${stat.program}</h3>
                <div style="margin: 1.5rem 0;">
                    <div style="margin: 0.5rem 0;">
                        <i class="fas fa-users"></i> Total Peserta: 
                        <strong>${stat.total_peserta}</strong>
                    </div>
                    <div style="margin: 0.5rem 0;">
                        <i class="fas fa-check-circle"></i> Total Lulus: 
                        <strong>${stat.total_lulus}</strong>
                    </div>
                    <div style="margin: 1rem 0;">
                        <div style="background: #f0f0f0; border-radius: 10px; overflow: hidden;">
                            <div style="background: ${successColor}; padding: 0.5rem; width: ${successRate}%; text-align: center; color: white; font-weight: bold; min-width: 60px;">
                                ${stat.avg_persentase_lulus}%
                            </div>
                        </div>
                        <small style="color: ${successColor}; font-weight: bold;">
                            <i class="fas fa-trophy"></i> Success Rate
                        </small>
                    </div>
                    <div style="margin: 0.5rem 0;">
                        <i class="fas fa-star"></i> Rata-rata Nilai: 
                        <strong>${stat.avg_nilai}</strong>
                    </div>
                </div>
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
    document.getElementById("totalAlumni").textContent =
      alumniResult.total || 0;
  }

  // Success Rate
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

// Load Kota Filter Options
async function loadKotaOptions() {
  const result = await fetchAPI("alumni?limit=1000");
  if (result && result.success) {
    const cities = [...new Set(result.data.map((a) => a.kota).filter(Boolean))];
    const select = document.getElementById("kotaFilter");

    cities.sort().forEach((city) => {
      const option = document.createElement("option");
      option.value = city;
      option.textContent = city;
      select.appendChild(option);
    });
  }
}

// Submit Testimonial Form
async function submitTestimonial(event) {
  event.preventDefault();

  const submitBtn = event.target.querySelector('button[type="submit"]');
  const messageDiv = document.getElementById("submitMessage");

  // Disable button
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

  const formData = {
    nama: document.getElementById("nama").value,
    email: document.getElementById("email").value || null,
    program: document.getElementById("program").value,
    tempat_kerja: document.getElementById("tempat_kerja").value || null,
    rating: parseInt(document.getElementById("rating").value),
    testimoni: document.getElementById("testimoni").value,
  };

  const result = await postAPI("testimonials", formData);

  if (result.success) {
    messageDiv.className = "submit-message success";
    messageDiv.innerHTML = `
            <i class="fas fa-check-circle"></i> 
            Terima kasih! Testimoni Anda berhasil dikirim dan menunggu persetujuan admin.
        `;
    messageDiv.style.display = "block";

    // Reset form
    event.target.reset();
    document.getElementById("rating").value = "";
    document
      .querySelectorAll(".rating-input .star")
      .forEach((s) => s.classList.remove("active"));
    updateCharCount();

    // Scroll to message
    messageDiv.scrollIntoView({ behavior: "smooth", block: "center" });

    // Reload testimonials after 2 seconds
    setTimeout(() => {
      loadTestimonials(currentTestimonialFilter);
    }, 2000);
  } else {
    messageDiv.className = "submit-message error";
    messageDiv.innerHTML = `
            <i class="fas fa-exclamation-circle"></i> 
            ${result.message || "Gagal mengirim testimoni. Silakan coba lagi."}
        `;
    messageDiv.style.display = "block";
  }

  // Re-enable button
  submitBtn.disabled = false;
  submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Testimoni';
}

// Rating Input Handler
function setupRatingInput() {
  const stars = document.querySelectorAll(".rating-input .star");
  const ratingInput = document.getElementById("rating");

  stars.forEach((star) => {
    star.addEventListener("click", function () {
      const rating = this.dataset.rating;
      ratingInput.value = rating;

      stars.forEach((s, index) => {
        if (index < rating) {
          s.classList.add("active");
          s.textContent = "★";
        } else {
          s.classList.remove("active");
          s.textContent = "☆";
        }
      });
    });

    star.addEventListener("mouseenter", function () {
      const rating = this.dataset.rating;
      stars.forEach((s, index) => {
        if (index < rating) {
          s.textContent = "★";
        } else {
          s.textContent = "☆";
        }
      });
    });
  });

  document
    .querySelector(".rating-input")
    .addEventListener("mouseleave", function () {
      const currentRating = ratingInput.value;
      stars.forEach((s, index) => {
        if (index < currentRating) {
          s.textContent = "★";
        } else {
          s.textContent = "☆";
        }
      });
    });
}

// Character Counter
function updateCharCount() {
  const textarea = document.getElementById("testimoni");
  const charCount = document.querySelector(".char-count");
  if (textarea && charCount) {
    charCount.textContent = `${textarea.value.length}/500 karakter`;
  }
}

// Mobile Menu Toggle
function setupMobileMenu() {
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const nav = document.querySelector(".nav");

  if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener("click", function () {
      nav.classList.toggle("active");
    });
  }
}

// Initialize on DOM Ready
document.addEventListener("DOMContentLoaded", function () {
  // Load initial data
  loadAlumni(true);
  loadTestimonials();
  loadStatistics();
  loadSummary();
  loadKotaOptions();

  // Setup components
  setupRatingInput();
  setupMobileMenu();

  // Alumni Search
  const searchInput = document.getElementById("searchAlumni");
  if (searchInput) {
    let searchTimeout;
    searchInput.addEventListener("input", function () {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        currentFilters.search = this.value;
        loadAlumni(true);
      }, 500);
    });
  }

  // Alumni Filters
  document
    .getElementById("programFilter")
    .addEventListener("change", function () {
      currentFilters.program = this.value;
      loadAlumni(true);
    });

  document
    .getElementById("tahunFilter")
    .addEventListener("change", function () {
      currentFilters.tahun = this.value;
      loadAlumni(true);
    });

  document.getElementById("kotaFilter").addEventListener("change", function () {
    currentFilters.kota = this.value;
    loadAlumni(true);
  });

  // Load More Alumni
  document
    .getElementById("loadMoreAlumni")
    .addEventListener("click", function () {
      currentAlumniPage++;
      loadAlumni(false);
    });

  // Testimonial Filter Buttons
  document.querySelectorAll(".filter-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      document
        .querySelectorAll(".filter-btn")
        .forEach((b) => b.classList.remove("active"));
      this.classList.add("active");
      loadTestimonials(this.dataset.filter);
    });
  });

  // Testimonial Form
  const testimonialForm = document.getElementById("testimonialForm");
  if (testimonialForm) {
    testimonialForm.addEventListener("submit", submitTestimonial);
  }

  // Textarea Character Count
  const testimoniTextarea = document.getElementById("testimoni");
  if (testimoniTextarea) {
    testimoniTextarea.addEventListener("input", updateCharCount);
    testimoniTextarea.setAttribute("maxlength", "500");
  }

  // Smooth Scroll
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });

        // Close mobile menu if open
        document.querySelector(".nav").classList.remove("active");
      }
    });
  });
});

// Auto-refresh stats every 5 minutes
setInterval(() => {
  loadSummary();
}, 300000);
