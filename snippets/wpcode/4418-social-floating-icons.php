// WPCode ID: 4418 | Title: Social Floating icons | Status: publish
add_action('wp_footer', function() { ?>
  <style>
    /* === Floating Social Bar (Final Fixed Vertical) === */
    #tz-floating-social {
      position: fixed;
      right: 12px;
      top: 45%;
      transform: translateY(-50%);
      z-index: 99999;
      display: flex;
      flex-direction: column;
      gap: 10px;
      align-items: center;
    }

    #tz-floating-social a {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.15);
      transition: all 0.2s ease-in-out;
      text-decoration: none;
    }

    #tz-floating-social a:hover {
      transform: scale(1.08);
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    #tz-floating-social svg {
      width: 22px;
      height: 22px;
    }

    /* Icon Colors */
    #tz-floating-social .fb svg { fill: #1877F2; }
    #tz-floating-social .li svg { fill: #0A66C2; }
    #tz-floating-social .yt svg { fill: #FF0000; }
    #tz-floating-social .ig svg { fill: #E1306C; }

    /* === Responsive: adjust position for smaller screens === */
    @media (max-width: 768px) {
      #tz-floating-social {
        right: 8px;
        top: auto;
        bottom: 120px; /* keeps it above WhatsApp/chat bubble */
        transform: none;
        gap: 8px;
      }
      #tz-floating-social a {
        width: 38px;
        height: 38px;
      }
      #tz-floating-social svg {
        width: 18px;
        height: 18px;
      }
    }

    @media (max-width: 480px) {
      #tz-floating-social {
        bottom: 100px;
      }
    }
  </style>

  <div id="tz-floating-social">
    <a class="fb" href="https://web.facebook.com/TravelZ.BAN/" target="_blank" aria-label="Facebook">
      <svg viewBox="0 0 24 24"><path d="M22 12.06C22 6.49 17.52 2 11.94 2 6.37 2 1.89 6.49 1.89 12.06c0 4.99 3.65 9.13 8.42 9.94v-7.03H7.9v-2.91h2.41V9.73c0-2.38 1.42-3.69 3.58-3.69 1.04 0 2.12.19 2.12.19v2.33h-1.19c-1.17 0-1.53.73-1.53 1.47v1.77h2.61l-.42 2.91h-2.19V22c4.77-.81 8.42-4.95 8.42-9.94z"/></svg>
    </a>

    <a class="li" href="https://www.linkedin.com/company/travel-z/" target="_blank" aria-label="LinkedIn">
      <svg viewBox="0 0 24 24"><path d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1 0-5zM3.5 9h3v12h-3V9zm7 0h2.9v1.64h.04c.4-.76 1.37-1.56 2.82-1.56 3.02 0 3.58 1.99 3.58 4.57V21h-3v-5.37c0-1.28-.02-2.92-1.78-2.92-1.78 0-2.05 1.39-2.05 2.83V21h-3V9z"/></svg>
    </a>

    <a class="yt" href="https://www.youtube.com/@TravelZ-2000" target="_blank" aria-label="YouTube">
      <svg viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.9 3.5 12 3.5 12 3.5s-7.9 0-9.4.6A3 3 0 0 0 .5 6.2C0 7.7 0 12 0 12s0 4.3.5 5.8a3 3 0 0 0 2.1 2.1c1.5.6 9.4.6 9.4.6s7.9 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.5.5-5.8.5-5.8s0-4.3-.5-5.8zM9.6 15.5v-7l6 3.5-6 3.5z"/></svg>
    </a>

    <a class="ig" href="https://www.instagram.com/travelz75?igsh=YjcxNDdyM3F2ZGhu" target="_blank" aria-label="Instagram">
      <svg viewBox="0 0 24 24"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7zm5 3.5A5.5 5.5 0 1 1 6.5 13 5.5 5.5 0 0 1 12 7.5zm0 2A3.5 3.5 0 1 0 15.5 13 3.5 3.5 0 0 0 12 9.5zm5.75-3.25a1.25 1.25 0 1 1-1.25 1.25 1.25 1.25 0 0 1 1.25-1.25z"/></svg>
    </a>
  </div>
<?php });
