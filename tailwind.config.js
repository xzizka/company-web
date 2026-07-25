import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                'nexus-navy': {
                    50: '#e8ecf4',
                    100: '#c5cde3',
                    200: '#9eadd0',
                    300: '#768dbd',
                    400: '#5874ae',
                    500: '#3a5b9f',
                    600: '#345397',
                    700: '#2c488d',
                    800: '#243e84',
                    900: '#162c74',
                    950: '#0a1628',
                },
                'nexus-cyan': {
                    50: '#e0faf9',
                    100: '#b3f3f1',
                    200: '#80ebe8',
                    300: '#4de3df',
                    400: '#26ddd9',
                    500: '#00d7d3',
                    600: '#00c2be',
                    700: '#00a9a5',
                    800: '#00918d',
                    900: '#006a68',
                    950: '#003d3b',
                },
                'nexus-orange': {
                    50: '#fff5eb',
                    100: '#ffe6cc',
                    200: '#ffc999',
                    300: '#ffac66',
                    400: '#ff9640',
                    500: '#ff7a0a',
                    600: '#e56800',
                    700: '#bf5500',
                    800: '#994400',
                    900: '#733300',
                    950: '#401b00',
                },
                nexus: {
                    navy: '#0a1628',
                    cyan: '#00d7d3',
                    orange: '#ff7a0a',
                    light: '#f0f4f8',
                    dark: '#060e1a',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Space Grotesk', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            spacing: {
                '128': '32rem',
                '144': '36rem',
                '160': '40rem',
                '192': '48rem',
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'glow': 'glow 2s ease-in-out infinite alternate',
                'slide-up': 'slideUp 0.5s ease-out',
                'slide-down': 'slideDown 0.3s ease-out',
                'fade-in': 'fadeIn 0.5s ease-out',
                'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'spin-slow': 'spin 8s linear infinite',
                'bounce-subtle': 'bounceSubtle 2s infinite',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                glow: {
                    '0%': { boxShadow: '0 0 20px rgba(0, 215, 211, 0.3)' },
                    '100%': { boxShadow: '0 0 40px rgba(0, 215, 211, 0.6)' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                slideDown: {
                    '0%': { transform: 'translateY(-10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                bounceSubtle: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gradient-mesh': 'linear-gradient(135deg, var(--tw-gradient-stops))',
                'hero-pattern': 'url("/images/hero-bg.svg")',
            },
            boxShadow: {
                'glow-sm': '0 0 15px rgba(0, 215, 211, 0.2)',
                'glow': '0 0 30px rgba(0, 215, 211, 0.3)',
                'glow-lg': '0 0 60px rgba(0, 215, 211, 0.4)',
                'glow-orange': '0 0 30px rgba(255, 122, 10, 0.3)',
                'nexus': '0 4px 30px rgba(10, 22, 40, 0.15)',
            },
            screens: {
                '3xl': '1920px',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
};
