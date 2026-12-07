import { FaceDetector, FilesetResolver } from '@mediapipe/tasks-vision';

let visionPromise = null;
let videoDetectorPromise = null;
let imageDetectorPromise = null;

async function getVisionFileset() {
  if (!visionPromise) {
    visionPromise = FilesetResolver.forVisionTasks('/mediapipe/wasm');
  }
  return visionPromise;
}

export async function getVideoFaceDetector() {
  if (!videoDetectorPromise) {
    videoDetectorPromise = (async () => {
      const vision = await getVisionFileset();
      return FaceDetector.createFromOptions(vision, {
        baseOptions: {
          modelAssetPath: '/mediapipe/blaze_face_short_range.tflite',
        },
        runningMode: 'VIDEO',
        minDetectionConfidence: 0.55,
        minSuppressionThreshold: 0.3,
      });
    })().catch((err) => {
      videoDetectorPromise = null;
      throw err;
    });
  }
  return videoDetectorPromise;
}

export async function getImageFaceDetector() {
  if (!imageDetectorPromise) {
    imageDetectorPromise = (async () => {
      const vision = await getVisionFileset();
      return FaceDetector.createFromOptions(vision, {
        baseOptions: {
          modelAssetPath: '/mediapipe/blaze_face_short_range.tflite',
        },
        runningMode: 'IMAGE',
        minDetectionConfidence: 0.55,
        minSuppressionThreshold: 0.3,
      });
    })().catch((err) => {
      imageDetectorPromise = null;
      throw err;
    });
  }
  return imageDetectorPromise;
}

/**
 * Evaluate MediaPipe face detections to ensure a single, centered,
 * uncropped, front-facing full face is visible (forehead to chin).
 *
 * @param {Array} detections - MediaPipe FaceDetectorResult.detections
 * @param {number} imgWidth
 * @param {number} imgHeight
 * @returns {{ valid: boolean, status: string, message: string }}
 */
