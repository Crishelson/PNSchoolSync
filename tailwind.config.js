import daisyui from 'daisyui'

/** @type {import('tailwindcss').Config} */
export default {

    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./app/Livewire/**/*.php",
    ],

    theme: {
        extend: {},
    },

    plugins: [daisyui],

    daisyui: {

        themes: [

            {
                pnschool: {

                    primary: "#15803d",
                    secondary: "#166534",
                    accent: "#0f766e",

                    neutral: "#1f2937",

                    "base-100": "#ffffff",
                    "base-200": "#f3f4f6",
                    "base-300": "#e5e7eb",

                    info: "#0284c7",
                    success: "#16a34a",
                    warning: "#d97706",
                    error: "#dc2626",
                }
            },

            {
                pnschooldark: {

                    primary: "#22c55e",
                    secondary: "#16a34a",
                    accent: "#14b8a6",

                    neutral: "#111827",

                    "base-100": "#1f2937",
                    "base-200": "#111827",
                    "base-300": "#0f172a",

                    info: "#38bdf8",
                    success: "#4ade80",
                    warning: "#fbbf24",
                    error: "#f87171",
                }
            }
        ]
    }
}
