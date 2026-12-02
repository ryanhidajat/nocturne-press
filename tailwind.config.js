/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./templates/**/*.html",
    "./parts/**/*.html",
    "./patterns/**/*.php",
    "./functions.php",
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        base: "var(--wp--preset--color--base)",
        surface: "var(--wp--preset--color--surface)",
        "surface-alt": "var(--wp--preset--color--surface-alt)",
        contrast: "var(--wp--preset--color--contrast)",
        muted: "var(--wp--preset--color--muted)",
        accent: "var(--wp--preset--color--accent)",
        "accent-hover": "var(--wp--preset--color--accent-hover)",
        "warm-accent": "var(--wp--preset--color--warm-accent)",
        border: "var(--wp--preset--color--border)"
      },
      fontFamily: {
        serif: "var(--wp--preset--font-family--editorial-serif)",
        sans: "var(--wp--preset--font-family--system-sans)",
        mono: "var(--wp--preset--font-family--system-mono)"
      },
      maxWidth: {
        editorial: "760px",
        wide: "1240px"
      }
    }
  },
  corePlugins: {
    preflight: false
  },
  plugins: []
};