export function evaluateFaceDetection(detections, imgWidth, imgHeight) {
  if (!imgWidth || !imgHeight) {
    return {
      valid: false,
      status: 'error',
      message: 'Resolusi gambar kamera tidak valid.',
    };
  }

  if (!detections || detections.length === 0) {
    return {
      valid: false,
      status: 'no_face',
      message: 'Wajah tidak terdeteksi. Pastikan cahaya terang dan seluruh wajah berada di dalam bingkai oval.',
    };
  }

  if (detections.length > 1) {
    return {
      valid: false,
      status: 'multiple_faces',
      message: 'Terdeteksi lebih dari 1 wajah. Pastikan hanya wajah Anda sendiri di dalam bingkai.',
    };
  }

  const face = detections[0];
  const score = face.categories?.[0]?.score ?? 0;
  if (score < 0.6) {
    return {
      valid: false,
      status: 'unclear',
      message: 'Wajah kurang jelas atau terlalu gelap. Cari pencahayaan lebih terang dan lepas masker/kacamata hitam.',
    };
  }

  const box = face.boundingBox;
  if (!box) {
    return {
      valid: false,
      status: 'no_face',
      message: 'Area wajah tidak terbaca. Posisikan seluruh wajah di depan kamera.',
    };
  }

  const x1 = box.originX / imgWidth;
  const y1 = box.originY / imgHeight;
  const x2 = (box.originX + box.width) / imgWidth;
  const y2 = (box.originY + box.height) / imgHeight;
  const bw = box.width / imgWidth;
  const bh = box.height / imgHeight;

  // 1. Reject zoomed-in / cropped faces (forehead, chin, or sides cut off)
  if (bh > 0.70 || bw > 0.66 || y1 < 0.06 || y2 > 0.92 || x1 < 0.05 || x2 > 0.95) {
    return {
      valid: false,
      status: 'too_close',
      message: 'Wajah terlalu dekat atau terpotong! Mundurkan kamera agar seluruh wajah (dahi hingga dagu) tampak utuh.',
    };
  }

  // 2. Reject faces that are too far / small
  if (bh < 0.22 || bw < 0.16) {
    return {
      valid: false,
      status: 'too_far',
      message: 'Wajah terlalu jauh/kecil. Dekatkan kamera sedikit agar seluruh wajah tampak jelas di bingkai oval.',
    };
  }

  // 3. Reject off-center faces
  const cx = (x1 + x2) / 2;
  const cy = (y1 + y2) / 2;
  if (Math.abs(cx - 0.5) > 0.20 || Math.abs(cy - 0.48) > 0.22) {
    return {
      valid: false,
      status: 'off_center',
      message: 'Posisikan seluruh wajah tepat di tengah bingkai oval.',
    };
  }

  // 4. Validate facial keypoints (eyes, nose, mouth) to catch clipped/looking-down/sideways faces
  const kp = face.keypoints || [];
  if (kp.length >= 4) {
    const rightEye = kp[0];
    const leftEye = kp[1];
    const nose = kp[2];
    const mouth = kp[3];

    const essentialPoints = [rightEye, leftEye, nose, mouth];
    const anyPointClipped = essentialPoints.some(
      (p) => !p || p.x < 0.07 || p.x > 0.93 || p.y < 0.08 || p.y > 0.91
    );
    if (anyPointClipped) {
      return {
        valid: false,
        status: 'clipped',
        message: 'Bagian wajah terpotong! Pastikan mata, hidung, mulut, dahi, dan dagu tampak lengkap di dalam bingkai.',
      };
    }

    // Check head roll (tilted sideways)
    if (Math.abs(leftEye.y - rightEye.y) > 0.13 * bw) {
      return {
        valid: false,
        status: 'tilted',
        message: 'Tegakkan posisi kepala Anda lurus ke depan (jangan miring).',
      };
    }

    // Check yaw (face turned left/right)
    const eyeMinX = Math.min(rightEye.x, leftEye.x);
    const eyeMaxX = Math.max(rightEye.x, leftEye.x);
    if (nose.x < eyeMinX + 0.04 * bw || nose.x > eyeMaxX - 0.04 * bw) {
      return {
        valid: false,
        status: 'turned',
        message: 'Hadapkan wajah lurus ke depan kamera (jangan menoleh ke samping).',
      };
    }

    // Check pitch (looking down or up excessively)
    const eyeMidY = (rightEye.y + leftEye.y) / 2;
    if (nose.y <= eyeMidY || mouth.y <= nose.y) {
      return {
        valid: false,
        status: 'looking_away',
        message: 'Tatap lurus ke kamera, jangan menunduk atau mendongak.',
      };
    }
  }

  return {
    valid: true,
    status: 'ok',
    message: 'Wajah penuh terdeteksi dengan baik! Silakan ambil foto.',
  };
}

/**
 * Validate a static Image/Blob/File using MediaPipe Image FaceDetector.
 *
 * @param {File|Blob|string} source - File, Blob, or ObjectURL
 * @returns {Promise<{ valid: boolean, status: string, message: string }>}
 */
export async function validateStaticSelfieFile(source) {
  const objectUrl = typeof source === 'string' ? source : URL.createObjectURL(source);
  const shouldRevoke = typeof source !== 'string';

  try {
    const img = await new Promise((resolve, reject) => {
      const el = new Image();
      el.onload = () => resolve(el);
      el.onerror = () => reject(new Error('Gagal memuat gambar untuk verifikasi wajah.'));
      el.src = objectUrl;
    });

    const detector = await getImageFaceDetector();
    const result = detector.detect(img);
    return evaluateFaceDetection(
      result?.detections || [],
      img.naturalWidth || img.width,
      img.naturalHeight || img.height
    );
  } finally {
    if (shouldRevoke) {
      URL.revokeObjectURL(objectUrl);
    }
  }
}
