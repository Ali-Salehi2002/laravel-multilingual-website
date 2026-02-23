import daisyui from "daisyui";

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {},
  },
  plugins: [daisyui],
  daisyui: {
    themes: [
      {
        pishro: {
          "primary":         "#1b263b",
          "primary-content": "#e0e1dd",
          "secondary":       "#415a77",
          "secondary-content":"#e0e1dd",
          "accent":          "#778da9",
          "neutral":         "#0d1b2a",
          "neutral-content": "#e0e1dd",
          "base-100":        "#e0e1dd",
          "base-200":        "#d0d1cc",
          "base-300":        "#778da9",
          "base-content":    "#1b263b",
        },
      },
    ],
  },
}