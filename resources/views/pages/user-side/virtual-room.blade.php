<x-app-layout>
    <div class="w-full pt-16 min-h-screen bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-4">
            <div class="max-w-8xl mx-auto border shadow-2xl py-8 px-8 rounded-xl  border-gray-300">
                <nav class="flex mb-4 text-sm px-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('dashboard.customer') }}"
                                class="inline-flex items-center text-green-600 hover:text-green-700 sm:text-xl font-medium">
                                Products
                            </a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M7.05 4.05a.75.75 0 011.06 0L13 8.94a.75.75 0 010 1.06l-4.89 4.89a.75.75 0 11-1.06-1.06L11.44 10 7.05 5.61a.75.75 0 010-1.06z" />
                                </svg>
                                <span class="ml-1 text-green-600 sm:text-xl font-medium">
                                    Virtual Room
                                </span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div class="flex flex-col lg:grid lg:grid-cols-4 gap-3 md:gap-6 rounded-md">
                    <div
                        class="border shadow-xl border-gray-400 lg:col-span-1 order-2 lg:order-1 glass-effect rounded-xl md:rounded-2xl p-3 md:p-6 max-h-96 lg:max-h-[800px] overflow-y-auto">
                        <h2 class="text-lg md:text-2xl font-bold text-green-700 mb-3 md:mb-6 flex items-center">
                            <svg class="w-5 h-5 md:w-6 md:h-6 mr-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                            <span class="hidden sm:inline">Wardrobe</span>
                            <span class="sm:hidden">Items</span>
                        </h2>
                        <div class="flex justify-center gap-1 md:gap-2 md:mb-6 border rounded-lg">
                            @if ($products->first() && strtolower($products->first()->clothing_part) === 'top')
                                <button
                                    class="category-tab px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-medium text-green-700"
                                    onclick="switchCategory('top')" id="tab-top">
                                    TOP
                                </button>
                            @elseif ($products->first() && strtolower($products->first()->clothing_part) === 'bottom')
                                <button
                                    class="category-tab px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-medium text-green-700"
                                    onclick="switchCategory('bottom')" id="tab-bottom">
                                    BOTTOM
                                </button>
                            @endif
                        </div>

                        <div id="category-top"
                            class="category-content block border-gray-300 mb-6 border shadow-md rounded-md">
                            <div class="grid grid-cols-2 lg:grid-cols-1 gap-2 px-3 pb-16 pt-10 md:gap-3">
                                @if ($products->first()->clothing_part === 'Top')
                                    @php $top = $products->first(); @endphp
                                    <div class="garment-item cursor-pointer"
                                        onclick="selectGarment('top', '{{ basename($top->images->first()->image_path ?? 'images/no-image.png') }}', '{{ $top->product_name }}')">
                                        <div
                                            class="relative w-full mt-10 h-48 md:h-56 bg-gradient-to-br from-blue-500 to-blue-700 rounded-lg mb-2 md:mb-3 flex items-center justify-center">
                                            @if ($top->images->first())
                                                <img src="{{ asset('storage/' . $top->images->first()->image_path) }}"
                                                    class="w-full h-full object-contain rounded-md"
                                                    alt="{{ $top->product_name }}">
                                            @else
                                                <img src="{{ asset('images/no-image.png') }}"
                                                    class="w-full h-full object-contain rounded-md" alt="No Image">
                                            @endif
                                            <p
                                                class="absolute bottom-0 left-0 right-0 text-center text-white text-lg font-semibold bg-black bg-opacity-50 p-2">
                                                {{ $top->product_name }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div id="category-bottom"
                            class="category-content hidden border-gray-300 mb-6 border shadow-md rounded-md">
                            <div class="grid grid-cols-2 lg:grid-cols-1 gap-2 px-3 pb-16 pt-10 md:gap-3">
                                @if ($products->first()->clothing_part === 'Bottom')
                                    @php $bottom = $products->first(); @endphp
                                    <div class="garment-item cursor-pointer"
                                        onclick="selectGarment('bottom', '{{ basename($bottom->images->first()->image_path ?? 'images/no-image.png') }}', '{{ $bottom->product_name }}')">
                                        <div
                                            class="relative w-full mt-10 h-48 md:h-56 bg-gradient-to-br from-green-500 to-green-700 rounded-lg mb-2 md:mb-3 flex items-center justify-center">
                                            @if ($bottom->images->first())
                                                <img src="{{ asset('storage/' . $bottom->images->first()->image_path) }}"
                                                    class="w-full h-full object-contain rounded-md"
                                                    alt="{{ $bottom->product_name }}">
                                            @else
                                                <img src="{{ asset('images/no-image.png') }}"
                                                    class="w-full h-full object-contain rounded-md" alt="No Image">
                                            @endif
                                            <p
                                                class="absolute bottom-0 left-0 right-0 text-center text-white text-lg font-semibold bg-black bg-opacity-50 p-2">
                                                {{ $bottom->product_name }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>


                        <div class="border-gray-300 border rounded-xl shadow-2xl p-4 md:p-6 space-y-6">
                            <div class="space-y-4 pt-2">
                                <h4 class="text-lg font-semibold text-gray-800 text-center">⚙️ Advanced
                                </h4>
                                <div class="flex justify-between gap-3">
                                    <button onclick="adjustFit('smaller')"
                                        class="flex-1 shadow-xl border border-gray-300  bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-green-700 py-2 px-3 rounded-lg text-xs md:text-sm transition-all duration-300">
                                        Size -
                                    </button>
                                    <button onclick="adjustFit('larger')"
                                        class="flex-1 shadow-xl border border-gray-300 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-green-700 py-2 px-3 rounded-lg text-xs md:text-sm transition-all duration-300">
                                        Size +
                                    </button>
                                </div>
                                <button onclick="clearGarments()"
                                    class="w-full border-gray-300 border shadow-xl bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-green-700 py-2 md:py-3 px-4 rounded-lg md:rounded-xl font-medium text-sm md:text-base transition-all duration-300 transform hover:scale-105">
                                    Clear
                                </button>
                            </div>
                        </div>
                    </div>
                    <div
                        class="lg:col-span-3 order-1 lg:order-2 glass-effect rounded-xl md:rounded-2xl p-3 md:p-6 border-t border-gray-400 border-b">
                        <div
                            class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-3 md:mb-6 gap-3 sm:gap-0">
                            <h2 class="text-lg md:text-2xl font-bold text-green-700 flex items-center">
                                <svg class="w-5 h-5 md:w-6 md:h-6 mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                    </path>
                                </svg>
                                Virtual Mirror
                            </h2>
                            <div
                                class="flex gap-2 md:gap-3 w-full sm:w-auto border border-gray-300 shadow-md rounded-lg">
                                <button id="startCamera" onclick="startCamera()"
                                    class=" flex-1 sm:flex-none bg-green-100 text-gray-700 px-3 md:px-6 py-2 rounded-lg md:rounded-xl font-medium text-xs md:text-sm transition-all duration-300 transform hover:scale-105">
                                    <svg class="w-4 h-4 md:w-5 md:h-5 inline mr-1 md:mr-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    Start Camera
                                </button>
                                <button id="stopCamera" onclick="stopCamera()"
                                    class="flex-1 sm:flex-none bg-green-100 text-gray-700 px-3 md:px-6 py-2 rounded-lg md:rounded-xl font-medium text-xs md:text-sm transition-all duration-300 transform hover:scale-105 hidden">
                                    <svg class="w-4 h-4 md:w-5 md:h-5 inline mr-1 md:mr-2" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z">
                                        </path>
                                    </svg>
                                    Stop Camera
                                </button>
                            </div>
                        </div>
                        <div class="mirror-container border border-gray-400 rounded-xl shadow-xl relative"
                            style="height: 480px;">
                            <video id="video" class="w-full h-full object-cover" autoplay muted
                                playsinline></video>
                            <canvas id="canvas"
                                class="absolute top-0 left-0 w-full h-full pointer-events-none"></canvas>
                            <div class="absolute top-2 md:top-4 left-2 md:left-4 space-y-1 md:space-y-2">
                                <div id="poseStatus"
                                    class="status-badge px-2 md:px-4 py-1 md:py-2 rounded-full text-green-700 text-xs md:text-sm font-medium">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                        Camera Off
                                    </div>
                                </div>
                                <div id="confidenceStatus"
                                    class="status-badge px-2 md:px-4 py-1 md:py-2 rounded-full text-green-700 text-xs md:text-sm font-medium hidden">
                                    <div class="flex items-center">
                                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                        Pose: 0%
                                    </div>
                                </div>
                            </div>
                            <div id="loadingOverlay"
                                class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
                                <div class="text-center">
                                    <div
                                        class="animate-spin rounded-full h-12 w-12 md:h-16 md:w-16 border-b-2 border-white mb-4">
                                    </div>
                                    <p class="text-white text-sm md:text-lg">Initializing AI Pose Detection...</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between gap-3">
                            <div class="mt-4">
                                <label for="verticalOffset" class="block text-sm font-medium text-gray-700">Vertical
                                    Adjust (Y-axis):</label>
                                <input type="range" id="verticalOffset" min="-100" max="100"
                                    step="1" value="0" class="w-full mt-1 accent-green-600">
                                <div class="text-sm text-gray-600 mt-1" id="verticalOffsetValue">0 px</div>
                            </div>
                            <div class="mt-4">
                                <label for="widthScale" class="block text-sm font-medium text-gray-700">👕 Width
                                    Scale:</label>
                                <input type="range" id="widthScale" min="0.5" max="2" step="0.05"
                                    value="1" class="w-full mt-1 accent-green-600">
                                <div class="text-sm text-gray-600 mt-1" id="widthScaleValue">100%</div>
                            </div>

                            <div class="mt-4">
                                <label for="heightScale" class="block text-sm font-medium text-gray-700">📏 Height
                                    Scale:</label>
                                <input type="range" id="heightScale" min="0.5" max="2" step="0.05"
                                    value="1" class="w-full mt-1 accent-green-600">
                                <div class="text-sm text-gray-600 mt-1" id="heightScaleValue">100%</div>
                            </div>

                        </div>
                        <div
                            class="mt-3 md:mt-6 flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3">
                            <div class="flex gap-2 md:gap-3 order-2 sm:order-1">
                                <button onclick="togglePoseSkeleton()"
                                    class="text-gray-700 border bg-green-100 border-gray-300 shadow-md px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300">
                                    Toggle Skeleton
                                </button>
                                <button onclick="toggleMirrorMode()"
                                    class="text-gray-700 border bg-green-100 border-gray-300 shadow-md px-4 py-2 rounded-lg text-sm font-medium transition-all duration-300">
                                    Mirror Mode
                                </button>
                            </div>
                            <div class="flex gap-3">
                                <button onclick="captureSnapshot()"
                                    class="text-gray-700 border bg-green-100 border-gray-300 shadow-md px-6 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                                    📸 Capture Image
                                </button>
                                <button onclick="shareOutfit()"
                                    class="text-gray-700 border bg-green-100 border-gray-300 shadow-md px-6 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105">
                                    📤 Share Look
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                let garmentImage = new Image();
                let video, canvas, ctx;
                let pose, camera;
                let isTracking = false;
                let currentGarments = {};
                let poseResults = null;
                let showSkeleton = false;
                let mirrorMode = false;

                // 👕 Each garment type keeps its own size/offset settings
                let garmentSettings = {
                    top: {
                        width: 1,
                        height: 1,
                        offset: 0
                    },
                    bottom: {
                        width: 1,
                        height: 1,
                        offset: 0
                    }
                };
                let activeCategory = 'top'; // default

                function loadGarmentImage(filename) {
                    const basePath = "{{ asset('storage/products') }}/";
                    garmentImage.src = basePath + filename;
                }

                function initializePose() {
                    pose = new Pose({
                        locateFile: (file) => {
                            return `https://cdn.jsdelivr.net/npm/@mediapipe/pose@0.5/${file}`;
                        }
                    });

                    pose.setOptions({
                        modelComplexity: 1,
                        smoothLandmarks: true,
                        enableSegmentation: false,
                        smoothSegmentation: true,
                        minDetectionConfidence: 0.5,
                        minTrackingConfidence: 0.5
                    });

                    pose.onResults(onPoseResults);
                }

                function onPoseResults(results) {
                    if (!ctx) return;
                    poseResults = results;
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    if (results.poseLandmarks) {
                        drawGarments(results.poseLandmarks);
                    }
                }

                function drawGarments(landmarks) {
                    Object.entries(currentGarments).forEach(([type, img]) => {
                        if (type === 'top') drawTop(landmarks, img);
                        if (type === 'bottom') drawBottom(landmarks, img);
                    });
                }

                function drawTop(landmarks, img) {
                    if (!img) return;

                    const leftShoulder = landmarks[11];
                    const rightShoulder = landmarks[12];
                    const leftHip = landmarks[23];
                    const rightHip = landmarks[24];
                    if (!leftShoulder || !rightShoulder || !leftHip || !rightHip) return;

                    const shoulderWidth = Math.abs(rightShoulder.x - leftShoulder.x) * canvas.width;
                    const torsoHeight = Math.abs(leftHip.y - leftShoulder.y) * canvas.height;
                    const centerX = (leftShoulder.x + rightShoulder.x) / 2 * canvas.width;
                    const centerY = (leftShoulder.y + leftHip.y) / 2 * canvas.height;

                    const settings = garmentSettings.top;
                    const topWidth = shoulderWidth * 2 * settings.width;
                    const topHeight = torsoHeight * 1.2 * settings.height;

                    ctx.drawImage(
                        img,
                        centerX - topWidth / 2,
                        centerY - topHeight / 2 + settings.offset,
                        topWidth,
                        topHeight
                    );
                }

                function drawBottom(landmarks, img) {
                    if (!img) return;

                    const leftHip = landmarks[23];
                    const rightHip = landmarks[24];
                    const leftKnee = landmarks[25];
                    const rightKnee = landmarks[26];
                    if (!leftHip || !rightHip || !leftKnee || !rightKnee) return;

                    const hipWidth = Math.abs(rightHip.x - leftHip.x) * canvas.width;
                    const legHeight = Math.abs(leftKnee.y - leftHip.y) * canvas.height;
                    const centerX = (leftHip.x + rightHip.x) / 2 * canvas.width;
                    const centerY = (leftHip.y + leftKnee.y) / 2 * canvas.height;

                    const settings = garmentSettings.bottom;
                    const bottomWidth = hipWidth * 2 * settings.width;
                    const bottomHeight = legHeight * 2 * settings.height;

                    ctx.drawImage(
                        img,
                        centerX - bottomWidth / 2,
                        centerY - bottomHeight / 2 + settings.offset,
                        bottomWidth,
                        bottomHeight
                    );
                }

                function selectGarment(type, garmentFile, displayName, el) {
                    let img = new Image();
                    img.src = "{{ asset('storage/products') }}/" + garmentFile;

                    img.onload = () => {
                        currentGarments[type] = img;
                        redrawCanvas();
                    };

                    document.querySelectorAll(`#category-${type} .garment-item`)
                        .forEach(item => item.classList.remove('garment-selected'));
                    if (el) el.classList.add('garment-selected');

                    activeCategory = type;
                    applySettingsToUI(type);
                }

                function applySettingsToUI(type) {
                    const s = garmentSettings[type];
                    document.getElementById('widthScale').value = s.width;
                    document.getElementById('heightScale').value = s.height;
                    document.getElementById('verticalOffset').value = s.offset;

                    document.getElementById('widthScaleValue').textContent = `${Math.round(s.width*100)}%`;
                    document.getElementById('heightScaleValue').textContent = `${Math.round(s.height*100)}%`;
                    document.getElementById('verticalOffsetValue').textContent = `${s.offset}px`;
                }

                function redrawCanvas(clearOnly = false) {
                    if (!ctx || !canvas) return;
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    if (poseResults && !clearOnly) {
                        drawGarments(poseResults.poseLandmarks);
                    }
                }

                function adjustFit(direction) {
                    const step = 0.1;
                    const s = garmentSettings[activeCategory];
                    const delta = direction === 'larger' ? step : -step;

                    s.width = Math.min(2, Math.max(0.5, +(s.width + delta).toFixed(2)));
                    s.height = Math.min(2, Math.max(0.5, +(s.height + delta).toFixed(2)));

                    applySettingsToUI(activeCategory);
                    redrawCanvas();
                }


                function clearGarments() {
                    delete currentGarments[activeCategory];
                    document.querySelectorAll(`#category-${activeCategory} .garment-item`)
                        .forEach(item => item.classList.remove('garment-selected'));
                    redrawCanvas(true);
                }


                document.addEventListener('DOMContentLoaded', () => {
                    canvas = document.getElementById('canvas');
                    ctx = canvas.getContext('2d');
                    video = document.getElementById('video');

                    // sliders now adjust only active category
                    document.getElementById('widthScale').addEventListener('input', function() {
                        garmentSettings[activeCategory].width = parseFloat(this.value);
                        document.getElementById('widthScaleValue').textContent =
                            `${Math.round(garmentSettings[activeCategory].width * 100)}%`;
                    });
                    document.getElementById('heightScale').addEventListener('input', function() {
                        garmentSettings[activeCategory].height = parseFloat(this.value);
                        document.getElementById('heightScaleValue').textContent =
                            `${Math.round(garmentSettings[activeCategory].height * 100)}%`;
                    });
                    document.getElementById('verticalOffset').addEventListener('input', function() {
                        garmentSettings[activeCategory].offset = parseInt(this.value);
                        document.getElementById('verticalOffsetValue').textContent =
                            `${garmentSettings[activeCategory].offset}px`;
                    });

                    resizeCanvas();
                    initializePose();
                });

                function togglePoseSkeleton() {
                    showSkeleton = !showSkeleton;
                }

                function toggleMirrorMode() {
                    mirrorMode = !mirrorMode;
                }

                function captureSnapshot() {
                    const snapshot = canvas.toDataURL("image/png");
                    const link = document.createElement("a");
                    link.href = snapshot;
                    link.download = "snapshot.png";
                    link.click();
                }

                function shareOutfit() {
                    const snapshot = canvas.toDataURL("image/png");
                    if (navigator.share) {
                        fetch(snapshot)
                            .then(res => res.blob())
                            .then(blob => {
                                const file = new File([blob], "outfit.png", {
                                    type: "image/png"
                                });
                                navigator.share({
                                    title: "My Outfit Look",
                                    files: [file]
                                });
                            });
                    } else {
                        alert("Sharing not supported on this browser.");
                    }
                }



                function resizeCanvas() {
                    const rect = canvas.getBoundingClientRect();
                    canvas.width = rect.width;
                    canvas.height = rect.height;
                }
                // 👕 Auto-select the product passed from backend
                @if ($products->first())
                    const autoProduct = @json($products->first());
                    selectGarment(
                        autoProduct.clothing_part.toLowerCase(),
                        "{{ basename($products->first()->images->first()->image_path ?? 'images/no-image.png') }}",
                        autoProduct.product_name
                    );
                    switchCategory(autoProduct.clothing_part.toLowerCase());
                @endif

                async function startCamera() {
                    try {
                        document.getElementById('loadingOverlay').classList.remove('hidden');
                        const stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                width: {
                                    ideal: 1280
                                },
                                height: {
                                    ideal: 720
                                },
                                facingMode: 'user'
                            }
                        });
                        video.srcObject = stream;
                        await video.play();
                        camera = new Camera(video, {
                            onFrame: async () => {
                                await pose.send({
                                    image: video
                                });
                            },
                            width: 1280,
                            height: 720
                        });
                        await camera.start();
                        document.getElementById('startCamera').classList.add('hidden');
                        document.getElementById('stopCamera').classList.remove('hidden');
                        document.getElementById('poseStatus').innerHTML = `
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-2 pulse-animation"></div>
                        Camera On
                    </div>
                `;
                        document.getElementById('loadingOverlay').classList.add('hidden');

                        isTracking = true;
                        resizeCanvas();
                    } catch (err) {
                        console.error('Error accessing camera:', err);
                        document.getElementById('poseStatus').innerHTML = `
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                        Camera access denied
                    </div>
                `;
                        document.getElementById('loadingOverlay').classList.add('hidden');
                    }
                }

                function stopCamera() {
                    if (camera) {
                        camera.stop();
                        camera = null;
                    }
                    if (video.srcObject) {
                        const tracks = video.srcObject.getTracks();
                        tracks.forEach(track => track.stop());
                        video.srcObject = null;
                    }
                    document.getElementById('startCamera').classList.remove('hidden');
                    document.getElementById('stopCamera').classList.add('hidden');
                    document.getElementById('poseStatus').innerHTML = `
                <div class="flex items-center">
                    <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                    Camera Off
                </div>
            `;
                    document.getElementById('confidenceStatus').classList.add('hidden');

                    isTracking = false;
                    if (ctx) {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                    }
                }

                function switchCategory(category) {
                    activeCategory = category;

                    // show selected category items
                    document.querySelectorAll('.category-content').forEach(el => el.classList.add('hidden'));
                    document.getElementById('category-' + category).classList.remove('hidden');

                    // tab styling
                    document.querySelectorAll('.category-tab').forEach(tab => tab.classList.remove('bg-green-200', 'font-bold'));
                    document.getElementById('tab-' + category).classList.add('bg-green-200', 'font-bold');

                    // load that category’s settings into sliders
                    document.getElementById('widthScale').value = garmentSettings[category].width;
                    document.getElementById('heightScale').value = garmentSettings[category].height;
                    document.getElementById('verticalOffset').value = garmentSettings[category].offset;

                    document.getElementById('widthScaleValue').textContent =
                        `${Math.round(garmentSettings[category].width * 100)}%`;
                    document.getElementById('heightScaleValue').textContent =
                        `${Math.round(garmentSettings[category].height * 100)}%`;
                    document.getElementById('verticalOffsetValue').textContent =
                        `${garmentSettings[category].offset}px`;
                }
            </script>

        </div>
    </div>

</x-app-layout>
