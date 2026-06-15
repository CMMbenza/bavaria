<?php require_once 'config.php'; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bavaria × Boomrang – Participez &amp; Gagnez</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="bavaria.css" />
</head>

<body>

    <!-- ══════════════════════════════════════════ NAVBAR -->
    <nav class="bav-navbar">
        <div class="container-xl px-4 w-100 d-flex align-items-center justify-content-between">

            <!-- Logos -->
            <div class="d-flex align-items-center gap-3">
                <!-- Bavaria -->
                <div class="logo-wrap">
                    <div class="bavaria-badge">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L14.5 8.5L21 8.5L15.8 12.8L17.9 19.5L12 15.8L6.1 19.5L8.2 12.8L3 8.5L9.5 8.5Z"
                                fill="#E8A800" />
                        </svg>
                    </div>
                    <span class="bavaria-text">Bavaria</span>
                </div>
                <div class="logo-divider"></div>
                <!-- Boomrang -->
                <div class="logo-wrap">
                    <div class="boomrang-badge">
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="19" fill="#0A1628" stroke="#E8A800" stroke-width="1.5" />
                            <path d="M9 30 C9 30 11 16 23 11 C31 8 35 14 33 20 C31 25 25 26 21 22 C17 18 19 11 23 11"
                                stroke="#E8A800" stroke-width="2.8" stroke-linecap="round" fill="none" />
                            <circle cx="23" cy="11" r="2.5" fill="#E8A800" />
                        </svg>
                    </div>
                    <span class="boomrang-text"><span class="boomrang-white">Boom</span><span
                            class="boomrang-amber">rang</span></span>
                </div>
            </div>

            <!-- Nav links (desktop) -->
            <div class="bav-nav-links d-none d-md-flex align-items-center gap-1">
                <a href="#produits">Nos produits</a>
                <a href="#cadeaux">Cadeaux</a>
                <a href="#comment">Comment participer</a>
                <button class="btn-nav-participate btn-open-modal ms-2">Participez</button>
            </div>
        </div>
    </nav>

    <!-- ══════════════════════════════════════════ HERO -->
    <section class="bav-hero">
        <div class="hero-bg">
            <img src="public/1719498435828.jpeg" alt="Bavaria Smalt" />
            <div class="hero-overlay-lr"></div>
            <div class="hero-overlay-tb"></div>
        </div>

        <div class="container-xl px-4 hero-content py-5">
            <div class="row align-items-center g-5">
                <!-- Text -->
                <div class="col-12 col-md-6">
                    <div class="badge-promo">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path
                                d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                fill="none" />
                        </svg>
                        Promotion Exclusive 2025
                    </div>

                    <h1 class="hero-title">
                        <span class="text-white">Dégustez.</span><br />
                        <span class="amber">Participez.</span><br />
                        <span class="text-white">Gagnez.</span>
                    </h1>

                    <p class="hero-subtitle">
                        Chaque gorgée de Bavaria vous rapproche de cadeaux exceptionnels.
                        Partagez votre expérience de dégustation et tentez de remporter
                        des récompenses exclusives.
                    </p>

                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <button class="btn-amber btn-amber-lg btn-open-modal">
                            Participez maintenant
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <a href="#cadeaux" class="btn-outline-white">Voir les cadeaux</a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <div class="stat-val">500+</div>
                            <div class="stat-label">Gagnants</div>
                        </div>
                        <div>
                            <div class="stat-val">5</div>
                            <div class="stat-label">Cadeaux à gagner</div>
                        </div>
                        <div>
                            <div class="stat-val">8</div>
                            <div class="stat-label">Saveurs</div>
                        </div>
                    </div>
                </div>

                <!-- Product image -->
                <div class="col-md-6 d-none d-md-flex justify-content-center">
                    <div class="img-wrap">
                        <div class="img-glow"></div>
                        <img src="public/1719498435828.jpeg" alt="Bavaria Smalt collection" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════ NOS PRODUITS -->
    <section id="produits" class="py-section">
        <div class="container-xl px-4">
            <div class="text-center mb-5">
                <p class="section-tag">Découvrez nos saveurs</p>
                <h2 class="section-title">Nos <span class="amber">produits</span></h2>
                <p class="section-sub">Une gamme complète pour tous les goûts — du classique au fruité, avec ou sans
                    alcool.</p>
            </div>

            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="product-img"><img src="public/1719498435828.jpeg" alt="Bavaria Smalt collection" />
                        </div>
                        <div class="product-info">
                            <div class="product-name">Bavaria Smalt</div>
                            <div class="product-sub">Pomme · Ananas · Fraise</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="product-img"><img src="public/images_(5).jpg" alt="Bavaria Apple 0.0%" /></div>
                        <div class="product-info">
                            <div class="product-name">Bavaria Apple</div>
                            <div class="product-sub">0.0% Alcool</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="product-img"><img src="public/images_(6).jpg" alt="Bavaria Smalt Strawberry" />
                        </div>
                        <div class="product-info">
                            <div class="product-name">Bavaria Smalt Fraise</div>
                            <div class="product-sub">Bouteille &amp; Canette</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="product-img"><img src="public/images_(8).jpg" alt="Bavaria 0.0% Alcohol Free" />
                        </div>
                        <div class="product-info">
                            <div class="product-name">Bavaria 0.0%</div>
                            <div class="product-sub">Alcohol Free Beer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════ CADEAUX -->
    <section id="cadeaux" class="py-section bg-alt">
        <div class="container-xl px-4">
            <div class="text-center mb-5">
                <p class="section-tag">Ce que vous pouvez gagner</p>
                <h2 class="section-title">Des cadeaux <span class="amber">d'exception</span></h2>
                <p class="section-sub">Participez et tentez de remporter l'un de nos 5 prix exclusifs réservés aux
                    amateurs de Bavaria.</p>
            </div>

            <!-- Row 1: 3 prizes -->
            <div class="row g-4 mb-4">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="prize-card">
                        <div class="prize-icon-wrap">
                            <!-- Crown icon -->
                            <svg class="prize-icon" style="color:#fbbf24" viewBox="0 0 24 24" fill="none">
                                <path d="M2 16 4 6 9.5 10.5 12 4 14.5 10.5 20 6 22 16H2Z" stroke="currentColor"
                                    stroke-width="2" stroke-linejoin="round" />
                                <path d="M2 16v2h20v-2" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="prize-name">Casquette</div>
                        <p class="prize-desc">Casquette Bavaria édition limitée, style et confort au quotidien.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="prize-card">
                        <div class="prize-icon-wrap">
                            <!-- Link icon -->
                            <svg class="prize-icon" style="color:#fbbf24" viewBox="0 0 24 24" fill="none">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="prize-name">Bracelet</div>
                        <p class="prize-desc">Bracelet exclusif aux couleurs Bavaria, un accessoire unique à porter
                            chaque jour.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="prize-card">
                        <div class="prize-icon-wrap">
                            <!-- T-shirt icon -->
                            <svg class="prize-icon" style="color:#fb923c" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="prize-name">T-shirt</div>
                        <p class="prize-desc">T-shirt premium Bavaria, coupe moderne et qualité supérieure.</p>
                    </div>
                </div>
            </div>

            <!-- Row 2: 2 prizes centered -->
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="prize-card">
                        <div class="prize-icon-wrap">
                            <!-- Wind icon -->
                            <svg class="prize-icon" style="color:#fde68a" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="prize-name">Écharpe</div>
                        <p class="prize-desc">Écharpe douce aux couleurs officielles de la marque Bavaria.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-4">
                    <div class="prize-card">
                        <div class="prize-icon-wrap">
                            <!-- Key icon -->
                            <svg class="prize-icon" style="color:#fde68a" viewBox="0 0 24 24" fill="none">
                                <path
                                    d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0 3 3L22 7l-3-3m-3.5 3.5L19 4"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="prize-name">Porte-clé</div>
                        <p class="prize-desc">Porte-clé collector Bavaria, le détail qui fait toute la différence.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════ COMMENT PARTICIPER -->
    <section id="comment" class="py-section">
        <div class="container-xl px-4">
            <div class="text-center mb-5">
                <p class="section-tag">Simple &amp; rapide</p>
                <h2 class="section-title">Comment <span class="amber">participer</span> ?</h2>
            </div>

            <div class="row g-4 text-center">
                <div class="col-12 col-md-4 step-col">
                    <div class="step-num">01</div>
                    <div class="step-title">Dégustez</div>
                    <p class="step-desc">Savourez votre Bavaria préférée parmi nos saveurs exclusives.</p>
                    <div class="step-line d-none d-md-block"></div>
                </div>
                <div class="col-12 col-md-4 step-col">
                    <div class="step-num">02</div>
                    <div class="step-title">Participez</div>
                    <p class="step-desc">Remplissez le formulaire de participation en quelques secondes.</p>
                    <div class="step-line d-none d-md-block"></div>
                </div>
                <div class="col-12 col-md-4 step-col">
                    <div class="step-num">03</div>
                    <div class="step-title">Gagnez</div>
                    <p class="step-desc">Remportez l'un de nos cadeaux exceptionnels tirés au sort.</p>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn-amber btn-amber-lg btn-open-modal">
                    Participez dès maintenant
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- ══════════════════════════════════════════ BANNER -->
    <section class="bav-banner">
        <div class="banner-bg">
            <img src="public/images_(6).jpg" alt="Bavaria Smalt Fraise" />
            <div class="banner-overlay"></div>
        </div>
        <div class="container-xl px-4 banner-content">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                style="color:rgba(232,168,0,0.6);margin-bottom:16px">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <h2 class="banner-title">Rejoignez des milliers de passionnés Bavaria</h2>
            <p class="banner-sub">La promotion est valable jusqu'au 31 décembre 2025. Ne manquez pas votre chance !</p>
            <button class="btn-amber btn-amber-lg btn-open-modal">
                Je participe
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="m9 18 6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </section>

    <!-- ══════════════════════════════════════════ FOOTER -->
    <footer class="bav-footer">
        <div class="container-xl px-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 mb-4">
                <!-- Logos -->
                <div class="d-flex align-items-center gap-3">
                    <div class="logo-wrap sm">
                        <div class="bavaria-badge"><svg viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M12 2L14.5 8.5L21 8.5L15.8 12.8L17.9 19.5L12 15.8L6.1 19.5L8.2 12.8L3 8.5L9.5 8.5Z"
                                    fill="#E8A800" />
                            </svg></div>
                        <span class="bavaria-text">Bavaria</span>
                    </div>
                    <div class="logo-divider"></div>
                    <div class="logo-wrap sm">
                        <div class="boomrang-badge"><svg viewBox="0 0 40 40" fill="none">
                                <circle cx="20" cy="20" r="19" fill="#0A1628" stroke="#E8A800" stroke-width="1.5" />
                                <path
                                    d="M9 30 C9 30 11 16 23 11 C31 8 35 14 33 20 C31 25 25 26 21 22 C17 18 19 11 23 11"
                                    stroke="#E8A800" stroke-width="2.8" stroke-linecap="round" fill="none" />
                                <circle cx="23" cy="11" r="2.5" fill="#E8A800" />
                            </svg></div>
                        <span class="boomrang-text"><span class="boomrang-white">Boom</span><span
                                class="boomrang-amber">rang</span></span>
                    </div>
                </div>
                <!-- Links -->
                <div class="footer-links">
                    <a href="#produits">Produits</a>
                    <a href="#cadeaux">Cadeaux</a>
                    <a href="#comment">Participer</a>
                </div>
            </div>

            <hr class="footer-divider" />
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-3">
                <p class="footer-copy mb-0 text-center">L'abus d'alcool est dangereux pour la santé. À consommer avec
                    modération. | Réservé aux majeurs.</p>
                <p class="footer-copy mb-0">&copy; 2025 Bavaria &times; Boomrang. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- ══════════════════════════════════════════ MODAL -->
    <div class="modal fade bav-modal" id="participationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Fermer">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M18 6 6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <!-- FORM VIEW -->
                <div id="formView" class="modal-body">
                    <!-- Logos in modal -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="logo-wrap sm">
                            <div class="bavaria-badge"><svg viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M12 2L14.5 8.5L21 8.5L15.8 12.8L17.9 19.5L12 15.8L6.1 19.5L8.2 12.8L3 8.5L9.5 8.5Z"
                                        fill="#E8A800" />
                                </svg></div>
                            <span class="bavaria-text">Bavaria</span>
                        </div>
                        <span style="color:rgba(255,255,255,0.3);font-size:18px">&times;</span>
                        <div class="logo-wrap sm">
                            <div class="boomrang-badge"><svg viewBox="0 0 40 40" fill="none">
                                    <circle cx="20" cy="20" r="19" fill="#0A1628" stroke="#E8A800" stroke-width="1.5" />
                                    <path
                                        d="M9 30 C9 30 11 16 23 11 C31 8 35 14 33 20 C31 25 25 26 21 22 C17 18 19 11 23 11"
                                        stroke="#E8A800" stroke-width="2.8" stroke-linecap="round" fill="none" />
                                    <circle cx="23" cy="11" r="2.5" fill="#E8A800" />
                                </svg></div>
                            <span class="boomrang-text"><span class="boomrang-white">Boom</span><span
                                    class="boomrang-amber">rang</span></span>
                        </div>
                    </div>

                    <h3 class="modal-form-title">Tentez votre chance</h3>
                    <p class="modal-sub">Remplissez le formulaire ci-dessous pour participer au tirage au sort.</p>

                    <form id="participationForm" novalidate>
                        <!-- Prénom + Nom -->
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label-custom">Prénom <span class="text-amber">*</span></label>
                                <input type="text" name="prenom" class="form-control-custom" placeholder="Jean"
                                    required />
                            </div>
                            <div class="col-6">
                                <label class="form-label-custom">Nom <span class="text-amber">*</span></label>
                                <input type="text" name="nom" class="form-control-custom" placeholder="Dupont"
                                    required />
                            </div>
                        </div>

                        <!-- Sexe + Âge -->
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label-custom">Sexe <span class="text-amber">*</span></label>
                                <select name="sexe" class="form-select-custom" required>
                                    <option value="" disabled selected>Choisir</option>
                                    <option value="Homme">Homme</option>
                                    <option value="Femme">Femme</option>
                                    <!-- <option value="Autre">Autre</option> -->
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label-custom">Âge <span class="text-amber">*</span></label>
                                <input type="number" name="age" class="form-control-custom" placeholder="18" min="18"
                                    max="120" required />
                            </div>
                        </div>

                        <!-- Saveur -->
                        <div class="mb-3">
                            <label class="form-label-custom">Saveur dégustée <span class="text-amber">*</span></label>
                            <select name="saveur" class="form-select-custom" required>
                                <option value="" disabled selected>Sélectionner une saveur</option>
                                <option>Bavaria Smalt Apple</option>
                                <option>Bavaria Smalt Pineapple</option>
                                <option>Bavaria Smalt Strawberry</option>
                                <option>Bavaria Original 0.0%</option>
                                <option>Bavaria Citron</option>
                                <option>Bavaria Orange</option>
                                <option>Bavaria Pêche</option>
                                <option>Bavaria Ice</option>
                            </select>
                        </div>

                        <!-- Feedback -->
                        <div class="mb-3">
                            <label class="form-label-custom">Feedback <span
                                    style="color:rgba(255,255,255,0.3);font-weight:400;text-transform:none;letter-spacing:0">(optionnel)</span></label>
                            <textarea name="feedback" class="form-control-custom form-textarea-custom" rows="3"
                                placeholder="Partagez votre expérience de dégustation..."></textarea>
                        </div>

                        <!-- Achat -->
                        <div class="mb-3">
                            <label class="form-label-custom">Avez-vous acheté ce produit ? <span
                                    class="text-amber">*</span></label>
                            <div class="radio-group">
                                <label class="radio-label" id="radio-oui">
                                    <input type="radio" name="achat" value="oui" class="d-none" />
                                    <span class="radio-dot"><span class="radio-dot-inner"></span></span>
                                    Oui
                                </label>
                                <label class="radio-label" id="radio-non">
                                    <input type="radio" name="achat" value="non" class="d-none" />
                                    <span class="radio-dot"><span class="radio-dot-inner"></span></span>
                                    Non
                                </label>
                            </div>
                        </div>

                        <!-- POS -->
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="form-label-custom">CODE POS <span class="text-amber">*</span></label>
                                <input type="password" name="code_pos" class="form-control-custom" placeholder="xxxxx"
                                    required />
                            </div>
                        </div>

                        <!-- Error message -->
                        <div id="errorMsg" class="error-msg mb-3" style="display:none"></div>

                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                        <!-- Submit -->
                        <button type="submit" id="submitBtn" class="btn-amber w-100"
                            style="justify-content:center;border-radius:12px;padding:16px">
                            Valider ma participation
                        </button>

                        <p
                            style="color:rgba(255,255,255,0.3);font-size:12px;text-align:center;margin-top:12px;margin-bottom:0">
                            En participant, vous acceptez les conditions générales de la promotion. Réservé aux
                            personnes majeures.
                        </p>

                    </form>
                </div>

                <!-- SUCCESS VIEW -->
                <div id="successView" class="success-wrap" style="display:none">
                    <div class="success-icon">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" style="color:#f59e0b">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="m9 11 3 3L22 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h3 class="success-title">Merci pour votre participation !</h3>
                    <p class="success-sub">Votre inscription a bien été enregistrée. Vous serez contacté si vous êtes
                        tiré au sort parmi les gagnants.</p>
                    <button class="btn-amber" data-bs-dismiss="modal">Fermer</button>
                </div>

            </div>
        </div>
    </div>

    <!-- ══════════════════════════════════════════ SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2/dist/umd/supabase.min.js"></script>
    <script src="bavaria.js"></script>
</body>

</html>