// Romantic Surprise Website Configuration
// You can customize all texts, names, codes, songs, photos, and letters below!

const CONFIG = {
    // Girlfriend's Details & Passcode
    targetName: "My Love", // Name required for login (case-insensitive check or friendly welcome)
    passcode: "1234",     // Heart lock combination code (e.g. 4 digits)

    // Music & Vinyl Shelf Settings
    playlist: [
        {
            title: "Golden Hour",
            artist: "JVKE",
            cover: "https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=300&q=80",
            audio: "assets/music/song1.mp3" // Local MP3 file path
        },
        {
            title: "Lover",
            artist: "Taylor Swift",
            cover: "https://images.unsplash.com/photo-1518895949257-7621c3c786d7?auto=format&fit=crop&w=300&q=80",
            audio: "assets/music/song2.mp3"
        },
        {
            title: "Perfect",
            artist: "Ed Sheeran",
            cover: "https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=300&q=80",
            audio: "assets/music/song3.mp3"
        }
    ],

    // Photos for the Horizontal Carousel above Letter 1
    photos: [
        {
            url: "https://images.unsplash.com/photo-1522673607200-164d1b6ce486?auto=format&fit=crop&w=600&q=80",
            caption: "Our first date together ❤️"
        },
        {
            url: "https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?auto=format&fit=crop&w=600&q=80",
            caption: "Unforgettable memories ✨"
        },
        {
            url: "https://images.unsplash.com/photo-1518199266791-5375a83190b7?auto=format&fit=crop&w=600&q=80",
            caption: "My favorite smile 😊"
        },
        {
            url: "https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=600&q=80",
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
            "Every shared moment, every laugh, and every quiet quiet memory we've made together is something I treasure with all my heart.",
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
