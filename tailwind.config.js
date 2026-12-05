/** Recompilar tras cambiar vistas o estilos:
 *  npx tailwindcss -c tailwind.config.js -i resources/css/app.css -o public/assets/css/app.css --minify */
module.exports = {
  content: ['./resources/views/**/*.blade.php'],
  theme: {
    extend: {
      fontFamily: { sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'] },
      colors: {
        // La marca reemplaza a "emerald": un verde más profundo y sobrio
        emerald: { 50:'#effaf5',100:'#d6f2e5',200:'#aee5cc',300:'#7bd2ae',400:'#45b98d',500:'#1f9d72',600:'#0f7a5c',700:'#0c6249',800:'#0a4e3b',900:'#083f30' },
      },
    },
  },
  plugins: [],
}
