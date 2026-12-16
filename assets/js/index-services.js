!(function() {
    const canvas = $("#services-particles").get();
    if (!canvas || !canvas.getContext) return;

    const ctx = canvas.getContext("2d");
    const hero = canvas.closest(".home");
    const reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const motionScale = reducedMotion ? 0.35 : 1;

    const COLORS = [
        "165, 166, 246", // --color-purple-light
        "107, 164, 217", // --color-accent
        "243, 244, 246"  // --color-text-sure
    ];
    const LINK_DISTANCE = 125;
    const POINTER_RADIUS = 155;

    let width = 0;
    let height = 0;
    let dpr = 1;
    let dots = [];
    let rafId = null;
    let lastTime = 0;
    let isVisible = true;
    const pointer = { x: 0, y: 0, active: false };

    function randomBetween(min, max) {
        return min + Math.random() * (max - min);
    }

    function createDots() {
        const count = Math.min(64, Math.max(26, Math.floor((width * height) / 11500)));
        dots = [];
        for (let i = 0; i < count; i++) {
            const colorIndex = i % 5 === 0 ? 2 : (i % 3 === 0 ? 1 : 0);
            const depth = randomBetween(0.55, 1.35);
            const angle = Math.random() * Math.PI * 2;
            const speed = randomBetween(0.32, 0.72) * depth;

            dots.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed,
                swayAmp: randomBetween(0.12, 0.32),
                swayFreq: randomBetween(0.015, 0.032),
                radius: randomBetween(1.3, 2.7) * (0.75 + depth * 0.25),
                baseAlpha: randomBetween(0.34, 0.78),
                phase: Math.random() * Math.PI * 2,
                pulseSpeed: randomBetween(0.025, 0.055),
                glow: i % 4 === 0,
                color: COLORS[colorIndex]
            });
        }
    }

    function resize() {
        const rect = canvas.getBoundingClientRect();
        if (!rect.width || !rect.height) return;

        const nextDpr = Math.min(window.devicePixelRatio || 1, 2);
        if (rect.width === width && rect.height === height && nextDpr === dpr) return;

        dpr = nextDpr;
        width = rect.width;
        height = rect.height;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        createDots();
    }

    function drawFrame(dt) {
        ctx.clearRect(0, 0, width, height);
        const step = dt * motionScale;

        for (let i = 0; i < dots.length; i++) {
            const dot = dots[i];

            dot.phase += dot.pulseSpeed * step;
            dot.x += (dot.vx + Math.sin(dot.phase * 0.7) * dot.swayAmp) * step;
            dot.y += (dot.vy + Math.cos(dot.phase * 0.6) * dot.swayAmp) * step;

            if (pointer.active) {
                const dx = dot.x - pointer.x;
                const dy = dot.y - pointer.y;
                const dist = Math.hypot(dx, dy);
                if (dist > 0 && dist < POINTER_RADIUS) {
                    const push = (1 - dist / POINTER_RADIUS) * 0.45 * step;
                    dot.x += (dx / dist) * push;
                    dot.y += (dy / dist) * push;

                    const linkAlpha = (1 - dist / POINTER_RADIUS) * 0.24;
                    ctx.beginPath();
                    ctx.moveTo(dot.x, dot.y);
                    ctx.lineTo(pointer.x, pointer.y);
                    ctx.strokeStyle = `rgba(165, 166, 246, ${linkAlpha.toFixed(3)})`;
                    ctx.lineWidth = 0.85;
                    ctx.stroke();
                }
            }

            if (dot.x < -14) dot.x = width + 14;
            else if (dot.x > width + 14) dot.x = -14;

            if (dot.y < -14) dot.y = height + 14;
            else if (dot.y > height + 14) dot.y = -14;

            for (let j = i + 1; j < dots.length; j++) {
                const other = dots[j];
                const dx = dot.x - other.x;
                const dy = dot.y - other.y;
                const distSq = dx * dx + dy * dy;
                if (distSq < LINK_DISTANCE * LINK_DISTANCE) {
                    const ratio = 1 - Math.sqrt(distSq) / LINK_DISTANCE;
                    ctx.beginPath();
                    ctx.moveTo(dot.x, dot.y);
                    ctx.lineTo(other.x, other.y);
                    ctx.strokeStyle = `rgba(165, 166, 246, ${(ratio * 0.22).toFixed(3)})`;
                    ctx.lineWidth = 0.8;
                    ctx.stroke();
                }
            }

            const pulse = 0.68 + 0.32 * Math.sin(dot.phase);
            let alpha = dot.baseAlpha * pulse;
            const radius = dot.radius * (0.88 + 0.18 * Math.sin(dot.phase));

            if (pointer.active) {
                const pDist = Math.hypot(dot.x - pointer.x, dot.y - pointer.y);
                if (pDist < POINTER_RADIUS) {
                    alpha = Math.min(0.95, alpha + (1 - pDist / POINTER_RADIUS) * 0.35);
                }
            }

            if (dot.glow) {
                ctx.beginPath();
                ctx.arc(dot.x, dot.y, radius * 2.8, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(${dot.color}, ${(alpha * 0.14).toFixed(3)})`;
                ctx.fill();
            }

            ctx.beginPath();
            ctx.arc(dot.x, dot.y, radius, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${dot.color}, ${alpha.toFixed(3)})`;
            ctx.fill();
        }
    }

    function loop(now) {
        if (!isVisible || document.hidden) {
            rafId = null;
            lastTime = 0;
            return;
        }
        const dt = lastTime ? Math.min((now - lastTime) / 16.667, 2.5) : 1;
        lastTime = now;
        drawFrame(dt);
        rafId = window.requestAnimationFrame(loop);
    }

    function start() {
        if (rafId !== null || !isVisible || document.hidden) return;
        lastTime = 0;
        rafId = window.requestAnimationFrame(loop);
    }

    function stop() {
        if (rafId !== null) {
            window.cancelAnimationFrame(rafId);
            rafId = null;
            lastTime = 0;
        }
    }

    if (hero) {
        hero.addEventListener("mousemove", function(e) {
            const rect = canvas.getBoundingClientRect();
            pointer.x = e.clientX - rect.left;
            pointer.y = e.clientY - rect.top;
            pointer.active = true;
        }, { passive: true });

        hero.addEventListener("mouseleave", function() {
            pointer.active = false;
        }, { passive: true });
    }

    if ("ResizeObserver" in window) {
        new ResizeObserver(resize).observe(canvas);
    } else {
        window.addEventListener("resize", resize);
    }

    if ("IntersectionObserver" in window && hero) {
        new IntersectionObserver(function(entries) {
            isVisible = entries[0].isIntersecting;
            if (isVisible) start();
            else stop();
        }, { threshold: 0.05 }).observe(hero);
    }

    document.addEventListener("visibilitychange", function() {
        if (document.hidden) stop();
        else start();
    });

    resize();
    start();
})();

