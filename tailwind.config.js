/** @type {import("tailwindcss").Config} */
module.exports = {
    content: [
        "resources/js/**/*.{js,jsx,ts,tsx}",
        "resources/views/**/*.blade.php",
    ],
    // darkMode: ["selector", '[data-theme="dark"]'],
    theme: {
        extend: {
            backgroundImage: {
                "gradient-primary": "linear-gradient(135deg, rgba(30, 64, 175, var(--tw-bg-opacity)) 0%, rgba(37, 99, 235, var(--tw-bg-opacity)) 55%, rgba(59, 130, 246, var(--tw-bg-opacity)) 100%)",
            },
            borderRadius: {
                "4xl": "36px",
                "5xl": "52px",
            },
            colors: {
                primary: {
                    "50": "#eff6ff",
                    "100": "#dbeafe",
                    "200": "#bfdbfe",
                    "300": "#93c5fd",
                    "400": "#60a5fa",
                    "500": "#3b82f6",
                    "600": "#2563eb",
                    "700": "#1d4ed8",
                    "800": "#1e40af",
                    "900": "#1e3a8a",
                    "950": "#172554",
                },
            },
            maxWidth: {
                "2xs": "280px",
                "3xs": "240px",
            },
            screens: {
                "2xs": "320px",
                "xs": "425px",
            },
        },
    },
    plugins: [require("daisyui")],
    daisyui: {
        themes: [
            {
                light: {
                    ...require("daisyui/src/theming/themes")["light"],
                    "primary": "#3b82f6",
                    "accent": "#2563eb",
                    "secondary": "#9ca3af",
                },
                dark: {
                    ...require("daisyui/src/theming/themes")["dark"],
                    "primary": "#3b82f6",
                    "accent": "#2563eb",
                    "secondary": "#9ca3af",
                },
            },
        ], // false: only light + dark | true: all themes | array: specific themes like this ["light", "dark", "cupcake"]
        darkTheme: "dark", // name of one of the included themes for dark mode
        base: true, // applies background color and foreground color for root element by default
        styled: true, // include daisyUI colors and design decisions for all components
        utils: true, // adds responsive and modifier utility classes
        prefix: "", // prefix for daisyUI classnames (components, modifiers and responsive class names. Not colors)
        logs: true, // Shows info about daisyUI version and used config in the console when building your CSS
        themeRoot: ":root", // The element that receives theme color CSS variables
    },
};
