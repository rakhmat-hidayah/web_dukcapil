<template>
  <div class="space-y-2.5 select-none">
    <!-- Puzzle Canvas Box -->
    <div
      ref="canvasRef"
      class="relative w-full max-w-[320px] mx-auto aspect-[320/150] rounded-2xl overflow-hidden border border-zinc-700/80 bg-zinc-950 shadow-inner"
    >
      <img
        v-if="puzzle?.bgImage"
        :src="puzzle.bgImage"
        alt="Latar Verifikasi Puzzle"
        draggable="false"
        class="w-full h-full object-fill block pointer-events-none"
      />

      <!-- Movable Jigsaw Piece -->
      <img
        v-if="puzzle?.pieceImage"
        :src="puzzle.pieceImage"
        alt="Potongan Puzzle"
        draggable="false"
        class="absolute pointer-events-none drop-shadow-[0_2px_8px_rgba(0,0,0,0.85)]"
        :style="{
          top: `${(puzzle.y / puzzle.height) * 100}%`,
          left: `${(logicalX / puzzle.width) * 100}%`,
          width: `${(puzzle.pieceBoxSize / puzzle.width) * 100}%`,
          height: `${(puzzle.pieceBoxSize / puzzle.height) * 100}%`,
        }"
      />

      <!-- Refresh Button -->
      <button
        type="button"
        @click="$emit('refresh')"
        :disabled="loading"
        title="Muat Ulang Puzzle"
        class="absolute top-2 right-2 w-8 h-8 rounded-xl bg-zinc-950/75 hover:bg-zinc-900 text-white border border-white/15 backdrop-blur-sm flex items-center justify-center transition active:scale-95 cursor-pointer disabled:opacity-50"
      >
        <svg
          xmlns="http://www.w3.org/2000/svg"
          class="h-4 w-4"
          :class="{ 'animate-spin': loading }"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3 3 3" />
        </svg>
      </button>
    </div>

    <!-- Slider Track -->
    <div
      ref="trackRef"
      class="relative w-full max-w-[320px] mx-auto h-11 rounded-2xl bg-zinc-950/90 border border-zinc-700/80 overflow-hidden touch-none flex items-center justify-center shadow-inner"
      :class="{
        'border-blue-500/80': isDragging,
        'border-emerald-500/70': !isDragging && hasMoved,
        'border-rose-500/80': Boolean(error),
      }"
    >
      <!-- Progress Fill -->
      <div
        class="absolute inset-y-0 left-0 transition-colors pointer-events-none"
        :class="isDragging ? 'bg-blue-600/25' : (hasMoved ? 'bg-emerald-500/20' : 'bg-transparent')"
        :style="{ width: `${thumbLeft + thumbWidth / 2}px` }"
      ></div>

      <!-- Helper Label -->
      <span
        class="text-[11px] font-semibold tracking-wide pointer-events-none transition-opacity px-12 text-center truncate"
        :class="isDragging || hasMoved ? 'text-zinc-300' : 'text-zinc-400'"
      >
        {{ isDragging ? 'Lepaskan pada posisi yang tepat...' : (hasMoved ? 'Posisi puzzle siap diverifikasi ✓' : 'Geser ke kanan untuk melengkapi puzzle') }}
      </span>

      <!-- Draggable Thumb -->
      <div
        role="slider"
        tabindex="0"
        aria-label="Geser puzzle verifikasi keamanan"
        :aria-valuemin="0"
        :aria-valuemax="maxLogicalX"
        :aria-valuenow="logicalX"
        @pointerdown="onPointerDown"
        class="absolute top-1 bottom-1 w-11 rounded-xl flex items-center justify-center shadow-lg cursor-grab active:cursor-grabbing transition-colors touch-none"
        :class="isDragging
          ? 'bg-blue-600 text-white'
          : (hasMoved ? 'bg-emerald-600 text-white hover:bg-emerald-500' : 'bg-zinc-800 hover:bg-zinc-700 text-zinc-100 border border-zinc-600/80')"
        :style="{ left: `${thumbLeft + 4}px` }"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 9l-3 3 3 3m8-6l3 3-3 3" />
        </svg>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onBeforeUnmount } from 'vue';

const props = defineProps({
  puzzle: {
    type: Object,
    required: true,
  },
  loading: {
    type: Boolean,
    default: false,
  },
  error: {
    type: String,
    default: '',
  },
});

const emit = defineEmits(['update:modelValue', 'refresh']);

const canvasRef = ref(null);
const trackRef = ref(null);
const thumbWidth = 44; // w-11
const trackPadding = 8; // 4px left + 4px right

const isDragging = ref(false);
const hasMoved = ref(false);
const thumbLeft = ref(0);
const logicalX = ref(0);

let startClientX = 0;
let startThumbLeft = 0;
let dragStartTime = 0;
let trailPoints = [];

const maxLogicalX = computed(() => {
  const w = props.puzzle?.width || 320;
  const box = props.puzzle?.pieceBoxSize || 54;
  return Math.max(1, w - box);
});

const getMaxTrackPx = () => {
  const trackW = trackRef.value?.clientWidth || 320;
  return Math.max(1, trackW - thumbWidth - trackPadding);
};

const resetSlider = () => {
  isDragging.value = false;
  hasMoved.value = false;
  thumbLeft.value = 0;
  logicalX.value = 0;
  trailPoints = [];
  emit('update:modelValue', { x: null, duration: 0, trail: 0 });
};

watch(() => props.puzzle?.bgImage, () => {
  resetSlider();
});

const onPointerDown = (e) => {
  if (props.loading) return;
  e.preventDefault();
  isDragging.value = true;
  startClientX = e.clientX;
  startThumbLeft = thumbLeft.value;
  dragStartTime = performance.now();
  trailPoints = [{ x: thumbLeft.value, t: 0 }];

  window.addEventListener('pointermove', onPointerMove, { passive: false });
  window.addEventListener('pointerup', onPointerUp);
  window.addEventListener('pointercancel', onPointerUp);
};

const onPointerMove = (e) => {
  if (!isDragging.value) return;
  e.preventDefault();
  const maxPx = getMaxTrackPx();
  const delta = e.clientX - startClientX;
  const nextPx = Math.max(0, Math.min(maxPx, startThumbLeft + delta));
  thumbLeft.value = nextPx;
  logicalX.value = Math.round((nextPx / maxPx) * maxLogicalX.value);
  trailPoints.push({ x: Math.round(nextPx), t: Math.round(performance.now() - dragStartTime) });
};

const onPointerUp = () => {
  if (!isDragging.value) return;
  isDragging.value = false;
  window.removeEventListener('pointermove', onPointerMove);
  window.removeEventListener('pointerup', onPointerUp);
  window.removeEventListener('pointercancel', onPointerUp);

  const duration = Math.round(performance.now() - dragStartTime);
  if (logicalX.value > 0 && trailPoints.length >= 2) {
    hasMoved.value = true;
    emit('update:modelValue', {
      x: logicalX.value,
      duration,
      trail: trailPoints.length,
    });
  } else {
    resetSlider();
  }
};

onBeforeUnmount(() => {
  window.removeEventListener('pointermove', onPointerMove);
  window.removeEventListener('pointerup', onPointerUp);
  window.removeEventListener('pointercancel', onPointerUp);
});

defineExpose({ resetSlider });
</script>
