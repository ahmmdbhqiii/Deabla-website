import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('deablaCoverflow', (slides) => ({
    slides,
    pos: 0,
    targetPos: 0,
    velocity: 0,
    currentIndex: 0,
    isDragging: false,
    didDrag: false,
    pointerId: null,
    startX: 0,
    startY: 0,
    startPos: 0,
    samples: [],
    dampingRatio: 1.0,
    response: 0.55,
    rafId: null,
    lastTime: 0,
    autoplayTimer: null,
    onResizeBound: null,

    init() {
        this.renderSlides();
        this.startAutoplay();
        this.onResizeBound = () => this.renderSlides();
        window.addEventListener('resize', this.onResizeBound, { passive: true });
    },

    destroy() {
        this.clearAutoplay();
        if (this.rafId !== null) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
        if (this.onResizeBound) {
            window.removeEventListener('resize', this.onResizeBound);
            this.onResizeBound = null;
        }
    },

    normalizeIndex(val) {
        const n = this.slides.length;
        return ((Math.round(val) % n) + n) % n;
    },

    cardStride() {
        return window.innerWidth >= 640 ? 235 : 145;
    },

    clearAutoplay() {
        if (this.autoplayTimer !== null) {
            clearInterval(this.autoplayTimer);
            this.autoplayTimer = null;
        }
    },

    startAutoplay() {
        this.clearAutoplay();
        this.autoplayTimer = setInterval(() => {
            if (!this.isDragging) {
                this.dampingRatio = 1.0;
                this.response = 0.55;
                this.targetPos = Math.round(this.targetPos) + 1;
                this.currentIndex = this.normalizeIndex(this.targetPos);
                this.ensureLoop();
            }
        }, 3600);
    },

    nextSlide() {
        this.dampingRatio = 1.0;
        this.response = 0.55;
        this.targetPos = Math.round(this.targetPos) + 1;
        this.currentIndex = this.normalizeIndex(this.targetPos);
        this.startAutoplay();
        this.ensureLoop();
    },

    prevSlide() {
        this.dampingRatio = 1.0;
        this.response = 0.55;
        this.targetPos = Math.round(this.targetPos) - 1;
        this.currentIndex = this.normalizeIndex(this.targetPos);
        this.startAutoplay();
        this.ensureLoop();
    },

    goToSlide(index) {
        const n = this.slides.length;
        const base = Math.round(this.targetPos);
        let d = (((index - base) % n) + n * 1.5) % n - n / 2;
        if (Math.abs(d) < 0.001) {
            this.startAutoplay();
            return;
        }
        this.dampingRatio = 1.0;
        this.response = 0.52;
        this.targetPos = base + Math.round(d);
        this.currentIndex = this.normalizeIndex(this.targetPos);
        this.startAutoplay();
        this.ensureLoop();
    },

    onCardClick(index) {
        if (this.didDrag) {
            return;
        }
        this.goToSlide(index);
    },

    onPointerDown(e) {
        if (e.pointerType === 'mouse' && e.button !== 0) {
            return;
        }
        if (e.target && e.target.closest && e.target.closest('[data-coverflow-nav]')) {
            return;
        }

        this.pointerId = e.pointerId;
        this.startX = e.clientX;
        this.startY = e.clientY;
        this.startPos = this.pos;
        this.didDrag = false;
        this.isDragging = true;
        this.velocity = 0;
        this.samples = [{ x: e.clientX, t: performance.now() }];
        this.clearAutoplay();

        if (this.rafId !== null) {
            cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }

        try {
            e.currentTarget.setPointerCapture(e.pointerId);
        } catch (_) {}
    },

    onPointerMove(e) {
        if (!this.isDragging || this.pointerId !== e.pointerId) {
            return;
        }

        const dx = e.clientX - this.startX;
        const dy = e.clientY - this.startY;
        const now = performance.now();

        if (!this.didDrag) {
            if (Math.abs(dx) <= 10 || Math.abs(dy) > Math.abs(dx) * 1.4) {
                return;
            }
            this.didDrag = true;
        }

        this.samples.push({ x: e.clientX, t: now });
        while (this.samples.length > 6 || (this.samples.length > 2 && now - this.samples[0].t > 110)) {
            this.samples.shift();
        }

        const stride = this.cardStride();
        this.pos = this.startPos - dx / stride;
        this.targetPos = this.pos;
        this.currentIndex = this.normalizeIndex(this.pos);
        this.renderSlides();
    },

    releasePointer(e, cancelled) {
        if (!this.isDragging || this.pointerId !== e.pointerId) {
            return;
        }

        try {
            e.currentTarget.releasePointerCapture(e.pointerId);
        } catch (_) {}

        const stride = this.cardStride();
        const anchor = Math.round(this.startPos);
        let vx = 0;

        if (!cancelled && this.didDrag && this.samples.length >= 2) {
            const first = this.samples[0];
            const last = this.samples[this.samples.length - 1];
            const dt = (last.t - first.t) / 1000;
            if (dt > 0.008) {
                vx = (last.x - first.x) / dt;
            }
        }

        if (this.didDrag) {
            const deceleration = 0.994;
            const projectedPx = ((vx / 1000) * deceleration) / (1 - deceleration);
            const projectedPos = this.pos - projectedPx / stride;
            const rawSlot = Math.round(projectedPos);
            const clampedSlot = Math.max(anchor - 1, Math.min(anchor + 1, rawSlot));

            this.targetPos = clampedSlot;
            this.velocity = Math.max(-6, Math.min(6, -vx / stride));
            this.dampingRatio = 0.85;
            this.response = 0.42;
            this.currentIndex = this.normalizeIndex(clampedSlot);
            this.ensureLoop();
        }

        this.isDragging = false;
        this.pointerId = null;
        this.samples = [];
        this.startAutoplay();

        if (this.didDrag) {
            setTimeout(() => {
                this.didDrag = false;
            }, 0);
        }
    },

    onPointerUp(e) {
        this.releasePointer(e, false);
    },

    onPointerCancel(e) {
        this.releasePointer(e, true);
    },

    ensureLoop() {
        if (this.rafId !== null) {
            return;
        }
        this.lastTime = performance.now();
        const step = (now) => {
            if (this.isDragging) {
                this.rafId = null;
                return;
            }

            const totalDt = Math.min((now - this.lastTime) / 1000, 0.05);
            this.lastTime = now;

            const omega = (2 * Math.PI) / this.response;
            const stiffness = omega * omega;
            const damping = 2 * this.dampingRatio * omega;
            const subSteps = totalDt > 0.016 ? Math.ceil(totalDt / 0.012) : 1;
            const dt = totalDt / subSteps;

            for (let s = 0; s < subSteps; s++) {
                const displacement = this.pos - this.targetPos;
                const acceleration = -stiffness * displacement - damping * this.velocity;
                this.velocity += acceleration * dt;
                this.pos += this.velocity * dt;
            }

            this.renderSlides();

            if (Math.abs(this.pos - this.targetPos) < 0.0008 && Math.abs(this.velocity) < 0.001) {
                this.pos = this.targetPos;
                this.velocity = 0;
                this.renderSlides();
                this.rafId = null;
                return;
            }

            this.rafId = requestAnimationFrame(step);
        };
        this.rafId = requestAnimationFrame(step);
    },

    renderSlides() {
        const n = this.slides.length;
        const spread = window.innerWidth >= 640 ? 70 : 58;
        const sin120 = 0.8660254;

        for (let i = 0; i < n; i++) {
            const el = this.$refs['slide_' + i];
            if (!el) continue;

            let d = (((i - this.pos) % n) + n * 1.5) % n - n / 2;
            const theta = d * ((2 * Math.PI) / n);
            const depth = (Math.cos(theta) + 1) / 2;
            const xPercent = (Math.sin(theta) / sin120) * spread;
            const scale = 0.66 + depth * 0.34;
            const opacity = depth < 0.06 ? 0 : Math.pow(depth, 0.55);
            const blur = (1 - depth) * 4.5;
            const grayscale = (1 - depth) * 30;
            const rotateY = -Math.sin(theta) * 9;

            el.style.transform = `translate3d(calc(-50% + ${xPercent.toFixed(2)}%), -50%, 0) scale(${scale.toFixed(4)}) rotateY(${rotateY.toFixed(2)}deg)`;
            el.style.opacity = opacity.toFixed(3);
            el.style.filter = `blur(${blur.toFixed(2)}px) grayscale(${grayscale.toFixed(1)}%)`;
            el.style.zIndex = String(Math.round(depth * 30));
        }
    },
}));

Alpine.start();
