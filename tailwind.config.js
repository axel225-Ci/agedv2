import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                'display': ['Inter', 'sans-serif'],
                'headline-lg': ['Inter', 'sans-serif'],
                'headline-md': ['Inter', 'sans-serif'],
                'headline-sm': ['Inter', 'sans-serif'],
                'body-lg': ['Inter', 'sans-serif'],
                'body-md': ['Inter', 'sans-serif'],
                'body-sm': ['Inter', 'sans-serif'],
                'label-md': ['Inter', 'sans-serif'],
                'label-sm': ['Inter', 'sans-serif'],
            },
            colors: {
                // AGED Design System - Extended Palette
                // Primary: Blue for trust and professionalism
                'primary': {
                    DEFAULT: 'var(--color-primary, #0052CC)',
                    50: 'var(--color-primary-50, #E3F2FD)',
                    100: 'var(--color-primary-100, #BBDEFB)',
                    500: 'var(--color-primary-500, #0052CC)',
                    600: 'var(--color-primary-600, #0047B0)',
                    700: 'var(--color-primary-700, #003C94)',
                },
                'primary-container': 'var(--color-primary-container, #2563eb)',
                'on-primary': 'var(--color-on-primary, #ffffff)',
                'on-primary-container': 'var(--color-on-primary-container, #eeefff)',
                // Secondary: Orange for warmth and Ivorian identity
                'secondary': {
                    DEFAULT: 'var(--color-secondary, #FF9800)',
                    50: 'var(--color-secondary-50, #FFF3E0)',
                    100: 'var(--color-secondary-100, #FFE0B2)',
                    500: 'var(--color-secondary-500, #FF9800)',
                    600: 'var(--color-secondary-600, #F57C00)',
                    700: 'var(--color-secondary-700, #EF6C00)',
                    800: 'var(--color-secondary-800, #C65100)',
                },
                'secondary-container': 'var(--color-secondary-container, #FFE0B2)',
                'on-secondary': 'var(--color-on-secondary, #ffffff)',
                'on-secondary-container': 'var(--color-on-secondary-container, #E65100)',
                // Tertiary: Green for success and growth
                'tertiary': {
                    DEFAULT: 'var(--color-tertiary, #4CAF50)',
                    50: 'var(--color-tertiary-50, #E8F5E9)',
                    100: 'var(--color-tertiary-100, #C8E6C9)',
                    500: 'var(--color-tertiary-500, #4CAF50)',
                    600: 'var(--color-tertiary-600, #43A047)',
                    700: 'var(--color-tertiary-700, #388E3C)',
                    800: 'var(--color-tertiary-800, #2E7D32)',
                },
                'tertiary-container': 'var(--color-tertiary-container, #C8E6C9)',
                'on-tertiary': 'var(--color-on-tertiary, #ffffff)',
                'on-tertiary-container': 'var(--color-on-tertiary-container, #1B5E20)',
                // Semantic status aliases
                'success': 'var(--color-tertiary, #4CAF50)',
                'success-container': 'var(--color-tertiary-container, #C8E6C9)',
                'on-success': 'var(--color-on-tertiary, #ffffff)',
                'on-success-container': 'var(--color-on-tertiary-container, #1B5E20)',
                'warning': 'var(--color-secondary, #FF9800)',
                'warning-container': 'var(--color-secondary-container, #FFE0B2)',
                'on-warning': 'var(--color-on-secondary, #ffffff)',
                'on-warning-container': 'var(--color-on-secondary-container, #E65100)',
                'info': 'var(--color-primary, #0052CC)',
                'info-container': 'var(--color-primary-container, #2563eb)',
                'on-info': 'var(--color-on-primary, #ffffff)',
                'on-info-container': 'var(--color-on-primary-container, #eeefff)',
                'border': 'var(--color-outline-variant, #c3c6d7)',
                'border-strong': 'var(--color-outline, #737686)',
                // Error: Red for errors and destructive actions
                'error': {
                    DEFAULT: 'var(--color-error, #DC2626)',
                    50: 'var(--color-error-50, #FFEBEE)',
                    100: 'var(--color-error-100, #FFCDD2)',
                    500: 'var(--color-error-500, #DC2626)',
                    600: 'var(--color-error-600, #B91C1C)',
                    700: 'var(--color-error-700, #991B1B)',
                },
                'error-container': 'var(--color-error-container, #FFCDD2)',
                'on-error': 'var(--color-on-error, #ffffff)',
                'on-error-container': 'var(--color-on-error-container, #7F1D1D)',
                'background': 'var(--color-background, #f9f9ff)',
                'on-background': 'var(--color-on-background, #111c2d)',
                'surface': 'var(--color-surface, #f9f9ff)',
                'on-surface': 'var(--color-on-surface, #111c2d)',
                'on-surface-variant': 'var(--color-on-surface-variant, #434655)',
                'surface-variant': 'var(--color-surface-variant, #d8e3fb)',
                'surface-container-lowest': 'var(--color-surface-container-lowest, #ffffff)',
                'surface-container-low': 'var(--color-surface-container-low, #f0f3ff)',
                'surface-container': 'var(--color-surface-container, #e7eeff)',
                'surface-container-high': 'var(--color-surface-container-high, #dee8ff)',
                'surface-container-highest': 'var(--color-surface-container-highest, #d8e3fb)',
                'surface-bright': 'var(--color-surface-bright, #f9f9ff)',
                'surface-dim': 'var(--color-surface-dim, #cfdaf2)',
                'outline': 'var(--color-outline, #737686)',
                'outline-variant': 'var(--color-outline-variant, #c3c6d7)',
                // Text colors for semantic use
                'text': {
                    primary: 'var(--color-text-primary, #111827)',
                    secondary: 'var(--color-text-secondary, #6B7280)',
                    tertiary: 'var(--color-text-tertiary, #9CA3AF)',
                },
            },
            spacing: {
                // AGED Design System - Standardized spacing scale
                '1': '4px',
                '2': '8px',
                '3': '12px',
                '4': '16px',
                '5': '20px',
                '6': '24px',
                '8': '32px',
                '10': '40px',
                '12': '48px',
                '16': '64px',
                '20': '80px',
                '24': '96px',
                '32': '128px',
                // Preserve existing AGED-specific spacing
                'xs': '4px',
                'base': '8px',
                'sm': '12px',
                'md': '24px',
                'lg': '48px',
                'xl': '80px',
                'gutter': '24px',
                'margin-mobile': '16px',
                'margin-desktop': '32px',
            },
            fontSize: {
                // AGED Design System - Standardized typography
                'display': ['48px', { lineHeight: '56px', letterSpacing: '-0.02em', fontWeight: '700' }],
                'h1': ['36px', { lineHeight: '44px', letterSpacing: '-0.01em', fontWeight: '600' }],
                'h2': ['30px', { lineHeight: '38px', fontWeight: '600' }],
                'h3': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                'body': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                'label': ['14px', { lineHeight: '20px', fontWeight: '500' }],
                'small': ['12px', { lineHeight: '16px', fontWeight: '400' }],
                'caption': ['11px', { lineHeight: '14px', letterSpacing: '0.02em', fontWeight: '500' }],
                // Preserve existing AGED-specific typography for backward compatibility
                'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.02em', fontWeight: '600' }],
                'headline-lg-mobile': ['24px', { lineHeight: '32px', letterSpacing: '-0.01em', fontWeight: '600' }],
                'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.01em', fontWeight: '600' }],
                'headline-sm': ['20px', { lineHeight: '28px', fontWeight: '600' }],
                'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
                'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                'body-sm': ['14px', { lineHeight: '20px', fontWeight: '400' }],
                'label-md': ['14px', { lineHeight: '20px', fontWeight: '500' }],
                'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.02em', fontWeight: '500' }],
            },
            borderRadius: {
                // AGED Design System - Standardized border radius
                'sm': '4px',
                'md': '8px',
                'lg': '12px',
                'xl': '16px',
                '2xl': '24px',
                'full': '9999px',
            },
            boxShadow: {
                // AGED Design System - Shadow system connected to dynamic CSS variables
                'subtle': 'var(--shadow-subtle, 0 1px 2px rgba(0,0,0,0.05))',
                'default': 'var(--shadow-default, 0 4px 6px rgba(0,0,0,0.07))',
                'elevated': 'var(--shadow-elevated, 0 10px 15px rgba(0,0,0,0.10))',
                'floating': 'var(--shadow-floating, 0 20px 25px rgba(0,0,0,0.15))',
            },
            transitionDuration: {
                // AGED Design System - Motion system durations
                'micro': '150ms',
                'subtle': '150ms',
                'default': '200ms',
                'standard': '250ms',
                'slow': '300ms',
                'reveal': '600ms',
                'hero': '900ms',
            },
            transitionTimingFunction: {
                'ease-out': 'cubic-bezier(0, 0, 0.2, 1)',
                'ease-in-out': 'cubic-bezier(0.4, 0, 0.2, 1)',
                'premium': 'cubic-bezier(0.16, 1, 0.3, 1)',
                'smooth': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },
            keyframes: {
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-6px)' },
                },
                'fade-in-up': {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in-right': {
                    '0%': { opacity: '0', transform: 'translateX(-20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
            },
            animation: {
                'float-slow': 'float-slow 3s ease-in-out infinite',
                'fade-in-up': 'fade-in-up 0.5s ease-out forwards',
                'fade-in-right': 'fade-in-right 0.5s ease-out forwards',
            },
        },
    },

    plugins: [forms],
};

