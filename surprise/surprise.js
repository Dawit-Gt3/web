/* ==========================================================================
   ROMANTIC SURPRISE WEBSITE JAVASCRIPT LOGIC
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    // ----------------------------------------------------------------------
    // 1. DOM Elements & State
    // ----------------------------------------------------------------------
    const canvas = document.getElementById("effectsCanvas");
    const ctx = canvas.getContext("2d");

    // Flight Overlay Elements
    const flightOverlay = document.getElementById("flightOverlay");
    const travelStatusMsg = document.getElementById("travelStatusMsg");
    const leavingPlanet = document.getElementById("leavingPlanet");
    const approachingPlanet = document.getElementById("approachingPlanet");

    // Audio & Vinyl Elements
    const audioPlayer = document.getElementById("audioPlayer");
    const playPauseBtn = document.getElementById("playPauseBtn");
    const playIcon = document.getElementById("playIcon");
    const prevTrackBtn = document.getElementById("prevTrackBtn");
    const nextTrackBtn = document.getElementById("nextTrackBtn");
    const shelfToggleBtn = document.getElementById("shelfToggleBtn");
    const vinylShelf = document.getElementById("vinylShelf");
    const closeShelfBtn = document.getElementById("closeShelfBtn");
    const shelfGrid = document.getElementById("shelfGrid");
    const vinylRecord = document.getElementById("vinylRecord");
    const toneArm = document.getElementById("toneArm");
    const trackTitle = document.getElementById("trackTitle");
    const trackArtist = document.getElementById("trackArtist");
    const recordLabel = document.getElementById("recordLabel");

    // Lock & Earth Scene Elements
    const pandaBoxGroup = document.getElementById("pandaBoxGroup");
    const nameInput = document.getElementById("nameInput");
    const comboLock = document.getElementById("comboLock");
    const dialDigits = comboLock.querySelectorAll(".dial-digit");
    const unlockBtn = document.getElementById("unlockBtn");
    const lockErrorMsg = document.getElementById("lockErrorMsg");
    const lockIcon = document.getElementById("lockIcon");
    const stageLetter1 = document.getElementById("stageLetter1");
    const carousel3d = document.getElementById("carousel3d");

    // Letters & Content
    const letter1Title = document.getElementById("letter1Title");
    const letter1Subtitle = document.getElementById("letter1Subtitle");
    const letter1Body = document.getElementById("letter1Body");
    const letter1Signature = document.getElementById("letter1Signature");

    const letter2Title = document.getElementById("letter2Title");
    const letter2Subtitle = document.getElementById("letter2Subtitle");
    const letter2Body = document.getElementById("letter2Body");
    const letter2Signature = document.getElementById("letter2Signature");

    const universeTitle = document.getElementById("universeTitle");
    const universeSubtitle = document.getElementById("universeSubtitle");
    const universeText = document.getElementById("universeText");

    // Transition Elements
    const btnToMoon = document.getElementById("btnToMoon");
    const sceneEarth = document.getElementById("sceneEarth");
    const sceneMoon = document.getElementById("sceneMoon");
    const sceneUniverse = document.getElementById("sceneUniverse");

    const moonBoxCard = document.getElementById("moonBoxCard");
    const openLunarBtn = document.getElementById("openLunarBtn");
    const stageLetter2 = document.getElementById("stageLetter2");
    const btnToUniverse = document.getElementById("btnToUniverse");
    const replayBtn = document.getElementById("replayBtn");

    let currentTrackIndex = 0;
    let isPlaying = false;
    let particles = [];
    let animFrameId = null;
    let carouselAngle = 0;
    let carouselInterval = null;

    // Canvas Resize Setup
    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();


    // ----------------------------------------------------------------------
    // 2. Initialize Data from CONFIG
    // ----------------------------------------------------------------------
    function initFromConfig() {
        // Populate Playlist Shelf
        shelfGrid.innerHTML = "";
        if (CONFIG.playlist && CONFIG.playlist.length > 0) {
            CONFIG.playlist.forEach((song, index) => {
                const item = document.createElement("div");
                item.className = `shelf-item ${index === 0 ? "active" : ""}`;
                item.innerHTML = `
                    <img src="${song.cover}" alt="${song.title}" class="shelf-album-cover">
                    <div class="shelf-item-info">
                        <span class="shelf-item-title">${song.title}</span>
                        <span class="shelf-item-artist">${song.artist}</span>
                    </div>
                `;
                item.addEventListener("click", () => loadAndPlayTrack(index));
                shelfGrid.appendChild(item);
            });
            loadTrack(0);
        }

        // Populate Borderless 3D Circular Revolving Carousel
        carousel3d.innerHTML = "";
        if (CONFIG.photos && CONFIG.photos.length > 0) {
            CONFIG.photos.forEach((photo, idx) => {
                const card = document.createElement("div");
                card.className = "revolving-photo-card";
                card.innerHTML = `
                    <img src="${photo.url}" alt="Memory">
                    <div class="photo-caption">${photo.caption}</div>
                `;
                carousel3d.appendChild(card);
            });
            start3DCarouselRotation();
        }

        // Populate Letter 1
        if (CONFIG.letter1) {
            letter1Title.textContent = CONFIG.letter1.title;
            letter1Subtitle.textContent = CONFIG.letter1.subtitle;
            letter1Signature.textContent = CONFIG.letter1.signature;
            letter1Body.innerHTML = CONFIG.letter1.paragraphs
                .map(p => `<p>${p}</p>`)
                .join("");
        }

        // Populate Letter 2
        if (CONFIG.letter2) {
            letter2Title.textContent = CONFIG.letter2.title;
            letter2Subtitle.textContent = CONFIG.letter2.subtitle;
            letter2Signature.textContent = CONFIG.letter2.signature;
            letter2Body.innerHTML = CONFIG.letter2.paragraphs
                .map(p => `<p>${p}</p>`)
                .join("");
        }

        // Populate Universe Message
        if (CONFIG.universeMessage) {
            universeTitle.textContent = CONFIG.universeMessage.title;
            universeSubtitle.textContent = CONFIG.universeMessage.subtitle;
            universeText.textContent = CONFIG.universeMessage.text;
        }
    }


    // ----------------------------------------------------------------------
    // 3. Smooth Circular Revolving Photo Carousel
    // ----------------------------------------------------------------------
    function start3DCarouselRotation() {
        const cards = carousel3d.querySelectorAll(".revolving-photo-card");
        const count = cards.length;
        if (count === 0) return;

        const radius = 180; // Circular orbital radius

        function updatePositions() {
            carouselAngle += 0.008; // Continuous smooth rotation
            cards.forEach((card, i) => {
                const angle = carouselAngle + (i * (2 * Math.PI / count));
                const x = Math.sin(angle) * radius;
                const z = Math.cos(angle) * radius;
                const scale = (z + radius) / (2 * radius) * 0.4 + 0.7; // Depth scaling
                const opacity = (z + radius) / (2 * radius) * 0.5 + 0.5;

                card.style.transform = `translateX(${x}px) translateZ(${z}px) scale(${scale})`;
                card.style.zIndex = Math.round(z + radius);
                card.style.opacity = opacity;
            });
            requestAnimationFrame(updatePositions);
        }

        updatePositions();
    }


    // ----------------------------------------------------------------------
    // 4. Audio & Vinyl Player Controls
    // ----------------------------------------------------------------------
    function loadTrack(index) {
        if (!CONFIG.playlist || CONFIG.playlist.length === 0) return;
        currentTrackIndex = index;
        const track = CONFIG.playlist[currentTrackIndex];

        trackTitle.textContent = track.title;
        trackArtist.textContent = track.artist;
        audioPlayer.src = track.audio;
        if (track.cover) {
            recordLabel.style.backgroundImage = `url('${track.cover}')`;
            recordLabel.innerHTML = "";
        }

        // Update active shelf item
        const items = shelfGrid.querySelectorAll(".shelf-item");
        items.forEach((item, i) => {
            if (i === currentTrackIndex) item.classList.add("active");
            else item.classList.remove("active");
        });
    }

    function playTrack() {
        audioPlayer.play().then(() => {
            isPlaying = true;
            playIcon.className = "fa-solid fa-pause";
            vinylRecord.classList.add("spinning");
            toneArm.classList.add("playing");
        }).catch(e => {
            console.log("Autoplay blocked or audio missing:", e);
        });
    }

    function pauseTrack() {
        audioPlayer.pause();
        isPlaying = false;
        playIcon.className = "fa-solid fa-play";
        vinylRecord.classList.remove("spinning");
        toneArm.classList.remove("playing");
    }

    function loadAndPlayTrack(index) {
        loadTrack(index);
        playTrack();
    }

    playPauseBtn.addEventListener("click", () => {
        if (isPlaying) pauseTrack();
        else playTrack();
    });

    prevTrackBtn.addEventListener("click", () => {
        let prev = currentTrackIndex - 1;
        if (prev < 0) prev = CONFIG.playlist.length - 1;
        loadAndPlayTrack(prev);
    });

    nextTrackBtn.addEventListener("click", () => {
        let next = (currentTrackIndex + 1) % CONFIG.playlist.length;
        loadAndPlayTrack(next);
    });

    shelfToggleBtn.addEventListener("click", () => {
        vinylShelf.classList.toggle("hidden");
    });

    closeShelfBtn.addEventListener("click", () => {
        vinylShelf.classList.add("hidden");
    });

    audioPlayer.addEventListener("ended", () => {
        let next = (currentTrackIndex + 1) % CONFIG.playlist.length;
        loadAndPlayTrack(next);
    });


    // ----------------------------------------------------------------------
    // 5. Heart Combination Lock Logic
    // ----------------------------------------------------------------------
    dialDigits.forEach(digit => {
        const upBtn = digit.querySelector(".dial-up");
        const downBtn = digit.querySelector(".dial-down");
        const display = digit.querySelector(".digit-display");

        upBtn.addEventListener("click", () => {
            let val = parseInt(digit.getAttribute("data-val")) || 0;
            val = (val + 1) % 10;
            digit.setAttribute("data-val", val);
            display.textContent = val;
        });

        downBtn.addEventListener("click", () => {
            let val = parseInt(digit.getAttribute("data-val")) || 0;
            val = (val - 1 + 10) % 10;
            digit.setAttribute("data-val", val);
            display.textContent = val;
        });
    });

    unlockBtn.addEventListener("click", () => {
        const enteredName = nameInput.value.trim();
        let enteredCode = "";
        dialDigits.forEach(d => {
            enteredCode += d.getAttribute("data-val");
        });

        const targetName = CONFIG.targetName || "";
        const expectedCode = CONFIG.passcode || "1234";

        const nameMatch = enteredName.length > 0 &&
            (targetName === "" || targetName.toLowerCase() === "my love" || enteredName.toLowerCase().includes(targetName.toLowerCase()));

        if (enteredCode === expectedCode || nameMatch) {
            // Success!
            lockErrorMsg.classList.add("hidden");
            lockIcon.className = "fa-solid fa-lock-open";
            lockIcon.style.color = "#2ecc71";

            if (!isPlaying) {
                playTrack();
            }

            // Trigger Massive Non-Laggy Flower Explosion!
            triggerFlowerBlast();

            // Transition from Box -> Letter 1
            setTimeout(() => {
                pandaBoxGroup.classList.add("fade-out");
                setTimeout(() => {
                    pandaBoxGroup.style.display = "none";
                    stageLetter1.classList.remove("hidden");
                }, 500);
            }, 800);
        } else {
            lockErrorMsg.classList.remove("hidden");
            const boxCard = document.getElementById("treasureBoxCard");
            boxCard.style.animation = "shake 0.4s ease";
            setTimeout(() => { boxCard.style.animation = ""; }, 400);
        }
    });


    // ----------------------------------------------------------------------
    // 6. HIGH-PERFORMANCE FLOWER EXPLOSION CANVAS
    // ----------------------------------------------------------------------
    // Pre-render flower sprites onto offscreen canvases for silky smooth 60fps rendering!
    const flowerSymbols = ["🌸", "🌹", "🌷", "🌺", "💖", "✨", "💕", "🌻", "💐"];
    const flowerSprites = flowerSymbols.map(symbol => {
        const spriteCanvas = document.createElement("canvas");
        spriteCanvas.width = 48;
        spriteCanvas.height = 48;
        const sCtx = spriteCanvas.getContext("2d");
        sCtx.font = "32px serif";
        sCtx.textAlign = "center";
        sCtx.textBaseline = "middle";
        sCtx.fillText(symbol, 24, 24);
        return spriteCanvas;
    });

    class FastFlowerParticle {
        constructor(x, y) {
            this.x = x;
            this.y = y;
            const angle = Math.random() * Math.PI * 2;
            const speed = Math.random() * 12 + 5;
            this.vx = Math.cos(angle) * speed;
            this.vy = Math.sin(angle) * speed - 3;
            this.sprite = flowerSprites[Math.floor(Math.random() * flowerSprites.length)];
            this.scale = Math.random() * 0.7 + 0.6;
            this.alpha = 1;
            this.decay = Math.random() * 0.012 + 0.005;
            this.rotation = Math.random() * Math.PI * 2;
            this.spin = (Math.random() - 0.5) * 0.1;
        }

        update() {
            this.x += this.vx;
            this.y += this.vy;
            this.vy += 0.08; // Gravity
            this.vx *= 0.98; // Air resistance
            this.alpha -= this.decay;
            this.rotation += this.spin;
        }

        draw(ctx) {
            if (this.alpha <= 0) return;
            ctx.save();
            ctx.globalAlpha = this.alpha;
            ctx.translate(this.x, this.y);
            ctx.rotate(this.rotation);
            ctx.scale(this.scale, this.scale);
            ctx.drawImage(this.sprite, -24, -24);
            ctx.restore();
        }
    }

    function triggerFlowerBlast() {
        particles = [];
        const centerX = window.innerWidth / 2;
        const centerY = window.innerHeight / 2;

        // Generate 250 high performance flower particles
        for (let i = 0; i < 250; i++) {
            particles.push(new FastFlowerParticle(centerX, centerY));
        }

        if (animFrameId) cancelAnimationFrame(animFrameId);
        animateParticles();
    }

    function animateParticles() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = particles.length - 1; i >= 0; i--) {
            const p = particles[i];
            p.update();
            p.draw(ctx);
            if (p.alpha <= 0) {
                particles.splice(i, 1);
            }
        }

        if (particles.length > 0) {
            animFrameId = requestAnimationFrame(animateParticles);
        }
    }


    // ----------------------------------------------------------------------
    // 7. REALISTIC SPACE TRAVEL SCENE TRANSITION
    // ----------------------------------------------------------------------
    function runSpaceFlight(destinationName, leavingStyle, approachingStyle, onArrival) {
        flightOverlay.classList.remove("hidden");
        flightOverlay.style.opacity = "1";

        leavingPlanet.style.background = leavingStyle;
        leavingPlanet.style.transform = "translateX(-50%) scale(1)";

        approachingPlanet.style.background = approachingStyle;
        approachingPlanet.style.opacity = "0";
        approachingPlanet.style.transform = "translateX(-50%) scale(0.3)";

        travelStatusMsg.textContent = `Escaping Earth's atmosphere... 🚀`;

        // Step 1: Blast off & leave planet
        setTimeout(() => {
            leavingPlanet.style.transform = "translateX(-50%) scale(0.1)";
            travelStatusMsg.textContent = `Flying through deep space towards ${destinationName}... ✨`;
        }, 1200);

        // Step 2: Approach destination planet
        setTimeout(() => {
            approachingPlanet.style.opacity = "1";
            approachingPlanet.style.transform = "translateX(-50%) scale(1.4)";
            travelStatusMsg.textContent = `Approaching ${destinationName}! 🪐`;
        }, 3000);

        // Step 3: Complete arrival & fade back into scene
        setTimeout(() => {
            flightOverlay.style.opacity = "0";
            setTimeout(() => {
                flightOverlay.classList.add("hidden");
                if (onArrival) onArrival();
            }, 800);
        }, 4500);
    }

    // Button: Earth -> Moon Flight Journey
    btnToMoon.addEventListener("click", () => {
        sceneEarth.classList.remove("active");
        runSpaceFlight(
            "the Moon 🌙",
            "radial-gradient(circle at 50% 20%, #a1c4fd, #56ab2f)", // Earth colors
            "radial-gradient(circle at 40% 40%, #e0e6ed, #95a5a6)", // Moon colors
            () => {
                sceneMoon.classList.add("active");
                moonBoxCard.style.display = "block";
                moonBoxCard.classList.remove("fade-out");
                stageLetter2.classList.add("hidden");
            }
        );
    });

    // Button: Open Moon Box
    openLunarBtn.addEventListener("click", () => {
        triggerFlowerBlast();
        moonBoxCard.classList.add("fade-out");
        setTimeout(() => {
            moonBoxCard.style.display = "none";
            stageLetter2.classList.remove("hidden");
        }, 500);
    });

    // Button: Moon -> Center of Universe Flight Journey
    btnToUniverse.addEventListener("click", () => {
        sceneMoon.classList.remove("active");
        runSpaceFlight(
            "the Center of the Universe 💖",
            "radial-gradient(circle at 40% 40%, #e0e6ed, #95a5a6)", // Moon colors
            "radial-gradient(circle at 50% 50%, #ff758c, #8a2be2)", // Heart Nebula colors
            () => {
                sceneUniverse.classList.add("active");
                triggerFlowerBlast();
            }
        );
    });

    // Replay Button: Reset back to Scene 1
    replayBtn.addEventListener("click", () => {
        sceneUniverse.classList.remove("active");
        sceneMoon.classList.remove("active");
        sceneEarth.classList.add("active");

        pandaBoxGroup.style.display = "flex";
        pandaBoxGroup.classList.remove("fade-out");
        stageLetter1.classList.add("hidden");
        lockIcon.className = "fa-solid fa-lock";
        lockIcon.style.color = "var(--primary-pink)";
    });

    // Initialize Everything
    initFromConfig();
});
