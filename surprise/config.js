// Romantic Surprise Website Configuration
// You can customize all texts, names, codes, songs, photos, and letters below!

const CONFIG = {
    // Girlfriend's Details & Passcode
    targetName: "My Love", // Name required for login (case-insensitive check)
    passcode: "1234",     // Heart lock combination code (e.g. 4 digits)

    // Music & Vinyl Shelf Settings (Stored locally in assets/music/ and assets/images/)
    playlist: [
        {
            title: "Golden Hour",
            artist: "JVKE",
            cover: "assets/images/cover1.jpg",
            audio: "assets/music/song1.mp3" // Local MP3 file path
        },
        {
            title: "Lover",
            artist: "Taylor Swift",
            cover: "assets/images/cover2.jpg",
            audio: "assets/music/song2.mp3" // Local MP3 file path
        },
        {
            title: "Perfect",
            artist: "Ed Sheeran",
            cover: "assets/images/cover3.jpg",
            audio: "assets/music/song3.mp3" // Local MP3 file path
        }
    ],

    // Photos for the Horizontal Carousel above Letter 1 (Stored locally in assets/images/)
    photos: [
        {
            url: "assets/images/photo1.jpg",
            caption: "Our first date together ❤️"
        },
        {
            url: "assets/images/photo2.jpg",
            caption: "Unforgettable memories ✨"
        },
        {
            url: "assets/images/photo3.jpg",
            caption: "My favorite smile 😊"
        },
        {
            url: "assets/images/photo4.jpg",
            caption: "Forever & Always 💕"
        }
    ],

    // Scene 1 Letter (Earth)
    letter1: {
        title: "To My Dearest Love,",
        subtitle: "A little surprise made just for you...",
        paragraphs: [
            "From the moment you entered my life, everything became brighter, warmer, and so much sweeter. Your smile lights up my world in ways words can hardly express.",
            "I wanted to create this special journey just for you to remind you how deeply loved and cherished you are every single day.",
            "Every shared moment, every laugh, and every quiet memory we've made together is something I treasure with all my heart.",
            "Scroll through our precious memories above, and when you are ready, let's take off on an adventure to the stars together!"
        ],
        signature: "With all my love forever,"
    },

    // Scene 2 Letter (The Moon)
    letter2: {
        title: "Under the Moonlit Stars...",
        subtitle: "We made it to the moon!",
        paragraphs: [
            "Look around! We've made it all the way to the moon together. Even across infinite space, my feelings for you remain endless.",
            "No matter where life takes us, my promise to you is to always hold your hand, make you smile, and stand by your side.",
            "You are my guiding star, my safest haven, and my favorite adventure. Thank you for being you.",
            "Ready for one last destination? Let's fly into the heart of the universe..."
        ],
        signature: "Yours eternally,"
    },

    // Scene 3 Final Message (Center of the Universe)
    universeMessage: {
        title: "At the Center of My Universe",
        subtitle: "You are my entire world ❤️",
        text: "In a galaxy of billions of stars, my heart will always find its way to you."
    }
};
