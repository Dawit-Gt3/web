# Romantic Surprise Website ❤️

A cute, interactive, multi-scene surprise website built for your girlfriend!

---

## 🔑 Login Credentials & Passcode

* **Name Input:** `My Love` *(or any custom name set in `config.js`)*
* **Passcode Lock Code:** `1234` *(customizable combination digits)*

---

## 🚀 How to Run the Website

Simply open `index.html` in any modern web browser or serve it via a local HTTP server:

```bash
# Option A: Double-click index.html in your file explorer
# Option B: Run with PHP local server:
php -S localhost:8000 -t surprise
```

Then visit: [http://localhost:8000/index.html](http://localhost:8000/index.html)

---

## 🎨 How to Customize Everything (`config.js`)

All website settings, credentials, music tracks, photos, and letters are located in **`surprise/config.js`**.

### 1. Changing Name & Passcode Combination
Open `config.js` and edit:
```js
targetName: "My Love",  // The name she enters at login
passcode: "1234",      // 4-digit combination lock code
```

### 2. Adding / Changing Music (MP3 Files)
1. Place your downloaded `.mp3` files in the **`surprise/assets/music/`** folder (e.g. `surprise/assets/music/my_song.mp3`).
2. Place the album cover image in **`surprise/assets/images/`** (e.g. `surprise/assets/images/cover1.jpg`).
3. Update the `playlist` array in `config.js`:
```js
playlist: [
    {
        title: "Your Custom Song Title",
        artist: "Artist Name",
        cover: "assets/images/cover1.jpg",
        audio: "assets/music/my_song.mp3"  // Path to your local MP3 file
    }
]
```

### 3. Replacing Photos in the Photo Gallery
1. Place your personal photos inside **`surprise/assets/images/`** (e.g., `photo1.jpg`, `photo2.jpg`).
2. Update the `photos` array in `config.js`:
```js
photos: [
    {
        url: "assets/images/photo1.jpg",
        caption: "Our first date together ❤️"
    },
    {
        url: "assets/images/photo2.jpg",
        caption: "A special trip ✨"
    }
]
```

### 4. Customizing Love Letters
You can edit the titles, subtitles, signatures, and paragraph arrays for both **Letter 1** (Earth) and **Letter 2** (The Moon) directly inside `config.js`:
```js
letter1: {
    title: "To My Dearest Love,",
    subtitle: "A little surprise made just for you...",
    paragraphs: [
        "Write your custom message here...",
        "Add as many paragraphs as you like!"
    ],
    signature: "With all my love forever,"
}
```

---

## ✨ Features Included

1. **Scene 1 (Earth):** Animated mini panda with speech bubble, locked secret box with a heart combination lock.
2. **Flower Blast:** A full-screen explosion of blooming flower petals and glowing heart particles when unlocked.
3. **Interactive Horizontal Gallery & Letter:** Horizontally scrollable photo card carousel above a beautifully styled vertically scrollable love letter.
4. **Rocket Launch Animation:** Clicking "Next" folds up the letter and launches a rocket ship through space to the next destination!
5. **Scene 2 (The Moon):** Lunar atmosphere with a moon box containing Letter 2.
6. **Scene 3 (Center of the Universe):** Deep space scene featuring a giant glowing heart nebula and beating heart animation.
7. **Mini Vinyl Record Player & Shelf:** Top-corner turntable with spinning record, moving tone arm needle, and an interactive vinyl shelf drawer to switch songs anytime!