!(function() {
    const activeLeft = "active-left";
    const activeRight = "active-right";

    $(".product-item-container").each(function() {
        const item = $(this),
        parent = item.osp(),
        itemPack = item.query(".product-item-pack"),
        sliderButtonLeft = parent.query(".btn-left"),
        sliderButtonRight = parent.query(".btn-right");

        const width = (itemPack.get().clientWidth + 30)

        this.scrollTo({
            behavior: "smooth"
        })

        $.scroll(item.get(), function() {
            const clientWidth = item.get().clientWidth,
            scrollWidth = item.get().scrollWidth;

            if(this.x > 0) {
                parent.add(activeLeft)
                changeVisibility(sliderButtonLeft, "high")
                if((clientWidth + 30 + this.x) >= scrollWidth) {
                    parent.remove(activeRight)
                    changeVisibility(sliderButtonRight, "medium")
                } else {
                    parent.add(activeRight)
                    changeVisibility(sliderButtonRight, "high")
                }
            } else {
                parent.remove(activeLeft)
                changeVisibility(sliderButtonLeft, "medium")
                changeVisibility(sliderButtonRight, "high")
            }
        })

        sliderButtonLeft.on("click", ()=> moveSlider(this, width, -1))
        sliderButtonRight.on("click", ()=> moveSlider(this, width, 1))
        
        function changeVisibility(elem, value) {
            elem.data("visibility", value)
        }
    
        function moveSlider(item, width, number) {
            item.scrollBy({
                left: width * number,
                behavior: "smooth"
            })
        }
    })

})()
  