{{-- Tailwind via CDN (praktis untuk development). Config = salinan tailwind.config.js --}}
<script src="https://cdn.tailwindcss.com"></script>
<script id="tailwind-config">
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      "colors": {
        "surface-container-lowest": "#ffffff",
        "inverse-surface": "#183151",
        "surface-container-highest": "#d4e3ff",
        "on-error": "#ffffff",
        "primary-fixed-dim": "#a5c9fd",
        "tertiary-fixed-dim": "#efbf73",
        "on-primary-container": "#97bbef",
        "on-secondary-fixed": "#001e31",
        "on-surface-variant": "#43474f",
        "outline-variant": "#c3c6d0",
        "outline": "#737780",
        "surface": "#f9f9ff",
        "on-tertiary-fixed": "#281800",
        "primary": "#033460",
        "surface-tint": "#3b608e",
        "on-primary-fixed": "#001c39",
        "on-error-container": "#93000a",
        "tertiary-container": "#644300",
        "on-primary": "#ffffff",
        "on-secondary": "#ffffff",
        "error-container": "#ffdad6",
        "error": "#ba1a1a",
        "surface-container-low": "#f0f3ff",
        "tertiary": "#472e00",
        "primary-fixed": "#d3e3ff",
        "on-background": "#001c3a",
        "surface-container-high": "#dde9ff",
        "on-tertiary-fixed-variant": "#604100",
        "surface-variant": "#d4e3ff",
        "on-tertiary-container": "#e0b167",
        "secondary-fixed-dim": "#93ccfc",
        "secondary-fixed": "#cbe6ff",
        "tertiary-fixed": "#ffddae",
        "surface-bright": "#f9f9ff",
        "surface-container": "#e6eeff",
        "secondary-container": "#97cfff",
        "surface-dim": "#c6dbff",
        "on-tertiary": "#ffffff",
        "on-primary-fixed-variant": "#204875",
        "secondary": "#23638e",
        "background": "#f9f9ff",
        "inverse-primary": "#a5c9fd",
        "on-secondary-container": "#125983",
        "inverse-on-surface": "#ebf1ff",
        "primary-container": "#244b78",
        "on-secondary-fixed-variant": "#004b72",
        "on-surface": "#001c3a"
      },
      "borderRadius": {
        "DEFAULT": "0.25rem",
        "lg": "0.5rem",
        "xl": "0.75rem",
        "full": "9999px"
      },
      "spacing": {
        "space-lg": "1.5rem",
        "gutter-mobile": "0.75rem",
        "gutter": "1.5rem",
        "margin": "2rem",
        "space-sm": "0.5rem",
        "space-xl": "2.5rem",
        "space-xs": "0.25rem",
        "space-md": "1rem",
        "margin-mobile": "1rem"
      },
      "fontFamily": {
        "headline-lg-mobile": [
          "Playfair Display"
        ],
        "headline-sm": [
          "Playfair Display"
        ],
        "headline-lg": [
          "Playfair Display"
        ],
        "body-md": [
          "Inter"
        ],
        "body-sm": [
          "Inter"
        ],
        "label-sm": [
          "Inter"
        ],
        "headline-xl": [
          "Playfair Display"
        ],
        "label-lg": [
          "Inter"
        ],
        "body-lg": [
          "Inter"
        ],
        "headline-xl-mobile": [
          "Playfair Display"
        ],
        "headline-md": [
          "Playfair Display"
        ],
        "label-md": [
          "Inter"
        ]
      },
      "fontSize": {
        "headline-lg-mobile": [
          "26px",
          {
            "lineHeight": "34px",
            "letterSpacing": "0em",
            "fontWeight": "600"
          }
        ],
        "headline-sm": [
          "20px",
          {
            "lineHeight": "28px",
            "letterSpacing": "0.01em",
            "fontWeight": "500"
          }
        ],
        "headline-lg": [
          "36px",
          {
            "lineHeight": "44px",
            "letterSpacing": "-0.01em",
            "fontWeight": "600"
          }
        ],
        "body-md": [
          "15px",
          {
            "lineHeight": "24px",
            "fontWeight": "400"
          }
        ],
        "body-sm": [
          "13px",
          {
            "lineHeight": "20px",
            "fontWeight": "400"
          }
        ],
        "label-sm": [
          "10px",
          {
            "lineHeight": "14px",
            "letterSpacing": "0.08em",
            "fontWeight": "700"
          }
        ],
        "headline-xl": [
          "48px",
          {
            "lineHeight": "56px",
            "letterSpacing": "-0.015em",
            "fontWeight": "700"
          }
        ],
        "label-lg": [
          "14px",
          {
            "lineHeight": "20px",
            "letterSpacing": "0.04em",
            "fontWeight": "600"
          }
        ],
        "body-lg": [
          "18px",
          {
            "lineHeight": "28px",
            "fontWeight": "400"
          }
        ],
        "headline-xl-mobile": [
          "32px",
          {
            "lineHeight": "40px",
            "letterSpacing": "-0.01em",
            "fontWeight": "700"
          }
        ],
        "headline-md": [
          "24px",
          {
            "lineHeight": "32px",
            "letterSpacing": "0em",
            "fontWeight": "600"
          }
        ],
        "label-md": [
          "12px",
          {
            "lineHeight": "16px",
            "letterSpacing": "0.05em",
            "fontWeight": "600"
          }
        ]
      }
    }
  }
};
</script>
