<style>
  /* Contact bar — Tauheed colors */
  #top-header {
    background-color: #122F2A;
    position: relative;
    overflow: hidden;
    padding: 10px 0;
    min-height: 0;
    box-shadow: 0 2px 12px rgba(18, 47, 42, 0.12);
    contain: layout style;
    border-bottom: none;
  }

  #top-header .contact-info {
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    align-items: center;
    position: relative;
    z-index: 1;
  }

  #top-header .contact-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin: 0;
    padding: 6px 14px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #ffffff;
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 500;
    line-height: 1.2;
    white-space: nowrap;
    max-width: 100%;
    box-sizing: border-box;
    transition: background 0.25s ease, color 0.25s ease, box-shadow 0.25s ease;
  }

  #top-header .contact-chip:hover {
    background: rgba(26, 104, 91, 0.45);
    color: #FF5528;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  }

  #top-header .contact-chip i {
    font-size: 1rem;
    flex-shrink: 0;
  }

  #top-header .contact-wa i {
    color: #25D366;
  }

  #top-header .contact-email i {
    color: #EA4335;
  }

  #top-header .chip-label {
    font-size: 0.72em;
    font-weight: 700;
    letter-spacing: 0.04em;
    opacity: 0.9;
  }

  #top-header .chip-value-us-short {
    display: none;
  }

  .mobile-break {
    display: none;
  }

  .mobile-separator {
    display: none;
  }

  #header .logo {
    line-height: 0;
    flex-shrink: 0;
  }

  #header .logo img {
    width: auto;
    height: auto;
    max-height: 78px;
    max-width: 190px;
    margin: 8px 0 4px;
    object-fit: contain;
    transition: transform 0.3s ease;
    filter: drop-shadow(0 2px 6px rgba(18, 47, 42, 0.22));
  }

  #header .logo img:hover {
    transform: scale(1.04);
  }

  @media (max-width: 1199px) {
    #header {
      width: 100%;
      max-width: 100%;
      overflow: hidden;
    }

    #header .container-fluid.container-xl {
      display: flex;
      flex-wrap: nowrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      width: 100%;
      max-width: 100%;
      padding-left: max(12px, env(safe-area-inset-left));
      padding-right: max(12px, env(safe-area-inset-right));
      box-sizing: border-box;
    }

    #header .logo {
      order: 1;
      margin-right: auto;
      flex-shrink: 1;
      min-width: 0;
      line-height: 1;
    }

    #header .logo img {
      max-height: 64px;
      max-width: 120px;
      margin: 4px 0;
    }

    #header .header-actions {
      order: 2;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      gap: 6px;
      margin-left: auto;
    }

    #header .header-actions .btn-getstarted {
      padding: 6px 12px;
      font-size: 12px;
      white-space: nowrap;
      margin: 0 !important;
    }

    #header .navmenu {
      position: absolute;
      width: 0;
      min-width: 0;
      flex: 0 0 0;
      height: 0;
      overflow: visible;
      padding: 0;
      margin: 0;
    }

    #header .mobile-nav-toggle {
      margin-right: 0;
      border: none;
      background: transparent;
      padding: 6px;
      line-height: 0;
      cursor: pointer;
    }
  }

  /* Hamburger icon */
  .mobile-nav-toggle-box {
    display: inline-flex;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    width: 26px;
    height: 22px;
  }

  .mobile-nav-toggle-line {
    display: block;
    width: 100%;
    height: 2.5px;
    background-color: #122F2A;
    border-radius: 2px;
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.25s ease, width 0.35s ease;
    transform-origin: center;
  }

  .mobile-nav-active .mobile-nav-toggle-line:nth-child(1) {
    transform: translateY(7.5px) rotate(45deg);
  }

  .mobile-nav-active .mobile-nav-toggle-line:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
  }

  .mobile-nav-active .mobile-nav-toggle-line:nth-child(3) {
    transform: translateY(-7.5px) rotate(-45deg);
  }

  /* Mobile slide-in menu — Tauheed style */
  @media (max-width: 1199px) {
    .mobile-nav-overlay {
      position: fixed;
      inset: 0;
      background: rgba(18, 47, 42, 0.55);
      backdrop-filter: blur(2px);
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.4s ease, visibility 0.4s ease;
      z-index: 9998;
    }

    .mobile-nav-active .mobile-nav-overlay {
      opacity: 1;
      visibility: visible;
    }

    .navmenu .mobile-nav-panel {
      position: fixed;
      top: 0;
      right: 0;
      width: min(340px, 90vw);
      height: 100%;
      height: 100dvh;
      background: #122F2A;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      transform: translateX(105%);
      transition: transform 0.45s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: -12px 0 40px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    .mobile-nav-active .navmenu .mobile-nav-panel {
      transform: translateX(0);
    }

    .mobile-nav-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      flex-shrink: 0;
    }

    .mobile-nav-logo {
      display: inline-flex;
      align-items: center;
      background: transparent;
      padding: 0;
      border-radius: 0;
      text-decoration: none !important;
    }

    .mobile-nav-logo img {
      max-height: 64px;
      max-width: 150px;
      width: auto;
      height: auto;
      display: block;
      filter: none;
    }

    .mobile-nav-close {
      width: 40px;
      height: 40px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.25s ease, transform 0.25s ease;
    }

    .mobile-nav-close:hover {
      background: rgba(255, 85, 40, 0.25);
      transform: rotate(90deg);
    }

    .navmenu ul {
      display: block !important;
      position: static !important;
      inset: auto !important;
      margin: 0 !important;
      padding: 12px 0 !important;
      background: transparent !important;
      border: none !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      overflow-y: auto;
      flex: 1;
      list-style: none;
    }

    .navmenu > .mobile-nav-panel > ul > li {
      opacity: 0;
      transform: translateX(24px);
    }

    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li {
      animation: mobileNavItemIn 0.45s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }

    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(1) { animation-delay: 0.06s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(2) { animation-delay: 0.1s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(3) { animation-delay: 0.14s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(4) { animation-delay: 0.18s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(5) { animation-delay: 0.22s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(6) { animation-delay: 0.26s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(7) { animation-delay: 0.3s; }
    .mobile-nav-active .navmenu > .mobile-nav-panel > ul > li:nth-child(8) { animation-delay: 0.34s; }

    @keyframes mobileNavItemIn {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .navmenu a,
    .navmenu a:focus {
      color: #ffffff !important;
      padding: 14px 22px !important;
      font-size: 16px !important;
      font-weight: 700 !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.07);
      transition: background 0.25s ease, color 0.25s ease, padding-left 0.25s ease;
    }

    .navmenu a:hover,
    .navmenu .active,
    .navmenu .active:focus {
      color: #FF5528 !important;
      background: rgba(255, 255, 255, 0.05);
      padding-left: 28px !important;
    }

    .navmenu a i.toggle-dropdown {
      width: 28px !important;
      height: 28px !important;
      min-width: 28px !important;
      min-height: 28px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      flex-shrink: 0 !important;
      margin-left: auto !important;
      margin-top: 0 !important;
      padding: 0 !important;
      line-height: 1 !important;
      font-size: 14px !important;
      background: rgba(255, 255, 255, 0.12) !important;
      color: #fff !important;
      border-radius: 6px !important;
      transition: transform 0.3s ease, background 0.3s ease !important;
    }

    .navmenu a i.toggle-dropdown::before {
      line-height: 1 !important;
      display: block !important;
    }

    .navmenu .dropdown.active > a i.toggle-dropdown {
      transform: rotate(180deg);
      background: #FF5528 !important;
    }

    .navmenu .dropdown ul {
      background: rgba(0, 0, 0, 0.2) !important;
      margin: 0 !important;
      padding: 0 !important;
      border: none !important;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .navmenu .dropdown ul.dropdown-active,
    .navmenu .dropdown > .dropdown-active {
      max-height: 320px;
      display: block !important;
    }

    .navmenu .dropdown ul a {
      padding: 12px 22px 12px 36px !important;
      font-size: 14px !important;
      color: rgba(255, 255, 255, 0.9) !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .navmenu .dropdown ul a:hover {
      color: #FF5528 !important;
      background: rgba(255, 255, 255, 0.04);
    }

    .mobile-nav-footer {
      padding: 20px 22px 28px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      flex-shrink: 0;
      background: rgba(0, 0, 0, 0.15);
    }

    .mobile-nav-cta {
      display: block;
      width: 100%;
      text-align: center;
      background: #FF5528;
      color: #fff !important;
      font-weight: 700;
      font-size: 15px;
      padding: 14px 20px;
      border-radius: 50px;
      text-decoration: none !important;
      transition: background 0.25s ease, transform 0.25s ease;
      margin-bottom: 14px;
    }

    .mobile-nav-cta:hover {
      background: #e04a22;
      transform: translateY(-1px);
      color: #fff !important;
    }

    .mobile-nav-contact {
      margin: 0;
      text-align: center;
      font-size: 14px;
      color: rgba(255, 255, 255, 0.85);
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .mobile-nav-contact .mobile-nav-wa {
      margin: 0;
    }

    .mobile-nav-contact a {
      color: #fff !important;
      text-decoration: none !important;
      font-weight: 600;
    }

    .mobile-nav-contact i {
      color: #25D366;
      margin-right: 6px;
    }

    .mobile-nav-active {
      overflow: hidden;
    }

    /* Header is position:fixed + backdrop-filter after scroll, which
       becomes the containing block and clips the slide-in menu. */
    body.mobile-nav-active #header {
      overflow: visible !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
      transform: none !important;
      filter: none !important;
      z-index: 10050 !important;
    }

    body.mobile-nav-active .mobile-nav-overlay {
      z-index: 10051;
    }

    body.mobile-nav-active .navmenu .mobile-nav-panel {
      z-index: 10052;
      top: 0 !important;
      height: 100dvh !important;
    }

    /* Override legacy main.css full-screen nav */
    .mobile-nav-active .navmenu {
      position: static !important;
      inset: auto !important;
      background: transparent !important;
      overflow: visible !important;
    }

    .mobile-nav-active .mobile-nav-toggle {
      position: static !important;
      top: auto !important;
      right: auto !important;
      margin-right: 0 !important;
      z-index: auto !important;
    }

  }

  @media (min-width: 1200px) {
    .mobile-nav-overlay,
    .mobile-nav-top,
    .mobile-nav-footer {
      display: none !important;
    }

    .navmenu .mobile-nav-panel {
      display: contents;
    }
  }

  @media (min-width: 300px) and (max-width: 768px) {
    #header .logo img {
      max-height: 58px;
      max-width: 108px;
      margin: 4px 0;
    }

    #header .header-actions .btn-getstarted {
      padding: 5px 10px;
      font-size: 11px;
    }

    .mobile-break {
      display: none;
    }

    .mobile-break br {
      display: none;
    }
  }

  /* Tablet + mobile contact bar: number + email centered on one line */
  @media (max-width: 991.98px) {
    #top-header {
      padding: 6px 8px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 0;
    }

    #top-header .container-fluid {
      padding-left: 4px;
      padding-right: 4px;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    #top-header .contact-info {
      display: flex;
      flex-wrap: nowrap;
      justify-content: center;
      align-items: center;
      gap: 6px;
      width: auto;
      max-width: 100%;
      margin: 0 auto;
    }

    #top-header .contact-chip {
      flex: 0 1 auto;
      width: auto;
      min-width: 0;
      max-width: 100%;
      justify-content: center;
      padding: 7px 14px;
      font-size: 0.78rem;
      gap: 5px;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.08);
    }

    #top-header .contact-chip i {
      font-size: 0.92rem;
    }

    #top-header .contact-chip .chip-value {
      overflow: hidden;
      text-overflow: ellipsis;
    }

    #top-header .chip-value-us-full {
      display: none;
    }

    #top-header .chip-value-us-short {
      display: inline;
    }
  }

  @media (max-width: 439px) {
    #top-header {
      padding: 5px 4px;
    }

    #top-header .contact-info {
      gap: 4px;
    }

    #top-header .contact-chip {
      font-size: 0.68rem;
      padding: 6px 10px;
      gap: 4px;
    }

    #top-header .contact-chip i {
      font-size: 0.85rem;
    }

    #header .logo img {
      max-height: 58px;
      max-width: 112px;
      margin: 4px 0;
    }
  }

  @media (max-width: 360px) {
    #top-header .contact-chip {
      font-size: 0.62rem;
      padding: 5px 8px;
    }
  }

  @media (min-width: 992px) {
    #top-header .contact-info {
      flex-wrap: nowrap;
      gap: 12px;
    }

    #top-header .contact-chip {
      font-size: 0.9rem;
      padding: 7px 16px;
    }
  }

  @media (min-width: 1200px) {
    #top-header .contact-info {
      gap: 15px;
    }

    #top-header .contact-chip {
      font-size: 0.95rem;
    }

    #header .container-fluid.container-xl {
      display: flex;
      align-items: center;
    }

    #header .logo {
      order: 1;
      margin-right: 0;
    }

    #header .logo img {
      max-height: 82px;
      max-width: 200px;
      margin: 8px 0 4px;
    }

    #header .navmenu {
      order: 2;
      margin-left: auto;
      margin-right: 12px;
      width: auto;
      height: auto;
      overflow: visible;
    }

    #header .header-actions {
      order: 3;
      flex-shrink: 0;
    }

    #header .mobile-nav-toggle {
      display: none !important;
    }

    #header .navmenu a,
    #header .navmenu a:focus {
      font-weight: 700 !important;
      color: #122F2A;
    }

    #header .navmenu .dropdown ul a {
      font-weight: 600 !important;
    }
  }

  /* Header sits on the hero (desktop + mobile) instead of a separate bar */
  body:has(#hero) #top-header {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1002;
    background: #122F2A;
    border-bottom: none;
    box-shadow: 0 2px 12px rgba(18, 47, 42, 0.12);
    backdrop-filter: none;
  }

  body:has(#hero) #header {
    position: absolute !important;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1001;
    background: transparent !important;
    box-shadow: none !important;
  }

  @media (min-width: 1200px) {
    body:has(#hero) #header {
      top: 58px;
      padding-top: 8px;
    }
  }

  @media (max-width: 1199.98px) and (min-width: 992px) {
    body:has(#hero) #header {
      top: 52px;
      padding-top: 6px;
    }
  }

  /* Keep logo just below the single-row contact bar on mobile */
  @media (max-width: 991.98px) {
    body:has(#hero) #header {
      top: 48px;
      padding-top: 4px;
    }
  }

  @media (max-width: 439px) {
    body:has(#hero) #header {
      top: 44px;
    }
  }

  @media (max-width: 360px) {
    body:has(#hero) #header {
      top: 42px;
    }
  }

  body.scrolled:has(#hero) #top-header {
    opacity: 0;
    pointer-events: none;
    transform: translateY(-100%);
    transition: opacity 0.25s ease, transform 0.25s ease;
  }

  body.scrolled:has(#hero) #header {
    position: fixed !important;
    top: 0 !important;
    padding-top: 4px;
    background: rgba(255, 255, 255, 0.96) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 8px 24px rgba(18, 47, 42, 0.08) !important;
  }
</style>
