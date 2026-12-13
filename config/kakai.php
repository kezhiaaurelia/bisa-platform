<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pengaturan KakAI (Tutor AI)
    |--------------------------------------------------------------------------
    | Kunci API HANYA boleh diisi lewat file .env, jangan ditulis di sini.
    */

    // Provider yang dipakai: "gemini" atau "groq".
    'provider' => env('KAKAI_PROVIDER', 'groq'),

    'providers' => [

        // Google AI Studio. Kunci gratis: https://aistudio.google.com/app/apikey
        'gemini' => [
            'api_key' => env('GEMINI_API_KEY', env('KAKAI_API_KEY')),
            // Model gratis yang direkomendasikan (cek halaman Rate Limit di AI Studio):
            // gemini-3.5-flash-lite (kuota longgar) atau gemini-3.8-flash (kualitas lebih baik).
            'model' => env('GEMINI_MODEL', env('KAKAI_MODEL', 'gemini-3.5-flash-lite')),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
        ],

        // GroqCloud. Kunci gratis tanpa kartu kredit: https://console.groq.com/keys
        'groq' => [
            'api_key' => env('GROQ_API_KEY'),
            // Model open-source buatan OpenAI yang dihosting Groq.
            // openai/gpt-oss-120b = lebih pintar, openai/gpt-oss-20b = lebih cepat/ringan.
            'model' => env('GROQ_MODEL', 'openai/gpt-oss-120b'),
            'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
            // low | medium | high. Makin tinggi makin teliti tapi makin lambat dan boros token.
            'reasoning_effort' => env('GROQ_REASONING_EFFORT', 'low'),
        ],
    ],

    // Batas waktu tunggu respons (detik).
    'timeout' => (int) env('KAKAI_TIMEOUT', 40),

    // Batas token jawaban. Dibuat longgar karena model "berpikir" memakai token juga.
    'max_output_tokens' => (int) env('KAKAI_MAX_OUTPUT_TOKENS', 4096),

    'temperature' => (float) env('KAKAI_TEMPERATURE', 0.4),

    // Jumlah pesan terakhir yang dikirim sebagai konteks percakapan.
    'context_messages' => (int) env('KAKAI_CONTEXT_MESSAGES', 8),

    // Panjang maksimal pertanyaan (karakter).
    'max_prompt_chars' => 2000,

    // Jatah pertanyaan per hari.
    'limits' => [
        'free' => (int) env('KAKAI_LIMIT_FREE', 10),
        'premium' => (int) env('KAKAI_LIMIT_PREMIUM', 50),
    ],

    // Zona waktu untuk reset jatah harian (tengah malam WIB).
    'reset_timezone' => env('KAKAI_RESET_TIMEZONE', 'Asia/Jakarta'),

    // Jumlah pesan riwayat yang ditampilkan saat halaman dibuka.
    'history_display' => 40,
];
