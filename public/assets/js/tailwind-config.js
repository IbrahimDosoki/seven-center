/* FIVE CENTER — Tailwind Play CDN configuration (mirrors Laravel build config) */
if (window.tailwind) {
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          navy: { 900: '#0B1220', 800: '#101828', 700: '#1A2438', 600: '#243047' },
          indigo: { 400: '#8B85FF', 500: '#635BFF', 600: '#4F46E5' },
          amber: { 400: '#F5B544', 500: '#E9A53B' },
          ink: '#1E293B',
          muted: '#94A3B8',
          bg: '#F7F8FC',
          line: '#E8EAF1',
          success: '#16A34A',
          danger: '#DC2626',
        },
        fontFamily: {
          display: ['Plus Jakarta Sans', 'Manrope', 'sans-serif'],
          body: ['Inter', 'sans-serif'],
        },
        borderRadius: { xl2: '16px', xl3: '22px' },
        boxShadow: {
          sm: '0 1px 2px rgba(16,24,40,.04), 0 1px 3px rgba(16,24,40,.06)',
          md: '0 4px 12px rgba(16,24,40,.06)',
          lg: '0 12px 32px rgba(16,24,40,.10)',
        },
      },
    },
  };
}
