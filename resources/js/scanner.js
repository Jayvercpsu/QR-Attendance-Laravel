import { Html5Qrcode } from 'html5-qrcode';

const readerElement = document.getElementById('qr-reader');
const statusText = document.getElementById('scanner-status');
const resultCard = document.getElementById('scan-result');
const startCameraBtn = document.getElementById('start-camera-btn');
const cameraControls = document.getElementById('camera-controls');
const scannerWrap = document.getElementById('scanner-wrap');

let html5QrCode = null;
let processing = false;
let started = false;

function setStatus(message, type = 'idle') {
    if (!statusText) return;
    statusText.textContent = message;
    statusText.className =
        'inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold ' +
        (type === 'error'
            ? 'bg-rose-100 text-rose-700'
            : type === 'success'
              ? 'bg-emerald-100 text-emerald-700'
              : 'bg-slate-100 text-slate-600');
}

function showResult(data) {
    if (!resultCard) return;
    resultCard.classList.remove('hidden');
    const nameEl = document.getElementById('result-name');
    const metaEl = document.getElementById('result-meta');
    const statusEl = document.getElementById('result-status');

    const isSuccess = data.status === 'success';
    const isAlready = data.status === 'already';

    nameEl.textContent = data.person ? data.person.name : '';
    statusEl.className =
        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide ' +
        (isAlready ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');

    if (isAlready) {
        statusEl.textContent = 'Already Recorded';
        metaEl.innerHTML = `Already marked <span class="font-semibold">PRESENT</span> at ${data.person.scanned_at}.`;
        resultCard.querySelector('[data-result-icon]').innerHTML =
            '<svg class="w-10 h-10 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>';
    } else {
        statusEl.textContent = 'PRESENT';
        metaEl.innerHTML = `Marked <span class="font-semibold text-emerald-600">PRESENT</span> on ${data.person.date} at ${data.person.time}.`;
        resultCard.querySelector('[data-result-icon]').innerHTML =
            '<svg class="w-10 h-10 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>';
    }

    window.toast(data.message, isAlready ? 'warning' : 'success');
}

function showError(message) {
    if (!resultCard) return;
    resultCard.classList.remove('hidden');
    const nameEl = document.getElementById('result-name');
    const metaEl = document.getElementById('result-meta');
    const statusEl = document.getElementById('result-status');

    nameEl.textContent = 'Invalid QR Code';
    statusEl.className =
        'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide bg-rose-100 text-rose-700';
    statusEl.textContent = 'Scan Failed';
    metaEl.textContent = message;
    resultCard.querySelector('[data-result-icon]').innerHTML =
        '<svg class="w-10 h-10 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>';
    window.toast(message, 'error');
}

async function handleScan(qrCodeText) {
    if (processing) return;
    processing = true;

    try {
        await html5QrCode.pause(true);

        const response = await fetch('/qr-scanner/scan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ qr_code: qrCodeText }),
        });

        const data = await response.json();

        if (!response.ok) {
            showError(data.message || 'Unable to process this QR code.');
        } else {
            showResult(data);
        }
    } catch (err) {
        showError('Could not reach the server. Please try again.');
        console.error('Scan error:', err);
    } finally {
        setTimeout(async () => {
            processing = false;
            if (html5QrCode && html5QrCode.isScanning) {
                try {
                    await html5QrCode.resume();
                } catch (e) {
                    /* scanner may have been stopped */
                }
            }
        }, 2600);
    }
}

async function stopCamera() {
    if (html5QrCode && started) {
        started = false;
        try {
            await html5QrCode.stop();
        } catch (e) {
            /* already stopped */
        }
    }
    html5QrCode = null;
}

async function startCamera() {
    if (!readerElement || started || !startCameraBtn) return;

    if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
        setStatus('Camera is not supported by this browser or device.', 'error');
        window.toast('This browser or device does not support camera access.', 'error');
        return;
    }

    startCameraBtn.disabled = true;
    startCameraBtn.textContent = 'Starting camera...';
    setStatus('Requesting camera access...', 'idle');

    scannerWrap.classList.remove('hidden');
    cameraControls.classList.add('hidden');

    html5QrCode = new Html5Qrcode('qr-reader', { verbose: false });

    try {
        let cameraId = null;
        try {
            const cameras = await Html5Qrcode.getCameras();
            if (cameras && cameras.length > 0) {
                const back = cameras.find((c) => /back|rear|environment/i.test(c.label));
                cameraId = back ? back.id : cameras[0].id;
            }
        } catch (e) {
            /* camera enumeration may fail (e.g. iOS Safari) — fall back to facingMode */
        }

        const qrbox = () => {
            const width = Math.min(readerElement.clientWidth - 32, 300);
            return { width, height: width };
        };

        const cameraConfigs = [
            cameraId ? { deviceId: { exact: cameraId } } : null,
            { facingMode: 'environment' },
            {},
        ].filter(Boolean);

        let lastError = null;
        let startedOk = false;

        for (const config of cameraConfigs) {
            try {
                await html5QrCode.start(
                    config,
                    { fps: 10, qrbox, aspectRatio: 1 },
                    (decodedText) => {
                        handleScan(decodedText);
                    },
                    () => {}
                );
                startedOk = true;
                break;
            } catch (err) {
                lastError = err;
            }
        }

        if (!startedOk) {
            throw lastError || new Error('Unable to start any camera.');
        }

        started = true;
        html5QrCode.isScanning = true;
        setStatus('Scanning... Align a QR code inside the frame.', 'idle');
        verifyLiveFeed();
    } catch (err) {
        console.error('Camera error:', err);
        started = false;
        html5QrCode = null;
        scannerWrap.classList.add('hidden');
        cameraControls.classList.remove('hidden');
        startCameraBtn.disabled = false;
        startCameraBtn.textContent = 'Try Again';
        setStatus('Unable to access the camera. Check permission or use HTTPS / localhost.', 'error');
        window.toast('Camera access was denied or unavailable. Grant camera permission and try again.', 'error');
    }
}

function verifyLiveFeed() {
    const video = document.querySelector('#qr-reader video');
    if (!video) return;

    const isLive = () =>
        video.srcObject instanceof MediaStream && video.readyState >= 2;

    if (isLive()) {
        setStatus('Live feed active. Align a QR code inside the frame.', 'success');
        return;
    }

    let tries = 0;
    const interval = setInterval(() => {
        tries += 1;
        if (isLive()) {
            clearInterval(interval);
            setStatus('Live feed active. Align a QR code inside the frame.', 'success');
        } else if (tries > 30) {
            clearInterval(interval);
        }
    }, 250);
}

startCameraBtn?.addEventListener('click', startCamera);

const autoStart = () => {
    if (document.visibilityState === 'visible' && navigator.mediaDevices) {
        startCamera();
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', autoStart);
} else {
    autoStart();
}

window.addEventListener('pagehide', () => {
    stopCamera();
});

window.addEventListener('beforeunload', () => {
    stopCamera();
});
