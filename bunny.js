const FRAME_WIDTH  = 55;
const FRAME_HEIGHT = 74;
const COLUMNS      = 4;


const animations = {
    idle: [0, 1, 2, 3],
    eat:  [4, 5, 6, 7],
    run:  [8, 9, 10, 11,12,13],
    sleep: [14, 15,16],
};

let currentAnim = 'idle';
let frameIndex  = 0;
let isEating    = false;

const bunnyEl   = document.getElementById('bunny');
const feedBtn   = document.getElementById('feedBtn');
const feedMsg   = document.getElementById('feedMsg');
const hungerFill = document.getElementById('hungerFill');
const hungerVal  = document.getElementById('hungerVal');
const weightFill = document.getElementById('weightFill');
const weightVal  = document.getElementById('weightVal');
const ageFill    = document.getElementById('ageFill');
const ageVal     = document.getElementById('ageVal');
const petNameEl  = document.getElementById('petName');
const regDateEl  = document.getElementById('regDate');
const ageDayEl   = document.getElementById('ageDay');
const curWeightEl = document.getElementById('curWeight');
const footerClock = document.getElementById('footerClock');

// ---- Sprite animasyonu ----
function drawFrame(frame) {
    if (!bunnyEl) return;
    const col = frame % COLUMNS;
    const row = Math.floor(frame / COLUMNS);
    bunnyEl.style.backgroundPosition =
        `-${col * FRAME_WIDTH}px -${row * FRAME_HEIGHT}px`;
}

const animInterval = setInterval(() => {
    const frames = animations[currentAnim];
    drawFrame(frames[frameIndex]);
    frameIndex++;

    if (currentAnim === 'idle' || currentAnim === 'run') {
        frameIndex %= frames.length;
    }

    if ((currentAnim === 'eat' || currentAnim === 'jump') && frameIndex >= frames.length) {
        currentAnim = 'idle';
        frameIndex = 0;
        isEating = false;
        if (feedBtn) feedBtn.disabled = false;
    }
}, 150);

// ---- Chart.js ----
let growthChart = null;
const chartCanvas = document.getElementById('growthChart');

function initChart(labels, kiloData) {
    if (!chartCanvas) return;

    const ctx = chartCanvas.getContext('2d');

    if (growthChart) {
        growthChart.data.labels = labels;
        growthChart.data.datasets[0].data = kiloData;
        growthChart.update();
        return;
    }

    growthChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Kilo (kg)',
                data: kiloData,
                borderColor: '#ff6eb4',
                backgroundColor: 'rgba(255,110,180,0.12)',
                pointBackgroundColor: '#ff6eb4',
                pointBorderColor: '#ff6eb4',
                pointRadius: 4,
                pointHoverRadius: 6,
                borderWidth: 2,
                tension: 0.2,
                fill: true,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 1.8,
            animation: {
                duration: 400,
                easing: 'easeInOutQuart',
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#13131f',
                    borderColor: '#3a3a6a',
                    borderWidth: 1,
                    titleColor: '#c8c8e8',
                    bodyColor: '#ff6eb4',
                    titleFont: {
                        family: "'Press Start 2P'",
                        size: 7,
                    },
                    bodyFont: {
                        family: "'VT323'",
                        size: 18,
                    },
                    padding: 12,
                    callbacks: {
                        label: function(ctx) {
                            return ctx.parsed.y.toFixed(2) + ' kg';
                        }
                    }
                },
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(42,42,74,0.5)',
                        lineWidth: 1,
                    },
                    ticks: {
                        color: '#6868a8',
                        font: {
                            family: "'Press Start 2P'",
                            size: 6,
                        },
                        maxTicksLimit: 8,
                    },
                },
                y: {
                    grid: {
                        color: 'rgba(42,42,74,0.5)',
                        lineWidth: 1,
                    },
                    ticks: {
                        color: '#6868a8',
                        font: {
                            family: "'Press Start 2P'",
                            size: 6,
                        },
                        callback: function(val) {
                            return val.toFixed(1) + ' kg';
                        }
                    },
                    beginAtZero: false,
                },
            },
        },
    });
}

