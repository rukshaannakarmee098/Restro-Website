/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./**/*.{php,html,js}"],
  theme: {
    extend: {
      colors: {
        'text-light': '#F5F5F5', // Assuming a light grey/white for "light" text
      },
    },
  },
  plugins: [],
}
