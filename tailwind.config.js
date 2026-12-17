/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./app/Livewire/**/*.php",
    ],
    theme: {
        extend: {
            fontFamily: {
                // Di-set janten 'Borex' supados klop sareng @font-face di app.css
                primary: ['Borex', 'Space Grotesk', 'sans-serif'],
                secondary: ['Space Grotesk', 'sans-serif'],
            },
            colors: {
                ba: {
                    cyan: '#00AEEF',     // Biru ngora khas BA
                    blue: '#1F88E9',     // Biru langkung pekat kanggo tombol
                    white: '#FFFFFF',    // Bodas bento box
                    cream: '#F4F7FC',    // Krem/abu pastel kanggo background luar
                    text: '#2D3748',     // Warna font utama
                    muted: '#A0AEC0',    // Warna font kadua
                }
            },
            borderRadius: {
                '4xl': '2rem', // Sudut buleud maksimal kanggo Bento Grid
            }
        },
    },
    plugins: [],
}