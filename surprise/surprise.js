/* ==========================================================================
   ROMANTIC SURPRISE WEBSITE JAVASCRIPT LOGIC
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    // ----------------------------------------------------------------------
    // 1. DOM Elements & State
    // ----------------------------------------------------------------------
    const canvas = document.getElementById("effectsCanvas");
    const ctx = canvas.getContext("2d");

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
    const photoTrack = document.getElementById("photoTrack");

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

    const rocketContainer = document.getElementById("rocketContainer");

    let currentTrackIndex = 0;
    let isPlaying = false;
    let particles = [];
    let animFrameId = null;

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

        // Populate Photos Carousel
        photoTrack.innerHTML = "";
        if (CONFIG.photos && CONFIG.photos.length > 0) {
            CONFIG.photos.forEach(photo => {
                const card = document.createElement("div");
                card.className = "photo-card";
                card.innerHTML = `
                    <img src="${photo.url}" alt="Memory">
                    <div class="photo-caption">${photo.caption}</div>
                `;
                photoTrack.appendChild(card);
            });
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
    // 3. Audio & Vinyl Player Controls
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
    // 4. Heart Combination Lock Logic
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

            // Start romantic background music if not playing yet
            if (!isPlaying) {
                playTrack();
            }

            // Trigger Flower Explosion!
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
            // Shake effect on card
            const boxCard = document.getElementById("treasureBoxCard");
            boxCard.style.animation = "shake 0.4s ease";
            setTimeout(() => { boxCard.style.animation = ""; }, 400);
        }
    });


    // ----------------------------------------------------------------------
    // 5. Flower Blast & Particle Canvas Animation
    // ----------------------------------------------------------------------
    class FlowerParticle {
        constructor(x, y) {
            this.x = x;
            this.y = y;
            const angle = Math.random() * Math.PI * 2;
            const speed = Math.random() * 8 + 4;
            this.vx = Math.cos(angle) * speed;
            this.vy = Math.sin(angle) * speed - 2;
            this.size = Math.random() * 18 + 12;
            this.alpha = 1;
            this.decay = Math.random() * 0.015 + 0.008;
            this.rotation = Math.random() * 360;
            this.spin = (Math.random() - 0.5) * 6;
            this.symbol = ["🌸", "🌹", "🌷", "🌺", "💖", "✨", "💕"][Math.floor(Math.random() * 7)];
        }

        update() {
            this.x += this.vx;
            this.y += this.vy;
            this.vy += 0.05; // Gravity
            this.alpha -= this.decay;
            this.rotation += this.spin;
        }

        draw(ctx) {
            ctx.save();
            ctx.globalAlpha = Math.max(0, this.alpha);
            ctx.translate(this.x, this.y);
            ctx.rotate((this.rotation * Math.PI) / 180);
            ctx.font = `${this.size}px serif`;
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText(this.symbol, 0, 0);
            ctx.restore();
        }
    }

    function triggerFlowerBlast() {
        particles = [];
        const centerX = window.innerWidth / 2;
        const centerY = window.innerHeight / 2;

        for (let i = 0; i < 140; i++) {
            particles.push(new FlowerParticle(centerX, centerY));
        }

        if (animFrameId) cancelAnimationFrame(animFrameId);
        animateParticles();
    }

    function animateParticles() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach((p, idx) => {
            p.update();
            p.draw(ctx);
            if (p.alpha <= 0) {
                particles.splice(idx, 1);
            }
        });

        if (particles.length > 0) {
            animFrameId = requestAnimationFrame(animateParticles);
        }
    }


    // ----------------------------------------------------------------------
    // 6. Scene Transitions via Animated Rocket Launch
    // ----------------------------------------------------------------------
    function launchRocketTransition(fromScene, toScene, onComplete) {
        rocketContainer.classList.remove("hidden");
        const rocketWrapper = rocketContainer.querySelector(".rocket-wrapper");
        rocketWrapper.classList.add("launching");

        setTimeout(() => {
            fromScene.classList.remove("active");
            toScene.classList.add("active");
            if (onComplete) onComplete();
        }, 1200);

        setTimeout(() => {
            rocketWrapper.classList.remove("launching");
            rocketContainer.classList.add("hidden");
        }, 2500);
    }

    // Button: Earth -> Moon
    btnToMoon.addEventListener("click", () => {
        launchRocketTransition(sceneEarth, sceneMoon, () => {
            // Reset lunar box
            moonBoxCard.style.display = "block";
            moonBoxCard.classList.remove("fade-out");
            stageLetter2.classList.add("hidden");
        });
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

    // Button: Moon -> Center of Universe
    btnToUniverse.addEventListener("click", () => {
        launchRocketTransition(sceneMoon, sceneUniverse, () => {
            triggerFlowerBlast();
        });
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
