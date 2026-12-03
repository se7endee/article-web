  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600&display=swap"
      rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <style>
      :root {
          --header-height: 60px;
          --sidebar-width: 264px;
          --sidebar-collapsed-width: 72px;

          --page-bg: #f4f1ea;
          --surface: #faf8f4;
          --surface-alt: #efebe2;
          --ink: #1c1b19;
          --ink-soft: #5f5c55;
          --ink-faint: #8a867b;
          --rule: #dcd7cc;
          --accent: #9b2f1d;
          --accent-dark: #7b2314;
          --accent-tint: rgba(155, 47, 29, .08);
          --focus: rgba(28, 27, 25, .12);

          --serif: "Source Serif 4", Georgia, "Times New Roman", serif;
          --sans: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
          --ease: cubic-bezier(.4, 0, .2, 1);
      }

      body {
          background-color: var(--page-bg);
          color: var(--ink);
          font-family: var(--sans);
          font-size: 14.5px;
          -webkit-font-smoothing: antialiased;
      }

      .top-header {
          position: fixed;
          inset: 0 0 auto 0;
          height: var(--header-height);
          background: var(--surface);
          border-bottom: 1px solid var(--rule);
          z-index: 1030;
      }

      .icon-btn {
          width: 38px;
          height: 38px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          border: 0;
          border-radius: 4px;
          background: transparent;
          color: var(--ink);
          font-size: 1.3rem;
          position: relative;
          transition: background-color .15s var(--ease);
      }

      .icon-btn:hover {
          background: var(--surface-alt);
      }

      .brand-name {
          font-family: var(--serif);
          font-weight: 600;
          font-size: 1.2rem;
          letter-spacing: -.01em;
          color: var(--ink);
      }

      .image-dropzone {
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          gap: .25rem;
          padding: 2rem 1rem;
          border: 1.5px dashed #c9c3b6;
          border-radius: 3px;
          background: #fff;
          text-align: center;
          cursor: pointer;
          transition: border-color .15s var(--ease), background-color .15s var(--ease);
      }

      .image-dropzone:hover,
      .image-dropzone:focus-visible,
      .image-dropzone.is-dragover {
          border-color: var(--ink);
          background: var(--surface-alt);
          outline: none;
      }

      .image-dropzone.is-invalid {
          border-color: var(--accent);
          background: var(--accent-tint);
      }

      .image-dropzone .dz-icon {
          font-size: 1.8rem;
          line-height: 1;
          color: var(--ink-faint);
      }

      .image-dropzone .dz-title {
          font-weight: 500;
          color: var(--ink);
      }

      .image-dropzone .dz-hint {
          font-size: .8rem;
          color: var(--ink-soft);
      }

      .image-preview {
          border: 1px solid var(--rule);
          border-radius: 3px;
          background: var(--surface);
          overflow: hidden;
      }

      .image-preview-frame {
          aspect-ratio: 16 / 9;
          max-height: 320px;
          width: 100%;
          background:
              repeating-conic-gradient(#ece8de 0% 25%, #f7f4ed 0% 50%) 50% / 16px 16px;
          display: flex;
          align-items: center;
          justify-content: center;
      }

      .image-preview-frame img {
          width: 100%;
          height: 100%;
          object-fit: cover;
          display: block;
      }

      .image-preview-bar {
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 1rem;
          padding: .75rem 1rem;
          border-top: 1px solid var(--rule);
      }

      .image-preview-name {
          font-weight: 500;
          font-size: .9rem;
          white-space: nowrap;
          overflow: hidden;
          text-overflow: ellipsis;
      }

      .image-preview-meta {
          font-size: .8rem;
          color: var(--ink-soft);
      }

      .btn-remove-image {
          flex: 0 0 auto;
          display: inline-flex;
          align-items: center;
          gap: .4rem;
          padding: .4rem .8rem;
          border: 1px solid #c9c3b6;
          border-radius: 3px;
          background: transparent;
          color: var(--ink);
          font-size: .82rem;
          font-weight: 500;
          transition: all .15s var(--ease);
      }

      .btn-remove-image:hover,
      .btn-remove-image:focus-visible {
          border-color: var(--accent);
          background: var(--accent-tint);
          color: var(--accent);
      }

      .header-search {
          max-width: 420px;
      }

      .header-search .form-control,
      .header-search .input-group-text {
          background: #fff;
          border-color: #c9c3b6;
          color: var(--ink);
          border-radius: 3px;
      }

      .header-search .input-group-text {
          color: var(--ink-faint);
      }

      .header-search .form-control:focus {
          border-color: var(--ink);
          box-shadow: 0 0 0 3px var(--focus);
      }

      .header-dot {
          position: absolute;
          top: 8px;
          right: 9px;
          width: 8px;
          height: 8px;
          border-radius: 50%;
          background: var(--accent);
          border: 2px solid var(--surface);
      }

      .profile-toggle img {
          border: 1px solid var(--rule);
          object-fit: cover;
          transition: box-shadow .15s ease;
      }

      .profile-toggle:hover img,
      .profile-toggle[aria-expanded="true"] img {
          box-shadow: 0 0 0 3px var(--focus);
      }

      .header-menu {
          min-width: 240px;
          border-radius: 4px;
          font-size: 14px;
          background: var(--surface);
          border: 1px solid var(--rule) !important;
          box-shadow: 0 8px 24px rgba(28, 27, 25, .12) !important;
          margin-top: .5rem !important;
          color: var(--ink);
      }

      .header-menu .text-muted {
          color: var(--ink-soft) !important;
      }

      .header-menu .dropdown-divider {
          border-top-color: var(--rule);
      }

      .header-menu .dropdown-item {
          padding: .5rem .75rem;
          border-radius: 3px;
          color: var(--ink);
      }

      .header-menu .dropdown-item i {
          width: 1.25rem;
          text-align: center;
          color: var(--ink-soft);
      }

      .header-menu .dropdown-item:hover,
      .header-menu .dropdown-item:focus {
          background: var(--surface-alt);
          color: var(--ink);
      }

      .header-menu .dropdown-item.text-danger,
      .header-menu .dropdown-item.text-danger i {
          color: var(--accent) !important;
      }

      .header-menu .dropdown-item.text-danger:hover {
          background: var(--accent-tint);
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
          background: var(--surface);
          border-right: 1px solid var(--rule);
          display: flex;
          flex-direction: column;
          overflow-x: hidden;
          overflow-y: auto;
          overscroll-behavior: contain;
          scrollbar-width: thin;
          scrollbar-color: var(--rule) transparent;
          transform: translateX(-100%);
          transition: transform .3s var(--ease), width .3s var(--ease);
          z-index: 1025;
      }

      html.sidebar-open .sidebar {
          transform: translateX(0);
          box-shadow: 8px 0 24px rgba(28, 27, 25, .12);
      }

      .sidebar-backdrop {
          position: fixed;
          inset: var(--header-height) 0 0 0;
          background: rgba(28, 27, 25, .4);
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
          gap: 1px;
      }

      .sidebar-section-title {
          font-size: .68rem;
          font-weight: 600;
          letter-spacing: .12em;
          text-transform: uppercase;
          color: var(--ink-faint);
          padding: 1.25rem .75rem .4rem;
          white-space: nowrap;
      }

      .sidebar-section-title:first-child {
          padding-top: .5rem;
      }

      .sidebar .nav-link {
          position: relative;
          display: flex;
          align-items: center;
          gap: .75rem;
          padding: .55rem .75rem;
          border-radius: 3px;
          color: var(--ink-soft);
          font-size: .9rem;
          font-weight: 500;
          white-space: nowrap;
          transition: background-color .15s var(--ease), color .15s var(--ease);
      }

      .sidebar .nav-link .nav-icon {
          flex: 0 0 20px;
          font-size: 1.05rem;
          text-align: center;
          line-height: 1;
          color: var(--ink-faint);
          transition: color .15s var(--ease);
      }

      .sidebar .nav-link .nav-label {
          flex: 1;
          overflow: hidden;
          text-overflow: ellipsis;
      }

      .sidebar .nav-link:hover {
          background: var(--surface-alt);
          color: var(--ink);
      }

      .sidebar .nav-link:hover .nav-icon {
          color: var(--ink);
      }

      .sidebar .nav-link.active {
          background: var(--surface-alt);
          color: var(--ink);
          font-weight: 600;
      }

      .sidebar .nav-link.active .nav-icon {
          color: var(--accent);
      }

      .sidebar .nav-link.active::before {
          content: "";
          position: absolute;
          left: -.75rem;
          top: 15%;
          bottom: 15%;
          width: 3px;
          background: var(--accent);
      }

      .sidebar .nav-link:focus-visible,
      .sidebar-collapse-btn:focus-visible,
      .icon-btn:focus-visible {
          outline: 2px solid var(--ink);
          outline-offset: -2px;
      }

      .notification-badge {
          background: var(--accent);
          color: #fff;
          min-width: 20px;
          padding: .1rem .4rem;
          border-radius: 3px;
          font-size: .68rem;
          font-weight: 600;
          text-align: center;
          line-height: 1.3;
      }

      .sidebar-extra {
          margin: auto .75rem .75rem;
          padding: .9rem;
          background: var(--surface-alt);
          border: 1px solid var(--rule);
          border-radius: 3px;
      }

      .sidebar-extra h6 {
          font-size: .68rem;
          letter-spacing: .12em;
          text-transform: uppercase;
          color: var(--ink-faint);
          margin-bottom: .75rem;
      }

      .sidebar-extra small {
          color: var(--ink-soft);
      }

      .sidebar-extra small.text-muted {
          color: var(--ink-faint) !important;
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
          width: 30px;
          height: 30px;
          flex: 0 0 30px;
          border-radius: 3px;
          background: var(--accent-tint);
          display: inline-flex;
          align-items: center;
          justify-content: center;
          color: var(--accent);
      }

      .sidebar-footer {
          display: none;
          border-top: 1px solid var(--rule);
          padding: .75rem;
      }

      .sidebar-collapse-btn {
          width: 100%;
          display: flex;
          align-items: center;
          gap: .75rem;
          padding: .5rem .75rem;
          border: 0;
          border-radius: 3px;
          background: transparent;
          color: var(--ink-faint);
          font-size: .85rem;
          white-space: nowrap;
          transition: background-color .15s var(--ease), color .15s var(--ease);
      }

      .sidebar-collapse-btn:hover {
          background: var(--surface-alt);
          color: var(--ink);
      }

      .sidebar-collapse-btn i {
          flex: 0 0 20px;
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
              padding: 32px 40px;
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
              width: 9px;
              height: 9px;
              padding: 0;
              font-size: 0;
              border-radius: 50%;
              border: 2px solid var(--surface);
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


      .page-head {
          display: flex;
          align-items: flex-end;
          justify-content: space-between;
          gap: 1rem;
          flex-wrap: wrap;
          padding-bottom: 1.25rem;
          border-bottom: 2px solid var(--ink);
          margin-bottom: 1.75rem;
      }

      .page-title {
          font-family: var(--serif);
          font-weight: 600;
          font-size: clamp(1.7rem, 3vw, 2.2rem);
          letter-spacing: -.02em;
          line-height: 1.1;
          margin: 0;
      }

      .page-date {
          color: var(--ink-soft);
          font-size: .875rem;
          margin: .35rem 0 0;
      }

      .btn-primary-ink {
          background: var(--ink);
          color: #fff;
          border: 0;
          border-radius: 3px;
          padding: .55rem 1rem;
          font-size: .875rem;
          font-weight: 500;
          text-decoration: none;
          transition: background .15s ease;
      }

      .btn-primary-ink-danger {
          background: rgb(172, 41, 18);
          color: #fff;
          border: 0;
          border-radius: 3px;
          padding: .55rem 1rem;
          font-size: .875rem;
          font-weight: 500;
          text-decoration: none;
          transition: background .15s ease;
      }

      .btn-primary-ink-danger:hover {
          background: var(--ink);
          color: #fff;
      }

      .btn-primary-ink:hover {
          background: var(--accent);
          color: #fff;
      }

      .figures {
          display: grid;
          grid-template-columns: repeat(4, 1fr);
          border: 1px solid var(--rule);
          background: var(--surface);
          margin-bottom: 2rem;
      }

      .figure {
          padding: 1.1rem 1.25rem;
          border-left: 1px solid var(--rule);
      }

      .figure:first-child {
          border-left: 0;
      }

      .figure-label {
          font-size: .72rem;
          font-weight: 600;
          letter-spacing: .1em;
          text-transform: uppercase;
          color: var(--ink-faint);
      }

      .figure-value {
          font-family: var(--serif);
          font-weight: 600;
          font-size: 2rem;
          line-height: 1.15;
          letter-spacing: -.02em;
          margin: .35rem 0 .15rem;
      }

      .figure-note {
          font-size: .8rem;
          color: var(--ink-soft);
      }

      @media (max-width: 991.98px) {
          .figures {
              grid-template-columns: repeat(2, 1fr);
          }

          .figure:nth-child(3) {
              border-left: 0;
          }

          .figure:nth-child(n+3) {
              border-top: 1px solid var(--rule);
          }
      }

      .block-head {
          display: flex;
          align-items: baseline;
          justify-content: space-between;
          padding-bottom: .6rem;
          border-bottom: 1px solid var(--ink);
          margin-bottom: .25rem;
      }

      .block-title {
          font-family: var(--serif);
          font-weight: 600;
          font-size: 1.2rem;
          letter-spacing: -.01em;
          margin: 0;
      }

      .block-link {
          font-size: .82rem;
          color: var(--accent);
          text-underline-offset: 3px;
      }

      .article-table {
          width: 100%;
          border-collapse: collapse;
      }

      .article-table th {
          font-size: .7rem;
          font-weight: 600;
          letter-spacing: .1em;
          text-transform: uppercase;
          color: var(--ink-faint);
          padding: .75rem .75rem .5rem 0;
          border-bottom: 1px solid var(--rule);
          white-space: nowrap;
      }

      .article-table td {
          padding: .85rem .75rem .85rem 0;
          border-bottom: 1px solid var(--rule);
          vertical-align: top;
      }

      .article-table tr:last-child td {
          border-bottom: 0;
      }

      .article-title {
          font-family: var(--serif);
          font-weight: 500;
          font-size: 1.02rem;
          line-height: 1.3;
          color: var(--ink);
          text-decoration: none;
      }

      .article-title:hover {
          color: var(--accent);
          text-decoration: underline;
          text-underline-offset: 3px;
      }

      .cell-muted {
          color: var(--ink-soft);
          font-size: .875rem;
          white-space: nowrap;
      }

      .status {
          display: inline-block;
          font-size: .7rem;
          font-weight: 600;
          letter-spacing: .06em;
          text-transform: uppercase;
          padding: .15rem .45rem;
          border: 1px solid var(--rule);
          border-radius: 2px;
          color: var(--ink-soft);
          white-space: nowrap;
      }

      .status-published {
          color: var(--ink);
          border-color: var(--ink);
      }

      .status-review {
          color: var(--accent);
          border-color: var(--accent);
      }

      .plain-list {
          list-style: none;
          margin: 0;
          padding: 0;
      }

      .plain-list li {
          padding: .85rem 0;
          border-bottom: 1px solid var(--rule);
      }

      .plain-list li:last-child {
          border-bottom: 0;
      }

      .list-title {
          font-family: var(--serif);
          font-weight: 500;
          line-height: 1.3;
          color: var(--ink);
          text-decoration: none;
          display: block;
      }

      a.list-title:hover {
          color: var(--accent);
      }

      .list-meta {
          font-size: .8rem;
          color: var(--ink-soft);
          margin-top: .2rem;
      }

      .activity-text {
          font-size: .9rem;
          line-height: 1.4;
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

  <style>
      .page {
          --paper: #faf8f4;
          --ink: #1c1b19;
          --ink-soft: #5f5c55;
          --ink-faint: #8d897c;
          --rule: #dcd7cc;
          --accent: #9b2f1d;
          --accent-dark: #7b2314;
          --panel: #20251f;
          --serif: "Source Serif 4", Georgia, "Times New Roman", serif;

          max-width: 960px;
          margin: 0 auto;
          color: var(--ink);
      }

      .min-w-0 {
          min-width: 0;
      }

      .breadcrumb {
          font-size: .82rem;
      }

      .breadcrumb a {
          color: var(--ink-soft);
          text-underline-offset: 3px;
      }

      .breadcrumb a:hover {
          color: var(--accent);
      }

      .breadcrumb-item.active {
          color: var(--ink);
      }

      .page-head {
          display: flex;
          align-items: flex-end;
          justify-content: space-between;
          flex-wrap: wrap;
          gap: 1rem;
          padding-bottom: 1.25rem;
          border-bottom: 2px solid var(--ink);
          margin-bottom: 1rem;
      }

      .form-row-ink {
          display: grid;
          grid-template-columns: 100px 1fr;
          gap: 1rem;
          padding: 1rem 0;
      }

      .form-label-ink {
          margin: 0;
          padding-top: .7rem;
          font-size: .72rem;
          font-weight: 600;
          letter-spacing: .1em;
          text-transform: uppercase;
          color: var(--ink-faint);
      }

      .form-field {
          min-width: 0;
      }

      .field-control {
          border: 1px solid #c9c3b6;
          border-radius: 3px;
          background: #fff;
          padding: .65rem .8rem;
          font-size: .95rem;
          color: var(--ink);
      }

      .page-kicker {
          margin: 0 0 .5rem;
          font-size: .72rem;
          font-weight: 600;
          letter-spacing: .14em;
          text-transform: uppercase;
          color: var(--accent);
      }

      .page-title {
          margin: 0;
          font-family: var(--serif);
          font-weight: 600;
          font-size: clamp(1.8rem, 3.5vw, 2.4rem);
          line-height: 1.1;
          letter-spacing: -.02em;
      }

      .page-sub {
          margin: 0 0 0;
          color: var(--ink-soft);
          font-size: .95rem;
      }

      .page-actions {
          display: flex;
          gap: .6rem;
      }

      .btn-primary-ink,
      .btn-outline-ink {
          display: inline-block;
          border-radius: 3px;
          padding: .55rem 1rem;
          font-size: .875rem;
          font-weight: 500;
          text-decoration: none;
          text-align: center;
          transition: background .15s ease, border-color .15s ease, color .15s ease;
      }

      .btn-primary-ink {
          background: var(--ink);
          border: 1px solid var(--ink);
          color: #fff;
      }

      .btn-primary-ink:hover,
      .btn-primary-ink:focus-visible {
          background: var(--accent);
          border-color: var(--accent);
          color: #fff;
      }

      .btn-outline-ink {
          background: transparent;
          border: 1px solid #c9c3b6;
          color: var(--ink);
      }

      .btn-outline-ink:hover,
      .btn-outline-ink:focus-visible {
          border-color: var(--ink);
          color: var(--ink);
      }

      .block-head {
          padding-bottom: .6rem;
          border-bottom: 1px solid var(--ink);
      }

      .block-title {
          margin: 0;
          font-family: var(--serif);
          font-weight: 600;
          font-size: 1.2rem;
          letter-spacing: -.01em;
      }

      .detail-list {
          margin: 0;
      }

      .detail-row {
          display: grid;
          grid-template-columns: 200px 1fr;
          gap: 1rem;
          padding: 1rem 0;
          border-bottom: 1px solid var(--rule);
      }

      .detail-row:last-child {
          border-bottom: 0;
      }

      .detail-row dt {
          font-size: .72rem;
          font-weight: 600;
          letter-spacing: .1em;
          text-transform: uppercase;
          color: var(--ink-faint);
          padding-top: .2rem;
      }

      .detail-row dd {
          margin: 0;
          color: var(--ink);
      }

      .sub {
          margin-top: 2px;
          font-size: .82rem;
          color: var(--ink-soft);
      }

      .page-user {
          display: flex;
          align-items: center;
          gap: 1.1rem;
          min-width: 0;
      }

      .avatar {
          width: 64px;
          height: 64px;
          flex: 0 0 64px;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          border-radius: 50%;
          background: var(--ink);
          color: #fff;
          font-family: var(--serif);
          font-size: 1.75rem;
          font-weight: 600;
      }

      @media (max-width: 575.98px) {
          .page-actions {
              width: 100%;
          }

          .page-actions a {
              flex: 1;
          }

          .detail-row {
              grid-template-columns: 1fr;
              gap: .15rem;
              padding: .85rem 0;
          }

          .avatar {
              width: 48px;
              height: 48px;
              flex-basis: 48px;
              font-size: 1.3rem;
          }
      }
  </style>
