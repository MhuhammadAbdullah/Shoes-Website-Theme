/**
 * Stride Commerce design system — single source of truth for color, type,
 * spacing, radius and shadow tokens. PHP mirrors the color tokens as CSS
 * custom properties (see inc/customizer.php: stride_customizer_css_vars)
 * so Customizer edits override these defaults at runtime without a rebuild.
 */
module.exports = {
	content: [
		'./**/*.php',
		'./assets/js/**/*.js',
		'!./node_modules/**',
	],
	safelist: [
		{ pattern: /^(grid-cols|gap|col-span)-/ },
	],
	darkMode: 'class',
	theme: {
		container: {
			center: true,
			padding: {
				DEFAULT: '1rem',
				sm: '1.5rem',
				lg: '2rem',
				xl: '2.5rem',
			},
		},
		screens: {
			xs: '420px',
			sm: '640px',
			md: '768px',
			lg: '1024px',
			xl: '1280px',
			'2xl': '1440px',
			'3xl': '1680px',
		},
		extend: {
			colors: {
				primary: {
					DEFAULT: 'var(--stride-color-primary)',
					50: '#f2f5f3',
					100: '#dfe6e1',
					200: '#b9c8bf',
					300: '#8ea89a',
					400: '#5f8271',
					500: '#3d5c4b',
					600: '#2b4536',
					700: '#20342a',
					800: 'var(--stride-color-primary)',
					900: '#0e1712',
				},
				secondary: 'var(--stride-color-secondary)',
				accent: {
					DEFAULT: 'var(--stride-color-accent)',
					50: '#fbf3ea',
					100: '#f5e2c9',
					200: '#eac693',
					300: '#dda860',
					400: 'var(--stride-color-accent)',
					500: '#b3763a',
					600: '#8f5e2c',
					700: '#6c4720',
				},
				success: 'var(--stride-color-success)',
				warning: 'var(--stride-color-warning)',
				surface: 'var(--stride-color-surface)',
				ink: {
					900: '#12140f',
					700: '#31352c',
					500: '#585d51',
					300: '#9aa091',
					100: '#e6e8e2',
				},
			},
			fontFamily: {
				body: [ 'var(--stride-font-body)', 'system-ui', 'sans-serif' ],
				heading: [ 'var(--stride-font-heading)', 'system-ui', 'sans-serif' ],
			},
			fontSize: {
				xs: [ '0.75rem', { lineHeight: '1.5' } ],
				sm: [ '0.875rem', { lineHeight: '1.55' } ],
				base: [ '1rem', { lineHeight: '1.65' } ],
				lg: [ '1.125rem', { lineHeight: '1.6' } ],
				xl: [ '1.25rem', { lineHeight: '1.5' } ],
				'2xl': [ '1.5rem', { lineHeight: '1.35', letterSpacing: '-0.01em' } ],
				'3xl': [ '1.953rem', { lineHeight: '1.25', letterSpacing: '-0.015em' } ],
				'4xl': [ '2.441rem', { lineHeight: '1.15', letterSpacing: '-0.02em' } ],
				'5xl': [ '3.052rem', { lineHeight: '1.08', letterSpacing: '-0.025em' } ],
				'6xl': [ '3.815rem', { lineHeight: '1.02', letterSpacing: '-0.03em' } ],
				'7xl': [ '4.768rem', { lineHeight: '1', letterSpacing: '-0.03em' } ],
			},
			spacing: {
				18: '4.5rem',
				22: '5.5rem',
				30: '7.5rem',
			},
			maxWidth: {
				container: '1440px',
				prose: '68ch',
			},
			borderRadius: {
				sm: '0.375rem',
				DEFAULT: '0.625rem',
				md: '0.875rem',
				lg: '1.25rem',
				xl: '1.75rem',
				'2xl': '2.25rem',
				pill: '999px',
			},
			boxShadow: {
				xs: '0 1px 2px rgba(18, 20, 15, 0.06)',
				sm: '0 2px 8px rgba(18, 20, 15, 0.06)',
				DEFAULT: '0 8px 24px rgba(18, 20, 15, 0.08)',
				md: '0 12px 32px rgba(18, 20, 15, 0.1)',
				lg: '0 24px 64px rgba(18, 20, 15, 0.14)',
				glass: '0 8px 32px rgba(18, 20, 15, 0.12)',
				'inner-line': 'inset 0 0 0 1px rgba(18, 20, 15, 0.08)',
			},
			transitionDuration: {
				fast: '150ms',
				DEFAULT: '250ms',
				base: '250ms',
				slow: '450ms',
			},
			transitionTimingFunction: {
				DEFAULT: 'cubic-bezier(0.4, 0, 0.2, 1)',
				emphasized: 'cubic-bezier(0.16, 1, 0.3, 1)',
			},
			backdropBlur: {
				xs: '4px',
			},
			keyframes: {
				'fade-up': {
					'0%': { opacity: '0', transform: 'translateY(16px)' },
					'100%': { opacity: '1', transform: 'translateY(0)' },
				},
				marquee: {
					'0%': { transform: 'translateX(0)' },
					'100%': { transform: 'translateX(-50%)' },
				},
			},
			animation: {
				'fade-up': 'fade-up 0.6s cubic-bezier(0.16, 1, 0.3, 1) both',
				marquee: 'marquee 22s linear infinite',
			},
		},
	},
	plugins: [],
};
