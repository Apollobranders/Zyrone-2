<?php
// Template Name: Landing Page;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Zyrone – Solar Asset Platform</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Optional: Google Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --bg-body: #030617;
      --bg-section: #050b22;
      --bg-card: #060b24;
      --bg-card-soft: #071129;
      --primary: #3c82ff;
      --primary-soft: rgba(60,130,255,0.35);
      --accent: #55f0ff;
      --accent-soft: rgba(85,240,255,0.2);
      --text-main: #f9fbff;
      --text-muted: #9da7c2;
      --border-soft: rgba(255,255,255,0.1);
      --radius-lg: 24px;
      --radius-xl: 32px;
      --shadow-soft: 0 18px 45px rgba(0,0,0,0.65);
      --container-width: 1180px;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
      background: radial-gradient(circle at top, #172554 0, #020617 50%, #000 100%);
      color: var(--text-main);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    img {
      max-width: 100%;
      display: block;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    .page {
      min-height: 100vh;
      color: var(--text-main);
    }

    .container {
      width: 100%;
      max-width: var(--container-width);
      margin: 0 auto;
      padding-inline: 1.5rem;
    }

    /* --- NAVBAR --- */

    .navbar-wrap {
      position: sticky;
      top: 0;
      z-index: 40;
      backdrop-filter: blur(22px);
      background: linear-gradient(to bottom, rgba(3,6,23,0.98), rgba(3,6,23,0.85));
      border-bottom: 1px solid rgba(148,163,184,0.25);
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 2rem;
      padding-block: 1rem;
    }

    .nav-left {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .logo-badge {
      width: 34px;
      height: 34px;
      border-radius: 999px;
      background: radial-gradient(circle at 20% 0, #22d3ee, #1d4ed8);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 25px rgba(56,189,248,0.7);
      font-weight: 700;
      font-size: 0.95rem;
    }

    .logo-text-main {
      font-weight: 700;
      letter-spacing: 0.02em;
      font-size: 1.1rem;
    }

    .logo-text-sub {
      font-size: 0.65rem;
      color: var(--text-muted);
    }

    .nav-center {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 1.75rem;
      font-size: 0.85rem;
      color: var(--text-muted);
    }

    .nav-links a {
      position: relative;
      padding-block: 0.1rem;
    }

    .nav-links a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -0.25rem;
      width: 0;
      height: 2px;
      background: linear-gradient(to right, #38bdf8, #6366f1);
      border-radius: 999px;
      transition: width 0.18s ease-out;
    }

    .nav-links a:hover::after,
    .nav-links a.active::after {
      width: 100%;
    }

    .nav-links a.active {
      color: #e5edff;
      font-weight: 500;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .nav-login {
      font-size: 0.8rem;
      color: var(--text-muted);
      padding-inline: 0.5rem;
    }

    .btn {
      border-radius: 999px;
      border: 1px solid transparent;
      padding: 0.55rem 1.35rem;
      font-size: 0.8rem;
      font-weight: 500;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      transition: transform 0.1s ease-out, box-shadow 0.1s ease-out, background 0.14s ease-out, border-color 0.14s ease-out;
    }

    .btn-primary {
      background: radial-gradient(circle at 0% 0%, #38bdf8, #2563eb);
      box-shadow: 0 12px 25px rgba(37,99,235,0.6);
      color: white;
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 18px 35px rgba(37,99,235,0.8);
    }

    .btn-ghost {
      border-color: rgba(148,163,184,0.4);
      background: rgba(15,23,42,0.6);
      color: var(--text-muted);
    }

    .btn-ghost:hover {
      border-color: rgba(148,163,184,0.7);
      background: rgba(15,23,42,0.95);
    }

    .chip {
      font-size: 0.7rem;
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      border: 1px solid rgba(94,234,212,0.7);
      color: #a5f3fc;
      background: linear-gradient(to right, rgba(34,197,235,0.18), rgba(59,130,246,0.08));
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
    }

    /* --- HERO --- */

    .hero {
      padding: 3.4rem 0 3rem;
      background:
        radial-gradient(circle at 0 -10%, rgba(56,189,248,0.25), transparent 60%),
        radial-gradient(circle at 100% -10%, rgba(129,140,248,0.35), transparent 65%);
    }

    .hero-inner {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 1.1fr);
      gap: 2.75rem;
      align-items: center;
    }

    .hero-kicker {
      display: inline-flex;
      align-items: center;
      gap: 0.55rem;
      margin-bottom: 1rem;
    }

    .hero-kicker span:last-child {
      font-size: 0.7rem;
      color: #e5edff;
    }

    .hero-title {
      font-size: 2.35rem;
      font-weight: 700;
      letter-spacing: 0.01em;
      margin-bottom: 0.9rem;
    }

    .hero-title span {
      background: linear-gradient(to right, #38bdf8, #818cf8);
      -webkit-background-clip: text;
      color: transparent;
    }

    .hero-subtitle {
      font-size: 0.9rem;
      color: var(--text-muted);
      max-width: 32rem;
      margin-bottom: 1.4rem;
    }

    .hero-actions {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      margin-bottom: 1.75rem;
      flex-wrap: wrap;
    }

    .hero-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      font-size: 0.7rem;
      color: var(--text-muted);
    }

    .hero-meta-blob {
      padding: 0.35rem 0.75rem;
      border-radius: 999px;
      border: 1px solid rgba(148,163,184,0.45);
      background: rgba(15,23,42,0.8);
    }

    .hero-right {
      position: relative;
    }

    .hero-main-card {
      position: relative;
      border-radius: var(--radius-xl);
      overflow: hidden;
      background:
        linear-gradient(135deg, #0b1120, #020617 55%, #0b1120);
      border: 1px solid rgba(148,163,184,0.4);
      box-shadow: var(--shadow-soft);
      padding: 1.25rem 1.4rem;
      min-height: 260px;
    }

    .hero-main-card::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 8% 0, rgba(91, 206, 255, 0.25), transparent 50%),
        radial-gradient(circle at 90% 0, rgba(129, 140, 248, 0.25), transparent 55%);
      opacity: 0.9;
      pointer-events: none;
    }

    .hero-main-card-inner {
      position: relative;
      display: grid;
      grid-template-columns: 1.1fr 1fr;
      gap: 1.25rem;
    }

    .hero-card-left-title {
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.2rem;
    }

    .hero-card-left-sub {
      font-size: 0.7rem;
      color: var(--text-muted);
      margin-bottom: 0.75rem;
    }

    .hero-card-panel {
      padding: 0.6rem 0.7rem;
      border-radius: 16px;
      background: rgba(15,23,42,0.85);
      border: 1px solid rgba(148,163,184,0.4);
      font-size: 0.7rem;
      margin-bottom: 0.45rem;
    }

    .hero-card-stats {
      display: flex;
      justify-content: space-between;
      gap: 0.75rem;
      margin-top: 0.6rem;
    }

    .hero-stat {
      flex: 1;
      background: rgba(15,23,42,0.9);
      border-radius: 16px;
      padding: 0.55rem 0.6rem;
      border: 1px solid rgba(148,163,184,0.4);
      font-size: 0.65rem;
    }

    .hero-stat-label {
      color: var(--text-muted);
      margin-bottom: 0.1rem;
    }

    .hero-stat-value {
      font-size: 0.9rem;
      font-weight: 600;
    }

    .hero-card-right {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 0.75rem;
    }

    .hero-card-mini {
      padding: 0.55rem 0.65rem;
      border-radius: 16px;
      background: rgba(15,23,42,0.9);
      border: 1px solid rgba(148,163,184,0.4);
      font-size: 0.7rem;
    }

    .hero-floating-card {
      position: absolute;
      right: 0.4rem;
      bottom: -1.4rem;
      padding: 0.65rem 0.7rem;
      border-radius: 18px;
      background: radial-gradient(circle at 0 0, #22d3ee, #1d4ed8);
      color: white;
      font-size: 0.7rem;
      box-shadow: 0 16px 30px rgba(37,99,235,0.8);
      min-width: 150px;
    }

    .hero-floating-card p:first-child {
      font-size: 0.75rem;
      font-weight: 600;
      margin-bottom: 0.15rem;
    }

    /* --- Generic section helpers --- */

    section {
      padding-block: 3rem;
    }

    .section-heading {
      text-align: center;
      margin-bottom: 2rem;
    }

    .section-kicker {
      font-size: 0.7rem;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 0.15em;
      margin-bottom: 0.3rem;
    }

    .section-title {
      font-size: 1.4rem;
      font-weight: 600;
      margin-bottom: 0.25rem;
    }

    .section-subtitle {
      font-size: 0.8rem;
      color: var(--text-muted);
      max-width: 32rem;
      margin: 0.35rem auto 0;
    }

    .card {
      background: linear-gradient(145deg, var(--bg-card-soft), #020617);
      border-radius: var(--radius-lg);
      border: 1px solid var(--border-soft);
      padding: 1.2rem 1.25rem;
      box-shadow: 0 18px 40px rgba(15,23,42,0.9);
    }

    .card-soft {
      background: radial-gradient(circle at top, rgba(56,189,248,0.08), rgba(15,23,42,1));
    }

    .card-title {
      font-size: 0.9rem;
      font-weight: 600;
      margin-bottom: 0.3rem;
    }

    .card-sub {
      font-size: 0.75rem;
      color: var(--text-muted);
    }

    /* --- WHY ZYRONE --- */

    .why {
      padding-top: 1rem;
    }

    .why-inner {
      display: grid;
      grid-template-columns: minmax(0, 0.8fr) minmax(0, 1.2fr);
      gap: 1.8rem;
      align-items: center;
    }

    .why-label {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
    }

    .why-label span {
      color: var(--accent);
    }

    .why-card {
      max-width: 420px;
    }

    /* --- HOW IT WORKS (circular steps) --- */

    .how {
      padding-top: 1.5rem;
    }

    .how-inner {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1.8rem;
    }

    .how-circle {
      position: relative;
      width: 360px;
      max-width: 100%;
      aspect-ratio: 1 / 1;
      border-radius: 999px;
      border: 1px dashed rgba(148,163,184,0.45);
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle, rgba(56,189,248,0.1), transparent 60%);
    }

    .how-center {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: radial-gradient(circle at 0 0, #38bdf8, #4f46e5);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 0.75rem;
      padding: 1rem;
      box-shadow: 0 18px 35px rgba(37,99,235,0.9);
    }

    .how-step {
      position: absolute;
      width: 140px;
      border-radius: 16px;
      font-size: 0.7rem;
      padding: 0.6rem 0.65rem;
      background: rgba(15,23,42,0.98);
      border: 1px solid rgba(148,163,184,0.5);
      box-shadow: 0 12px 30px rgba(15,23,42,0.9);
    }

    .how-step h4 {
      font-size: 0.7rem;
      margin-bottom: 0.15rem;
      color: #e5edff;
    }

    .how-step span {
      font-size: 0.6rem;
      color: var(--text-muted);
    }

    .how-step.step1 { top: 6%; left: 50%; transform: translateX(-50%); }
    .how-step.step2 { right: -4%; top: 50%; transform: translateY(-50%); }
    .how-step.step3 { left: -4%; top: 50%; transform: translateY(-50%); }

    /* --- IMPACT SECTION (big stat banner) --- */

    .impact {
      padding-top: 2.5rem;
    }

    .impact-banner {
      border-radius: var(--radius-xl);
      padding: 1.6rem 1.7rem;
      background-image:
        radial-gradient(circle at top left, rgba(59,130,246,0.9), rgba(30,64,175,0.95)),
        url("https://via.placeholder.com/1180x360");
      background-size: cover;
      background-position: center;
      color: white;
      position: relative;
      overflow: hidden;
      box-shadow: var(--shadow-soft);
    }

    .impact-banner::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(15,23,42,0.55), rgba(15,23,42,0.1));
    }

    .impact-inner {
      position: relative;
      display: flex;
      flex-direction: column;
      gap: 1.4rem;
      z-index: 1;
    }

    .impact-title {
      font-size: 1.2rem;
      font-weight: 600;
      max-width: 18rem;
    }

    .impact-stats {
      display: flex;
      flex-wrap: wrap;
      gap: 1.4rem;
      font-size: 0.8rem;
    }

    .impact-stat {
      min-width: 120px;
    }

    .impact-stat span:first-child {
      display: block;
      font-size: 1.35rem;
      font-weight: 700;
      margin-bottom: 0.1rem;
    }

    .impact-stat span:last-child {
      opacity: 0.9;
      font-size: 0.7rem;
    }

    /* --- Transform Data cards --- */

    .transform-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0,1fr));
      gap: 1.25rem;
    }

    .transform-card {
      display: grid;
      grid-template-columns: 1.1fr 1.2fr;
      gap: 0.85rem;
      align-items: stretch;
    }

    .transform-card-visual {
      border-radius: 18px;
      background: radial-gradient(circle at top, rgba(56,189,248,0.35), rgba(15,23,42,1));
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0.5rem;
      border: 1px solid rgba(148,163,184,0.4);
    }

    .transform-pill {
      font-size: 0.6rem;
      color: var(--accent);
      margin-bottom: 0.35rem;
      text-transform: uppercase;
      letter-spacing: 0.14em;
    }

    /* --- CTA band wide --- */

    .cta-band {
      border-radius: var(--radius-xl);
      padding: 1.7rem 1.8rem;
      background-image:
        linear-gradient(to right, rgba(15,23,42,0.86), rgba(15,23,42,0.92)),
        url("https://via.placeholder.com/1180x340");
      background-size: cover;
      background-position: center;
      box-shadow: var(--shadow-soft);
    }

    .cta-band-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 2rem;
    }

    .cta-band-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
    }

    .cta-band-sub {
      font-size: 0.8rem;
      color: var(--text-muted);
      max-width: 20rem;
    }

    .cta-band-stats {
      display: flex;
      gap: 1.5rem;
      font-size: 0.75rem;
    }

    .cta-stat span:first-child {
      display: block;
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.1rem;
    }

    /* --- Qualitative value cards --- */

    .three-col {
      display: grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 1.25rem;
    }

    .value-card {
      font-size: 0.75rem;
    }

    .value-chip {
      width: 32px;
      height: 32px;
      border-radius: 999px;
      margin-bottom: 0.4rem;
      background: radial-gradient(circle, rgba(56,189,248,0.9), rgba(79,70,229,0.95));
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: 600;
    }

    /* --- Secure integrations --- */

    .integrations-inner {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0, 1.1fr);
      gap: 1.8rem;
      align-items: center;
    }

    .integration-list {
      font-size: 0.8rem;
      color: var(--text-muted);
    }

    .integration-list ul {
      list-style: none;
      margin-top: 0.65rem;
      display: grid;
      gap: 0.4rem;
    }

    .integration-list li::before {
      content: "•";
      color: var(--accent);
      margin-right: 0.4rem;
    }

    .integrations-map {
      width: 260px;
      max-width: 100%;
      margin-left: auto;
      border-radius: 50%;
      border: 1px dashed rgba(148,163,184,0.6);
      aspect-ratio: 1 / 1;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      background: radial-gradient(circle, rgba(56,189,248,0.1), transparent 60%);
    }

    .integrations-core {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: radial-gradient(circle, #1d4ed8, #0f172a);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 0.65rem;
      padding: 0.75rem;
      color: #e5edff;
      border: 1px solid rgba(148,163,184,0.7);
    }

    .integration-node {
      position: absolute;
      width: 60px;
      height: 60px;
      border-radius: 999px;
      background: rgba(15,23,42,0.97);
      border: 1px solid rgba(148,163,184,0.6);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.6rem;
      text-align: center;
      padding: 0.35rem;
    }

    .integration-node.n1 { top: 12%; left: 50%; transform: translateX(-50%); }
    .integration-node.n2 { right: 3%; top: 52%; transform: translateY(-50%); }
    .integration-node.n3 { left: 3%; top: 52%; transform: translateY(-50%); }
    .integration-node.n4 { bottom: 7%; left: 50%; transform: translateX(-50%); }

    /* --- Key features grid --- */

    .features-inner {
      display: grid;
      grid-template-columns: 1.6fr 0.9fr;
      gap: 1.25rem;
      align-items: flex-start;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 1rem;
    }

    .feature-card {
      font-size: 0.75rem;
      padding: 0.9rem 0.95rem;
    }

    .feature-card small {
      display: block;
      font-size: 0.65rem;
      color: var(--text-muted);
      margin-bottom: 0.25rem;
    }

    .feature-cta {
      padding: 1rem 1.1rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 100%;
      background-image:
        linear-gradient(145deg, rgba(15,23,42,0.95), rgba(30,64,175,0.95)),
        url("https://via.placeholder.com/340x380");
      background-size: cover;
      background-position: center;
    }

    .feature-cta-title {
      font-size: 0.95rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
    }

    .feature-cta-sub {
      font-size: 0.75rem;
      color: #e5edff;
      max-width: 16rem;
    }

    /* --- FAQ --- */

    .faq {
      padding-top: 1.2rem;
    }

    .faq-grid {
      display: grid;
      grid-template-columns: minmax(0,1.1fr) minmax(0,1.1fr);
      gap: 1.8rem;
      align-items: flex-start;
    }

    .faq-item {
      border-radius: 16px;
      border: 1px solid rgba(148,163,184,0.4);
      background: rgba(15,23,42,0.9);
      margin-bottom: 0.5rem;
      overflow: hidden;
    }

    .faq-header {
      cursor: pointer;
      padding: 0.75rem 0.85rem;
      font-size: 0.78rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
    }

    .faq-question {
      font-weight: 500;
    }

    .faq-toggle {
      width: 18px;
      height: 18px;
      border-radius: 999px;
      border: 1px solid rgba(148,163,184,0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      flex-shrink: 0;
    }

    .faq-body {
      font-size: 0.75rem;
      color: var(--text-muted);
      padding: 0 0.85rem 0.8rem;
      display: none;
    }

    .faq-item.active .faq-body {
      display: block;
    }

    /* --- Join future CTA --- */

    .join-cta {
      border-radius: var(--radius-xl);
      padding: 1.8rem 1.7rem;
      background-image:
        linear-gradient(145deg, rgba(15,23,42,0.95), rgba(15,23,42,0.98)),
        url("https://via.placeholder.com/1180x340");
      background-size: cover;
      background-position: center;
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(0,1.1fr);
      gap: 1.8rem;
      align-items: center;
      box-shadow: var(--shadow-soft);
    }

    .join-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.3rem;
    }

    .join-sub {
      font-size: 0.8rem;
      color: var(--text-muted);
      margin-bottom: 1rem;
      max-width: 18rem;
    }

    .join-screenshot {
      border-radius: 18px;
      overflow: hidden;
      border: 1px solid rgba(148,163,184,0.45);
      background: #020617;
    }

    /* --- Blog cards --- */

    .blog-grid {
      display: grid;
      grid-template-columns: repeat(3,minmax(0,1fr));
      gap: 1.25rem;
    }

    .blog-card {
      font-size: 0.75rem;
      overflow: hidden;
      padding: 0;
    }

    .blog-thumb {
      height: 120px;
      background: radial-gradient(circle at top, rgba(56,189,248,0.4), rgba(15,23,42,1));
      overflow: hidden;
    }

    .blog-body {
      padding: 0.9rem 0.95rem 1rem;
    }

    .blog-meta {
      font-size: 0.65rem;
      color: var(--text-muted);
      margin-bottom: 0.2rem;
    }

    .blog-title {
      font-size: 0.78rem;
      font-weight: 500;
      margin-bottom: 0.2rem;
    }

    /* --- Footer --- */

    .footer {
      margin-top: 2.5rem;
      padding: 2.5rem 0 2rem;
      background: radial-gradient(circle at top, rgba(15,23,42,0.96), #020617 60%);
      border-top: 1px solid rgba(148,163,184,0.35);
    }

    .footer-inner {
      display: grid;
      grid-template-columns: 1.3fr repeat(3, minmax(0,1fr));
      gap: 2rem;
      font-size: 0.72rem;
      color: var(--text-muted);
    }

    .footer-col h4 {
      font-size: 0.78rem;
      font-weight: 600;
      margin-bottom: 0.6rem;
      color: #e5edff;
    }

    .footer-col ul {
      list-style: none;
      display: grid;
      gap: 0.3rem;
    }

    .footer-bottom {
      margin-top: 1.8rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.65rem;
      color: var(--text-muted);
    }

    /* --- Responsive tweaks --- */

    @media (max-width: 960px) {
      .nav-center {
        display: none;
      }

      .hero-inner,
      .why-inner,
      .integrations-inner,
      .features-inner,
      .faq-grid,
      .join-cta {
        grid-template-columns: minmax(0,1fr);
      }

      .cta-band-inner {
        flex-direction: column;
        align-items: flex-start;
      }

      .features-grid,
      .blog-grid,
      .three-col,
      .transform-grid {
        grid-template-columns: repeat(2, minmax(0,1fr));
      }

      .footer-inner {
        grid-template-columns: repeat(2,minmax(0,1fr));
      }
    }

    @media (max-width: 720px) {
      section {
        padding-block: 2.5rem;
      }

      .hero-inner {
        gap: 1.8rem;
      }

      .how-circle {
        width: 280px;
      }

      .features-grid,
      .blog-grid,
      .three-col,
      .transform-grid {
        grid-template-columns: minmax(0,1fr);
      }

      .footer-inner {
        grid-template-columns: minmax(0,1fr);
      }

      .hero {
        padding-top: 2.5rem;
      }
    }
  </style>
</head>
<body>
<div class="page">

  <!-- NAVBAR -->
  <div class="navbar-wrap">
    <div class="container">
      <header class="navbar">
        <div class="nav-left">
          <div class="logo-badge">Z</div>
          <div>
            <div class="logo-text-main">Zyrone</div>
            <div class="logo-text-sub">Solar Intelligence Cloud</div>
          </div>
        </div>

        <div class="nav-center">
          <nav class="nav-links">
            <a href="#" class="active">Platform</a>
            <a href="#">Use cases</a>
            <a href="#">Solutions</a>
            <a href="#">Security</a>
            <a href="#">Pricing</a>
            <a href="#">Resources</a>
          </nav>
        </div>

        <div class="nav-right">
          <a class="nav-login" href="#">Log in</a>
          <button class="btn btn-ghost">Talk to sales</button>
          <button class="btn btn-primary">
            Get started
          </button>
        </div>
      </header>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-left">
          <div class="hero-kicker">
            <div class="chip">
              <span>New</span> <span>Portfolio AI Copilot</span>
            </div>
            <span>Unlock the true potential of your solar assets.</span>
          </div>

          <h1 class="hero-title">
            Unlock the true potential of your <span>solar assets</span>
          </h1>

          <p class="hero-subtitle">
            Zyrone connects plant data, weather, grid, and financial signals into a single intelligence
            layer – helping you monitor, optimize, and scale your solar portfolio in real time.
          </p>

          <div class="hero-actions">
            <button class="btn btn-primary">Book a demo</button>
            <button class="btn btn-ghost">Explore live dashboard</button>
          </div>

          <div class="hero-meta">
            <div class="hero-meta-blob">
              Trusted by IPPs &amp; asset managers across 12+ countries
            </div>
            <div>ISO 27001 ready • 24/7 enterprise support</div>
          </div>
        </div>

        <div class="hero-right">
          <div class="hero-main-card">
            <div class="hero-main-card-inner">
              <div>
                <div class="hero-card-left-title">Portfolio overview</div>
                <div class="hero-card-left-sub">
                  157 sites • 2.3 GWp • 4 OEMs
                </div>

                <div class="hero-card-panel">
                  <strong>Alerts</strong>
                  <div style="margin-top:0.25rem;">
                    • Inverter clipping in 3 plants<br>
                    • PR dropping &lt; 78% for 5 blocks<br>
                    • DC field mismatch detected
                  </div>
                </div>

                <div class="hero-card-stats">
                  <div class="hero-stat">
                    <div class="hero-stat-label">Live generation</div>
                    <div class="hero-stat-value">1.42 GW</div>
                    <div style="font-size:0.6rem;color:#4ade80;">+6.3% vs forecast</div>
                  </div>
                  <div class="hero-stat">
                    <div class="hero-stat-label">Revenue today</div>
                    <div class="hero-stat-value">$148K</div>
                    <div style="font-size:0.6rem;color:#facc15;">Market price: $74/MWh</div>
                  </div>
                </div>
              </div>

              <div class="hero-card-right">
                <div class="hero-card-mini">
                  <div style="font-size:0.7rem;font-weight:600;margin-bottom:0.1rem;">Health score</div>
                  <div style="display:flex;align-items:center;gap:0.5rem;">
                    <div style="font-size:1.2rem;font-weight:700;">92</div>
                    <div style="font-size:0.65rem;color:var(--text-muted);">
                      Weighted across availability, PR and alarms.
                    </div>
                  </div>
                </div>

                <div class="hero-card-mini">
                  <div style="font-size:0.7rem;font-weight:600;margin-bottom:0.15rem;">AI insights</div>
                  <ul style="font-size:0.65rem;color:var(--text-muted);padding-left:1rem;">
                    <li>Reconfigure stringing at Mahira site.</li>
                    <li>Consider cleaning cycle every 11 days.</li>
                    <li>Combine tickets across 4 plants.</li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="hero-floating-card">
              <p>+3.8% yield uplift</p>
              <p>From automated loss analysis and curated work orders across your fleet.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WHY ZYRONE -->
  <section class="why">
    <div class="container">
      <div class="why-inner">
        <div>
          <div class="why-label">Why <span>Zyrone?</span></div>
          <p class="card-sub">
            Because your SCADA is not a single source of truth. Zyrone stitches data from
            plant devices, OEM portals, weather, PPA contracts and the grid into one clean,
            queryable layer – with the context you need to act fast.
          </p>
        </div>
        <div class="card card-soft why-card">
          <div class="card-title">From data chaos to decisions</div>
          <p class="card-sub" style="margin-top:0.35rem;">
            Teams waste hours downloading CSVs, reconciling manual reports, and chasing OEM portals.
            Zyrone automates ingestion, standardizes tags, and exposes APIs &amp; dashboards your teams
            can actually agree on.
          </p>
          <ul style="margin-top:0.75rem;font-size:0.74rem;color:var(--text-muted);padding-left:1.1rem;">
            <li>Unify SCADA, meter, weather &amp; market data.</li>
            <li>Normalize across inverters, sensors, and sites.</li>
            <li>Run fleet-wide loss analysis in minutes, not days.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW IT WORKS -->
  <section class="how">
    <div class="container">
      <div class="how-inner">
        <div class="section-heading">
          <div class="section-kicker">How it works</div>
          <h2 class="section-title">Let’s see how it works</h2>
          <p class="section-subtitle">
            A single intelligence layer for acquisition, operations and asset management – built for large-scale solar portfolios.
          </p>
        </div>

        <div class="how-circle">
          <div class="how-center">
            Connect every plant, system and stakeholder into one continuously learning solar OS.
          </div>

          <div class="how-step step1">
            <h4>1. Connect</h4>
            <span>Plug in SCADA, OEM portals, meters, market prices and work management tools.</span>
          </div>
          <div class="how-step step2">
            <h4>2. Understand</h4>
            <span>Normalize signals, classify losses, model baselines and detect anomalies.</span>
          </div>
          <div class="how-step step3">
            <h4>3. Act &amp; optimize</h4>
            <span>Trigger workflows, prioritize tickets, and simulate commercial impact.</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Impact banner -->
  <section class="impact">
    <div class="container">
      <div class="impact-banner">
        <div class="impact-inner">
          <div class="impact-title">We are making the earth beautiful again.</div>
          <div class="impact-stats">
            <div class="impact-stat">
              <span>75,159</span>
              <span>Tonnes of CO₂ abated through sites monitored on Zyrone.</span>
            </div>
            <div class="impact-stat">
              <span>2.3M</span>
              <span>Homes we could power with the energy monitored annually.</span>
            </div>
            <div class="impact-stat">
              <span>5.9k</span>
              <span>Solar MW under active performance monitoring.</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Transform data -->
  <section>
    <div class="container">
      <div class="section-heading" style="margin-bottom:1.5rem;">
        <div class="section-kicker">Operations</div>
        <h2 class="section-title">Transform data into gigawatts</h2>
        <p class="section-subtitle">
          Portfolio-wide view with the fidelity of plant-level SCADA – without drowning your team in dashboards.
        </p>
      </div>

      <div class="transform-grid">
        <div class="card transform-card">
          <div>
            <div class="transform-pill">Monitoring</div>
            <div class="card-title">No more dashboard fatigue</div>
            <p class="card-sub">
              One place to see every plant’s health, alarms, PR and expected vs actual generation – across OEMs and EPCs.
            </p>
          </div>
          <div class="transform-card-visual">
            <img src="https://via.placeholder.com/240x160" alt="Monitoring UI" />
          </div>
        </div>

        <div class="card transform-card">
          <div>
            <div class="transform-pill">Analytics</div>
            <div class="card-title">Compare performance apples-to-apples</div>
            <p class="card-sub">
              Normalized KPIs across inverters, blocks and plants make it trivial to benchmark EPCs and O&amp;M partners.
            </p>
          </div>
          <div class="transform-card-visual">
            <img src="https://via.placeholder.com/240x160" alt="Analytics UI" />
          </div>
        </div>

        <div class="card transform-card">
          <div>
            <div class="transform-pill">Automation</div>
            <div class="card-title">Turn alarms into work orders</div>
            <p class="card-sub">
              Group related events, enrich with root-cause hints, and sync straight into your ticketing or CMMS tool.
            </p>
          </div>
          <div class="transform-card-visual">
            <img src="https://via.placeholder.com/240x160" alt="Automation UI" />
          </div>
        </div>

        <div class="card transform-card">
          <div>
            <div class="transform-pill">Reporting</div>
            <div class="card-title">Executive reports, on autopilot</div>
            <p class="card-sub">
              Auto-generated daily, weekly and monthly summaries – from technical KPIs to commercial impact.
            </p>
          </div>
          <div class="transform-card-visual">
            <img src="https://via.placeholder.com/240x160" alt="Reporting UI" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA band -->
  <section>
    <div class="container">
      <div class="cta-band">
        <div class="cta-band-inner">
          <div>
            <div class="cta-band-title">
              Unlock maximum performance across your solar portfolio.
            </div>
            <p class="cta-band-sub">
              From single-site IPPs to multi-GW funds – Zyrone scales with your ambition, not with your spreadsheet limits.
            </p>
          </div>

          <div class="cta-band-stats">
            <div class="cta-stat">
              <span>5–10%</span>
              <span>Typical uplift in realized yield after 6 months on platform.</span>
            </div>
            <div class="cta-stat">
              <span>20–25%</span>
              <span>Faster identification of chronic plant issues.</span>
            </div>
            <div class="cta-stat">
              <span>Happy ↑</span>
              <span>Happier asset owners, lenders and offtakers.</span>
            </div>
          </div>

          <button class="btn btn-primary">Speak to our experts</button>
        </div>
      </div>
    </div>
  </section>

  <!-- Qualitative value -->
  <section>
    <div class="container">
      <div class="section-heading" style="margin-bottom:1.5rem;text-align:left;">
        <div class="section-kicker">Value</div>
        <h2 class="section-title">Qualitative value beyond the MWs</h2>
        <p class="section-subtitle" style="margin-left:0;">
          Zyrone is more than software – it’s a shared source of truth for your engineering, commercial and leadership teams.
        </p>
      </div>

      <div class="three-col">
        <div class="card value-card">
          <div class="value-chip">01</div>
          <div class="card-title">Faster decisions, fewer emails</div>
          <p class="card-sub">
            Give every stakeholder the same live view of plant health and revenue impact – without endless Excel threads.
          </p>
        </div>

        <div class="card value-card">
          <div class="value-chip">02</div>
          <div class="card-title">Make every site audit-ready</div>
          <p class="card-sub">
            With unified, time-synced data and clear audit trails, lenders and investors get confidence from day one.
          </p>
        </div>

        <div class="card value-card">
          <div class="value-chip">03</div>
          <div class="card-title">Grow without growing headcount</div>
          <p class="card-sub">
            Automate tedious monitoring and reporting workflows so your engineers can focus on what actually moves the needle.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Secure integrations -->
  <section>
    <div class="container">
      <div class="integrations-inner">
        <div class="integration-list">
          <div class="section-kicker">Security &amp; integrations</div>
          <h2 class="section-title" style="text-align:left;">Secure by design, integrated by default</h2>
          <p class="section-subtitle" style="margin-left:0;">
            Enterprise-grade security, role-based access, and open APIs so Zyrone fits neatly into your existing stack.
          </p>
          <ul>
            <li>Read-only collectors, no write access to plant controllers.</li>
            <li>Fine-grained access for asset managers, O&amp;M partners and EPCs.</li>
            <li>APIs &amp; webhooks to connect CRMs, ERPs and ticketing tools.</li>
            <li>Data residency options for regulated markets.</li>
          </ul>
        </div>

        <div class="integrations-map">
          <div class="integrations-core">
            <strong>Zyrone</strong>
            <span>Solar Intelligence Cloud</span>
          </div>
          <div class="integration-node n1">SCADA &amp;<br>devices</div>
          <div class="integration-node n2">OEM &amp;<br>portals</div>
          <div class="integration-node n3">Ticketing &amp;<br>CMMS</div>
          <div class="integration-node n4">Markets &amp;<br>PPAs</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Key features -->
  <section>
    <div class="container">
      <div class="section-heading" style="margin-bottom:1.4rem;">
        <div class="section-kicker">Capabilities</div>
        <h2 class="section-title">Key features for modern solar teams</h2>
      </div>

      <div class="features-inner">
        <div class="features-grid">
          <div class="card feature-card">
            <small>Control room</small>
            <div class="card-title">Fleet-wide live view</div>
            <p class="card-sub">
              See every plant’s generation, alarms and weather in one screen.
            </p>
          </div>

          <div class="card feature-card">
            <small>Analytics</small>
            <div class="card-title">Loss classification</div>
            <p class="card-sub">
              Drill into soiling, clipping, curtailment and equipment losses.
            </p>
          </div>

          <div class="card feature-card">
            <small>O&amp;M</small>
            <div class="card-title">Workflows &amp; tickets</div>
            <p class="card-sub">
              Create, assign and track work orders with context from alarms.
            </p>
          </div>

          <div class="card feature-card">
            <small>Reporting</small>
            <div class="card-title">Investor-grade reports</div>
            <p class="card-sub">
              Auto-publish PDFs, PPTs or data feeds to your stakeholders.
            </p>
          </div>

          <div class="card feature-card">
            <small>APIs</small>
            <div class="card-title">Data platform ready</div>
            <p class="card-sub">
              Stream clean, structured data into your lakehouse or BI tool.
            </p>
          </div>

          <div class="card feature-card">
            <small>AI</small>
            <div class="card-title">Portfolio copilot</div>
            <p class="card-sub">
              Ask natural language questions about your fleet and act instantly.
            </p>
          </div>
        </div>

        <div class="card feature-cta">
          <div>
            <div class="feature-cta-title">Looking for something specific?</div>
            <p class="feature-cta-sub">
              Zyrone is modular. Start with monitoring and layer in analytics, reporting and workflow automation at your own speed.
            </p>
          </div>
          <div>
            <button class="btn btn-primary" style="margin-top:1.2rem;">See full feature list</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq">
    <div class="container">
      <div class="faq-grid">
        <div>
          <div class="section-kicker">FAQ</div>
          <h2 class="section-title" style="text-align:left;">Frequently asked questions</h2>
          <p class="section-subtitle" style="margin-left:0;">
            Answers to the most common questions from asset owners, IPPs and O&amp;M partners evaluating Zyrone.
          </p>
        </div>

        <div>
          <div class="faq-item active">
            <div class="faq-header">
              <div class="faq-question">How long does it take to onboard a new plant?</div>
              <div class="faq-toggle">−</div>
            </div>
            <div class="faq-body">
              Most plants go live within 2–4 weeks, depending on data access and connectivity. Our team guides you through
              integrations, validation and user training.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-header">
              <div class="faq-question">Do you replace our SCADA or OEM portals?</div>
              <div class="faq-toggle">+</div>
            </div>
            <div class="faq-body">
              No. Zyrone sits on top as an intelligence layer – we read from your existing systems and make the data usable
              across teams. You keep full control of your plant infrastructure.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-header">
              <div class="faq-question">How is data secured and where is it stored?</div>
              <div class="faq-toggle">+</div>
            </div>
            <div class="faq-body">
              We use industry-standard encryption in transit and at rest, strict access controls, and regular audits.
              Data residency options are available based on your geography.
            </div>
          </div>

          <div class="faq-item">
            <div class="faq-header">
              <div class="faq-question">Can you integrate with our ticketing and BI tools?</div>
              <div class="faq-toggle">+</div>
            </div>
            <div class="faq-body">
              Yes. We provide APIs, webhooks and native connectors to common tools so alerts, tickets and reports flow
              smoothly into your existing workflows.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Join future CTA -->
  <section>
    <div class="container">
      <div class="join-cta">
        <div>
          <div class="join-title">Join the future of solar site management.</div>
          <p class="join-sub">
            Give your teams the clarity they deserve – from the control room to the board room.
          </p>
          <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
            <button class="btn btn-primary">Request a live demo</button>
            <button class="btn btn-ghost">Download product deck</button>
          </div>
        </div>
        <div class="join-screenshot">
          <img src="https://via.placeholder.com/560x260" alt="Platform screenshot" />
        </div>
      </div>
    </div>
  </section>

  <!-- Blog section -->
  <section>
    <div class="container">
      <div class="section-heading" style="margin-bottom:1.2rem;text-align:left;">
        <div class="section-kicker">Resources</div>
        <h2 class="section-title">Blogs &amp; articles</h2>
        <p class="section-subtitle" style="margin-left:0;">
          Stories from teams running large-scale solar portfolios on Zyrone.
        </p>
      </div>

      <div class="blog-grid">
        <article class="card blog-card">
          <div class="blog-thumb">
            <img src="https://via.placeholder.com/400x220" alt="Blog thumbnail 1">
          </div>
          <div class="blog-body">
            <div class="blog-meta">Case study • IPP</div>
            <div class="blog-title">How Nova Energy added 4.2% yield across 600 MWp</div>
            <p class="card-sub">
              Portfolio-level loss analysis unlocked new value in under 90 days.
            </p>
          </div>
        </article>

        <article class="card blog-card">
          <div class="blog-thumb">
            <img src="https://via.placeholder.com/400x220" alt="Blog thumbnail 2">
          </div>
          <div class="blog-body">
            <div class="blog-meta">Playbook</div>
            <div class="blog-title">Designing a modern solar control room</div>
            <p class="card-sub">
              Principles for teams monitoring fleets across OEMs and geographies.
            </p>
          </div>
        </article>

        <article class="card blog-card">
          <div class="blog-thumb">
            <img src="https://via.placeholder.com/400x220" alt="Blog thumbnail 3">
          </div>
          <div class="blog-body">
            <div class="blog-meta">Guide</div>
            <div class="blog-title">From spreadsheets to intelligence layer</div>
            <p class="card-sub">
              A practical roadmap to unify data across your solar portfolio.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-inner">
        <div class="footer-col">
          <div class="nav-left" style="margin-bottom:0.75rem;">
            <div class="logo-badge">Z</div>
            <div>
              <div class="logo-text-main">Zyrone</div>
              <div class="logo-text-sub">Solar Intelligence Cloud</div>
            </div>
          </div>
          <p>
            Helping solar asset owners, IPPs and funds unlock the full value of their portfolios.
          </p>
        </div>

        <div class="footer-col">
          <h4>Product</h4>
          <ul>
            <li>Platform overview</li>
            <li>Monitoring</li>
            <li>Analytics</li>
            <li>Reporting</li>
            <li>Workflows</li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Company</h4>
          <ul>
            <li>About</li>
            <li>Careers</li>
            <li>Partners</li>
            <li>Security</li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Resources</h4>
          <ul>
            <li>Blog</li>
            <li>Case studies</li>
            <li>Docs &amp; API</li>
            <li>Support</li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>© 2025 Zyrone Technologies. All rights reserved.</div>
        <div>Terms • Privacy • Cookies</div>
      </div>
    </div>
  </footer>

</div>

<script>
  // Simple FAQ accordion
  document.querySelectorAll(".faq-header").forEach(function(header) {
    header.addEventListener("click", function() {
      var item = header.parentElement;
      var isActive = item.classList.contains("active");
      document.querySelectorAll(".faq-item").forEach(function(i) {
        i.classList.remove("active");
        i.querySelector(".faq-toggle").textContent = "+";
      });
      if (!isActive) {
        item.classList.add("active");
        item.querySelector(".faq-toggle").textContent = "−";
      }
    });
  });
</script>
</body>
</html>
