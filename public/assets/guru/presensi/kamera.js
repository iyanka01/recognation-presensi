let faceStream      = null;
let faceDetectTimer = null;
let myDescriptor    = GURU_DESCRIPTOR ? new Float32Array(GURU_DESCRIPTOR) : null;
let modelsLoaded    = false;
let rejectCooldown  = 0;

// ===== MUAT MODEL AI =====
async function loadModels() {
    const steps = [
        { label: 'Memuat model deteksi wajah...', pct: 30, fn: () => faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL) },
        { label: 'Memuat model landmark...', pct: 60, fn: () => faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL) },
        { label: 'Memuat model pengenalan...', pct: 90, fn: () => faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL) },
    ];
    for (const s of steps) {
        document.getElementById('face-load-status').textContent = s.label;
        document.getElementById('face-load-bar').style.width = s.pct + '%';
        await s.fn();
    }
}

// ===== KAMERA =====
async function startFaceCamera() {
    const video  = document.getElementById('face-video');
    const canvas = document.getElementById('face-canvas');
    faceStream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
    });
    video.srcObject = faceStream;
    await new Promise(r => video.addEventListener('loadeddata', r, { once: true }));
    faceapi.matchDimensions(canvas, { width: video.videoWidth, height: video.videoHeight });
}

function showLoading(show) {
    document.getElementById('face-loading').classList.toggle('hidden', !show);
    document.getElementById('face-camera-section').classList.toggle('hidden', show);
}

// ===== LOOP DETEKSI & VERIFIKASI =====
async function startDetectLoop() {
    const video    = document.getElementById('face-video');
    const oval     = document.getElementById('face-oval');
    const statusEl = document.getElementById('face-cam-status');

    if (!faceStream || !video || video.paused || video.ended) return;

    try {
        const detections = await faceapi
            .detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.5 }))
            .withFaceLandmarks()
            .withFaceDescriptors();

        const now = Date.now();

        if (detections.length > 0) {
            oval.style.borderColor = 'rgba(250,204,21,0.8)';

            if (!isProcessing) {
                if (!myDescriptor) {
                    oval.style.borderColor = 'rgba(239,68,68,0.8)';
                    statusEl.innerHTML = '<span style="color:#fca5a5">❌ Wajah belum terdaftar di sistem</span>';
                } else {
                    const q    = detections[0].descriptor;
                    const dist = faceapi.euclideanDistance(q, myDescriptor);

                    if (dist < THRESHOLD) {
                        if (now - lastSuccessAt > 4000) {
                            lastSuccessAt = now;
                            oval.style.borderColor = 'rgba(34,197,94,0.95)';
                            statusEl.innerHTML = '<span style="color:#86efac">✓ Wajah cocok: ' + CURRENT_GURU + '</span>';
                            await doAbsen();
                        }
                    } else {
                        oval.style.borderColor = 'rgba(239,68,68,0.9)';
                        if (now - rejectCooldown > 1500) {
                            rejectCooldown = now;
                            statusEl.innerHTML = '<span style="color:#fca5a5">❌ Wajah tidak sesuai dengan akun Anda</span>';
                        }
                    }
                }
            }
        } else {
            oval.style.borderColor = 'rgba(255,255,255,0.4)';
            if (!isProcessing) {
                statusEl.textContent = 'Arahkan wajah Anda ke dalam oval';
            }
        }
    } catch (err) {
        console.warn('Detect error:', err);
    }

    if (faceStream) {
        faceDetectTimer = setTimeout(startDetectLoop, 350);
    }
}
