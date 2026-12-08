import { FaceDetector, FaceLandmarker, FilesetResolver } from '@mediapipe/tasks-vision';

let visionPromise = null;
let videoDetectorPromise = null;
let imageDetectorPromise = null;
let videoLandmarkerPromise = null;
let imageLandmarkerPromise = null;

async function getVisionFileset() {
  if (!visionPromise) {
    visionPromise = FilesetResolver.forVisionTasks('/mediapipe/wasm');
  }
  return visionPromise;
}

export async function getVideoFaceLandmarker() {
  if (!videoLandmarkerPromise) {
    videoLandmarkerPromise = (async () => {
      const vision = await getVisionFileset();
      return FaceLandmarker.createFromOptions(vision, {
        baseOptions: {
          modelAssetPath: '/mediapipe/face_landmarker.task',
        },
        runningMode: 'VIDEO',
        numFaces: 2,
        minFaceDetectionConfidence: 0.55,
        minFacePresenceConfidence: 0.55,
        minTrackingConfidence: 0.55,
        outputFaceBlendshapes: true,
      });
    })().catch((err) => {
      videoLandmarkerPromise = null;
      throw err;
    });
  }
  return videoLandmarkerPromise;
}

export async function getImageFaceLandmarker() {
  if (!imageLandmarkerPromise) {
    imageLandmarkerPromise = (async () => {
      const vision = await getVisionFileset();
      return FaceLandmarker.createFromOptions(vision, {
        baseOptions: {
          modelAssetPath: '/mediapipe/face_landmarker.task',
        },
        runningMode: 'IMAGE',
        numFaces: 2,
        minFaceDetectionConfidence: 0.55,
        minFacePresenceConfidence: 0.55,
        outputFaceBlendshapes: true,
      });
    })().catch((err) => {
      imageLandmarkerPromise = null;
      throw err;
    });
  }
  return imageLandmarkerPromise;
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

function getBlendshapeScore(blendshapes, name) {
  const categories = blendshapes?.[0]?.categories;
  if (!Array.isArray(categories)) return null;
  const found = categories.find((c) => c.categoryName === name);
  return found ? found.score : null;
}

function computeEAR(pTop, pBottom, pOuter, pInner) {
  if (!pTop || !pBottom || !pOuter || !pInner) return null;
  const horiz = Math.hypot(pOuter.x - pInner.x, pOuter.y - pInner.y);
  if (horiz < 1e-6) return null;
  const vert = Math.hypot(pTop.x - pBottom.x, pTop.y - pBottom.y);
  return vert / horiz;
}

/**
 * Evaluate MediaPipe FaceLandmarker result to ensure:
 * - Single, centered, uncropped, front-facing full face (forehead to chin)
 * - Both eyes clearly open (not closed or blinking)
 *
 * @param {object} result - MediaPipe FaceLandmarkerResult
 * @returns {{ valid: boolean, status: string, message: string }}
 */
export function evaluateFaceLandmarks(result) {
  const faces = result?.faceLandmarks || [];

  if (faces.length === 0) {
    return {
      valid: false,
      status: 'no_face',
      message: 'Wajah tidak terdeteksi. Pastikan cahaya terang dan seluruh wajah berada di dalam bingkai oval.',
    };
  }

  if (faces.length > 1) {
    return {
      valid: false,
      status: 'multiple_faces',
      message: 'Terdeteksi lebih dari 1 wajah. Pastikan hanya wajah Anda sendiri di dalam bingkai.',
    };
  }

  const lm = faces[0];
  let minX = 1;
  let maxX = 0;
  let minY = 1;
  let maxY = 0;

  for (let i = 0; i < lm.length; i++) {
    const p = lm[i];
    if (p.x < minX) minX = p.x;
    if (p.x > maxX) maxX = p.x;
    if (p.y < minY) minY = p.y;
    if (p.y > maxY) maxY = p.y;
  }

  const bw = maxX - minX;
  const bh = maxY - minY;

  // 1. Reject zoomed-in / cropped faces (forehead, chin, or sides cut off)
  if (bh > 0.72 || bw > 0.68 || minY < 0.05 || maxY > 0.93 || minX < 0.05 || maxX > 0.95) {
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
  const cx = (minX + maxX) / 2;
  const cy = (minY + maxY) / 2;
  if (Math.abs(cx - 0.5) > 0.20 || Math.abs(cy - 0.48) > 0.22) {
    return {
      valid: false,
      status: 'off_center',
      message: 'Posisikan seluruh wajah tepat di tengah bingkai oval.',
    };
  }

  // 4. Essential landmarks clipped check (10=forehead, 152=chin, 1=nose, 13=mouth)
  const forehead = lm[10];
  const chin = lm[152];
  const nose = lm[1];
  const mouth = lm[13];
  const essential = [forehead, chin, nose, mouth];
  if (essential.some((p) => !p || p.x < 0.04 || p.x > 0.96 || p.y < 0.04 || p.y > 0.96)) {
    return {
      valid: false,
      status: 'clipped',
      message: 'Bagian wajah terpotong! Pastikan dahi, mata, hidung, mulut, dan dagu tampak lengkap di dalam bingkai.',
    };
  }

  // 5. Head pose checks (roll, yaw, pitch)
  const leftEyeMid = {
    x: (lm[33].x + lm[133].x) / 2,
    y: (lm[33].y + lm[133].y) / 2,
  };
  const rightEyeMid = {
    x: (lm[362].x + lm[263].x) / 2,
    y: (lm[362].y + lm[263].y) / 2,
  };

  if (Math.abs(leftEyeMid.y - rightEyeMid.y) > 0.13 * bw) {
    return {
      valid: false,
      status: 'tilted',
      message: 'Tegakkan posisi kepala Anda lurus ke depan (jangan miring).',
    };
  }

  const eyeMinX = Math.min(leftEyeMid.x, rightEyeMid.x);
  const eyeMaxX = Math.max(leftEyeMid.x, rightEyeMid.x);
  if (nose.x < eyeMinX + 0.04 * bw || nose.x > eyeMaxX - 0.04 * bw) {
    return {
      valid: false,
      status: 'turned',
      message: 'Hadapkan wajah lurus ke depan kamera (jangan menoleh ke samping).',
    };
  }

  const eyeMidY = (leftEyeMid.y + rightEyeMid.y) / 2;
  if (nose.y <= eyeMidY || mouth.y <= nose.y) {
    return {
      valid: false,
      status: 'looking_away',
      message: 'Tatap lurus ke kamera, jangan menunduk atau mendongak.',
    };
  }

  // 6. Eyes open check (blendshapes primary, Eye Aspect Ratio secondary fallback)
  const blinkLeft = getBlendshapeScore(result?.faceBlendshapes, 'eyeBlinkLeft');
  const blinkRight = getBlendshapeScore(result?.faceBlendshapes, 'eyeBlinkRight');

  if (blinkLeft !== null && blinkRight !== null) {
    if (blinkLeft > 0.55 || blinkRight > 0.55) {
      return {
        valid: false,
        status: 'eyes_closed',
        message: 'Mata harus terbuka! Jangan memejamkan mata atau berkedip saat foto selfie.',
      };
    }
  } else {
    const leftEAR = computeEAR(lm[159], lm[145], lm[33], lm[133]);
    const rightEAR = computeEAR(lm[386], lm[374], lm[362], lm[263]);
    if ((leftEAR !== null && leftEAR < 0.15) || (rightEAR !== null && rightEAR < 0.15)) {
      return {
        valid: false,
        status: 'eyes_closed',
        message: 'Mata harus terbuka! Jangan memejamkan mata atau berkedip saat foto selfie.',
      };
    }
  }

  return {
    valid: true,
    status: 'ok',
    message: 'Wajah penuh & mata terbuka terverifikasi! Silakan ambil foto.',
  };
}

/**
 * Evaluate MediaPipe face detections (legacy coarse FaceDetector fallback).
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

  if (bh > 0.70 || bw > 0.66 || y1 < 0.06 || y2 > 0.92 || x1 < 0.05 || x2 > 0.95) {
    return {
      valid: false,
      status: 'too_close',
      message: 'Wajah terlalu dekat atau terpotong! Mundurkan kamera agar seluruh wajah (dahi hingga dagu) tampak utuh.',
    };
  }

  if (bh < 0.22 || bw < 0.16) {
    return {
      valid: false,
      status: 'too_far',
      message: 'Wajah terlalu jauh/kecil. Dekatkan kamera sedikit agar seluruh wajah tampak jelas di bingkai oval.',
    };
  }

  const cx = (x1 + x2) / 2;
  const cy = (y1 + y2) / 2;
  if (Math.abs(cx - 0.5) > 0.20 || Math.abs(cy - 0.48) > 0.22) {
    return {
      valid: false,
      status: 'off_center',
      message: 'Posisikan seluruh wajah tepat di tengah bingkai oval.',
    };
  }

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

    if (Math.abs(leftEye.y - rightEye.y) > 0.13 * bw) {
      return {
        valid: false,
        status: 'tilted',
        message: 'Tegakkan posisi kepala Anda lurus ke depan (jangan miring).',
      };
    }

    const eyeMinX = Math.min(rightEye.x, leftEye.x);
    const eyeMaxX = Math.max(rightEye.x, leftEye.x);
    if (nose.x < eyeMinX + 0.04 * bw || nose.x > eyeMaxX - 0.04 * bw) {
      return {
        valid: false,
        status: 'turned',
        message: 'Hadapkan wajah lurus ke depan kamera (jangan menoleh ke samping).',
      };
    }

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
 * Validate a static Image/Blob/File using MediaPipe FaceLandmarker (with eye-open check).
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

    const landmarker = await getImageFaceLandmarker();
    const result = landmarker.detect(img);
    return evaluateFaceLandmarks(result);
  } finally {
    if (shouldRevoke) {
      URL.revokeObjectURL(objectUrl);
    }
  }
}
