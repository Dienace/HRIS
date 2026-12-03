(function(window) {
    'use strict';

    const STORAGE_KEY = 'hris_presensi_static_v1';

    const MODE_META = {
        Masuk: {
            badgeClass: 'prs-badge-success',
            pillColor: '#176b36',
        },
        Lembur: {
            badgeClass: 'prs-badge-warning',
            pillColor: '#dba800',
        },
        Pulang: {
            badgeClass: 'prs-badge-danger',
            pillColor: '#9d2028',
        },
        'Pulang Lembur': {
            badgeClass: 'prs-badge-indigo',
            pillColor: '#3730a3',
        },
    };

    function createDefaultState() {
        return {
            activeQR: {
                token: 'TMI-QR-20261201-8841',
                type: 'Masuk',
                employeeNik: 'EMP-0001',
                employeeName: 'Budi Santoso',
                createdAt: '09:45 WIB',
                scanned: false,
            },
            attendanceLogs: [
                {
                    time: '01 Dec 2026, 07:54 WIB',
                    nik: 'EMP-0002',
                    name: 'Siti Aminah',
                    type: 'Masuk',
                    token: 'TMI-QR-20261201-4102',
                    status: 'Tercatat',
                },
                {
                    time: '01 Dec 2026, 07:58 WIB',
                    nik: 'EMP-0003',
                    name: 'Andi Pratama',
                    type: 'Masuk',
                    token: 'TMI-QR-20261201-4199',
                    status: 'Tercatat',
                },
            ],
            workerLogs: [
                {
                    time: '30 Nov 2026, 17:04 WIB',
                    type: 'Pulang',
                    location: 'Kantor Pusat - PT. Tanjung Mulia Informatika',
                    token: 'TMI-QR-20261130-9912',
                    status: 'Terverifikasi',
                },
                {
                    time: '30 Nov 2026, 07:55 WIB',
                    type: 'Masuk',
                    location: 'Kantor Pusat - PT. Tanjung Mulia Informatika',
                    token: 'TMI-QR-20261130-1044',
                    status: 'Terverifikasi',
                },
            ],
            workerMetrics: {
                status: 'Belum Absen',
                substatus: 'Silakan scan QR kantor',
                checkin: '-- : --',
                overtime: 'Tidak Ada',
                totalDays: 21,
            },
        };
    }

    function loadState() {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                return createDefaultState();
            }
            const parsed = JSON.parse(raw);
            const fallback = createDefaultState();
            return {
                activeQR: parsed.activeQR || fallback.activeQR,
                attendanceLogs: Array.isArray(parsed.attendanceLogs) ? parsed.attendanceLogs : fallback.attendanceLogs,
                workerLogs: Array.isArray(parsed.workerLogs) ? parsed.workerLogs : fallback.workerLogs,
                workerMetrics: parsed.workerMetrics || fallback.workerMetrics,
            };
        } catch (err) {
            return createDefaultState();
        }
    }

    function saveState(state) {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (err) {
            // Ignore storage quota / private mode errors
        }
    }

    function formatDateTimeNow() {
        const now = new Date();
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const pad = (n) => String(n).padStart(2, '0');
        const day = pad(now.getDate());
        const month = months[now.getMonth()];
        const year = now.getFullYear();
        const timeOnly = `${pad(now.getHours())}:${pad(now.getMinutes())} WIB`;
        return {
            dateStamp: `${year}${pad(now.getMonth() + 1)}${day}`,
            timeOnly,
            fullTime: `${day} ${month} ${year}, ${timeOnly}`,
            clockTime: `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())} WIB`,
        };
    }

    function startLiveClocks() {
        function update() {
            const { clockTime } = formatDateTimeNow();
            document.querySelectorAll('.live-clock').forEach((el) => {
                el.textContent = clockTime;
            });
        }
        update();
        return window.setInterval(update, 1000);
    }

    function showToast(message, type) {
        const toastType = type || 'success';
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'prs-toast-container';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `prs-toast is-${toastType}`;

        const icon = document.createElement('i');
        const iconClass = toastType === 'success'
            ? 'fa fa-check-circle text-success'
            : toastType === 'warning'
                ? 'fa fa-exclamation-circle text-warning'
                : 'fa fa-info-circle text-primary';
        icon.className = iconClass;
        icon.style.marginTop = '2px';
        icon.setAttribute('aria-hidden', 'true');

        const text = document.createElement('span');
        text.textContent = message;

        toast.appendChild(icon);
        toast.appendChild(text);
        container.appendChild(toast);

        window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(12px)';
            window.setTimeout(() => toast.remove(), 260);
        }, 3400);
    }

    function getModeMeta(mode) {
        return MODE_META[mode] || { badgeClass: 'prs-badge-info', pillColor: '#073780' };
    }

    function renderFallbackSvgQr(container, text) {
        const size = 21;
        const cell = 8;
        const svgSize = size * cell;
        let hash = 2166136261;
        for (let i = 0; i < text.length; i += 1) {
            hash ^= text.charCodeAt(i);
            hash = Math.imul(hash, 16777619);
        }

        function isFinder(r, c, sr, sc) {
            const dr = r - sr;
            const dc = c - sc;
            if (dr < 0 || dr > 6 || dc < 0 || dc > 6) {
                return false;
            }
            if (dr === 0 || dr === 6 || dc === 0 || dc === 6) {
                return true;
            }
            return dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4;
        }

        const rects = [];
        for (let r = 0; r < size; r += 1) {
            for (let c = 0; c < size; c += 1) {
                const inTopLeft = r < 8 && c < 8;
                const inTopRight = r < 8 && c >= size - 8;
                const inBottomLeft = r >= size - 8 && c < 8;

                let filled = false;
                if (inTopLeft) {
                    filled = isFinder(r, c, 0, 0);
                } else if (inTopRight) {
                    filled = isFinder(r, c, 0, size - 7);
                } else if (inBottomLeft) {
                    filled = isFinder(r, c, size - 7, 0);
                } else {
                    hash ^= (r * 31 + c * 17);
                    hash = Math.imul(hash, 16777619);
                    filled = ((hash >>> 0) % 2) === 0;
                }

                if (filled) {
                    rects.push(`<rect x="${c * cell}" y="${r * cell}" width="${cell}" height="${cell}" fill="#073780" />`);
                }
            }
        }

        container.innerHTML = `<svg viewBox="0 0 ${svgSize} ${svgSize}" width="184" height="184" role="img" aria-label="QR Code Presensi"><rect width="${svgSize}" height="${svgSize}" fill="#ffffff"/>${rects.join('')}</svg>`;
    }

    function renderQrCode(container, payloadText) {
        if (!container) {
            return;
        }
        container.innerHTML = '';

        if (typeof window.QRCode === 'function') {
            try {
                new window.QRCode(container, {
                    text: payloadText,
                    width: 184,
                    height: 184,
                    colorDark: '#073780',
                    colorLight: '#FFFFFF',
                    correctLevel: window.QRCode.CorrectLevel ? window.QRCode.CorrectLevel.M : undefined,
                });
                return;
            } catch (err) {
                // Fall back to local SVG QR generator
            }
        }

        renderFallbackSvgQr(container, payloadText);
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    window.HrisPresensi = {
        loadState,
        saveState,
        formatDateTimeNow,
        startLiveClocks,
        showToast,
        getModeMeta,
        renderQrCode,
        escapeHtml,
    };
})(window);
