/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                navy: {
                    50: '#F0F4F8',
                    100: '#D9E2EC',
                    200: '#BCCCDC',
                    300: '#9FB3C8',
                    400: '#829AB1',
                    500: '#486581',
                    600: '#334E68',
                    700: '#1D3557',
                    800: '#112240',
                    900: '#0A192F',
                    950: '#050D1A',
                },
                amber: {
                    500: '#F59E0B',
                    600: '#D97706',
                },
                emerald: {
                    600: '#059669',
                },
                rose: {
                    600: '#E11D48',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
