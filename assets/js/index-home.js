!(function() {
    const canvas = $("#home-canvas").get();
    if (!canvas || !canvas.getContext) return;

    const ctx = canvas.getContext("2d");
    const hero = canvas.closest(".home");
    const reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const motionScale = reducedMotion ? 0.35 : 1;

    const WAVES = [
        { yRatio: 0.72, amp: 26, freq: 0.0042, speed: 0.016, phase: 0.0, stroke: "rgba(104, 102, 224, 0.34)", fill: "rgba(84, 82, 214, 0.06)" },
        { yRatio: 0.77, amp: 20, freq: 0.0058, speed: -0.012, phase: 1.8, stroke: "rgba(107, 164, 217, 0.28)", fill: "rgba(107, 164, 217, 0.045)" },
        { yRatio: 0.82, amp: 15, freq: 0.0074, speed: 0.021, phase: 3.4, stroke: "rgba(165, 166, 246, 0.22)", fill: "rgba(165, 166, 246, 0.03)" }
    ];

    let width = 0;
    let height = 0;
    let dpr = 1;
    let time = 0;
    let rafId = null;
    let lastTime = 0;
    let isVisible = true;
    let sparks = [];
    const pointer = { x: 0.5, y: 0.5, targetX: 0.5, targetY: 0.5, active: false };

    function createSparks() {
        const count = Math.min(28, Math.max(12, Math.floor(width / 52)));
        sparks = [];
        for (let i = 0; i < count; i++) {
            sparks.push({
                x: Math.random() * width,
                y: height * (0.35 + Math.random() * 0.65),
                vy: -(0.28 + Math.random() * 0.45),
                vx: (Math.random() - 0.5) * 0.16,
                size: 1.2 + Math.random() * 1.6,
                alpha: 0.25 + Math.random() * 0.45,
                phase: Math.random() * Math.PI * 2,
                color: i % 2 === 0 ? "165, 166, 246" : "107, 164, 217"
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

        createSparks();
    }

    function waveY(wave, x) {
        const pointerDist = pointer.active ? Math.abs(x / width - pointer.x) : 1;
        const boost = pointer.active ? Math.max(0, 1 - pointerDist * 3.2) * 14 : 0;
        const primary = Math.sin(x * wave.freq + time * wave.speed + wave.phase) * (wave.amp + boost);
        const harmonic = Math.cos(x * wave.freq * 1.75 - time * wave.speed * 0.8) * (wave.amp * 0.35);
        return height * wave.yRatio + primary + harmonic;
    }

    function drawFrame(dt) {
        ctx.clearRect(0, 0, width, height);
        const step = dt * motionScale;
        time += step;

        pointer.x += (pointer.targetX - pointer.x) * 0.08;
        pointer.y += (pointer.targetY - pointer.y) * 0.08;

        for (let w = 0; w < WAVES.length; w++) {
            const wave = WAVES[w];
            const stepX = width > 720 ? 14 : 10;

            ctx.beginPath();
            for (let x = 0; x <= width + stepX; x += stepX) {
                const y = waveY(wave, x);
                if (x === 0) ctx.moveTo(x, y);
                else ctx.lineTo(x, y);
            }

            ctx.strokeStyle = wave.stroke;
            ctx.lineWidth = 1.4;
            ctx.stroke();

            ctx.lineTo(width + stepX, height);
            ctx.lineTo(0, height);
            ctx.closePath();

            const grad = ctx.createLinearGradient(0, height * wave.yRatio - wave.amp, 0, height);
            grad.addColorStop(0, wave.fill);
            grad.addColorStop(1, "rgba(15, 17, 23, 0)");
            ctx.fillStyle = grad;
            ctx.fill();
        }

        for (let i = 0; i < sparks.length; i++) {
            const s = sparks[i];
            s.x += s.vx * step;
            s.y += s.vy * step;
            s.phase += 0.04 * step;

            if (s.y < height * 0.15) {
                s.y = height + 8;
                s.x = Math.random() * width;
            }
            if (s.x < -8) s.x = width + 8;
            else if (s.x > width + 8) s.x = -8;

            const fadeTop = Math.min(1, Math.max(0, (s.y - height * 0.15) / (height * 0.3)));
            const alpha = s.alpha * fadeTop * (0.65 + 0.35 * Math.sin(s.phase));

            ctx.beginPath();
            ctx.arc(s.x, s.y, s.size, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${s.color}, ${alpha.toFixed(3)})`;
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
            if (!rect.width || !rect.height) return;
            pointer.targetX = (e.clientX - rect.left) / rect.width;
            pointer.targetY = (e.clientY - rect.top) / rect.height;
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
    const about = document.querySelector(".about");
    if (!about) return;

    const features = about.querySelector(".box-features");
    const items = features ? Array.prototype.slice.call(features.querySelectorAll(".item")) : [];
    let activeIndex = 0;
    let cycleTimer = null;
    let inView = false;
    let isHovering = false;

    function setActive(index) {
        for (let i = 0; i < items.length; i++) {
            items[i].classList.toggle("is-active", i === index);
        }
        activeIndex = index;
    }

    function stopCycle() {
        if (cycleTimer !== null) {
            clearInterval(cycleTimer);
            cycleTimer = null;
        }
    }

    function startCycle() {
        if (!items.length || cycleTimer !== null || !inView || isHovering || document.hidden) return;
        setActive(activeIndex);
        cycleTimer = setInterval(function() {
            setActive((activeIndex + 1) % items.length);
        }, 3200);
    }

    if ("IntersectionObserver" in window) {
        about.classList.add("about--animate");

        const revealObserver = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting) {
                about.classList.add("is-visible");
                revealObserver.disconnect();
                setTimeout(function() {
                    about.classList.remove("about--animate", "is-visible");
                    startCycle();
                }, 850);
            }
        }, { threshold: 0.14 });

        revealObserver.observe(about);

        new IntersectionObserver(function(entries) {
            inView = entries[0].isIntersecting;
            if (inView && !about.classList.contains("about--animate")) startCycle();
            else if (!inView) stopCycle();
        }, { threshold: 0.08 }).observe(about);
    } else {
        inView = true;
        startCycle();
    }

    if (features) {
        features.addEventListener("mousemove", function(e) {
            const item = e.target.closest(".item");
            if (!item) return;
            const rect = item.getBoundingClientRect();
            item.style.setProperty("--mx", `${(e.clientX - rect.left).toFixed(1)}px`);
            item.style.setProperty("--my", `${(e.clientY - rect.top).toFixed(1)}px`);

            const idx = items.indexOf(item);
            if (idx !== -1 && idx !== activeIndex) {
                setActive(idx);
            }
        }, { passive: true });

        features.addEventListener("mouseenter", function() {
            isHovering = true;
            stopCycle();
        }, { passive: true });

        features.addEventListener("mouseleave", function() {
            isHovering = false;
            startCycle();
        }, { passive: true });
    }

    document.addEventListener("visibilitychange", function() {
        if (document.hidden) stopCycle();
        else startCycle();
    });
})();

!(function() {

    const NAME_COOKIE = 'user-cookie-status';
    const main = $('main');
    
    const style = $.parser(`
        <style>
            .divContainer {
                left: 0;
                bottom: 0;
                width: 100%;
                position: fixed;
                z-index: 500;
            }
            
            .divContent {
                max-width: 450px;
                margin: 15px;
                padding: 15px;
                border-radius: 8px;
                background: var(--white);
            }

            .button-cookie {
                padding: 8px;
                cursor: pointer;
                border-radius: 15px;
                transition: background var(--transition-one);
            }
            .buttons-cookie {
                display:flex;
                justify-content: flex-end;
            }
        </style>
    `).query('style');

    const modal = ModalCookie()

    if($.getCokies(NAME_COOKIE) != 'actived') {
        main
        .appendAfter(modal)
        .appendAfter(style)
    }


    function ModalCookie() {


        const buttonAccept = $.elem('button', {
            className: 'button-cookie',
            innerText: 'Aceptar todas las cookies',
        }).sty({
            color: 'var(--white)',
            background: 'var(--color-purple)',
        }).on('click', function() {
            $.cokie(NAME_COOKIE+'=actived')
            RemoveModal()
        })

        const buttonDeclined = $.elem('button', {
            className: 'button-cookie',
            innerText: 'Solo cookies necesarias',
        }).sty({
            marginLeft: '15px',
            background: 'var(--color-text-black)',
            color: 'var(--color-text-sure)'
        }).on('click', function() {
            $.cokie(NAME_COOKIE+'=not-actived')
            RemoveModal()
        })
        
        const TEXT_DESCRIPTION = 'Utilizamos cookies propias y de terceros para obtener datos estadísticos de la navegación de nuestros usuarios y mejorar nuestros servicios.';

        const link = $.elem('a', {
            href: '/terminos-y-condiciones#cookies',
            innerText: 'Leer más información'
        }).sty({
            marginLeft: '5px',
            color: 'var(--color-purple)'
        })

        const description = $.elem('p', {
            innerText: TEXT_DESCRIPTION,
            children: [
                link
            ]
        }).sty({
            color: 'var(--color-text-black)'
        });


        const div = (content = {}, children) => $.elem('div', {...content, children})

        const container = $.elem('div', {
            className: 'divContainer',
            children: [
                div({
                    className: 'divContent'
                }, [
                    div(void 0, [
                        description
                    ]).sty({ marginBottom: '15px' }),
                    div({
                        className: 'buttons-cookie'
                    },
                    [
                        buttonAccept,
                        buttonDeclined
                    ])
                ])
            ]
        })

        return container;
    }

    function RemoveModal() {
        $('body').removeChild(modal);
    }

})()

!(function() {

    const wrapper = $('#bnnrmove');
    const childs = document.querySelectorAll('.bnnr-item');
    const slideWidth = $(childs).get(0).clientWidth + 70;
    const totalSlides = childs.length;
    var currentIndex = 0;

    for (var i = 0; i < 7; i++) cloneNodes();

    function updateSlider() {
        wrapper.sty({
            transition: '50000ms',
            transform: `translate3d(${-currentIndex * slideWidth}px, 0 , 0)`
        })
    }

    function nextSlide() {
        currentIndex += 4;
        if (currentIndex >= $('.bnnr-item').getLength()) {
            currentIndex = 0;
            updateSlider();
        } else {
            updateSlider()
        }
    }

    function cloneNodes() {
        for(var i=0; i < totalSlides; i++) {
            var cloned = childs[i].cloneNode(true);
            cloned.classList.add('slide-clone')
            wrapper.child(cloned)
        }
    }   
    nextSlide()
    setInterval(nextSlide, 50000)
})()

!(function() {
    const $figures = $('.anim-figures')[0];

    const $anim = $.scronim;

    $anim.show($figures, {
        move: 50,
        origin: 'bottom',
        delay: [0.5, 0.8, 1.1, 1.4],
        ready: function() {
            var value = 0;
            const $elem = $(this).query('.one');
            
            if($elem.data('visible') === 'true') return;
            
            const $value = $elem.data('value').replace('%',''),
                $symbol = $elem.data('symbol');
            
            $elem.data('visible', 'true')

            var interval = setInterval(() => {
                value++;

                const setValue = $symbol === '%' 
                ? value+$symbol 
                : $symbol+value;

                $elem.text(setValue)
                
                if(value == $value) {
                    clearInterval(interval)
                }
            }, 10)
        }
    })
})();

//animation home

!(function() {

    const $anim = $.scronim;
    const $animReviews = $('#anim-reviews');

    $animReviews.sty({
        opacity: '0',
        transition: '0',
        transform: 'translate3d(0px, 100px, 0)'
    });

    setTimeout(()=> $animReviews.sty({opacity: 1, transition: '500ms', transform: 'translate3d(0,0,0)'}), 150)

    $anim.show('.anim-stars',{
        move: 15,
        origin: 'bottom',
        delay: 0.02,
        ready: function () {

            const $elem = $(this)
            
            $elem
            .query('.container-stars')
            .stySetProperty({
                '--width-container-stars': '0%'
            })

            const $totalStars = $elem
            .query('#total-stars')
            
            if($totalStars.data('visible') === 'true') return;

            const dataValue = Number($totalStars.data('value'));
            var value = dataValue / 10;
            var i = 0;
            console.log({dataValue, value})

            $totalStars.data('visible', 'true');

            var interval = setInterval(()=> {
                i++;
                if(value * i === dataValue) clearInterval(interval);
                $totalStars.text(`${value * i}/5`)
            }, 100)

            !(()=> {
                const $globalReviews = $('#global-reviews');
                const $data = $globalReviews.data();
                const dataValue = Number($data.value)
                const dataText = $data.text
                let i = 0;
                var interval = setInterval(() => {
                    i+=6177.25;
                    if(i === dataValue) clearInterval(interval);
                    let result = Math.floor(i);
                    result = result.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    $globalReviews.text(`${result} ${dataText}`)
                }, 10)
            })()

        }
    })

    $anim.show($('.porcentage-bar').childs(), {
        move: 15,
        origin: 'bottom',
        delay: [0.3,0.5,0.7,0.9,1.1],
        ready: function() {
            const $bar = $(this).query('.wrapper-bar-porcentage');
            const $porcentage = $(this).query('.porcentage');
            const value = Number($porcentage.data('value'));
            let i = 0;

            if($bar.data('visible') === 'true') return;

            $bar.data('visible', 'true')

            let interval = setInterval(()=> {
                i++;
                if(i === value) clearInterval(interval);
                $bar.stySetProperty({
                    '--width-bar': i+'%'
                })
                $porcentage.text(`${i}%`)
            }, 20)
        }
    }) 
})()