// ---- UI güncelleme ----
function updateUI(data) {
    if (!data.success) return;

    // Açlık
    const hunger = Math.max(0, Math.min(100, data.aclik));
    if (hungerFill) hungerFill.style.width = hunger + '%';
    if (hungerVal)  hungerVal.textContent  = hunger;

    // Kilo (0–10 kg aralığında bar)
    const kiloNum = parseFloat(data.kilo);
    const kiloBar = Math.min(100, (kiloNum / 10) * 100);
    if (weightFill) weightFill.style.width = kiloBar + '%';
    if (weightVal)  weightVal.textContent  = kiloNum.toFixed(2) + ' kg';

    // Yaş
    const yasGun = data.yas_gun || 0;
    const yasBar = Math.min(100, (yasGun / 365) * 100);
    if (ageFill) ageFill.style.width = yasBar + '%';
    if (ageVal)  ageVal.textContent  = yasGun + ' gün';

    // Info row
    if (ageDayEl)   ageDayEl.textContent   = yasGun + ' gün';
    if (curWeightEl) curWeightEl.textContent = kiloNum.toFixed(2) + ' kg';

    // Grafik
    if (data.chart_labels && data.chart_kilo) {
        initChart(data.chart_labels, data.chart_kilo);
    }

    // Kayıt tarihi
    if (data.olusturma_tar && regDateEl) {
        const d = new Date(data.olusturma_tar.replace(' ', 'T'));
        const day   = String(d.getDate()).padStart(2,'0');
        const month = String(d.getMonth()+1).padStart(2,'0');
        const year  = d.getFullYear();
        regDateEl.textContent = day + '/' + month + '/' + year;
    }
}

// ---- AJAX ----
function fetchStatus() {
    fetch('bunny.php?action=status')
        .then(r => r.json())
        .then(data => {
            updateUI(data);
        })
        .catch(err => console.error('Status hatası:', err));
}

// ---- AJAX: Besleme ----
function feedPet() {
    if (isEating) return;

    isEating = true;
    if (feedBtn) feedBtn.disabled = true;

    currentAnim = 'eat';
    frameIndex  = 0;

    fetch('bunny.php?action=feed')
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // UI güncelle
                updateUI(data);

                // Mesaj göster
                if (feedMsg) {
                    feedMsg.textContent = '+ BESLENME! +0.1 KG';
                    feedMsg.classList.remove('show');
                    void feedMsg.offsetWidth; // reflow
                    feedMsg.classList.add('show');
                    feedMsg.style.opacity = '1';
                    setTimeout(() => {
                        feedMsg.style.opacity = '0';
                    }, 1800);
                }
            } else {
                isEating = false;
                currentAnim = 'idle';
                frameIndex = 0;
                if (feedBtn) feedBtn.disabled = false;
                console.warn('Besleme hatası:', data.message);
            }
        })
        .catch(err => {
            console.error('Feed AJAX hatası:', err);
            isEating = false;
            currentAnim = 'idle';
            frameIndex = 0;
            if (feedBtn) feedBtn.disabled = false;
        });
}

// ---- Saat ----
function updateClock() {
    if (!footerClock) return;
    const now = new Date();
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    footerClock.textContent = h + ':' + m + ':' + s;
}

setInterval(updateClock, 1000);
updateClock();

// ---- Çıkış butonu ----
const logoutBtn = document.getElementById('logoutBtn');
if (logoutBtn) {
    logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (confirm('Çıkış yapmak istediğinize emin misiniz?')) {
            window.location.href = 'bunny.php?action=logout';
        }
    });
}

// ---- Event: Besleme ----
if (feedBtn) {
    feedBtn.addEventListener('click', feedPet);
}

// ---- İlk yüklenişte durum al ----
fetchStatus();

// Her 30 saniyede bir otomatik güncelle (açlık gerçek zamanlı azalsın)
setInterval(fetchStatus, 30000);
