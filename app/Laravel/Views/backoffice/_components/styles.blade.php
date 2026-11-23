  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

  <style>
      :root {
          --header-height: 64px;
          --sidebar-width: 272px;
          --sidebar-collapsed-width: 80px;

          --page-bg: #eaf0ef;
          --ink: #0f2a28;
          --ink-muted: #5b7371;

          --accent: #14b8a6;
          --accent-soft: rgba(20, 184, 166, .30);

          --hd-bg: #0f3d3a;
          --hd-border: #17524e;
          --hd-text: #d5eeea;
          --hd-muted: #8fb5b0;
          --hd-hover: rgba(255, 255, 255, .08);
          --hd-field: rgba(255, 255, 255, .07);

          --sb-bg: #0a2b29;
          --sb-border: #123f3c;
          --sb-text: #b9d6d2;
          --sb-muted: #6f9792;
          --sb-hover: rgba(255, 255, 255, .06);
          --sb-active: rgba(20, 184, 166, .18);
          --sb-active-text: #ffffff;
          --sb-accent: #2dd4bf;
          --sb-card: rgba(255, 255, 255, .05);

          --ease: cubic-bezier(.4, 0, .2, 1);
      }

      body {
          background-color: var(--page-bg);
          color: var(--ink);
      }

      .top-header {
          position: fixed;
          inset: 0 0 auto 0;
          height: var(--header-height);
          background: var(--hd-bg);
          border-bottom: 1px solid var(--hd-border);
          box-shadow: 0 2px 10px rgba(5, 30, 28, .25);
          z-index: 1030;
      }

      .icon-btn {
          width: 40px;
          height: 40px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          border: 0;
          border-radius: .6rem;
          background: transparent;
          color: var(--hd-text);
          font-size: 1.2rem;
          position: relative;
          transition: background-color .2s var(--ease), color .2s var(--ease);
      }

      .icon-btn:hover,
      .icon-btn:focus-visible {
          background: var(--hd-hover);
          color: #fff;
          outline: 0;
      }

      .brand-mark {
          width: 34px;
          height: 34px;
          border-radius: .6rem;
          background: var(--accent);
          color: #04201e;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          font-size: 1rem;
          box-shadow: 0 2px 8px rgba(20, 184, 166, .35);
      }

      .brand-name {
          font-size: 1.25rem;
          letter-spacing: .03em;
          color: #fff;
      }

      .header-search {
          max-width: 420px;
      }

      .header-search .form-control,
      .header-search .input-group-text {
          background: var(--hd-field);
          border-color: var(--hd-border);
          color: var(--hd-text);
      }

      .header-search .input-group-text {
          color: var(--hd-muted);
      }

      .header-search .form-control::placeholder {
          color: var(--hd-muted);
      }

      .header-search .form-control:focus {
          background: rgba(255, 255, 255, .12);
          border-color: var(--accent);
          color: #fff;
          box-shadow: 0 0 0 .2rem var(--accent-soft);
      }

      .header-dot {
          position: absolute;
          top: 9px;
          right: 10px;
          width: 9px;
          height: 9px;
          border-radius: 50%;
          background: #f87171;
          border: 2px solid var(--hd-bg);
      }

      .profile-toggle img {
          border-color: rgba(255, 255, 255, .22) !important;
          transition: transform .15s ease, box-shadow .15s ease;
      }

      .profile-toggle:hover img,
      .profile-toggle[aria-expanded="true"] img {
          transform: scale(1.06);
          box-shadow: 0 0 0 3px var(--accent-soft) !important;
      }

      .header-menu {
          min-width: 240px;
          border-radius: .75rem;
          font-size: 14px;
          background-color: var(--hd-bg);
          border: 1px solid var(--hd-border) !important;
          box-shadow: 0 12px 28px rgba(5, 30, 28, .35) !important;
          margin-top: .6rem !important;
          color: var(--hd-text);
      }

      .header-menu .fw-semibold {
          color: #fff;
      }

      .header-menu .text-muted {
          color: var(--hd-muted) !important;
      }

      .header-menu .dropdown-divider {
          border-top-color: var(--hd-border);
      }

      .header-menu .dropdown-item {
          padding: .5rem .75rem;
          border-radius: .5rem;
          color: var(--hd-text);
      }

      .header-menu .dropdown-item i {
          width: 1.25rem;
          text-align: center;
      }

      .header-menu .dropdown-item:hover,
      .header-menu .dropdown-item:focus {
          background: var(--hd-hover);
          color: #fff;
      }

      .header-menu .dropdown-item.text-danger {
          color: #fca5a5 !important;
      }

      .header-menu .dropdown-item.text-danger:hover {
          background: rgba(248, 113, 113, .15);
      }

      .wrapper {
          display: flex;
          min-height: 100vh;
          padding-top: var(--header-height);
      }

      .sidebar {
          position: fixed;
          top: var(--header-height);
          left: 0;
          bottom: 0;
          width: min(var(--sidebar-width), 85vw);
          background: var(--sb-bg);
          border-right: 1px solid var(--sb-border);
          display: flex;
          flex-direction: column;
          overflow-x: hidden;
          overflow-y: auto;
          overscroll-behavior: contain;
          scrollbar-width: thin;
          scrollbar-color: #1d514d transparent;
          transform: translateX(-100%);
          transition: transform .3s var(--ease), width .3s var(--ease);
          z-index: 1025;
      }

      html.sidebar-open .sidebar {
          transform: translateX(0);
          box-shadow: 10px 0 30px rgba(5, 30, 28, .3);
      }

      .sidebar-backdrop {
          position: fixed;
          inset: var(--header-height) 0 0 0;
          background: rgba(5, 30, 28, .55);
          opacity: 0;
          visibility: hidden;
          transition: opacity .3s var(--ease), visibility .3s;
          z-index: 1020;
      }

      html.sidebar-open .sidebar-backdrop {
          opacity: 1;
          visibility: visible;
      }

      html.sidebar-open body {
          overflow: hidden;
      }

      .main-content {
          flex: 1;
          min-width: 0;
          padding: 24px 20px;
          margin-left: 0;
          transition: margin-left .3s var(--ease);
      }

      .sidebar-nav {
          padding: .75rem;
          display: flex;
          flex-direction: column;
          gap: 2px;
      }

      .sidebar-section-title {
          font-size: .68rem;
          font-weight: 600;
          letter-spacing: .09em;
          text-transform: uppercase;
          color: var(--sb-muted);
          padding: 1rem .75rem .4rem;
          white-space: nowrap;
      }

      .sidebar .nav-link {
          position: relative;
          display: flex;
          align-items: center;
          gap: .75rem;
          padding: .65rem .75rem;
          border-radius: .6rem;
          color: var(--sb-text);
          font-size: .92rem;
          white-space: nowrap;
          transition: background-color .2s var(--ease), color .2s var(--ease);
      }

      .sidebar .nav-link .nav-icon {
          flex: 0 0 22px;
          font-size: 1.1rem;
          text-align: center;
          line-height: 1;
          color: var(--sb-muted);
          transition: color .2s var(--ease);
      }

      .sidebar .nav-link .nav-label {
          flex: 1;
          overflow: hidden;
          text-overflow: ellipsis;
      }

      .sidebar .nav-link:hover {
          background: var(--sb-hover);
          color: #fff;
      }

      .sidebar .nav-link:hover .nav-icon {
          color: var(--sb-text);
      }

      .sidebar .nav-link.active {
          background: var(--sb-active);
          color: var(--sb-active-text);
          font-weight: 600;
      }

      .sidebar .nav-link.active .nav-icon {
          color: var(--sb-accent);
      }

      .sidebar .nav-link.active::before {
          content: "";
          position: absolute;
          left: -.75rem;
          top: 20%;
          bottom: 20%;
          width: 4px;
          border-radius: 0 4px 4px 0;
          background: var(--sb-accent);
      }

      .sidebar .nav-link:focus-visible,
      .sidebar-collapse-btn:focus-visible,
      .icon-btn:focus-visible {
          outline: 2px solid var(--sb-accent);
          outline-offset: -2px;
      }

      .notification-badge {
          background: #f87171;
          color: #2a0a0a;
          min-width: 22px;
          padding: .15rem .45rem;
          border-radius: 9999px;
          font-size: .7rem;
          font-weight: 700;
          text-align: center;
          line-height: 1.2;
      }

      .sidebar-extra {
          margin: auto .75rem .75rem;
          padding: .9rem;
          background: var(--sb-card);
          border: 1px solid var(--sb-border);
          border-radius: .75rem;
      }

      .sidebar-extra h6 {
          font-size: .7rem;
          letter-spacing: .09em;
          text-transform: uppercase;
          color: var(--sb-muted);
          margin-bottom: .75rem;
      }

      .sidebar-extra small {
          color: var(--sb-text);
      }

      .sidebar-extra small.text-muted {
          color: var(--sb-muted) !important;
      }

      .activity-item {
          display: flex;
          align-items: center;
          gap: .65rem;
      }

      .activity-item+.activity-item {
          margin-top: .75rem;
      }

      .activity-icon {
          width: 32px;
          height: 32px;
          flex: 0 0 32px;
          border-radius: .5rem;
          background: var(--sb-active);
          display: inline-flex;
          align-items: center;
          justify-content: center;
          color: var(--sb-accent);
      }

      .sidebar-footer {
          display: none;
          border-top: 1px solid var(--sb-border);
          padding: .75rem;
      }

      .sidebar-collapse-btn {
          width: 100%;
          display: flex;
          align-items: center;
          gap: .75rem;
          padding: .55rem .75rem;
          border: 0;
          border-radius: .6rem;
          background: transparent;
          color: var(--sb-muted);
          font-size: .88rem;
          white-space: nowrap;
          transition: background-color .2s var(--ease), color .2s var(--ease);
      }

      .sidebar-collapse-btn:hover {
          background: var(--sb-hover);
          color: #fff;
      }

      .sidebar-collapse-btn i {
          flex: 0 0 22px;
          text-align: center;
          transition: transform .3s var(--ease);
      }

      @media (min-width: 992px) {
          .sidebar {
              width: var(--sidebar-width);
              transform: none;
          }

          html.sidebar-open .sidebar {
              box-shadow: none;
          }

          .sidebar-backdrop {
              display: none;
          }

          .main-content {
              margin-left: var(--sidebar-width);
              padding: 28px 32px;
          }

          .sidebar-footer {
              display: block;
          }

          html.sidebar-collapsed .sidebar {
              width: var(--sidebar-collapsed-width);
          }

          html.sidebar-collapsed .main-content {
              margin-left: var(--sidebar-collapsed-width);
          }

          html.sidebar-collapsed .sidebar .nav-label,
          html.sidebar-collapsed .sidebar-section-title,
          html.sidebar-collapsed .sidebar-extra,
          html.sidebar-collapsed .sidebar-collapse-btn span {
              display: none;
          }

          html.sidebar-collapsed .sidebar .nav-link,
          html.sidebar-collapsed .sidebar-collapse-btn {
              justify-content: center;
              padding-left: 0;
              padding-right: 0;
          }

          html.sidebar-collapsed .sidebar .notification-badge {
              position: absolute;
              top: 6px;
              right: 14px;
              min-width: 0;
              width: 10px;
              height: 10px;
              padding: 0;
              font-size: 0;
              border: 2px solid var(--sb-bg);
          }

          html.sidebar-collapsed .sidebar-collapse-btn i {
              transform: rotate(180deg);
          }

          html.no-transition .sidebar,
          html.no-transition .main-content {
              transition: none !important;
          }
      }

      @media (prefers-reduced-motion: reduce) {

          .sidebar,
          .main-content,
          .sidebar-backdrop {
              transition: none;
          }
      }

      .redaction-35-regular {
          font-family: "Redaction 35", serif;
          font-weight: 400;
          font-style: normal;
      }

      .redaction-35-bold {
          font-family: "Redaction 35", serif;
          font-weight: 700;
          font-style: normal;
      }

      .redaction-35-regular-italic {
          font-family: "Redaction 35", serif;
          font-weight: 400;
          font-style: italic;
      }

      .archivo-black-regular {
          font-family: "Archivo Black", sans-serif;
          font-weight: 400;
          font-style: normal;
      }

      .fjalla-one-regular {
          font-family: "Fjalla One", sans-serif;
          font-weight: 400;
          font-style: normal;
      }

      .anton-regular {
          font-family: "Anton", sans-serif;
          font-weight: 400;
          font-style: normal;
      }
  </style>
